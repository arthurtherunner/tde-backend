<?php

namespace App\Modules\Template\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTemplateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // aq é quem é admin é conferido pelo middleware
    }

    public function rules(): array
    {
        return [
            'nome' => 'required|string|max:255|unique:templates,nome',
            'nome_arquivo' => [
                'bail',
                'required',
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