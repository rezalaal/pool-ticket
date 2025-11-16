<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>چاپ بلیط استخر شهروند</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @page { size: 80mm auto; margin: 5mm; }
    </style>
</head>
<body data-theme="light">

@foreach ($tickets as $t)
    <div class="ticket farsi-number flex flex-col items-center p-4 border m-1 border-dashed">
        <h1 class="font-black">به استخر شهروند خوش آمدید</h1>
        <div class="flex justify-between mt-2 gap-4">
            <p>شماره بلیت: <span class="font-bold">{{ $t['ticket_id'] }}</span></p>
            <p>تاریخ: <span class="font-bold">{{ $t['date'] }}</span></p>
        </div>
        <div class="p-4 bg-gray-300 w-full flex gap-4 justify-between items-center">
            <p>شماره کمد: <span class="number font-bold text-3xl">{{ $t['locker_number'] }}</span></p>
        <p class="font-bold">
            {{ $t['capacity_used'] == 1 ? 'یک‌نفره' : 'دونفره' }}
        </p>
        </div>
        <div>نوع تعرفه: {{ $t['tariff_title'] }}</div>        
        <div>مبلغ هر نفر: <span class="font-bold">{{ number_format($t['price'],0,'','٬') }}</span> ﷼</div>
        <div class="flex gap-4 p-2">
            <p>زمان ورود: <span class="font-bold">{{ $t['time'] }}</span></p>
            <p>زمان خروج: <span class="font-bold">{{ verta($t['time'])->addHours(2)->format('H:i') }}</span></p>
        </div>
        <hr class="border w-full">
        <div class="text-[9px]">
            <p>زمان استفاده <span class="text-xs font-bold">۲ ساعت </span>  می باشد</p>
            <p>به ازای هر ۱۰ دقیقه تاخیر ۱۰۰۰ تومان دریافت می گردد</p>
            <p>بلیت فقط در همان روز صدور و اعتبار دارد</p>
        </div>
    </div>

    @if(!$loop->last)
        <div style="page-break-after: always;"></div>
    @endif
@endforeach

<script>
    window.print();
</script>

</body>
</html>
