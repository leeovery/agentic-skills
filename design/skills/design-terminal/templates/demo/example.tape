# art: still
# A still for the README's <command> section: <what it shows, and the
# state the world is in>.
#
# Record it, and make art/example.webp:
#   demo/record.sh example

Output "demo/out/example/"
Source "demo/look.tape"
# 23 rows: room for what it shows at its tallest, so nothing scrolls away.
# 23 × 37 + 64.
Set Height 915

Hide
Type 'demo/world.sh ready && source "${DEMO_WORLD:-/tmp/<tool>-demo}/profile.sh"' Enter
Wait
Show

Sleep 600ms
Type "<tool> <command>"
Sleep 400ms
Enter
Wait+Screen /<a question only this run asks>/
Sleep 600ms
Type "y"
Wait
# The line only a run that lands prints, so a fake answering wrongly fails
# the recording rather than leaving a still that looks right.
Wait+Screen /<the close's own words>/
Sleep 600ms
