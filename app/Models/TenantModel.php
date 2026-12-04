<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

abstract class TenantModel extends Model
{
    use BelongsToTenant;
    use SoftDeletes;

    protected $guarded = ['id', 'tenant_id', 'created_at', 'updated_at', 'deleted_at'];
}
