<div>
    <div class="overflow-x-auto">
        <x-modal wire:model="newTariffModal" title="تعرفه جدید" class="backdrop-blur">
            <x-form wire:submit="save">
                <x-input label="عنوان" wire:model="name" />
                <x-input label="مبلغ برای هر نفر به ریال" wire:model="price_per_person" prefix="﷼"  />
                <x-button label="ذخیره" class="btn-primary" type="submit" spinner="save" />
            </x-form>
        </x-modal>
        
        <x-button label="تعرفه جدید" @click="$wire.newTariffModal = true" class="btn-primary"/>
        
        <x-modal wire:model="editModal" title="ویرایش تعرفه" class="backdrop-blur">
            <x-form wire:submit="update">
                <x-input label="عنوان" wire:model="name" />
                <x-input label="مبلغ برای هر نفر به ریال" wire:model="price_per_person" prefix="﷼"  />
                <x-button label="ذخیره" class="btn-primary" type="submit" spinner="update" />
            </x-form>
        </x-modal>
        <hr class="border-amber-300 mt-2">
        <table class="table mt-4">
            <thead>
                <tr>
                    <th>#</th>
                    <th>عنوان تعرفه</th>
                    <th class="text-center">قیمت برای هر نفر به ریال</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tariffs as $tariff)
                    <tr class="hover:bg-base-300 {{ $tariff->is_active ? 'bg-gray-50' : 'bg-red-200'}}">
                        <th class="farsi-number">{{ $tariff->id }}</th>
                        <td>{{ $tariff->name }}</td>
                        <td class="farsi-number text-center">{{ number_format($tariff->price_per_person) }} ﷼</td>
                        <td>
                            @if ($tariff->is_active)
                                <x-button wire:click='toggleActive({{$tariff->id }})' wire:loading:remove icon="o-check-circle" class="btn-circle btn-ghost" />
                            @else
                                <x-button wire:click='toggleActive({{$tariff->id }})' wire:loading:remove icon="o-x-circle" class="btn-circle btn-ghost" />
                            @endif
                            <x-button wire:click='openEditModal({{$tariff->id }})' wire:loading:remove icon="o-pencil-square" class="btn-circle btn-ghost" />
                        </td>
                    </tr>  
                @endforeach
            </tbody>
        </table>
    </div>
</div>
