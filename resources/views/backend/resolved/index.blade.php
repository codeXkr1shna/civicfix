@section('title', 'Resolved Log')
@extends('backend.layouts.master')
@section('content')
<main class="p-8 max-w-container-max mx-auto w-full">
  <div class="flex items-center justify-between mb-8">
    <div>
      <h2 class="text-3xl font-bold text-on-background">Resolved Log</h2>
      <p class="text-on-surface-variant mt-1">Entries visible on the public archive.</p>
    </div>
    <a href="{{ route('admin.resolved.create') }}"
      class="px-5 py-2.5 bg-primary text-white text-sm font-semibold rounded-lg hover:bg-primary-container transition-colors shadow-sm flex items-center gap-2">
      <span class="material-symbols-outlined text-sm">add</span> Log Resolved
    </a>
  </div>

  @if(session('success'))
    <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-xl text-sm text-green-700 flex items-center gap-2">
      <span class="material-symbols-outlined text-green-600 text-sm">check_circle</span>
      {{ session('success') }}
    </div>
  @endif

  @if($complaints->isEmpty())
    <div class="bg-white rounded-xl border border-outline-variant p-12 text-center">
      <span class="material-symbols-outlined text-5xl text-outline-variant mb-4">check_circle</span>
      <p class="text-on-surface-variant text-sm">No resolved complaints logged yet.</p>
      <a href="{{ route('admin.resolved.create') }}" class="mt-4 inline-flex items-center gap-1 text-primary font-semibold text-sm hover:underline">Log the first one</a>
    </div>
  @else
    <div class="space-y-4">
      @foreach($complaints as $item)
        <div class="bg-white rounded-xl border border-outline-variant p-6 hover:shadow-sm transition-shadow">
          <div class="flex items-start justify-between mb-3">
            <div>
              <h3 class="font-bold text-on-surface text-lg">{{ $item->title }}</h3>
              <div class="flex items-center gap-3 text-sm text-on-surface-variant mt-1">
                <span>{{ $item->ward }}</span>
                <span class="w-1 h-1 rounded-full bg-outline-variant"></span>
                <span>{{ $item->department }}</span>
                <span class="w-1 h-1 rounded-full bg-outline-variant"></span>
                <span>{{ $item->resolved_on?->format('M d, Y') }}</span>
                <span class="w-1 h-1 rounded-full bg-outline-variant"></span>
                <span>{{ $item->resolution_time }}</span>
              </div>
            </div>
            <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-full">RESOLVED</span>
          </div>
          <p class="text-sm text-on-surface leading-relaxed mb-3">{{ Str::limit($item->description, 200) }}</p>
          <div class="flex items-center gap-4 text-xs text-on-surface-variant">
            <span>Reported by <strong>{{ $item->reported_by }}</strong></span>
            <span>Logged by <strong>{{ $item->creator?->name ?? 'Admin' }}</strong></span>
            @if($item->action_taken)
              <span class="flex items-center gap-1">
                <span class="material-symbols-outlined text-sm">history</span>
                {{ $item->action_taken }}
              </span>
            @endif
          </div>
          @if($item->note)
            <div class="mt-3 p-3 bg-surface-container-low rounded-xl text-sm text-on-surface-variant">
              <span class="font-medium text-on-surface">Note:</span> {{ $item->note }}
            </div>
          @endif
          <div class="mt-4 flex gap-3">
            @if($item->before_image)
              <a href="{{ str_starts_with($item->before_image, 'http') ? $item->before_image : asset($item->before_image) }}" target="_blank" class="group relative w-20 h-16 rounded-lg overflow-hidden border border-outline-variant bg-surface-container-low block">
                <img src="{{ str_starts_with($item->before_image, 'http') ? $item->before_image : asset($item->before_image) }}" alt="Before" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" />
                <span class="absolute bottom-0 left-0 right-0 bg-black/60 text-white text-[9px] font-bold text-center py-0.5">BEFORE</span>
              </a>
            @endif
            @if($item->after_image)
              <a href="{{ str_starts_with($item->after_image, 'http') ? $item->after_image : asset($item->after_image) }}" target="_blank" class="group relative w-20 h-16 rounded-lg overflow-hidden border border-outline-variant bg-surface-container-low block">
                <img src="{{ str_starts_with($item->after_image, 'http') ? $item->after_image : asset($item->after_image) }}" alt="After" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" />
                <span class="absolute bottom-0 left-0 right-0 bg-green-600 text-white text-[9px] font-bold text-center py-0.5">AFTER</span>
              </a>
            @endif
          </div>
        </div>
      @endforeach
    </div>
  @endif
</main>
@endsection
