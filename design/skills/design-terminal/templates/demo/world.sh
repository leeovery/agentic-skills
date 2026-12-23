#!/usr/bin/env bash
# The world the tapes record in, built under /tmp/$tool-demo (DEMO_WORLD
# moves it): a home folder with the project in it at ~/projects/$project, the
# bare repo it pushes to, the shims the tool calls, and the shell setup the
# tapes source, the world's profile.sh. Nothing reaches the network, a real
# service, or the real home folder or git config.
#
# The project's origin is a local bare repo that git reaches as
# https://github.com/acme/$project through a url.insteadOf in a gitconfig of
# the world's own (GIT_CONFIG_GLOBAL). Every commit and tag the world is
# built with is dated, so its hashes are the same in every recording, and so
# are the commits the tool makes (GIT_AUTHOR_DATE, GIT_COMMITTER_DATE in the
# profile).
#
# Shims on the world's PATH:
#   $tool     built from this checkout, carrying the release the art shows
#   git       the real git, waiting a moment on a fetch and a push, as the
#             network would
#   $program  a fake of a program the tool runs: canned replies chosen by
#             what it's asked, after a pause so spinners show; DEMO_FAIL=1
#             makes it fail, for a failure tape
#
# Usage:  demo/world.sh ready    the project with its history, ready to run
#         demo/world.sh empty    an empty repo at ~/projects/$project
set -euo pipefail

# The tool, the project the world holds, and the program the fake stands in
# for.
tool=mytool
project=pigeon
program=engine
# The Go package path whose Version the build pins.
buildinfo=example.com/mytool/internal/buildinfo
# The release the header shows.
tool_version=0.1.0
# When every commit the tool makes in the world is dated.
now="2026-10-21T14:30:00Z"

here="$(cd "$(dirname "$0")" && pwd)"
root="$(cd "$here/.." && pwd)"

# marker is the file only a world holds, written as it is built: world.sh
# empties a folder only where it holds one, or holds nothing at all.
marker=".$tool-demo-world"

# refuse stops, saying why the world can't be built where DEMO_WORLD names.
refuse() {
	echo "$world $1; set DEMO_WORLD elsewhere" >&2
	exit 1
}

# physical is the folder $1 names by its physical path, its links followed,
# as git names a repo's root (macOS keeps /tmp at /private/tmp); a folder
# not made yet by its parent's.
physical() {
	if [ -d "$1" ]; then
		(cd -P "$1" && pwd)
		return
	fi
	local parent
	parent="$(cd -P "$(dirname "$1")" && pwd)"
	echo "${parent%/}/$(basename "$1")"
}

# A short path outside the checkout, so every path the tool prints reads the
# same on any machine and from any checkout. DEMO_WORLD moves it, so two
# checkouts can record at once. It's named by its physical path, so HOME is a
# prefix of every path the tool prints. Nothing is made until fresh has
# judged it.
named="${DEMO_WORLD:-/tmp/$tool-demo}"
world="$(physical "$named" 2>/dev/null)" || {
	world="$named"
	refuse "can't be read"
}
bin="$world/bin"
home="$world/home"
repo="$home/projects/$project"
origin="$world/origin/$project.git"

# What the shell running this or the tapes carries of the user's own git and
# config never reaches the world.
leaks="GIT_AUTHOR_NAME GIT_AUTHOR_EMAIL GIT_COMMITTER_NAME GIT_COMMITTER_EMAIL GIT_DIR GIT_WORK_TREE GIT_INDEX_FILE GIT_CONFIG_PARAMETERS GIT_CONFIG_COUNT GIT_TEMPLATE_DIR GIT_EXEC_PATH XDG_CONFIG_HOME"
# shellcheck disable=SC2086 # the names, one word each
unset $leaks
export GIT_CONFIG_GLOBAL="$world/gitconfig"
export GIT_CONFIG_NOSYSTEM=1
export TZ=UTC

# --- the shims ---------------------------------------------------------------

shims() {
	local git
	git="$(command -v git)"
	mkdir -p "$bin"

	# The tool, built from this checkout with its version pinned. A Go tool:
	(cd "$root" && go build -ldflags "-X $buildinfo.Version=$tool_version" -o "$bin/$tool" "./cmd/$tool")
	# A TypeScript tool runs its built dist/ instead:
	#   printf '#!/usr/bin/env bash\nexec node %q "$@"\n' "$root/dist/cli.js" >"$bin/$tool"

	# `git remote get-url` expands insteadOf, which would show the tool the
	# bare repo's file:// path and no GitHub, so that one read answers with
	# the URL as configured.
	cat >"$bin/git" <<EOF
#!/usr/bin/env bash
if [ "\$*" = "remote get-url origin" ]; then
	exec "$git" config --get remote.origin.url
fi
[ "\${1:-}" = fetch ] && sleep 1
[ "\${1:-}" = push ] && sleep 1.2
exec "$git" "\$@"
EOF

	# The fake answers what the tool asks of it, after a pause so the spinners
	# show, and refuses anything else, so a tape that reaches it wrongly fails
	# rather than recording a wrong answer.
	cat >"$bin/$program" <<EOF
#!/usr/bin/env bash
set -euo pipefail
replies="$world/replies"
name="$program"
EOF
	cat >>"$bin/$program" <<'EOF'
case "$*" in
version)
	echo "$name v1.0.0"
	;;
"plan "*)
	sleep 1.5
	if [ -n "${DEMO_FAIL:-}" ]; then
		echo "Error: the failure message the real program prints" >&2
		exit 1
	fi
	cat "$replies/plan.txt"
	;;
*)
	echo "$name (demo): not faked: $name $*" >&2
	exit 1
	;;
esac
EOF

	chmod +x "$bin"/*
}

# The fake's canned replies, under replies/: what the real program prints.
replies() {
	mkdir -p "$world/replies"
	cat >"$world/replies/plan.txt" <<'EOF'
Plan: 3 to add, 1 to change, 0 to destroy.
EOF
}

gitconfig() {
	mkdir -p "$world"
	cat >"$GIT_CONFIG_GLOBAL" <<EOF
[user]
	name = Sarah Collins
	email = sarah@acme.dev
[commit]
	gpgSign = false
[tag]
	gpgSign = false
[init]
	defaultBranch = main
[advice]
	detachedHead = false
[url "file://$origin"]
	insteadOf = https://github.com/acme/$project
EOF
}

# What a tape sources, in the shell vhs opens: the world's home, PATH and git
# config, the date the tool's commits carry, colour as a truecolor terminal
# reports it, and a bare prompt.
profile() {
	cat >"$world/profile.sh" <<EOF
export DEMO="$here"
export HOME="$home"
export PATH="$bin:\$PATH"
export GIT_CONFIG_GLOBAL="$GIT_CONFIG_GLOBAL"
export GIT_CONFIG_NOSYSTEM=1
export GIT_AUTHOR_DATE="$now" GIT_COMMITTER_DATE="$now"
export TZ=UTC
export COLORTERM=truecolor
unset $leaks NO_COLOR FORCE_COLOR DEMO_FAIL
PS1='\[\e[34m\]❯\[\e[0m\] '
cd "$repo"
clear
EOF
}

# --- the project ---------------------------------------------------------------

# A commit dated $1, of everything in the tree, with the message $2.
commit() {
	git add -A
	GIT_AUTHOR_DATE="$1" GIT_COMMITTER_DATE="$1" git commit -qm "$2"
}

# The project and its history, each commit dated, pushed to its origin.
build_project() {
	mkdir -p "$repo" "$(dirname "$origin")"
	git init -q --bare -b main "$origin"
	cd "$repo"
	git init -q -b main
	git remote add origin "https://github.com/acme/$project"
	printf '# %s\n' "$project" >README.md
	commit "2026-09-01T09:00:00Z" "Start $project"
	# The files and commits the tapes need, each dated, go here.
	git push -q -u origin main
}

# A world built afresh. The tool is built with the user's own HOME, where Go
# and npm keep their caches; the history is made with the world's, so the
# user's git ignore and attributes files can't change what is committed.
#
# It empties the folder first, so only one that is a world already (it holds
# the marker), or holds nothing and can be read, is taken; never /, the
# user's home or a folder holding it, whatever links name them. A file named
# profile.sh is no sign of a world: plenty of folders hold one.
fresh() {
	local own held
	own="$(physical "$HOME")"
	[ "$world" != / ] || refuse "is the root folder"
	case "$own/" in
	"$world"/*) refuse "is your home, or holds it" ;;
	esac
	if [ -e "$world" ] || [ -L "$world" ]; then
		[ -d "$world" ] || refuse "isn't a folder"
		held="$(ls -A "$world")" || refuse "can't be read"
		[ -z "$held" ] || [ -f "$world/$marker" ] || refuse "isn't a demo world: it holds no $marker"
	fi
	rm -rf "$world"
	mkdir -p "$world"
	touch "$world/$marker"
	gitconfig
	replies
	shims
	profile
	export HOME="$home"
}

case "${1:-}" in
ready)
	fresh
	build_project
	;;
empty)
	fresh
	mkdir -p "$repo"
	cd "$repo"
	git init -q -b main
	;;
*)
	echo "usage: demo/world.sh ready | empty" >&2
	exit 2
	;;
esac
