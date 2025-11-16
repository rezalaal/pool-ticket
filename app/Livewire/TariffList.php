<?php

namespace App\Livewire;

use App\Models\Tariff;
use Livewire\Component;

class TariffList extends Component
{
    public $tariffs = [];
    public $id;
    public $name;
    public $price_per_person;
    public $newTariffModal = false;
    public $editModal = false;

    public function mount()
    {
        $this->loadTariffs();
    }

    public function loadTariffs()
    {
        $this->tariffs = Tariff::orderBy('title')->get();
    }

    public function save()
    {       
        $validated = $this->validate([
            'name' => 'required|string|max:255',
            'price_per_person' => 'required|numeric|min:0',
        ],[
            'name.required' => 'عنوان ضروری است',
            'name.string' => 'عنوان باید متنی باشد',
            'name.max' => 'تعداد کاراکترهای نام نباید بیشتر از ۲۵۵ باشد ',
            'price_per_person.required' => 'مبلغ الزامی است',
            'price_per_person.numeric' => 'مبلغ باید عددی باشد',
            'price_per_person.min' => 'عدد بزرگتر از صفر باشد'
        ]);

        Tariff::create($validated);


        $this->name = '';
        $this->price_per_person = '';

        $this->newTariffModal = false;
        $this->loadTariffs();
    }

    public function openEditModal($id)
    {
        $tariff = Tariff::find($id);
        if($tariff) {
            $this->name = $tariff->name;
            $this->price_per_person = $tariff->price_per_person;
            $this->editModal = true;
            $this->id = $tariff->id;
        }
    }

    public function update()
    {       
        $validated = $this->validate([
            'id' => 'required|exists:tariffs,id',
            'name' => 'required|string|max:255',
            'price_per_person' => 'required|numeric|min:0',
        ],[
            'name.required' => 'عنوان ضروری است',
            'name.string' => 'عنوان باید متنی باشد',
            'name.max' => 'تعداد کاراکترهای نام نباید بیشتر از ۲۵۵ باشد ',
            'price_per_person.required' => 'مبلغ الزامی است',
            'price_per_person.numeric' => 'مبلغ باید عددی باشد',
            'price_per_person.min' => 'عدد بزرگتر از صفر باشد'
        ]);
        
        $tariff = Tariff::findOrFail($validated['id']);
        $tariff->update([
            'name' => $validated['name'],
            'price_per_person' => $validated['price_per_person'],
        ]);



        $this->name = '';
        $this->price_per_person = '';
        $this->id = null;

        $this->editModal = false;
        $this->loadTariffs();
    }


    public function toggleActive($id)
    {
        $tariff = Tariff::find($id);
        $tariff->is_active = !$tariff->is_active;
        $tariff->save();
        $this->loadTariffs();
    }

    public function render()
    {
        return view('livewire.tariff-list');
    }
}
