import re
import math

pt_to_mm = 25.4 / 72.0

with open("tests/sample_target.pdf", "rb") as f:
    content = f.read()

# Find MediaBox, CropBox
mediaboxes = re.findall(rb'/MediaBox\s*\[\s*([\d\.\s-]+)\s*\]', content)
print(f"Found {len(mediaboxes)} MediaBoxes in raw stream:")
for mb in mediaboxes:
    nums = [float(x) for x in mb.split()]
    print(f"  MediaBox: {nums} -> Width: {nums[2]-nums[0]:.2f} pt ({ (nums[2]-nums[0])*pt_to_mm:.2f} mm), Height: {nums[3]-nums[1]:.2f} pt ({ (nums[3]-nums[1])*pt_to_mm:.2f} mm)")

cropboxes = re.findall(rb'/CropBox\s*\[\s*([\d\.\s-]+)\s*\]', content)
for cb in cropboxes:
    nums = [float(x) for x in cb.split()]
    print(f"  CropBox: {nums}")
