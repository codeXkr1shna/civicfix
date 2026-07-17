<!DOCTYPE html>
<html class="light" lang="en">
<head>
<meta charset="utf-8" />
<meta content="width=device-width, initial-scale=1.0" name="viewport" />
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Dashboard | {{ \App\Utils\Options::get('site_name') ?? 'CIVICFIX' }}</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
tailwind.config={darkMode:"class",theme:{extend:{colors:{primary:"#003f87","on-primary":"#ffffff","primary-container":"#0056b3","primary-fixed":"#d7e2ff",secondary:"#575f67",background:"#f7f9ff","on-background":"#181c20",surface:"#f7f9ff","on-surface":"#181c20","surface-variant":"#e0e3e8","on-surface-variant":"#424752","surface-container-low":"#f1f4f9","surface-container":"#ebeef3",outline:"#727784","outline-variant":"#c2c6d4"},fontFamily:{sans:["Inter","sans-serif"]}}}}
</script>
<style>.material-symbols-outlined{font-variation-settings:'FILL' 0,'wght' 400,'GRAD' 0,'opsz' 24}.fill-icon{font-variation-settings:'FILL' 1,'wght' 400,'GRAD' 0,'opsz' 24}body{font-family:'Inter',sans-serif;background-color:#f7f9ff}#report-map{height:250px;border-radius:12px;border:1px solid #c2c6d4;z-index:0}</style>
</head>
<body class="text-on-surface">
@include('frontend.includes.header')
<main class="pt-16">
<div class="max-w-[1280px] mx-auto px-6 py-12">
  <div class="flex items-center justify-between mb-8">
    <div>
      <h2 class="text-3xl font-bold text-on-surface">Welcome back, {{ Auth::user()->name }} 👋</h2>
      <p class="text-on-surface-variant mt-1">Track your reports, file new ones, and stay updated with your ward.</p>
    </div>
    <div class="flex items-center gap-3"></div>
  </div>
  {{-- Stats --}}
  <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-xl border border-outline-variant p-5"><p class="text-sm text-on-surface-variant mb-1">Total Reports</p><p id="stat-total" class="text-3xl font-black text-on-surface">0</p></div>
    <div class="bg-white rounded-xl border border-outline-variant p-5"><p class="text-sm text-on-surface-variant mb-1">Pending</p><p id="stat-pending" class="text-3xl font-black text-amber-600">0</p></div>
    <div class="bg-white rounded-xl border border-outline-variant p-5"><p class="text-sm text-on-surface-variant mb-1">In Progress</p><p id="stat-in-progress" class="text-3xl font-black text-blue-600">0</p></div>
    <div class="bg-white rounded-xl border border-outline-variant p-5"><p class="text-sm text-on-surface-variant mb-1">Resolved</p><p id="stat-resolved" class="text-3xl font-black text-green-600">0</p></div>
  </div>
  {{-- Tabs --}}
  <div class="flex gap-1 mb-8 bg-surface-container rounded-lg p-1 w-fit border border-outline-variant">
    <button class="tab-btn px-5 py-2.5 rounded-md text-sm font-semibold bg-primary text-on-primary transition-all" data-tab="overview">Overview</button>
    <button class="tab-btn px-5 py-2.5 rounded-md text-sm font-semibold text-secondary hover:text-on-surface transition-all" data-tab="complaints">My Complaints</button>
    <button class="tab-btn px-5 py-2.5 rounded-md text-sm font-semibold text-secondary hover:text-on-surface transition-all" data-tab="report">Report Issue</button>
  </div>
  {{-- Overview --}}
  <div id="tab-overview" class="tab-content">
    <div class="grid md:grid-cols-3 gap-8">
      <div class="md:col-span-2">
        <h3 class="font-bold text-on-surface mb-4">Recent activity</h3>
        <div id="overview-list" class="space-y-4">
          <div class="text-center py-8 text-on-surface-variant text-sm">Loading reports...</div>
        </div>
      </div>
      <div class="space-y-6">
        <div class="bg-white rounded-xl border border-outline-variant p-6 text-center">
          <div class="w-14 h-14 rounded-full bg-green-100 flex items-center justify-center mx-auto mb-4"><span class="material-symbols-outlined text-green-700 text-2xl fill-icon">check_circle</span></div>
          <p id="my-resolved-count" class="text-3xl font-black text-primary">0</p>
          <p class="text-sm text-on-surface-variant mb-4">fixes contributed by you</p>
          <button onclick="switchTab('report')" class="inline-flex items-center gap-1 text-primary font-semibold text-sm hover:underline cursor-pointer">Report another <span class="material-symbols-outlined text-sm">arrow_forward</span></button>
        </div>
        <div class="bg-gradient-to-br from-primary/5 to-primary/10 rounded-xl border border-primary/20 p-6">
          <div class="flex items-center gap-2 mb-3"><span class="material-symbols-outlined text-primary text-sm">lightbulb</span><span class="text-sm font-bold text-primary">Tip of the day</span></div>
          <p class="text-sm text-on-surface-variant leading-relaxed">Adding a clear photo with your report increases resolution speed by an average of <strong class="text-on-surface">42%</strong>.</p>
        </div>
      </div>
    </div>
  </div>
  {{-- My Complaints --}}
  <div id="tab-complaints" class="tab-content hidden">
    <div class="bg-white rounded-xl border border-outline-variant overflow-hidden shadow-sm">
      <div class="p-6 border-b border-outline-variant flex items-center justify-between">
        <h3 class="font-bold text-on-surface">All Complaints</h3>
        <button class="px-4 py-2 border border-outline-variant rounded-lg text-sm font-medium text-on-surface-variant hover:bg-surface-container transition-colors flex items-center gap-1"><span class="material-symbols-outlined text-sm">filter_list</span> Filter</button>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-left">
          <thead><tr class="bg-surface-container-low">
            <th class="px-6 py-4 text-xs font-semibold text-on-surface-variant uppercase tracking-wider">ID</th>
            <th class="px-6 py-4 text-xs font-semibold text-on-surface-variant uppercase tracking-wider">Subject</th>
            <th class="px-6 py-4 text-xs font-semibold text-on-surface-variant uppercase tracking-wider">Category</th>
            <th class="px-6 py-4 text-xs font-semibold text-on-surface-variant uppercase tracking-wider">Date</th>
            <th class="px-6 py-4 text-xs font-semibold text-on-surface-variant uppercase tracking-wider">Status</th>
          </tr></thead>
          <tbody id="my-complaints-body" class="divide-y divide-outline-variant">
          </tbody>
        </table>
      </div>
    </div>
  </div>
  {{-- Report Issue --}}
  <div id="tab-report" class="tab-content hidden">
    <div class="bg-white rounded-xl border border-outline-variant p-8 shadow-sm">
      <h3 class="text-xl font-bold text-on-surface mb-6">Submit a New Report</h3>
      <div id="report-error" class="hidden mb-4 p-4 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700"></div>
      <div id="report-success" class="hidden mb-4 p-4 bg-green-50 border border-green-200 rounded-xl text-sm text-green-700"></div>
      <form id="report-form" class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @csrf
        <div class="md:col-span-2"><label class="text-sm font-medium text-on-surface mb-1.5 block">Title</label><input name="title" type="text" class="w-full px-4 py-3 border border-outline-variant rounded-xl text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none bg-white" placeholder="Brief description of the issue" required /></div>
        <div class="md:col-span-2"><label class="text-sm font-medium text-on-surface mb-1.5 block">Description</label><textarea name="description" rows="4" class="w-full px-4 py-3 border border-outline-variant rounded-xl text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none bg-white" placeholder="Provide detailed information..." required></textarea></div>
        <div><label class="text-sm font-medium text-on-surface mb-1.5 block">Category</label>
          <select name="category" class="w-full px-4 py-3 border border-outline-variant rounded-xl text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none bg-white" required>
            <option value="">Select category...</option><option>Roads</option><option>Water</option><option>Electricity</option><option>Garbage</option><option>Drainage</option><option>Parks</option><option>Traffic</option><option>Public Safety</option><option>Other</option>
          </select>
        </div>
        <div><label class="text-sm font-medium text-on-surface mb-1.5 block">Location</label><input name="location_name" id="location-name" type="text" class="w-full px-4 py-3 border border-outline-variant rounded-xl text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none bg-white" placeholder="Address or landmark" required />
          <input name="latitude" id="report-lat" type="hidden" value="" />
          <input name="longitude" id="report-lng" type="hidden" value="" />
        </div>
        <div class="md:col-span-2"><label class="text-sm font-medium text-on-surface mb-1.5 block">Drop a pin on the map</label><div id="report-map"></div></div>
        <div class="md:col-span-2"><label class="text-sm font-medium text-on-surface mb-1.5 block">Upload Photos (up to 10)</label>
          <div id="upload-zone" class="border-2 border-dashed border-outline-variant rounded-xl p-8 text-center hover:border-primary transition-colors cursor-pointer">
            <span class="material-symbols-outlined text-3xl text-secondary">photo_camera</span>
            <p id="upload-text" class="text-sm text-secondary mt-2">Click to upload or drag and drop</p>
            <p class="text-xs text-secondary/70 mt-1">Max 10MB each, JPG/PNG/WebP. Up to 10 images.</p>
            <div id="upload-previews" class="hidden mt-4 grid grid-cols-3 md:grid-cols-5 gap-3"></div>
          </div>
          <input name="images[]" id="file-input" type="file" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp" multiple class="hidden" />
        </div>
        <div class="md:col-span-2 flex gap-3">
          <button id="submit-btn" type="submit" class="px-6 py-3 bg-primary text-white font-semibold rounded-xl hover:bg-primary-container transition-colors shadow-sm flex items-center gap-2"><span class="material-symbols-outlined text-sm">send</span> Submit Report</button>
          <button type="reset" class="px-6 py-3 border border-outline-variant text-secondary font-semibold rounded-xl hover:bg-surface-container transition-colors" onclick="resetReportForm()">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>
</main>

<div id="modal-overlay" class="hidden fixed inset-0 bg-black/40 z-50 transition-opacity"></div>
<div id="report-modal" class="hidden fixed inset-0 z-50 items-center justify-center p-4">
  <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
    <div class="flex items-center justify-between p-6 border-b border-outline-variant">
      <h3 class="font-bold text-lg text-on-surface">Report Details</h3>
      <button onclick="closeReportModal()" class="p-2 text-on-surface-variant hover:text-on-surface transition-colors"><span class="material-symbols-outlined">close</span></button>
    </div>
    <div id="modal-body" class="p-6"></div>
  </div>
</div>

<script>
function openReportDetail(id) {
  var modal = document.getElementById('report-modal');
  var overlay = document.getElementById('modal-overlay');
  var body = document.getElementById('modal-body');
  body.innerHTML = '<div class="text-center py-8 text-on-surface-variant"><span class="material-symbols-outlined animate-spin inline-block">hourglass_top</span> Loading...</div>';
  modal.classList.remove('hidden');
  modal.classList.add('flex');
  overlay.classList.remove('hidden');
  document.body.style.overflow = 'hidden';
  fetch('{{ url('/reports') }}/' + id)
    .then(function(r) { return r.json(); })
    .then(function(r) {
      var imagesHtml = '';
      if (r.images && r.images.length > 0) {
        imagesHtml = '<div class="grid grid-cols-2 md:grid-cols-3 gap-3 mb-6">';
        r.images.forEach(function(img) {
          imagesHtml += '<div class="rounded-xl overflow-hidden aspect-video bg-surface-container"><img src="' + img + '" alt="Report image" class="w-full h-full object-cover" /></div>';
        });
        imagesHtml += '</div>';
      }
      body.innerHTML =
        '<div class="flex items-start justify-between mb-6">' +
          '<div>' +
            '<span class="text-xs font-bold text-primary">#' + r.complaint_id + '</span>' +
            '<h3 class="text-xl font-bold text-on-surface mt-1">' + escapeHtml(r.title) + '</h3>' +
          '</div>' +
          '<span class="px-3 py-1 text-xs font-bold rounded-full flex-shrink-0 ' + r.status_class + '">' + r.status_label + '</span>' +
        '</div>' +
        imagesHtml +
        '<div class="grid grid-cols-2 gap-4 mb-4 text-sm">' +
          '<div><span class="text-on-surface-variant">Category</span><p class="font-semibold text-on-surface">' + r.category + '</p></div>' +
          '<div><span class="text-on-surface-variant">Date</span><p class="font-semibold text-on-surface">' + r.created_at_human + '</p></div>' +
          '<div class="md:col-span-2"><span class="text-on-surface-variant">Location</span><p class="font-semibold text-on-surface">' + escapeHtml(r.location_name) + '</p></div>' +
        '</div>' +
        '<div class="mb-4"><span class="text-sm text-on-surface-variant">Description</span><p class="text-sm text-on-surface mt-1 leading-relaxed">' + escapeHtml(r.description) + '</p></div>';
    })
    .catch(function() {
      body.innerHTML = '<div class="text-center py-8 text-red-500 text-sm">Failed to load report details.</div>';
    });
}
function closeReportModal() {
  document.getElementById('report-modal').classList.add('hidden');
  document.getElementById('report-modal').classList.remove('flex');
  document.getElementById('modal-overlay').classList.add('hidden');
  document.body.style.overflow = '';
}
document.addEventListener('click', function(e) {
  if (e.target.id === 'modal-overlay') closeReportModal();
});
function switchTab(tab) {
  document.querySelectorAll('.tab-btn').forEach(b => { b.classList.remove('bg-primary','text-on-primary'); b.classList.add('text-secondary'); });
  document.querySelectorAll('.tab-content').forEach(t => t.classList.add('hidden'));
  const btn = document.querySelector(`.tab-btn[data-tab="${tab}"]`);
  if (btn) { btn.classList.remove('text-secondary'); btn.classList.add('bg-primary','text-on-primary'); }
  const el = document.getElementById('tab-'+tab);
  if (el) el.classList.remove('hidden');
  if (tab === 'report' && !window.reportMapInitialized) {
    setTimeout(initReportMap, 100);
  }
}
document.querySelectorAll('.tab-btn').forEach(btn => {
  btn.addEventListener('click', function(){ switchTab(this.dataset.tab); });
});
const urlParams = new URLSearchParams(window.location.search);
if (urlParams.get('tab')) switchTab(urlParams.get('tab'));

var reportMarker = null;
var reportMap = null;

function reverseGeocode(lat, lng) {
  var url = 'https://nominatim.openstreetmap.org/reverse?format=json&lat=' + lat + '&lon=' + lng + '&addressdetails=1';
  fetch(url, { headers: { 'Accept-Language': 'en' } })
    .then(function(r) { return r.json(); })
    .then(function(data) {
      if (data && data.display_name) {
        var parts = data.display_name.split(',');
        var shortened = parts.slice(0, 4).join(',');
        document.getElementById('location-name').value = shortened;
      }
    })
    .catch(function() {});
}

function initReportMap() {
  if (window.reportMapInitialized) return;
  window.reportMapInitialized = true;
  reportMap = L.map('report-map', { zoomControl: false }).setView([27.0205, 84.8772], 15);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; OpenStreetMap'
  }).addTo(reportMap);
  L.control.zoom({ position: 'bottomright' }).addTo(reportMap);
  setTimeout(function(){ reportMap.invalidateSize(); }, 200);
  reportMap.on('click', function(e) {
    if (reportMarker) reportMap.removeLayer(reportMarker);
    reportMarker = L.marker(e.latlng, { draggable: true }).addTo(reportMap);
    document.getElementById('report-lat').value = e.latlng.lat.toFixed(6);
    document.getElementById('report-lng').value = e.latlng.lng.toFixed(6);
    reverseGeocode(e.latlng.lat, e.latlng.lng);
    reportMarker.on('dragend', function() {
      var pos = reportMarker.getLatLng();
      document.getElementById('report-lat').value = pos.lat.toFixed(6);
      document.getElementById('report-lng').value = pos.lng.toFixed(6);
      reverseGeocode(pos.lat, pos.lng);
    });
  });
}

// Image upload - multiple
document.getElementById('upload-zone').addEventListener('click', function() {
  document.getElementById('file-input').click();
});
document.getElementById('file-input').addEventListener('change', function(e) {
  var files = Array.from(e.target.files).slice(0, 10);
  var container = document.getElementById('upload-previews');
  container.innerHTML = '';
  if (files.length === 0) return;
  container.classList.remove('hidden');
  document.getElementById('upload-text').textContent = files.length + ' image(s) selected';
  files.forEach(function(file) {
    var reader = new FileReader();
    reader.onload = function(ev) {
      var div = document.createElement('div');
      div.className = 'relative';
      div.innerHTML = '<img src="' + ev.target.result + '" class="w-full h-24 object-cover rounded-lg border border-outline-variant" />';
      container.appendChild(div);
    };
    reader.readAsDataURL(file);
  });
});

// Form submission
document.getElementById('report-form').addEventListener('submit', function(e) {
  e.preventDefault();
  var btn = document.getElementById('submit-btn');
  btn.disabled = true;
  btn.innerHTML = '<span class="material-symbols-outlined text-sm">hourglass_top</span> Submitting...';
  document.getElementById('report-error').classList.add('hidden');
  document.getElementById('report-success').classList.add('hidden');
  var formData = new FormData(this);
  fetch('{{ route('reports.store') }}', {
    method: 'POST',
    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
    body: formData
  })
  .then(function(r) { return r.json(); })
  .then(function(data) {
    btn.disabled = false;
    btn.innerHTML = '<span class="material-symbols-outlined text-sm">send</span> Submit Report';
    if (data.success) {
      document.getElementById('report-success').textContent = data.message;
      document.getElementById('report-success').classList.remove('hidden');
      document.getElementById('report-form').reset();
      document.getElementById('upload-previews').classList.add('hidden');
      document.getElementById('upload-previews').innerHTML = '';
      document.getElementById('upload-text').textContent = 'Click to upload or drag and drop';
      if (reportMarker) { reportMap.removeLayer(reportMarker); reportMarker = null; }
      document.getElementById('report-lat').value = '';
      document.getElementById('report-lng').value = '';
      loadData();
      setTimeout(function() { switchTab('complaints'); }, 1500);
    } else {
      document.getElementById('report-error').textContent = data.message || 'Failed to submit report.';
      document.getElementById('report-error').classList.remove('hidden');
    }
  })
  .catch(function() {
    btn.disabled = false;
    btn.innerHTML = '<span class="material-symbols-outlined text-sm">send</span> Submit Report';
    document.getElementById('report-error').textContent = 'Network error. Please try again.';
    document.getElementById('report-error').classList.remove('hidden');
  });
});

function resetReportForm() {
  document.getElementById('report-form').reset();
  document.getElementById('upload-previews').classList.add('hidden');
  document.getElementById('upload-previews').innerHTML = '';
  document.getElementById('upload-text').textContent = 'Click to upload or drag and drop';
  if (reportMarker) { reportMap.removeLayer(reportMarker); reportMarker = null; }
  document.getElementById('report-lat').value = '';
  document.getElementById('report-lng').value = '';
  document.getElementById('report-error').classList.add('hidden');
  document.getElementById('report-success').classList.add('hidden');
}

// Data loading
function loadData() {
  loadStats();
  loadOverview();
  loadMyComplaints();
}

function loadStats() {
  fetch('{{ route('reports.stats') }}')
    .then(function(r) { return r.json(); })
    .then(function(data) {
      document.getElementById('stat-total').textContent = data.total;
      document.getElementById('stat-pending').textContent = data.pending;
      document.getElementById('stat-in-progress').textContent = data.in_progress;
      document.getElementById('stat-resolved').textContent = data.resolved;
      document.getElementById('my-resolved-count').textContent = data.my_resolved;
    });
}

function loadOverview() {
  var container = document.getElementById('overview-list');
  fetch('{{ route('reports.all') }}')
    .then(function(r) { return r.json(); })
    .then(function(reports) {
      if (reports.length === 0) {
        container.innerHTML = '<div class="text-center py-8 text-on-surface-variant text-sm">No reports yet. Be the first to report an issue!</div>';
        return;
      }
      var html = '';
      reports.forEach(function(r) {
        var thumbHtml = '';
        if (r.images && r.images.length > 0) {
          thumbHtml = '<div class="w-14 h-14 rounded-lg overflow-hidden flex-shrink-0 bg-surface-container"><img src="' + r.images[0] + '" class="w-full h-full object-cover" /></div>';
        } else {
          thumbHtml = '<div class="w-14 h-14 rounded-lg ' + r.category_color + ' flex items-center justify-center flex-shrink-0"><span class="material-symbols-outlined text-sm">' + r.category_icon + '</span></div>';
        }
        html += '<div onclick="openReportDetail(' + r.id + ')" class="cursor-pointer bg-white rounded-xl border border-outline-variant p-5 flex items-center justify-between hover:shadow-md hover:border-primary/30 transition-all">' +
          '<div class="flex items-center gap-4">' +
          thumbHtml +
          '<div><p class="font-semibold text-on-surface">' + escapeHtml(r.title) + '</p><p class="text-xs text-on-surface-variant">' + r.complaint_id + ' · ' + r.created_at + '</p></div>' +
          '</div>' +
          '<span class="px-2.5 py-1 ' + r.status_class + ' text-xs font-bold rounded-full">' + r.status_label + '</span>' +
          '</div>';
      });
      container.innerHTML = html;
    })
    .catch(function() {
      container.innerHTML = '<div class="text-center py-8 text-red-500 text-sm">Failed to load reports.</div>';
    });
}

function loadMyComplaints() {
  var tbody = document.getElementById('my-complaints-body');
  fetch('{{ route('reports.my') }}')
    .then(function(r) { return r.json(); })
    .then(function(reports) {
      if (reports.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5" class="px-6 py-8 text-center text-on-surface-variant text-sm">You haven\'t submitted any reports yet.</td></tr>';
        return;
      }
      var html = '';
      reports.forEach(function(r) {
        var thumbHtml = '';
        if (r.images && r.images.length > 0) {
          thumbHtml = '<div class="w-10 h-10 rounded-lg overflow-hidden flex-shrink-0 bg-surface-container"><img src="' + r.images[0] + '" class="w-full h-full object-cover" /></div>';
        }
        html += '<tr onclick="openReportDetail(' + r.id + ')" class="cursor-pointer hover:bg-slate-50 transition-colors">' +
          '<td class="px-6 py-4 text-sm font-medium text-primary">#' + r.complaint_id + '</td>' +
          '<td class="px-6 py-4"><div class="flex items-center gap-3">' + (thumbHtml || '') + '<div><div class="font-semibold text-on-surface">' + escapeHtml(r.title) + '</div><div class="text-xs text-on-surface-variant">' + escapeHtml(r.location_name) + '</div></div></div></td>' +
          '<td class="px-6 py-4"><span class="px-2 py-1 bg-gray-100 text-gray-700 text-[10px] font-bold rounded uppercase">' + r.category + '</span></td>' +
          '<td class="px-6 py-4 text-sm text-on-surface-variant">' + r.created_at_human + '</td>' +
          '<td class="px-6 py-4"><span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ' + r.status_class + '">' + r.status_label + '</span></td>' +
          '</tr>';
      });
      tbody.innerHTML = html;
    })
    .catch(function() {
      tbody.innerHTML = '<tr><td colspan="5" class="px-6 py-8 text-center text-red-500 text-sm">Failed to load complaints.</td></tr>';
    });
}

function escapeHtml(text) {
  var d = document.createElement('div');
  d.textContent = text;
  return d.innerHTML;
}

document.addEventListener('DOMContentLoaded', function() {
  loadData();
  if (document.getElementById('tab-report') && !document.getElementById('tab-report').classList.contains('hidden')) {
    setTimeout(initReportMap, 100);
  }
});
</script>
</body>
</html>
