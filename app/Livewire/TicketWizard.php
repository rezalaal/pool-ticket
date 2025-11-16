<?php

namespace App\Livewire;

use App\Models\Locker;
use Livewire\Attributes\On;
use Livewire\Component;
use App\Models\Tariff;
use App\Models\Ticket;
use Mary\Traits\Toast;

class TicketWizard extends Component
{
    use Toast;
    public $step = 1;
    public $tariffId;
    public $selectedTariff;
    public $peopleCount = 1;
    public $tariffs = [];
    public $tickets = [];
    public $ticket;

    public function mount()
    {
        $this->loadTariffs();
    }

    public function loadTariffs()
    {
        $this->tariffs = Tariff::where('is_active', true)->orderBy('title')->get();
    }

    public function step2($id)
    {
        $this->tariffId = $id;
        $this->selectedTariff = Tariff::find($this->tariffId);
        $this->step = 2;
    }

    public function step3($number)
    {
        $this->peopleCount = $number;
        $needLockers = ceil($this->peopleCount /2);
        $lockers = Locker::where('is_active', true)
                        ->where('is_available', true)
                        ->inRandomOrder()
                        ->limit($needLockers)
                        ->get();

        if($lockers->count() < $needLockers) {
            $this->error('کمد کافی برای این تعداد نفرات موجود نیست');
            return;
        }
        
        $ticket = Ticket::create([
            'tariff_id' => $this->selectedTariff->id,
            'people_count' => $this->peopleCount,
            'total_amount' => $this->selectedTariff->price_per_person * $this->peopleCount,
        ]);

        $this->ticket = $ticket;
        foreach($lockers as $locker) {
            $ticket->lockers()->attach($locker->id);
            $locker->update(['is_available' => false]);
        }

        $peopleRemaining = $this->peopleCount;
        $this->tickets = [];
        

        foreach ($lockers as $locker) {

            $capacityUsed = $peopleRemaining >= 2 ? 2 : 1;

            $this->tickets[] = [
                'ticket_id'     => $ticket->id,
                'locker_number' => $locker->number,
                'tariff_title'  => $this->selectedTariff->name,
                'price'         => $this->selectedTariff->price_per_person,
                'capacity_used' => $capacityUsed,
                'date'          => verta($ticket->created_at)->format('Y/m/d'),
                'time'          => verta($ticket->created_at)->format('H:i'),
            ];

            $peopleRemaining -= $capacityUsed;
        }

        
        session()->put('tickets_to_print', $this->tickets);        
        $this->step = 3;
    }

    public function finalize()
    {
        $ticket = Ticket::find($this->ticket->id);
        if(!$ticket) {
            $this->error('بلیت یافت نشد');
            return;
        }
        $ticket->printed_at = now();
        $ticket->save();
        $this->dispatch('print_tickets');
    }

    #[On('printed')]
    public function resetStep()
    {
        $this->step = 1;
    }


    public function render()
    {
        return view('livewire.ticket-wizard');
    }
}
