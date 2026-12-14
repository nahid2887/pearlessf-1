import openpyxl
import json

wb = openpyxl.load_workbook('tests/speed_time_length_temp.xlsx', data_only=False)
wb_data = openpyxl.load_workbook('tests/speed_time_length_temp.xlsx', data_only=True)

with open('tests/time_cert_utf8.txt', 'w', encoding='utf-8') as f:
    for name in ['Certificate', 'Time', 'Speed', 'Length', 'Temperature']:
        if name not in wb.sheetnames: continue
        sheet = wb[name]
        sheet_val = wb_data[name]
        f.write(f"\n=================== DETAILED ANALYSIS: {name} ===================\n")
        for r in range(1, sheet.max_row + 1):
            row_items = []
            for c in range(1, sheet.max_column + 1):
                cell = sheet.cell(row=r, column=c)
                cell_val = sheet_val.cell(row=r, column=c)
                v = cell.value
                val = cell_val.value
                fill = cell.fill
                is_yellow = False
                color_str = ""
                if fill and fill.start_color and fill.start_color.rgb:
                    color_str = str(fill.start_color.rgb)
                    if any(k in color_str for k in ['FFFF', 'FFEB', 'FFF2', 'FFC', 'FFFFFF00', '00FFFF00']):
                        is_yellow = True
                if v is not None or is_yellow:
                    coord = cell.coordinate
                    formula_str = f" [Formula: {v}]" if str(v).startswith('=') else f" [Value: {v}]"
                    calc_str = f" [Eval: {val}]" if str(v).startswith('=') else ""
                    yellow_str = f" [YELLOW: {color_str}]" if is_yellow else ""
                    row_items.append(f"{coord}{formula_str}{calc_str}{yellow_str}")
            if row_items:
                f.write(f"R{r}: " + " | ".join(row_items) + "\n")
print("Done writing tests/time_cert_utf8.txt")
