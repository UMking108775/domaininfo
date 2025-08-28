<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Domain;
use App\Mail\DomainExpiryAlert;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class UpdateDomainDays extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'domains:update-days';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update days until expiry for all domains and send email alerts';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting domain days update...');
        
        $domains = Domain::with('user')->get();
        $updatedCount = 0;
        $alertCount = 0;
        
        foreach ($domains as $domain) {
            // Update days until expiry
            $oldDays = $domain->days_until_expiry;
            $domain->updateDaysUntilExpiry();
            $newDays = $domain->days_until_expiry;
            
            if ($oldDays !== $newDays) {
                $updatedCount++;
                $this->line("Updated {$domain->domain_name}: {$oldDays} → {$newDays} days");
            }
            
            // Check if email alert should be sent
            if ($this->shouldSendAlert($domain)) {
                $this->sendEmailAlert($domain);
                $alertCount++;
                $this->line("Alert sent for {$domain->domain_name} ({$newDays} days left)");
            }
        }
        
        $this->info("Completed! Updated {$updatedCount} domains, sent {$alertCount} alerts.");
    }
    
    /**
     * Check if an email alert should be sent for the domain
     */
    private function shouldSendAlert(Domain $domain): bool
    {
        // Check if email alerts are enabled
        if (!$domain->email_alerts_enabled) {
            return false;
        }
        
        // Check if domain has expiry date
        if (!$domain->expiry_date) {
            return false;
        }
        
        $daysUntilExpiry = $domain->days_until_expiry;
        
        // Define multiple alert intervals (in days before expiry)
        $alertIntervals = [60, 57, 30, 14, 7, 3, 1];
        
        // Check if current days match any alert interval
        if (!in_array($daysUntilExpiry, $alertIntervals)) {
            return false;
        }
        
        // Check if we haven't sent an alert for this specific interval recently (within 24 hours)
        $lastAlertKey = "last_alert_{$daysUntilExpiry}_days";
        $lastAlertSent = $domain->getAttribute($lastAlertKey);
        
        if ($lastAlertSent && $lastAlertSent->diffInHours(now()) < 24) {
            return false;
        }
        
        return true;
    }
    
    /**
     * Send email alert for domain expiry
     */
    private function sendEmailAlert(Domain $domain): void
    {
        try {
            $daysUntilExpiry = $domain->days_until_expiry;
            
            Mail::to($domain->user->email)->send(new DomainExpiryAlert($domain));
            
            // Update last alert sent timestamp for this specific interval
            $lastAlertKey = "last_alert_{$daysUntilExpiry}_days";
            $domain->update([$lastAlertKey => now()]);
            
        } catch (\Exception $e) {
            $this->error("Failed to send alert for {$domain->domain_name}: " . $e->getMessage());
        }
    }
}
