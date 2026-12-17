---
type: Module
title: Event loop
description: One turn waits once, then fires wakes, deadlines, ticks, follow-ons and mail; until() borrows the loop or suspends a fiber.
resource: src/Voyager/IOPools/EventLoop.php
tags: [iopools, loop]
status: draft
generated: { by: claude-opus-5-5, at: 2026-09-29T18:31:32Z }
sources:
  - id: loop
    resource: src/Voyager/IOPools/EventLoop.php
    title: EventLoop
  - id: contract
    resource: src/Voyager/Contracts/IOPools/Loop.php
    title: Loop contract
  - id: provider
    resource: src/Voyager/IOPools/IOPoolsServiceProvider.php
    title: IOPoolsServiceProvider
  - id: config
    resource: config/io-pools.php
    title: io-pools config
  - id: stop
    resource: src/Voyager/IOPools/StopSignals.php
    title: StopSignals
---

# Overview

`Voyager\IOPools\EventLoop` implements `Voyager\Contracts\IOPools\Loop`. Container key `event-loop`; aliases `EventLoop`, `Loop`. Built in `IOPoolsServiceProvider::boot()` from the `loop-resource-registry` singleton, a `LoopWaiter` over the waiter backend, the promise engine, and the mail handler. It hooks `onFiberStart()` to `shareScopeWith()`, so a task shares its starter's scope ([Async](/io-pools/async.md)).[^provider]

Contract: `at()`, `every()`, `promise()`, `await()`, `async()`, `defer()`, `post()`, `resource()`, `forget()`, `crown()`, `supports()`, `onStop()`, `run()`, `stop()`, `until()`.[^contract]

# A turn

1. `LoopWaiter::wait()` once, bounded by the soonest deadline. See [resources and waiters](resources.md).
2. Deferrals queued before the turn become this turn's batch.
3. Fired wakes go to their owners (`woke()`), due deadlines fire, tickables tick.
4. Promise engine flushes; resumables (`Deferrals`, `FiberScheduler`) resume; repeat until none ran.
5. Pumpables pump. A non-quiet turn hands collected mail to the [mail handler](mail.md).
6. First throwable any resource raised this turn is rethrown.[^loop]

# run(), stop(), until()

`run()` turns while `stop()` was not called and the registry has foreground work. Finally: cancel parked fibers, flush promises, run `onStop()` hooks, flush again. Returns the status `stop()` set.[^loop]

`until(Closure)`: inside a fiber the scheduler owns, suspends on the closure. Otherwise borrows the loop with quiet turns (no mail hand-off). No work left: flush promises, recheck, cancel parked fibers if any, else throw `IOPoolsException` "ran out of work". `stop()` during a borrow throws `IOPoolsException`. A `FiberError` from a C frame falls back to borrowing.[^loop]

`await()` takes a loop promise, any object with `then()` (adopted through the engine), or a plain value.[^loop]

# Stop signals

`StopSignals` is a `Background` wake source on SIGINT/SIGTERM where the backend supports control signals. First signal: the handlers given `onStopSignal()` are asked in order; one returning `true` takes it and the loop keeps running until that handler calls `stop()` (a server answering what is in flight first). With none taking it, `stop(130)` / `stop(143)`. Either way the loop stops listening to that signal, so a second one goes to whatever handled it before the loop (by default, it kills). `run()` and a standalone `until()` arm it and let go when they end: the backend drops the registration at once (`Waiter::sync()`) and gives back the handler it found (`pcntl_signal_get_handler()` at registration), so a sketch or a supervisor keeps its own handler after a loop has run. `ignoreStopSignals()` keeps a loop out of SIGINT/SIGTERM altogether, for a loop that doesn't own its process's signals: one in a thread, where a backend's disposition change would take the signal from the thread that does.[^stop]

# Config

`io-pools.event_loop.pace_ms` (16) caps a wait while anything polled is registered. `event_loop.mail_handlers.default` (`signal`). `pool_waiters.default` (`auto`). `pool_waiters.drivers.epoll.milliseconds` (`false`): the epoll backend waits with `epoll_pwait` in whole milliseconds, rounded up, for a kernel before 5.11 that has no `epoll_pwait2`. `promise_engines.default` (`guzzle`; `react` needs `react/promise`).[^config]

[^loop]: EventLoop
[^contract]: Loop contract
[^provider]: IOPoolsServiceProvider
[^config]: io-pools config
[^stop]: StopSignals
