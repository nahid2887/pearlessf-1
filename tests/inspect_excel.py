import openpyxl
import json

wb = openpyxl.load_workbook('tests/speed_time_length_temp.xlsx', data_only=False)
print("Sheet names:", wb.sheetnames)

for name in wb.sheetnames:
    sheet = wb[name]
    print(f"\n=================== SHEET: {name} (max_row={sheet.max_row}, max_column={sheet.max_column}) ===================")
    for r in range(1, min(sheet.max_row + 1, 60)):
        row_vals = []
        for c in range(1, min(sheet.max_column + 1, 18)):
            cell = sheet.cell(row=r, column=c)
            v = cell.value
            fill = cell.fill
            is_yellow = False
            if fill and fill.start_color and fill.start_color.rgb:
                color_rgb = str(fill.start_color.rgb)
                # check if yellowish
                if 'FFFF' in color_rgb or 'FFEB' in color_rgb or 'FFF2' in color_rgb or 'FFC' in color_rgb:
                    is_yellow = True
            if v is not None:
                coord = cell.coordinate
                row_vals.append(f"{coord}: {v}{' [YELLOW]' if is_yellow else ''}")
        if row_vals:
            print(f"Row {r}: " + " | ".join(row_vals))
