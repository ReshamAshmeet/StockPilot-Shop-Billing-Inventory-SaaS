@props(['title', 'buttonText' => null, 'buttonUrl' => null])

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8">
    <div>
        <h2 class="text-[26px] font-bold text-gray-800 leading-tight tracking-tight">
            {{ $title }}
        </h2>
        @if(isset($slot) && $slot->isNotEmpty())
            <div class="mt-1.5 text-sm text-gray-500 font-medium">
                {{ $slot }}
            </div>
        @endif
    </div>

    @if(isset($actions) || ($buttonText && $buttonUrl))
        <div class="mt-4 sm:mt-0 flex gap-3">
            @if(isset($actions))
                {{ $actions }}
            @endif
            
            @if($buttonText && $buttonUrl)
            <a href="{{ $buttonUrl }}" class="inline-flex items-center justify-center px-4 py-2.5 bg-[#3b82f6] border border-transparent rounded-xl font-semibold text-xs text-white uppercase tracking-wider hover:bg-blue-600 focus:bg-blue-600 active:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-sm">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                {{ $buttonText }}
            </a>
            @endif
        </div>
    @endif
</div>
