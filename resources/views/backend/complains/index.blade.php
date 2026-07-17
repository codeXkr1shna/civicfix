@extends('backend.layouts.master')
@section('title', 'Complaint Management')
@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
#complaint-map { height: 200px; border-radius: 12px; z-index: 0; }
.custom-scrollbar::-webkit-scrollbar { width: 4px; }
.custom-scrollbar::-webkit-scrollbar-thumb { background: #c2c6d4; border-radius: 4px; }
.complaint-item.active { background: #d7e2ff; border-left-color: #003f87; }
.filter-pill.active { background: #003f87; color: white; }
</style>
@endpush
@section('content')
<section class="flex-1 flex flex-col md:flex-row overflow-hidden" style="height: calc(100vh - 64px);">
  {{-- LEFT PANEL --}}
  <aside class="w-full md:w-[420px] flex flex-col border-r border-outline-variant bg-surface-container-low/30 flex-shrink-0">
    <div class="p-4 border-b border-outline-variant bg-white space-y-3">
      <div class="flex items-center gap-2">
        <div class="relative flex-1">
          <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[20px]">search</span>
          <input id="complaint-search" class="w-full pl-10 pr-4 py-2 border border-outline-variant rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-primary" placeholder="Search ID, title, location..." type="text" />
        </div>
        <a href="{{ route('admin.complaints.export') }}" id="export-link" class="p-2 border border-outline-variant rounded-lg hover:bg-surface-container transition-colors" title="Export CSV">
          <span class="material-symbols-outlined text-sm">download</span>
        </a>
      </div>
      <div class="flex gap-2 overflow-x-auto pb-1 no-scrollbar" id="status-filters">
        <span data-status="" class="filter-pill active px-3 py-1 text-[12px] font-semibold rounded-full whitespace-nowrap cursor-pointer transition-colors">All</span>
        <span data-status="pending" class="filter-pill px-3 py-1 text-[12px] font-semibold rounded-full whitespace-nowrap cursor-pointer transition-colors bg-surface-container text-on-surface-variant hover:bg-outline-variant/30">Pending</span>
        <span data-status="in_progress" class="filter-pill px-3 py-1 text-[12px] font-semibold rounded-full whitespace-nowrap cursor-pointer transition-colors bg-surface-container text-on-surface-variant hover:bg-outline-variant/30">In Progress</span>
        <span data-status="resolved" class="filter-pill px-3 py-1 text-[12px] font-semibold rounded-full whitespace-nowrap cursor-pointer transition-colors bg-surface-container text-on-surface-variant hover:bg-outline-variant/30">Resolved</span>
      </div>
      <div class="flex flex-wrap gap-2 text-xs" id="extra-filters">
        <select id="filter-priority" class="px-2 py-1.5 border border-outline-variant rounded-lg bg-white text-xs focus:outline-none focus:ring-1 focus:ring-primary">
          <option value="">All Priority</option>
          <option value="low">Low</option>
          <option value="medium">Medium</option>
          <option value="high">High</option>
        </select>
        <select id="filter-assigned" class="px-2 py-1.5 border border-outline-variant rounded-lg bg-white text-xs focus:outline-none focus:ring-1 focus:ring-primary">
          <option value="">All Assignments</option>
          <option value="me">Assigned to Me</option>
          <option value="unassigned">Unassigned</option>
          @foreach($admins as $admin)
          <option value="{{ $admin->id }}">{{ $admin->name }}</option>
          @endforeach
        </select>
        <input id="filter-date-from" type="date" class="px-2 py-1.5 border border-outline-variant rounded-lg bg-white text-xs focus:outline-none focus:ring-1 focus:ring-primary w-32" placeholder="From" />
        <input id="filter-date-to" type="date" class="px-2 py-1.5 border border-outline-variant rounded-lg bg-white text-xs focus:outline-none focus:ring-1 focus:ring-primary w-32" placeholder="To" />
        <button id="clear-filters" class="px-2 py-1.5 text-xs text-on-surface-variant hover:text-primary transition-colors">Clear</button>
      </div>
    </div>
    <div class="flex items-center justify-between px-4 py-2 border-b border-outline-variant bg-surface-container-low/50">
      <span id="result-count" class="text-xs text-on-surface-variant">0 complaints</span>
      <div class="flex gap-1 text-xs">
        <button class="sort-btn px-2 py-1 rounded text-on-surface-variant hover:text-primary transition-colors" data-sort="created_at" data-dir="desc">Date ↓</button>
        <button class="sort-btn px-2 py-1 rounded text-on-surface-variant hover:text-primary transition-colors" data-sort="priority" data-dir="desc">Priority</button>
        <button class="sort-btn px-2 py-1 rounded text-on-surface-variant hover:text-primary transition-colors" data-sort="status" data-dir="asc">Status</button>
      </div>
    </div>
    <div id="complaint-list" class="flex-1 overflow-y-auto custom-scrollbar">
      <div class="p-6 text-center text-on-surface-variant text-sm">Loading complaints...</div>
    </div>
  </aside>

  {{-- RIGHT PANEL --}}
  <section class="flex-1 bg-white overflow-y-auto custom-scrollbar">
    <div id="complaint-detail">
      <div class="flex items-center justify-center h-full">
        <div class="text-center p-8">
          <span class="material-symbols-outlined text-5xl text-outline-variant mb-3">assignment</span>
          <p class="text-on-surface-variant text-sm">Select a complaint to view details</p>
        </div>
      </div>
    </div>
  </section>
</section>

{{-- Image Modal --}}
<div id="image-modal" class="hidden fixed inset-0 z-50 bg-black/80 flex items-center justify-center p-4 cursor-pointer" onclick="closeImageModal()">
  <img id="image-modal-img" class="max-w-full max-h-full object-contain rounded-lg" />
</div>

{{-- Merge Modal --}}
<div id="merge-modal" class="hidden fixed inset-0 z-50 bg-black/40 flex items-center justify-center p-4">
  <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full p-6" onclick="event.stopPropagation()">
    <h3 class="text-lg font-bold text-on-surface mb-4">Merge Complaints</h3>
    <p class="text-sm text-on-surface-variant mb-4">Select complaints to merge into the currently viewed report. Their activities will be moved into this report.</p>
    <div id="merge-list" class="max-h-60 overflow-y-auto space-y-2 mb-4"></div>
    <div class="flex justify-end gap-3">
      <button onclick="closeMergeModal()" class="px-4 py-2 text-sm text-on-surface-variant hover:text-on-surface transition-colors">Cancel</button>
      <button onclick="executeMerge()" class="px-4 py-2 bg-primary text-white text-sm font-semibold rounded-lg hover:bg-primary-container transition-colors">Merge Selected</button>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
var currentReportId = null;
var complaintMap = null;
var sortField = 'created_at';
var sortDir = 'desc';
var csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
var api = {
  list: '{{ route('admin.complaints.list') }}',
  show: '{{ route('admin.complaints.show', '__ID__') }}',
  update: '{{ route('admin.complaints.update', '__ID__') }}',
  notes: '{{ route('admin.complaints.notes', '__ID__') }}',
  merge: '{{ route('admin.complaints.merge') }}',
  export: '{{ route('admin.complaints.export') }}',
};

function apiUrl(base, id) { return base.replace('__ID__', id); }

function addCsrf(data) {
  if (csrfToken) data.set('_token', csrfToken);
  return data;
}

function escapeHtml(text) {
  var d = document.createElement('div');
  d.textContent = text;
  return d.innerHTML;
}

function statusLabel(s) {
  return ({ pending: 'PENDING', in_progress: 'IN PROGRESS', resolved: 'RESOLVED' })[s] || s.toUpperCase();
}
function statusClass(s) {
  return ({ pending: 'bg-error-container text-on-error-container', in_progress: 'bg-secondary-container text-on-secondary-container', resolved: 'bg-emerald-100 text-emerald-700' })[s] || 'bg-surface-container text-on-surface-variant';
}
function priorityColor(p) {
  return p === 'high' ? 'text-red-600' : p === 'medium' ? 'text-amber-600' : 'text-slate-500';
}

document.addEventListener('DOMContentLoaded', function () {
  loadComplaints();

  document.getElementById('complaint-search').addEventListener('input', debounce(loadComplaints, 300));
  document.getElementById('filter-priority').addEventListener('change', loadComplaints);
  document.getElementById('filter-assigned').addEventListener('change', loadComplaints);
  document.getElementById('filter-date-from').addEventListener('change', loadComplaints);
  document.getElementById('filter-date-to').addEventListener('change', loadComplaints);
  document.getElementById('clear-filters').addEventListener('click', function () {
    document.getElementById('filter-priority').value = '';
    document.getElementById('filter-assigned').value = '';
    document.getElementById('filter-date-from').value = '';
    document.getElementById('filter-date-to').value = '';
    document.getElementById('complaint-search').value = '';
    loadComplaints();
  });

  document.querySelectorAll('.filter-pill').forEach(function (pill) {
    pill.addEventListener('click', function () {
      document.querySelectorAll('.filter-pill').forEach(function (p) { p.classList.remove('active'); p.classList.add('bg-surface-container', 'text-on-surface-variant'); });
      this.classList.add('active'); this.classList.remove('bg-surface-container', 'text-on-surface-variant');
      loadComplaints();
    });
  });

  document.querySelectorAll('.sort-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var field = this.getAttribute('data-sort');
      var dir = this.getAttribute('data-dir');
      sortField = field;
      sortDir = dir;
      this.setAttribute('data-dir', dir === 'asc' ? 'desc' : 'asc');
      this.textContent = this.textContent.replace(/[↓↑]$/, dir === 'asc' ? '↓' : '↑');
      loadComplaints();
    });
  });

  document.getElementById('export-link').addEventListener('click', function (e) {
    e.preventDefault();
    var params = buildFilterParams();
    window.location.href = api.export + '?' + params.toString();
  });
});

function debounce(fn, ms) {
  var timer;
  return function () { clearTimeout(timer); timer = setTimeout(fn, ms); };
}

function buildFilterParams() {
  var params = new URLSearchParams();
  var search = document.getElementById('complaint-search').value;
  var status = document.querySelector('.filter-pill.active')?.getAttribute('data-status') || '';
  var priority = document.getElementById('filter-priority').value;
  var assigned = document.getElementById('filter-assigned').value;
  var dateFrom = document.getElementById('filter-date-from').value;
  var dateTo = document.getElementById('filter-date-to').value;
  if (search) params.set('search', search);
  if (status) params.set('status', status);
  if (priority) params.set('priority', priority);
  if (assigned === 'me') params.set('assigned_to', '{{ auth()->id() }}');
  else if (assigned) params.set('assigned_to', assigned);
  params.set('sort', sortField);
  params.set('dir', sortDir);
  if (dateFrom) params.set('date_from', dateFrom);
  if (dateTo) params.set('date_to', dateTo);
  return params;
}

function loadComplaints() {
  var params = buildFilterParams();
  fetch(api.list + '?' + params.toString())
    .then(function (r) {
      if (!r.ok) throw new Error('HTTP ' + r.status);
      return r.json();
    })
    .then(function (reports) {
      document.getElementById('result-count').textContent = reports.length + ' complaint' + (reports.length !== 1 ? 's' : '');
      var container = document.getElementById('complaint-list');
      if (reports.length === 0) {
        container.innerHTML = '<div class="p-6 text-center text-on-surface-variant text-sm">No complaints found.</div>';
        return;
      }
      var html = '';
      reports.forEach(function (r) {
        var activeClass = currentReportId === r.id ? ' active' : '';
        html += '<div class="complaint-item' + activeClass + ' p-4 border-b border-outline-variant cursor-pointer hover:bg-surface-container-low transition-colors" data-id="' + r.id + '" onclick="selectComplaint(' + r.id + ')">' +
          '<div class="flex justify-between items-start mb-1">' +
          '<span class="text-[12px] font-bold text-primary tracking-wider uppercase">#' + escapeHtml(r.complaint_id) + '</span>' +
          '<span class="px-2 py-0.5 ' + statusClass(r.status) + ' text-[11px] font-bold rounded">' + statusLabel(r.status) + '</span></div>' +
          '<h4 class="text-sm font-semibold text-on-surface truncate">' + escapeHtml(r.title) + '</h4>' +
          '<div class="flex items-center gap-2 mt-2 text-on-surface-variant text-xs">' +
          '<span class="material-symbols-outlined text-[16px]">location_on</span>' +
          '<span class="truncate">' + escapeHtml(r.location_name) + '</span></div>' +
          '<p class="mt-2 text-on-surface-variant text-xs flex justify-between">' +
          '<span>' + r.created_at + '</span>' +
          '<span class="font-medium ' + priorityColor(r.priority) + '">' + r.priority.toUpperCase() + '</span></p></div>';
      });
      container.innerHTML = html;
      if (currentReportId) {
        var activeEl = document.querySelector('.complaint-item[data-id="' + currentReportId + '"]');
        if (activeEl) activeEl.classList.add('active');
      }
    })
    .catch(function (err) {
      document.getElementById('complaint-list').innerHTML = '<div class="p-6 text-center text-red-500 text-sm">Failed to load: ' + err.message + '</div>';
    });
}

function selectComplaint(id) {
  currentReportId = id;
  document.querySelectorAll('.complaint-item').forEach(function (el) { el.classList.remove('active'); });
  var el = document.querySelector('.complaint-item[data-id="' + id + '"]');
  if (el) el.classList.add('active');
  document.getElementById('complaint-detail').innerHTML = '<div class="flex items-center justify-center h-full"><div class="text-center p-8"><div class="animate-spin w-8 h-8 border-2 border-primary border-t-transparent rounded-full mx-auto mb-3"></div><p class="text-on-surface-variant text-sm">Loading...</p></div></div>';
  fetch(apiUrl(api.show, id))
    .then(function (r) {
      if (!r.ok) throw new Error('HTTP ' + r.status);
      return r.json();
    })
    .then(function (data) { renderDetail(data); })
    .catch(function (err) {
      document.getElementById('complaint-detail').innerHTML = '<div class="flex items-center justify-center h-full"><div class="text-center p-8"><span class="material-symbols-outlined text-4xl text-red-400 mb-3">error</span><p class="text-red-500 text-sm">Failed to load complaint details: ' + err.message + '</p></div></div>';
    });
}

function renderDetail(r) {
  var imagesHtml = '';
  if (r.images && r.images.length > 0) {
    imagesHtml = '<div class="grid grid-cols-' + (r.images.length === 1 ? '1' : '2') + ' gap-3 mt-3">';
    r.images.forEach(function (img) {
      imagesHtml += '<div class="relative group cursor-pointer aspect-video rounded-xl overflow-hidden border border-outline-variant" onclick="event.stopPropagation();openImageModal(\'' + img + '\')">' +
        '<img src="' + img + '" class="w-full h-full object-cover transition-transform group-hover:scale-105 duration-500" />' +
        '<div class="absolute inset-0 bg-black/20 group-hover:bg-black/10 transition-all flex items-center justify-center opacity-0 group-hover:opacity-100">' +
        '<span class="material-symbols-outlined text-white text-3xl">zoom_in</span></div></div>';
    });
    imagesHtml += '</div>';
  }

  var activitiesHtml = '';
  if (r.activities && r.activities.length > 0) {
    r.activities.forEach(function (a) {
      var icon = a.type === 'note' ? 'comment' : 'edit_note';
      activitiesHtml += '<div class="flex gap-3">' +
        '<div class="w-8 h-8 rounded-full bg-secondary-container flex items-center justify-center flex-shrink-0">' +
        '<span class="material-symbols-outlined text-[18px] text-on-secondary-container">' + icon + '</span></div>' +
        '<div><p class="text-xs text-on-surface"><strong>' + escapeHtml(a.user?.name || 'System') + '</strong> <span class="text-on-surface-variant font-normal">' + escapeHtml(a.content) + '</span></p>' +
        '<p class="text-[11px] text-on-surface-variant mt-0.5">' + a.created_at + '</p></div></div>';
    });
  }

  var mergedHtml = '';
  if (r.merged_reports && r.merged_reports.length > 0) {
    mergedHtml = '<div class="p-3 bg-amber-50 border border-amber-200 rounded-xl mb-4">' +
      '<p class="text-xs font-semibold text-amber-800 mb-2">Merged Reports</p>';
    r.merged_reports.forEach(function (m) {
      mergedHtml += '<div class="flex items-center gap-2 text-xs text-amber-700"><span class="material-symbols-outlined text-sm">call_merge</span> #' + escapeHtml(m.complaint_id) + ' — ' + escapeHtml(m.title) + ' <span class="text-amber-500">(' + escapeHtml(m.user_name) + ')</span></div>';
    });
    mergedHtml += '</div>';
  }

  var assignedToOptions = '<option value="">— Not assigned —</option>';
  @foreach($admins as $admin)
    assignedToOptions += '<option value="{{ $admin->id }}"' + (r.assigned_to == {{ $admin->id }} ? ' selected' : '') + '>{{ $admin->name }}</option>';
  @endforeach

  var detailHtml =
    '<div class="max-w-4xl mx-auto p-6">' +
    '<div class="flex justify-between items-start mb-5">' +
    '<div>' +
    '<div class="flex items-center gap-2 mb-1">' +
    '<span class="px-2 py-1 text-[10px] font-bold rounded tracking-widest ' + r.category_color + '">' + escapeHtml(r.category_label) + '</span>' +
    '<span class="text-on-surface-variant text-xs">#' + r.complaint_id + ' · ' + r.created_at + '</span></div>' +
    '<h3 class="text-xl font-bold text-on-surface">' + escapeHtml(r.title) + '</h3>' +
    '<p class="text-on-surface-variant mt-1 text-sm flex items-center gap-2">' +
    '<span class="material-symbols-outlined text-primary text-sm">person</span>' +
    'Reported by <strong>' + escapeHtml(r.user?.name || 'Anonymous') + '</strong>' +
    (r.user?.is_verified ? ' <span class="material-symbols-outlined text-primary text-sm" style="font-size:14px">verified</span>' : '') +
    '</p></div>' +
    '<div class="flex gap-2 items-start">' +
    '<span class="px-2.5 py-1 text-xs font-bold rounded-full ' + statusClass(r.status) + '">' + statusLabel(r.status) + '</span>' +
    '<button onclick="openMergeModal(' + r.id + ')" class="p-1.5 border border-outline-variant rounded-lg hover:bg-surface-container transition-colors" title="Merge complaints">' +
    '<span class="material-symbols-outlined text-sm">call_merge</span></button></div></div>' +

    mergedHtml +

    '<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">' +
    '<div class="lg:col-span-2 space-y-5">' +
    '<div class="p-5 border border-outline-variant rounded-xl">' +
    '<h5 class="text-xs text-on-surface-variant mb-2 uppercase tracking-wide font-semibold">Issue Description</h5>' +
    '<p class="text-sm text-on-surface leading-relaxed">' + escapeHtml(r.description) + '</p>' +
    imagesHtml + '</div>' +

    '<div class="p-5 border border-outline-variant rounded-xl">' +
    '<h5 class="text-xs text-on-surface-variant mb-4 uppercase tracking-wide font-semibold">Activity Log</h5>' +
    '<div class="space-y-4">' +
    (activitiesHtml || '<p class="text-sm text-on-surface-variant">No activity recorded yet.</p>') +
    '</div>' +
    '<div class="mt-4 pt-4 border-t border-outline-variant">' +
    '<textarea id="note-input" class="w-full p-3 border border-outline-variant rounded-lg text-sm focus:ring-1 focus:ring-primary min-h-[70px]" placeholder="Add an internal note..."></textarea>' +
    '<div class="flex justify-end mt-2">' +
    '<button onclick="addNote(' + r.id + ')" class="px-4 py-1.5 bg-primary text-white text-xs font-semibold rounded-lg hover:bg-primary-container transition-colors">Post Note</button>' +
    '</div></div></div></div>' +

    '<div class="space-y-5">' +
    '<div class="p-5 border border-outline-variant rounded-xl shadow-sm">' +
    '<h5 class="text-xs text-on-surface-variant mb-4 uppercase tracking-wide font-semibold">Resolution Center</h5>' +
    '<form id="update-form-' + r.id + '" onsubmit="updateComplaint(event, ' + r.id + ')">' +
    '<div class="space-y-3">' +
    '<div>' +
    '<label class="text-xs font-medium text-on-surface mb-2 block">Update Status</label>' +
    '<div class="grid grid-cols-1 gap-2">' +
    '<label class="flex items-center gap-3 p-3 border border-outline-variant rounded-lg bg-white cursor-pointer hover:border-primary transition-colors">' +
    '<input type="radio" name="status" value="pending" class="text-primary focus:ring-primary h-4 w-4" ' + (r.status === 'pending' ? 'checked' : '') + ' />' +
    '<span class="text-xs text-on-surface">Pending Review</span></label>' +
    '<label class="flex items-center gap-3 p-3 border border-outline-variant rounded-lg bg-white cursor-pointer hover:border-primary transition-colors">' +
    '<input type="radio" name="status" value="in_progress" class="text-primary focus:ring-primary h-4 w-4" ' + (r.status === 'in_progress' ? 'checked' : '') + ' />' +
    '<span class="text-xs text-on-surface">In Progress</span></label>' +
    '<label class="flex items-center gap-3 p-3 border border-outline-variant rounded-lg bg-white cursor-pointer hover:border-primary transition-colors">' +
    '<input type="radio" name="status" value="resolved" class="text-primary focus:ring-primary h-4 w-4" ' + (r.status === 'resolved' ? 'checked' : '') + ' />' +
    '<span class="text-xs text-on-surface">Mark Resolved</span></label></div></div>' +
    '<div>' +
    '<label class="text-xs font-medium text-on-surface mb-2 block">Assigned Department</label>' +
    '<select name="assigned_department" class="w-full p-2.5 border border-outline-variant rounded-lg bg-white text-sm focus:ring-1 focus:ring-primary">' +
    '<option value="">— Not assigned —</option>' +
    '<option value="Public Works - Roads"' + (r.assigned_department === 'Public Works - Roads' ? ' selected' : '') + '>Public Works - Roads</option>' +
    '<option value="Public Works - Sanitation"' + (r.assigned_department === 'Public Works - Sanitation' ? ' selected' : '') + '>Public Works - Sanitation</option>' +
    '<option value="Utility Management"' + (r.assigned_department === 'Utility Management' ? ' selected' : '') + '>Utility Management</option>' +
    '<option value="Public Safety"' + (r.assigned_department === 'Public Safety' ? ' selected' : '') + '>Public Safety</option>' +
    '</select></div>' +
    '<div>' +
    '<label class="text-xs font-medium text-on-surface mb-2 block">Assign To</label>' +
    '<select name="assigned_to" class="w-full p-2.5 border border-outline-variant rounded-lg bg-white text-sm focus:ring-1 focus:ring-primary">' + assignedToOptions + '</select></div>' +
    '<div>' +
    '<label class="text-xs font-medium text-on-surface mb-2 block">Priority Level</label>' +
    '<div class="flex gap-2">' +
    '<button type="button" class="flex-1 py-2 text-xs font-semibold border border-outline-variant rounded-lg transition-colors ' + (r.priority === 'low' ? 'bg-primary text-white' : 'bg-white hover:bg-surface-container') + '" onclick="setPriority(this, \'low\')">LOW</button>' +
    '<button type="button" class="flex-1 py-2 text-xs font-semibold border border-outline-variant rounded-lg transition-colors ' + (r.priority === 'medium' ? 'bg-primary text-white' : 'bg-white hover:bg-surface-container') + '" onclick="setPriority(this, \'medium\')">MED</button>' +
    '<button type="button" class="flex-1 py-2 text-xs font-semibold border border-outline-variant rounded-lg transition-colors ' + (r.priority === 'high' ? 'bg-primary text-white' : 'bg-white hover:bg-surface-container') + '" onclick="setPriority(this, \'high\')">HIGH</button></div></div>' +
    '<input type="hidden" name="priority" value="' + r.priority + '" />' +
    '<button type="submit" class="w-full mt-3 bg-primary text-white text-sm font-semibold py-3 rounded-lg hover:bg-primary-container transition-all flex items-center justify-center gap-2">' +
    '<span class="material-symbols-outlined text-sm">save</span> Save Changes</button>' +
    '</div></form></div>' +

    '<div class="rounded-xl overflow-hidden border border-outline-variant">' +
    '<div id="complaint-map" class="h-48"></div></div>' +

    '<div class="p-3 bg-surface-container-low rounded-xl text-xs text-on-surface-variant flex items-center gap-1">' +
    '<span class="material-symbols-outlined text-sm">explore</span>' +
    (r.latitude && r.longitude ? r.latitude + ', ' + r.longitude : 'Location not available') +
    '</div></div></div></div>';

  document.getElementById('complaint-detail').innerHTML = detailHtml;

  if (r.latitude && r.longitude) {
    setTimeout(function () { initComplaintMap(r.latitude, r.longitude, r.title); }, 100);
  }
}

function setPriority(btn, value) {
  var container = btn.parentElement;
  container.querySelectorAll('button').forEach(function (b) {
    b.classList.remove('bg-primary', 'text-white');
    b.classList.add('bg-white', 'hover:bg-surface-container');
  });
  btn.classList.remove('bg-white', 'hover:bg-surface-container');
  btn.classList.add('bg-primary', 'text-white');
  btn.closest('form').querySelector('input[name="priority"]').value = value;
}

function updateComplaint(e, id) {
  e.preventDefault();
  var form = document.getElementById('update-form-' + id);
  var data = addCsrf(new FormData(form));
  fetch(apiUrl(api.update, id), { method: 'POST', body: data, headers: { 'X-Requested-With': 'XMLHttpRequest' } })
    .then(function (r) { return r.json(); })
    .then(function (res) { if (res.success) { selectComplaint(id); loadComplaints(); } else { alert('Update failed.'); } })
    .catch(function (err) { alert('Error: ' + err.message); });
}

function addNote(id) {
  var input = document.getElementById('note-input');
  var content = input.value.trim();
  if (!content) return;
  var data = addCsrf(new FormData());
  data.set('content', content);
  fetch(apiUrl(api.notes, id), { method: 'POST', body: data, headers: { 'X-Requested-With': 'XMLHttpRequest' } })
    .then(function (r) { return r.json(); })
    .then(function (res) { if (res.success) { input.value = ''; selectComplaint(id); } });
}

function initComplaintMap(lat, lng, title) {
  var container = document.getElementById('complaint-map');
  if (!container) return;
  if (complaintMap) { complaintMap.remove(); complaintMap = null; }
  complaintMap = L.map('complaint-map', { zoomControl: false }).setView([lat, lng], 15);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' }).addTo(complaintMap);
  L.marker([lat, lng]).addTo(complaintMap).bindPopup(escapeHtml(title));
}

function openImageModal(src) { document.getElementById('image-modal-img').src = src; document.getElementById('image-modal').classList.remove('hidden'); }
function closeImageModal() { document.getElementById('image-modal').classList.add('hidden'); }

// Merge
function openMergeModal(id) {
  fetch(api.list)
    .then(function (r) { return r.json(); })
    .then(function (reports) {
      var html = '';
      reports.filter(function (r) { return r.id !== id; }).forEach(function (r) {
        html += '<label class="flex items-center gap-3 p-2 border border-outline-variant rounded-lg cursor-pointer hover:bg-surface-container-low transition-colors">' +
          '<input type="checkbox" class="merge-checkbox text-primary focus:ring-primary h-4 w-4" value="' + r.id + '" />' +
          '<div><p class="text-sm font-medium text-on-surface">#' + escapeHtml(r.complaint_id) + ' — ' + escapeHtml(r.title) + '</p>' +
          '<p class="text-xs text-on-surface-variant">' + escapeHtml(r.location_name) + ' · ' + r.status + '</p></div></label>';
      });
      document.getElementById('merge-list').innerHTML = html || '<p class="text-sm text-on-surface-variant">No other complaints to merge.</p>';
      document.getElementById('merge-modal').classList.remove('hidden');
      document.getElementById('merge-modal').setAttribute('data-parent', id);
    });
}
function closeMergeModal() { document.getElementById('merge-modal').classList.add('hidden'); }
function executeMerge() {
  var parentId = document.getElementById('merge-modal').getAttribute('data-parent');
  var childIds = [];
  document.querySelectorAll('.merge-checkbox:checked').forEach(function (cb) { childIds.push(cb.value); });
  if (childIds.length === 0) return;
  var data = addCsrf(new FormData());
  data.set('parent_id', parentId);
  childIds.forEach(function (id) { data.append('child_ids[]', id); });
  fetch(api.merge, { method: 'POST', body: data, headers: { 'X-Requested-With': 'XMLHttpRequest' } })
    .then(function (r) { return r.json(); })
    .then(function (res) { if (res.success) { closeMergeModal(); selectComplaint(parentId); loadComplaints(); } });
}
</script>
@endpush
