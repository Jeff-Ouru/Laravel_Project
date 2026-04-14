<?php

namespace App\Console\Commands;

use App\Models\Inventory;
use App\Models\User;
use App\Notifications\LowStockAlert;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;

class SendLowStockNotifications extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'inventory:send-low-stock-notifications {--email= : Email address to send notifications to} {--user= : User ID to notify}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send low stock notifications via Laravel notifications system';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $lowStockItems = Inventory::lowStock()->active()->get();

        if ($lowStockItems->isEmpty()) {
            $this->info('No low stock items found.');
            return;
        }

        // Determine recipients
        $recipients = collect();

        if ($this->option('email')) {
            // Find user by email
            $user = User::where('email', $this->option('email'))->first();
            if ($user) {
                $recipients->push($user);
            } else {
                $this->error("User with email {$this->option('email')} not found.");
                return;
            }
        } elseif ($this->option('user')) {
            // Find user by ID
            $user = User::find($this->option('user'));
            if ($user) {
                $recipients->push($user);
            } else {
                $this->error("User with ID {$this->option('user')} not found.");
                return;
            }
        } else {
            // Send to all admin users
            $recipients = User::role('Admin')->get();
            if ($recipients->isEmpty()) {
                $this->error('No admin users found to send notifications to.');
                return;
            }
        }

        // Send notifications
        Notification::send($recipients, new LowStockAlert($lowStockItems));

        $this->info("Low stock notifications sent to {$recipients->count()} recipient(s) for {$lowStockItems->count()} items.");
    }
}
