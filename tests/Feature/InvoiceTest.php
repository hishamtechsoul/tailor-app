<?php

use App\Models\User;
use App\Models\Order;
use App\Models\Customer;
use App\Models\Invoice;

test('unauthenticated users are redirected from invoices routes', function () {
    /** @var Tests\TestCase $this */
    $this->get(route('invoices.index'))->assertRedirect('/login');
});

test('authenticated users can view invoices list', function () {
    /** @var Tests\TestCase $this */
    $user = User::create([
        'name' => 'Admin User',
        'email' => 'admin-inv-test@example.com',
        'password' => bcrypt('password'),
        'role' => 'admin'
    ]);

    $customer = Customer::create([
        'name' => 'Bob Doe',
        'phone' => '1112223333',
        'email' => 'bob@example.com'
    ]);

    $order = Order::create([
        'order_number' => 'ORD-INV-1',
        'customer_id' => $customer->id,
        'dress_type' => 'Shirt',
        'quantity' => 1,
        'price' => 50.00,
        'delivery_date' => '2026-06-30',
        'status' => 'Ready'
    ]);

    $invoice = Invoice::create([
        'order_id' => $order->id,
        'total_amount' => 50.00,
        'advance_amount' => 10.00,
        'balance_amount' => 40.00,
    ]);

    $response = $this->actingAs($user)->get(route('invoices.index'));

    $response->assertStatus(200);
    $response->assertSee('Bob Doe');
    $response->assertSee('ORD-INV-1');
    $response->assertSee('#INV-' . $invoice->id);
});

test('authenticated users can delete an invoice', function () {
    /** @var Tests\TestCase $this */
    $user = User::create([
        'name' => 'Admin User',
        'email' => 'admin-inv-test-del@example.com',
        'password' => bcrypt('password'),
        'role' => 'admin'
    ]);

    $customer = Customer::create([
        'name' => 'Bob Doe',
        'phone' => '1112223333',
        'email' => 'bob@example.com'
    ]);

    $order = Order::create([
        'order_number' => 'ORD-INV-2',
        'customer_id' => $customer->id,
        'dress_type' => 'Shirt',
        'quantity' => 1,
        'price' => 50.00,
        'delivery_date' => '2026-06-30',
        'status' => 'Ready'
    ]);

    $invoice = Invoice::create([
        'order_id' => $order->id,
        'total_amount' => 50.00,
        'advance_amount' => 10.00,
        'balance_amount' => 40.00,
    ]);

    $this->assertDatabaseHas('invoices', ['id' => $invoice->id]);

    $response = $this->actingAs($user)->delete(route('invoices.destroy', $invoice));

    $response->assertRedirect(route('invoices.index'));
    $this->assertDatabaseMissing('invoices', ['id' => $invoice->id]);
});

test('authenticated users can view an invoice details page', function () {
    /** @var Tests\TestCase $this */
    $user = User::create([
        'name' => 'Admin User',
        'email' => 'admin-inv-test-show@example.com',
        'password' => bcrypt('password'),
        'role' => 'admin'
    ]);

    $customer = Customer::create([
        'name' => 'Jane Doe',
        'phone' => '4445556666',
        'email' => 'jane@example.com'
    ]);

    $order = Order::create([
        'order_number' => 'ORD-INV-3',
        'customer_id' => $customer->id,
        'dress_type' => 'Gown',
        'quantity' => 1,
        'price' => 150.00,
        'delivery_date' => '2026-07-05',
        'status' => 'Ready'
    ]);

    $invoice = Invoice::create([
        'order_id' => $order->id,
        'total_amount' => 150.00,
        'advance_amount' => 50.00,
        'balance_amount' => 100.00,
    ]);

    $response = $this->actingAs($user)->get(route('invoices.show', $invoice));

    $response->assertStatus(200);
    $response->assertSee('Jane Doe');
    $response->assertSee('ORD-INV-3');
    $response->assertSee('#INV-' . $invoice->id);
    $response->assertSee('Total Amount:');
    $response->assertSee('Balance Due:');
});

test('authenticated users can download invoice pdf', function () {
    /** @var Tests\TestCase $this */
    $user = User::create([
        'name' => 'Admin User',
        'email' => 'admin-pdf-test@example.com',
        'password' => bcrypt('password'),
        'role' => 'admin'
    ]);

    $customer = Customer::create([
        'name' => 'John Doe',
        'phone' => '1234567890',
    ]);

    $order = Order::create([
        'order_number' => 'ORD-PDF-1',
        'customer_id' => $customer->id,
        'dress_type' => 'Suit',
        'quantity' => 1,
        'price' => 200.00,
        'delivery_date' => '2026-07-10',
        'status' => 'Ready'
    ]);

    $invoice = Invoice::create([
        'order_id' => $order->id,
        'total_amount' => 200.00,
        'advance_amount' => 50.00,
        'balance_amount' => 150.00,
    ]);

    $response = $this->actingAs($user)->get(route('invoices.pdf', $invoice));

    $response->assertStatus(200);
    $response->assertHeader('Content-Type', 'application/pdf');
});

test('guests cannot download invoice pdf without valid signature', function () {
    /** @var Tests\TestCase $this */
    $customer = Customer::create([
        'name' => 'Guest User',
        'phone' => '0987654321',
    ]);

    $order = Order::create([
        'order_number' => 'ORD-PDF-2',
        'customer_id' => $customer->id,
        'dress_type' => 'Suit',
        'quantity' => 1,
        'price' => 200.00,
        'delivery_date' => '2026-07-10',
        'status' => 'Ready'
    ]);

    $invoice = Invoice::create([
        'order_id' => $order->id,
        'total_amount' => 200.00,
        'advance_amount' => 50.00,
        'balance_amount' => 150.00,
    ]);

    $response = $this->get(route('invoices.pdf', $invoice));

    $response->assertStatus(403);
});

test('guests can download invoice pdf with valid signature', function () {
    /** @var Tests\TestCase $this */
    $customer = Customer::create([
        'name' => 'Guest User 2',
        'phone' => '1122334455',
    ]);

    $order = Order::create([
        'order_number' => 'ORD-PDF-3',
        'customer_id' => $customer->id,
        'dress_type' => 'Suit',
        'quantity' => 1,
        'price' => 200.00,
        'delivery_date' => '2026-07-10',
        'status' => 'Ready'
    ]);

    $invoice = Invoice::create([
        'order_id' => $order->id,
        'total_amount' => 200.00,
        'advance_amount' => 50.00,
        'balance_amount' => 150.00,
    ]);

    $signedUrl = Illuminate\Support\Facades\URL::signedRoute('invoices.pdf', ['invoice' => $invoice->id]);

    $response = $this->get($signedUrl);

    $response->assertStatus(200);
    $response->assertHeader('Content-Type', 'application/pdf');
});

test('invoice is automatically created and updated with order events', function () {
    /** @var Tests\TestCase $this */
    $customer = Customer::create([
        'name' => 'Auto Invoice Test',
        'phone' => '1234567890',
    ]);

    $order = Order::create([
        'order_number' => 'ORD-AUTO-INV-1',
        'customer_id' => $customer->id,
        'dress_type' => 'Suit',
        'quantity' => 2,
        'price' => 125.00,
        'delivery_date' => '2026-07-10',
        'status' => 'Pending'
    ]);

    $this->assertDatabaseHas('invoices', [
        'order_id' => $order->id,
        'total_amount' => 250.00,
        'advance_amount' => 0.00,
        'balance_amount' => 250.00,
    ]);

    $order->update([
        'price' => 150.00,
    ]);

    $this->assertDatabaseHas('invoices', [
        'order_id' => $order->id,
        'total_amount' => 300.00,
        'advance_amount' => 0.00,
        'balance_amount' => 300.00,
    ]);
});


