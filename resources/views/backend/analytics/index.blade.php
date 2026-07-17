@extends('backend.layouts.master')
@section('title', 'Analytics')
@section('content')
<div class="p-6">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Analytics</h1>
        <p class="text-sm text-slate-500 mt-1">Platform overview and statistics</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Users</p>
                    <p class="text-3xl font-bold text-slate-800 mt-1">{{ $totalUsers }}</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center">
                    <span class="material-symbols-outlined text-blue-700">group</span>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Active Users</p>
                    <p class="text-3xl font-bold text-slate-800 mt-1">{{ $totalActive }}</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-emerald-100 flex items-center justify-center">
                    <span class="material-symbols-outlined text-emerald-700">check_circle</span>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Verified Citizens</p>
                    <p class="text-3xl font-bold text-slate-800 mt-1">{{ $totalVerified }}</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-indigo-100 flex items-center justify-center">
                    <span class="material-symbols-outlined text-indigo-700">verified</span>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Reports</p>
                    <p class="text-3xl font-bold text-slate-800 mt-1">{{ $totalReports }}</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-amber-100 flex items-center justify-center">
                    <span class="material-symbols-outlined text-amber-700">assignment</span>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <h3 class="text-sm font-bold text-slate-800 mb-4">Reports by Status</h3>
            @if($reports->count())
            @php
                $statusColors = ['pending' => 'bg-amber-500', 'in_progress' => 'bg-blue-500', 'resolved' => 'bg-emerald-500', 'rejected' => 'bg-red-500'];
                $statusLabels = ['pending' => 'Pending', 'in_progress' => 'In Progress', 'resolved' => 'Resolved', 'rejected' => 'Rejected'];
                $maxCount = max($reports->values()->toArray());
            @endphp
            <div class="space-y-3">
                @foreach($reports as $status => $count)
                <div>
                    <div class="flex items-center justify-between text-sm mb-1">
                        <span class="font-medium text-slate-700">{{ $statusLabels[$status] ?? ucfirst($status) }}</span>
                        <span class="font-bold text-slate-800">{{ $count }}</span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-2">
                        <div class="{{ $statusColors[$status] ?? 'bg-slate-500' }} h-2 rounded-full transition-all" style="width: {{ $maxCount > 0 ? ($count / $maxCount) * 100 : 0 }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-sm text-slate-500">No reports yet.</p>
            @endif
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <h3 class="text-sm font-bold text-slate-800 mb-4">Reports by Category</h3>
            @if($categoryReports->count())
            @php $maxCat = max($categoryReports->values()->toArray()); @endphp
            <div class="space-y-3">
                @foreach($categoryReports as $category => $count)
                <div>
                    <div class="flex items-center justify-between text-sm mb-1">
                        <span class="font-medium text-slate-700">{{ ucfirst($category) }}</span>
                        <span class="font-bold text-slate-800">{{ $count }}</span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-2">
                        <div class="bg-blue-500 h-2 rounded-full transition-all" style="width: {{ $maxCat > 0 ? ($count / $maxCat) * 100 : 0 }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-sm text-slate-500">No reports yet.</p>
            @endif
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-5 mb-6">
        <h3 class="text-sm font-bold text-slate-800 mb-4">Complaint Trends (Last 6 Months)</h3>
        <div id="trends-chart" class="h-48 flex items-end gap-3">
            <div class="flex-1 flex flex-col items-center justify-end">
                <div class="text-[10px] text-slate-500 mb-1 font-semibold">--</div>
                <div class="w-full bg-slate-100 rounded-t" style="height:4px"></div>
                <div class="text-[10px] text-slate-400 mt-1">--</div>
            </div>
        </div>
    </div>
    <script>
    fetch('{{ route("admin.complaints.trends") }}')
      .then(function(r){return r.json()})
      .then(function(data){
        var container = document.getElementById('trends-chart');
        var maxVal = Math.max(1, ...data.map(function(d){return d.total}));
        var html = '';
        data.forEach(function(d){
          var h = Math.max(4, (d.total / maxVal) * 160);
          html += '<div class="flex-1 flex flex-col items-center justify-end">' +
            '<div class="text-[10px] text-slate-500 mb-1 font-semibold">' + d.total + '</div>' +
            '<div class="w-full bg-blue-500 rounded-t relative" style="height:' + h + 'px">' +
            '<div class="w-full bg-emerald-400 rounded-t absolute bottom-0" style="height:' + ((d.resolved/d.total)*100||0) + '%;transition:height 0.5s"></div></div>' +
            '<div class="text-[10px] text-slate-400 mt-1">' + d.label + '</div></div>';
        });
        container.innerHTML = html;
      });
    </script>

    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <h3 class="text-sm font-bold text-slate-800 mb-4">Recent Registrations</h3>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-slate-200">
                        <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Name</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Email</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Joined</th>
                        <th class="text-center px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Verified</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($recentUsers as $user)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 text-sm font-medium text-slate-800">{{ $user->name }}</td>
                        <td class="px-4 py-3 text-sm text-slate-600">{{ $user->email }}</td>
                        <td class="px-4 py-3 text-sm text-slate-500">{{ $user->created_at ? $user->created_at->diffForHumans() : 'N/A' }}</td>
                        <td class="px-4 py-3 text-center">
                            @if($user->is_verified)
                            <span class="material-symbols-outlined text-sm text-blue-600" style="font-size:18px">verified</span>
                            @else
                            <span class="text-slate-300 text-sm">—</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
