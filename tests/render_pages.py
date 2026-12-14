import pymupdf
import os

doc = pymupdf.open("tests/sample_target.pdf")
out_dir = "C:/Users/shaki/.gemini/antigravity-ide/brain/d26d9f58-d9b4-43f2-9349-a374dbf30764"

for i, page in enumerate(doc):
    pix = page.get_pixmap(dpi=150)
    out_file = os.path.join(out_dir, f"sample_target_page_{i+1}.png")
    pix.save(out_file)
    print(f"Saved: {out_file}")
