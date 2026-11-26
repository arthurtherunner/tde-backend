<?php

namespace App\Modules\Avaliacao\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Avaliacao\Models\Avaliacao;
use App\Modules\Avaliacao\Requests\AssociarQuestoesRequest;
use App\Modules\Avaliacao\Services\AvaliacaoQuestaoService;

class AvaliacaoQuestaoController extends Controller
{
    public function __construct(private AvaliacaoQuestaoService $service)
    {
    }

    public function show(Avaliacao $avaliacao)
    {
        return response()->json($this->service->mostrar($avaliacao, auth('api')->user()), 200);
    }

    public function sync(AssociarQuestoesRequest $request, Avaliacao $avaliacao)
    {
        $resultado = $this->service->associar(
            $avaliacao,
            $request->validated()['questoes'],
            auth('api')->user()
        );

        return response()->json($resultado, 200);
    }

    public function clear(Avaliacao $avaliacao)
    {
        $this->service->limpar($avaliacao, auth('api')->user());

        return response()->json(null, 204);
    }
}