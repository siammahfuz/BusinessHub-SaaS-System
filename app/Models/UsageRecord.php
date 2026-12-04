<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UsageRecord extends Model
{
    protected $fillable = ['tenant_id', 'metric', 'value', 'recorded_at'];

    protected $casts = ['recorded_at' => 'date'];
}
