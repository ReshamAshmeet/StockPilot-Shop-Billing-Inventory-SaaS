@props(['title' => null, 'padding' => 'p-6 md:p-8', 'headerBorder' => true])

<div {{ $attributes->merge(['class' => 'dashboard-card overflow-hidden']) }}>
    @if($title)
        <div class="px-6 md:px-8 py-5 {{ $headerBorder ? 'border-b border-gray-50' : '' }} flex justify-between items-center bg-white">
            <h3 class="text-lg font-semibold text-gray-800">{{ $title }}</h3>
            @if(isset($actions))
                <div class="flex items-center gap-3">{{ $actions }}</div>
            @endif
        </div>
    @endif
    
    <div class="{{ $padding }} bg-white">
        {{ $slot }}
    </div>

    @if(isset($footer))
        <div class="px-6 md:px-8 py-4 bg-gray-50/50 border-t border-gray-50">
            {{ $footer }}
        </div>
    @endif
</div>
