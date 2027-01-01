# Update Log

## 2026-12-31

* **Version**: Framework 0.12.2 in `composer.json` and `RenderedInstance::VERSION`.
* **Fix**: `ThreadSupport` starts its child on a script, `IOPools/bin/thread-probe`, and not on code given to `-r`. In an app packaged by `venusian build`, `PHP_BINARY` is the app, which opened again for `-r`, and each copy probed in turn.

## 2026-12-27

* **Version**: Framework 0.12.1 in `composer.json` and `RenderedInstance::VERSION`.
* **Tests**: CI runs PHP 8.6, NTS and ZTS, beside 8.4 and 8.5: six cells. The 8.6 floor is 8.6.0.
* **Update**: `venusian-voyager/io-pools` suggests `venusian-voyager/nuts-and-bolts` instead of requiring it, and accepts `guzzlehttp/promises` `^2.0|^3.0`. The loop, timers, fibers and promise engines install and run without the framework; the service provider and the config-driven managers need NutsAndBolts and Core, and the process and thread worker pools need Core. The framework itself stays on Guzzle 7 and promises 2. Pull requests 11 and 12, by Levi Behunin.

## 2026-12-18

* **Version**: Framework 0.12.0 in `composer.json` and `RenderedInstance::VERSION`; every component's `branch-alias` is `0.12.x-dev` and its `venusian-voyager/*` constraints are `^0.12.0`. `suggest` names php-io-extensions epoll, kqueue and multicurl at `^0.12.0`, and [install:ext](console/install-ext.md) installs them from `^0.12`.
* **Tests**: Pest `^5`. Pest 4 does not install on PHP 8.6.
* **Fix**: PHP 8.6 deprecates `spl_object_hash()`. The container's build stack (`ControlPanel::build()`), a closure global scope's key (`HasGlobalScopes::addGlobalScope()`) and `Onceable`'s hash of an object use `spl_object_id()`. On 8.6 the notice from `build()` reached logs, worker output and the JSON a concurrent process answers with, which failed ten tests.

## 2026-11-28

* **Fix**: [Packaged mode](orientation/packaged-mode.md) — `Filesystem::glob()` matches a `phar://` pattern itself; PHP's `glob()` finds nothing inside a phar, so the migrator listed no migrations and `ProvisionDatabase` never migrated a packaged app's database (an upgrade kept the earlier build's tables). Test: `tests/Filesystem/PharGlobTest.php`.
* **Update**: [Packaged mode](orientation/packaged-mode.md) — `assetPath()`, `useAssetPath()`, the `asset_path()` helper and the `path.assets` binding: the app's `assets/`, `base_path('assets')` from source and `dirname(<phar file>)/assets` packaged, where `venusian build` ships it as real files. Native image, font and sound loaders cannot open `phar://` paths. `PackagedPaths::assetPath()`. Tests: the packaged and source paths, and `useAssetPath()`.
* **Fix**: [install:ext](console/install-ext.md) — `FirstPartyExtension::EPOLL` and `KQUEUE` install `php-io-extensions/epoll:^0.11` and `kqueue:^0.11`; they still named the 0.10 line beside `multicurl:^0.11`. Framework 0.11.2 (`composer.json`, `RenderedInstance::VERSION`).

## 2026-11-23

* **Rename**: the pcurl async driver is the multicurl driver, after php-io-extensions/pcurl became php-io-extensions/multicurl (ext-multicurl, class `Multicurl\Multi`). Driver key and config `http.async.drivers.multicurl`, `auto` checks `extension_loaded('multicurl')`; `LoopMulticurlHandler`, `createMulticurlDriver()`, `AsyncResource::MULTICURL` (`http.multicurl`); enums `MulticurlOption`, `MulticurlPoll`, `MulticurlSelect`, `MulticurlSocket`. `install:ext` offers `multicurl` (`FirstPartyExtension::MULTICURL`, `php-io-extensions/multicurl:^0.11`; the package has no 0.10 line). `suggest` lists `php-io-extensions/multicurl` at `^0.11.1`, the Http subpackage `ext-multicurl`. `phpstan/stubs/multicurl/` is copied from multicurl `ide/0.11.1`. Updated: [Async drivers](http/async-drivers.md), [Http client](http/component.md), [install:ext](console/install-ext.md), [Framework](orientation/framework.md). PHPStan clean; suite 660 passed, 19 skipped on Homebrew PHP 8.4 NTS, and the multicurl driver tests pass on NTS and ZTS.

## 2026-10-29

* **Fix**: [Database](database/component.md) — `migrate --pretend` lists its queries again: `Migrator::pretendToRun()` handed `BulletList` a Collection where it takes an array, a TypeError. Test: `--pretend` prints the create query and creates no table.

## 2026-10-28

* **Update**: PHPStan scans stubs for ext-epoll, ext-kqueue and ext-pcurl (`phpstan/stubs/`, copied from php-io-extensions: epoll 0.10.6, kqueue 0.10.5, pcurl ide 0.10.5), so analysis is the same on every machine. CI's Linux runner has neither kqueue nor pcurl, which failed the gate there while it passed on macOS. The epoll ignore entries are gone. `/phpstan` is export-ignored.
* **Update**: [Graph](graph/component.md) — a `token` in the neo4j connection config logs in with `Authenticate::oidc()`, the client's bearer-scheme auth. `Authenticate::bearer()` does not exist, so a token config threw.
* **Update**: CI runs the full suite on four cells: PHP 8.4 and 8.5, each NTS and ZTS (floors 8.4.27 / 8.5.12). ZTS cells add ext-parallel, keep swoole out, and must pass the thread probe, so thread rows run instead of skipping. The separate `threads` job (8.4 ZTS, subset of suites, no database services) is folded in. PHPStan runs on the 8.4 NTS cell.
* **Update**: PHPStan gate is level 1 (`phpstan.neon`, CI comment). Magic and subclass-supplied members are declared with `@method`/`@property` on `Model`, `PredisConnection`, `ForeignIdColumnDefinition`, `Relation`, `GeneratorCommand`, and both abstract paginators. `EPOLL*` constants are ignored beside the `epoll_` functions. `Collection::implode()` drops a dead `?? ''`; its doc block matches the native `callable|string`.
* **Update**: [Pagination](pagination/component.md) — a paginator casts to `toJson()` (Angel's call); `escapeWhenCastingToString()` wraps it in `e()`. `__toString()` called a `render()` view method this tree never had, so a cast threw.
* **Update**: Schema has `Blueprint::dropVectorIndex()` and `compileDropVectorIndex()` (base grammar throws, Postgres drops the index), as in Laravel v13.35.0. Changing a column with `vectorIndex(false)` threw `BadMethodCallException`.

## 2026-10-27

* **Update**: Instrument `Collection` gains Laravel v13.37.0's `duplicates()`/`duplicatesStrict()` overrides (Angel's call): with a callback they compare on a base collection, not as models. `duplicatesStrict()` has no native return type.
* **Update**: `duplicates()`, `transform()`, `mapSpread()`, `mapToGroups()` and `flatMap()` have no native return type, as in Laravel v13.37.0 (Angel's call).
* **Update**: [Event loop](io-pools/event-loop.md): a run gives back the stop-signal handler it found when it ends (both backends, instead of resetting to `SIG_DFL`); `Loop::ignoreStopSignals()` for loops that don't own the process's signals.
* **Update**: `mapInto()` has no native return type, as in Laravel v13.37.0 (Angel's call): an Instrument Collection mapped into non-models is a base collection, which `: static` refused. Other inherited `: static` methods that route through Instrument's `map()` (`duplicates`, `transform`, `mapSpread`, `mapToGroups`, `flatMap`) are reported, unchanged.
* **Deprecation**: `src/Voyager/Database/README.md` (Laravel's text) and `src/Voyager/Graph/README.md` are deleted; the docs site's Database pages cover both (Graph page, Capsule section).
* **Update**: [Pagination](pagination/component.md) — both paginators are `Macroable` (Angel's call): a macro runs on the paginator itself, anything else still goes to its items.
* **Update**: [Event loop](io-pools/event-loop.md): `Loop::onStopSignal()` lets a handler take the first SIGINT/SIGTERM and stop the loop itself once done; the second signal still kills. For `php computer serve`'s drain.
* **Update**: [Computer](console/computer.md) — `stub:publish` publishes Core's factory stub, the one `make:factory` uses; the Database copy is deleted (Angel's call).
* **Creation**: [Console testing](console/testing.md) — `InteractsWithConsole`/`PendingCommand`, and `call()` on the console kernel contract (Angel's call). `ComputerConsoleInstance::$last_output` takes any `OutputInterface`, as its `call()` already did.
* **Deprecation**: `Database\Console\Factories\FactoryMakeCommand` is deleted (Angel's call): it duplicated Core's `make:factory` line for line. Its stub stays: `stub:publish` copies it. [Computer](console/computer.md) notes that stub differs from Core's.
* **Creation**: [Database testing helpers](database/testing.md) — `Voyager\Database\Testing`: the refresh/transaction/migration/truncation traits and the database assertions, for any test case that boots `$this->app` and runs `setUp{Trait}`/`tearDown{Trait}`.
* **Update**: [Computer](console/computer.md) — every shipped command is registered: the Database `db:*`, `model:*`, `schema:dump`, `make:seeder` commands; the event/gig/job/listener/observer makers and `event:generate` (switched off with no reason recorded; they generate working code); `make:graph-model` (its class was never bound). `migrate:fresh` on a populated database and `--seed` work again.
* **Update**: [Queue](queue/component.md) — one `SerializesModels` trait; `Queueable` composes it; `#[WithoutRelations]` is read up the class chain.
* **Update**: [Async](io-pools/async.md) — `onFiberSuspend()` suspend/resume hook pairs around every loop wait in fibers the loop started; their exception rules; raw `Fiber::suspend()` is not covered.
* **Addition**: [Scoped bindings](vessel/scoped.md) — `scoped()` is per fiber plus one main-context scope (`WeakMap` bags); `forgetScopedInstances()` resets the current scope only; `shareScopeWith()`; `#[Bind]` resolves (it was missing its `enum_value` import).
* **Addition**: [Config](config/component.md) — per-fiber writes through `Overrides`, memoized against a version counter; a task shares its starter's writes both ways.
* **Update**: [Async](io-pools/async.md), [Event loop](io-pools/event-loop.md) — `onFiberStart()` hooks; the app's loop shares each task its starter's scope.
* **Update**: [Framework](orientation/framework.md) — `FoundationServiceProvider` boots: `defer()` callbacks run; `dump()` gets the CLI dumper.
* **Update**: [Queue](queue/component.md) — `queue:work` forgets the current scope between jobs; `--memory` measures the whole process.

## 2026-10-14

* **Creation**: [Releasing](orientation/releasing.md) — `split.yml` on a `v*` tag: `tests.yml` gates, `.github/split.sh` splits every component to `venusian-voyager` with the same tag, line branch rules, manifest checks, `SPLIT_TOKEN`.

## 2026-10-09

* **Update**: [Packaged mode](orientation/packaged-mode.md) — the bootstrap caches in the data directory are dropped when the running phar differs from the one that wrote them (`phar.stamp`: size and modification time), so an upgrade that changes providers no longer boots on the old `packages.php`.
* **Update**: [Framework](orientation/framework.md) — `app.id` (`APP_ID`, default `com.venusian.app`) in `config/app.php`: the reverse-DNS identity the jovian toolkit drivers read and `venusian build` writes into a packaged app's `.env`.

## 2026-10-07

* **Creation**: [make:node](console/make-node.md) — dev command on the existing `node.stub` / `node.async.stub`, both now in `stub:publish`. [Computer](console/computer.md) — node maker on the dev list.
* **Update**: [Runner](sketches/runner.md) — `FrameworkCore::isRocketRunning()`; the rocket kernel's `bootstrap()` calls `markRocketRunning()` before providers register.
* **Creation**: [about](console/about.md) — 0.8 `about` ported: no maintenance/Octane/debug/timezone/locale rows, Events → Signals, Event Loop / Extensions / Sketches sections; `autoDriver()` on the waiter and async-HTTP managers; `DeliverMailToSketches::HANDLER`.
* **Correction**: `NutsAndBolts\Composer` reads `$working_path` (was the undeclared `$workingPath`).
* **Creation**: [make:sketch](console/make-sketch.md) — dev command; sketch `Kernel` contract gains `sketchPaths()`, `discoveryNamespace()`, `discoveryPath()`; `sketch.stub` on the 0.9 `loop(array $mail)` signature, in `stub:publish`.
* **Update**: [Computer](console/computer.md) — sketch maker on the dev list.

## 2026-10-04

* **Creation**: [install:ext](console/install-ext.md) — dev command, `ExtensionsFlow` on Workflows, `ChecklistPrompt`; `laravel/prompts` floor `^0.3.15`.

## 2026-09-30

* **Update**: [Resources and waiters](io-pools/resources.md) — `descriptor()` on waiter backends, `Waiter` and `Loop`: kqueue/epoll fd, null for select.
* **Correction**: [Framework](orientation/framework.md) — root `replace` lists all 29 components; `signal()` autoloads.
* **Removal**: root `config/services.php` — Laravel mail credentials, no 0.10 reader. `cache.prefix` falls back to the `venusian` slug.
* **Update**: [Computer](console/computer.md) — stub imports resolve (job/event stubs off `Voyager\System`, rule/notification/middleware stubs gone, feature test stubs without HTTP); `ComposerScripts` post-autoload-dump hook.

## 2026-09-29

* **Update**: Whole bundle rewritten against the 0.10.0 tree. Every touched concept is `status: draft`, `verification_key` dropped until re-verified.
* **Update**: [Framework](orientation/framework.md) — 0.10.0; `replace` map is the six inline packages; config in root `config/` only; boot table matches `DefaultProviders` with Graph, Encryption, Queue, Bus, Broadcasting booting; `ConfigFactory::create()` binds the default exception handler.
* **Update**: [Event loop](io-pools/event-loop.md), [Worker pools](io-pools/worker-pools.md), [Async](io-pools/async.md), [Defer](io-pools/defer.md) — 0.10 turn, registry-driven waiter, stop signals, named pools with no default, `VPF\x01` frames, no hello timeout, `Deferrals` / `FiberScheduler` as follow-on resources.
* **Addition**: [Resources and waiters](io-pools/resources.md), [Loop mail](io-pools/mail.md).
* **Removal**: `io-pools/work-targets.md` (no `WorkTarget` in 0.10; components offload per the pool rule), `log/deferred-channel.md`, `cache/defer.md`, `redis/push-pop.md`, `filesystem/file-stream.md`.
* **Addition**: [Async logging](log/async.md), [Async cache](cache/async.md), [Redis on the loop](redis/loop.md), [Filesystem offloading](filesystem/offloading.md), [Queued listeners](signals/queued-listeners.md), [Queue](queue/component.md), [Async queue](queue/async.md), [Bus](bus/component.md), [Process on the loop](process/async.md), [Pipeline](pipeline/component.md), [Encryption](encryption/component.md).
* **Update**: [Cache stores](cache/stores.md) — database store and locks; commands registered. [Redis component](redis/component.md) — predis not required.
* **Update**: [Database](database/component.md), [Database on the loop](database/loop.md) — `Offload`, connection lanes, `QueryChunk` (`db-chunk:{connection}:{table}`), `via()->transaction()`. [Graph](graph/component.md) — on the boot list, Cypher grammar. [Pagination](pagination/component.md) — wording.
* **Update**: [Http client](http/component.md), [Async drivers](http/async-drivers.md) — `auto` driver, pcurl as wake source plus deadline, curl as sleeper. [Storage](filesystem/storage.md).
* **Update**: [Concurrency drivers](concurrency/drivers.md) — pool driver, `async()`, `ConcurrencyResults` mail; no `defer()`. [Workflow graph](workflows/graph.md) — `loop` runtime only, `LoopRuntime::standalone()`. [Hashing](hashing/component.md) — `makeAsync()` / `checkAsync()`.
* **Update**: [Outbound broadcasting](broadcasting/outbound.md), [Computer](console/computer.md), [Sketch runtime](sketches/runtime.md), [Sketch runner](sketches/runner.md) — sketch mail per frame, `ROCKET_BINARY` `'rocket'`, `DeliverMailToSketches`.

## 2026-09-25

* **Update**: [Worker pools](io-pools/worker-pools.md) — frames open with `VFP\x01`; process workers say hello after boot and the parent holds the first gig for it; `hello_timeout_s` bounds the wait on both drivers (config `io-pools.thread_pool.hello_timeout_s`, env `POOL_HELLO_TIMEOUT`). Back to `draft` pending re-verify.

## 2026-09-23

* **Update**: [Worker pools](io-pools/worker-pools.md) — clean CI checkouts had no `bootstrap/cache`, so process workers died during `PackageManifest::write()`. The exception went to stdout (`HandleExceptions` → `ConsoleOutput`), so `DeadWorkerException` quoted an empty stderr tail. `tests/Pest.php` mkdir's `bootstrap/cache` and `storage/app` at test time (app-skeleton paths, not shipped). `pool-worker` writes a bootstrap failure to stderr.

* **Update**: [Async drivers](http/async-drivers.md) — adopt unwraps `FluentPromise`. [Event loop](io-pools/event-loop.md) — `until()` flushes before giving up; `then()` second callable. Both back to `draft` pending re-verify.

* **Update**: [Event loop](io-pools/event-loop.md) — `then()` takes an optional second callable so a foreign `then($resolve, $reject)` reject handler reaches the chain. Back to `draft` pending re-verify.
* **Update**: [Async drivers](http/async-drivers.md) — adopt unwraps `FluentPromise`. [Event loop](io-pools/event-loop.md) — `until()` flushes before giving up. Both back to `draft` pending re-verify.
* **Audit**: Whole `.okf` tree checked against `0.9.x` tip `5fb34e76550303f5c6cfeb757c63576b5e84bb94`. Every concept is `status: stable` with `verification_key: agent:framework-auditor@5fb34e76550303f5c6cfeb757c63576b5e84bb94`.
* **Correction**: [Framework](orientation/framework.md) — boot table reordered to match `DefaultProviders`. Root `replace` map listed. Migration row includes `make:migration`. `neo4j_connection()` throw path clarified.
* **Correction**: [Computer](console/computer.md) — `make:job` is not commented because the queue provider is missing; `QueueServiceProvider` boots and `queue:*` is registered. Loader maps `|` in `AsCommand` name, not the aliases list.
* **Correction**: [Workflow graph](workflows/graph.md) — parallel-batch fans through `LoopRuntime::all()`, not `WorkerPool::submit()`. `all()` rejects the promise; `await()` throws.
* **Correction**: [Cache stores](cache/stores.md) — no `Cache` facade. Tags are array/null/redis only. `cache:clear` / `cache:forget` exist as classes and are not registered.
* **Correction**: [Cache defer](cache/defer.md) — `Repository::defer()`; listed methods only; no `__call`.
* **Correction**: [Deferred log channel](log/deferred-channel.md) — no `DeferredFlush::stop()`; shutdown flush is `$loop->onStop()`.
* **Correction**: [Redis push/pop](redis/push-pop.md) — watched `BLPOP` occupies the connection you pass in; it does not open a second one.
* **Correction**: [Async](io-pools/async.md) — wrapping a `Task` as a foreign thenable throws `ArgumentCountError` in `adopt()`, it does not spin `until()`.
* **Correction**: [Event loop](io-pools/event-loop.md), [Worker pools](io-pools/worker-pools.md), [Work targets](io-pools/work-targets.md), [Http async drivers](http/async-drivers.md), [Http client](http/component.md), [Database](database/component.md), [Database on the loop](database/loop.md), [Graph](graph/component.md), [Concurrency drivers](concurrency/drivers.md), [Sketch runner](sketches/runner.md) — claims tightened to the code.

## 2026-09-22

* **Addition**: [Database on the loop](database/loop.md) — `via()` promises of the blocking result. Builders serialize by connection name. `stream()` is keyed `ModelChunk` mail, one page in flight. `retrieved` fires on the caller. `Connection::via()` allow-lists raw statements.
* **Update**: [Database](database/component.md) — the "not on the loop" line now points at `loop.md`.
* **Update**: [Graph](graph/component.md) — `via()` is inherited from `Connection`. The worker needs the provider.
* **Update**: [Work targets](io-pools/work-targets.md) — `via()` names query builders and connections.
* **Update**: [Framework](orientation/framework.md) — `DatabaseServiceProvider` row notes `via()` / `stream()` on the loop.

* **Addition**: [Sketch runner](sketches/runner.md) — `boot` / `loop` / `shutdown` on a re-armed one-shot timer. `Core\Sketches\Kernel` is Rocket (`ComputerConsoleInstance`). `php rocket` calls `handleSketch()`. `php computer` stays the console kernel. `ROCKET_BINARY` is `'launch'`. 0.9 dropped middleware, run context, `pcntl` in the runner, and mail hand-off into a sketch.
* **Update**: [Framework](orientation/framework.md) — `SketchesServiceProvider` row names the deferred registry and `app('sketches.runner')`. [Sketch runtime](sketches/runtime.md) points at the kernel.

* **Addition**: [Sketch runtime](sketches/runtime.md) — `Sketch` base and `SketchRunner` re-arm a one-shot timer from live `sketches.refresh_rate` (floor 1 Hz). `STOP` stops the loop at 0. Shutdown is once, via `onStop` and a `finally`. Registry names come from the attribute, else kebab basename; duplicates throw. `DiscoverSketches::within()` is class-from-path. Deferred `SketchesServiceProvider` is on the boot list.
* **Update**: [Framework](orientation/framework.md) — `SketchesServiceProvider` boots. Nothing in `DefaultProviders` stays commented out.

* **Addition**: [Database](database/component.md) — Illuminate toolkit. Eloquent is `Instrument`. Bindings behind `app('db')`. Dispatcher is `SignalDispatcher`. `withoutEvents()` wraps `NullDispatcher`. No facade. Suite is sqlite only. Facade-bound tests stay in `tests/Database/deferred/`. Not on the loop.
* **Addition**: [Pagination](pagination/component.md) — `Paginator`, `LengthAwarePaginator`, `CursorPaginator`. `BuildsQueries` resolves them through `ControlPanel::make()`. Page resolvers are static hooks. No HTTP request. Not on the loop.
* **Addition**: [Graph](graph/component.md) — opt-in `GraphServiceProvider`. `database.connections.neo4j`. Helpers `cypher` / `cypher_one` / `cypher_run` / `neo4j_connection`. `make:graph-model`. Not on the loop.
* **Update**: [Framework](orientation/framework.md) — `DatabaseServiceProvider` and deferred `MigrationServiceProvider` are on the boot list. Graph stays opt-in.
* **Update**: Database source is on 0.9 names. Facades in that tree go through `app('db')`, `app('hash')`, `app('files')`, `app(Encrypter::class)`, `config()`, or `Carbon`. The container binding is `signals`, not `events`. `Model::broadcastChannel()` needs `: string` as well as `broadcastChannelRoute()`. `Macroable` and `Conditionable` still declare `Voyager\NutsAndBolts\Concerns` (the files live under `src/Voyager/Macroable` and `src/Voyager/Conditionable`; Http keeps that import). `Voyager\Signals\NullDispatcher` forwards `listen` / `forget` and swallows `dispatch`; `flush` and `push` are no-ops. `BinaryCodec` and `MathException` are copied from 0.8 with no rename. Pagination, Graph, and the Database tests are still ahead.

* **Addition**: [Http client](http/component.md) — `app('http')` / `app('http.async')`. No facade. Sync sends stay the 0.8 blocking path. `HttpServiceProvider` is deferred. `Dispatcher` and `ForwardsCalls` are shims.
* **Addition**: [Async drivers](http/async-drivers.md) — `curl` owns the sleeper slot; `forget()` does not restore a displaced sleeper. `pcurl` ticks on stream fire or curl's timer. libcurl values stay in the `Pcurl*` enums. ext-pcurl needs ext-curl first.
* **Update**: [Framework](orientation/framework.md), [Event loop](io-pools/event-loop.md) — `HttpServiceProvider` is on the boot list. `adopt()` wraps a foreign thenable and `wait()` borrows the loop.

* **Addition**: [Outbound broadcasting](broadcasting/outbound.md) — send path only. redis / pusher+reverb / log / null. Queue wraps the send. Socket id is an argument. SUBSCRIBE / device receive is a loop resource, not this module.
* **Update**: [Framework](orientation/framework.md) — `BroadcastServiceProvider` boots after Redis.

* **Update**: [Framework](orientation/framework.md) — `BusServiceProvider` and `PipelineServiceProvider` were on the boot list but missing from the table. Sketches has no `Sketch` base class yet; the skeleton's sketches reference one.

* **Addition**: [Storage facade](filesystem/storage.md) — `final class Storage` bound as a singleton; `storage()` reaches it. No `__callStatic`. `fake()` roots under `app()->storagePath('framework/testing/disks/<name>')`.
* **Addition**: [File stream as mail](filesystem/file-stream.md) — `FileStreamResource` submits `readRange` gigs, pumps `FileChunk` in offset order, forgets itself on the last chunk. `until()`/`await()` do not hand mail off; a loud `run()` does.
* **Update**: [Work targets](io-pools/work-targets.md), [Framework](orientation/framework.md) — `storage()->via()` / `storage()->stream()` sit on the same work-target and pool path. `FilesystemServiceProvider` also binds `Storage`.

* **Addition**: [Work targets](io-pools/work-targets.md) — `WorkTarget::run(ShouldPool): Promise` with five homes. `via()` returns a proxy; gigs carry disk name + method + args. `ConcurrencyManager->driver()` is the concurrency home because that provider does not bind `ConcurrencyDriver`.
* **Update**: [Framework](orientation/framework.md) — `IOPoolsServiceProvider` also binds `app('work-targets')`.

* **Update**: [Framework](orientation/framework.md) — Flysystem layer from 0.8 is in. `FilesystemServiceProvider` boots. Local, path-prefixing, and read-only are required; s3/ftp/sftp stay suggested. `app('files')` stays the native `Filesystem` bound by Core. `storage_path()` is not a 0.9 helper: disk roots use `app()->storagePath()`. `ControlPanel` has `isBound()`, not `bound()`.
* **Update**: [Worker pools](io-pools/worker-pools.md), [Hashing](hashing/component.md) — a pool worker now runs the console kernel's bootstrappers. `VenusianVoyager::launch()` alone only builds the container, so no gig could resolve a provider binding before this. A worker's `base_path` needs a writable `bootstrap/cache`.
* **Update**: [Workflow graph](workflows/graph.md) — a parallel-batch node fans out over `WorkerPool::submit()`; the pool and `LoopRuntime` must share a loop.
* **Update**: [Async](io-pools/async.md) — `Loop::await()` matches the `Promise` contract, so a `Task` is waited on directly instead of wrapped as a foreign thenable.
* **Update**: [Workflow graph](workflows/graph.md) — node, flow, and batch tests pin `LoopRuntime`. `WorkflowRuntimeException` extends `Voyager\Contracts\Core\VenusianFrameworkException`.
* **Addition**: [Hashing](hashing/component.md) — bcrypt, argon2i, and argon2id behind `HashManager`, wired as `hash`. `HashGig` runs `make()` on a pool worker. `make()` / `check()` stay synchronous. No facade.
* **Update**: [Framework](orientation/framework.md) — `HashServiceProvider` is on the boot list.
* **Update**: [Workflow graph](workflows/graph.md), [Framework](orientation/framework.md) — `AsyncRuntimeManager` drivers are `loop` and `isolated`. `WorkflowsServiceProvider` is deferred and listed in `DefaultProviders`.
* **Update**: [Workflow graph](workflows/graph.md) — `LoopRuntime` implements `AsyncRuntime` over a `Loop`. `await()` borrows on the main stack and suspends inside a loop fiber. `delay()` is a timer. `all()` gates, settles every entry, then rethrows the first failure.
* **Addition**: [Workflow graph](workflows/graph.md) — 0.8 node graph copied onto 0.9. `Awaitable` is `Voyager\Contracts\IOPools\Promise`. A bare node calls `LoopRuntime::isolated()`; that class, the manager, and the provider are still ahead.
* **Creation**: First bundle for `venusian/framework` 0.9.0 — [framework](orientation/framework.md), [event loop](io-pools/event-loop.md), [worker pools](io-pools/worker-pools.md), [async](io-pools/async.md), [defer](io-pools/defer.md), [deferred log channel](log/deferred-channel.md), [cache stores](cache/stores.md), [cache defer](cache/defer.md), [Redis component](redis/component.md), [Redis push/pop](redis/push-pop.md), [Computer](console/computer.md).
* **Addition**: [Concurrency drivers](concurrency/drivers.md) — the component wired onto 0.9, plus the `defer()` helper and console binary helpers it needed. `runningInConsole()` is gone: every entry point is the console, so the question has one answer.
* **Update**: `AGENTS.md` points at [`.okf/index.md`](index.md). Concepts stay `draft`. The authoring agent does not set `stable`.
* **Addition**: [Packaged mode](orientation/packaged-mode.md) — `PackagedPaths` moves storage, database and bootstrap caches to the user's data directory when the base path is inside a phar, seeded from the phar once. The framework carries no build commands: `venusian build` (package `venusian/build`, a `venusian-tool` the installer reveals) packs the app from its own directory and hands it `phar://.../<name>.phar` as the base path. `Phar::running()` only answers from code inside the phar.

## 2026-10-28 — 0.11.0 extensions, test memory

- `suggest` pins php-io-extensions epoll, kqueue and pcurl at `^0.11.0`; pcurl is now suggested as its package, not `ext-pcurl`.
- `phpstan/stubs/` re-copied from the 0.11.0 promotion commits of epoll, kqueue and pcurl (`ide/0.11.0`).
- `phpunit.xml` sets `memory_limit=1G` for every run: ZTS builds' 128M default ran out mid-suite.
