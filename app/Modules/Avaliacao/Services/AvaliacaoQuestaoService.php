<?php

namespace App\Modules\Avaliacao\Services;

use App\Modules\Avaliacao\Models\Avaliacao;
use App\Modules\Questao\Models\Questao;
use App\Modules\User\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AvaliacaoQuestaoService
{
    public function mostrar(Avaliacao $avaliacao, User $user): Avaliacao
    {
        $this->autorizar($avaliacao, $user);

        return $avaliacao->load([
            'curso:id,nome',
            'disciplina:id,nome',
            'autor:id,nome',
            'questoes.opcoes',
        ]);
    }

    public function associar(Avaliacao $avaliacao, array $itens, User $user): Avaliacao
    {
        $this->autorizar($avaliacao, $user);

        $ids = collect($itens)->pluck('questao_id')->map(fn ($id) => (int) $id)->all();
        $questoes = Questao::whereIn('id', $ids)->get()->keyBy('id');

        // Todas as questões precisam ser da disciplina da avaliação
        foreach ($questoes as $questao) {
            if ((int) $questao->disciplina_id !== (int) $avaliacao->disciplina_id) {
                throw ValidationException::withMessages([
                    'questoes' => "A questão {$questao->id} não pertence à disciplina da avaliação.",
                ]);
            }
        }

        // A quantidade de cada tipo precisa bater com a da avaliação
        $multipla = $questoes->where('tipo', 'multipla_escolha')->count();
        $abertas = $questoes->where('tipo', 'aberta')->count();

        if ($multipla !== (int) $avaliacao->quantidade_questoes_multipla) {
            throw ValidationException::withMessages([
                'questoes' => "A avaliação pede {$avaliacao->quantidade_questoes_multipla} questão(ões) de múltipla escolha e foram enviadas {$multipla}.",
            ]);
        }

        if ($abertas !== (int) $avaliacao->quantidade_questoes_abertas) {
            throw ValidationException::withMessages([
                'questoes' => "A avaliação pede {$avaliacao->quantidade_questoes_abertas} questão(ões) aberta(s) e foram enviadas {$abertas}.",
            ]);
        }

        $dados = [];
        foreach ($itens as $item) {
            $dados[(int) $item['questao_id']] = ['valor' => $item['valor']];
        }

        DB::transaction(fn () => $avaliacao->questoes()->sync($dados));

        return $this->mostrar($avaliacao->fresh(), $user);
    }

    public function limpar(Avaliacao $avaliacao, User $user): void
    {
        $this->autorizar($avaliacao, $user);

        $avaliacao->questoes()->detach();
    }

    private function autorizar(Avaliacao $avaliacao, User $user): void
    {
        if ($user->tipo !== 'admin' && (int) $avaliacao->user_id !== (int) $user->id) {
            abort(403, 'Apenas o autor da avaliação ou um administrador pode acessar as questões dela.');
        }
    }
}