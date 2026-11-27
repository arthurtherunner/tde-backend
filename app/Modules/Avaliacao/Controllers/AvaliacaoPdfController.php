<?php

namespace App\Modules\Avaliacao\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Avaliacao\Models\Avaliacao;
use App\Modules\Avaliacao\Services\AvaliacaoPdfService;
use App\Modules\Template\Models\Template;
use Illuminate\Http\Request;

class AvaliacaoPdfController extends Controller
{
    public function __construct(private AvaliacaoPdfService $service)
    {
    }

    public function gerar(Request $request, Avaliacao $avaliacao)
    {
        $this->service->exigirAutor($avaliacao, auth('api')->user());

        $dados = $request->validate([
            'template_id' => 'required|integer|exists:templates,id',
        ]);

        $template = Template::findOrFail($dados['template_id']);
        $conteudo = $this->service->gerar($avaliacao, $template);

        return response($conteudo, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="avaliacao-' . $avaliacao->id . '.pdf"',
        ]);
    }
}