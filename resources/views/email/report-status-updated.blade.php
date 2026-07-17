<!DOCTYPE html>
<html>
<head><meta charset="utf-8"></head>
<body style="font-family:sans-serif;padding:24px;background:#f4f4f4;">
<div style="max-width:480px;margin:auto;background:white;border-radius:12px;padding:24px;">
  <h2 style="color:#003f87;margin-top:0;">Report Status Updated</h2>
  <p style="color:#333;">Hello <strong>{{ $report->user->name }}</strong>,</p>
  <p style="color:#333;">The status of your report <strong>#{{ $report->complaint_id ?? 'CF-' . str_pad($report->id, 4, '0', STR_PAD_LEFT) }}</strong> has been updated.</p>
  <div style="background:#f0f4ff;border-radius:8px;padding:12px;margin:16px 0;">
    <p style="margin:0 0 4px;"><strong>{{ $report->title }}</strong></p>
    <p style="margin:0;color:#666;font-size:14px;">Status: <strong>{{ ucfirst(str_replace('_', ' ', $report->status)) }}</strong></p>
  </div>
  <a href="{{ route('dashboard') }}" style="display:inline-block;padding:10px 20px;background:#003f87;color:white;text-decoration:none;border-radius:8px;font-size:14px;">View in Dashboard</a>
  <p style="color:#999;font-size:12px;margin-top:20px;">CIVICFIX — Your voice. Your city. Real change.</p>
</div>
</body>
</html>
