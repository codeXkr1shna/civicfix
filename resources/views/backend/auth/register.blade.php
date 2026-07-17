<!DOCTYPE html>
<html class="light" lang="en">
<head>
<meta charset="utf-8" />
<meta content="width=device-width, initial-scale=1.0" name="viewport" />
<title>Register | {{ \App\Utils\Options::get('site_name') ?? 'CIVICFIX' }}</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
<script>
tailwind.config={darkMode:"class",theme:{extend:{colors:{primary:"#003f87","on-primary":"#ffffff","primary-container":"#0056b3","primary-fixed":"#d7e2ff",secondary:"#575f67",background:"#f7f9ff","on-background":"#181c20",surface:"#f7f9ff","on-surface":"#181c20","surface-variant":"#e0e3e8","on-surface-variant":"#424752","surface-container-low":"#f1f4f9","surface-container":"#ebeef3",outline:"#727784","outline-variant":"#c2c6d4",error:"#dc2626"},fontFamily:{sans:["Inter","sans-serif"]}}}}
</script>
<style>.material-symbols-outlined{font-variation-settings:'FILL' 0,'wght' 400,'GRAD' 0,'opsz' 24}body{font-family:'Inter',sans-serif;}</style>
</head>
<body class="min-h-screen flex">
{{-- Left Panel --}}
<div class="hidden lg:flex lg:w-1/2 bg-primary text-white flex-col justify-between p-16 relative overflow-hidden">
  <div class="absolute inset-0 bg-gradient-to-br from-primary via-primary/90 to-primary/80"></div>
  <div class="relative z-10">
    <a href="{{ route('home') }}" class="text-3xl font-black tracking-tighter">CIVICFIX</a>
  </div>
  <div class="relative z-10">
    <h2 class="text-5xl font-black leading-[1.1] tracking-tight mb-8">Your voice.<br>Your city.<br>Real change.</h2>
    <p class="text-white/80 text-lg">Join over 210,000 citizens making municipal accountability the new normal.</p>
    <div class="grid grid-cols-3 gap-8 mt-16">
      <div><p class="text-3xl font-black">48K</p><p class="text-sm text-white/70">Resolved</p></div>
      <div><p class="text-3xl font-black">92%</p><p class="text-sm text-white/70">Success</p></div>
      <div><p class="text-3xl font-black">&lt;72h</p><p class="text-sm text-white/70">Response</p></div>
    </div>
  </div>
  <div class="relative z-10 text-sm text-white/50">© {{ date('Y') }} CIVICFIX</div>
</div>
{{-- Right Panel --}}
<div class="w-full lg:w-1/2 min-h-screen flex flex-col justify-center px-6 py-12 lg:px-16 bg-white">
  <div class="lg:hidden text-center mb-10">
    <a href="{{ route('home') }}" class="text-3xl font-black tracking-tighter text-primary">CIVICFIX</a>
  </div>
  <div class="max-w-sm mx-auto w-full">
    <div class="flex gap-4 mb-10 border-b border-gray-200 pb-4">
      <a href="{{ route('login') }}" class="text-gray-400 font-medium text-lg">Log in</a>
      <a href="{{ route('register') }}" class="text-primary font-bold text-lg border-b-2 border-primary pb-4 -mb-4">Register</a>
    </div>
    <h1 class="text-3xl font-bold text-on-surface mb-2">Create your account</h1>
    <p class="text-on-surface-variant mb-8">Start reporting issues in seconds.</p>
    @if(session('error'))
      <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-4 text-sm">{{ session('error') }}</div>
    @endif
    <form method="POST" action="{{ route('register.submit') }}" class="space-y-5">
      @csrf
      <div>
        <label class="text-sm font-medium text-on-surface mb-1.5 block" for="full_name">Full name</label>
        <input class="w-full px-4 py-3 bg-white border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none" id="full_name" name="full_name" type="text" placeholder="John Doe" />
      </div>
      <div>
        <label class="text-sm font-medium text-on-surface mb-1.5 block" for="email">Email</label>
        <input class="w-full px-4 py-3 bg-white border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none" id="email" name="email" type="email" value="{{ old('email') }}" placeholder="your@email.com" />
        @error('email')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror
      </div>
      <div>
        <label class="text-sm font-medium text-on-surface mb-1.5 block" for="password">Password</label>
        <input class="w-full px-4 py-3 bg-white border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none" id="password" name="password" type="password" placeholder="Create a password" />
        @error('password')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror
      </div>
      <button type="submit" class="w-full bg-primary text-white py-3 px-6 rounded-xl font-semibold text-sm hover:bg-primary-container transition-all active:scale-[0.98] shadow-sm">Create account</button>
    </form>
    <p class="text-xs text-gray-500 mt-6 text-center">By continuing you agree to our <a href="#" class="text-primary hover:underline">Terms</a> and <a href="#" class="text-primary hover:underline">Privacy Policy</a>.</p>
  </div>
</div>
</body>
</html>
