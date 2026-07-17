<!DOCTYPE html>
<html class="light" lang="en">
<head>
<meta charset="utf-8" />
<meta content="width=device-width, initial-scale=1.0" name="viewport" />
<title>About | {{ \App\Utils\Options::get('site_name') ?? 'CIVICFIX' }}</title>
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
  <div class="max-w-[1280px] mx-auto px-6 text-center max-w-3xl">
    <span class="inline-block px-4 py-1.5 rounded-full bg-primary/10 text-primary text-sm font-semibold mb-6">About CIVICFIX</span>
    <h1 class="text-5xl md:text-6xl font-black text-on-surface mb-6 leading-[1.1] tracking-tight">Building cities that listen back.</h1>
    <p class="text-lg text-on-surface-variant leading-relaxed">CIVICFIX is a civic-tech platform that puts your local government in your pocket. We turn frustrating municipal complaints into trackable, transparent service requests — closing the loop between citizens and the agencies meant to serve them.</p>
  </div>
</section>
<section class="py-24 bg-white">
  <div class="max-w-[1280px] mx-auto px-6 grid md:grid-cols-3 gap-12">
    <div class="text-center">
      <h2 class="text-2xl font-bold text-on-surface mb-4">Our Mission</h2>
      <p class="text-on-surface-variant leading-relaxed">To make every civic issue trackable, every resolution measurable, and every municipality accountable to the citizens it serves.</p>
    </div>
    <div class="text-center">
      <h2 class="text-2xl font-bold text-on-surface mb-4">Our Vision</h2>
      <p class="text-on-surface-variant leading-relaxed">A future where reporting a pothole is as easy as ordering coffee — and just as quick to be resolved.</p>
    </div>
    <div class="text-center">
      <h2 class="text-2xl font-bold text-on-surface mb-4">Our Values</h2>
      <p class="text-on-surface-variant leading-relaxed">Transparency, accessibility, and impact. We exist for the citizen first, the system second.</p>
    </div>
  </div>
</section>
<section class="py-24 bg-primary text-white">
  <div class="max-w-[1280px] mx-auto px-6 text-center">
    <h2 class="text-3xl font-bold mb-4">Impact, by the numbers.</h2>
    <p class="text-white/80 mb-16">Since launching, CIVICFIX has powered measurable change.</p>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-12">
      <div><p class="text-5xl font-black mb-2">210K+</p><p class="text-sm text-white/80">Active citizens</p></div>
      <div><p class="text-5xl font-black mb-2">48K</p><p class="text-sm text-white/80">Issues resolved</p></div>
      <div><p class="text-5xl font-black mb-2">120</p><p class="text-sm text-white/80">Wards onboarded</p></div>
      <div><p class="text-5xl font-black mb-2">92%</p><p class="text-sm text-white/80">Resolution rate</p></div>
    </div>
  </div>
</section>
<section class="py-24 bg-surface-container-low">
  <div class="max-w-[1280px] mx-auto px-6">
    <div class="max-w-3xl mx-auto">
      <h2 class="text-3xl font-bold text-on-surface mb-8">A short story.</h2>
      <div class="space-y-6 text-on-surface-variant leading-relaxed">
        <p>CIVICFIX began in 2024 after a group of urban-tech researchers spent six months mapping how civic complaints actually move through Indian municipal systems. The finding was sobering: 60% of citizen complaints never reach the correct department, and 40% are silently closed without resolution.</p>
        <p>We built CIVICFIX to fix that — a single platform where citizens report, governments respond, and the public can watch the whole process unfold. No more lost paperwork. No more "we never received your complaint." Just visible, accountable civic action.</p>
        <p>Today, CIVICFIX partners with municipalities across multiple states to bring digital-first civic services to every doorstep.</p>
      </div>
    </div>
  </div>
</section>
</main>
@include('frontend.includes.footer')
</body>
</html>
