import urllib.request
import os

file_id = "1e5erjsj3zBnBC7ZJ_dh0jModL08Et1hU"
download_url = f"https://drive.google.com/uc?export=download&id={file_id}"
out_path = "tests/sample_target.pdf"

os.makedirs("tests", exist_ok=True)
print("Downloading PDF...")
req = urllib.request.Request(download_url, headers={'User-Agent': 'Mozilla/5.0'})
try:
    with urllib.request.urlopen(req) as resp, open(out_path, 'wb') as f:
        f.write(resp.read())
    print(f"Downloaded successfully: {os.path.getsize(out_path)} bytes")
except Exception as e:
    print(f"Direct download error: {e}")
