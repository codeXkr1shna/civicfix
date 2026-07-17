@section('title', 'Settings')
@extends('backend.layouts.master')
@section('content')
<main class="p-8 max-w-container-max mx-auto w-full">
  <div class="flex items-center justify-between mb-8">
    <div>
      <h2 class="text-3xl font-bold text-on-background">Site Settings</h2>
      <p class="text-on-surface-variant mt-1">Manage your platform name, contact details, and logo.</p>
    </div>
  </div>

  @if(session('success'))
    <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-xl text-sm text-green-700 flex items-center gap-2">
      <span class="material-symbols-outlined text-green-600 text-sm">check_circle</span>
      {{ session('success') }}
    </div>
  @endif

  @if(session('error'))
    <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700 flex items-center gap-2">
      <span class="material-symbols-outlined text-red-600 text-sm">error</span>
      {{ session('error') }}
    </div>
  @endif

  @if ($errors->any())
    <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700">
      <ul class="list-disc list-inside space-y-1">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <div class="bg-white rounded-xl border border-outline-variant shadow-sm">
    <form action="{{ route('admin.settings.store') }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-6">
      @csrf

      <div>
        <label for="site_name" class="text-sm font-medium text-on-surface mb-1.5 block">Site Name</label>
        <input type="text" id="site_name" name="site_name" value="{{ \App\Utils\Options::get('site_name') ?? '' }}"
          class="w-full px-4 py-3 border border-outline-variant rounded-xl text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none bg-white"
          placeholder="Your platform name" required />
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label for="site_email" class="text-sm font-medium text-on-surface mb-1.5 block">Site Email</label>
          <input type="email" id="site_email" name="site_email" value="{{ \App\Utils\Options::get('site_email') ?? '' }}"
            class="w-full px-4 py-3 border border-outline-variant rounded-xl text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none bg-white"
            placeholder="contact@example.com" required />
        </div>
        <div>
          <label for="site_phone" class="text-sm font-medium text-on-surface mb-1.5 block">Site Phone</label>
          <input type="text" id="site_phone" name="site_phone" value="{{ \App\Utils\Options::get('site_phone') ?? '' }}"
            class="w-full px-4 py-3 border border-outline-variant rounded-xl text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none bg-white"
            placeholder="+977-XXXXXXXXX" required />
        </div>
      </div>

      <div>
        <label for="site_address" class="text-sm font-medium text-on-surface mb-1.5 block">Site Address</label>
        <textarea id="site_address" name="site_address" rows="3"
          class="w-full px-4 py-3 border border-outline-variant rounded-xl text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none bg-white"
          placeholder="Full address of your municipal office" required>{{ \App\Utils\Options::get('site_address') ?? '' }}</textarea>
      </div>

      <div>
        <label for="logo" class="text-sm font-medium text-on-surface mb-1.5 block">Site Logo</label>
        <div class="flex items-start gap-6">
          <div class="flex-1">
            <div id="logo-upload-zone" class="border-2 border-dashed border-outline-variant rounded-xl p-8 text-center hover:border-primary transition-colors cursor-pointer">
              <span class="material-symbols-outlined text-3xl text-secondary">image</span>
              <p id="logo-upload-text" class="text-sm text-secondary mt-2">Click to upload a new logo</p>
              <p class="text-xs text-secondary/70 mt-1">PNG, JPG, or SVG. Max 2MB.</p>
            </div>
            <input type="file" id="logo" name="logo" accept="image/jpeg,image/png,image/jpg,image/gif,image/svg+xml" class="hidden" />
          </div>
          @if(\App\Utils\Options::get('logo'))
            <div class="flex-shrink-0">
              <label class="text-xs font-medium text-on-surface-variant mb-2 block">Current Logo</label>
              <div class="w-32 h-32 rounded-xl border border-outline-variant overflow-hidden bg-surface-container-low flex items-center justify-center p-2">
                <img src="{{ asset('uploads/logo/' . \App\Utils\Options::get('logo')) }}" alt="Logo" class="max-w-full max-h-full object-contain" id="current-logo-preview" />
              </div>
              <p class="text-xs text-on-surface-variant mt-2 text-center">{{ \App\Utils\Options::get('logo') }}</p>
            </div>
          @endif
        </div>
        <div id="logo-preview" class="hidden mt-4">
          <label class="text-xs font-medium text-on-surface-variant mb-2 block">New Logo Preview</label>
          <div class="w-32 h-32 rounded-xl border border-outline-variant overflow-hidden bg-surface-container-low flex items-center justify-center p-2">
            <img id="logo-preview-img" class="max-w-full max-h-full object-contain" />
          </div>
        </div>
      </div>

      <div class="flex items-center gap-3 pt-4 border-t border-outline-variant">
        <button type="submit" class="px-6 py-3 bg-primary text-white font-semibold rounded-xl hover:bg-primary-container transition-colors shadow-sm flex items-center gap-2">
          <span class="material-symbols-outlined text-sm">save</span> Save Settings
        </button>
        <a href="{{ route('admin.dashboard') }}" class="px-6 py-3 border border-outline-variant text-secondary font-semibold rounded-xl hover:bg-surface-container transition-colors">
          Cancel
        </a>
      </div>
    </form>
  </div>
</main>

@push('scripts')
<script>
document.getElementById('logo-upload-zone')?.addEventListener('click', function() {
  document.getElementById('logo').click();
});

document.getElementById('logo')?.addEventListener('change', function(e) {
  var file = e.target.files[0];
  if (!file) return;
  document.getElementById('logo-upload-text').textContent = file.name;
  var reader = new FileReader();
  reader.onload = function(ev) {
    var preview = document.getElementById('logo-preview');
    preview.classList.remove('hidden');
    document.getElementById('logo-preview-img').src = ev.target.result;
  };
  reader.readAsDataURL(file);
});
</script>
@endpush
@endsection