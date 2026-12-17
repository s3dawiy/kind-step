<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CheckAccessExpiry extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:check-access-expiry';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Checks children access expiry dates and updates their payment status if expired.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $now = now();
        
        $expiredChildren = \App\Models\Child::where('payment_status', 'paid')
            ->whereNotNull('access_expiry')
            ->where('access_expiry', '<', $now)
            ->get();

        foreach ($expiredChildren as $child) {
            /** @var \App\Models\Child $child */
            $child->update([
                'payment_status' => 'unpaid'
            ]);
            
            $this->info("Access expired for child: {$child->name} (ID: {$child->id})");
            
            // In a real app, send notification to parent here
        }

        $this->info("Checked access expiry for " . count($expiredChildren) . " children.");
    }
}
