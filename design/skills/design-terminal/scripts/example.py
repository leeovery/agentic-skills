#!/usr/bin/env python3
"""A sample screen drawn with termgrid: a made-up tool, harbour, deploying, with
a panel of its services under the run. It touches most of what a frame needs:
bold, faint, a 24-bit accent, the terminal's own colours, a selected row's
band, a rail of box drawing, a bar in eighths, a braille spinner and a box.

    python3 example.py [out dir] [page id] [file id]

It writes the round to the out dir (./termgrid-sample by default), then reads
the .ansi it wrote back and holds it to the canvas, cell for cell, and runs
the width checks.
"""
import os
import sys

sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
import termgrid as tg  # noqa: E402

STYLES = {
    'accent': tg.pen('#7DCFB6'),
    'accent.bold': tg.pen('#7DCFB6', bold=True),
    'bold': tg.pen(bold=True),
    'dim': tg.pen(faint=True),
    'good': tg.pen('green'),
    'warn': tg.pen('yellow'),
    'bad': tg.pen('red'),
    'bad.bold': tg.pen('red', bold=True),
}
SELECTED = '#3E4A5B'
SERVICES = [('api', '3 replicas', '●', 'healthy', 'good'),
            ('worker', '2 replicas', '▲', 'draining', 'warn'),
            ('cron', '1 replica', '✗', 'failed', 'bad')]
NAMES = [s[0] for s in SERVICES] + ['storefront']


def sample(width=80, height=24):
    c = tg.Canvas(width, height, STYLES)
    edge = width - 1  # a one-cell margin either side
    where = tg.cut_left('~/projects/storefront', edge - 26)
    c.line(0, ' {accent.bold|harbour} {dim|─} deploy»{dim|' + where + ' · v0.4.1}', right=edge)

    c.line(2, ' {accent|◇} {bold|main}  {dim|7c1e0b4}')
    stages = [
        ('●', 'build', '3 images · 41 MB', '12.4s', 'accent'),
        ('●', 'test', '218 passed · 0 failed', '8.1s', 'accent'),
        ('⠋', 'push', '2 of 3 images', '0:07', 'accent'),
        ('○', 'migrate', '4 pending', '', 'dim'),
        ('○', 'release', 'blue → green', '', 'dim'),
    ]
    y = 3
    for mark, name, detail, took, style in stages:
        live = mark == '⠋'
        c.put(1, y, '┆' if style == 'dim' else '│', 'dim' if style == 'dim' else 'accent')
        y += 1
        c.put(1, y, mark, style)
        c.put(3, y, name, 'dim' if style == 'dim' else 'bold')
        c.put(14, y, detail, 'dim' if style == 'dim' or live else None)
        if live:
            c.bar(29, y, min(20, edge - 36), 0.71, 'accent', track='░', track_style='dim')
        if took:
            c.right(edge, y, [(took, 'dim')])
        y += 1
    c.put(1, y, '┆', 'dim')
    c.line(y + 1, ' {dim|◆} {dim|v0.4.1  waiting}')

    top = y + 3
    c.box(1, top, edge - 1, len(SERVICES) + 2, 'dim', title='SERVICES', title_style='bold')
    for i, (name, replicas, mark, state, ink) in enumerate(SERVICES):
        r = top + 1 + i
        c.put(3, r, '▸' if i == 0 else ' ', 'accent.bold')
        c.put(5, r, name, 'bold' if i == 0 else None)
        c.put(16, r, replicas, 'dim')
        c.put(30, r, mark, ink)
        c.put(32, r, state, ink)
        if i == 0:
            c.band(r, SELECTED, 2, edge - 1)
    c.line(height - 1, ' {accent.bold|↑↓} {dim|move}   {accent.bold|⏎} {dim|open}   '
                       '{accent.bold|/} {dim|find}   {accent.bold|q} {dim|quit}')
    return c


def main(argv):
    if argv and argv[0] in ('-h', '--help'):
        print(__doc__.strip())
        return 0
    out = argv[0] if argv else 'termgrid-sample'
    r = tg.Round(out, area='sample', theme=tg.NORDFOX)
    c = sample()
    r.add('sample-80x24', c, 'harbour deploying, its services under the run')
    r.write(argv[1:3])

    with open(os.path.join(out, 'frames', 'sample-80x24.ansi')) as f:
        back = tg.read_ansi(f.read())
    diffs = tg.compare(c, back)
    print(tg.describe('sample-80x24.ansi read back', diffs) if diffs else
          'sample-80x24.ansi reads back to the canvas, cell for cell')
    breaks = tg.sweep(c, NAMES)
    print('width checks: ' + ('; '.join(f'{rule}, {shown}' for rule, shown in breaks) or 'none broken'))
    return 1 if diffs else 0


if __name__ == '__main__':
    sys.exit(main(sys.argv[1:]))
