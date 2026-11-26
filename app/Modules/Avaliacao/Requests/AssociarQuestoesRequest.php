<?php

namespace App\Modules\Avaliacao\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AssociarQuestoesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // as regras de quem pode ficam no Service
    }

    public function rules(): array
    {
        return [
            'questoes' => 'present|array',
            'questoes.*.questao_id' => 'required|integer|distinct|exists:questoes,id',
            'questoes.*.valor' => 'required|numeric|min:0.01|max:999.99',
        ];
    }
}