<?php

namespace App\Modules\Avaliacao\Services;

use App\Modules\Avaliacao\Models\Avaliacao;
use App\Modules\Template\Models\Template;
use App\Modules\User\Models\User;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Validation\ValidationException;

class AvaliacaoPdfService
{
    public function exigirAutor(Avaliacao $avaliacao, User $user): void
    {
        if ((int) $avaliacao->user_id !== (int) $user->id) {
            abort(403, 'Apenas o autor da avaliação pode gerar o PDF dela.');
        }
    }

    public function gerar(Avaliacao $avaliacao, Template $template): string
    {
        $avaliacao->load(['curso', 'disciplina', 'autor', 'questoes.opcoes']);

        $multiplas = $avaliacao->questoes->where('tipo', 'multipla_escolha')->values();
        $abertas = $avaliacao->questoes->where('tipo', 'aberta')->values();

        // A avaliação precisa estar completa (quantidades batendo)
        if ($multiplas->count() !== (int) $avaliacao->quantidade_questoes_multipla
            || $abertas->count() !== (int) $avaliacao->quantidade_questoes_abertas) {
            throw ValidationException::withMessages([
                'avaliacao' => 'A avaliação ainda não está completa. Ligue todas as questões antes de gerar o PDF.',
            ]);
        }

        $view = "templates.{$template->nome_arquivo}";

        if (!view()->exists($view)) {
            throw ValidationException::withMessages([
                'template_id' => 'O arquivo deste template não foi encontrado.',
            ]);
        }

        $html = view($view, compact('avaliacao', 'multiplas', 'abertas'))->render();

        $opcoes = new Options();
        $opcoes->set('defaultFont', 'DejaVu Sans');
        $opcoes->set('isRemoteEnabled', false);

        $pdf = new Dompdf($opcoes);
        $pdf->loadHtml($html, 'UTF-8');
        $pdf->setPaper('A4', 'portrait');
        $pdf->render();

        return $pdf->output();
    }
}