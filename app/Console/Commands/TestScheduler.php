<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class TestScheduler extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:scheduler';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test if the scheduler is working';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Scheduler test command executed successfully!');
        $this->info('Time: ' . now()->format('Y-m-d H:i:s'));
        $this->info('This confirms the scheduler is working.');
        
        // Also run the domain update to test the full flow
        $this->info('Running domain update command...');
        $this->call('domains:update-days');
        
        return 0;
    }
}
