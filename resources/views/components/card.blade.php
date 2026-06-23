@props(['title' => null, 'padding' => 'p-6'])

<div {{ $attributes->merge(['class' => 'bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden']) }}>
    @if($title)
        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
            <h3 class="text-lg font-medium text-gray-900">{{ $title }}</h3>
            @if(isset($actions))
                <div>{{ $actions }}</div>
            @endif
        </div>
    @endif
    
    <div class="{{ $padding }}">
        {{ $slot }}
    </div>

    @if(isset($footer))
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
            {{ $footer }}
        </div>
    @endif
</div>
