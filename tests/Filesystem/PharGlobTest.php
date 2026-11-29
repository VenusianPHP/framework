<?php

use Symfony\Component\Process\Process;
use Voyager\Filesystem\Filesystem;

/*
 * glob() reads the real filesystem only, so Filesystem::glob() matches a pattern inside a phar
 * itself: a packaged app finds its own migrations there. The phar is built in a child process,
 * since this process has phar.readonly on.
 */
beforeEach(function () {
    $this->root = sys_get_temp_dir().'/venusian-phar-glob-'.bin2hex(random_bytes(6));
    mkdir($this->root.'/app/database/migrations', 0777, true);
    mkdir($this->root.'/app/database/seeders');
    file_put_contents($this->root.'/app/database/migrations/2026_01_02_000001_create_b_table.php', '<?php');
    file_put_contents($this->root.'/app/database/migrations/2026_01_01_000001_create_a_table.php', '<?php');
    file_put_contents($this->root.'/app/database/migrations/notes.txt', 'x');
    file_put_contents($this->root.'/app/database/migrations/.hidden_file.php', '<?php');
    file_put_contents($this->root.'/app/database/seeders/DatabaseSeeder.php', '<?php');
    file_put_contents($this->root.'/build.php', '<?php $phar = new Phar($argv[1]); $phar->buildFromDirectory($argv[2]); $phar->setStub("<?php __HALT_COMPILER();");');
    (new Process([PHP_BINARY, '-d', 'phar.readonly=0', $this->root.'/build.php', $this->root.'/app.phar', $this->root.'/app']))->mustRun();
    $this->phar = 'phar://'.$this->root.'/app.phar';
});

afterEach(function () {
    (new Filesystem)->deleteDirectory($this->root);
});

it('finds the files a pattern names inside a phar, sorted, where glob() finds none', function () {
    $pattern = $this->phar.'/database/migrations/*_*.php';

    expect(glob($pattern))->toBe([])
        ->and((new Filesystem)->glob($pattern))->toBe([
            $this->phar.'/database/migrations/2026_01_01_000001_create_a_table.php',
            $this->phar.'/database/migrations/2026_01_02_000001_create_b_table.php',
        ]);
});

it('matches a wildcard directory, only directories when asked, a plain path, and nothing for no match', function () {
    $files = new Filesystem;

    expect($files->glob($this->phar.'/database/*/*.php'))->toBe([
        $this->phar.'/database/migrations/2026_01_01_000001_create_a_table.php',
        $this->phar.'/database/migrations/2026_01_02_000001_create_b_table.php',
        $this->phar.'/database/seeders/DatabaseSeeder.php',
    ])
        ->and($files->glob($this->phar.'/database/*', GLOB_ONLYDIR))->toBe([$this->phar.'/database/migrations', $this->phar.'/database/seeders'])
        ->and($files->glob($this->phar.'/database/migrations/notes.txt'))->toBe([$this->phar.'/database/migrations/notes.txt'])
        ->and($files->glob($this->phar.'/database/missing/*.php'))->toBe([])
        ->and($files->glob($this->phar.'/database/migrations/*.sql'))->toBe([]);
});
