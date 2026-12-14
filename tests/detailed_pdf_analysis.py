import pymupdf

doc = pymupdf.open("tests/sample_target.pdf")
pt_to_mm = 25.4 / 72.0

for pno, page in enumerate(doc):
    print(f"\n==================== DETAILED PAGE {pno+1} ANALYSIS ====================")
    print(f"Page Size: {page.rect.width:.2f} pt x {page.rect.height:.2f} pt ({page.rect.width*pt_to_mm:.2f} mm x {page.rect.height*pt_to_mm:.2f} mm)")
    
    # 1. Images
    images = page.get_images(full=True)
    print(f"\nImages ({len(images)}):")
    for img_info in images:
        xref = img_info[0]
        rects = page.get_image_rects(xref)
        for r in rects:
            print(f"  Image rect: x0={r.x0:.2f}, y0={r.y0:.2f}, x1={r.x1:.2f}, y1={r.y1:.2f} (w={r.width*pt_to_mm:.2f}mm, h={r.height*pt_to_mm:.2f}mm)")
            print(f"    Distance from Top: {r.y0*pt_to_mm:.2f} mm, Bottom: {(page.rect.height-r.y1)*pt_to_mm:.2f} mm, Left: {r.x0*pt_to_mm:.2f} mm, Right: {(page.rect.width-r.x1)*pt_to_mm:.2f} mm")

    # 2. Drawings / Rectangles / Tables
    drawings = page.get_drawings()
    print(f"\nDrawings count: {len(drawings)}")
    # Find outer bounding boxes
    rect_list = []
    for d in drawings:
        r = d["rect"]
        if r.width > 200 and r.height > 100:
            rect_list.append(r)
            print(f"  Large Drawing Rect: x0={r.x0:.2f} ({r.x0*pt_to_mm:.2f}mm), y0={r.y0:.2f} ({r.y0*pt_to_mm:.2f}mm), x1={r.x1:.2f} ({r.x1*pt_to_mm:.2f}mm), y1={r.y1:.2f} ({r.y1*pt_to_mm:.2f}mm)")
            print(f"    -> Margins: Top={r.y0*pt_to_mm:.2f} mm, Bottom={(page.rect.height-r.y1)*pt_to_mm:.2f} mm, Left={r.x0*pt_to_mm:.2f} mm, Right={(page.rect.width-r.x1)*pt_to_mm:.2f} mm")

    # 3. Text Blocks
    blocks = page.get_text("blocks")
    print(f"\nText Blocks count: {len(blocks)}")
    # Sort blocks by vertical position
    blocks_sorted = sorted(blocks, key=lambda b: b[1])
    
    top_block = blocks_sorted[0] if blocks_sorted else None
    bottom_block = blocks_sorted[-1] if blocks_sorted else None
    
    if top_block:
        print(f"  Top-most Text Block: y0={top_block[1]:.2f} pt ({top_block[1]*pt_to_mm:.2f} mm): {top_block[4][:60].strip()}")
    if bottom_block:
        print(f"  Bottom-most Text Block: y1={bottom_block[3]:.2f} pt (from bottom: {(page.rect.height-bottom_block[3])*pt_to_mm:.2f} mm): {bottom_block[4][:60].strip()}")
        
    left_most = min(b[0] for b in blocks) if blocks else 0
    right_most = max(b[2] for b in blocks) if blocks else page.rect.width
    print(f"  Left-most Text: x0={left_most:.2f} pt ({left_most*pt_to_mm:.2f} mm)")
    print(f"  Right-most Text: x1={right_most:.2f} pt (from right: {(page.rect.width-right_most)*pt_to_mm:.2f} mm)")
