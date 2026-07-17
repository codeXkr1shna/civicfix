<header
            class="flex justify-between items-center w-full px-6 py-3 bg-white border-b border-slate-200 sticky top-0 z-40">
            <div class="flex items-center gap-4 flex-1">
                <div class="relative w-96">
                    <span
                        class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"
                        data-icon="search">search</span>
                    <input
                        class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-blue-700 transition-colors"
                        placeholder="Search reports, users, or tickets..." type="text" />
                </div>
            </div>
            <div class="flex items-center gap-4">
                <button class="p-2 text-slate-600 hover:bg-slate-50 rounded-full transition-colors relative">
                    <span class="material-symbols-outlined" data-icon="notifications">notifications</span>
                    <span class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full border-2 border-white"></span>
                </button>
                <a href="{{ route('logout') }}"
                    class="flex items-center gap-2 px-4 py-2 bg-blue-700 text-white rounded-lg hover:bg-blue-800 transition-colors">
                    <span class="material-symbols-outlined" data-icon="logout">logout</span>
                    <span class="font-sans text-sm tracking-wide">Logout</span>
                </a>
            </div>
        </header>