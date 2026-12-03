<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScheduleRequest extends Model
{
    protected $guarded = [];

    protected $casts = [
        'requested_date' => 'date',
        'processed_at' => 'datetime',
        'before_snapshot' => 'array',
        'after_snapshot' => 'array',
    ];

    public const TYPES = [
        'ubah',
        'minta',
        'tukar',
        'batal',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function targetEmployee()
    {
        return $this->belongsTo(Employee::class, 'target_employee_id');
    }

    public function schedule()
    {
        return $this->belongsTo(EmployeeSchedule::class);
    }

    public function targetSchedule()
    {
        return $this->belongsTo(EmployeeSchedule::class, 'target_schedule_id');
    }

    public function processor()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function items()
    {
        return $this->hasMany(ScheduleRequestItem::class, 'schedule_request_id');
    }
}
