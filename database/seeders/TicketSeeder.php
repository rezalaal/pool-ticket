<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Ticket;
use App\Models\Locker;
use App\Models\Tariff;

class TicketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (Tariff::count() === 0) {
            $this->call(TariffSeeder::class);
        }
        if (Locker::count() === 0) {
            $this->call(LockerSeeder::class);
        }

        Ticket::factory()
            ->count(20)
            ->create()
            ->each(function ($ticket) {

                $needed = (int) ceil($ticket->people_count / 2);

                $lockers = Locker::where('is_available', true)
                    ->limit($needed)
                    ->get();

                foreach ($lockers as $locker) {
                    $ticket->lockers()->attach($locker->id);
                    $locker->update(['is_available' => false]);
                }
            });
    }
}
