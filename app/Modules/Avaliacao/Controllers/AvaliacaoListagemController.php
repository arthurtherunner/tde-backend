<?php

namespace App\Modules\Avaliacao\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Avaliacao\Services\AvaliacaoListagemService;
use App\Modules\Disciplina\Models\Disciplina;
use App\Modules\User\Models\User;
use Illuminate\Http\Request;

class AvaliacaoListagemController extends Controller
{
    public function __construct(private AvaliacaoListagemService $service)
    {
    }

    public function index(Request $request)
    {
        return response()->json(
            $this->service->todas(auth('api')->user(), $this->porPagina($request)),
            200
        );
    }

    public function porDisciplina(Request $request, Disciplina $disciplina)
    {
        return response()->json(
            $this->service->porDisciplina($disciplina, auth('api')->user(), $this->porPagina($request)),
            200
        );
    }

    public function porAutor(Request $request, User $user)
    {
        return response()->json(
            $this->service->porAutor($user, auth('api')->user(), $this->porPagina($request)),
            200
        );
    }

    public function porAutorEDisciplina(Request $request, User $user, Disciplina $disciplina)
    {
        return response()->json(
            $this->service->porAutorEDisciplina($user, $disciplina, auth('api')->user(), $this->porPagina($request)),
            200
        );
    }

    private function porPagina(Request $request): int
    {
        return min(max((int) $request->query('per_page', 15), 1), 100);
    }
}