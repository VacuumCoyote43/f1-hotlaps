<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * "es_admin" no se incluye: solo se asigna explícitamente desde administración.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'piloto_id',
        'dorsal',
        'email',
        'password',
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
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'es_admin' => 'boolean',
        'dorsal' => 'integer',
    ];

    /**
     * Get the piloto associated with the user.
     */
    public function piloto(): BelongsTo
    {
        return $this->belongsTo(Piloto::class);
    }

    /**
     * Get the competiciones for the user.
     */
    public function competiciones(): BelongsToMany
    {
        return $this->belongsToMany(Competicion::class, 'competiciones_has_users', 'user_id', 'competicion_id')
            ->withTimestamps();
    }

    public function competicionesPropias(): HasMany
    {
        return $this->hasMany(Competicion::class);
    }

    public function vueltas(): HasMany
    {
        return $this->hasMany(Vuelta::class);
    }

    public function resultados(): HasMany
    {
        return $this->hasMany(Resultado::class);
    }

    /**
     * Datos públicos mínimos para mostrar al usuario en listados.
     */
    public function resumen(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'dorsal' => $this->dorsal,
            'avatar' => $this->piloto?->src,
        ];
    }

    /**
     * Borra el usuario con sus competiciones propias y su actividad.
     */
    public function eliminarCompleto(): void
    {
        DB::transaction(function () {
            $this->competicionesPropias()->get()->each->eliminarCompleta();

            $circuitos = $this->resultados()->pluck('circuito_id')->unique();
            $this->resultados()->delete();
            $this->vueltas()->delete();
            $this->competiciones()->detach();
            $this->delete();

            // Recolocar a los demás en los circuitos donde había resultado
            Circuito::whereIn('id', $circuitos)->get()
                ->each(fn (Circuito $c) => app(\App\Services\ResultadosService::class)->recalcular($c));
        });
    }
}
