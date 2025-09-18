<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Auth\Passwords\CanResetPassword as CanResetPasswordTrait;

class Usuario extends Authenticatable
{
    use HasFactory, Notifiable, CanResetPasswordTrait;

    protected $table = 'usuario';
    protected $primaryKey = 'id';

    protected $fillable = [
        'nombre',
        'apellido_paterno',
        'apellido_materno',
        'telefono',
        'matricula',
        'email',
        'usuario',
        'password',
        'rol',
        'cuatrimestre',
        'turno',
        'grupo',
        'genero',
        'nacionalidad',
        'fecharegistro',
        'foto_perfil'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'fecharegistro' => 'datetime',
    ];

    public function getEmailForPasswordReset()
    {
        return $this->email;
    }
    
    public function roles()
    {
        return $this->belongsToMany(Rol::class, 'usuario_rol', 'usuario_id', 'rol_id');
    }

    public function hasRole($roleName)
    {
    // Verificar primero el campo directo (si existe)
        if (isset($this->rol) && $this->rol === $roleName) {
            return true;
        }
        
    // Verificar la relación muchos-a-muchos
        if ($this->relationLoaded('roles')) {
            return $this->roles->contains('nombre_rol', $roleName);
        }
        
        return $this->roles()->where('nombre_rol', $roleName)->exists();
    }
}