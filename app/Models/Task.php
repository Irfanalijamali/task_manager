<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'task_time',
        'created_by', // ✅ track which admin assigned this task
    ];

    // Relationship: Task belongs to a User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relationship: Task created by an Admin
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Accessor: get formatted date/time (optional, for view)
    public function getFormattedTimeAttribute()
    {
        return Carbon::parse($this->task_time)->format('d M Y, h:i A');
    }
}
