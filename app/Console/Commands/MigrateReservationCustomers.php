<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Reservation;
use App\Models\Customer;

class MigrateReservationCustomers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:migrate-reservation-customers';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $updated = 0;
        $skipped = 0;
        $reservations = Reservation::whereNull('customer_id')->get();
        foreach ($reservations as $reservation) {
            // Email-based migration removed
        }
        $this->info("Migration complete. Updated: $updated, Skipped: $skipped");
        return 0;
    }
}
