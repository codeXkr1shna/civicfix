<!DOCTYPE html>
<html class="light" lang="en">
<head>
<meta charset="utf-8" />
<meta content="width=device-width, initial-scale=1.0" name="viewport" />
<title>{{ $article->title }} | {{ \App\Utils\Options::get('site_name') ?? 'CIVICFIX' }}</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
<script>
tailwind.config={darkMode:"class",theme:{extend:{colors:{primary:"#003f87","on-primary":"#ffffff","primary-container":"#0056b3","primary-fixed":"#d7e2ff",secondary:"#575f67",background:"#f7f9ff","on-background":"#181c20",surface:"#f7f9ff","on-surface":"#181c20","surface-variant":"#e0e3e8","on-surface-variant":"#424752","surface-container-low":"#f1f4f9","surface-container":"#ebeef3",outline:"#727784","outline-variant":"#c2c6d4"},fontFamily:{sans:["Inter","sans-serif"]}}}}
</script>
<style>.material-symbols-outlined{font-variation-settings:'FILL' 0,'wght' 400,'GRAD' 0,'opsz' 24}.fill-icon{font-variation-settings:'FILL' 1,'wght' 400,'GRAD' 0,'opsz' 24}body{font-family:'Inter',sans-serif;background-color:#f7f9ff}.news-content h1{font-size:2rem;font-weight:800;margin-top:2rem;margin-bottom:1rem}.news-content h2{font-size:1.5rem;font-weight:700;margin-top:1.75rem;margin-bottom:0.75rem}.news-content h3{font-size:1.25rem;font-weight:600;margin-top:1.5rem;margin-bottom:0.5rem}.news-content p{line-height:1.8;margin-bottom:1rem;color:#424752}.news-content ul,.news-content ol{padding-left:1.5rem;margin-bottom:1rem;color:#424752}.news-content li{margin-bottom:0.5rem}.news-content blockquote{border-left:4px solid #003f87;padding-left:1rem;margin:1.5rem 0;color:#575f67;font-style:italic}.news-content a{color:#003f87;text-decoration:underline}.news-content img{border-radius:0.75rem;margin:1.5rem 0;max-width:100%;height:auto}</style>
</head>
<body class="text-on-surface">
@include('frontend.includes.header')
<main class="pt-16">
  <section class="py-16 md:py-24 bg-white">
    <div class="max-w-[860px] mx-auto px-6">
      <a href="{{ route('news') }}" class="inline-flex items-center gap-1 text-sm text-on-surface-variant hover:text-primary transition-colors mb-8">
        <span class="material-symbols-outlined text-sm">arrow_back</span> Back to News
      </a>
      @if($article->category)
        <span class="inline-block px-3 py-1 bg-primary/10 text-primary text-sm font-semibold rounded-lg mb-4">{{ $article->category }}</span>
      @endif
      <h1 class="text-4xl md:text-5xl font-black text-on-surface mb-4 leading-[1.15] tracking-tight">{{ $article->title }}</h1>
      <div class="flex items-center gap-4 text-sm text-on-surface-variant mb-8">
        <span>{{ $article->published_at?->format('F d, Y') }}</span>
        @if($article->author)
          <span class="flex items-center gap-1"><span class="material-symbols-outlined text-xs">person</span> {{ $article->author }}</span>
        @endif
      </div>
      @if($article->image)
        <div class="rounded-2xl overflow-hidden mb-10 aspect-video bg-surface-container">
          <img src="{{ asset($article->image . '?v=' . ($article->updated_at?->timestamp ?? time())) }}" alt="{{ $article->title }}" class="w-full h-full object-cover" />
        </div>
      @endif
      <div class="news-content text-base leading-relaxed">
        {!! nl2br(e($article->content)) !!}
      </div>
      <div class="mt-12 pt-8 border-t border-outline-variant">
        <a href="{{ route('news') }}" class="inline-flex items-center gap-1 text-primary font-semibold hover:underline">
          <span class="material-symbols-outlined text-sm">arrow_back</span> Back to all news
        </a>
      </div>
    </div>
  </section>
  @if($latest->count() > 0)
  <section class="py-16 bg-surface-container-low">
    <div class="max-w-[1280px] mx-auto px-6">
      <h2 class="text-2xl font-bold text-on-surface mb-8">Latest updates</h2>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @foreach($latest as $item)
        <a href="{{ route('news.show', $item->slug) }}" class="group block bg-white rounded-xl border border-outline-variant overflow-hidden hover:shadow-md transition-all">
          <div class="aspect-video bg-surface-container overflow-hidden">
            <img src="{{ $item->image ? asset($item->image . '?v=' . ($item->updated_at?->timestamp ?? time())) : 'https://images.unsplash.com/photo-1532996122724-e3c354a0b15b?w=600&h=350&fit=crop' }}" alt="{{ $item->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
          </div>
          <div class="p-5">
            @if($item->category)
              <span class="inline-block px-2 py-0.5 bg-green-100 text-green-800 text-xs font-bold rounded mb-2">{{ $item->category }}</span>
            @endif
            <p class="text-xs text-gray-500 font-medium mb-1">{{ $item->published_at?->format('M d, Y') }}</p>
            <h3 class="font-bold text-on-surface group-hover:text-primary transition-colors">{{ $item->title }}</h3>
          </div>
        </a>
        @endforeach
      </div>
    </div>
  </section>
  @endif
</main>
@include('frontend.includes.footer')
</body>
</html>