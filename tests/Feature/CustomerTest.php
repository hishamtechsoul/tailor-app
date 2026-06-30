<?php

use App\Models\User;
use App\Models\Customer;
use App\Models\Order;

function createCustomerTestUser(): User
{
    return User::create([
        'name' => 'Customer Tester',
        'email' => 'customer.tester@example.com',
        'password' => bcrypt('password'),
        'role' => 'admin'
    ]);
}

test('unauthenticated users are redirected from customers routes', function () {
    /** @var Tests\TestCase $this */
    $this->get(route('customers.index'))->assertRedirect('/login');
});

test('authenticated users can view customers list with order count badge', function () {
    /** @var Tests\TestCase $this */
    $user = createCustomerTestUser();

    $customer = Customer::create([
        'name' => 'Jane Smith',
        'phone' => '9876543210',
        'email' => 'jane@example.com',
        'gender' => 'Female',
        'dob' => '1995-05-15',
    ]);

    // Create 3 orders for the customer
    Order::create([
        'customer_id' => $customer->id,
        'dress_type' => 'Kurta',
        'status' => 'Pending',
        'delivery_date' => now()->addDays(5)->toDateString(),
        'price' => 150,
        'quantity' => 1,
    ]);
    Order::create([
        'customer_id' => $customer->id,
        'dress_type' => 'Kurta',
        'status' => 'Stitching',
        'delivery_date' => now()->addDays(6)->toDateString(),
        'price' => 120,
        'quantity' => 1,
    ]);
    Order::create([
        'customer_id' => $customer->id,
        'dress_type' => 'Salwar',
        'status' => 'Delivered',
        'delivery_date' => now()->subDays(1)->toDateString(),
        'price' => 100,
        'quantity' => 1,
    ]);

    $response = $this->actingAs($user)->get(route('customers.index'));

    $response->assertStatus(200);
    $response->assertSee('Jane Smith');
    // Verify the order count 3 is visible in the view
    $response->assertSee('3');
    $response->assertSee('Add Measurement');
});

test('storing customer creates order with default clothing item price', function () {
    /** @var Tests\TestCase $this */
    $user = createCustomerTestUser();

    $response = $this->actingAs($user)->post(route('customers.store'), [
        'name' => 'John Doe',
        'phone' => '1234567890',
        'gender' => 'Male',
        'selected_item' => 'Shirt',
    ]);

    $response->assertRedirect(route('orders.index'));

    $customer = Customer::where('name', 'John Doe')->first();
    $this->assertNotNull($customer);
    $this->assertEquals('Shirt', $customer->selected_item);

    // Verify order was created with default price of 500
    $order = Order::where('customer_id', $customer->id)->first();
    $this->assertNotNull($order);
    $this->assertEquals('Shirt', $order->dress_type);
    $this->assertEquals(500, $order->price);
});

test('storing customer creates order with custom service override price', function () {
    /** @var Tests\TestCase $this */
    $user = createCustomerTestUser();

    // Create tailor and service for custom override
    $tailor = \App\Models\Tailor::create([
        'user_id' => $user->id,
        'shop_name' => 'Royal Stitches',
        'phone' => '1234567890',
        'location' => 'Down Town',
    ]);

    $service = \App\Models\Service::create([
        'tailor_id' => $tailor->id,
        'service_name' => 'Shirt Custom Service',
        'price' => 750.00,
    ]);

    $response = $this->actingAs($user)->post(route('customers.store'), [
        'name' => 'John Doe Custom',
        'phone' => '1234567890',
        'gender' => 'Male',
        'selected_item' => 'Shirt',
    ]);

    $response->assertRedirect(route('orders.index'));

    $customer = Customer::where('name', 'John Doe Custom')->first();
    $this->assertNotNull($customer);
    $this->assertEquals('Shirt', $customer->selected_item);

    // Verify order was created with override price of 750 and correct service_id & tailor_id
    $order = Order::where('customer_id', $customer->id)->first();
    $this->assertNotNull($order);
    $this->assertEquals('Shirt', $order->dress_type);
    $this->assertEquals(750.00, $order->price);
    $this->assertEquals($service->id, $order->service_id);
    $this->assertEquals($tailor->id, $order->tailor_id);
});

test('storing customer without selected_item is successful and does not create an order', function () {
    /** @var Tests\TestCase $this */
    $user = createCustomerTestUser();

    $response = $this->actingAs($user)->post(route('customers.store'), [
        'name' => 'John No Dress',
        'phone' => '5555555555',
        'email' => 'nodress@example.com',
        'gender' => 'Male',
        'selected_item' => '',
    ]);

    $response->assertRedirect(route('customers.index'));

    $customer = Customer::where('name', 'John No Dress')->first();
    $this->assertNotNull($customer);
    $this->assertNull($customer->selected_item);
    $this->assertEquals('nodress@example.com', $customer->email);

    // Verify no order was created
    $orderCount = Order::where('customer_id', $customer->id)->count();
    $this->assertEquals(0, $orderCount);
});
