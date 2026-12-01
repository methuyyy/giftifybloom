<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class OrderStatusChanged extends Notification
{
    use Queueable;

    public function __construct(
        public Order $order,
        public string $status,
        public ?string $message = null,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'kode_order' => $this->order->kode_order,
            'status' => $this->status,
            'status_label' => $this->order->statusLabel(),
            'message' => $this->message ?? $this->defaultMessage(),
            'url' => route('orders.show', $this->order->kode_order),
        ];
    }

    private function defaultMessage(): string
    {
        return match ($this->status) {
            'processing' => 'Pembayaran pesanan '.$this->order->kode_order.' dikonfirmasi. Pesanan sedang diproses.',
            'shipping' => 'Pesanan '.$this->order->kode_order.' sedang dikirim.',
            'completed' => 'Pesanan '.$this->order->kode_order.' telah selesai. Terima kasih sudah berbelanja!',
            'cancelled' => 'Pesanan '.$this->order->kode_order.' dibatalkan.',
            'pending' => 'Pesanan '.$this->order->kode_order.' menunggu pembayaran.',
            default => 'Status pesanan '.$this->order->kode_order.' diperbarui.',
        };
    }
}
