import openpyxl
import json

wb = openpyxl.load_workbook('tests/speed_time_length_temp.xlsx', data_only=False)
wb_data = openpyxl.load_workbook('tests/speed_time_length_temp.xlsx', data_only=True)

def analyze_sheet(name):
    sheet = wb[name]
    sheet_val = wb_data[name]
    print(f"\n=================== DETAILED ANALYSIS: {name} ===================")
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
                yellow_str = f" [YELLOW COLOR: {color_str}]" if is_yellow else ""
                row_items.append(f"{coord}{formula_str}{calc_str}{yellow_str}")
        if row_items:
            print(f"R{r}: " + " | ".join(row_items))

print("ALL SHEETS:", wb.sheetnames)
analyze_sheet('Certificate')
analyze_sheet('Time')
