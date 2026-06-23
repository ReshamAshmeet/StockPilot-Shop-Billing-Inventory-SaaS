<aside class="absolute inset-y-0 left-0 z-20 w-64 bg-[#f2f3f7] border-r border-gray-200 transition-transform transform -translate-x-full md:translate-x-0 flex flex-col h-full" id="sidebar">
    <div class="flex items-center justify-center h-[72px] shrink-0">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-xl font-bold tracking-tight text-gray-800">
            <svg class="w-8 h-8 text-[#3b82f6]" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
            <span>Stock<span class="text-[#3b82f6]">Pilot</span></span>
        </a>
    </div>

    <div class="flex-1 overflow-y-auto py-6 no-scrollbar">
        <nav class="px-4 space-y-1.5">
            <a href="{{ route('dashboard') }}" @class(['flex items-center gap-3 px-4 py-2.5 rounded-full transition-all duration-200 text-sm font-medium', 'bg-[#e4eeff] text-[#3b82f6]' => request()->routeIs('dashboard'), 'text-gray-500 hover:bg-gray-200 hover:text-gray-800' => !request()->routeIs('dashboard')])>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Dashboard
            </a>
            
            <!-- Master Data -->
            <div class="pt-5 pb-2">
                <p class="px-4 text-xs font-semibold text-gray-400 tracking-wider">MASTER DATA</p>
            </div>
            <a href="{{ route('categories.index') }}" @class(['flex items-center gap-3 px-4 py-2.5 rounded-full transition-all duration-200 text-sm font-medium', 'bg-[#e4eeff] text-[#3b82f6]' => request()->routeIs('categories.*'), 'text-gray-500 hover:bg-gray-200 hover:text-gray-800' => !request()->routeIs('categories.*')])>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                Categories
            </a>
            <a href="{{ route('brands.index') }}" @class(['flex items-center gap-3 px-4 py-2.5 rounded-full transition-all duration-200 text-sm font-medium', 'bg-[#e4eeff] text-[#3b82f6]' => request()->routeIs('brands.*'), 'text-gray-500 hover:bg-gray-200 hover:text-gray-800' => !request()->routeIs('brands.*')])>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                Brands
            </a>
            <a href="{{ route('units.index') }}" @class(['flex items-center gap-3 px-4 py-2.5 rounded-full transition-all duration-200 text-sm font-medium', 'bg-[#e4eeff] text-[#3b82f6]' => request()->routeIs('units.*'), 'text-gray-500 hover:bg-gray-200 hover:text-gray-800' => !request()->routeIs('units.*')])>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path></svg>
                Units
            </a>

            <!-- Products -->
            <div class="pt-5 pb-2">
                <p class="px-4 text-xs font-semibold text-gray-400 tracking-wider">INVENTORY</p>
            </div>
            <a href="{{ route('products.index') }}" @class(['flex items-center gap-3 px-4 py-2.5 rounded-full transition-all duration-200 text-sm font-medium', 'bg-[#e4eeff] text-[#3b82f6]' => request()->routeIs('products.*'), 'text-gray-500 hover:bg-gray-200 hover:text-gray-800' => !request()->routeIs('products.*')])>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                Products
            </a>

            <!-- People -->
            <div class="pt-5 pb-2">
                <p class="px-4 text-xs font-semibold text-gray-400 tracking-wider">PEOPLE</p>
            </div>
            <a href="{{ route('customers.index') }}" @class(['flex items-center gap-3 px-4 py-2.5 rounded-full transition-all duration-200 text-sm font-medium', 'bg-[#e4eeff] text-[#3b82f6]' => request()->routeIs('customers.*'), 'text-gray-500 hover:bg-gray-200 hover:text-gray-800' => !request()->routeIs('customers.*')])>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                Customers
            </a>
            <a href="{{ route('suppliers.index') }}" @class(['flex items-center gap-3 px-4 py-2.5 rounded-full transition-all duration-200 text-sm font-medium', 'bg-[#e4eeff] text-[#3b82f6]' => request()->routeIs('suppliers.*'), 'text-gray-500 hover:bg-gray-200 hover:text-gray-800' => !request()->routeIs('suppliers.*')])>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                Suppliers
            </a>

            <!-- Sales -->
            <div class="pt-5 pb-2">
                <p class="px-4 text-xs font-semibold text-gray-400 tracking-wider">SALES</p>
            </div>
            <a href="{{ route('sales.index') }}" @class(['flex items-center gap-3 px-4 py-2.5 rounded-full transition-all duration-200 text-sm font-medium', 'bg-[#e4eeff] text-[#3b82f6]' => request()->routeIs('sales.*'), 'text-gray-500 hover:bg-gray-200 hover:text-gray-800' => !request()->routeIs('sales.*')])>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                Sales & Invoices
            </a>

            <!-- Expenses -->
            <div class="pt-5 pb-2">
                <p class="px-4 text-xs font-semibold text-gray-400 tracking-wider">EXPENSES</p>
            </div>
            <a href="{{ route('expenses.index') }}" @class(['flex items-center gap-3 px-4 py-2.5 rounded-full transition-all duration-200 text-sm font-medium', 'bg-[#e4eeff] text-[#3b82f6]' => request()->routeIs('expenses.*'), 'text-gray-500 hover:bg-gray-200 hover:text-gray-800' => !request()->routeIs('expenses.*')])>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Expenses
            </a>
            <a href="{{ route('expense-categories.index') }}" @class(['flex items-center gap-3 px-4 py-2.5 rounded-full transition-all duration-200 text-sm font-medium', 'bg-[#e4eeff] text-[#3b82f6]' => request()->routeIs('expense-categories.*'), 'text-gray-500 hover:bg-gray-200 hover:text-gray-800' => !request()->routeIs('expense-categories.*')])>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                Categories
            </a>

            <!-- Reports -->
            <div class="pt-5 pb-2">
                <p class="px-4 text-xs font-semibold text-gray-400 tracking-wider">REPORTS</p>
            </div>
            <a href="{{ route('reports.profit_loss') }}" @class(['flex items-center gap-3 px-4 py-2.5 rounded-full transition-all duration-200 text-sm font-medium', 'bg-[#e4eeff] text-[#3b82f6]' => request()->routeIs('reports.*'), 'text-gray-500 hover:bg-gray-200 hover:text-gray-800' => !request()->routeIs('reports.*')])>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                Profit & Loss
            </a>

            <!-- Settings -->
            <div class="pt-5 pb-2">
                <p class="px-4 text-xs font-semibold text-gray-400 tracking-wider">SYSTEM</p>
            </div>
            <a href="{{ route('settings.index') }}" @class(['flex items-center gap-3 px-4 py-2.5 rounded-full transition-all duration-200 text-sm font-medium', 'bg-[#e4eeff] text-[#3b82f6]' => request()->routeIs('settings.*'), 'text-gray-500 hover:bg-gray-200 hover:text-gray-800' => !request()->routeIs('settings.*')])>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                Settings
            </a>
        </nav>
    </div>
</aside>

<!-- Mobile Overlay -->
<div class="fixed inset-0 bg-gray-900 bg-opacity-20 backdrop-blur-sm z-10 hidden md:hidden" id="sidebarOverlay" onclick="document.getElementById('sidebar').classList.toggle('-translate-x-full'); this.classList.toggle('hidden');"></div>
