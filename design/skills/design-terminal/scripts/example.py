#!/usr/bin/env python3
"""A round of one look, drawn with termgrid: a made-up tool, harbour, deploying
(a live view, so its frame holds the rows it prints and no more), and its
services (a full-screen view). They touch most of what a frame needs: bold,
faint, a 24-bit accent, the terminal's own colours, a chosen row's band, a rail
of box drawing, a bar in eighths, line bars, a braille spinner and a box.

    python3 example.py [out dir] [--paper | page id, file id]

It writes the round to the out dir (./termgrid-sample by default), then checks
each frame's layout, reads its .ansi back and holds it to the canvas, cell for
cell.
"""
import os
import sys

sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
import termgrid as tg  # noqa: E402

ACCENT = '#7DCFB6'
BAND = tg.mix(tg.NORDFOX.background, ACCENT, .22)
STYLES = {
    'accent': tg.pen(ACCENT),
    'accent.bold': tg.pen(ACCENT, bold=True),
    'bold': tg.pen(bold=True),
    'dim': tg.pen(faint=True),
    'good': tg.pen('green'),
    'warn': tg.pen('yellow'),
    'bad': tg.pen('red'),
}
SIZES = ((60, 24), (120, 40))
MOST = 100  # the live view's most width

# The sample data.
STAGES = [('●', 'build', '3 images · 41 MB', '12.4s'), ('●', 'test', '218 passed · 0 failed', '8.1s'),
          ('⠋', 'push', '2 of 3 images', '0:07'), ('○', 'migrate', '4 pending', ''), ('○', 'release', 'blue → green', '')]
SERVICES = [('api', 'good', '●', 'healthy', 3, .62), ('worker', 'warn', '▲', 'draining', 2, .18),
            ('cron', 'bad', '✗', 'failed', 1, 0)]
NAMES = [stage[1] for stage in STAGES] + [service[0] for service in SERVICES]


def header(c, edge, command):
    where = tg.cut_left('~/projects/storefront', edge - 30)
    c.line(0, f' {{accent.bold|harbour}} {{dim|─}} {command}»{{dim|{where} · v0.4.1}}', right=edge)


def deploy(width, height):
    """The deploy, mid-push, on a terminal width by height."""
    c = tg.Canvas(width, height, STYLES)
    edge = min(MOST, width - 1)  # nothing in the last column
    header(c, edge, 'deploy')
    c.line(2, ' {accent|◇} {bold|main}  {dim|7c1e0b4}')
    y = 3
    for mark, name, detail, took in STAGES:
        rail = 'dim' if mark == '○' else 'accent'
        c.put(1, y, '┆' if mark == '○' else '│', rail)
        c.put(1, y + 1, mark, rail)
        c.put(3, y + 1, name, 'dim' if mark == '○' else 'bold')
        c.put(12, y + 1, detail, None if mark == '●' else 'dim')
        if mark == '⠋':
            c.bar(27, y + 1, edge - 27 - 6, .71, 'accent', track_style='dim')
        c.right(edge, y + 1, [(took, 'dim')])
        y += 2
    c.put(1, y, '┆', 'dim')
    c.line(y + 1, ' {dim|◆ v0.4.1  waiting}')
    return c.trim()


def services(width, height):
    """The services, the first chosen."""
    c = tg.Canvas(width, height, STYLES)
    header(c, width - 1, 'services')
    c.box(1, 2, width - 2, len(SERVICES) + 2, 'dim', title='SERVICES', title_style='bold')
    for i, (name, ink, mark, state, replicas, load) in enumerate(SERVICES):
        y, chosen = 3 + i, i == 0
        c.put(3, y, '▸' if chosen else ' ', 'accent.bold')
        c.put(5, y, name, 'bold' if chosen else None)
        # On the band only the mark keeps its colour, as coloured and faint words are hard to read there.
        c.run(13, y, [(mark, ink), (f' {state}', None if chosen else ink)])
        c.right(28, y, [(f'×{replicas}', None if chosen else 'dim')])
        c.bar(31, y, width - 31 - 8, load, 'accent', track='─', track_style='dim', glyph='━')
        c.right(width - 3, y, [(f'{load:.0%}', None)])
    c.band(3, BAND, 2, width - 2)
    c.line(height - 1, ' {accent.bold|↑↓} {dim|move}   {accent.bold|⏎} {dim|open}   '
                       '{accent.bold|/} {dim|find}   {accent.bold|q} {dim|quit}')
    return c


def broken(c, live, height):
    if live:
        return tg.sweep(c, NAMES, view=(2, c.height - 1), most=MOST, height=height)
    return tg.sweep(c, NAMES, view=(2, height - 3), fills=True)


def main(argv):
    if argv and argv[0] in ('-h', '--help'):
        print(__doc__.strip())
        return 0
    out = argv[0] if argv else 'termgrid-sample'
    r = tg.Round(out, area='sample', theme=tg.NORDFOX)
    frames = []
    for row, (w, h) in enumerate(SIZES):
        for name, draw, what in (('deploy', deploy, 'mid-push'), ('services', services, 'at rest')):
            key, c = f'rail-{name}-{w}x{h}', draw(w, h)
            r.add(key, c, f'Rail · {w}×{h} · {name}, {what}', row=row)
            frames.append((key, c, draw is deploy, h))
    r.write(argv[1:])

    failed = False
    for key, c, live, h in frames:
        diffs = tg.compare(c, tg.read_file(os.path.join(out, 'frames', f'{key}.ansi')))
        breaks = broken(c, live, h)
        failed = failed or bool(diffs or breaks)
        print(tg.describe(f'{key}.ansi read back', diffs) if diffs else f'{key}: reads back cell for cell', end='; ')
        print('; '.join(f'{rule}, {shown}' for rule, shown in breaks) or 'no layout rule broken')
    return 1 if failed else 0


if __name__ == '__main__':
    sys.exit(main(sys.argv[1:]))
