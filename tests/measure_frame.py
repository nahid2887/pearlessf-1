import pymupdf

doc = pymupdf.open("tests/sample_target.pdf")
pt_to_mm = 25.4 / 72.0

for pno, page in enumerate(doc):
    pix = page.get_pixmap(dpi=150)
    w, h, n = pix.width, pix.height, pix.n
    samples = pix.samples
    
    # We want to find the main outer border rectangle of the certificate content
    # Let's find horizontal lines and vertical lines in the image
    # A horizontal line has many dark pixels (> 100 pixels wide) in a single row
    
    dark_grid = []
    for y in range(h):
        row = []
        row_offset = y * w * n
        for x in range(w):
            idx = row_offset + x * n
            val = (samples[idx] + samples[idx+1] + samples[idx+2]) / 3.0 if n >= 3 else samples[idx]
            row.append(1 if val < 160 else 0)
        dark_grid.append(row)
        
    # Check vertical margin of main table box:
    # Scan from top (y=0 to h/3) to find first strong horizontal border
    top_border_y = None
    for y in range(int(h * 0.05), int(h * 0.4)):
        if sum(dark_grid[y]) > w * 0.5: # 50% width line
            top_border_y = y
            break
            
    # Scan from bottom to find bottom border
    bottom_border_y = None
    for y in range(h - 1, int(h * 0.7), -1):
        if sum(dark_grid[y]) > w * 0.5:
            bottom_border_y = y
            break
            
    # Scan left border
    left_border_x = None
    for x in range(int(w * 0.02), int(w * 0.3)):
        col_sum = sum(dark_grid[y][x] for y in range(int(h * 0.2), int(h * 0.8)))
        if col_sum > h * 0.3:
            left_border_x = x
            break
            
    # Scan right border
    right_border_x = None
    for x in range(w - 1, int(w * 0.7), -1):
        col_sum = sum(dark_grid[y][x] for y in range(int(h * 0.2), int(h * 0.8)))
        if col_sum > h * 0.3:
            right_border_x = x
            break

    dpi = 150.0
    scale = (72.0 / dpi) * pt_to_mm
    
    print(f"\n--- Page {pno+1} Main Grid/Table Frame Analysis ---")
    if top_border_y:
        print(f"Top Frame Line:    {top_border_y * scale:.2f} mm ({top_border_y * 72.0 / dpi:.1f} pt from page top)")
    if bottom_border_y:
        print(f"Bottom Frame Line: {(h - bottom_border_y) * scale:.2f} mm ({(h - bottom_border_y) * 72.0 / dpi:.1f} pt from page bottom)")
    if left_border_x:
        print(f"Left Frame Line:   {left_border_x * scale:.2f} mm ({left_border_x * 72.0 / dpi:.1f} pt from page left)")
    if right_border_x:
        print(f"Right Frame Line:  {(w - right_border_x) * scale:.2f} mm ({(w - right_border_x) * 72.0 / dpi:.1f} pt from page right)")
