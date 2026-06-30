<?php

use App\Models\User;
use App\Models\Tailor;

function createTestUser(): User
{
    return User::create([
        'name' => 'John Tailor',
        'email' => 'john.tailor@example.com',
        'password' => bcrypt('password'),
        'role' => 'tailor'
    ]);
}

test('unauthenticated users are redirected from tailors routes', function () {
    /** @var Tests\TestCase $this */
    $this->get(route('tailors.index'))->assertRedirect('/login');
    $this->get(route('tailors.create'))->assertRedirect('/login');
    $this->post(route('tailors.store'), [])->assertRedirect('/login');
});

test('authenticated users can view tailors list', function () {
    /** @var Tests\TestCase $this */
    $user = createTestUser();

    $tailor = Tailor::create([
        'user_id' => $user->id,
        'shop_name' => 'Royal Stitches',
        'phone' => '1234567890',
        'location' => 'Down Town',
        'description' => 'Fine bespoke tailoring'
    ]);

    $response = $this->actingAs($user)->get(route('tailors.index'));
    
    $response->assertStatus(200);
    $response->assertSee('Royal Stitches');
    $response->assertSee('1234567890');
    $response->assertSee('Down Town');
});

test('authenticated users can access create page', function () {
    /** @var Tests\TestCase $this */
    $user = createTestUser();

    $response = $this->actingAs($user)->get(route('tailors.create'));
    $response->assertStatus(200);
    $response->assertSee('Add Tailor Profile');
});

test('authenticated users can store a valid tailor profile', function () {
    /** @var Tests\TestCase $this */
    $user = createTestUser();

    $data = [
        'shop_name' => 'Creative Threads',
        'phone' => '987654321',
        'location' => 'Main Avenue 45',
        'description' => 'Premium boutique',
    ];

    $response = $this->actingAs($user)->post(route('tailors.store'), $data);

    $response->assertRedirect(route('tailors.index'));
    $this->assertDatabaseHas('tailors', array_merge($data, ['user_id' => $user->id]));
});

test('authenticated users can edit and update a tailor profile', function () {
    /** @var Tests\TestCase $this */
    $user = createTestUser();

    $tailor = Tailor::create([
        'user_id' => $user->id,
        'shop_name' => 'Original Shop',
        'phone' => '5551234',
        'location' => 'Old Road',
    ]);

    $response = $this->actingAs($user)->get(route('tailors.edit', $tailor));
    $response->assertStatus(200);
    $response->assertSee('Edit Tailor Profile');

    $updatedData = [
        'shop_name' => 'Updated Shop',
        'phone' => '5559876',
        'location' => 'New Road',
        'description' => 'Newly renovated'
    ];

    $response = $this->actingAs($user)->put(route('tailors.update', $tailor), $updatedData);

    $response->assertRedirect(route('tailors.index'));
    $this->assertDatabaseHas('tailors', array_merge(['id' => $tailor->id], $updatedData));
});

test('authenticated users can view tailor details', function () {
    /** @var Tests\TestCase $this */
    $user = createTestUser();

    $tailor = Tailor::create([
        'user_id' => $user->id,
        'shop_name' => 'Royal Stitches',
        'phone' => '1234567890',
        'location' => 'Down Town',
        'description' => 'Fine bespoke tailoring'
    ]);

    $response = $this->actingAs($user)->get(route('tailors.show', $tailor));
    $response->assertStatus(200);
    $response->assertSee('Royal Stitches');
    $response->assertSee('Down Town');
    $response->assertSee('Fine bespoke tailoring');
});

test('authenticated users can delete a tailor profile', function () {
    /** @var Tests\TestCase $this */
    $user = createTestUser();

    $tailor = Tailor::create([
        'user_id' => $user->id,
        'shop_name' => 'Temp Shop',
        'phone' => '0000000',
        'location' => 'Unknown',
    ]);

    $this->assertDatabaseCount('tailors', 1);

    $response = $this->actingAs($user)->delete(route('tailors.destroy', $tailor));

    $response->assertRedirect(route('tailors.index'));
    $this->assertDatabaseCount('tailors', 0);
});
