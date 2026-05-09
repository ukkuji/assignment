<?php

test('services endpoint returns service data as json', function () {
    $response = $this->getJson('/api/services');

    $response
        ->assertOk()
        ->assertJson([
            'status' => 'success',
        ])
        ->assertJsonStructure([
            'status',
            'data' => [
                '*' => [
                    'name',
                    'description',
                    'price',
                    'category',
                ],
            ],
        ]);
});
