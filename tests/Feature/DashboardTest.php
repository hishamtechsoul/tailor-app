<?php

use App\Models\User;
use App\Models\Tailor;
use App\Models\Service;
use App\Models\Order;
use App\Models\Customer;
use App\Models\Appointment;

test('unauthenticated users are redirected to login', function () {
    /** @var Tests\TestCase $this */
    $response = $this->get('/dashboard');

    $response->assertRedirect('/login');
});

test('authenticated users can access the dashboard and see correct statistics', function () {
    /** @var Tests\TestCase $this */

    // Create an auth user to sign in as
    $authUser = User::create([
        'name' => 'Admin User',
        'email' => 'admin@example.com',
        'password' => bcrypt('password'),
        'role' => 'admin'
    ]);

    // Create customers (in the new customers table)
    $customer1 = Customer::create([
        'name' => 'John Doe',
        'phone' => '1234567890',
        'email' => 'john@example.com',
        'gender' => 'Male',
        'dob' => '1990-01-01'
    ]);

    $customer2 = Customer::create([
        'name' => 'Jane Smith',
        'phone' => '0987654321',
        'email' => 'jane@example.com',
        'gender' => 'Female',
        'dob' => '1992-02-02'
    ]);

    // Create a tailor
    $tailorUser = User::create([
        'name' => 'Tailor User',
        'email' => 'tailor@example.com',
        'password' => bcrypt('password'),
        'role' => 'tailor'
    ]);

    $tailor = Tailor::create([
        'user_id' => $tailorUser->id,
        'shop_name' => 'Stitch Magic',
        'phone' => '1234567890',
        'location' => 'Downtown',
    ]);

    // Create orders with new database columns
    // Order 1: Pending
    $order1 = Order::create([
        'order_number' => 'ORD-001',
        'customer_id' => $customer1->id,
        'tailor_id' => $tailor->id,
        'dress_type' => 'Suit',
        'quantity' => 1,
        'price' => 150.00,
        'delivery_date' => '2026-06-15',
        'status' => 'Pending'
    ]);

    // Order 2: Delivered (completed)
    $order2 = Order::create([
        'order_number' => 'ORD-002',
        'customer_id' => $customer2->id,
        'tailor_id' => $tailor->id,
        'dress_type' => 'Shirt',
        'quantity' => 2,
        'price' => 50.00,
        'delivery_date' => '2026-06-16',
        'status' => 'Delivered'
    ]);

    // Create a today's appointment
    Appointment::create([
        'customer_id' => $customer1->id,
        'appointment_date' => today()->toDateString(),
        'appointment_time' => '10:00:00',
        'status' => 'scheduled'
    ]);

    // Act: login and access dashboard
    $response = $this->actingAs($authUser)->get('/dashboard');

    // Assert
    $response->assertStatus(200);
    $response->assertViewHas('totalCustomers', 2);
    $response->assertViewHas('totalOrders', 2);
    $response->assertViewHas('pendingOrders', 1);
    $response->assertViewHas('completedOrders', 1);
    $response->assertViewHas('todayRevenue', 250.00); // (150*1) + (50*2)
    $response->assertViewHas('monthlyRevenue', 250.00);
    $response->assertViewHas('activeTailors', 1);
    $response->assertViewHas('appointmentsToday', 1);

    $orders = $response->viewData('orders');
    $this->assertCount(2, $orders);
    $this->assertEquals($order2->id, $orders->first()->id); // Latest first
});
