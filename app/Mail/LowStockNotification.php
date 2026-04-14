<?php

namespace App\Mail;

use App\Models\Inventory;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LowStockNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $lowStockItems;
    public $expiredItems;

    /**
     * Create a new message instance.
     */
    public function __construct($lowStockItems, $expiredItems = null)
    {
        $this->lowStockItems = $lowStockItems;
        $this->expiredItems = $expiredItems ?? collect();
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pharmacy Inventory Alert - Low Stock & Expired Items',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.low_stock_notification',
            with: [
                'lowStockItems' => $this->lowStockItems,
                'expiredItems' => $this->expiredItems,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
