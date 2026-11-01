"""Refresh Urban storefront prices from the updated five-tier BOM.

The category BOM tabs own each SKU's updated default cost. The Full Price
Matrix contains older variant costs, so preserve only each variant's cost
difference from its default and rebase it onto the updated category cost.
Never copy the stale matrix Retail Price column.
"""
import csv
import json
from decimal import Decimal, InvalidOperation, ROUND_HALF_UP
from pathlib import Path

from openpyxl import load_workbook

ROOT = Path(__file__).resolve().parents[1]
SOURCE = Path(r"C:\Users\HAMMAD\Downloads\Diamond_Bayou_BOM_5_Tier_Updated.xlsx")
PRICE_CSV = ROOT / "import" / "pricing" / "urban-jewelry-prices.csv"
SQL_OUT = ROOT / "output" / "urban-jewelry-5-tier-update.sql"


def number(value):
    try:
        return Decimal(str(value))
    except (ValueError, TypeError, InvalidOperation):
        return None


def five_tier(cost):
    rate = (Decimal("1.85") if cost < 500 else Decimal("1.75") if cost < 1000
            else Decimal("1.65") if cost < 2000 else Decimal("1.50") if cost < 4000
            else Decimal("1.40"))
    return (cost * rate).quantize(Decimal("1"), rounding=ROUND_HALF_UP)


def price_text(value):
    return format(value, "f")


def sql_text(value):
    return "'" + str(value).replace("\\", "\\\\").replace("'", "''") + "'"


def records(sheet, header_row):
    values = sheet.iter_rows(min_row=header_row, values_only=True)
    headers = [str(value).strip() if value is not None else "" for value in next(values)]
    for row in values:
        if row[0] is not None:
            yield dict(zip(headers, row))


def main():
    if not SOURCE.exists():
        raise SystemExit("Updated BOM workbook is missing")
    workbook = load_workbook(SOURCE, read_only=True, data_only=True)
    products = {}
    for row in records(workbook["Products"], 1):
        sku = str(row.get("Style No") or "").strip()
        if sku:
            products[sku] = row

    matrix = {}
    for row in records(workbook["Full Price Matrix"], 4):
        sku = str(row.get("Style No") or "").strip()
        metal = str(row.get("Metal Option") or "").strip()
        stone = str(row.get("Stone Type") or "").strip()
        cost = number(row.get("Total Cost"))
        if sku and metal and stone and cost is not None and cost > 0:
            matrix[(sku, metal.casefold(), stone.casefold())] = cost

    category_costs = {}
    for sheet_name in ("BOM Markup Pendants", "BOM Markup Chains", "BOM Markup Bracelets"):
        for row in workbook[sheet_name].iter_rows(min_row=5, values_only=True):
            sku = str(row[0] or "").strip()
            cost = number(row[7])
            if sku and cost is not None and cost > 0:
                if sku in category_costs and category_costs[sku] != cost:
                    raise ValueError("Conflicting updated costs for " + sku)
                category_costs[sku] = cost

    with PRICE_CSV.open(newline="", encoding="utf-8-sig") as handle:
        reader = csv.DictReader(handle)
        fields = reader.fieldnames
        existing = list(reader)

    changed = []
    missing = []
    unpriced = []
    for row in existing:
        sku = row["sku"]
        product = products.get(sku)
        if product is None:
            missing.append(sku)
            continue
        category_cost = category_costs.get(sku)
        default_key = (sku, row["default_metal_option"].casefold(), row["default_stone_type"].casefold())
        old_default_cost = matrix.get(default_key)
        if category_cost is None or old_default_cost is None:
            raise ValueError("Missing updated/default BOM cost for " + sku)
        cost_adjustment = category_cost - old_default_cost
        options = json.loads(row["price_variations_json"])
        updated = []
        for option in options:
            key = (sku, str(option["metal"]).casefold(), str(option["stone"]).casefold())
            base_cost = matrix.get(key)
            if base_cost is None:
                # Silver is priced on the category BOM tab and is absent from
                # Full Price Matrix; retain its workbook-approved existing price.
                if str(option["metal"]).casefold() != "silver":
                    raise ValueError("Missing BOM cost for " + repr(key))
                updated.append(option)
                continue
            option = dict(option)
            updated_cost = base_cost + cost_adjustment
            if updated_cost <= 0:
                unpriced.append(key)
                updated.append(option)
                continue
            option["price"] = price_text(five_tier(updated_cost))
            updated.append(option)

        default = next((option for option in updated
                        if str(option["metal"]).casefold() == row["default_metal_option"].casefold()
                        and str(option["stone"]).casefold() == row["default_stone_type"].casefold()), None)
        if default is None:
            raise ValueError("Default option missing for " + sku)
        if Decimal(str(default["price"])) != five_tier(category_cost):
            raise ValueError("Default does not match category BOM for " + sku)
        row["default_price_incl_shipping_cad"] = str(default["price"])
        row["list_web_price"] = str(default["price"])
        row["price_variations_json"] = json.dumps(updated, separators=(",", ":"))
        changed.append(row)

    if missing:
        raise ValueError("Products absent from updated BOM: " + ", ".join(missing[:10]))
    target = next((row for row in existing if row["sku"] == "PND-10363"), None)
    if target is None or Decimal(target["list_web_price"]) != 1078:
        raise ValueError("PND-10363 must price at $1,078; got " + repr(target))

    with PRICE_CSV.open("w", newline="", encoding="utf-8") as handle:
        writer = csv.DictWriter(handle, fieldnames=fields)
        writer.writeheader()
        writer.writerows(existing)

    SQL_OUT.parent.mkdir(parents=True, exist_ok=True)
    with SQL_OUT.open("w", encoding="utf-8") as handle:
        handle.write("-- Updated five-tier Urban prices. Run once in phpMyAdmin; repeatable.\n")
        handle.write("-- The CSV applies the same prices on the next Odoo import.\n")
        handle.write("CREATE TABLE IF NOT EXISTS `urban_jewelry_backup_5_tier_20261017` AS"
                     " SELECT `id`,`sku`,`default_price_incl_shipping_cad`,`list_web_price`,"
                     "`price`,`price_variations_json`,`is_enabled` FROM `urban_jewelry`;\n")
        for row in changed:
            handle.write("UPDATE `urban_jewelry` SET `default_price_incl_shipping_cad`={price},"
                         "`list_web_price`={price},`price`={price},`price_variations_json`={options}"
                         " WHERE `sku`={sku};\n".format(
                             price=sql_text(row["list_web_price"]),
                             options=sql_text(row["price_variations_json"]),
                             sku=sql_text(row["sku"])))
    workbook.close()
    print("Updated", len(changed), "Urban products; PND-10363:", target["list_web_price"])
    print("Kept", len(unpriced), "non-default options whose rebased cost was nonpositive")
    print("CSV:", PRICE_CSV)
    print("SQL:", SQL_OUT)


if __name__ == "__main__":
    main()
