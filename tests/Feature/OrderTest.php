<?php

use App\Models\User;
use App\Models\Tailor;
use App\Models\Service;
use App\Models\Order;
use App\Models\Customer;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('can create an order with a design image', function () {
    /** @var Tests\TestCase $this */
    Storage::fake('public');

    $user = User::create([
        'name' => 'Customer User',
        'email' => 'customer@example.com',
        'password' => bcrypt('password'),
        'role' => 'customer'
    ]);

    $customer = Customer::create([
        'name' => 'Customer User',
        'phone' => '1234567890',
        'email' => 'customer@example.com'
    ]);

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

    $service = Service::create([
        'tailor_id' => $tailor->id,
        'service_name' => 'Suit Stitching',
        'price' => 150.00
    ]);

    \Laravel\Sanctum\Sanctum::actingAs($user);

    $image = UploadedFile::fake()->image('design.jpg');

    $response = $this->postJson('/orders', [
        'customer_id' => $customer->id,
        'tailor_id' => $tailor->id,
        'service_id' => $service->id,
        'delivery_date' => '2026-06-15',
        'measurement' => 'Chest: 40, Waist: 34',
        'design_image' => $image,
        'dress_type' => 'Suit',
        'price' => 150.00,
        'quantity' => 1,
        'status' => 'Pending'
    ]);

    $response->assertStatus(302);
    $this->assertDatabaseHas('orders', [
        'customer_id' => $customer->id,
        'tailor_id' => $tailor->id,
        'service_id' => $service->id,
        'dress_type' => 'Suit',
        'price' => 150.00
    ]);

    $order = Order::first();
    $this->assertNotNull($order->design_image);
    $this->assertTrue(Storage::disk('public')->exists($order->design_image));
});

test('can update an order with a new design image, deleting the old one', function () {
    /** @var Tests\TestCase $this */
    Storage::fake('public');

    $user = User::create([
        'name' => 'Customer User',
        'email' => 'customer@example.com',
        'password' => bcrypt('password'),
        'role' => 'customer'
    ]);

    $customer = Customer::create([
        'name' => 'Customer User',
        'phone' => '1234567890',
        'email' => 'customer@example.com'
    ]);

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

    $service = Service::create([
        'tailor_id' => $tailor->id,
        'service_name' => 'Suit Stitching',
        'price' => 150.00
    ]);

    $oldImage = UploadedFile::fake()->image('old_design.jpg');
    $oldPath = $oldImage->store('designs', 'public');

    $order = Order::create([
        'customer_id' => $customer->id,
        'tailor_id' => $tailor->id,
        'service_id' => $service->id,
        'delivery_date' => '2026-06-15',
        'measurement' => 'Chest: 40, Waist: 34',
        'design_image' => $oldPath,
        'status' => 'Pending',
        'dress_type' => 'Suit',
        'price' => 150.00,
        'quantity' => 1
    ]);

    $this->assertTrue(Storage::disk('public')->exists($oldPath));

    \Laravel\Sanctum\Sanctum::actingAs($user);

    $newImage = UploadedFile::fake()->image('new_design.jpg');

    $response = $this->putJson("/orders/{$order->id}", [
        'customer_id' => $customer->id,
        'delivery_date' => '2026-06-15',
        'status' => 'Pending',
        'quantity' => 1,
        'measurement' => 'Chest: 42, Waist: 35',
        'design_image' => $newImage,
        'dress_type' => 'Suit',
        'price' => 160.00
    ]);

    $response->assertStatus(302);

    $order->refresh();
    $this->assertEquals('Chest: 42, Waist: 35', $order->measurement);
    $this->assertNotEquals($oldPath, $order->design_image);

    // Old image must be deleted from storage
    $this->assertFalse(Storage::disk('public')->exists($oldPath));
    // New image must exist in storage
    $this->assertTrue(Storage::disk('public')->exists($order->design_image));
});

test('deleting an order deletes its design image', function () {
    /** @var Tests\TestCase $this */
    Storage::fake('public');

    $user = User::create([
        'name' => 'Customer User',
        'email' => 'customer@example.com',
        'password' => bcrypt('password'),
        'role' => 'customer'
    ]);

    $customer = Customer::create([
        'name' => 'Customer User',
        'phone' => '1234567890',
        'email' => 'customer@example.com'
    ]);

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

    $service = Service::create([
        'tailor_id' => $tailor->id,
        'service_name' => 'Suit Stitching',
        'price' => 150.00
    ]);

    $image = UploadedFile::fake()->image('design.jpg');
    $path = $image->store('designs', 'public');

    $order = Order::create([
        'customer_id' => $customer->id,
        'tailor_id' => $tailor->id,
        'service_id' => $service->id,
        'delivery_date' => '2026-06-15',
        'measurement' => 'Chest: 40, Waist: 34',
        'design_image' => $path,
        'status' => 'Pending',
        'dress_type' => 'Suit',
        'price' => 150.00,
        'quantity' => 1
    ]);

    $this->assertTrue(Storage::disk('public')->exists($path));

    \Laravel\Sanctum\Sanctum::actingAs($user);

    $response = $this->deleteJson("/orders/{$order->id}");

    $response->assertStatus(302);
    $this->assertDatabaseMissing('orders', ['id' => $order->id]);
    $this->assertFalse(Storage::disk('public')->exists($path));
});

test('can mark order as delivered and view WhatsApp links', function () {
    /** @var Tests\TestCase $this */
    
    $user = User::create([
        'name' => 'Admin User',
        'email' => 'admin@example.com',
        'password' => bcrypt('password'),
        'role' => 'admin'
    ]);

    $customer = Customer::create([
        'name' => 'John Doe',
        'phone' => '1234567890',
        'email' => 'john@example.com'
    ]);

    $order = Order::create([
        'order_number' => 'ORD-999',
        'customer_id' => $customer->id,
        'dress_type' => 'Suit',
        'quantity' => 1,
        'price' => 100.00,
        'delivery_date' => '2026-06-30',
        'status' => 'Ready'
    ]);

    // Test delivered PATCH route
    $response = $this->actingAs($user)->patch("/orders/{$order->id}/delivered");

    $response->assertRedirect();
    $response->assertSessionHas('success', 'Order Delivered');

    $order->refresh();
    $this->assertEquals('Delivered', $order->status);

    // Test viewing the order details page shows the WhatsApp link
    $response = $this->actingAs($user)->get("/orders/{$order->id}");
    $response->assertStatus(200);
    $response->assertSee('WhatsApp Customer');
    $response->assertSee('ORD-999');
});

test('can assign rack location and create invoice', function () {
    /** @var Tests\TestCase $this */
    $user = User::create([
        'name' => 'Admin User',
        'email' => 'admin-test-invoice@example.com',
        'password' => bcrypt('password'),
        'role' => 'admin'
    ]);

    $customer = Customer::create([
        'name' => 'Jane Smith',
        'phone' => '0987654321',
        'email' => 'jane@example.com'
    ]);

    $order = Order::create([
        'order_number' => 'ORD-12345',
        'customer_id' => $customer->id,
        'dress_type' => 'Gown',
        'quantity' => 2,
        'price' => 200.00,
        'delivery_date' => '2026-07-01',
        'status' => 'Rack Storage'
    ]);

    $rackLocation = \App\Models\RackLocation::first();

    $response = $this->actingAs($user)->post(route('orders.assign-rack', $order), [
        'rack_location_id' => $rackLocation->id,
        'total_amount' => 400.00,
        'advance_amount' => 100.00,
    ]);

    $response->assertRedirect();
    
    $order->refresh();
    $this->assertEquals('Ready', $order->status);
    $this->assertEquals($rackLocation->id, $order->rack_location_id);
    
    $this->assertDatabaseHas('invoices', [
        'order_id' => $order->id,
        'total_amount' => 400.00,
        'advance_amount' => 100.00,
        'balance_amount' => 300.00,
    ]);
});

test('ready orders without rack location load rack grid', function () {
    /** @var Tests\TestCase $this */
    $user = User::create([
        'name' => 'Admin User',
        'email' => 'admin-test-ready-rack@example.com',
        'password' => bcrypt('password'),
        'role' => 'admin'
    ]);

    $customer = Customer::create([
        'name' => 'Jane Smith',
        'phone' => '0987654321',
        'email' => 'jane@example.com'
    ]);

    $order = Order::create([
        'order_number' => 'ORD-123456',
        'customer_id' => $customer->id,
        'dress_type' => 'Gown',
        'quantity' => 2,
        'price' => 200.00,
        'delivery_date' => '2026-07-01',
        'status' => 'Ready',
        'rack_location_id' => null
    ]);

    $response = $this->actingAs($user)->get(route('orders.show', $order));

    $response->assertStatus(200);
    $response->assertSee('Assign Storage Rack Location');
});

