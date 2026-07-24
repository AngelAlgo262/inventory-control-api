<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasRoles, HasFactory, Notifiable;

    /**
     * Guard predeterminado para Spatie Permissions
     */
    protected string $guard_name = 'web';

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
    //Relaciones
    public function ventas(): HasMany
    {
        return $this->hasMany(CabeceraVenta::class, 'usuario_id');
    }

    public function compras(): HasMany
    {
        return $this->hasMany(CabeceraCompra::class, 'usuario_id');
    }

    public function regularizaciones(): HasMany
    {
        return $this->hasMany(CabeceraRegularizacion::class, 'usuario_id');
    }

    public function kardex(): HasMany
    {
        return $this->hasMany(Kardex::class, 'usuario_id');
    }
}
