import openpyxl

wb = openpyxl.load_workbook('excel_check.xlsx', data_only=False)
sheet = wb['Pressure']

for r in range(35, 75):
    row_vals = [f"{cell.coordinate}: {cell.value}" for cell in sheet[r] if cell.value is not None]
    if row_vals:
        line = ' | '.join(row_vals)
        print(line.encode('ascii', errors='replace').decode('ascii'))
