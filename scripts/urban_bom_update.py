"""Build the Urban Jewelry update from the client's BOM workbook (pendants, chains, bracelets).

Reads  BOM_Organized (22).xlsx  and writes
  * import/pricing/urban-jewelry-prices.csv   - the price file the weekly Odoo import applies
                                                (now carries the new titles and the Silver option)
  * scripts/urban_bom_update_20261008.sql     - run once in phpMyAdmin to update the live table now

What changes:
  * product_name  = the new title from the workbook's Products sheet
  * price_variations_json gets one more option per product: {"metal":"Silver","stone":<product stone>,"price":<Silver Retail Price>}
    (only where the workbook has a Silver Retail Price above zero)
Everything else (10K/14K/18K/Platinum prices, images, order, enabled/disabled) is left exactly as it is.
"""
import csv
import json
from pathlib import Path

import openpyxl

ROOT = Path(__file__).resolve().parents[1]
SRC = Path(r"C:/Users/HAMMAD/Downloads/BOM_Organized (22).xlsx")
OLD_CSV = ROOT / "import" / "pricing" / "urban-jewelry-prices.csv"
OUT_CSV = ROOT / "import" / "pricing" / "urban-jewelry-prices.csv"
OUT_SQL = ROOT / "scripts" / "urban_bom_update_20261008.sql"
DUMP = Path(r"C:/Users/HAMMAD/AppData/Local/Temp/claude/d--Diamond-Bayou-diamondbayou-com/4d60a3d7-dfe8-4869-9754-9e75cf73c30e/scratchpad/bom_dump.json")


def sql_text(value):
    return "'" + str(value).replace("\\", "\\\\").replace("'", "''") + "'"


def main():
    data = json.load(open(DUMP, encoding="utf8"))
    products, markup, matrix = data["products"], data["markup"], data["matrix"]

    old = {}
    with open(OLD_CSV, encoding="utf8", newline="") as handle:
        reader = csv.DictReader(handle)
        old_fields = reader.fieldnames
        for row in reader:
            old[row["sku"]] = row

    fields = list(old_fields)
    if "product_name" not in fields:
        fields.append("product_name")

    long_titles = [s for s, p in products.items() if len(p["name"]) > 225]
    if long_titles:
        raise SystemExit("Titles longer than the 225-character column: %s" % long_titles[:5])

    rows_out = []
    sql_titles = []
    sql_silver = []
    silver_count = 0
    for sku, p in products.items():
        base = old.get(sku)
        if base is None:
            raise SystemExit("SKU %s is not in the existing price file" % sku)
        variations = json.loads(base["price_variations_json"])
        variations = [v for v in variations if v.get("metal") != "Silver"]
        m = markup.get(sku, {})
        silver_by_stone = {"Natural Diamond": m.get("silver_nat", ""), "Lab Diamond": m.get("silver_lab", ""),
                           "Moissanite": m.get("silver_moi", ""), "N/A": m.get("silver_retail", "")}
        added = []
        seen = []
        for v in variations:
            if v["stone"] not in seen:
                seen.append(v["stone"])
        for stone in seen:
            try:
                value = float(silver_by_stone.get(stone, ""))
            except ValueError:
                value = 0.0
            if value > 0:
                added.append({"metal": "Silver", "stone": stone, "price": format(value, ".2f").rstrip("0").rstrip(".")})
        if added:
            variations.extend(added)
            silver_count += 1
            sql_silver.append((sku, added))
        row = dict(base)
        row["price_variations_json"] = json.dumps(variations, separators=(",", ":"))
        row["product_name"] = p["name"]
        rows_out.append(row)
        sql_titles.append((sku, p["name"]))

    with open(OUT_CSV, "w", encoding="utf-8", newline="") as handle:
        writer = csv.DictWriter(handle, fieldnames=fields)
        writer.writeheader()
        writer.writerows(rows_out)

    lines = []
    lines.append("-- Urban Jewelry BOM update (pendants, chains, bracelets) from BOM_Organized (22).xlsx")
    lines.append("-- Run once on the live database in phpMyAdmin. Safe to run twice.")
    lines.append("-- 1) new titles for %d products   2) Silver option added to %d products" % (len(sql_titles), len(sql_silver)))
    lines.append("")
    lines.append("DROP PROCEDURE IF EXISTS urban_bom_add_col;")
    lines.append("DELIMITER $$")
    lines.append("CREATE PROCEDURE urban_bom_add_col()")
    lines.append("BEGIN")
    lines.append("  IF NOT EXISTS (SELECT 1 FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'urban_jewelry' AND COLUMN_NAME = 'price_variations_json') THEN")
    lines.append("    ALTER TABLE `urban_jewelry` ADD COLUMN `price_variations_json` LONGTEXT NULL;")
    lines.append("  END IF;")
    lines.append("END$$")
    lines.append("DELIMITER ;")
    lines.append("CALL urban_bom_add_col();")
    lines.append("DROP PROCEDURE urban_bom_add_col;")
    lines.append("")
    lines.append("-- Back up what is about to change (only created once)")
    lines.append("CREATE TABLE IF NOT EXISTS `urban_jewelry_backup_bom_20261008` AS SELECT id, sku, product_name, price_variations_json FROM `urban_jewelry`;")
    lines.append("")
    lines.append("-- 1) Titles")
    for sku, name in sql_titles:
        lines.append("UPDATE `urban_jewelry` SET `product_name` = %s WHERE `sku` = %s;" % (sql_text(name), sql_text(sku)))
    lines.append("")
    lines.append("-- 2) Silver option (added to the end of each product's price list; skipped if it is already there)")
    for sku, options in sql_silver:
        addition = "," + ",".join(json.dumps(o, separators=(",", ":")) for o in options) + "]"
        lines.append(
            "UPDATE `urban_jewelry` SET `price_variations_json` = CONCAT(LEFT(`price_variations_json`, CHAR_LENGTH(`price_variations_json`) - 1), %s) "
            "WHERE `sku` = %s AND `price_variations_json` LIKE '[%%]' AND `price_variations_json` NOT LIKE '%%\"Silver\"%%';"
            % (sql_text(addition), sql_text(sku)))
    OUT_SQL.write_text("\n".join(lines) + "\n", encoding="utf8")
    print("products:", len(products), "| titles:", len(sql_titles), "| with silver:", silver_count)
    print("wrote", OUT_CSV, OUT_CSV.stat().st_size, "bytes")
    print("wrote", OUT_SQL, OUT_SQL.stat().st_size, "bytes")


if __name__ == "__main__":
    main()
