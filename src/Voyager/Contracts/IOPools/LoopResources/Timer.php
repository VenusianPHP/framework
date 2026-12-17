<?php

namespace Voyager\Contracts\IOPools\LoopResources;

interface Timer extends Deadlined
{
    public function interval(): int|float|null;

    public function cancel(): void;

    public function cancelled(): bool;
}