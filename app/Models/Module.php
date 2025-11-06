<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Module extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'route_name',
        'icon',
        'module_id',    // 👈 parent module reference
        'sort_order',
    ];

    // 🔗 Parent module relation
    public function parent()
    {
        return $this->belongsTo(Module::class, 'module_id', 'id');
    }

    // 🔗 Child modules relation
    public function children()
    {
        return $this->hasMany(Module::class, 'module_id', 'id')
                    ->orderBy('sort_order', 'asc');
    }

    // 🔗 Role permissions relation
    public function rolePermissions()
    {
        return $this->hasMany(RolePermission::class, 'module_id', 'id');
    }
}
