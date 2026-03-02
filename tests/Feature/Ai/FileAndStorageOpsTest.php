<?php

use Laravel\Ai\Files;
use Laravel\Ai\Files\Document;
use Laravel\Ai\Stores;

it('fakes provider file and store operations', function () {
    Files::fake()->preventStrayOperations();
    Stores::fake()->preventStrayOperations();

    $file = Files::put(Document::fromPath('some path'));
    $store = Stores::create('test-store');
    $store->add($file, ['team_id' => 1]);

    expect($file->id())->not()->toBeEmpty();
});
