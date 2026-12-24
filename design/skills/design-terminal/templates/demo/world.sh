#!/usr/bin/env bash
# The world the tapes record in, built under /tmp/$tool-demo (DEMO_WORLD
# moves it): a home folder, the tool and its shims on a PATH, and the shell
# setup the tapes source, the world's profile.sh. Nothing reaches the network,
# a real service, or the real home folder or its config.
#
# What every tool needs comes first. The two blocks after it, a fake program
# and a git project, are optional: delete the one the tool has no use for,
# with its line in the modes at the foot.
#
# Usage:  demo/world.sh ready    the world as most tapes start in it
#         demo/world.sh empty    an empty repo, for a tool that starts one
set -euo pipefail

tool=mytool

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

# physical is the folder $1 names by its physical path, its links followed
# (macOS keeps /tmp at /private/tmp); a folder not made yet by its parent's.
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
# Where the tapes' shell starts.
start="$home"

unset XDG_CONFIG_HOME XDG_CACHE_HOME XDG_DATA_HOME XDG_STATE_HOME
export TZ=UTC

# shim <name> puts a program on the world's PATH, its script read from stdin.
shim() {
	{
		echo '#!/usr/bin/env bash'
		cat
	} >"$bin/$1"
	chmod +x "$bin/$1"
}

# The tool, run from this checkout: keep the line for its language, and give
# its config, so a real one is never read.
tool_shim() {
	# Go, its version pinned so the header shows a release:
	#   (cd "$root" && go build -ldflags "-X example.com/$tool/internal/buildinfo.Version=0.1.0" -o "$bin/$tool" "./cmd/$tool")
	# Node, its built dist/:
	#   shim "$tool" <<<"exec node '$root/dist/cli.js' \"\$@\""
	# Python:
	#   shim "$tool" <<<"PYTHONPATH='$root' PYTHONDONTWRITEBYTECODE=1 exec python3 -m $tool \"\$@\""
	# A live view held mid-run, for a still: the capture tool's fixture, which
	# draws its moment and stays there.
	#   shim "$tool" <<<"exec <the capture tool> --fixture <name>"
	echo "demo/world.sh: tool_shim doesn't say how $tool runs yet" >&2
	exit 1
}

# What a tape sources, in the shell vhs opens: the world's home and PATH,
# colour as a truecolor terminal reports it, and a bare prompt.
profile() {
	cat >"$world/profile.sh" <<EOF
unset XDG_CONFIG_HOME XDG_CACHE_HOME XDG_DATA_HOME XDG_STATE_HOME NO_COLOR FORCE_COLOR DEMO_FAIL
export HOME="$home"
export PATH="$bin:\$PATH"
export TZ=UTC
export COLORTERM=truecolor
PS1='\[\e[34m\]❯\[\e[0m\] '
cd "$start"
clear
EOF
}

# A world built afresh. The tool is built with the user's own HOME, where
# compilers and package managers keep their caches; the rest is made with the
# world's.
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
	mkdir -p "$bin" "$home"
	touch "$world/$marker"
	tool_shim
	export HOME="$home"
}

# --- optional: a fake of a program the tool runs -----------------------------

# It answers what the tool asks of it, after a pause so the spinners show, and
# refuses anything else, so a tape that reaches it wrongly fails rather than
# recording a wrong answer. DEMO_FAIL=1 makes it fail, for a failure tape.
fake_program() {
	shim engine <<'EOF'
case "$*" in
version)
	echo "engine v1.0.0"
	;;
"plan "*)
	sleep 1.5
	if [ -n "${DEMO_FAIL:-}" ]; then
		echo "Error: the failure message the real program prints" >&2
		exit 1
	fi
	echo "Plan: 3 to add, 1 to change, 0 to destroy."
	;;
*)
	echo "engine (demo): not faked: engine $*" >&2
	exit 1
	;;
esac
EOF
}

# --- optional: a git project -------------------------------------------------

# A repo at ~/projects/$project, pushed to a local bare repo that git reaches
# as https://github.com/acme/$project, through a url.insteadOf in a gitconfig
# of the world's own. Every commit is dated, the ones the tool makes too, so
# the hashes are the same in every recording.
project=pigeon
now="2026-10-21T14:30:00Z" # when the commits the tool makes are dated
repo="$home/projects/$project"
origin="$world/origin/$project.git"

git_world() {
	local git name
	git="$(command -v git)"
	# None of the user's own git variables reach the world.
	for name in $(compgen -e GIT_); do unset "$name"; done
	export GIT_CONFIG_GLOBAL="$world/gitconfig" GIT_CONFIG_NOSYSTEM=1
	cat >"$GIT_CONFIG_GLOBAL" <<EOF
[user]
	name = Sarah Collins
	email = sarah@example.com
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

	# The real git, waiting on a fetch and a push as the network would.
	# `git remote get-url` expands insteadOf, which would show the tool the
	# bare repo's path and no GitHub, so that read answers as configured.
	shim git <<EOF
if [ "\$*" = "remote get-url origin" ]; then
	exec "$git" config --get remote.origin.url
fi
case "\${1:-}" in fetch | push) sleep 1 ;; esac
exec "$git" "\$@"
EOF

	start="$repo"
	mkdir -p "$repo"
	cd "$repo"
	git init -q
}

# The git variables the tapes' shell needs, after profile has written its own.
git_profile() {
	cat >>"$world/profile.sh" <<EOF
unset \$(compgen -e GIT_)
export GIT_CONFIG_GLOBAL="$world/gitconfig" GIT_CONFIG_NOSYSTEM=1
export GIT_AUTHOR_DATE="$now" GIT_COMMITTER_DATE="$now"
EOF
}

# A commit dated $1, of everything in the tree, with the message $2.
commit() {
	git add -A
	GIT_AUTHOR_DATE="$1" GIT_COMMITTER_DATE="$1" git commit -qm "$2"
}

# The project's history: the files and commits the tapes need, each dated.
git_history() {
	git init -q --bare "$origin"
	git remote add origin "https://github.com/acme/$project"
	printf '# %s\n' "$project" >README.md
	commit "2026-09-01T09:00:00Z" "Start $project"
	git push -q -u origin main
}

# --- the modes ---------------------------------------------------------------

case "${1:-}" in
ready)
	fresh
	fake_program
	git_world
	git_history
	profile
	git_profile
	;;
empty)
	fresh
	git_world
	profile
	git_profile
	;;
*)
	echo "usage: demo/world.sh ready | empty" >&2
	exit 2
	;;
esac
