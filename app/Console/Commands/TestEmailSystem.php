<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Domain;
use Illuminate\Support\Facades\Mail;
use App\Mail\DomainExpiryAlert;

class TestEmailSystem extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:email-system {--force : Force send test email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test the email alert system';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Testing Email Alert System...');
        
        // Get all domains with email alerts enabled
        $domainsWithAlerts = Domain::where('email_alerts_enabled', true)->get();
        
        $this->info("Found {$domainsWithAlerts->count()} domains with email alerts enabled.");
        
        foreach ($domainsWithAlerts as $domain) {
            $this->info("Domain: {$domain->domain_name}");
            $this->info("  - Alert days before: {$domain->alert_days_before}");
            $this->info("  - Days until expiry: {$domain->days_until_expiry}");
            $this->info("  - User email: " . ($domain->user->email ?? 'No user'));
            
            // Define multiple alert intervals (in days before expiry)
            $alertIntervals = [60, 57, 30, 14, 7, 3, 1];
            
            // Check if alert should be sent
            $shouldSend = in_array($domain->days_until_expiry, $alertIntervals) || $this->option('force');
            
            if ($shouldSend) {
                $this->info("  - Should send alert: YES" . ($this->option('force') ? ' (forced)' : '') . " - {$domain->days_until_expiry} days alert");
                
                // Send test email
                try {
                    Mail::to($domain->user->email)->send(new DomainExpiryAlert($domain));
                    $this->info("  - Test email sent successfully!");
                } catch (\Exception $e) {
                    $this->error("  - Failed to send email: " . $e->getMessage());
                }
            } else {
                $this->info("  - Should send alert: NO (days don't match any interval)");
                
                // Show when the next alert will be triggered
                $nextAlert = null;
                foreach ($alertIntervals as $interval) {
                    if ($domain->days_until_expiry > $interval) {
                        $nextAlert = $interval;
                        break;
                    }
                }
                
                if ($nextAlert) {
                    $daysUntilNextAlert = $domain->days_until_expiry - $nextAlert;
                    $this->info("  - Next alert will be sent in {$daysUntilNextAlert} days (at {$nextAlert} days before expiry)");
                } else {
                    $this->info("  - All alert thresholds have passed");
                }
            }
            
            $this->line('');
        }
        
        $this->info('Email system test completed!');
    }
}
