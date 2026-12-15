import glob, os, sys
from PIL import Image

n_ok = n_bad = 0
for f in sorted(glob.glob('shots/*.ppm')):
    out = f[:-4] + '.png'
    try:
        im = Image.open(f)
        im.thumbnail((1280, 1280))
        im.save(out, optimize=True)
        os.remove(f)
        n_ok += 1
    except Exception as e:
        print('fail', f, e)
        n_bad += 1
print(f'converted={n_ok} failed={n_bad}')
if n_ok == 0:
    sys.exit(1)