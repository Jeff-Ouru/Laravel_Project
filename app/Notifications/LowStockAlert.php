<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Inventory;

class LowStockAlert extends Notification implements ShouldQueue
{
    use Queueable;

    public $lowStockItems;

    /**
     * Create a new notification instance.
     */
    public function __construct($lowStockItems)
    {
        $this->lowStockItems = $lowStockItems;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Low Stock Alert - Pharmacy Inventory')
            ->greeting('Dear ' . $notifiable->name . ',')
            ->line('The following inventory items are running low on stock and require immediate attention:')
            ->line('')
            ->when(count($this->lowStockItems) > 0, function ($mail) {
                foreach ($this->lowStockItems as $item) {
                    $mail->line('• **' . $item->item_name . '** (' . $item->item_code . ')');
                    $mail->line('  Current Stock: ' . $item->quantity . ' ' . $item->unit);
                    $mail->line('  Reorder Level: ' . $item->reorder_level . ' ' . $item->unit);
                    $mail->line('');
                }
            })
            ->action('View Inventory', url('/inventory'))
            ->line('Please review these items and consider restocking to avoid stockouts.')
            ->salutation('Best regards, Pharmacy Inventory System');
    }

    /**
     * Get the database representation of the notification.
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'message' => 'Low stock alert for ' . count($this->lowStockItems) . ' items',
            'items' => $this->lowStockItems->pluck('item_name')->toArray(),
            'type' => 'low_stock_alert',
            'action_url' => '/inventory',
        ];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'low_stock_items' => $this->lowStockItems,
        ];
    }
}
