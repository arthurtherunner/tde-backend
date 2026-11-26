<?php

namespace App\Modules\Avaliacao\Services;

use App\Modules\Avaliacao\Models\Avaliacao;
use App\Modules\Disciplina\Models\Disciplina;
use App\Modules\User\Models\User;

class AvaliacaoListagemService
{
    public function todas(User $user, int $perPage = 15)
    {
        $this->exigirAdmin($user);

        return $this->consultaBase()->paginate($perPage);
    }

    public function porDisciplina(Disciplina $disciplina, User $user, int $perPage = 15)
    {
        $this->exigirAdmin($user);

        return $this->consultaBase()
            ->where('disciplina_id', $disciplina->id)
            ->paginate($perPage);
    }

    public function porAutor(User $autor, User $user, int $perPage = 15)
    {
        $this->exigirAdminOuProprioAutor($autor, $user);

        return $this->consultaBase()
            ->where('user_id', $autor->id)
            ->paginate($perPage);
    }

    public function porAutorEDisciplina(User $autor, Disciplina $disciplina, User $user, int $perPage = 15)
    {
        $this->exigirAdminOuProprioAutor($autor, $user);

        return $this->consultaBase()
            ->where('user_id', $autor->id)
            ->where('disciplina_id', $disciplina->id)
            ->paginate($perPage);
    }

    private function consultaBase()
    {
        return Avaliacao::with(['curso:id,nome', 'disciplina:id,nome', 'autor:id,nome'])
            ->withCount('questoes')
            ->orderByDesc('id');
    }

    private function exigirAdmin(User $user): void
    {
        if ($user->tipo !== 'admin') {
            abort(403, 'Apenas administradores podem listar todas as avaliações.');
        }
    }

    private function exigirAdminOuProprioAutor(User $autor, User $user): void
    {
        if ($user->tipo !== 'admin' && (int) $user->id !== (int) $autor->id) {
            abort(403, 'Você só pode listar as suas próprias avaliações.');
        }
    }
}