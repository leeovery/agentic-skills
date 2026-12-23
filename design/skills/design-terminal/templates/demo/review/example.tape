# <command>'s every state, a screenshot at each: <the question asked>, the
# run once it's answered, <the next question>, then the close.
#
#   demo/review.sh example

Output "demo/out/review/example/example.gif"
Source "demo/look.tape"
# 60 rows: Wait+Screen reads the screen's first rows, so the whole run fits.
# 60 × 37 + 64.
Set Height 2284

Hide
Type 'demo/world.sh ready && source "${DEMO_WORLD:-/tmp/<tool>-demo}/profile.sh"' Enter
Wait
Show

Type "<tool> <command>"
Enter
Wait+Screen /<the first question's words>/
Sleep 500ms
Screenshot "demo/out/review/example/01-asked.png"
Sleep 1s
Type "y"
Wait+Screen /<words only the running step shows>/
Sleep 500ms
Screenshot "demo/out/review/example/02-running.png"
Sleep 1s
Wait
Wait+Screen /<the close's own words>/
Sleep 500ms
Screenshot "demo/out/review/example/03-closed.png"
Sleep 1s
