<!DOCTYPE html>
<html class="light" lang="en">
<head>
<meta charset="utf-8" />
<meta content="width=device-width, initial-scale=1.0" name="viewport" />
<title>Resolved Log | {{ \App\Utils\Options::get('site_name') ?? 'CIVICFIX' }}</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
<script>
tailwind.config={darkMode:"class",theme:{extend:{colors:{primary:"#003f87","on-primary":"#ffffff","primary-container":"#0056b3","primary-fixed":"#d7e2ff",secondary:"#575f67",background:"#f7f9ff","on-background":"#181c20",surface:"#f7f9ff","on-surface":"#181c20","surface-variant":"#e0e3e8","on-surface-variant":"#424752","surface-container-low":"#f1f4f9","surface-container":"#ebeef3",outline:"#727784","outline-variant":"#c2c6d4",error:"#dc2626"},fontFamily:{sans:["Inter","sans-serif"]}}}}
</script>
<style>.material-symbols-outlined{font-variation-settings:'FILL' 0,'wght' 400,'GRAD' 0,'opsz' 24}.fill-icon{font-variation-settings:'FILL' 1,'wght' 400,'GRAD' 0,'opsz' 24}body{font-family:'Inter',sans-serif;background-color:#f7f9ff;}</style>
</head>
<body>
@include('frontend.includes.header')
<main class="pt-24 pb-16">
  <div class="max-w-[960px] mx-auto px-6">
    <div class="text-center mb-12">
      <div class="w-16 h-16 rounded-full bg-green-100 flex items-center justify-center mx-auto mb-4">
        <span class="material-symbols-outlined text-green-700 text-3xl fill-icon">verified</span>
      </div>
      <h1 class="text-4xl font-black text-on-surface tracking-tight">Resolved Log</h1>
      <p class="text-on-surface-variant mt-2 text-lg">A public record of complaints that have been resolved.</p>
    </div>

    @if($complaints->isEmpty())
      <div class="bg-white rounded-2xl border border-outline-variant p-16 text-center">
        <span class="material-symbols-outlined text-6xl text-outline-variant mb-4">check_circle</span>
        <p class="text-on-surface-variant text-lg">No resolved complaints yet.</p>
      </div>
    @else
      <div class="space-y-6">
        @foreach($complaints as $item)
          <div class="bg-white rounded-2xl border border-outline-variant overflow-hidden hover:shadow-md transition-shadow">
            <div class="grid md:grid-cols-5 gap-0">
              {{-- Images --}}
              <div class="md:col-span-2 grid grid-cols-2">
                <div class="aspect-square bg-surface-container relative overflow-hidden">
                  @if($item->before_image)
                    <img src="{{ str_starts_with($item->before_image, 'http') ? $item->before_image : asset($item->before_image) }}" alt="Before" class="w-full h-full object-cover" />
                    <span class="absolute top-2 left-2 px-2 py-0.5 bg-black/60 text-white text-[10px] font-bold rounded">BEFORE</span>
                  @else
                    <div class="flex items-center justify-center h-full text-outline-variant">
                      <span class="material-symbols-outlined text-4xl">image</span>
                    </div>
                  @endif
                </div>
                <div class="aspect-square bg-surface-container relative overflow-hidden">
                  @if($item->after_image)
                    <img src="{{ str_starts_with($item->after_image, 'http') ? $item->after_image : asset($item->after_image) }}" alt="After" class="w-full h-full object-cover" />
                    <span class="absolute top-2 left-2 px-2 py-0.5 bg-green-600 text-white text-[10px] font-bold rounded">AFTER</span>
                  @else
                    <div class="flex items-center justify-center h-full text-outline-variant">
                      <span class="material-symbols-outlined text-4xl">image</span>
                    </div>
                  @endif
                </div>
              </div>
              {{-- Content --}}
              <div class="md:col-span-3 p-6 flex flex-col justify-between">
                <div>
                  <div class="flex items-start justify-between gap-4 mb-2">
                    <h3 class="text-xl font-bold text-on-surface leading-tight">{{ $item->title }}</h3>
                    <span class="px-3 py-1 bg-green-100 text-green-700 text-[11px] font-bold rounded-full whitespace-nowrap flex-shrink-0">RESOLVED</span>
                  </div>
                  <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-on-surface-variant mb-3">
                    <span>{{ $item->ward }}</span>
                    <span class="w-1 h-1 rounded-full bg-outline-variant"></span>
                    <span>{{ $item->department }}</span>
                    <span class="w-1 h-1 rounded-full bg-outline-variant"></span>
                    <span>{{ $item->category }}</span>
                    <span class="w-1 h-1 rounded-full bg-outline-variant"></span>
                    <span>{{ $item->resolved_on?->format('M d, Y') }}</span>
                    <span class="w-1 h-1 rounded-full bg-outline-variant"></span>
                    <span class="font-semibold text-green-700">{{ $item->resolution_time }}</span>
                  </div>
                  <p class="text-sm text-on-surface leading-relaxed mb-3">{{ $item->description }}</p>
                  @if($item->note)
                    <div class="p-3 bg-surface-container-low rounded-xl text-sm text-on-surface-variant mb-3">
                      <span class="font-medium text-on-surface">What was done:</span> {{ $item->note }}
                    </div>
                  @endif
                </div>
                <div class="flex items-center justify-between text-xs text-on-surface-variant pt-3 border-t border-outline-variant">
                  <div class="flex items-center gap-4">
                    <span>Reported by <strong>{{ $item->reported_by }}</strong></span>
                    <span>{{ $item->reported_on?->format('M d, Y') }}</span>
                  </div>
                  @if($item->action_taken)
                    <span class="flex items-center gap-1">
                      <span class="material-symbols-outlined text-sm">history</span>
                      {{ $item->action_taken }}
                    </span>
                  @endif
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </div>
</main>
@include('frontend.includes.footer')
</body>
</html>
