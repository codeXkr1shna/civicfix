<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'user_id', 'title', 'description', 'category',
        'location_name', 'latitude', 'longitude', 'image', 'status',
        'assigned_department', 'priority', 'assigned_to', 'merged_into_id',
    ];

    public function scopeUnresolved($query)
    {
        return $query->whereIn('status', ['pending', 'in_progress']);
    }

    public function scopeCreatedBetween($query, $from, $to)
    {
        return $query->whereBetween('created_at', [$from, $to]);
    }

    protected function casts(): array
    {
        return [
            'image' => 'array',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function activities()
    {
        return $this->hasMany(ReportActivity::class);
    }

    public function assignedAdmin()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function mergedInto()
    {
        return $this->belongsTo(Report::class, 'merged_into_id');
    }

    public function mergedReports()
    {
        return $this->hasMany(Report::class, 'merged_into_id');
    }

    public function getComplaintIdAttribute()
    {
        return 'CF-' . str_pad($this->id, 4, '0', STR_PAD_LEFT);
    }
}
