<div class="p-4" dir="rtl">
    <div class="tabs tabs-box">
        <input type="radio" name="tabs" class="tab text-xs" aria-label="صدور بلیط" checked="checked"/>
        <div class="tab-content bg-base-100 border-base-300 p-6">
            <livewire:ticket-wizard/>
        </div>

        <input type="radio" name="tabs" class="tab text-xs" aria-label="کمد ها" />
        <div class="tab-content bg-base-100 border-base-300 p-6">        
            <livewire:locker-list />
        </div>

        <input type="radio" name="tabs" class="tab text-xs" aria-label="تعرفه ها"/>
        <div class="tab-content bg-base-100 border-base-300 p-6">
            <livewire:tariff-list />
        </div>

        <input type="radio" name="tabs" class="tab text-xs" aria-label="بلیت ها"/>
        <div class="tab-content bg-base-100 border-base-300 p-6">
            <livewire:tickets-list />
        </div>

    </div>
</div>
