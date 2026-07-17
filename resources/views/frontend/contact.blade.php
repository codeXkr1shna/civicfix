<!DOCTYPE html>
<html class="light" lang="en">
<head>
<meta charset="utf-8" />
<meta content="width=device-width, initial-scale=1.0" name="viewport" />
<title>Contact | {{ \App\Utils\Options::get('site_name') ?? 'CIVICFIX' }}</title>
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
    <h1 class="text-5xl md:text-6xl font-black text-on-surface mb-6 leading-[1.1] tracking-tight">We'd love to hear from you.</h1>
    <p class="text-lg text-on-surface-variant">Questions, partnerships, press, or feedback — drop us a line.</p>
  </div>
</section>
<section class="py-24 bg-white">
  <div class="max-w-[1280px] mx-auto px-6 grid md:grid-cols-2 gap-16">
    <div>
      <form class="space-y-6">
        <div class="grid grid-cols-2 gap-4">
          <div><label class="text-sm font-medium text-on-surface mb-1.5 block">Full name</label><input type="text" class="w-full px-4 py-3 border border-outline-variant rounded-xl text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none bg-white" /></div>
          <div><label class="text-sm font-medium text-on-surface mb-1.5 block">Email</label><input type="email" class="w-full px-4 py-3 border border-outline-variant rounded-xl text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none bg-white" /></div>
        </div>
        <div><label class="text-sm font-medium text-on-surface mb-1.5 block">Subject</label><input type="text" class="w-full px-4 py-3 border border-outline-variant rounded-xl text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none bg-white" /></div>
        <div><label class="text-sm font-medium text-on-surface mb-1.5 block">Message</label><textarea rows="5" class="w-full px-4 py-3 border border-outline-variant rounded-xl text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none bg-white"></textarea></div>
        <button type="submit" class="px-8 py-3 bg-primary text-white font-semibold rounded-xl hover:bg-primary-container transition-colors shadow-sm">Send message</button>
      </form>
    </div>
    <div class="space-y-10">
      <div class="flex items-start gap-4">
        <div class="w-12 h-12 rounded-xl bg-primary-fixed/50 flex items-center justify-center flex-shrink-0"><span class="material-symbols-outlined text-primary">mail</span></div>
        <div><h4 class="font-bold text-on-surface mb-1">Email</h4><p class="text-on-surface-variant">hello@civicfix.app</p><p class="text-xs text-on-surface-variant">Response within 24 hours</p></div>
      </div>
      <div class="flex items-start gap-4">
        <div class="w-12 h-12 rounded-xl bg-primary-fixed/50 flex items-center justify-center flex-shrink-0"><span class="material-symbols-outlined text-primary">call</span></div>
        <div><h4 class="font-bold text-on-surface mb-1">Helpline</h4><p class="text-on-surface-variant">1800-CIVIC-99</p><p class="text-xs text-on-surface-variant">Mon–Sat, 9am–7pm IST</p></div>
      </div>
      <div class="flex items-start gap-4">
        <div class="w-12 h-12 rounded-xl bg-primary-fixed/50 flex items-center justify-center flex-shrink-0"><span class="material-symbols-outlined text-primary">business</span></div>
        <div><h4 class="font-bold text-on-surface mb-1">Office</h4><p class="text-on-surface-variant">Cyber Hub, Sector 21</p><p class="text-xs text-on-surface-variant">Gurugram, Haryana 122002</p></div>
      </div>
      <div class="flex items-start gap-4">
        <div class="w-12 h-12 rounded-xl bg-primary-fixed/50 flex items-center justify-center flex-shrink-0"><span class="material-symbols-outlined text-primary">newspaper</span></div>
        <div><h4 class="font-bold text-on-surface mb-1">Press</h4><p class="text-on-surface-variant">press@civicfix.app</p><p class="text-xs text-on-surface-variant">Media inquiries only</p></div>
      </div>
    </div>
  </div>
</section>
</main>
@include('frontend.includes.footer')
</body>
</html>
