<?php

use Laravel\Ai\Embeddings;

it('fakes embeddings generation', function () {
    Embeddings::fake([
        [[0.1, 0.2, 0.3]]
    ])->preventStrayEmbeddings();

    $embedding = Embeddings::for(['it doesnt matter'])->generate()->first();

    expect($embedding)->toBeArray();
    expect($embedding)->toHaveCount(3);
});
