<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScheduleRequestItem extends Model
{
    protected $guarded = [];

    protected $casts = [
        'requested_date' => 'date:Y-m-d',
        'crosses_midnight' => 'boolean',
    ];

    // Relasi ke pengajuan jadwal utama
    public function scheduleRequest()
    {
        return $this->belongsTo(ScheduleRequest::class);
    }

    // Relasi ke unit pelayanan
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    // Relasi ke shift
    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }
}
