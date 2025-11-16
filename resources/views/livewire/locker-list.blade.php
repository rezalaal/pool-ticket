<div>
    <x-button wire:click='new' wire:loading.remove label="افزودن کمد جدید" class="btn-primary" />
    <x-button wire:click='allAvailable' wire:loading.remove label="آزادسازی تمام کمد ها" class="btn-primary" />
    <hr class="mt-2 border-amber-200">
    
    <div class="grid grid-cols-7 gap-4 mt-4">        
        @foreach ($lockers as $locker)

            @php
                if (! $locker->is_active) {
                    $classes = 'bg-gray-200 border-gray-400 opacity-60';
                } elseif ($locker->is_available) {
                    $classes = 'bg-green-100 border-green-400';
                } else {
                    $classes = 'bg-red-100 border-red-400';
                }
            @endphp

            <div class="border rounded-xl p-4 shadow-xl {{ $classes }}">
                <h3 class="text-center">کمد شماره</h3>

                <p class="text-center text-3xl mt-4 farsi-number font-black">
                    {{ $locker->number }}
                </p>

                <div class="flex justify-around">
                    <div>
                        @if ($locker->is_active)
                            <x-button wire:click='toggleActive({{$locker->id }})' wire:loading.remove icon="o-check-circle" class="btn-square {{ $classes}} border-none" />
                        @else
                            <x-button wire:click='toggleActive({{ $locker->id }})' wire:loading.remove icon="o-x-circle" class="btn-square {{ $classes }} border-0" />
                        @endif
                    </div>
                    <div>
                        @if ($locker->is_available)
                            <x-button wire:click='toggleAvailable({{$locker->id }})' wire:loading.remove icon="o-lock-open" class="btn-square {{ $classes}} border-none" />
                        @else
                            <x-button wire:click='toggleAvailable({{ $locker->id }})' wire:loading.remove icon="o-lock-closed" class="btn-square {{ $classes }} border-0" />
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
