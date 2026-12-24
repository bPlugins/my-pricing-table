"""Compare two runs. Chromium rounds text widths to 1/64 px and may differ by one step between runs,
so lengths within 0.05px and faint anti-aliasing differences are ignored. Everything else is reported."""
import json, os, re, sys
from PIL import Image, ImageChops
a, b = sys.argv[1:3]
num = re.compile(r'-?\d+(?:\.\d+)?(?=px)')
def same(x, y):
    if x == y: return True
    if x is None or y is None or num.sub('#', x) != num.sub('#', y): return False
    return all(abs(float(i) - float(j)) <= 0.05 for i, j in zip(num.findall(x), num.findall(y)))
A, B = (json.load(open(os.path.join(d, 'computed.json'), encoding='utf8')) for d in (a, b))
bad = [(f, k, A.get(f, {}).get(k), B.get(f, {}).get(k)) for f in sorted(set(A) | set(B)) for k in sorted(set(A.get(f, {})) | set(B.get(f, {}))) if not same(A.get(f, {}).get(k), B.get(f, {}).get(k))]
print('computed style changes:', len(bad))
for r in bad[:25]: print('  ', ' | '.join(str(v)[:90] for v in r))
n, sa, sb = 0, os.path.join(a, 'shots'), os.path.join(b, 'shots')
for f in sorted(set(os.listdir(sa)) | set(os.listdir(sb))):
    x, y = os.path.join(sa, f), os.path.join(sb, f)
    if not (os.path.exists(x) and os.path.exists(y)): print('   missing', f); n += 1; continue
    i, j = Image.open(x).convert('RGB'), Image.open(y).convert('RGB')
    if i.size != j.size: print('   size changed', f, i.size, j.size); n += 1; continue
    px = sum(ImageChops.difference(i, j).convert('L').point(lambda v: 255 if v > 48 else 0).histogram()[255:])
    if px > 30: print('   changed', f, px, 'pixels'); n += 1
print('screenshots changed:', n)
sys.exit(1 if bad or n else 0)
