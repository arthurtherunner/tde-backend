<?php

namespace App\Modules\Template\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTemplateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nome' => [
                'sometimes',
                'string',
                'max:255',
                Rule::unique('templates', 'nome')->ignore($this->route('template')),
            ],
            'nome_arquivo' => [
                'bail',
                'sometimes',
                'string',
                'max:100',
                'regex:/^[a-z0-9_]+$/',
                function ($atributo, $valor, $falhar) {
                    if (!view()->exists("templates.{$valor}")) {
                        $falhar('O arquivo do template não foi encontrado em resources/views/templates.');
                    }
                },
            ],
        ];
    }
}