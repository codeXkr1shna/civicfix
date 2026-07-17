<header class="fixed top-0 w-full z-50 border-b border-gray-200 bg-white/95 backdrop-blur-sm">
  <div class="max-w-[1280px] mx-auto flex items-center justify-between px-6 h-16">
    <a href="{{ route('home') }}" class="text-2xl font-black tracking-tighter text-primary">CIVICFIX</a>
    <nav class="hidden md:flex items-center space-x-8 text-sm font-medium">
      <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-primary' : 'text-gray-600 hover:text-primary' }} transition-colors">Home</a>
      <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'text-primary' : 'text-gray-600 hover:text-primary' }} transition-colors">About</a>
      <a href="{{ route('news') }}" class="{{ request()->routeIs('news') ? 'text-primary' : 'text-gray-600 hover:text-primary' }} transition-colors">News</a>
      <a href="{{ route('profile') }}" class="{{ request()->routeIs('profile') ? 'text-primary' : 'text-gray-600 hover:text-primary' }} transition-colors">Profile</a>
      <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'text-primary' : 'text-gray-600 hover:text-primary' }} transition-colors">Contact</a>
      <a href="{{ route('resolved') }}" class="{{ request()->routeIs('resolved') ? 'text-primary' : 'text-gray-600 hover:text-primary' }} transition-colors">Resolved Log</a>
    </nav>
    <div class="flex items-center gap-3">
      @auth
        <a href="{{ route('dashboard') }}" class="px-5 py-2 bg-primary text-white text-sm font-semibold rounded-lg hover:bg-primary-container transition-colors shadow-sm">Dashboard</a>
      @else
        <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 hover:text-primary transition-colors">Log in</a>
        <a href="{{ route('register') }}" class="px-5 py-2 bg-primary text-white text-sm font-semibold rounded-lg hover:bg-primary-container transition-colors shadow-sm">Get started</a>
      @endauth
      <button id="mobile-menu-btn" class="md:hidden p-2 text-gray-600 hover:text-primary">
        <span class="material-symbols-outlined">menu</span>
      </button>
    </div>
  </div>
  <div id="mobile-menu" class="hidden md:hidden border-t border-gray-200 bg-white px-6 py-4">
    <div class="flex flex-col space-y-3">
      <a href="{{ route('home') }}" class="text-gray-600 hover:text-primary py-2">Home</a>
      <a href="{{ route('about') }}" class="text-gray-600 hover:text-primary py-2">About</a>
      <a href="{{ route('news') }}" class="text-gray-600 hover:text-primary py-2">News</a>
      <a href="{{ route('profile') }}" class="text-gray-600 hover:text-primary py-2">Profile</a>
      <a href="{{ route('contact') }}" class="text-gray-600 hover:text-primary py-2">Contact</a>
      <a href="{{ route('resolved') }}" class="text-gray-600 hover:text-primary py-2">Resolved Log</a>
      @auth
        <a href="{{ route('dashboard') }}" class="text-primary font-semibold py-2">Dashboard</a>
      @else
        <a href="{{ route('login') }}" class="text-gray-600 hover:text-primary py-2">Log in</a>
        <a href="{{ route('register') }}" class="text-primary font-semibold py-2">Get started</a>
      @endauth
    </div>
  </div>
</header>
<script>
document.getElementById('mobile-menu-btn')?.addEventListener('click', function(){
  document.getElementById('mobile-menu')?.classList.toggle('hidden');
});
</script>
