
<!DOCTYPE html>
<html class="light" lang="en">
<head>
<meta charset="utf-8" />
<meta content="width=device-width, initial-scale=1.0" name="viewport" />
<title>My Profile - {{ \App\Utils\Options::get('site_name') ?? 'CIVICFIX' }}</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
<script>
tailwind.config={darkMode:"class",theme:{extend:{colors:{primary:"#003f87","on-primary":"#ffffff","primary-container":"#0056b3","primary-fixed":"#d7e2ff",secondary:"#575f67",background:"#f7f9ff","on-background":"#181c20",surface:"#f7f9ff","on-surface":"#181c20","surface-variant":"#e0e3e8","on-surface-variant":"#424752","surface-container-low":"#f1f4f9","surface-container":"#ebeef3",outline:"#727784","outline-variant":"#c2c6d4"},fontFamily:{sans:["Inter","sans-serif"]}}}}
</script>
<style>.material-symbols-outlined{font-variation-settings:'FILL' 0,'wght' 400,'GRAD' 0,'opsz' 24}body{font-family:'Inter',sans-serif;background-color:#f7f9ff}</style>
</head>
<body class="text-on-surface">
@include('frontend.includes.header')
<main class="pt-24 pb-16 px-6">
  <div class="max-w-2xl mx-auto">
    @if(session('success'))
    <div class="mb-6 px-4 py-3 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm rounded-lg">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-2xl border border-outline-variant shadow-sm overflow-hidden mb-6">
      <div class="bg-primary px-8 py-10 text-center">
        <div class="w-20 h-20 rounded-full bg-white/20 mx-auto flex items-center justify-center text-3xl font-black text-white mb-3">
          {{ substr($user->name, 0, 1) }}
        </div>
        <h1 class="text-2xl font-bold text-white">{{ $user->name }}</h1>
        <p class="text-white/70 text-sm mt-1">{{ $user->email }}</p>
      </div>
      <div class="p-8">
        <div class="grid grid-cols-1 gap-5">
          <div class="flex items-center justify-between py-3 border-b border-surface-variant">
            <span class="text-sm text-on-surface-variant">Member since</span>
            <span class="text-sm font-semibold text-on-surface">{{ $user->created_at ? $user->created_at->format('F d, Y') : 'N/A' }}</span>
          </div>
          <div class="flex items-center justify-between py-3 border-b border-surface-variant">
            <span class="text-sm text-on-surface-variant">Role</span>
            <span class="text-sm font-semibold text-on-surface capitalize">{{ $user->role }}</span>
          </div>
          <div class="flex items-center justify-between py-3 border-b border-surface-variant">
            <span class="text-sm text-on-surface-variant">Verification Status</span>
            @if($user->is_verified)
            <span class="inline-flex items-center gap-1 px-3 py-1 bg-primary-fixed text-primary text-xs font-semibold rounded-full">
              <span class="material-symbols-outlined text-sm" style="font-size:14px">verified</span>
              Verified Citizen
            </span>
            @else
            <span class="inline-flex items-center gap-1 px-3 py-1 bg-amber-100 text-amber-700 text-xs font-semibold rounded-full">
              Pending Verification
            </span>
            @endif
          </div>
          <div class="flex items-center justify-between py-3">
            <span class="text-sm text-on-surface-variant">Account Status</span>
            @if($user->is_active)
            <span class="inline-flex items-center gap-1 px-3 py-1 bg-emerald-100 text-emerald-700 text-xs font-semibold rounded-full">
              <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>
              Active
            </span>
            @else
            <span class="inline-flex items-center gap-1 px-3 py-1 bg-red-100 text-red-700 text-xs font-semibold rounded-full">
              Inactive
            </span>
            @endif
          </div>
        </div>
      </div>
    </div>

    <div class="bg-white rounded-2xl border border-outline-variant shadow-sm overflow-hidden mb-6">
      <div class="px-8 py-5 border-b border-surface-variant">
        <h2 class="text-lg font-bold text-on-surface">Edit Profile</h2>
      </div>
      <div class="p-8 space-y-6">
        <div>
          <label class="block text-sm font-medium text-on-surface mb-2">Full Name</label>
          <form action="{{ route('profile.update-name') }}" method="POST" class="flex gap-3">
            @csrf
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="flex-1 px-4 py-2.5 border border-outline-variant rounded-lg text-sm focus:outline-none focus:border-primary transition-colors" />
            <button type="submit" class="px-5 py-2.5 bg-primary text-white text-sm font-semibold rounded-lg hover:bg-primary-container transition-colors">Save</button>
          </form>
          @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
          <label class="block text-sm font-medium text-on-surface mb-2">Email Address</label>
          <form action="{{ route('profile.update-email') }}" method="POST" class="flex gap-3">
            @csrf
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="flex-1 px-4 py-2.5 border border-outline-variant rounded-lg text-sm focus:outline-none focus:border-primary transition-colors" />
            <button type="submit" class="px-5 py-2.5 bg-primary text-white text-sm font-semibold rounded-lg hover:bg-primary-container transition-colors">Save</button>
          </form>
          @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
      </div>
    </div>

    @if(!$user->is_verified)
    <div class="bg-white rounded-2xl border border-outline-variant shadow-sm overflow-hidden mb-6">
      <div class="px-8 py-5 border-b border-surface-variant">
        <h2 class="text-lg font-bold text-on-surface">Identity Verification</h2>
      </div>
      <div class="p-8">
        <p class="text-sm text-on-surface-variant mb-4">Upload a clear photo or scan of your official document (Citizenship, Passport, or Driver's License) to get verified as a citizen of Nepal.</p>

        @if($user->verification_document)
        <div class="mb-4 p-4 bg-primary-fixed border border-primary/20 rounded-xl">
          <div class="flex items-center gap-3">
            <span class="material-symbols-outlined text-primary">description</span>
            <div class="flex-1">
              <p class="text-sm font-medium text-primary">Document submitted</p>
              <p class="text-xs text-primary/70">Your document is under review. You'll be notified once verified.</p>
            </div>
            <a href="{{ asset('storage/' . $user->verification_document) }}" target="_blank" class="px-3 py-1.5 text-xs font-semibold text-primary bg-white border border-outline-variant rounded-lg hover:bg-primary-fixed transition-colors">View</a>
          </div>
        </div>
        @endif

        <form action="{{ route('profile.upload-document') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="border-2 border-dashed border-outline-variant rounded-xl p-6 text-center hover:border-primary transition-colors cursor-pointer" onclick="document.getElementById('doc-input').click()">
            <span class="material-symbols-outlined text-3xl text-on-surface-variant mb-2">cloud_upload</span>
            <p class="text-sm text-on-surface-variant font-medium">Click to upload your document</p>
            <p class="text-xs text-on-surface-variant/60 mt-1">JPG, PNG or PDF (max 5MB)</p>
            <input id="doc-input" name="verification_document" type="file" accept="image/jpeg,image/png,image/jpg,application/pdf" class="hidden" onchange="this.form.submit()" />
          </div>
          @error('verification_document')
          <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
          @enderror
        </form>

        <div class="mt-4 flex items-start gap-2 p-3 bg-amber-50 rounded-xl">
          <span class="material-symbols-outlined text-amber-600 text-sm" style="font-size:18px">info</span>
          <p class="text-xs text-amber-700">Your document will only be used for verification purposes and will not be shared publicly.</p>
        </div>
      </div>
    </div>
    @endif

    <div class="bg-white rounded-2xl border border-outline-variant shadow-sm overflow-hidden mb-6">
      <div class="px-8 py-5 border-b border-surface-variant">
        <h2 class="text-lg font-bold text-on-surface">Change Password</h2>
      </div>
      <div class="p-8">
        @if($errors->has('current_password'))
        <div class="mb-4 px-4 py-3 bg-red-50 border border-red-200 text-red-700 text-sm rounded-lg">{{ $errors->first('current_password') }}</div>
        @endif
        <form action="{{ route('profile.change-password') }}" method="POST">
          @csrf
          <div class="space-y-4">
            <div>
              <label class="block text-sm font-medium text-on-surface mb-2">Current Password</label>
              <input type="password" name="current_password" required class="w-full px-4 py-2.5 border border-outline-variant rounded-lg text-sm focus:outline-none focus:border-primary transition-colors" />
            </div>
            <div>
              <label class="block text-sm font-medium text-on-surface mb-2">New Password</label>
              <input type="password" name="new_password" required class="w-full px-4 py-2.5 border border-outline-variant rounded-lg text-sm focus:outline-none focus:border-primary transition-colors" />
            </div>
            <div>
              <label class="block text-sm font-medium text-on-surface mb-2">Confirm New Password</label>
              <input type="password" name="new_password_confirmation" required class="w-full px-4 py-2.5 border border-outline-variant rounded-lg text-sm focus:outline-none focus:border-primary transition-colors" />
            </div>
            <button type="submit" class="px-5 py-2.5 bg-primary text-white text-sm font-semibold rounded-lg hover:bg-primary-container transition-colors">Change Password</button>
          </div>
          @error('new_password') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror
        </form>
      </div>
    </div>

    <div class="bg-white rounded-2xl border border-outline-variant shadow-sm overflow-hidden">
      <div class="px-8 py-5 border-b border-surface-variant">
        <h2 class="text-lg font-bold text-on-surface">Account</h2>
      </div>
      <div class="p-8">
        <form action="{{ route('profile.logout') }}" method="POST">
          @csrf
          <button type="submit" class="px-5 py-2.5 bg-red-500 text-white text-sm font-semibold rounded-lg hover:bg-red-600 transition-colors flex items-center gap-2">
            <span class="material-symbols-outlined text-sm">logout</span>
            Logout
          </button>
        </form>
      </div>
    </div>
  </div>
</main>

@include('frontend.includes.footer')
</body>
</html>
