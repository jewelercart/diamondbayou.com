"""Extract exact-SKU pricing supplied by Diamond Bayou into import-ready CSVs."""

from __future__ import annotations

import csv
import json
import re
from pathlib import Path

from openpyxl import load_workbook


ROOT = Path(__file__).resolve().parents[1]
OUT = ROOT / "import" / "pricing"
LAB_SOURCE = Path(r"C:\Users\HAMMAD\Downloads\Lab_Jewelry_BOM (9) (2).xlsx")
OVERNIGHT_SOURCE = Path(r"C:\Users\HAMMAD\Downloads\overnight_products_full_official (10) (2).xlsx")
URBAN_SOURCE = Path(r"C:\Users\HAMMAD\Downloads\BOM_Organized (15).xlsx")


def clean(value):
    if value is None:
        return ""
    if isinstance(value, float):
        return format(value, ".10f").rstrip("0").rstrip(".")
    return str(value).strip()


def extract_lab():
    wb = load_workbook(LAB_SOURCE, read_only=True, data_only=True)
    # Client-approved Lab default: column J (10K "Our Retail") from each
    # manufacturing-cost sheet. It is keyed by the base style shared by its
    # metal/color SKU variations.
    manufacturing = {}
    for sheet_name in (
        "Ring Manufacturing Cost", "Bracelet Manufacturing Cost",
        "Pendant Manufacturing Cost", "Earring Manufacturing Cost",
    ):
        ws = wb[sheet_name]
        for values in ws.iter_rows(min_row=6, values_only=True):
            base_style = clean(values[0]).upper()
            if base_style:
                manufacturing[base_style] = {
                    "10K": (clean(values[8]), clean(values[9]), clean(values[10])),
                    "14K": (clean(values[14]), clean(values[15]), clean(values[16])),
                    "18K": (clean(values[20]), clean(values[21]), clean(values[22])),
                    "PLATINUM": (clean(values[26]), clean(values[27]), clean(values[28])),
                }
    fields = [
        "sku", "category", "sub_type", "manufacturer_cost_raw",
        "default_price_incl_shipping_cad", "list_web_price", "online_profit",
    ]
    rows = {}
    for sheet_name in ("Bracelets", "Pendants", "Earrings", "Rings", "Other", "Chains"):
        ws = wb[sheet_name]
        iterator = ws.iter_rows(values_only=True)
        headers = [clean(v) for v in next(iterator)]
        index = {name: i for i, name in enumerate(headers)}
        for values in iterator:
            sku = clean(values[index["Style No"]]).upper()
            if not sku:
                continue
            base_style = re.sub(r"-(?:9|10|14|18)[A-Z]+$", "", sku)
            approved = manufacturing.get(base_style)
            raw_cost = clean(values[index["Manufacturer Cost (Raw)"]])
            landed = clean(values[index["Default Price (incl. Shipping + CAD)"]])
            retail = clean(values[index["List Web Price"]])
            profit = clean(values[index["Online $/Profit"]])
            karat = clean(values[index["Karat"]]).upper()
            tier = karat if karat in ("14K", "18K") else "10K"
            if approved and approved[tier][1]:
                raw_cost, retail, profit = approved[tier]
                landed = retail
            rows[sku] = {
                "sku": sku,
                "category": clean(values[index["Category"]]),
                "sub_type": clean(values[index["Sub-Type"]]),
                "manufacturer_cost_raw": raw_cost,
                "default_price_incl_shipping_cad": landed,
                "list_web_price": retail,
                "online_profit": profit,
            }
    wb.close()
    write_csv(OUT / "lab-jewelry-prices.csv", fields, rows.values())
    return rows


def extract_overnight():
    wb = load_workbook(OVERNIGHT_SOURCE, read_only=True, data_only=True)
    ws = wb["Overnight Products"]
    iterator = ws.iter_rows(values_only=True)
    headers = [clean(v) for v in next(iterator)]
    index = {name: i for i, name in enumerate(headers)}
    fields = [
        "sku", "manufacturer_cost_raw", "default_price_incl_shipping_cad",
        "list_web_price", "online_profit", "price_basis",
    ]
    rows = {}
    for values in iterator:
        sku = clean(values[index["SKU"]]).upper()
        if not sku:
            continue
        metal_type = clean(values[index["metalType"]]).upper()
        if "PLATINUM" in metal_type:
            tier = "Platinum"
        elif "18" in metal_type:
            tier = "18K"
        elif "10" in metal_type:
            tier = "10K"
        else:
            # Overnight is predominantly 14KT. Non-gold legacy rows have no
            # dedicated natural tier, so use the approved 14K natural column.
            tier = "14K"
        natural_cost = clean(values[index[f"{tier} Cost (Natural)"]])
        natural_price = clean(values[index[f"{tier} Price (Natural)"]])
        natural_profit = clean(values[index[f"{tier} Profit (Natural)"]])
        if not natural_price:
            raise ValueError(f"Missing {tier} natural price for Overnight SKU {sku}")
        rows[sku] = {
            "sku": sku,
            "manufacturer_cost_raw": natural_cost,
            "default_price_incl_shipping_cad": natural_cost,
            "list_web_price": natural_price,
            "online_profit": natural_profit,
            "price_basis": f"{tier} Natural",
        }
    wb.close()
    write_csv(OUT / "overnight-prices.csv", fields, rows.values())
    return rows


def extract_urban():
    """Export every BOM-calculated Urban metal/stone price by exact style."""
    wb = load_workbook(URBAN_SOURCE, read_only=True, data_only=True)

    products_ws = wb["Products"]
    product_rows = products_ws.iter_rows(values_only=True)
    product_headers = [clean(v) for v in next(product_rows)]
    product_index = {name: i for i, name in enumerate(product_headers)}
    products = {}
    for values in product_rows:
        # Preserve source case: the workbook intentionally contains both
        # PND-10954/chain and PND-10954/CHAIN as separate sellable records.
        sku = clean(values[product_index["Style No"]])
        if not sku:
            continue
        products[sku] = {
            "karat": clean(values[product_index["Karat (name)"]]).upper(),
            "stone_type": clean(values[product_index["Stone Type"]]),
        }

    matrix_ws = wb["Full Price Matrix"]
    matrix_rows = matrix_ws.iter_rows(min_row=4, values_only=True)
    matrix_headers = [clean(v) for v in next(matrix_rows)]
    matrix_index = {name: i for i, name in enumerate(matrix_headers)}
    variants = {}
    for values in matrix_rows:
        sku = clean(values[matrix_index["Style No"]])
        price = clean(values[matrix_index["Retail Price"]])
        if not sku or not price:
            continue
        option = {
            "metal": clean(values[matrix_index["Metal Option"]]),
            "stone": clean(values[matrix_index["Stone Type"]]),
            "price": price,
        }
        variants.setdefault(sku, []).append(option)

    # Preserve the storefront sequence already approved in the local site.
    # Database IDs are not portable: TRUNCATE resets them and the live Odoo
    # CSV arrives in a different order. The generated CSV carries this stable
    # order to production instead.
    display_order = {}
    try:
        import mysql.connector

        connection = mysql.connector.connect(
            host="localhost", user="root", password="", database="diabayou_dev"
        )
        cursor = connection.cursor()
        cursor.execute("SELECT sku, id FROM urban_jewelry ORDER BY id")
        display_order = {clean(sku): int(row_id) for sku, row_id in cursor if clean(sku)}
        cursor.close()
        connection.close()
    except Exception as exc:
        print(f"Warning: local Urban display order unavailable: {exc}")

    fields = [
        "sku", "default_price_incl_shipping_cad", "list_web_price",
        "price_basis", "default_metal_option", "default_stone_type",
        "price_variations_json", "display_order",
    ]
    rows = {}
    for sku, product in products.items():
        options = variants.get(sku, [])
        if not options:
            raise ValueError(f"No Full Price Matrix rows for Urban SKU {sku}")

        default = next((
            option for option in options
            if option["metal"].upper() == product["karat"]
            and option["stone"].upper() == product["stone_type"].upper()
        ), None)
        if default is None:
            default = next((
                option for option in options
                if option["metal"].upper() == product["karat"]
            ), options[0])

        rows[sku] = {
            "sku": sku,
            "default_price_incl_shipping_cad": default["price"],
            "list_web_price": default["price"],
            "price_basis": f'{default["metal"]} / {default["stone"]}',
            "default_metal_option": default["metal"],
            "default_stone_type": default["stone"],
            "price_variations_json": json.dumps(options, separators=(",", ":")),
            "display_order": display_order.get(sku, 1000000 + len(rows)),
        }

    wb.close()
    write_csv(OUT / "urban-jewelry-prices.csv", fields, rows.values())
    return rows


def write_csv(path, fields, rows):
    path.parent.mkdir(parents=True, exist_ok=True)
    with path.open("w", newline="", encoding="utf-8") as handle:
        writer = csv.DictWriter(handle, fieldnames=fields)
        writer.writeheader()
        writer.writerows(rows)


if __name__ == "__main__":
    urban = extract_urban()
    print(f"Urban prices: {len(urban)}")
