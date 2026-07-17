@section('title', 'Log Resolved Complaint')
@extends('backend.layouts.master')
@section('content')
<main class="p-8 max-w-4xl mx-auto w-full">
  <div class="flex items-center justify-between mb-8">
    <div>
      <h2 class="text-3xl font-bold text-on-background">Log a Resolved Complaint</h2>
      <p class="text-on-surface-variant mt-1">This entry appears on the public /resolved page and on the home page.</p>
    </div>
  </div>

  @if(session('success'))
    <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-xl text-sm text-green-700 flex items-center gap-2">
      <span class="material-symbols-outlined text-green-600 text-sm">check_circle</span>
      {{ session('success') }}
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
    <form method="POST" action="{{ route('admin.resolved.store') }}" enctype="multipart/form-data" class="p-8 space-y-6">
      @csrf

      <div>
        <label for="title" class="text-sm font-medium text-on-surface mb-1.5 block">Title *</label>
        <input type="text" id="title" name="title" value="{{ old('title') }}"
          class="w-full px-4 py-3 border border-outline-variant rounded-xl text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none bg-white"
          placeholder="e.g. Pothole cluster resolved on Ring Road" required />
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
          <label for="ward" class="text-sm font-medium text-on-surface mb-1.5 block">Ward *</label>
          <select id="ward" name="ward"
            class="w-full px-4 py-3 border border-outline-variant rounded-xl text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none bg-white" required>
            <option value="">Select ward</option>
            @foreach(range(1, 32) as $w)
              <option value="Ward {{ $w }}" {{ old('ward') == "Ward $w" ? 'selected' : '' }}>Ward {{ $w }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label for="department" class="text-sm font-medium text-on-surface mb-1.5 block">Department *</label>
          <select id="department" name="department"
            class="w-full px-4 py-3 border border-outline-variant rounded-xl text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none bg-white" required>
            <option value="">Select department</option>
            <option value="Public Works" {{ old('department') == 'Public Works' ? 'selected' : '' }}>Public Works</option>
            <option value="Drainage & Sewage" {{ old('department') == 'Drainage & Sewage' ? 'selected' : '' }}>Drainage & Sewage</option>
            <option value="Electricity" {{ old('department') == 'Electricity' ? 'selected' : '' }}>Electricity</option>
            <option value="Water Supply" {{ old('department') == 'Water Supply' ? 'selected' : '' }}>Water Supply</option>
            <option value="Sanitation" {{ old('department') == 'Sanitation' ? 'selected' : '' }}>Sanitation</option>
            <option value="Traffic" {{ old('department') == 'Traffic' ? 'selected' : '' }}>Traffic</option>
            <option value="Public Safety" {{ old('department') == 'Public Safety' ? 'selected' : '' }}>Public Safety</option>
            <option value="Parks" {{ old('department') == 'Parks' ? 'selected' : '' }}>Parks</option>
          </select>
        </div>
        <div>
          <label for="category" class="text-sm font-medium text-on-surface mb-1.5 block">Category *</label>
          <select id="category" name="category"
            class="w-full px-4 py-3 border border-outline-variant rounded-xl text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none bg-white" required>
            <option value="">Select category</option>
            <option value="Roads" {{ old('category') == 'Roads' ? 'selected' : '' }}>Roads</option>
            <option value="Water" {{ old('category') == 'Water' ? 'selected' : '' }}>Water</option>
            <option value="Electricity" {{ old('category') == 'Electricity' ? 'selected' : '' }}>Electricity</option>
            <option value="Garbage" {{ old('category') == 'Garbage' ? 'selected' : '' }}>Garbage</option>
            <option value="Drainage" {{ old('category') == 'Drainage' ? 'selected' : '' }}>Drainage</option>
            <option value="Parks" {{ old('category') == 'Parks' ? 'selected' : '' }}>Parks</option>
            <option value="Traffic" {{ old('category') == 'Traffic' ? 'selected' : '' }}>Traffic</option>
            <option value="Public Safety" {{ old('category') == 'Public Safety' ? 'selected' : '' }}>Public Safety</option>
            <option value="Other" {{ old('category') == 'Other' ? 'selected' : '' }}>Other</option>
          </select>
        </div>
      </div>

      <div>
        <label for="location" class="text-sm font-medium text-on-surface mb-1.5 block">Location *</label>
        <input type="text" id="location" name="location" value="{{ old('location') }}"
          class="w-full px-4 py-3 border border-outline-variant rounded-xl text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none bg-white"
          placeholder="MG Road, Sector 12" required />
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label for="resolved_on" class="text-sm font-medium text-on-surface mb-1.5 block">Resolved on *</label>
          <input type="date" id="resolved_on" name="resolved_on" value="{{ old('resolved_on', date('Y-m-d')) }}"
            class="w-full px-4 py-3 border border-outline-variant rounded-xl text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none bg-white" required />
        </div>
        <div>
          <label for="resolution_time" class="text-sm font-medium text-on-surface mb-1.5 block">Resolution time *</label>
          <input type="text" id="resolution_time" name="resolution_time" value="{{ old('resolution_time') }}"
            class="w-full px-4 py-3 border border-outline-variant rounded-xl text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none bg-white"
            placeholder="e.g. 62 hours" required />
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label class="text-sm font-medium text-on-surface mb-1.5 block">Before image *</label>
          <div id="before-upload-zone" class="border-2 border-dashed border-outline-variant rounded-xl p-6 text-center hover:border-primary transition-colors cursor-pointer">
            <span class="material-symbols-outlined text-3xl text-secondary">image</span>
            <p id="before-upload-text" class="text-sm text-secondary mt-2">Click to upload before image</p>
            <p class="text-xs text-secondary/70 mt-1">JPG, PNG or WebP. Max 10MB.</p>
          </div>
          <input type="file" id="before_image" name="before_image" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp" class="hidden" required />
          <div id="before-preview" class="hidden mt-3">
            <div class="relative w-full aspect-video rounded-xl overflow-hidden border border-outline-variant bg-surface-container-low">
              <img id="before-preview-img" class="w-full h-full object-cover" />
              <span class="absolute top-2 left-2 px-2 py-0.5 bg-black/60 text-white text-[10px] font-bold rounded">BEFORE</span>
              <button type="button" onclick="clearBeforeImage()" class="absolute top-2 right-2 w-6 h-6 bg-black/60 text-white rounded-full flex items-center justify-center hover:bg-black/80 transition-colors">
                <span class="material-symbols-outlined text-sm">close</span>
              </button>
            </div>
          </div>
          @error('before_image')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror
        </div>
        <div>
          <label class="text-sm font-medium text-on-surface mb-1.5 block">After image *</label>
          <div id="after-upload-zone" class="border-2 border-dashed border-outline-variant rounded-xl p-6 text-center hover:border-primary transition-colors cursor-pointer">
            <span class="material-symbols-outlined text-3xl text-secondary">image</span>
            <p id="after-upload-text" class="text-sm text-secondary mt-2">Click to upload after image</p>
            <p class="text-xs text-secondary/70 mt-1">JPG, PNG or WebP. Max 10MB.</p>
          </div>
          <input type="file" id="after_image" name="after_image" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp" class="hidden" required />
          <div id="after-preview" class="hidden mt-3">
            <div class="relative w-full aspect-video rounded-xl overflow-hidden border border-outline-variant bg-surface-container-low">
              <img id="after-preview-img" class="w-full h-full object-cover" />
              <span class="absolute top-2 left-2 px-2 py-0.5 bg-green-600 text-white text-[10px] font-bold rounded">AFTER</span>
              <button type="button" onclick="clearAfterImage()" class="absolute top-2 right-2 w-6 h-6 bg-black/60 text-white rounded-full flex items-center justify-center hover:bg-black/80 transition-colors">
                <span class="material-symbols-outlined text-sm">close</span>
              </button>
            </div>
          </div>
          @error('after_image')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror
        </div>
      </div>

      <div>
        <label for="description" class="text-sm font-medium text-on-surface mb-1.5 block">Original complaint description *</label>
        <textarea id="description" name="description" rows="3"
          class="w-full px-4 py-3 border border-outline-variant rounded-xl text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none bg-white"
          placeholder="Short summary of the complaint that was raised." required>{{ old('description') }}</textarea>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label for="reported_by" class="text-sm font-medium text-on-surface mb-1.5 block">Reported by *</label>
          <input type="text" id="reported_by" name="reported_by" value="{{ old('reported_by') }}"
            class="w-full px-4 py-3 border border-outline-variant rounded-xl text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none bg-white"
            placeholder="Priya Sharma" required />
        </div>
        <div>
          <label for="reported_on" class="text-sm font-medium text-on-surface mb-1.5 block">Reported on *</label>
          <input type="date" id="reported_on" name="reported_on" value="{{ old('reported_on', date('Y-m-d')) }}"
            class="w-full px-4 py-3 border border-outline-variant rounded-xl text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none bg-white" required />
        </div>
      </div>

      <div>
        <label for="action_taken" class="text-sm font-medium text-on-surface mb-1.5 block">Action taken</label>
        <textarea id="action_taken" name="action_taken" rows="2"
          class="w-full px-4 py-3 border border-outline-variant rounded-xl text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none bg-white"
          placeholder="Recorded as the first entry in the public timeline.">{{ old('action_taken') }}</textarea>
      </div>

      <div>
        <label for="note" class="text-sm font-medium text-on-surface mb-1.5 block">Note <span class="text-on-surface-variant font-normal">— What was done to resolve it</span></label>
        <textarea id="note" name="note" rows="3"
          class="w-full px-4 py-3 border border-outline-variant rounded-xl text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none bg-white"
          placeholder="Describe what was done to resolve the complaint">{{ old('note') }}</textarea>
      </div>

      <div class="flex items-center gap-3 pt-4 border-t border-outline-variant">
        <button type="submit" class="px-6 py-3 bg-primary text-white font-semibold rounded-xl hover:bg-primary-container transition-colors shadow-sm flex items-center gap-2">
          <span class="material-symbols-outlined text-sm">check_circle</span> Publish Resolved Report
        </button>
        <a href="{{ route('admin.resolved.index') }}" class="px-6 py-3 border border-outline-variant text-secondary font-semibold rounded-xl hover:bg-surface-container transition-colors">Cancel</a>
      </div>
    </form>
  </div>
</main>

@push('scripts')
<script>
function setupImageUpload(inputId, zoneId, textId, previewId, imgId) {
  var input = document.getElementById(inputId);
  var zone = document.getElementById(zoneId);
  var text = document.getElementById(textId);
  var preview = document.getElementById(previewId);
  var img = document.getElementById(imgId);

  zone.addEventListener('click', function() { input.click(); });

  input.addEventListener('change', function(e) {
    var file = e.target.files[0];
    if (!file) return;
    text.textContent = file.name;
    var reader = new FileReader();
    reader.onload = function(ev) {
      img.src = ev.target.result;
      preview.classList.remove('hidden');
    };
    reader.readAsDataURL(file);
  });
}

function clearImage(inputId, previewId, textId, defaultText) {
  document.getElementById(inputId).value = '';
  document.getElementById(previewId).classList.add('hidden');
  document.getElementById(textId).textContent = defaultText;
}

function clearBeforeImage() {
  clearImage('before_image', 'before-preview', 'before-upload-text', 'Click to upload before image');
}
function clearAfterImage() {
  clearImage('after_image', 'after-preview', 'after-upload-text', 'Click to upload after image');
}

setupImageUpload('before_image', 'before-upload-zone', 'before-upload-text', 'before-preview', 'before-preview-img');
setupImageUpload('after_image', 'after-upload-zone', 'after-upload-text', 'after-preview', 'after-preview-img');
</script>
@endpush
@endsection
