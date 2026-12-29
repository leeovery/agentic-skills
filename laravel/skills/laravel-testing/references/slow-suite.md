# A slow suite

What to look at, in the order worth looking. Stop when the suite is fast enough. Two rules hold throughout:

- **Never drop, weaken or skip a test to go faster.** Count the tests before and after with `vendor/bin/pest --list-tests`, and break the code under a test you changed to see it still fail.
- **Measure first, and compare runs made side by side.** The same tests can take twice as long on a busy machine, so compare processor time and queries before the clock.

## 1. Find out whether PHP is working or waiting

`time vendor/bin/pest tests/Feature/Api/V1/OrderTest.php`. When user and sys come to far less than the total, the tests are waiting, nearly always on the database, and no change to the PHP will help. Then time one query's round trip from where the tests run:

```sh
php artisan tinker --env=testing --execute='DB::select("select 1"); $t = hrtime(true); foreach (range(1, 1000) as $i) { DB::select("select 1"); } echo (hrtime(true) - $t) / 1e9, " ms a query";'
```

Multiplied by the queries a test makes, that's what it spends waiting. Above about 0.3 ms, start with section 2. Otherwise `vendor/bin/pest --profile` lists the ten slowest tests.

## 2. Put PHP beside the database

With PHP on a Mac and the database in a container, every query crosses into a virtual machine and back: about 0.7 ms, against a hundredth of that beside the database. A test that makes 300 queries waits a fifth of a second for nothing. Either run the tests in a Linux container on the database's own network, or run the database on the Mac.

In one large suite this alone took a sample of tests from 20 minutes to 12. It gains little where the tests make few queries, and nothing where the suite already runs in Linux beside its database.

## 3. Share the tests out

- **`composer pest-parallel`** runs a process for each core, each with its own copy of the database. Where memory runs out first, `--processes=8` sets fewer.
- **Start the slowest files first.** `vendor/bin/pest --update-shards` writes each file's time to `tests/.pest/shards.json`. Commit it, and `--parallel` uses it. Run it again when Pest warns about new files.
- **Split a file that takes minutes.** Pest hands out whole files, so a run lasts at least as long as its longest one.

## 4. Do less in each test

- **Look at what every page does.** Open a page with nothing on it and count its queries. Menu counts, permissions and settings are paid for by every HTTP test, and by every real request too.
- **A set-up that takes seconds, used by many tests, can be made once a run and copied.** On Postgres, `create database orders_copy template orders_ready` copies a small database in well under a second. It's a last resort, as it takes care:
  - Make it with the code under test at the start of each run, and never keep it for the next. A kept copy goes stale and hides what the set-up would have caught.
  - Only the database is copied. The clock, fakes, changed config and models the set-up returned have to be put back for each test.
  - Postgres won't copy a database that anyone is connected to, so make the copy from a connection to another one, such as `postgres`.

## `--tia` while you work

`vendor/bin/pest --parallel --tia` records which files each test ran, and from then on runs only the tests a change reaches. It needs PCOV or Xdebug switched on. Use it for a quick answer while working, and run the whole suite before a merge, because it misses some changes and still reports a pass.

**Seen:** Pest 5.5.0, 2026-12-29

| Changed | What `--tia` ran |
|---|---|
| A method's body | every test it breaks |
| An enum's value, or a constant | only the first test that loaded the class |
| A seeder | none of the tests it breaks |
| A new listener, in a folder whose classes no test had run | none of the tests it breaks |

Pest links a test to the lines it saw run. A class with no line of its own, and work done once a process such as seeding, count only for the first test to reach them. Recording with a process for each test file catches the enum, the constant and the seeder, never the listener, and takes longer:

```sh
vendor/bin/pest --parallel --max-batch-size=1 --tia --fresh
```
