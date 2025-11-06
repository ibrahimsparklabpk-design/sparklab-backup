<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'fullname',
        'email',
        'password',
        'user_image',
        'role_id',
        'description',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }


     public function role()
    {
        return $this->belongsTo(Role::class);
    }


    public function hasPermission($moduleName, $action)
    {
        $permission = RolePermission::where('role_id', $this->role_id)
            ->whereHas('module', function ($q) use ($moduleName) {
                $q->where('name', $moduleName);
            })
            ->first();

        if (!$permission) {
            return false;
        }

        $column = 'p' . strtolower($action); // e.g. view → pview
        return $permission->$column == 1;
    }
}
