<?php

namespace App\Livewire;

use App\Models\Ticket;
use Livewire\Component;
use Livewire\WithPagination;

class TicketsList extends Component
{
    use WithPagination;

    public function render()
    {
        return view('livewire.tickets-list', [
            'tickets' => Ticket::latest('created_at')->paginate(10)
        ]);
    }
}
