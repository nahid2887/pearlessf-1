import zlib
import re

pt_to_mm = 25.4 / 72.0
page_width_pt = 595.20
page_height_pt = 841.68

with open("tests/sample_target.pdf", "rb") as f:
    pdf_data = f.read()

# Find all stream ... endstream blocks
stream_pattern = re.compile(rb'stream[\r\n]+([\s\S]*?)[\r\n]+endstream')
streams = stream_pattern.findall(pdf_data)

print(f"Total streams found: {len(streams)}")

decompressed_streams = []
for i, s in enumerate(streams):
    try:
        dec = zlib.decompress(s)
        decompressed_streams.append(dec)
        print(f"Stream {i+1} decompressed: {len(dec)} bytes")
    except Exception:
        pass

all_text = b"\n".join(decompressed_streams).decode('latin1', errors='ignore')

# Let's inspect rectangle operations: x y w h re
rect_matches = re.findall(r'([\d\.\-]+)\s+([\d\.\-]+)\s+([\d\.\-]+)\s+([\d\.\-]+)\s+re', all_text)
print(f"\nFound {len(rect_matches)} rectangle commands (re):")

large_rects = []
for m in rect_matches:
    x, y, w, h = [float(val) for val in m]
    if w > 200 and h > 100:
        # In PDF coordinates, origin (0,0) is bottom-left
        left = x
        right = page_width_pt - (x + w)
        top = page_height_pt - (y + h)
        bottom = y
        large_rects.append((x, y, w, h, top, bottom, left, right))
        print(f"Large Rect: x={x:.2f}, y={y:.2f}, w={w:.2f}, h={h:.2f}")
        print(f"  Margins: Top={top:.2f} pt ({top*pt_to_mm:.2f} mm), Bottom={bottom:.2f} pt ({bottom*pt_to_mm:.2f} mm), Left={left:.2f} pt ({left*pt_to_mm:.2f} mm), Right={right:.2f} pt ({right*pt_to_mm:.2f} mm)")

# Also check transformation matrices or line commands (m, l)
lines_m = re.findall(r'([\d\.\-]+)\s+([\d\.\-]+)\s+m\s+([\d\.\-]+)\s+([\d\.\-]+)\s+l', all_text)
print(f"\nFound {len(lines_m)} direct line commands:")
for lm in lines_m:
    x1, y1, x2, y2 = [float(val) for val in lm]
    if abs(x1 - x2) > 300 or abs(y1 - y2) > 300:
        print(f"Long Line: ({x1:.2f}, {y1:.2f}) -> ({x2:.2f}, {y2:.2f})")
        top1 = page_height_pt - y1
        top2 = page_height_pt - y2
        print(f"  Positions from top: {top1*pt_to_mm:.2f} mm, {top2*pt_to_mm:.2f} mm; from left: {x1*pt_to_mm:.2f} mm, {x2*pt_to_mm:.2f} mm")

# Also search text matrices: [a b c d e f] Tm or x y Td
tm_matches = re.findall(r'([\d\.\-]+)\s+([\d\.\-]+)\s+([\d\.\-]+)\s+([\d\.\-]+)\s+([\d\.\-]+)\s+([\d\.\-]+)\s+Tm', all_text)
td_matches = re.findall(r'([\d\.\-]+)\s+([\d\.\-]+)\s+Td', all_text)

min_x_text = 9999
max_x_text = -9999
min_y_text = 9999 # bottom-left in PDF
max_y_text = -9999

for tm in tm_matches:
    e = float(tm[4]) # x
    f = float(tm[5]) # y
    if 0 < e < page_width_pt and 0 < f < page_height_pt:
        min_x_text = min(min_x_text, e)
        max_x_text = max(max_x_text, e)
        min_y_text = min(min_y_text, f)
        max_y_text = max(max_y_text, f)

print(f"\nText Coordinates range in PDF coordinate space:")
print(f"  X: {min_x_text:.2f} to {max_x_text:.2f} -> Left Margin: {min_x_text*pt_to_mm:.2f} mm, Right Margin: {(page_width_pt - max_x_text)*pt_to_mm:.2f} mm")
print(f"  Y: {min_y_text:.2f} to {max_y_text:.2f} -> Top Margin: {(page_height_pt - max_y_text)*pt_to_mm:.2f} mm, Bottom Margin: {min_y_text*pt_to_mm:.2f} mm")
