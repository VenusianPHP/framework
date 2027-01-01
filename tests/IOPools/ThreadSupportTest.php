<?php

use Voyager\IOPools\WorkerPools\Thread\ThreadSupport;

it('says why a PHP without ZTS or ext-parallel cannot run threads', function () {
    $probe = ThreadSupport::probe();

    expect($probe->supported)->toBeFalse()
        ->and($probe->reason)->toBe(PHP_ZTS ? 'ext-parallel is not loaded' : 'this PHP is not a ZTS build');
})->skip(PHP_ZTS && extension_loaded('parallel'), 'this PHP has ZTS and ext-parallel');

it('runs a parallel\Runtime in a child before saying threads work, and answers once per process', function () {
    $probe = ThreadSupport::probe();

    expect($probe->reason)->toBeString()->not->toBeEmpty()
        ->and(ThreadSupport::probe())->toBe($probe);

    if ($probe->supported) {
        expect((new parallel\Runtime)->run(fn () => 6 * 7)->value())->toBe(42);
    } else {
        expect($probe->reason)->toMatch('/exited \d+|did not answer|could not start/');
    }
})->skip(! PHP_ZTS || ! extension_loaded('parallel'), 'needs a ZTS build with ext-parallel to probe');

it('names its child a script of the framework, which a packaged app runs, and never code for -r, which opens the app again', function () {
    $command = (new ReflectionMethod(ThreadSupport::class, 'command'))->invoke(null);

    expect($command[0])->toBe(PHP_BINARY)
        ->and(end($command))->toEndWith('/IOPools/bin/thread-probe')
        ->and(is_file(end($command)))->toBeTrue()
        ->and($command)->not->toContain('-r');
});