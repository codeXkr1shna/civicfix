<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ReportActivity extends Model
{
    protected $fillable = ['report_id', 'user_id', 'type', 'content'];

    public function report()
    {
        return $this->belongsTo(Report::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
