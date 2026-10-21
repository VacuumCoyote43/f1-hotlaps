<?php

namespace App\Policies;

use App\Models\Circuito;
use App\Models\Competicion;
use App\Models\User;
use App\Models\Vuelta;

class CompeticionPolicy
{
    /**
     * Los administradores pueden hacerlo todo, salvo saltarse las reglas de inscripción
     * y registrar vueltas a quien no participa.
     */
    public function before(User $user, string $ability): ?bool
    {
        return $user->es_admin && ! in_array($ability, ['unirse', 'registrarVuelta'], true) ? true : null;
    }

    public function view(User $user, Competicion $competicion): bool
    {
        return $competicion->publica
            || $competicion->user_id === $user->id
            || $competicion->tieneParticipante($user);
    }

    public function update(User $user, Competicion $competicion): bool
    {
        return $competicion->user_id === $user->id;
    }

    public function delete(User $user, Competicion $competicion): bool
    {
        return $competicion->user_id === $user->id;
    }

    public function unirse(User $user, Competicion $competicion): bool
    {
        return $competicion->publica
            && ! $competicion->tieneParticipante($user)
            && ! $competicion->estaLlena();
    }

    /**
     * Registrar una vuelta para $piloto. Cada participante registra las suyas;
     * el organizador puede registrar las de cualquiera.
     */
    public function registrarVuelta(User $user, Competicion $competicion, Circuito $circuito, User $piloto): bool
    {
        if ($circuito->finalizado || ! $competicion->tieneParticipante($piloto)) {
            return false;
        }

        return $user->es_admin || $competicion->user_id === $user->id || $piloto->id === $user->id;
    }

    public function modificarVuelta(User $user, Competicion $competicion, Vuelta $vuelta): bool
    {
        if ($vuelta->circuito->finalizado) {
            return false;
        }

        return $competicion->user_id === $user->id || $vuelta->user_id === $user->id;
    }
}
