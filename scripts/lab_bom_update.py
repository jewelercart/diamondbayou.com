"""Build Lab Jewelry price files from the workbook's Full Matrix.

Column L (List Web Price) is the website/admin selling price.
"""

from __future__ import annotations

import csv
from pathlib import Path

from openpyxl import load_workbook


ROOT = Path(__file__).resolve().parents[1]
SOURCE = Path(r"C:\Users\HAMMAD\Downloads\Diamond_Bayou_Lab_Jewelry_5_Tier_With_Full_Matrix (1).xlsx")
OUT_CSV = ROOT / "import" / "pricing" / "lab-jewelry-prices.csv"
OUT_SQL = ROOT / "scripts" / "lab_bom_full_matrix_update_20261011.sql"
FIELDS = (
    "sku",
    "category",
    "sub_type",
    "manufacturer_cost_raw",
    "default_price_incl_shipping_cad",
    "list_web_price",
    "online_profit",
)


def clean(value):
    if value is None:
        return ""
    if isinstance(value, float):
        return format(value, ".10f").rstrip("0").rstrip(".")
    return str(value).strip()


def sql_text(value):
    return "'" + str(value).replace("\\", "\\\\").replace("'", "''") + "'"


def extract_rows():
    workbook = load_workbook(SOURCE, read_only=True, data_only=True, keep_links=False)
    sheet = workbook["Full Matrix"]
    rows = []
    seen = set()
    iterator = sheet.iter_rows(values_only=True)
    headers = [clean(value) for value in next(iterator)]
    index = {name: position for position, name in enumerate(headers)}
    required = (
        "Style No",
        "Category",
        "Sub-Type",
        "Manufacturer Cost (Raw)",
        "Default Price (incl. Shipping + CAD)",
        "List Web Price",
        "Online $/Profit",
    )
    missing = [name for name in required if name not in index]
    if missing:
        raise ValueError("Full Matrix missing columns: " + ", ".join(missing))
    if index["List Web Price"] != 11:
        raise ValueError("Full Matrix List Web Price is not column L")
    for values in iterator:
        sku = clean(values[index["Style No"]]).upper()
        if not sku:
            continue
        if sku in seen:
            raise ValueError(f"Duplicate Full Matrix SKU: {sku}")
        seen.add(sku)
        price = clean(values[index["List Web Price"]])
        if not price:
            raise ValueError(f"Missing column L price: {sku}")
        rows.append({
            "sku": sku,
            "category": clean(values[index["Category"]]),
            "sub_type": clean(values[index["Sub-Type"]]),
            "manufacturer_cost_raw": clean(values[index["Manufacturer Cost (Raw)"]]),
            "default_price_incl_shipping_cad": clean(values[index["Default Price (incl. Shipping + CAD)"]]),
            "list_web_price": price,
            "online_profit": clean(values[index["Online $/Profit"]]),
        })
    workbook.close()
    return rows


def write_csv(rows):
    OUT_CSV.parent.mkdir(parents=True, exist_ok=True)
    with OUT_CSV.open("w", newline="", encoding="utf-8") as handle:
        writer = csv.DictWriter(handle, fieldnames=FIELDS)
        writer.writeheader()
        writer.writerows(rows)
    return len(rows)


def write_sql(rows):
    lines = [
        "-- Lab Jewelry Full Matrix update using column L (List Web Price)",
        "-- Source: Diamond_Bayou_Lab_Jewelry_5_Tier_With_Full_Matrix (1).xlsx",
        "-- Updates admin and website prices in lab_jewelry_products.",
        "START TRANSACTION;",
        "CREATE TABLE IF NOT EXISTS `lab_jewelry_products_backup_bom_20261011` AS",
        "SELECT * FROM `lab_jewelry_products`;",
        "DROP TEMPORARY TABLE IF EXISTS `tmp_lab_bom_20261011`;",
        "CREATE TEMPORARY TABLE `tmp_lab_bom_20261011` (",
        "  `sku` VARCHAR(191) NOT NULL PRIMARY KEY,",
        "  `category` VARCHAR(40) NOT NULL,",
        "  `sub_type` VARCHAR(100) NULL,",
        "  `manufacturer_cost_raw` DECIMAL(14,2) NULL,",
        "  `default_price_incl_shipping_cad` DECIMAL(14,2) NULL,",
        "  `list_web_price` DECIMAL(14,2) NOT NULL,",
        "  `online_profit` DECIMAL(14,2) NULL",
        ") ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",
    ]
    chunk_size = 500
    for start in range(0, len(rows), chunk_size):
        chunk = rows[start:start + chunk_size]
        lines.append(
            "INSERT INTO `tmp_lab_bom_20261011` "
            "(`sku`,`category`,`sub_type`,`manufacturer_cost_raw`,"
            "`default_price_incl_shipping_cad`,`list_web_price`,`online_profit`) VALUES"
        )
        values = []
        for row in chunk:
            numeric = []
            for key in (
                "manufacturer_cost_raw",
                "default_price_incl_shipping_cad",
                "list_web_price",
                "online_profit",
            ):
                numeric.append(row[key] if row[key] != "" else "NULL")
            values.append(
                "(" + ",".join((
                    sql_text(row["sku"]),
                    sql_text(row["category"]),
                    sql_text(row["sub_type"]),
                    *numeric,
                )) + ")"
            )
        lines.append(",\n".join(values) + ";")
    lines.extend((
        "UPDATE `lab_jewelry_products` AS p",
        "INNER JOIN `tmp_lab_bom_20261011` AS b ON UPPER(TRIM(p.`sku`)) = b.`sku`",
        "SET p.`category` = b.`category`,",
        "    p.`sub_type` = b.`sub_type`,",
        "    p.`manufacturer_cost_raw` = b.`manufacturer_cost_raw`,",
        "    p.`default_price_incl_shipping_cad` = b.`default_price_incl_shipping_cad`,",
        "    p.`list_web_price` = b.`list_web_price`,",
        "    p.`online_profit` = b.`online_profit`;",
        "SELECT ROW_COUNT() AS updated_products;",
        "SELECT COUNT(*) AS unmatched_bom_skus",
        "FROM `tmp_lab_bom_20261011` b",
        "LEFT JOIN `lab_jewelry_products` p ON UPPER(TRIM(p.`sku`)) = b.`sku`",
        "WHERE p.`sku` IS NULL;",
        "COMMIT;",
    ))
    OUT_SQL.write_text("\n".join(lines) + "\n", encoding="utf-8")


if __name__ == "__main__":
    updated_rows = extract_rows()
    total_rows = write_csv(updated_rows)
    write_sql(updated_rows)
    print(f"Full Matrix rows: {len(updated_rows)}")
    print(f"Authoritative CSV rows: {total_rows}")
    print(f"CSV: {OUT_CSV}")
    print(f"SQL: {OUT_SQL}")
