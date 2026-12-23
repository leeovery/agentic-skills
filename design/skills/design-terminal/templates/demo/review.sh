#!/usr/bin/env bash
# Record the review tapes: every state a change passes through caught in a
# screenshot. They make no art: their screenshots go to
# demo/review/shots/<tape>/, committed while the change is reviewed, so the
# reviewer sees what its author saw, and deleted at sign-off. A tape's old
# screenshots are deleted first, so none is taken for new.
#
# Usage:  demo/review.sh                every review tape
#         demo/review.sh plan apply     the review tapes named
set -euo pipefail

cd "$(dirname "$0")/.."

names=("$@")
if [ ${#names[@]} -eq 0 ]; then
	for tape in demo/review/*.tape; do
		names+=("$(basename "$tape" .tape)")
	done
fi

for name in "${names[@]}"; do
	[ -f "demo/review/$name.tape" ] || {
		echo "no tape demo/review/$name.tape" >&2
		exit 1
	}
	rm -rf "demo/review/shots/$name"
	mkdir -p "demo/review/shots/$name"
	vhs --quiet "demo/review/$name.tape"
	shots=(demo/review/shots/"$name"/*.png)
	[ -e "${shots[0]}" ] || {
		echo "demo/review/$name.tape took no screenshot" >&2
		exit 1
	}
	printf '%s\n' "${shots[@]}"
done
