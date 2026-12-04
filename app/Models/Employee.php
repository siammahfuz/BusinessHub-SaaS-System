<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Employee extends TenantModel
{
    protected $fillable = [
        'user_id', 'employee_no', 'designation', 'department', 'joining_date',
        'salary', 'phone', 'address', 'status',
    ];

    protected $casts = [
        'joining_date' => 'date',
        'salary' => 'decimal:2',
        'status' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
