<?php

namespace Voyager\Contracts\IOPools;

interface Waiter
{

    /** The backend takes it directly, or the Waiter can relay it. */
    public function supports(WakeReason $kind): bool;

    /**
     * @param int|float|null $deadline absolute hrtime(true) of the soonest deadline, a float where an int is 32 bits, or null
     * @return array<string, list<Wake>>
     */
    public function wait(int|float|null $deadline = null): array;

    /** The backend's descriptor(): readable whenever a wait would return something, or null. */
    public function descriptor(): ?int;

    /** Bring the backend's registrations in line with what the resources want now, without waiting. */
    public function sync(): void;
}