<?php

test('user can get all roles', function () {
    /** @var Tests\TestCase $this */
    $response = $this->getJson('/roles');

    $response->assertStatus(200)
        ->assertJson([
            ['id' => 'admin', 'name' => 'Admin'],
            ['id' => 'tailor', 'name' => 'Tailor'],
            ['id' => 'customer', 'name' => 'Customer'],
        ]);
});

test('user can get a specific role', function () {
    /** @var Tests\TestCase $this */
    $response = $this->getJson('/roles/admin');

    $response->assertStatus(200)
        ->assertJson(['id' => 'admin', 'name' => 'Admin']);
});

test('user gets 404 for a non-existent role', function () {
    /** @var Tests\TestCase $this */
    $response = $this->getJson('/roles/invalid-role');

    $response->assertStatus(404)
        ->assertJson(['message' => 'Role not found']);
});
