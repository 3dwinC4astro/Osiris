<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasRoles;
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The primary key for the model.
     *
     * @var string
     */
    protected $primaryKey = 'id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nombres',
        'correo',
        'cod_programa',
        'estado',
        'ultimo_acceso'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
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
            'ultimo_acceso' => 'datetime',  // ✅ AGREGADO
            'password' => 'hashed',
            'estado' => 'boolean',          // ✅ AGREGADO
        ];
    }

    /**
     * Relación con el modelo Programa
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function programa()
    {
        // Si tu tabla programa usa 'cod_programa' como clave primaria:
        return $this->belongsTo(Programa::class, 'cod_programa', 'cod_programa');
        
        // Si tu tabla programa usa 'id' como clave primaria pero guardas 'cod_programa' en users:
        // return $this->belongsTo(Programa::class, 'cod_programa', 'cod_programa');
    }

    /**
     * Accessor para obtener el último acceso formateado
     * 
     * @return string
     */
    public function getUltimoAccesoFormateadoAttribute()
    {
        return $this->ultimo_acceso ? 
            $this->ultimo_acceso->format('d/m/Y H:i:s') : 
            'Nunca';
    }

    /**
     * Scope para usuarios activos
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActivos($query)
    {
        return $query->where('estado', true);
    }

    /**
     * Scope para usuarios inactivos
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeInactivos($query)
    {
        return $query->where('estado', false);
    }

    /**
     * Mutator para actualizar último acceso automáticamente
     */
    public function actualizarUltimoAcceso()
    {
        $this->ultimo_acceso = now();
        $this->save();
    }
}