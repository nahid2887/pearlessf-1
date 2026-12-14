import pymupdf

doc = pymupdf.open("tests/sample_target.pdf")
pt_to_mm = 25.4 / 72.0

for pno, page in enumerate(doc):
    pix = page.get_pixmap(dpi=150)
    w, h, n = pix.width, pix.height, pix.n
    samples = pix.samples
    
    min_x, max_x = w, 0
    min_y, max_y = h, 0
    
    # Analyze pixels
    for y in range(h):
        row_offset = y * w * n
        for x in range(w):
            idx = row_offset + x * n
            if n >= 3:
                r = samples[idx]
                g = samples[idx+1]
                b = samples[idx+2]
                val = (r + g + b) / 3.0
            else:
                val = samples[idx]
                
            if val < 200: # non-white content
                if x < min_x: min_x = x
                if x > max_x: max_x = x
                if y < min_y: min_y = y
                if y > max_y: max_y = y

    dpi = 150.0
    scale = (72.0 / dpi) * pt_to_mm
    
    top_mm = min_y * scale
    bottom_mm = (h - max_y) * scale
    left_mm = min_x * scale
    right_mm = (w - max_x) * scale
    
    print(f"\n================ PAGE {pno+1} MEASURED MARGINS ================")
    print(f"Page Width:  {page.rect.width * pt_to_mm:.2f} mm")
    print(f"Page Height: {page.rect.height * pt_to_mm:.2f} mm")
    print(f"Top Margin:    {top_mm:.2f} mm (approx {round(top_mm)}mm / {min_y * (72.0/dpi):.1f} pt)")
    print(f"Bottom Margin: {bottom_mm:.2f} mm (approx {round(bottom_mm)}mm / {(h - max_y) * (72.0/dpi):.1f} pt)")
    print(f"Left Margin:   {left_mm:.2f} mm (approx {round(left_mm)}mm / {min_x * (72.0/dpi):.1f} pt)")
    print(f"Right Margin:  {right_mm:.2f} mm (approx {round(right_mm)}mm / {(w - max_x) * (72.0/dpi):.1f} pt)")
