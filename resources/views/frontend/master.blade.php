<!DOCTYPE html>
<html class="light" lang="en">
<head>
<meta charset="utf-8" />
<meta content="width=device-width, initial-scale=1.0" name="viewport" />
<title>{{ \App\Utils\Options::get('site_name') ?? 'CIVICFIX' }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
tailwind.config={
  darkMode:"class",
  theme:{
    extend:{
      colors:{primary:"#003f87","on-primary":"#ffffff","primary-container":"#0056b3","primary-fixed":"#d7e2ff","secondary":"#575f67",background:"#f7f9ff","on-background":"#181c20",surface:"#f7f9ff","on-surface":"#181c20","surface-variant":"#e0e3e8","on-surface-variant":"#424752","surface-container-low":"#f1f4f9","surface-container":"#ebeef3",outline:"#727784","outline-variant":"#c2c6d4","inverse-surface":"#2d3135","inverse-on-surface":"#eef1f6","surface-tint":"#115cb9"},
      fontFamily:{sans:["Inter","sans-serif"]}
    }
  }
}
</script>
<style>
.material-symbols-outlined{font-variation-settings:'FILL' 0,'wght' 400,'GRAD' 0,'opsz' 24}
.fill-icon{font-variation-settings:'FILL' 1,'wght' 400,'GRAD' 0,'opsz' 24}
.map-marker-icon{font-size:16px;color:white;font-variation-settings:'FILL' 1,'wght' 400,'GRAD' 0,'opsz' 20}
body{font-family:'Inter',sans-serif;background-color:#f7f9ff}
</style>
</head>
<body class="text-on-surface">
@include('frontend.includes.header')
<main class="pt-16">

{{-- Hero --}}
<section class="relative overflow-hidden py-24 md:py-36 min-h-[80vh] flex items-center">
  <div class="absolute inset-0 flex">
    <div class="w-1/2 h-full overflow-hidden">
      <img src="{{ asset('uploads/small-building-near-each-other-hill_181624-1491.png') }}" alt="Before" class="w-full h-full object-cover opacity-40" />
    </div>
    <div class="w-1/2 h-full overflow-hidden">
      <img src="https://images.unsplash.com/photo-1449824913935-59a10b8d2000?w=1200&q=80" alt="After" class="w-full h-full object-cover opacity-40" />
    </div>
  </div>
  <div class="absolute inset-0 bg-gradient-to-t from-white via-white/70 to-white/30"></div>
  <div class="max-w-[1280px] mx-auto px-6 text-center relative z-10">
    <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/90 backdrop-blur-sm text-primary text-sm font-semibold mb-6 shadow-sm">AI-powered Smart City platform · 120+ wards live</span>
    <h1 class="text-5xl md:text-7xl font-black text-on-surface mb-6 leading-[1.1] tracking-tight">Empower your city,<br><span class="text-primary">build a better neighborhood.</span></h1>
    <p class="text-lg md:text-xl text-on-surface-variant mb-10 max-w-2xl mx-auto leading-relaxed">Empowering citizens to report civic issues instantly while enabling authorities to resolve them efficiently with AI-powered management.</p>
    <div class="flex flex-wrap gap-4 justify-center">
      <a href="{{ route('dashboard') }}?tab=report" class="inline-flex items-center gap-2 px-8 py-4 bg-primary text-on-primary font-bold rounded-xl shadow-md hover:bg-primary-container transition-all active:scale-95">
        <span class="material-symbols-outlined fill-icon">campaign</span>
        Report an issue
      </a>
      <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-white border border-outline-variant text-primary font-bold rounded-xl hover:bg-surface-container transition-all active:scale-95">
        Explore live issues
      </a>
    </div>
  </div>
</section>

{{-- Stats --}}
<section class="py-16 bg-gradient-to-br from-primary via-primary/90 to-primary/80">
  <div class="max-w-[1280px] mx-auto px-6">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
      <div class="text-white"><p class="text-4xl md:text-5xl font-black mb-2 counter" data-target="44716">44,716</p><p class="text-sm font-medium text-white/80">Total reports</p></div>
      <div class="text-white"><p class="text-4xl md:text-5xl font-black mb-2 counter" data-target="41098">41,098</p><p class="text-sm font-medium text-white/80">Issues resolved</p></div>
      <div class="text-white"><p class="text-4xl md:text-5xl font-black mb-2 counter" data-target="85350">85,350</p><p class="text-sm font-medium text-white/80">Active citizens</p></div>
      <div class="text-white"><p class="text-4xl md:text-5xl font-black mb-2">63h</p><p class="text-sm font-medium text-white/80">Avg resolution</p></div>
    </div>
  </div>
</section>

{{-- Live Map --}}
<section class="py-24 bg-white">
  <div class="max-w-[1280px] mx-auto px-6">
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-end gap-6 mb-12">
      <div>
        <span class="inline-block px-3 py-1 rounded-full bg-green-100 text-green-800 text-sm font-semibold mb-4">Live map</span>
        <h2 class="text-4xl font-bold text-on-surface tracking-tight">See what's happening across your city.</h2>
        <p class="text-lg text-on-surface-variant mt-3 max-w-2xl">Interactive citywide preview — filter by category, tap a marker to see the report and its status.</p>
      </div>
      <div id="map-filters" class="flex flex-wrap gap-2">
        <button data-category="Roads" class="map-filter px-3 py-1.5 bg-primary text-on-primary rounded-lg text-sm font-medium transition-colors inline-flex items-center gap-1.5"><span class="material-symbols-outlined" style="font-size:14px;">signpost</span> Roads</button>
        <button data-category="Garbage" class="map-filter px-3 py-1.5 bg-primary text-on-primary rounded-lg text-sm font-medium transition-colors inline-flex items-center gap-1.5"><span class="material-symbols-outlined" style="font-size:14px;">delete</span> Garbage</button>
        <button data-category="Water" class="map-filter px-3 py-1.5 bg-primary text-on-primary rounded-lg text-sm font-medium transition-colors inline-flex items-center gap-1.5"><span class="material-symbols-outlined" style="font-size:14px;">water_drop</span> Water</button>
        <button data-category="Electricity" class="map-filter px-3 py-1.5 bg-primary text-on-primary rounded-lg text-sm font-medium transition-colors inline-flex items-center gap-1.5"><span class="material-symbols-outlined" style="font-size:14px;">bolt</span> Electricity</button>
        <button data-category="Drainage" class="map-filter px-3 py-1.5 bg-primary text-on-primary rounded-lg text-sm font-medium transition-colors inline-flex items-center gap-1.5"><span class="material-symbols-outlined" style="font-size:14px;">water</span> Drainage</button>
      </div>
    </div>
    <div id="live-map" class="rounded-2xl border border-outline-variant aspect-[21/9] relative overflow-hidden z-0"></div>
  </div>
</section>

{{-- Categories --}}
<section class="py-24 bg-surface-container-low">
  <div class="max-w-[1280px] mx-auto px-6">
    <div class="text-center mb-16">
      <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-primary/10 text-primary text-sm font-semibold mb-4">Categories</span>
      <h2 class="text-4xl font-bold text-on-surface tracking-tight mb-3">Nine issue types. One platform.</h2>
      <p class="text-lg text-on-surface-variant max-w-2xl mx-auto">Every report is auto-routed to the responsible municipal department.</p>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
      <a href="{{ route('dashboard') }}?tab=report&category=roads" class="bg-white rounded-xl border border-outline-variant p-5 hover:shadow-lg hover:border-primary/30 transition-all group flex items-center justify-between">
        <div class="flex items-center gap-4">
          <div class="w-12 h-12 rounded-xl bg-primary-fixed/50 flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-on-primary transition-all"><span class="material-symbols-outlined fill-icon">signpost</span></div>
          <div><h3 class="font-bold text-on-surface">Roads</h3><p class="text-xs text-on-surface-variant">Potholes, cracks, road damage.</p></div>
        </div>
        <span class="text-sm font-bold text-primary bg-primary-fixed px-2.5 py-1 rounded-full">342</span>
      </a>
      <a href="{{ route('dashboard') }}?tab=report&category=water" class="bg-white rounded-xl border border-outline-variant p-5 hover:shadow-lg hover:border-primary/30 transition-all group flex items-center justify-between">
        <div class="flex items-center gap-4">
          <div class="w-12 h-12 rounded-xl bg-primary-fixed/50 flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-on-primary transition-all"><span class="material-symbols-outlined fill-icon">water_drop</span></div>
          <div><h3 class="font-bold text-on-surface">Water</h3><p class="text-xs text-on-surface-variant">Leakage, low pressure, contamination.</p></div>
        </div>
        <span class="text-sm font-bold text-primary bg-primary-fixed px-2.5 py-1 rounded-full">218</span>
      </a>
      <a href="{{ route('dashboard') }}?tab=report&category=electricity" class="bg-white rounded-xl border border-outline-variant p-5 hover:shadow-lg hover:border-primary/30 transition-all group flex items-center justify-between">
        <div class="flex items-center gap-4">
          <div class="w-12 h-12 rounded-xl bg-primary-fixed/50 flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-on-primary transition-all"><span class="material-symbols-outlined fill-icon">bolt</span></div>
          <div><h3 class="font-bold text-on-surface">Electricity</h3><p class="text-xs text-on-surface-variant">Outages, streetlights, exposed wires.</p></div>
        </div>
        <span class="text-sm font-bold text-primary bg-primary-fixed px-2.5 py-1 rounded-full">176</span>
      </a>
      <a href="{{ route('dashboard') }}?tab=report&category=garbage" class="bg-white rounded-xl border border-outline-variant p-5 hover:shadow-lg hover:border-primary/30 transition-all group flex items-center justify-between">
        <div class="flex items-center gap-4">
          <div class="w-12 h-12 rounded-xl bg-primary-fixed/50 flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-on-primary transition-all"><span class="material-symbols-outlined fill-icon">delete</span></div>
          <div><h3 class="font-bold text-on-surface">Garbage</h3><p class="text-xs text-on-surface-variant">Missed pickups, overflowing bins.</p></div>
        </div>
        <span class="text-sm font-bold text-primary bg-primary-fixed px-2.5 py-1 rounded-full">289</span>
      </a>
      <a href="{{ route('dashboard') }}?tab=report&category=drainage" class="bg-white rounded-xl border border-outline-variant p-5 hover:shadow-lg hover:border-primary/30 transition-all group flex items-center justify-between">
        <div class="flex items-center gap-4">
          <div class="w-12 h-12 rounded-xl bg-primary-fixed/50 flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-on-primary transition-all"><span class="material-symbols-outlined fill-icon">water</span></div>
          <div><h3 class="font-bold text-on-surface">Drainage</h3><p class="text-xs text-on-surface-variant">Blocked drains, flooding, manholes.</p></div>
        </div>
        <span class="text-sm font-bold text-primary bg-primary-fixed px-2.5 py-1 rounded-full">154</span>
      </a>
      <a href="{{ route('dashboard') }}?tab=report&category=parks" class="bg-white rounded-xl border border-outline-variant p-5 hover:shadow-lg hover:border-primary/30 transition-all group flex items-center justify-between">
        <div class="flex items-center gap-4">
          <div class="w-12 h-12 rounded-xl bg-primary-fixed/50 flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-on-primary transition-all"><span class="material-symbols-outlined fill-icon">park</span></div>
          <div><h3 class="font-bold text-on-surface">Parks</h3><p class="text-xs text-on-surface-variant">Maintenance, damaged benches, lighting.</p></div>
        </div>
        <span class="text-sm font-bold text-primary bg-primary-fixed px-2.5 py-1 rounded-full">62</span>
      </a>
      <a href="{{ route('dashboard') }}?tab=report&category=traffic" class="bg-white rounded-xl border border-outline-variant p-5 hover:shadow-lg hover:border-primary/30 transition-all group flex items-center justify-between">
        <div class="flex items-center gap-4">
          <div class="w-12 h-12 rounded-xl bg-primary-fixed/50 flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-on-primary transition-all"><span class="material-symbols-outlined fill-icon">traffic</span></div>
          <div><h3 class="font-bold text-on-surface">Traffic</h3><p class="text-xs text-on-surface-variant">Signals, signage, congestion.</p></div>
        </div>
        <span class="text-sm font-bold text-primary bg-primary-fixed px-2.5 py-1 rounded-full">98</span>
      </a>
      <a href="{{ route('dashboard') }}?tab=report&category=safety" class="bg-white rounded-xl border border-outline-variant p-5 hover:shadow-lg hover:border-primary/30 transition-all group flex items-center justify-between">
        <div class="flex items-center gap-4">
          <div class="w-12 h-12 rounded-xl bg-primary-fixed/50 flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-on-primary transition-all"><span class="material-symbols-outlined fill-icon">security</span></div>
          <div><h3 class="font-bold text-on-surface">Public Safety</h3><p class="text-xs text-on-surface-variant">Hazards, unsafe zones, alerts.</p></div>
        </div>
        <span class="text-sm font-bold text-primary bg-primary-fixed px-2.5 py-1 rounded-full">47</span>
      </a>
      <a href="{{ route('dashboard') }}?tab=report&category=other" class="bg-white rounded-xl border border-outline-variant p-5 hover:shadow-lg hover:border-primary/30 transition-all group flex items-center justify-between">
        <div class="flex items-center gap-4">
          <div class="w-12 h-12 rounded-xl bg-primary-fixed/50 flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-on-primary transition-all"><span class="material-symbols-outlined fill-icon">more_horiz</span></div>
          <div><h3 class="font-bold text-on-surface">Other</h3><p class="text-xs text-on-surface-variant">Anything else your city needs.</p></div>
        </div>
        <span class="text-sm font-bold text-primary bg-primary-fixed px-2.5 py-1 rounded-full">33</span>
      </a>
    </div>
  </div>
</section>

{{-- How It Works --}}
<section class="py-24 bg-white">
  <div class="max-w-[1280px] mx-auto px-6">
    <div class="text-center mb-16">
      <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-primary/10 text-primary text-sm font-semibold mb-4">How it Works</span>
      <h2 class="text-4xl font-bold text-on-surface tracking-tight mb-3">From report to resolution.</h2>
      <p class="text-lg text-on-surface-variant max-w-2xl mx-auto">A four-step AI-assisted workflow keeps citizens informed and departments accountable.</p>
    </div>
    <div class="flex flex-col lg:flex-row items-start lg:items-center justify-center gap-0 lg:gap-0">
      <div class="text-center flex-1 px-4">
        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-primary to-primary/70 text-on-primary flex items-center justify-center mx-auto mb-6 text-xl font-black shadow-lg">01</div>
        <h3 class="text-xl font-bold text-on-surface mb-3">Report</h3>
        <p class="text-sm text-on-surface-variant leading-relaxed">Snap a photo, drop a pin, or use voice. It takes 30 seconds.</p>
      </div>
      <div class="flex items-center justify-center py-4 lg:py-0 lg:px-2 text-primary/40">
        <span class="material-symbols-outlined rotate-90 lg:rotate-0 text-3xl">arrow_forward</span>
      </div>
      <div class="text-center flex-1 px-4">
        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-primary to-primary/70 text-on-primary flex items-center justify-center mx-auto mb-6 text-xl font-black shadow-lg">02</div>
        <h3 class="text-xl font-bold text-on-surface mb-3">AI Verification</h3>
        <p class="text-sm text-on-surface-variant leading-relaxed">Our AI classifies, deduplicates, and scores severity in real time.</p>
      </div>
      <div class="flex items-center justify-center py-4 lg:py-0 lg:px-2 text-primary/40">
        <span class="material-symbols-outlined rotate-90 lg:rotate-0 text-3xl">arrow_forward</span>
      </div>
      <div class="text-center flex-1 px-4">
        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-primary to-primary/70 text-on-primary flex items-center justify-center mx-auto mb-6 text-xl font-black shadow-lg">03</div>
        <h3 class="text-xl font-bold text-on-surface mb-3">Authority Assignment</h3>
        <p class="text-sm text-on-surface-variant leading-relaxed">The right department and officer is auto-assigned by ward.</p>
      </div>
      <div class="flex items-center justify-center py-4 lg:py-0 lg:px-2 text-primary/40">
        <span class="material-symbols-outlined rotate-90 lg:rotate-0 text-3xl">arrow_forward</span>
      </div>
      <div class="text-center flex-1 px-4">
        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-primary to-primary/70 text-on-primary flex items-center justify-center mx-auto mb-6 text-xl font-black shadow-lg">04</div>
        <h3 class="text-xl font-bold text-on-surface mb-3">Resolution</h3>
        <p class="text-sm text-on-surface-variant leading-relaxed">Track updates end-to-end and verify the fix with an after photo.</p>
      </div>
    </div>
  </div>
</section>

{{-- AI Capabilities --}}
<section class="py-24 bg-gradient-to-br from-surface-container-low to-white">
  <div class="max-w-[1280px] mx-auto px-6">
    <div class="grid md:grid-cols-2 gap-16 items-center">
      <div>
        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-primary/10 text-primary text-sm font-semibold mb-4">
          <span class="material-symbols-outlined text-sm">smart_toy</span> AI capabilities
        </span>
        <h2 class="text-4xl font-bold text-on-surface mb-6 tracking-tight">Government-grade AI. Citizen-friendly UX.</h2>
        <p class="text-lg text-on-surface-variant mb-8">Every report is enriched, classified and prioritised by AI so the right team can act within minutes — not weeks.</p>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div class="bg-white rounded-xl border border-outline-variant p-5 hover:shadow-md transition-all">
            <span class="material-symbols-outlined text-primary mb-3">image_search</span>
            <h4 class="font-bold text-on-surface mb-1">AI Image Detection</h4>
            <p class="text-sm text-on-surface-variant">Photos are auto-analysed to detect the issue type, severity, and duplicates.</p>
          </div>
          <div class="bg-white rounded-xl border border-outline-variant p-5 hover:shadow-md transition-all">
            <span class="material-symbols-outlined text-primary mb-3">content_copy</span>
            <h4 class="font-bold text-on-surface mb-1">Duplicate Detection</h4>
            <p class="text-sm text-on-surface-variant">Similar nearby reports are grouped so departments act once, not many times.</p>
          </div>
          <div class="bg-white rounded-xl border border-outline-variant p-5 hover:shadow-md transition-all">
            <span class="material-symbols-outlined text-primary mb-3">priority_high</span>
            <h4 class="font-bold text-on-surface mb-1">Priority Assignment</h4>
            <p class="text-sm text-on-surface-variant">Urgency is scored from category, location, upvotes, and public safety risk.</p>
          </div>
          <div class="bg-white rounded-xl border border-outline-variant p-5 hover:shadow-md transition-all">
            <span class="material-symbols-outlined text-primary mb-3">auto_awesome</span>
            <h4 class="font-bold text-on-surface mb-1">Description Generator</h4>
            <p class="text-sm text-on-surface-variant">AI drafts a clear complaint from your photo + a two-word voice note.</p>
          </div>
        </div>
      </div>
      <div class="bg-white rounded-2xl border border-outline-variant p-8 shadow-lg">
        <div class="flex items-center gap-3 mb-6">
          <div class="w-11 h-11 rounded-full bg-gradient-to-br from-primary to-primary/80 flex items-center justify-center shadow-md">
            <span class="material-symbols-outlined text-on-primary text-xl">smart_toy</span>
          </div>
          <div>
            <h4 class="font-bold text-on-surface">CIVICFIX AI</h4>
            <p class="text-xs text-on-surface-variant flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-green-500"></span> Online · Ready to help</p>
          </div>
        </div>
        <div id="ai-chat-messages" class="space-y-4 max-h-72 overflow-y-auto">
          <div class="flex gap-3">
            <div class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center flex-shrink-0"><span class="material-symbols-outlined text-sm text-primary">smart_toy</span></div>
            <div class="bg-surface-container rounded-2xl rounded-tl-sm px-4 py-3 max-w-[85%]"><p class="text-sm text-on-surface">Hello! I'm your civic assistant. Describe the issue you're facing, and I'll help classify and route it to the right department.</p></div>
          </div>
        </div>
        <div class="mt-6 flex items-center gap-3 border-t border-outline-variant pt-4">
          <input id="ai-chat-input" type="text" placeholder="Describe your issue…" class="flex-1 px-4 py-2.5 bg-surface-container border border-outline-variant rounded-xl text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none" onkeydown="if(event.key==='Enter') sendAiMessage()" />
          <button onclick="sendAiMessage()" class="w-10 h-10 rounded-xl bg-primary text-on-primary flex items-center justify-center hover:bg-primary-container transition-colors flex-shrink-0">
            <span class="material-symbols-outlined text-sm">send</span>
          </button>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- Community Impact + Top Wards --}}
<section class="py-24 bg-white">
  <div class="max-w-[1280px] mx-auto px-6">
    <div class="flex flex-col md:flex-row items-center justify-between gap-4 mb-12">
      <h2 class="text-2xl md:text-3xl font-bold text-on-surface tracking-tight">Built by citizens. For citizens.</h2>
      <span class="px-3 py-1 rounded-full bg-primary/10 text-primary text-sm font-semibold -mt-3">Community impact</span>
      <h2 class="text-2xl md:text-3xl font-bold text-on-surface tracking-tight">Top performing wards</h2>
    </div>
    <div class="grid md:grid-cols-2 gap-16 items-start">
      <div>
        <div class="grid grid-cols-2 gap-x-12 gap-y-10">
          <div>
            <p class="text-5xl md:text-6xl font-black text-primary mb-2 counter" data-target="44716">0</p>
            <p class="text-sm font-medium text-on-surface-variant">Reports submitted</p>
          </div>
          <div>
            <p class="text-5xl md:text-6xl font-black text-primary mb-2 counter" data-target="85350">0</p>
            <p class="text-sm font-medium text-on-surface-variant">Citizens helping</p>
          </div>
          <div>
            <p class="text-5xl md:text-6xl font-black text-primary mb-2 counter" data-target="41098">0</p>
            <p class="text-sm font-medium text-on-surface-variant">Issues fixed</p>
          </div>
          <div>
            <p class="text-5xl md:text-6xl font-black text-primary mb-2 counter" data-target="128">0</p>
            <p class="text-sm font-medium text-on-surface-variant">Top volunteers</p>
          </div>
        </div>
      </div>
      <div>
        <div class="space-y-4">
          <div class="flex items-center gap-4 bg-surface-container-low rounded-xl border border-outline-variant p-5 hover:shadow-md transition-all">
            <div class="w-10 h-10 rounded-full bg-green-100 text-green-700 flex items-center justify-center font-black text-lg flex-shrink-0">1</div>
            <div class="flex-1"><h4 class="font-bold text-on-surface">Ward 12 — MG Road</h4></div>
            <span class="text-green-700 font-bold text-lg">96%</span>
          </div>
          <div class="flex items-center gap-4 bg-surface-container-low rounded-xl border border-outline-variant p-5 hover:shadow-md transition-all">
            <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center font-black text-lg flex-shrink-0">2</div>
            <div class="flex-1"><h4 class="font-bold text-on-surface">Ward 4 — Green Park</h4></div>
            <span class="text-blue-700 font-bold text-lg">93%</span>
          </div>
          <div class="flex items-center gap-4 bg-surface-container-low rounded-xl border border-outline-variant p-5 hover:shadow-md transition-all">
            <div class="w-10 h-10 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center font-black text-lg flex-shrink-0">3</div>
            <div class="flex-1"><h4 class="font-bold text-on-surface">Ward 9 — Lajpat Nagar</h4></div>
            <span class="text-amber-700 font-bold text-lg">91%</span>
          </div>
          <div class="flex items-center gap-4 bg-surface-container-low rounded-xl border border-outline-variant p-5 hover:shadow-md transition-all">
            <div class="w-10 h-10 rounded-full bg-purple-100 text-purple-700 flex items-center justify-center font-black text-lg flex-shrink-0">4</div>
            <div class="flex-1"><h4 class="font-bold text-on-surface">Ward 7 — Civil Lines</h4></div>
            <span class="text-purple-700 font-bold text-lg">88%</span>
          </div>
          <div class="flex items-center gap-4 bg-surface-container-low rounded-xl border border-outline-variant p-5 hover:shadow-md transition-all">
            <div class="w-10 h-10 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-black text-lg flex-shrink-0">5</div>
            <div class="flex-1"><h4 class="font-bold text-on-surface">Ward 15 — Karol Bagh</h4></div>
            <span class="text-indigo-700 font-bold text-lg">85%</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- Voices Slider --}}
<section class="py-24 bg-surface-container-low">
  <div class="max-w-[600px] mx-auto px-6">
    <div class="text-center mb-12">
      <span class="inline-block px-3 py-1 rounded-full bg-primary/10 text-primary text-sm font-semibold mb-4">Voices</span>
      <h2 class="text-4xl font-bold text-on-surface tracking-tight mb-3">Trusted across the city.</h2>
    </div>
    <div class="relative">
      <div id="voices-track" class="overflow-hidden rounded-2xl bg-white border border-outline-variant">
        <div id="voices-slider" class="flex transition-transform duration-300 ease-out will-change-transform">
          <div class="voices-slide shrink-0 basis-full min-w-0 p-8">
            <div class="flex flex-col h-full">
              <span class="text-5xl text-primary/10 font-serif leading-none mb-4">"</span>
              <p class="text-sm text-on-surface-variant leading-relaxed mb-8 flex-1 break-words">Reported an overflowing bin on Monday, it was cleared by Wednesday. First time I've felt actually heard by the municipality.</p>
              <div class="flex items-center gap-3 pt-4 border-t border-outline-variant">
                <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-sm">PS</div>
                <div class="text-left"><p class="font-semibold text-sm text-on-surface">Priya Sharma</p><p class="text-xs text-on-surface-variant">Citizen, Ward 12</p></div>
              </div>
            </div>
          </div>
          <div class="voices-slide shrink-0 basis-full min-w-0 p-8">
            <div class="flex flex-col h-full">
              <span class="text-5xl text-primary/10 font-serif leading-none mb-4">"</span>
              <p class="text-sm text-on-surface-variant leading-relaxed mb-8 flex-1 break-words">The streetlight near my house was broken for months. Reported it on CIVICFIX and it was fixed in just 2 days. Unbelievable!</p>
              <div class="flex items-center gap-3 pt-4 border-t border-outline-variant">
                <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-sm">AK</div>
                <div class="text-left"><p class="font-semibold text-sm text-on-surface">Arun Kumar</p><p class="text-xs text-on-surface-variant">Resident, Ward 4</p></div>
              </div>
            </div>
          </div>
          <div class="voices-slide shrink-0 basis-full min-w-0 p-8">
            <div class="flex flex-col h-full">
              <span class="text-5xl text-primary/10 font-serif leading-none mb-4">"</span>
              <p class="text-sm text-on-surface-variant leading-relaxed mb-8 flex-1 break-words">Finally a platform that works! Our water leakage was fixed within 24 hours of reporting. The authorities actually respond now.</p>
              <div class="flex items-center gap-3 pt-4 border-t border-outline-variant">
                <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-sm">SN</div>
                <div class="text-left"><p class="font-semibold text-sm text-on-surface">Sunita Negi</p><p class="text-xs text-on-surface-variant">Homeowner, Ward 7</p></div>
              </div>
            </div>
          </div>
          <div class="voices-slide shrink-0 basis-full min-w-0 p-8">
            <div class="flex flex-col h-full">
              <span class="text-5xl text-primary/10 font-serif leading-none mb-4">"</span>
              <p class="text-sm text-on-surface-variant leading-relaxed mb-8 flex-1 break-words">I reported a pothole on MG Road and it was filled in 3 days. Never thought complaining could actually work in this city.</p>
              <div class="flex items-center gap-3 pt-4 border-t border-outline-variant">
                <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-sm">RP</div>
                <div class="text-left"><p class="font-semibold text-sm text-on-surface">Rahul Patel</p><p class="text-xs text-on-surface-variant">Commuters, Ward 9</p></div>
              </div>
            </div>
          </div>
          <div class="voices-slide shrink-0 basis-full min-w-0 p-8">
            <div class="flex flex-col h-full">
              <span class="text-5xl text-primary/10 font-serif leading-none mb-4">"</span>
              <p class="text-sm text-on-surface-variant leading-relaxed mb-8 flex-1 break-words">The garbage dump near our colony was there for weeks. After reporting on CIVICFIX, it was cleared in a single day. Thank you!</p>
              <div class="flex items-center gap-3 pt-4 border-t border-outline-variant">
                <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-sm">MJ</div>
                <div class="text-left"><p class="font-semibold text-sm text-on-surface">Meena Joshi</p><p class="text-xs text-on-surface-variant">Colony Resident, Ward 3</p></div>
              </div>
            </div>
          </div>
          <div class="voices-slide shrink-0 basis-full min-w-0 p-8">
            <div class="flex flex-col h-full">
              <span class="text-5xl text-primary/10 font-serif leading-none mb-4">"</span>
              <p class="text-sm text-on-surface-variant leading-relaxed mb-8 flex-1 break-words">As a senior citizen, I thought no one would listen. But my complaint about a broken footpath was resolved in 48 hours. Amazing service!</p>
              <div class="flex items-center gap-3 pt-4 border-t border-outline-variant">
                <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-sm">SD</div>
                <div class="text-left"><p class="font-semibold text-sm text-on-surface">Suresh Deshmukh</p><p class="text-xs text-on-surface-variant">Senior Citizen, Ward 2</p></div>
              </div>
            </div>
          </div>
          <div class="voices-slide shrink-0 basis-full min-w-0 p-8">
            <div class="flex flex-col h-full">
              <span class="text-5xl text-primary/10 font-serif leading-none mb-4">"</span>
              <p class="text-sm text-on-surface-variant leading-relaxed mb-8 flex-1 break-words">Our area had sewage overflow for months. CIVICFIX got it sorted in less than a week. The whole mohalla is grateful!</p>
              <div class="flex items-center gap-3 pt-4 border-t border-outline-variant">
                <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-sm">AK</div>
                <div class="text-left"><p class="font-semibold text-sm text-on-surface">Anita Kapoor</p><p class="text-xs text-on-surface-variant">Mohalla Rep, Ward 15</p></div>
              </div>
            </div>
          </div>
          <div class="voices-slide shrink-0 basis-full min-w-0 p-8">
            <div class="flex flex-col h-full">
              <span class="text-5xl text-primary/10 font-serif leading-none mb-4">"</span>
              <p class="text-sm text-on-surface-variant leading-relaxed mb-8 flex-1 break-words">The transformer near our school was sparking dangerously. Reported it at 8am, electricity board team arrived by noon. Super fast!</p>
              <div class="flex items-center gap-3 pt-4 border-t border-outline-variant">
                <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-sm">VT</div>
                <div class="text-left"><p class="font-semibold text-sm text-on-surface">Vijay Tiwari</p><p class="text-xs text-on-surface-variant">Teacher, Ward 6</p></div>
              </div>
            </div>
          </div>
          <div class="voices-slide shrink-0 basis-full min-w-0 p-8">
            <div class="flex flex-col h-full">
              <span class="text-5xl text-primary/10 font-serif leading-none mb-4">"</span>
              <p class="text-sm text-on-surface-variant leading-relaxed mb-8 flex-1 break-words">I run a small chai shop near the bus stand. The drainage smell was driving customers away. CIVICFIX fixed it in 2 days. Business is back!</p>
              <div class="flex items-center gap-3 pt-4 border-t border-outline-variant">
                <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-sm">RG</div>
                <div class="text-left"><p class="font-semibold text-sm text-on-surface">Rajesh Gupta</p><p class="text-xs text-on-surface-variant">Shop Owner, Ward 1</p></div>
              </div>
            </div>
          </div>
          <div class="voices-slide shrink-0 basis-full min-w-0 p-8">
            <div class="flex flex-col h-full">
              <span class="text-5xl text-primary/10 font-serif leading-none mb-4">"</span>
              <p class="text-sm text-on-surface-variant leading-relaxed mb-8 flex-1 break-words">Park near our society was in bad shape — broken benches, overgrown grass. Reported it and the municipality fixed everything within a week.</p>
              <div class="flex items-center gap-3 pt-4 border-t border-outline-variant">
                <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-sm">PM</div>
                <div class="text-left"><p class="font-semibold text-sm text-on-surface">Priya Malhotra</p><p class="text-xs text-on-surface-variant">Society Member, Ward 11</p></div>
              </div>
            </div>
          </div>
          <div class="voices-slide shrink-0 basis-full min-w-0 p-8">
            <div class="flex flex-col h-full">
              <span class="text-5xl text-primary/10 font-serif leading-none mb-4">"</span>
              <p class="text-sm text-on-surface-variant leading-relaxed mb-8 flex-1 break-words">Water supply in our area was erratic for years. After multiple reports through CIVICFIX, the corporation finally fixed the pipeline. No more tanker dependency!</p>
              <div class="flex items-center gap-3 pt-4 border-t border-outline-variant">
                <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-sm">DY</div>
                <div class="text-left"><p class="font-semibold text-sm text-on-surface">Deepak Yadav</p><p class="text-xs text-on-surface-variant">Ward 8 Resident</p></div>
              </div>
            </div>
          </div>
          <div class="voices-slide shrink-0 basis-full min-w-0 p-8">
            <div class="flex flex-col h-full">
              <span class="text-5xl text-primary/10 font-serif leading-none mb-4">"</span>
              <p class="text-sm text-on-surface-variant leading-relaxed mb-8 flex-1 break-words">I'm a working mom and finding time to follow up on civic issues was impossible. CIVICFIX's tracking made it so easy — just report and relax!</p>
              <div class="flex items-center gap-3 pt-4 border-t border-outline-variant">
                <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-sm">SI</div>
                <div class="text-left"><p class="font-semibold text-sm text-on-surface">Shweta Iyer</p><p class="text-xs text-on-surface-variant">Working Professional, Ward 5</p></div>
              </div>
            </div>
          </div>
          <div class="voices-slide shrink-0 basis-full min-w-0 p-8">
            <div class="flex flex-col h-full">
              <span class="text-5xl text-primary/10 font-serif leading-none mb-4">"</span>
              <p class="text-sm text-on-surface-variant leading-relaxed mb-8 flex-1 break-words">The street vendors were blocking the entire footpath near the market. Reported it and the municipal corporation took action within days.</p>
              <div class="flex items-center gap-3 pt-4 border-t border-outline-variant">
                <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-sm">MS</div>
                <div class="text-left"><p class="font-semibold text-sm text-on-surface">Manoj Singh</p><p class="text-xs text-on-surface-variant">Market Association, Ward 10</p></div>
              </div>
            </div>
          </div>
          <div class="voices-slide shrink-0 basis-full min-w-0 p-8">
            <div class="flex flex-col h-full">
              <span class="text-5xl text-primary/10 font-serif leading-none mb-4">"</span>
              <p class="text-sm text-on-surface-variant leading-relaxed mb-8 flex-1 break-words">My son slipped on a broken manhole cover. Reported it immediately and it was replaced within 24 hours. Thank you for caring about our children's safety!</p>
              <div class="flex items-center gap-3 pt-4 border-t border-outline-variant">
                <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-sm">LD</div>
                <div class="text-left"><p class="font-semibold text-sm text-on-surface">Lata Devi</p><p class="text-xs text-on-surface-variant">Mother, Ward 14</p></div>
              </div>
            </div>
          </div>
          <div class="voices-slide shrink-0 basis-full min-w-0 p-8">
            <div class="flex flex-col h-full">
              <span class="text-5xl text-primary/10 font-serif leading-none mb-4">"</span>
              <p class="text-sm text-on-surface-variant leading-relaxed mb-8 flex-1 break-words">Our housing society had a major sewage backup. The entire building was stinking. CIVICFIX coordinated with the municipality and it was cleared in 2 days.</p>
              <div class="flex items-center gap-3 pt-4 border-t border-outline-variant">
                <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-sm">RN</div>
                <div class="text-left"><p class="font-semibold text-sm text-on-surface">Rohit Nair</p><p class="text-xs text-on-surface-variant">Society Secretary, Ward 13</p></div>
              </div>
            </div>
          </div>
          <div class="voices-slide shrink-0 basis-full min-w-0 p-8">
            <div class="flex flex-col h-full">
              <span class="text-5xl text-primary/10 font-serif leading-none mb-4">"</span>
              <p class="text-sm text-on-surface-variant leading-relaxed mb-8 flex-1 break-words">I'm a college student and the streetlights near my bus stop were always broken. Reported it and they were fixed in 3 days. Now I feel safe waiting for my bus.</p>
              <div class="flex items-center gap-3 pt-4 border-t border-outline-variant">
                <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-sm">NK</div>
                <div class="text-left"><p class="font-semibold text-sm text-on-surface">Neha Kapoor</p><p class="text-xs text-on-surface-variant">Student, Ward 9</p></div>
              </div>
            </div>
          </div>
          <div class="voices-slide shrink-0 basis-full min-w-0 p-8">
            <div class="flex flex-col h-full">
              <span class="text-5xl text-primary/10 font-serif leading-none mb-4">"</span>
              <p class="text-sm text-on-surface-variant leading-relaxed mb-8 flex-1 break-words">The illegal dumping site near our temple was an eyesore for months. CIVICFIX helped us get it cleaned up within a week. The neighborhood looks beautiful again!</p>
              <div class="flex items-center gap-3 pt-4 border-t border-outline-variant">
                <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-sm">RM</div>
                <div class="text-left"><p class="font-semibold text-sm text-on-surface">Ramesh Mishra</p><p class="text-xs text-on-surface-variant">Temple Committee, Ward 2</p></div>
              </div>
            </div>
          </div>
          <div class="voices-slide shrink-0 basis-full min-w-0 p-8">
            <div class="flex flex-col h-full">
              <span class="text-5xl text-primary/10 font-serif leading-none mb-4">"</span>
              <p class="text-sm text-on-surface-variant leading-relaxed mb-8 flex-1 break-words">Our daily vegetable market had no proper drainage. The stench was unbearable. CIVICFIX escalated it and the corporation built a new drain system. Thank you!</p>
              <div class="flex items-center gap-3 pt-4 border-t border-outline-variant">
                <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-sm">KC</div>
                <div class="text-left"><p class="font-semibold text-sm text-on-surface">Kavita Choudhary</p><p class="text-xs text-on-surface-variant">Vendor, Ward 6</p></div>
              </div>
            </div>
          </div>
          <div class="voices-slide shrink-0 basis-full min-w-0 p-8">
            <div class="flex flex-col h-full">
              <span class="text-5xl text-primary/10 font-serif leading-none mb-4">"</span>
              <p class="text-sm text-on-surface-variant leading-relaxed mb-8 flex-1 break-words">I reported a dangerous pothole near my daughter's school on Monday. By Wednesday it was completely repaired. I could track every step of the way!</p>
              <div class="flex items-center gap-3 pt-4 border-t border-outline-variant">
                <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-sm">SB</div>
                <div class="text-left"><p class="font-semibold text-sm text-on-surface">Smita Banerjee</p><p class="text-xs text-on-surface-variant">Parent, Ward 12</p></div>
              </div>
            </div>
          </div>
          <div class="voices-slide shrink-0 basis-full min-w-0 p-8">
            <div class="flex flex-col h-full">
              <span class="text-5xl text-primary/10 font-serif leading-none mb-4">"</span>
              <p class="text-sm text-on-surface-variant leading-relaxed mb-8 flex-1 break-words">Our village on the city outskirts never got proper garbage collection. After reporting on CIVICFIX, the municipality started regular pickup. Life-changing!</p>
              <div class="flex items-center gap-3 pt-4 border-t border-outline-variant">
                <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-sm">GP</div>
                <div class="text-left"><p class="font-semibold text-sm text-on-surface">Ganesh Pawar</p><p class="text-xs text-on-surface-variant">Village Head, Ward 16</p></div>
              </div>
            </div>
          </div>
          <div class="voices-slide shrink-0 basis-full min-w-0 p-8">
            <div class="flex flex-col h-full">
              <span class="text-5xl text-primary/10 font-serif leading-none mb-4">"</span>
              <p class="text-sm text-on-surface-variant leading-relaxed mb-8 flex-1 break-words">The traffic signal near the junction was broken for weeks, causing daily jams. Reported it and the traffic department fixed it in 4 days. Smooth commute now!</p>
              <div class="flex items-center gap-3 pt-4 border-t border-outline-variant">
                <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-sm">AT</div>
                <div class="text-left"><p class="font-semibold text-sm text-on-surface">Arjun Thakur</p><p class="text-xs text-on-surface-variant">Daily Commuter, Ward 4</p></div>
              </div>
            </div>
          </div>
          <div class="voices-slide shrink-0 basis-full min-w-0 p-8">
            <div class="flex flex-col h-full">
              <span class="text-5xl text-primary/10 font-serif leading-none mb-4">"</span>
              <p class="text-sm text-on-surface-variant leading-relaxed mb-8 flex-1 break-words">The government school in our area had no drinking water for a week. I reported it and within 2 days the water tank was repaired. The children were so happy!</p>
              <div class="flex items-center gap-3 pt-4 border-t border-outline-variant">
                <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-sm">PB</div>
                <div class="text-left"><p class="font-semibold text-sm text-on-surface">Pushpa Bai</p><p class="text-xs text-on-surface-variant">School Volunteer, Ward 8</p></div>
              </div>
            </div>
          </div>
          <div class="voices-slide shrink-0 basis-full min-w-0 p-8">
            <div class="flex flex-col h-full">
              <span class="text-5xl text-primary/10 font-serif leading-none mb-4">"</span>
              <p class="text-sm text-on-surface-variant leading-relaxed mb-8 flex-1 break-words">Power outages were ruining my small tailoring business. Reported the faulty transformer and it was replaced within 48 hours. My machines are running again!</p>
              <div class="flex items-center gap-3 pt-4 border-t border-outline-variant">
                <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-sm">SH</div>
                <div class="text-left"><p class="font-semibold text-sm text-on-surface">Shakila Hussain</p><p class="text-xs text-on-surface-variant">Small Business Owner, Ward 3</p></div>
              </div>
            </div>
          </div>
          <div class="voices-slide shrink-0 basis-full min-w-0 p-8">
            <div class="flex flex-col h-full">
              <span class="text-5xl text-primary/10 font-serif leading-none mb-4">"</span>
              <p class="text-sm text-on-surface-variant leading-relaxed mb-8 flex-1 break-words">The public toilet in our basti was broken and unhygienic for months. CIVICFIX helped us get it repaired. The whole community is thankful.</p>
              <div class="flex items-center gap-3 pt-4 border-t border-outline-variant">
                <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-sm">MK</div>
                <div class="text-left"><p class="font-semibold text-sm text-on-surface">Mohammad Khan</p><p class="text-xs text-on-surface-variant">Community Leader, Ward 11</p></div>
              </div>
            </div>
          </div>
          <div class="voices-slide shrink-0 basis-full min-w-0 p-8">
            <div class="flex flex-col h-full">
              <span class="text-5xl text-primary/10 font-serif leading-none mb-4">"</span>
              <p class="text-sm text-on-surface-variant leading-relaxed mb-8 flex-1 break-words">The cycling track in the park was damaged and unsafe. Reported it and the corporation repaired it within 5 days. Now I can cycle safely every morning!</p>
              <div class="flex items-center gap-3 pt-4 border-t border-outline-variant">
                <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-sm">AJ</div>
                <div class="text-left"><p class="font-semibold text-sm text-on-surface">Amit Joshi</p><p class="text-xs text-on-surface-variant">Cyclist, Ward 5</p></div>
              </div>
            </div>
          </div>
          <div class="voices-slide shrink-0 basis-full min-w-0 p-8">
            <div class="flex flex-col h-full">
              <span class="text-5xl text-primary/10 font-serif leading-none mb-4">"</span>
              <p class="text-sm text-on-surface-variant leading-relaxed mb-8 flex-1 break-words">Our apartment complex had no streetlight connection for years. CIVICFIX coordinated with the electricity board and we finally have lights on our road!</p>
              <div class="flex items-center gap-3 pt-4 border-t border-outline-variant">
                <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-sm">SC</div>
                <div class="text-left"><p class="font-semibold text-sm text-on-surface">Sonia Chopra</p><p class="text-xs text-on-surface-variant">Apartment Resident, Ward 7</p></div>
              </div>
            </div>
          </div>
          <div class="voices-slide shrink-0 basis-full min-w-0 p-8">
            <div class="flex flex-col h-full">
              <span class="text-5xl text-primary/10 font-serif leading-none mb-4">"</span>
              <p class="text-sm text-on-surface-variant leading-relaxed mb-8 flex-1 break-words">The foot overbridge near the railway station had broken steps. Elderly people were struggling. Reported it and repairs were done in a week. Great work!</p>
              <div class="flex items-center gap-3 pt-4 border-t border-outline-variant">
                <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-sm">DS</div>
                <div class="text-left"><p class="font-semibold text-sm text-on-surface">Dilip Shah</p><p class="text-xs text-on-surface-variant">Retired, Ward 1</p></div>
              </div>
            </div>
          </div>
          <div class="voices-slide shrink-0 basis-full min-w-0 p-8">
            <div class="flex flex-col h-full">
              <span class="text-5xl text-primary/10 font-serif leading-none mb-4">"</span>
              <p class="text-sm text-on-surface-variant leading-relaxed mb-8 flex-1 break-words">I manage a gurudwara langar hall and the water pressure was too low for cooking. Reported it and the water department fixed the main line in 3 days.</p>
              <div class="flex items-center gap-3 pt-4 border-t border-outline-variant">
                <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-sm">SS</div>
                <div class="text-left"><p class="font-semibold text-sm text-on-surface">Simran Singh</p><p class="text-xs text-on-surface-variant">Gurudwara Manager, Ward 10</p></div>
              </div>
            </div>
          </div>
          <div class="voices-slide shrink-0 basis-full min-w-0 p-8">
            <div class="flex flex-col h-full">
              <span class="text-5xl text-primary/10 font-serif leading-none mb-4">"</span>
              <p class="text-sm text-on-surface-variant leading-relaxed mb-8 flex-1 break-words">The playground near our locality was full of garbage and broken glass. Children couldn't play. CIVICFIX got it cleaned and restored within 10 days!</p>
              <div class="flex items-center gap-3 pt-4 border-t border-outline-variant">
                <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-sm">RY</div>
                <div class="text-left"><p class="font-semibold text-sm text-on-surface">Rekha Yadav</p><p class="text-xs text-on-surface-variant">Mother, Ward 13</p></div>
              </div>
            </div>
          </div>
          <div class="voices-slide shrink-0 basis-full min-w-0 p-8">
            <div class="flex flex-col h-full">
              <span class="text-5xl text-primary/10 font-serif leading-none mb-4">"</span>
              <p class="text-sm text-on-surface-variant leading-relaxed mb-8 flex-1 break-words">The crematorium approach road was in terrible condition. Our funeral processions had to struggle every time. CIVICFIX helped us get it paved. Eternal gratitude.</p>
              <div class="flex items-center gap-3 pt-4 border-t border-outline-variant">
                <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-sm">PV</div>
                <div class="text-left"><p class="font-semibold text-sm text-on-surface">Pandit Vishwanath</p><p class="text-xs text-on-surface-variant">Temple Priest, Ward 14</p></div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <button onclick="voicesNav(-1)" class="absolute left-0 top-1/2 -translate-y-1/2 -translate-x-4 w-10 h-10 rounded-full bg-white border border-outline-variant shadow-md flex items-center justify-center hover:bg-surface-container transition-colors hidden md:flex" aria-label="Previous">
        <span class="material-symbols-outlined text-on-surface-variant">chevron_left</span>
      </button>
      <button onclick="voicesNav(1)" class="absolute right-0 top-1/2 -translate-y-1/2 translate-x-4 w-10 h-10 rounded-full bg-white border border-outline-variant shadow-md flex items-center justify-center hover:bg-surface-container transition-colors hidden md:flex" aria-label="Next">
        <span class="material-symbols-outlined text-on-surface-variant">chevron_right</span>
      </button>
    </div>

    <div class="flex items-center justify-center gap-2 mt-8" id="voices-dots"></div>
  </div>
</section>

{{-- FAQ Slider --}}
<section class="py-24 bg-white">
  <div class="max-w-[600px] mx-auto px-6">
    <div class="text-center mb-12">
      <span class="inline-block px-3 py-1 rounded-full bg-primary/10 text-primary text-sm font-semibold mb-4">FAQ</span>
      <h2 class="text-4xl font-bold text-on-surface tracking-tight">Frequently asked questions</h2>
      <p class="text-on-surface-variant mt-2">Swipe left or right to browse through common questions.</p>
    </div>

    <div class="relative">
      <div id="faq-track" class="flex overflow-hidden rounded-2xl border border-outline-variant bg-surface-container-low">
        <div id="faq-slider" class="flex transition-transform duration-300 ease-out will-change-transform">
          @php
            $faqs = [
              ['q' => 'How do I report a civic issue?', 'a' => 'Visit the dashboard, click "Report a Complaint", fill in the details (title, description, category, location), upload photos, and submit. Your complaint will be forwarded to the relevant department.'],
              ['q' => 'Can I report an issue anonymously?', 'a' => 'No, all complaints require a registered account so the responsible department can follow up with you if more details are needed. Your personal information is never displayed publicly.'],
              ['q' => 'How long does resolution usually take?', 'a' => 'Resolution time depends on the type and severity of the issue. Simple problems like potholes are often fixed within 48 hours, while larger infrastructure issues may take several weeks.'],
              ['q' => 'How do I track my complaint\'s progress?', 'a' => 'Log into your dashboard and go to "My Reports". Each complaint shows its current status — Pending, In Progress, or Resolved — along with a full activity history.'],
              ['q' => 'What types of issues can I report?', 'a' => 'You can report road damage, water supply problems, electricity faults, garbage buildup, drainage blockages, park maintenance, traffic signal issues, public safety concerns, and more.'],
              ['q' => 'Is CivicFix available as a mobile app?', 'a' => 'Not yet, but the website is fully mobile-responsive and works great on any smartphone browser. A native app is in development.'],
              ['q' => 'How do I register an account?', 'a' => 'Click "Create free account" on the homepage, enter your name, email, and a strong password. Verify your email, and you are ready to start reporting.'],
              ['q' => 'Can I update or withdraw a complaint?', 'a' => 'You cannot edit a submitted complaint, but you can add updates via the activity timeline on your report page. For withdrawal, contact the assigned department through the platform.'],
              ['q' => 'What if my issue is not resolved?', 'a' => 'You can escalate your complaint by submitting a follow-up note on the report page. The system will notify the department head for re-assessment.'],
              ['q' => 'How do I verify my identity?', 'a' => 'Go to your profile settings and upload a government-issued ID (passport, driver\'s license, or citizenship card). Verification helps build trust with government departments.'],
              ['q' => 'Are there any charges for using CivicFix?', 'a' => 'No. CivicFix is completely free for citizens. There are no subscription fees, no per-report charges, and no hidden costs.'],
              ['q' => 'How is my personal data protected?', 'a' => 'Your data is encrypted and never shared with third parties. Only the relevant government department sees your contact details when processing your complaint.'],
              ['q' => 'Can I report on behalf of someone else?', 'a' => 'Yes, you can submit a complaint on behalf of a neighbour or community member. Enter their details in the "Reported by" field so the department knows who to contact.'],
              ['q' => 'What happens after I submit a complaint?', 'a' => 'You will receive a confirmation with a tracking ID. The department reviews, assigns a priority level, and begins work. You get notified at every status change.'],
            ];
          @endphp
          @foreach($faqs as $i => $faq)
            <div class="faq-slide w-full flex-shrink-0 px-6 py-8" data-index="{{ $i }}" data-open="false">
              <button onclick="toggleFaq(this)" class="w-full text-left focus:outline-none group">
                <div class="flex items-start justify-between gap-4">
                  <span class="text-base font-semibold text-on-surface leading-snug">{{ $faq['q'] }}</span>
                  <span class="material-symbols-outlined text-on-surface-variant transition-transform duration-200 flex-shrink-0 group-[[data-open=true]]:rotate-180">expand_more</span>
                </div>
              </button>
              <div class="faq-answer overflow-hidden transition-[max-height] duration-300" style="max-height: 0;">
                <div class="pt-4 pb-8 border-t border-outline-variant max-w-lg">
                  <p class="text-sm text-on-surface-variant leading-relaxed">{{ $faq['a'] }}</p>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>

      <button onclick="faqNav(-1)" class="absolute left-0 top-1/2 -translate-y-1/2 -translate-x-4 w-10 h-10 rounded-full bg-white border border-outline-variant shadow-md flex items-center justify-center hover:bg-surface-container transition-colors hidden md:flex" aria-label="Previous">
        <span class="material-symbols-outlined text-on-surface-variant">chevron_left</span>
      </button>
      <button onclick="faqNav(1)" class="absolute right-0 top-1/2 -translate-y-1/2 translate-x-4 w-10 h-10 rounded-full bg-white border border-outline-variant shadow-md flex items-center justify-center hover:bg-surface-container transition-colors hidden md:flex" aria-label="Next">
        <span class="material-symbols-outlined text-on-surface-variant">chevron_right</span>
      </button>
    </div>

    <div class="flex items-center justify-center gap-2 mt-8" id="faq-dots"></div>
  </div>
</section>

@push('scripts')
<script>
(function(){
  var slider = document.getElementById('faq-slider');
  var track = document.getElementById('faq-track');
  var slides = document.querySelectorAll('.faq-slide');
  var dotsContainer = document.getElementById('faq-dots');
  var total = slides.length;
  var current = 0;
  var startX = 0;
  var swiping = false;

  for (var i = 0; i < total; i++) {
    var dot = document.createElement('button');
    dot.className = 'w-2 h-2 rounded-full bg-outline-variant transition-all duration-200 hover:bg-primary/50';
    dot.setAttribute('aria-label', 'Go to question ' + (i + 1));
    dot.onclick = (function(idx){ return function(){ goTo(idx); }; })(i);
    dotsContainer.appendChild(dot);
  }
  updateDots();

  window.toggleFaq = function(btn) {
    var slide = btn.closest('.faq-slide');
    var answer = slide.querySelector('.faq-answer');
    var isOpen = slide.getAttribute('data-open') === 'true';
    if (isOpen) {
      answer.style.maxHeight = '0';
      slide.setAttribute('data-open', 'false');
    } else {
      answer.style.maxHeight = 'none';
      var h = answer.scrollHeight;
      answer.style.maxHeight = '0';
      void answer.offsetHeight;
      answer.style.maxHeight = h + 'px';
      slide.setAttribute('data-open', 'true');
    }
  };

  window.faqNav = function(dir) {
    goTo(current + dir);
  };

  function goTo(index) {
    if (index < 0 || index >= total || index === current) return;
    var wasOpen = slides[current].getAttribute('data-open') === 'true';
    current = index;
    slider.style.transform = 'translateX(-' + (current * 100) + '%)';
    updateDots();
    if (wasOpen) {
      openAnswer(current);
    }
  }

  function openAnswer(index) {
    var slide = slides[index];
    var answer = slide.querySelector('.faq-answer');
    answer.style.maxHeight = 'none';
    var h = answer.scrollHeight;
    answer.style.maxHeight = '0';
    void answer.offsetHeight;
    answer.style.maxHeight = h + 'px';
    slide.setAttribute('data-open', 'true');
  }

  function updateDots() {
    var dots = dotsContainer.children;
    for (var i = 0; i < dots.length; i++) {
      dots[i].className = 'w-2 h-2 rounded-full transition-all duration-200 ' + (i === current ? 'bg-primary w-6' : 'bg-outline-variant hover:bg-primary/50');
    }
  }

  track.addEventListener('touchstart', function(e) {
    startX = e.touches[0].clientX;
    swiping = true;
  }, {passive: true});

  track.addEventListener('touchmove', function(e) {
    if (!swiping) return;
    var diff = startX - e.touches[0].clientX;
    if (Math.abs(diff) > 50) {
      var wasOpen = slides[current].getAttribute('data-open') === 'true';
      if (diff > 0 && current < total - 1) {
        current++;
        slider.style.transform = 'translateX(-' + (current * 100) + '%)';
        updateDots();
        if (wasOpen) openAnswer(current);
      } else if (diff < 0 && current > 0) {
        current--;
        slider.style.transform = 'translateX(-' + (current * 100) + '%)';
        updateDots();
        if (wasOpen) openAnswer(current);
      }
      swiping = false;
    }
  }, {passive: true});

  track.addEventListener('touchend', function() {
    swiping = false;
  }, {passive: true});
})();
</script>
<script>
(function(){
  var slider = document.getElementById('voices-slider');
  var track = document.getElementById('voices-track');
  var slides = document.querySelectorAll('.voices-slide');
  var dotsContainer = document.getElementById('voices-dots');
  var total = slides.length;
  var current = 0;
  var startX = 0;
  var swiping = false;

  for (var i = 0; i < total; i++) {
    var dot = document.createElement('button');
    dot.className = 'w-2 h-2 rounded-full bg-outline-variant transition-all duration-200 hover:bg-primary/50';
    dot.setAttribute('aria-label', 'Go to testimonial ' + (i + 1));
    dot.onclick = (function(idx){ return function(){ goTo(idx); }; })(i);
    dotsContainer.appendChild(dot);
  }
  updateDots();

  window.voicesNav = function(dir) {
    goTo(current + dir);
  };

  function goTo(index) {
    if (index < 0 || index >= total || index === current) return;
    current = index;
    slider.style.transform = 'translateX(-' + (current * 100) + '%)';
    updateDots();
  }

  function updateDots() {
    var dots = dotsContainer.children;
    for (var i = 0; i < dots.length; i++) {
      dots[i].className = 'w-2 h-2 rounded-full transition-all duration-200 ' + (i === current ? 'bg-primary w-6' : 'bg-outline-variant hover:bg-primary/50');
    }
  }

  track.addEventListener('touchstart', function(e) {
    startX = e.touches[0].clientX;
    swiping = true;
  }, {passive: true});

  track.addEventListener('touchmove', function(e) {
    if (!swiping) return;
    var diff = startX - e.touches[0].clientX;
    if (Math.abs(diff) > 50) {
      if (diff > 0 && current < total - 1) { current++; }
      else if (diff < 0 && current > 0) { current--; }
      else { swiping = false; return; }
      slider.style.transform = 'translateX(-' + (current * 100) + '%)';
      updateDots();
      swiping = false;
    }
  }, {passive: true});

  track.addEventListener('touchend', function() {
    swiping = false;
  }, {passive: true});
})();
</script>
@endpush

{{-- CTA --}}
<section class="py-24 bg-primary">
  <div class="max-w-[1280px] mx-auto px-6 text-center">
    <h2 class="text-4xl md:text-5xl font-black text-on-primary mb-4 tracking-tight">Ready to fix your neighborhood?</h2>
    <p class="text-xl text-on-primary/80 mb-8 max-w-2xl mx-auto">Join 200,000+ citizens already making their cities better. Free, fast, and built for impact.</p>
    <div class="flex flex-wrap justify-center gap-4 mb-8">
      <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-white text-primary font-bold rounded-xl shadow-lg hover:bg-surface-container-low transition-all active:scale-95">
        <span class="material-symbols-outlined fill-icon">person_add</span>
        Create free account
      </a>
      <a href="{{ route('about') }}" class="inline-flex items-center gap-2 px-8 py-4 border-2 border-on-primary text-on-primary font-bold rounded-xl hover:bg-primary-container transition-all active:scale-95">
        Learn more
      </a>
    </div>
    <div class="flex flex-wrap justify-center gap-6 text-sm text-on-primary/70">
      <span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm">credit_card</span> No credit card needed</span>
      <span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm">check_circle</span> Free for citizens</span>
      <span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm">verified</span> Government verified</span>
    </div>
  </div>
</section>

</main>
@include('frontend.includes.footer')

{{-- Chat Button --}}
<button id="chat-fab" class="fixed bottom-24 right-6 z-50 w-14 h-14 rounded-full bg-gradient-to-br from-primary to-primary/80 text-white shadow-lg hover:shadow-xl hover:scale-105 active:scale-95 transition-all flex items-center justify-center" onclick="toggleChat()">
  <span class="material-symbols-outlined text-2xl" id="chat-icon">chat</span>
</button>

{{-- Chatbox Overlay --}}
<div id="chat-overlay" class="fixed inset-0 z-40 bg-black/30 hidden" onclick="closeChat()"></div>

{{-- Chatbox --}}
<div id="chatbox" class="fixed bottom-40 right-6 z-50 w-96 max-w-[calc(100vw-2rem)] bg-white rounded-2xl border border-outline-variant shadow-2xl hidden flex-col overflow-hidden" style="max-height: 520px;">
  {{-- Header --}}
  <div class="bg-gradient-to-r from-primary to-primary/90 text-white px-5 py-4 flex items-center justify-between">
    <div class="flex items-center gap-3">
      <div class="w-9 h-9 rounded-full bg-white/20 flex items-center justify-center"><span class="material-symbols-outlined text-sm">smart_toy</span></div>
      <div><p class="font-bold text-sm">CIVICFIX AI</p><p class="text-xs text-white/70 flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-green-400"></span> Online</p></div>
    </div>
    <button onclick="closeChat()" class="text-white/80 hover:text-white transition-colors"><span class="material-symbols-outlined text-xl">close</span></button>
  </div>
  {{-- Messages --}}
  <div id="chatbox-messages" class="flex-1 p-5 space-y-4 overflow-y-auto" style="min-height: 300px; max-height: 360px;">
    <div class="flex gap-3">
      <div class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center flex-shrink-0"><span class="material-symbols-outlined text-sm text-primary">smart_toy</span></div>
      <div class="bg-surface-container rounded-2xl rounded-tl-sm px-4 py-3 max-w-[90%]"><p class="text-sm text-on-surface">Hello! I'm your civic assistant. I can pull live data from the platform — try asking:<br><br>📊 "What's happening?"<br>📋 "My reports"<br>📰 "Latest news"<br>⏳ "Pending reports"<br>📌 "Status of CF-0001"</p></div>
    </div>
  </div>
  {{-- Input --}}
  <div class="border-t border-outline-variant px-4 py-3 flex items-center gap-3 bg-white">
    <input id="chatbox-input" type="text" placeholder="Describe your issue…" class="flex-1 px-4 py-2.5 bg-surface-container border border-outline-variant rounded-xl text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none" onkeypress="if(event.key==='Enter') sendAiMessage('chatbox-messages','chatbox-input','chatbox-typing')" />
    <button onclick="sendAiMessage('chatbox-messages','chatbox-input','chatbox-typing')" class="w-10 h-10 rounded-xl bg-primary text-white flex items-center justify-center hover:bg-primary-container transition-colors flex-shrink-0"><span class="material-symbols-outlined text-sm">send</span></button>
  </div>
</div>

<script>
// Mobile menu
document.addEventListener('DOMContentLoaded', function(){
  document.getElementById('mobile-menu-btn')?.addEventListener('click', function(){
    document.getElementById('mobile-menu')?.classList.toggle('hidden');
  });
  // Counter animation
  const counters = document.querySelectorAll('.counter');
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const el = entry.target;
        const target = parseInt(el.dataset.target);
        if (!target) return;
        let current = 0;
        const step = Math.ceil(target / 60);
        const timer = setInterval(() => {
          current += step;
          if (current >= target) { current = target; clearInterval(timer); }
          el.textContent = current.toLocaleString();
        }, 25);
        observer.unobserve(el);
      }
    });
  }, { threshold: 0.5 });
  counters.forEach(c => observer.observe(c));

  // Live Map
  if (document.getElementById('live-map')) {
    var map = L.map('live-map', { zoomControl: false }).setView([27.0205, 84.8772], 14);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      maxZoom: 19,
      attribution: '&copy; <a href="https://openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);
    L.control.zoom({ position: 'bottomright' }).addTo(map);

    function rnd(center, spread) { return center + (Math.random() - 0.5) * spread; }

    var roadTitles = ['Pothole on Main Road', 'Cracked pavement near school', 'Road sinking near railway crossing', 'Missing manhole cover on Ring Road', 'Speed breaker damaged', 'Road shoulder collapsed', 'Uneven road surface on Market Street', 'Road widening debris not cleared', 'Footpath broken near hospital', 'Road flooding due to poor drainage'];
    var garbageTitles = ['Garbage pileup at corner', 'Overflowing bin near temple', 'Illegal dumping site', 'Mixed waste not collected for days', 'Dead animal on roadside', 'Construction debris blocking footpath', 'Open dump attracting stray animals', 'Waste segregation not followed', 'Burning garbage causing smoke', 'Street sweeping needed'];
    var waterTitles = ['Water pipe leakage', 'No water supply since morning', 'Low water pressure in colony', 'Burst main pipeline', 'Water tank overflow', 'Contaminated water reported', 'Broken water meter', 'Waterlogging due to pipe leak', 'Tanker water not delivered', 'Drainage water mixing with supply'];
    var electricityTitles = ['Streetlight not working', 'Power transformer sparking', 'Voltage fluctuation in sector', 'Broken electric pole', 'Power line hanging low', 'No electricity for 6+ hours', 'Frequent power cuts', 'Streetlight pole damaged', 'Electric meter malfunction', 'Tree branch on power line'];
    var drainageTitles = ['Blocked drain near market', 'Sewage overflow on street', 'Drain cover stolen', 'Open drain breeding mosquitoes', 'Drainage pipe broken', 'Stagnant water in drain', 'Sewage backing up into house', 'Drain blocked with solid waste', 'Storm drain clogged', 'Foul smell from open drain'];

    function pick(arr) { return arr[Math.floor(Math.random() * arr.length)]; }

    var categories = ['Roads', 'Garbage', 'Water', 'Electricity', 'Drainage'];
    var titleMap = { 'Roads': roadTitles, 'Garbage': garbageTitles, 'Water': waterTitles, 'Electricity': electricityTitles, 'Drainage': drainageTitles };
    var colorMap = { 'Roads': '#d97706', 'Garbage': '#65a30d', 'Water': '#2563eb', 'Electricity': '#dc2626', 'Drainage': '#7c3aed' };
    var iconMap = { 'Roads': 'signpost', 'Garbage': 'delete', 'Water': 'water_drop', 'Electricity': 'bolt', 'Drainage': 'water' };
    var statuses = ['Reported', 'In Progress', 'Resolved', 'Verified'];
    var wardLabels = ['Ward 1', 'Ward 2', 'Ward 3', 'Ward 4', 'Ward 5', 'Ward 6', 'Ward 7', 'Ward 8', 'Ward 9', 'Ward 10', 'Ward 11', 'Ward 12', 'Ward 13', 'Ward 14', 'Ward 15'];

    var allReports = [];
    categories.forEach(function(cat) {
      var titles = titleMap[cat];
      for (var i = 0; i < 10; i++) {
        var lat = rnd(27.0205, 0.045);
        var lng = rnd(84.8772, 0.045);
        var title = pick(titles);
        var status = pick(statuses);
        var ward = pick(wardLabels);
        var statusColor = status === 'Resolved' || status === 'Verified' ? '#16a34a' : status === 'In Progress' ? '#d97706' : '#dc2626';
        allReports.push({ lat: lat, lng: lng, title: title, category: cat, status: status, ward: ward, statusColor: statusColor });
      }
    });

    var activeCategories = ['Roads', 'Garbage', 'Water', 'Electricity', 'Drainage'];
    var markerGroup = L.layerGroup().addTo(map);

    function renderMarkers() {
      markerGroup.clearLayers();
      allReports.forEach(function(r) {
        if (activeCategories.indexOf(r.category) === -1) return;
        var catColor = colorMap[r.category];
        var icon = L.divIcon({
          className: '',
          html: '<div style="width:34px;height:34px;background:'+catColor+';border:3px solid white;border-radius:50%;box-shadow:0 2px 8px rgba(0,0,0,0.3);display:flex;align-items:center;justify-content:center;"><span class="material-symbols-outlined map-marker-icon">'+iconMap[r.category]+'</span></div>',
          iconSize: [34, 34],
          iconAnchor: [17, 17]
        });
        var m = L.marker([r.lat, r.lng], { icon: icon }).bindPopup(
          '<div style="font-family:Inter,sans-serif;min-width:180px;">' +
          '<div style="display:flex;align-items:center;gap:6px;margin-bottom:4px;">' +
          '<span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:'+r.statusColor+';"></span>' +
          '<span style="font-size:11px;color:#666;">'+r.status+'</span>' +
          '</div>' +
          '<b style="font-size:13px;">'+r.title+'</b>' +
          '<div style="display:flex;align-items:center;gap:4px;margin-top:4px;font-size:11px;color:#888;">' +
          '<span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:'+colorMap[r.category]+';"></span> '+r.category+
          ' &middot; '+r.ward+
          '</div></div>'
        );
        markerGroup.addLayer(m);
      });
    }

    renderMarkers();

    // Filter toggles
    document.querySelectorAll('.map-filter').forEach(function(btn) {
      btn.addEventListener('click', function() {
        var cat = this.getAttribute('data-category');
        var idx = activeCategories.indexOf(cat);
        if (idx > -1) {
          activeCategories.splice(idx, 1);
          this.classList.remove('bg-primary', 'text-on-primary');
          this.classList.add('bg-surface-container', 'text-secondary');
        } else {
          activeCategories.push(cat);
          this.classList.remove('bg-surface-container', 'text-secondary');
          this.classList.add('bg-primary', 'text-on-primary');
        }
        renderMarkers();
      });
    });
  }

  // AI chat
  window.sendAiMessage = function(containerId, inputId, typingId) {
    containerId = containerId || 'ai-chat-messages';
    inputId = inputId || 'ai-chat-input';
    typingId = typingId || 'ai-typing';
    const input = document.getElementById(inputId);
    const msg = input.value.trim();
    if (!msg) return;
    input.value = '';
    const container = document.getElementById(containerId);
    const userDiv = document.createElement('div');
    userDiv.className = 'flex gap-3 justify-end';
    userDiv.innerHTML = '<div class="bg-primary text-on-primary rounded-2xl rounded-tr-sm px-4 py-3 max-w-[85%]"><p class="text-sm">' + escapeHtml(msg) + '</p></div><div class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center flex-shrink-0"><span class="material-symbols-outlined text-sm text-primary">person</span></div>';
    container.appendChild(userDiv);
    const typingDiv = document.createElement('div');
    typingDiv.id = typingId;
    typingDiv.className = 'flex gap-3';
    typingDiv.innerHTML = '<div class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center flex-shrink-0"><span class="material-symbols-outlined text-sm text-primary">smart_toy</span></div><div class="bg-surface-container rounded-2xl rounded-tl-sm px-4 py-3"><p class="text-sm text-on-surface flex items-center gap-1"><span class="w-2 h-2 bg-primary rounded-full animate-bounce"></span><span class="w-2 h-2 bg-primary rounded-full animate-bounce" style="animation-delay:0.15s"></span><span class="w-2 h-2 bg-primary rounded-full animate-bounce" style="animation-delay:0.3s"></span></p></div>';
    container.appendChild(typingDiv);
    container.scrollTop = container.scrollHeight;
    fetch('{{ route('chat.send') }}', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content },
      body: JSON.stringify({ message: msg })
    })
    .then(r => r.json())
    .then(data => {
      document.getElementById(typingId)?.remove();
      const aiDiv = document.createElement('div');
      aiDiv.className = 'flex gap-3';
      aiDiv.innerHTML = '<div class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center flex-shrink-0"><span class="material-symbols-outlined text-sm text-primary">smart_toy</span></div><div class="bg-surface-container rounded-2xl rounded-tl-sm px-4 py-3 max-w-[90%] text-sm text-on-surface leading-relaxed">' + data.reply + '</div>';
      container.appendChild(aiDiv);
      container.scrollTop = container.scrollHeight;
    })
    .catch(() => {
      document.getElementById(typingId)?.remove();
      const aiDiv = document.createElement('div');
      aiDiv.className = 'flex gap-3';
      aiDiv.innerHTML = '<div class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center flex-shrink-0"><span class="material-symbols-outlined text-sm text-primary">smart_toy</span></div><div class="bg-surface-container rounded-2xl rounded-tl-sm px-4 py-3 max-w-[90%] text-sm text-on-surface">Sorry, I\'m having trouble connecting. Please try again.</div>';
      container.appendChild(aiDiv);
      container.scrollTop = container.scrollHeight;
    });
  };
  window.escapeHtml = function(text) {
    const d = document.createElement('div');
    d.textContent = text;
    return d.innerHTML;
  };
});
function toggleChat() {
  const box = document.getElementById('chatbox');
  const overlay = document.getElementById('chat-overlay');
  const icon = document.getElementById('chat-icon');
  const isOpen = !box.classList.contains('hidden');
  if (isOpen) { closeChat(); }
  else { openChat(); }
}
function openChat() {
  document.getElementById('chatbox').classList.remove('hidden');
  document.getElementById('chatbox').classList.add('flex');
  document.getElementById('chat-overlay').classList.remove('hidden');
  document.getElementById('chat-icon').textContent = 'close';
}
function closeChat() {
  document.getElementById('chatbox').classList.add('hidden');
  document.getElementById('chatbox').classList.remove('flex');
  document.getElementById('chat-overlay').classList.add('hidden');
  document.getElementById('chat-icon').textContent = 'chat';
}
</script>
@stack('scripts')
</body>
</html>
