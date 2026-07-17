<footer class="w-full bg-primary text-white">
  <div class="max-w-[1280px] mx-auto px-6 py-16">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">
      <div>
        <span class="text-2xl font-black tracking-tighter">CIVICFIX</span>
        <p class="text-sm text-white/70 mt-4 max-w-xs leading-relaxed">A Smart City platform connecting citizens with municipal services through AI-powered civic issue management.</p>
      </div>
      <div>
        <h4 class="font-bold text-sm uppercase tracking-wider text-white/80 mb-6">Platform</h4>
        <ul class="space-y-3">
          <li><a href="{{ route('dashboard') }}" class="text-sm text-white/70 hover:text-white transition-colors">Citizen Dashboard</a></li>
          <li><a href="#" class="text-sm text-white/70 hover:text-white transition-colors">Admin Console</a></li>
          <li><a href="{{ route('news') }}" class="text-sm text-white/70 hover:text-white transition-colors">Government Updates</a></li>
          <li><a href="{{ route('dashboard') }}?tab=report" class="text-sm text-white/70 hover:text-white transition-colors">Report an Issue</a></li>
          <li><a href="#" class="text-sm text-white/70 hover:text-white transition-colors">FAQ</a></li>
        </ul>
      </div>
      <div>
        <h4 class="font-bold text-sm uppercase tracking-wider text-white/80 mb-6">Departments</h4>
        <ul class="space-y-3">
          <li><a href="#" class="text-sm text-white/70 hover:text-white transition-colors">Public Works</a></li>
          <li><a href="#" class="text-sm text-white/70 hover:text-white transition-colors">Water Supply</a></li>
          <li><a href="#" class="text-sm text-white/70 hover:text-white transition-colors">Electricity Board</a></li>
          <li><a href="#" class="text-sm text-white/70 hover:text-white transition-colors">Sanitation</a></li>
          <li><a href="#" class="text-sm text-white/70 hover:text-white transition-colors">Parks & Traffic</a></li>
        </ul>
      </div>
      <div>
        <h4 class="font-bold text-sm uppercase tracking-wider text-white/80 mb-6">Emergency</h4>
        <ul class="space-y-3">
          <li class="text-sm text-white/70 flex justify-between"><span>Police</span><span class="font-bold text-white">100</span></li>
          <li class="text-sm text-white/70 flex justify-between"><span>Fire</span><span class="font-bold text-white">101</span></li>
          <li class="text-sm text-white/70 flex justify-between"><span>Water Emergency</span><span class="font-bold text-white">1916</span></li>
          <li class="text-sm text-white/70 flex justify-between"><span>Power Outage</span><span class="font-bold text-white">1912</span></li>
        </ul>
      </div>
    </div>
    <div class="border-t border-white/20 mt-12 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
      <span class="text-xs text-white/60">© {{ date('Y') }} CIVICFIX. Built for cleaner, safer cities.</span>
      <div class="flex gap-6">
        <a href="{{ route('about') }}" class="text-xs text-white/60 hover:text-white transition-colors">About</a>
        <a href="{{ route('contact') }}" class="text-xs text-white/60 hover:text-white transition-colors">Contact</a>
        <a href="#" class="text-xs text-white/60 hover:text-white transition-colors">Privacy Policy</a>
        <a href="#" class="text-xs text-white/60 hover:text-white transition-colors">Terms</a>
      </div>
    </div>
  </div>
  <a href="{{ route('dashboard') }}?tab=report" class="fixed bottom-6 right-6 z-40 bg-white text-primary rounded-full px-5 py-3 shadow-lg font-bold text-sm hover:bg-gray-100 transition-colors flex items-center gap-2">
    <span class="material-symbols-outlined text-sm">add</span> Report Issue
  </a>
</footer>
