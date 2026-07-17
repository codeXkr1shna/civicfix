<!DOCTYPE html>
<html class="light" lang="en">
<head>
<meta charset="utf-8" />
<meta content="width=device-width, initial-scale=1.0" name="viewport" />
<title>News | {{ \App\Utils\Options::get('site_name') ?? 'CIVICFIX' }}</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
<script>
tailwind.config={darkMode:"class",theme:{extend:{colors:{primary:"#003f87","on-primary":"#ffffff","primary-container":"#0056b3","primary-fixed":"#d7e2ff",secondary:"#575f67",background:"#f7f9ff","on-background":"#181c20",surface:"#f7f9ff","on-surface":"#181c20","surface-variant":"#e0e3e8","on-surface-variant":"#424752","surface-container-low":"#f1f4f9","surface-container":"#ebeef3",outline:"#727784","outline-variant":"#c2c6d4"},fontFamily:{sans:["Inter","sans-serif"]}}}}
</script>
<style>.material-symbols-outlined{font-variation-settings:'FILL' 0,'wght' 400,'GRAD' 0,'opsz' 24}.fill-icon{font-variation-settings:'FILL' 1,'wght' 400,'GRAD' 0,'opsz' 24}body{font-family:'Inter',sans-serif;background-color:#f7f9ff}</style>
</head>
<body class="text-on-surface">
@include('frontend.includes.header')
<main class="pt-16">
<section class="py-24 md:py-32 bg-gradient-to-br from-primary/5 via-primary/[0.02] to-white">
  <div class="max-w-[1280px] mx-auto px-6 text-center">
    <span class="inline-block px-4 py-1.5 rounded-full bg-primary/10 text-primary text-sm font-semibold mb-6">Government Updates</span>
    <h1 class="text-5xl md:text-6xl font-black text-on-surface mb-6 leading-[1.1] tracking-tight">News, schemes, and civic announcements — in one place.</h1>
    <p class="text-lg text-on-surface-variant">Verified updates from your municipal corporation and government bodies. Updated daily.</p>
  </div>
</section>
<section class="py-24 bg-white">
  <div class="max-w-[1280px] mx-auto px-6">
    @if($featured)
    <a href="{{ route('news.show', $featured->slug) }}" class="group block mb-16">
      <div class="relative overflow-hidden rounded-2xl aspect-[2/1] md:aspect-[3/1] mb-8 bg-surface-container">
        <img src="{{ $featured->image ? asset($featured->image . '?v=' . ($featured->updated_at?->timestamp ?? time())) : 'https://images.unsplash.com/photo-1486325212027-8081e485255e?w=1200&h=400&fit=crop' }}" alt="{{ $featured->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
        <div class="absolute top-4 left-4 flex gap-2">
          <span class="bg-primary px-3 py-1 text-white text-sm font-semibold rounded-lg">Featured</span>
          @if($featured->category)
            <span class="bg-white/90 px-3 py-1 text-gray-700 text-sm font-semibold rounded-lg">{{ $featured->category }}</span>
          @endif
        </div>
      </div>
      <p class="text-sm text-gray-500 font-medium mb-3">{{ $featured->published_at?->format('M d, Y') }}</p>
      <h2 class="text-3xl font-bold text-on-surface mb-4 group-hover:text-primary transition-colors">{{ $featured->title }}</h2>
      <p class="text-on-surface-variant text-lg leading-relaxed">{{ $featured->excerpt ?? Str::limit(strip_tags($featured->content), 200) }}</p>
      <span class="inline-flex items-center gap-1 text-primary font-semibold mt-4 group-hover:underline">Read full update <span class="material-symbols-outlined text-sm">arrow_forward</span></span>
    </a>
    @endif
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
      @forelse($news as $article)
      <a href="{{ route('news.show', $article->slug) }}" class="group block">
        <div class="aspect-video rounded-xl overflow-hidden mb-5 bg-surface-container">
          <img src="{{ $article->image ? asset($article->image . '?v=' . ($article->updated_at?->timestamp ?? time())) : 'https://images.unsplash.com/photo-1532996122724-e3c354a0b15b?w=600&h=350&fit=crop' }}" alt="{{ $article->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
        </div>
        @if($article->category)
          <span class="inline-block px-2 py-0.5 bg-green-100 text-green-800 text-xs font-bold rounded mb-3">{{ $article->category }}</span>
        @endif
        <p class="text-sm text-gray-500 font-medium mb-2">{{ $article->published_at?->format('M d, Y') }}</p>
        <h3 class="font-bold text-on-surface mb-2 group-hover:text-primary transition-colors">{{ $article->title }}</h3>
        <p class="text-sm text-on-surface-variant">{{ $article->excerpt ?? Str::limit(strip_tags($article->content), 120) }}</p>
      </a>
      @empty
      <div class="md:col-span-3 text-center py-12">
        <p class="text-on-surface-variant text-lg">No news articles published yet. Check back soon.</p>
      </div>
      @endforelse
    </div>
    @if($news->hasPages())
    <div class="mt-12 flex justify-center">
      {{ $news->links() }}
    </div>
    @endif
  </div>
</section>
</main>
@include('frontend.includes.footer')
</body>
</html>