<?php

use App\Models\User;
use App\Models\Customer;
use App\Models\Measurement;

function createTestAdmin(): User
{
    return User::create([
        'name' => 'Test Admin',
        'email' => 'admin-test@example.com',
        'password' => bcrypt('password'),
        'role' => 'admin'
    ]);
}

function createTestCustomer(): Customer
{
    return Customer::create([
        'name' => 'John Doe',
        'phone' => '1234567890',
        'email' => 'john@example.com',
        'gender' => 'Male',
        'dob' => '1990-01-01'
    ]);
}

test('unauthenticated users are redirected from measurements routes', function () {
    /** @var Tests\TestCase $this */
    $this->get(route('measurements.index'))->assertRedirect('/login');
    $this->get(route('measurements.create'))->assertRedirect('/login');
    $this->post(route('measurements.store'), [])->assertRedirect('/login');
});

test('authenticated users can view measurements list', function () {
    /** @var Tests\TestCase $this */
    $user = createTestAdmin();
    $customer = createTestCustomer();

    Measurement::create([
        'customer_id' => $customer->id,
        'neck' => 15.5,
        'chest' => 40.0,
    ]);

    $response = $this->actingAs($user)->get(route('measurements.index'));
    
    $response->assertStatus(200);
    $response->assertSee('John Doe');
    $response->assertSee('15.5');
    $response->assertSee('40');
});

test('authenticated users can search measurements', function () {
    /** @var Tests\TestCase $this */
    $user = createTestAdmin();
    $customer = createTestCustomer();

    $otherCustomer = Customer::create([
        'name' => 'Alice Cooper',
        'phone' => '9876543210',
    ]);

    Measurement::create([
        'customer_id' => $customer->id,
        'neck' => 15.5,
    ]);

    Measurement::create([
        'customer_id' => $otherCustomer->id,
        'neck' => 12.0,
    ]);

    // Search for 'Alice'
    $response = $this->actingAs($user)->get(route('measurements.index', ['search' => 'Alice']));
    
    $response->assertStatus(200);
    $response->assertSee('Alice Cooper');
    $response->assertDontSee('John Doe');
});

test('authenticated users can access create page', function () {
    /** @var Tests\TestCase $this */
    $user = createTestAdmin();

    $response = $this->actingAs($user)->get(route('measurements.create'));
    $response->assertStatus(200);
    $response->assertSee('Add Measurement');
});

test('authenticated users can store a valid measurement', function () {
    /** @var Tests\TestCase $this */
    $user = createTestAdmin();
    $customer = createTestCustomer();

    $data = [
        'customer_id' => $customer->id,
        'neck' => 16.0,
        'chest' => 42.5,
        'waist' => 36.0,
        'shoulder' => 18.5,
        'sleeve' => 25.0,
        'hip' => 44.0,
        'length' => 31.0,
        'arm_hole' => 9.5,
        'bicep' => 14.0,
        'elbow_round' => 12.0,
        'thigh_circumference' => 22.0,
        'knee_round' => 16.0,
        'leg_opening' => 8.5,
        'inseam' => 30.0,
        'bottom_opening' => 9.0,
        'bust' => 36.0,
        'underbust' => 30.0,
        'front_neck' => 7.0,
        'back_neck' => 8.0,
    ];

    $response = $this->actingAs($user)->post(route('measurements.store'), $data);

    $response->assertRedirect(route('orders.create', ['customer_id' => $customer->id]));
    $this->assertDatabaseHas('measurements', $data);
});

test('authenticated users cannot store measurement with invalid customer', function () {
    /** @var Tests\TestCase $this */
    $user = createTestAdmin();

    $data = [
        'customer_id' => 9999, // Non-existent ID
        'neck' => 16.0,
    ];

    $response = $this->actingAs($user)->post(route('measurements.store'), $data);

    $response->assertSessionHasErrors(['customer_id']);
    $this->assertDatabaseCount('measurements', 0);
});

test('authenticated users can edit and update a measurement', function () {
    /** @var Tests\TestCase $this */
    $user = createTestAdmin();
    $customer = createTestCustomer();

    $measurement = Measurement::create([
        'customer_id' => $customer->id,
        'neck' => 15.0,
    ]);

    $response = $this->actingAs($user)->get(route('measurements.edit', $measurement));
    $response->assertStatus(200);
    $response->assertSee('Edit Measurement');

    $updatedData = [
        'customer_id' => $customer->id,
        'neck' => 15.5,
        'chest' => 41.0,
    ];

    $response = $this->actingAs($user)->put(route('measurements.update', $measurement), $updatedData);

    $response->assertRedirect(route('measurements.index'));
    $this->assertDatabaseHas('measurements', array_merge(['id' => $measurement->id], $updatedData));
});

test('authenticated users can delete a measurement', function () {
    /** @var Tests\TestCase $this */
    $user = createTestAdmin();
    $customer = createTestCustomer();

    $measurement = Measurement::create([
        'customer_id' => $customer->id,
        'neck' => 15.0,
    ]);

    $this->assertDatabaseCount('measurements', 1);

    $response = $this->actingAs($user)->delete(route('measurements.destroy', $measurement));

    $response->assertRedirect(route('measurements.index'));
    $this->assertDatabaseCount('measurements', 0);
});
