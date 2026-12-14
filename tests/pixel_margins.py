import pymupdf
import numpy as np

doc = pymupdf.open("tests/sample_target.pdf")
pt_to_mm = 25.4 / 72.0

for pno, page in enumerate(doc):
    # Render page at 300 DPI for high precision
    pix = page.get_pixmap(dpi=300)
    img_array = np.frombuffer(pix.samples, dtype=np.uint8).reshape(pix.height, pix.width, pix.n)
    
    # Convert to grayscale if RGB
    if pix.n >= 3:
        gray = 0.299 * img_array[:, :, 0] + 0.587 * img_array[:, :, 1] + 0.114 * img_array[:, :, 2]
    else:
        gray = img_array[:, :, 0]
        
    # Find bounding box of non-white pixels (threshold < 240)
    dark_pixels = np.where(gray < 220)
    if len(dark_pixels[0]) > 0:
        min_y_px = np.min(dark_pixels[0])
        max_y_px = np.max(dark_pixels[0])
        min_x_px = np.min(dark_pixels[1])
        max_x_px = np.max(dark_pixels[1])
        
        dpi = 300.0
        # Convert px to pt (1 pt = dpi / 72 px)
        min_x_pt = min_x_px * 72.0 / dpi
        max_x_pt = max_x_px * 72.0 / dpi
        min_y_pt = min_y_px * 72.0 / dpi
        max_y_pt = max_y_px * 72.0 / dpi
        
        top_margin_mm = min_y_pt * pt_to_mm
        bottom_margin_mm = (page.rect.height - max_y_pt) * pt_to_mm
        left_margin_mm = min_x_pt * pt_to_mm
        right_margin_mm = (page.rect.width - max_x_pt) * pt_to_mm
        
        print(f"\n--- PAGE {pno+1} VISUAL BOUNDS & MARGINS (300 DPI) ---")
        print(f"Page Size: {page.rect.width*pt_to_mm:.2f} mm x {page.rect.height*pt_to_mm:.2f} mm")
        print(f"Top Margin:    {top_margin_mm:.2f} mm ({min_y_pt:.2f} pt)")
        print(f"Bottom Margin: {bottom_margin_mm:.2f} mm ({(page.rect.height - max_y_pt):.2f} pt)")
        print(f"Left Margin:   {left_margin_mm:.2f} mm ({min_x_pt:.2f} pt)")
        print(f"Right Margin:  {right_margin_mm:.2f} mm ({(page.rect.width - max_x_pt):.2f} pt)")

    # Also detect outer border frame lines if any
    # Look for dark horizontal and vertical lines
    horiz_proj = np.mean(gray < 180, axis=1) # fraction of dark pixels per row
    vert_proj = np.mean(gray < 180, axis=0)  # fraction of dark pixels per col
    
    # Rows with high density (> 40% dark line across width)
    line_rows = np.where(horiz_proj > 0.4)[0]
    line_cols = np.where(vert_proj > 0.4)[0]
    
    print(f"Detected {len(line_rows)} solid horizontal line rows and {len(line_cols)} vertical line cols.")
    if len(line_rows) >= 2 and len(line_cols) >= 2:
        frame_top_mm = (line_rows[0] * 72.0 / dpi) * pt_to_mm
        frame_bottom_mm = (page.rect.height - (line_rows[-1] * 72.0 / dpi)) * pt_to_mm
        frame_left_mm = (line_cols[0] * 72.0 / dpi) * pt_to_mm
        frame_right_mm = (page.rect.width - (line_cols[-1] * 72.0 / dpi)) * pt_to_mm
        print(f"Outer Frame Borders:")
        print(f"  Frame Top:    {frame_top_mm:.2f} mm")
        print(f"  Frame Bottom: {frame_bottom_mm:.2f} mm")
        print(f"  Frame Left:   {frame_left_mm:.2f} mm")
        print(f"  Frame Right:  {frame_right_mm:.2f} mm")
