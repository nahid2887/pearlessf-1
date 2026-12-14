import pypdf
import os

pdf_path = "tests/sample_target.pdf"
reader = pypdf.PdfReader(pdf_path)

print(f"Total Pages: {len(reader.pages)}")

# 1 pt = 1/72 inch = 25.4 / 72 mm = 0.352777778 mm
pt_to_mm = 25.4 / 72.0

for i, page in enumerate(reader.pages):
    mb = page.mediabox
    cb = page.cropbox
    width_pt = float(mb.width)
    height_pt = float(mb.height)
    width_mm = width_pt * pt_to_mm
    height_mm = height_pt * pt_to_mm
    print(f"\n--- PAGE {i+1} ---")
    print(f"Dimensions: {width_pt:.2f} pt x {height_pt:.2f} pt ({width_mm:.2f} mm x {height_mm:.2f} mm)")
    print(f"MediaBox: [{mb.left:.2f}, {mb.bottom:.2f}, {mb.right:.2f}, {mb.top:.2f}]")
    print(f"CropBox: [{cb.left:.2f}, {cb.bottom:.2f}, {cb.right:.2f}, {cb.top:.2f}]")

# Let's inspect drawing paths / rects / text positions using pdfplumber or pypdf or PyMuPDF / fitz if available
try:
    import fitz # PyMuPDF
    doc = fitz.open(pdf_path)
    for i, page in enumerate(doc):
        print(f"\n[PyMuPDF] Page {i+1} rect: {page.rect}")
        # Get bounding box of all drawings and text
        drawings = page.get_drawings()
        text_page = page.get_text("blocks")
        
        # Bounding box of content
        min_x = 9999
        min_y = 9999
        max_x = -9999
        max_y = -9999
        
        for d in drawings:
            r = d["rect"]
            if r.width > 0 and r.height > 0:
                min_x = min(min_x, r.x0)
                min_y = min(min_y, r.y0)
                max_x = max(max_x, r.x1)
                max_y = max(max_y, r.y1)
                
        for b in text_page:
            min_x = min(min_x, b[0])
            min_y = min(min_y, b[1])
            max_x = max(max_x, b[2])
            max_y = max(max_y, b[3])
            
        print(f"Content Bounding Box (points): x0={min_x:.2f}, y0={min_y:.2f}, x1={max_x:.2f}, y1={max_y:.2f}")
        top_margin_pt = min_y
        bottom_margin_pt = page.rect.height - max_y
        left_margin_pt = min_x
        right_margin_pt = page.rect.width - max_x
        
        print(f"Top Margin:    {top_margin_pt:.2f} pt ({top_margin_pt * pt_to_mm:.2f} mm)")
        print(f"Bottom Margin: {bottom_margin_pt:.2f} pt ({bottom_margin_pt * pt_to_mm:.2f} mm)")
        print(f"Left Margin:   {left_margin_pt:.2f} pt ({left_margin_pt * pt_to_mm:.2f} mm)")
        print(f"Right Margin:  {right_margin_pt:.2f} pt ({right_margin_pt * pt_to_mm:.2f} mm)")
        
        # Check outermost rectangle (usually table border)
        rects = [d["rect"] for d in drawings if d["rect"].width > page.rect.width * 0.7]
        if rects:
            outer = rects[0]
            for r in rects:
                if r.width * r.height > outer.width * outer.height:
                    outer = r
            print(f"Outer Border Box (points): x0={outer.x0:.2f}, y0={outer.y0:.2f}, x1={outer.x1:.2f}, y1={outer.y1:.2f}")
            print(f"Border Top:    {outer.y0:.2f} pt ({outer.y0 * pt_to_mm:.2f} mm)")
            print(f"Border Bottom: {(page.rect.height - outer.y1):.2f} pt ({((page.rect.height - outer.y1) * pt_to_mm):.2f} mm)")
            print(f"Border Left:   {outer.x0:.2f} pt ({outer.x0 * pt_to_mm:.2f} mm)")
            print(f"Border Right:  {(page.rect.width - outer.x1):.2f} pt ({((page.rect.width - outer.x1) * pt_to_mm):.2f} mm)")
except Exception as e:
    print(f"PyMuPDF not available or error: {e}")
