<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RolePermission extends Model
{
   protected $fillable = [
        'role_id',
        'module_id',
        'pview',
        'pcreate',
        'pedit',
        'pdelete',
   ];

   public function role()
   {
      return $this->belongsTo(Role::class, 'role_id');
   }

   public function module(){
      return $this->belongsTo(Module::class, "module_id");
   }
}
