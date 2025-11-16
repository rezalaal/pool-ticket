<div class="farsi-number">
    <h2 class="text-xl font-bold mb-4">لیست بلیت‌ها</h2>

    <table class="table-auto w-full border-collapse">
        <thead>
            <tr class="bg-gray-200 text-right">
                <th class="border p-2">شماره</th>
                <th class="border p-2">تعرفه</th>
                <th class="border p-2">تعداد نفرات</th>
                <th class="border p-2">کمدها</th>
                <th class="border p-2">مبلغ کل</th>
                <th class="border p-2">تاریخ ثبت</th>
                <th class="border p-2">زمان چاپ</th>
                {{-- <th class="border p-2"></th> --}}
            </tr>
        </thead>

        <tbody>
            @forelse ($tickets as $ticket)
                <tr class="text-right">
                    <td class="border p-2">{{ $ticket->id }}</td>

                    <td class="border p-2">
                        {{ $ticket->tariff->name ?? '-' }}
                    </td>

                    <td class="border p-2">
                        {{ $ticket->people_count }}
                    </td>

                    <td class="border p-2">
                        @foreach ($ticket->lockers as $locker)
                            <span class="px-2 py-1 bg-gray-100 rounded ml-1">
                                {{ $locker->number }}
                            </span>
                        @endforeach
                    </td>

                    <td class="border p-2">
                        {{ number_format($ticket->total_amount) }} ﷼
                    </td>

                    <td class="border p-2">
                        {{ verta($ticket->created_at)->format('Y/m/d H:i') }}
                    </td>

                    <td class="border p-2">
                        @if($ticket->printed_at)
                            {{ verta($ticket->printed_at)->format('Y/m/d H:i') }}
                        @else
                            <span class="text-gray-400">چاپ نشده</span>
                        @endif
                    </td>
                    {{-- <td class="border p-2">
                        <x-button icon="o-printer" class="btn-circle btn-ghost" />
                    </td> --}}
                </tr>
            @empty
                <tr>
                    <td class="border p-2 text-center" colspan="7">
                        بلیتی وجود ندارد
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">
        {{ $tickets->links() }}
    </div>
</div>
