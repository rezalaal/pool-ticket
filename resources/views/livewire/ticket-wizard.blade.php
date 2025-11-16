<div>
    <x-steps wire:model="step" class="border-y border-base-content/10 my-5 py-5">
        <x-step step="1" text="تعرفه" class="grid grid-cols-7 gap-4">
            @foreach ($tariffs as $tariff)
                <x-card title="{{ $tariff->name }}" subtitle="{{ number_format($tariff->price_per_person) }} ﷼" separator progress-indicator class="border farsi-number shadow-lg text-center">
                    <x-button label="انتخاب" wire:click="step2({{$tariff->id}})" class="btn-success text-white"/>
                </x-card>
            @endforeach
        </x-step>
        <x-step step="2" text="تعداد" class="grid grid-cols-7 gap-4">
            @for ($i=1;$i<=20;$i++)
                <x-card title="{{ $i }} نفر" separator progress-indicator class="border shadow-lg text-center farsi-number">
                    <x-button label="انتخاب" wire:click="step3({{$i}})" class="btn-success text-white "/>
                </x-card>
            @endfor
        </x-step>
        <x-step step="3" text="چاپ" class="">
            <x-button label="چاپ بلیط" wire:click="finalize" class="btn-primary" />            
            <table class="table-auto w-full border-collapse mt-4 farsi-number">
                <thead>
                    <tr class="bg-gray-200 text-right">
                        <th class="border p-2">شماره</th>
                        <th class="border p-2">تعرفه</th>
                        <th class="border p-2">تعداد نفرات</th>
                        <th class="border p-2">کمدها</th>
                        <th class="border p-2">مبلغ کل</th>
                        <th class="border p-2">تاریخ ثبت</th>                        
                    </tr>
                </thead>

                <tbody>
                    @if($ticket)
                    <tr class="text-right">
                        <td class="border p-2">
                            {{ $ticket->id }}
                        </td>

                        <td class="border p-2">
                            {{ $ticket->tariff->name }}
                        </td>

                        <td class="border p-2">
                            {{ $ticket->people_count }}
                        </td>

                        <td class="border p-2">
                            {{ $ticket->lockers->pluck('number')->implode('، ') }}
                        </td>

                        <td class="border p-2">
                            {{ number_format($ticket->total_amount, 0, '', '٬') }} ﷼
                        </td>

                        <td class="border p-2">
                            {{ verta($ticket->created_at)->format('Y/m/d H:i') }}
                        </td>

                        
                    </tr>    
                    @else                    
                    <tr>
                        <td class="border p-2 text-center" colspan="8">بلیطی وجود ندارد</td>
                    </tr>
                    @endif
                </tbody>
            </table>

        </x-step>
    </x-steps>
</div>

@script
<script>
    $wire.on('print_tickets', () => {
        window.open('tickets/print', '_blank');
        $wire.dispatch('printed');
    });
</script>
@endscript
