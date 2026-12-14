import json

with open('tachometer_analysis.json', 'r', encoding='utf-8') as f:
    data = json.load(f)

with open('parse_tacho_out.txt', 'w', encoding='utf-8') as out_f:
    for k, r_list in data.items():
        out_f.write(f"================ SHEET: {k} ================\n")
        for r in r_list:
            row_idx = r['row']
            if row_idx >= 25:
                cells = r['cells']
                line_parts = []
                for c_idx in range(1, 12):
                    key = f'C{c_idx}'
                    if key in cells:
                        v = cells[key]['val']
                        f_val = cells[key]['formula']
                        if f_val:
                            line_parts.append(f"C{c_idx}={v} (f={f_val})")
                        else:
                            line_parts.append(f"C{c_idx}={v}")
                out_f.write(f"R{row_idx:02d}: " + " | ".join(line_parts) + "\n")
print("Done writing to parse_tacho_out.txt")
