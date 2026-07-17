<aside class="flex flex-col h-screen fixed left-0 top-0 w-64 py-6 z-50 bg-slate-900 border-r border-slate-800 shadow-xl">
    <div class="px-6 mb-10">
        <h1 class="text-2xl font-black text-white tracking-tighter">{{ \App\Utils\Options::get('site_name') ?? 'CIVICFIX' }}</h1>
        <p class="font-sans text-sm tracking-wide text-slate-400">Admin Portal</p>
    </div>
    <nav class="flex-1 space-y-2">
        <a class="{{ request()->routeIs('home') ? 'bg-blue-700 text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800' }} flex items-center gap-3 px-4 py-3 rounded-md mx-2 transition-all"
            href="{{ route('home') }}" target="_blank">
            <span class="material-symbols-outlined">open_in_new</span>
            <span class="font-sans text-sm tracking-wide">View Site</span>
        </a>

        <a class="{{ request()->routeIs('dashboard') || request()->routeIs('admin.dashboard') ? 'bg-blue-700 text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800' }} flex items-center gap-3 px-4 py-3 rounded-md mx-2 transition-all"
            href="{{ route('admin.dashboard') }}">
            <span class="material-symbols-outlined">dashboard</span>
            <span class="font-sans text-sm tracking-wide">Dashboard Overview</span>
        </a>

        <a class="{{ request()->routeIs('complains') || request()->routeIs('admin.complaints.*') ? 'bg-blue-700 text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800' }} flex items-center gap-3 px-4 py-3 rounded-md mx-2 transition-all"
            href="{{ route('complains') }}">
            <span class="material-symbols-outlined">assignment_late</span>
            <span class="font-sans text-sm tracking-wide">Complaint Management</span>
        </a>

        <a class="{{ request()->routeIs('admin.users.*') ? 'bg-blue-700 text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800' }} flex items-center gap-3 px-4 py-3 rounded-md mx-2 transition-all"
            href="{{ route('admin.users.index') }}">
            <span class="material-symbols-outlined">group</span>
            <span class="font-sans text-sm tracking-wide">User Management</span>
        </a>

        <a class="{{ request()->routeIs('admin.analytics') ? 'bg-blue-700 text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800' }} flex items-center gap-3 px-4 py-3 rounded-md mx-2 transition-all"
            href="{{ route('admin.analytics') }}">
            <span class="material-symbols-outlined">analytics</span>
            <span class="font-sans text-sm tracking-wide">Analytics</span>
        </a>

        <a class="{{ request()->routeIs('admin.news.*') ? 'bg-blue-700 text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800' }} flex items-center gap-3 px-4 py-3 rounded-md mx-2 transition-all"
            href="{{ route('admin.news.index') }}">
            <span class="material-symbols-outlined">newspaper</span>
            <span class="font-sans text-sm tracking-wide">News Portal</span>
        </a>

        <a class="{{ request()->routeIs('admin.resolved.*') ? 'bg-blue-700 text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800' }} flex items-center gap-3 px-4 py-3 rounded-md mx-2 transition-all"
            href="{{ route('admin.resolved.index') }}">
            <span class="material-symbols-outlined">verified</span>
            <span class="font-sans text-sm tracking-wide">Resolved Log</span>
        </a>

        <a class="{{ request()->routeIs('admin.settings') ? 'bg-blue-700 text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800' }} flex items-center gap-3 px-4 py-3 rounded-md mx-2 transition-all"
            href="{{ route('admin.settings') }}">
            <span class="material-symbols-outlined">settings</span>
            <span class="font-sans text-sm tracking-wide">Settings</span>
        </a>
    </nav>
    <div class="mt-auto px-6 border-t border-slate-800 pt-6">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-full bg-slate-700 flex items-center justify-center text-white text-sm font-bold flex-shrink-0">{{ substr(auth()->user()?->name ?? 'A', 0, 1) }}</div>
            <div>
                <p class="text-white text-sm font-bold">Hello, {{ auth()->check() ? auth()->user()->name : '' }}</p>
                <p class="text-slate-500 text-xs">{{ auth()->check() ? auth()->user()->email : '' }}</p>
            </div>
        </div>
    </div>
</aside>
