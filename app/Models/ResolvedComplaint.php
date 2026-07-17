<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResolvedComplaint extends Model
{
    protected $fillable = [
        'title', 'ward', 'department', 'category', 'location',
        'resolved_on', 'resolution_time',
        'before_image', 'after_image',
        'description', 'reported_by', 'reported_on',
        'action_taken', 'note', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'resolved_on' => 'date',
            'reported_on' => 'date',
        ];
    }

    public function creator()
    {
        return $this->belongsTo(\App\User::class, 'created_by');
    }
}
