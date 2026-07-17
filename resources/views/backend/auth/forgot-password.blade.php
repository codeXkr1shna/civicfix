<!DOCTYPE html>
<html class="light" lang="en">
<head>
<meta charset="utf-8" />
<meta content="width=device-width, initial-scale=1.0" name="viewport" />
<title>Forgot Password | {{ \App\Utils\Options::get('site_name') ?? 'CIVICFIX' }}</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
<script>
tailwind.config={darkMode:"class",theme:{extend:{colors:{primary:"#003f87","on-primary":"#ffffff","primary-container":"#0056b3","primary-fixed":"#d7e2ff",secondary:"#575f67",background:"#f7f9ff","on-background":"#181c20",surface:"#f7f9ff","on-surface":"#181c20","surface-variant":"#e0e3e8","on-surface-variant":"#424752","surface-container-low":"#f1f4f9","surface-container":"#ebeef3",outline:"#727784","outline-variant":"#c2c6d4",error:"#dc2626"},fontFamily:{sans:["Inter","sans-serif"]}}}}
</script>
<style>.material-symbols-outlined{font-variation-settings:'FILL' 0,'wght' 400,'GRAD' 0,'opsz' 24}body{font-family:'Inter',sans-serif;}</style>
</head>
<body class="min-h-screen flex">
<div class="hidden lg:flex lg:w-1/2 bg-primary text-white flex-col justify-between p-16 relative overflow-hidden">
  <div class="absolute inset-0 bg-gradient-to-br from-primary via-primary/90 to-primary/80"></div>
  <div class="relative z-10">
    <a href="{{ route('home') }}" class="text-3xl font-black tracking-tighter">CIVICFIX</a>
  </div>
  <div class="relative z-10">
    <h2 class="text-5xl font-black leading-[1.1] tracking-tight mb-8">Don't worry.<br>We'll help you<br>get back in.</h2>
    <p class="text-white/80 text-lg">Enter your email address and we'll send you a link to reset your password.</p>
    <div class="grid grid-cols-3 gap-8 mt-16">
      <div><p class="text-3xl font-black">48K</p><p class="text-sm text-white/70">Resolved</p></div>
      <div><p class="text-3xl font-black">92%</p><p class="text-sm text-white/70">Success</p></div>
      <div><p class="text-3xl font-black">&lt;72h</p><p class="text-sm text-white/70">Response</p></div>
    </div>
  </div>
  <div class="relative z-10 text-sm text-white/50">&copy; {{ date('Y') }} CIVICFIX</div>
</div>
<div class="w-full lg:w-1/2 min-h-screen flex flex-col justify-center px-6 py-12 lg:px-16 bg-white">
  <div class="lg:hidden text-center mb-10">
    <a href="{{ route('home') }}" class="text-3xl font-black tracking-tighter text-primary">CIVICFIX</a>
  </div>
  <div class="max-w-sm mx-auto w-full">
    <div class="mb-10">
      <a href="{{ route('login') }}" class="inline-flex items-center gap-1 text-sm text-primary hover:underline mb-6">
        <span class="material-symbols-outlined text-sm">arrow_back</span> Back to login
      </a>
      <h1 class="text-3xl font-bold text-on-surface mb-2">Forgot password?</h1>
      <p class="text-on-surface-variant">No worries. Enter your email and we'll send you a reset link.</p>
    </div>
    @if(session('error'))
      <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-4 text-sm">{{ session('error') }}</div>
    @endif
    @if(session('success'))
      <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-4 text-sm">{{ session('success') }}</div>
    @endif
    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
      @csrf
      <div>
        <label class="text-sm font-medium text-on-surface mb-1.5 block" for="email">Email address</label>
        <input class="w-full px-4 py-3 bg-white border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none" id="email" name="email" type="email" value="{{ old('email') }}" placeholder="your@email.com" required autofocus />
        @error('email')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror
      </div>
      <button type="submit" class="w-full bg-primary text-white py-3 px-6 rounded-xl font-semibold text-sm hover:bg-primary-container transition-all active:scale-[0.98] shadow-sm">Send Reset Link</button>
    </form>
    <p class="text-xs text-gray-500 mt-6 text-center">Remember your password? <a href="{{ route('login') }}" class="text-primary hover:underline font-medium">Log in</a></p>
  </div>
</div>
</body>
</html>
