<?php

namespace App\Livewire;

use App\Models\Locker;
use Livewire\Component;

class LockerList extends Component
{
    public $lockers = [];

    public function mount()
    {
        $this->loadLockers();
    }

    public function loadLockers()
    {
        $this->lockers = Locker::orderBy('number')->get();
    }

    public function toggleActive($id)
    {
        $locker = Locker::findOrFail($id);
        $locker->is_active = !$locker->is_active;
        $locker->save();

        $this->loadLockers();
    }

    public function toggleAvailable($id)
    {
        $locker = Locker::findOrFail($id);
        $locker->is_available = !$locker->is_available;
        $locker->save();

        $this->loadLockers();
    }

    public function new()
    {
        $lastLocker = Locker::orderBy('number', 'desc')->first();
        $newNumber = $lastLocker ? $lastLocker->number + 1 : 1;

        Locker::create([
            'number' => $newNumber,
            'is_active' => true,
            'is_available' => true,
        ]);

        $this->loadLockers();
    }

    public function allAvailable()
    {
        Locker::where('is_active', true)
            ->update(['is_available' => true]);

        $this->loadLockers();
    }


    public function render()
    {
        return view('livewire.locker-list');
    }
}
