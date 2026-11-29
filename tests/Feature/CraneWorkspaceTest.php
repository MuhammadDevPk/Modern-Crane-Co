<?php

declare(strict_types=1);

use Inertia\Testing\AssertableInertia;

test('home route renders the Workspace Inertia page', function (): void {
    $this->get(route('home'))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page): AssertableInertia => $page->component('Workspace'));
});
