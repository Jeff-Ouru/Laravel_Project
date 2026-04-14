<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class ConfigureInventoryNotifications extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'inventory:configure-notifications {email? : The email address to receive notifications} {--show : Show current notification email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Configure the email address for automatic low stock notifications';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        if ($this->option('show')) {
            $currentEmail = config('app.inventory.notification_email');
            if ($currentEmail) {
                $this->info("Current notification email: {$currentEmail}");
            } else {
                $this->warn('No notification email is currently configured.');
            }
            return;
        }

        $email = $this->argument('email');

        if (!$email) {
            $email = $this->ask('Enter the email address for low stock notifications');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Invalid email address provided.');
            return;
        }

        // Update the .env file
        $envPath = base_path('.env');
        $envContent = File::get($envPath);

        if (str_contains($envContent, 'INVENTORY_NOTIFICATION_EMAIL=')) {
            // Update existing line
            $envContent = preg_replace(
                '/INVENTORY_NOTIFICATION_EMAIL=.*/',
                "INVENTORY_NOTIFICATION_EMAIL={$email}",
                $envContent
            );
        } else {
            // Add new line
            $envContent .= "\nINVENTORY_NOTIFICATION_EMAIL={$email}\n";
        }

        File::put($envPath, $envContent);

        $this->info("Notification email set to: {$email}");
        $this->info('The scheduler will now send daily low stock notifications to this email at 9:00 AM.');
        $this->info('To test immediately, run: php artisan inventory:send-low-stock-notifications');
    }
}
