@props(['title', 'value', 'icon', 'color' => 'indigo', 'trend' => null, 'trendUp' => true])

<div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6 flex items-center">
    <div class="p-3 rounded-full bg-{{ $color }}-100 text-{{ $color }}-600 mr-4">
        {{ $icon }}
    </div>
    <div class="flex-1">
        <p class="text-sm font-medium text-gray-500 truncate">{{ $title }}</p>
        <p class="mt-1 text-2xl font-semibold text-gray-900">{{ $value }}</p>
    </div>
    @if($trend)
        <div class="ml-4 flex items-center {{ $trendUp ? 'text-green-600' : 'text-red-600' }}">
            @if($trendUp)
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
            @else
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path></svg>
            @endif
            <span class="text-sm font-medium">{{ $trend }}</span>
        </div>
    @endif
</div>
