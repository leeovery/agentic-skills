# Layout

**An application is `cmd/<name>` for `main`, and `internal/` for everything else, one package per job.**

Contents: plan the packages · the tree · main and run · naming · package docs · files · a package that has outgrown its job · import cycles · init and package state.

## Plan the packages

Before the first line of a program, or of a feature that brings a new subject:

1. **List the subjects:** what the program keeps, decides or talks to. Orders, payments, customers, the gateway.
2. **Give each a package and its job in one sentence,** which becomes its package doc. A job that won't fit in one is two.
3. **Say which may import which,** and hold it with depguard ([go-quality](../../go-quality/SKILL.md)). Where two would import each other, settle it now ([import cycles](#import-cycles)).
4. **Name the coordinator, where changes must go through one place.** It calls the subjects and holds none of their rules.

The plan is where each later piece of work is placed. What fits no package on it is a new subject, and changes the plan before it changes the code.

## The tree

```
shop/
├── go.mod
├── cmd/
│   └── shop/
│       ├── main.go        main and run: read the process, build the dependencies
│       └── main_test.go   run, called with buffers and a fake environment
└── internal/
    ├── order/             orders: the type, its statuses, cancelling and refunding
    ├── customer/
    ├── payment/           taking payments; the provider sits behind an interface
    ├── filestore/         orders kept as files
    ├── format/            how durations, dates, money and ratios read to people
    ├── cli/               commands: parse, call one operation, write the result
    ├── server/            HTTP handlers: the same, over HTTP
    ├── redact/            one job: strip secrets from text
    └── atomicfile/        one job: write a file whole or not at all
```

- **An application** keeps everything but `main` in `internal/`, where no other module can import it. **A library** puts its package at the module root.
- **No `pkg/` or `src/`.** `internal/` already says what's private.
- **Domain packages** (`order`, `customer`, `payment`) hold a type, its rules and its operations together. **Edges** (`cli`, `server`, a worker) import them; a domain package never imports an edge.
- **Storage** gets a package named for how it stores (`filestore`, `pgstore`), implementing the interfaces its consumers declare ([go-interfaces](../../go-interfaces/SKILL.md)).

## main and run

```go
// cmd/shop/main.go

// Shop takes, cancels and refunds orders.
package main

import (
	"context"
	"io"
	"net/http"
	"os"
	"os/signal"
	"time"

	"example.com/shop/internal/cli"
	"example.com/shop/internal/filestore"
	"example.com/shop/internal/gateway"
	"example.com/shop/internal/order"
)

func main() { os.Exit(run(context.Background(), os.Args[1:], os.Getenv, os.Stdout, os.Stderr)) }

func run(ctx context.Context, args []string, getenv func(string) string, stdout, stderr io.Writer) int {
	ctx, stop := signal.NotifyContext(ctx, os.Interrupt)
	defer stop()

	show := cli.ShowFor(args, stdout, stderr)
	store, err := filestore.Open(getenv("SHOP_DATA_DIR"))
	if err != nil {
		show(err)
		return 1
	}
	payments := &gateway.Client{HTTP: &http.Client{}, BaseURL: getenv("SHOP_GATEWAY_URL"), Timeout: 10 * time.Second}
	deps := cli.Deps{
		Canceller: order.Canceller{Orders: store, Payments: payments, Now: time.Now},
		Out:       stdout,
	}
	root := cli.NewRootCommand(deps) //nolint:contextcheck // NewRootCommand takes no context; the command gets ctx from ExecuteContext
	root.SetOut(stdout)
	root.SetErr(stderr)
	return cli.Execute(ctx, root, args, show)
}
```

```go
// cmd/shop/main_test.go

package main

import (
	"bytes"
	"strings"
	"testing"
)

func TestRunRefusesAnUnknownCommand(t *testing.T) {
	dir := t.TempDir()
	getenv := func(key string) string {
		if key == "SHOP_DATA_DIR" {
			return dir
		}
		return ""
	}
	var stdout, stderr bytes.Buffer

	code := run(t.Context(), []string{"frobnicate"}, getenv, &stdout, &stderr)

	if code != 2 || !strings.Contains(stderr.String(), "frobnicate") {
		t.Errorf("run(frobnicate) = %d, stderr %q; want 2 and an error naming the command", code, stderr.String())
	}
}
```

- **`main` exits with what `run` returns,** and does nothing else, so there is nothing in it to test. `os.Exit` skips deferred calls, so `main` holds none.
- **`run` owns setup:** signals become cancellation, the logger is built where there is one, stores open, implementations are picked by config, and all of it is handed to the edge. A setup failure is printed once, through the edge's one renderer of errors, and returns 1. Either way `run` returns, so its defers run.
- **The other codes come from the edge.** `cli.Execute` sets 0, 1, 2 for a usage error, 130 for an interrupt, and any code of the tool's own ([go-actions](../../go-actions/SKILL.md) rule 9), and shows a command's error through the same renderer `run` uses, so nothing prints it twice ([go-actions' cli.md](../../go-actions/references/cli.md)).
- **`run` points cobra's writers at its streams,** for the help and version a person asks for; the commands' data goes to the writer in `cli.Deps`, and cobra prints no error or usage of its own.
- **A test calls `run`** with `t.Context()` ([Go 1.24](https://go.dev/doc/go1.24)), a `getenv` closure and buffers, and checks the code it returns, without touching the real environment.
- **A tool that drives a terminal takes `*os.File` for its streams,** since whether each is a terminal decides how it draws and whether it may ask; `getenv` stays. The detection sits in one file ([go-concurrency's terminals.md](../../go-concurrency/references/terminals.md)).

## Naming

- A package name is short, lower case, one word, and the last element of its path: `filestore`, never `file_store` or `fileStore`.
- Name it for what it provides, so the call reads as a phrase: `order.Cancel`, `format.Percent`, `redact.Token`.
- Exported names don't repeat the package: `order.Status`, not `order.OrderStatus`; `filestore.Open`, not `filestore.OpenFileStore`. revive's `exported` rule flags the stutter.
- A layer is not a job. `handlers`, `services`, `repositories` and `models` each collect one kind of code from every domain, so every change touches all of them.

## Package docs

Each package has one doc comment, in one file, stating its job in a sentence:

```go
// Package filestore keeps orders as files in one directory.
package filestore
```

If the sentence needs an "and" between two unrelated jobs, it's two packages. staticcheck's ST1000 fails a package with no doc.

A doc that names a role in place of a job, such as "the core" or "the one place anything changes", is one sentence that hides several packages. Name the subject it holds.

## Files

- **One job per file, named for it:** `order.go` holds the type, `status.go` its states, `cancel.go` and `refund.go` the operations. Tests mirror them: `cancel_test.go`.
- **Split a file when it takes on a second job,** whatever its length. A 600-line file doing one job is fine; a 150-line file doing three is not.
- **Split a package when its callers use one part without the other,** or when it shows the signs below. Merge two when every caller imports both.

## A package that has outgrown its job

A package that everything goes through never meets the caller test, since every caller uses its one type. These are its signs:

- one type has methods on many subjects;
- its fields fall into groups that no method uses together;
- it takes a second lock;
- its files fall into families: `refund.go`, `refund_worker.go`, `refund_store.go`;
- a rule in it can't be tested without starting the whole program;
- its doc names a role and not a job.

Length is the sign that's easiest to miss, because it comes a little at a time. A [source guard](../../go-quality/references/source-guards.md#guard-7-a-package-that-has-outgrown-its-job) asks about any package past 3,000 lines. It never says where to cut: the jobs do.

Take one subject out at a time, each step passing every test:

1. **Pick the subject with the fewest ties:** the one whose fields the rest uses least.
2. **Make the seam inside the old package.** The subject becomes a type with its own fields, and the rest reaches it only through its methods.
3. **Give its names the form they'll have outside:** `RefundWorker` becomes `Worker`, to be `refund.Worker`.
4. **Move it in a commit that only moves.** A test goes with its rule wherever the rule can be said without naming the old package.
5. **Break each line left behind that joins the two, and see a test fail.** The tests that moved no longer look at those lines, so one that breaks unseen needs a test of its own.

## Import cycles

A cycle means a package reaches the wrong way:
- an edge's type leaked into the domain → move it back out to the edge;
- two domain packages call each other → the one that needs a single method declares an interface for it ([go-interfaces](../../go-interfaces/SKILL.md)), or the shared type moves to the package whose job it is;
- never a new `types`, `models` or `common` package to hold what both need. That is the grab bag rule 4 bans, made to order.

## init and package state

- **No `init()`.** What a package needs is built in its constructor, called from `run`.
- **A package-level `var` holds only what never changes after start:** sentinel errors, compiled regexps. A table callers might change is a function returning a fresh copy ([go-types](../../go-types/SKILL.md)).
- **The one mutable allowed guards a process-wide resource an outside tool imposes,** such as a lock around a CLI that rewrites its config file on every call, so its calls must run one at a time in the process. Its comment says so.
- **The logger is a field or a parameter,** never a package variable or `slog.Default()`.
