<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Notifications\OrderStatusChanged;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class OrderNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_confirming_payment_notifies_the_customer(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'customer']);
        $payment = $this->createOrderWithPayment($customer);

        $this->actingAs($admin)
            ->post(route('admin.payments.confirm', $payment))
            ->assertRedirect();

        $notification = $customer->fresh()->notifications()->first();

        $this->assertNotNull($notification);
        $this->assertSame($payment->order->kode_order, $notification->data['kode_order']);
    }

    public function test_updating_order_status_notifies_the_customer(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'customer']);
        $order = $this->createOrder($customer);

        $this->actingAs($admin)
            ->post(route('admin.orders.status', $order), ['status' => 'shipping'])
            ->assertRedirect();

        $notification = $customer->fresh()->notifications()->first();

        $this->assertNotNull($notification);
        $this->assertSame('shipping', $notification->data['status']);
    }

    public function test_customer_can_mark_a_notification_as_read(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $order = $this->createOrder($customer);

        $customer->notify(new OrderStatusChanged($order, 'shipping'));
        $notification = $customer->fresh()->notifications()->first();

        $this->assertNull($notification->read_at);

        $this->actingAs($customer)
            ->post(route('notifications.read', $notification->id))
            ->assertRedirect(route('orders.show', $order->kode_order));

        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_customer_can_mark_all_notifications_as_read(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $order = $this->createOrder($customer);

        $customer->notify(new OrderStatusChanged($order, 'processing'));
        $customer->notify(new OrderStatusChanged($order, 'shipping'));

        $this->actingAs($customer)
            ->post(route('notifications.read-all'))
            ->assertRedirect();

        $this->assertSame(0, $customer->fresh()->unreadNotifications()->count());
    }

    public function test_notifications_page_lists_the_customers_notifications(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $order = $this->createOrder($customer);

        $customer->notify(new OrderStatusChanged($order, 'shipping'));

        $this->actingAs($customer)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee($order->kode_order);
    }

    private function createOrder(User $customer): Order
    {
        return Order::create([
            'kode_order' => 'GB-'.Str::upper(Str::random(10)),
            'user_id' => $customer->id,
            'status' => 'pending',
            'status_pembayaran' => 'pending',
        ]);
    }

    private function createOrderWithPayment(User $customer): Payment
    {
        $order = $this->createOrder($customer);

        return Payment::create([
            'kode_payment' => 'PAY-'.Str::upper(Str::random(10)),
            'order_id' => $order->id,
            'user_id' => $customer->id,
            'jumlah' => 150000,
            'metode' => 'transfer',
            'status' => 'pending',
        ]);
    }
}
