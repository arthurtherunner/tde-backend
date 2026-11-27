<?php

namespace App\Modules\Template\Services;

use App\Modules\Template\Models\Template;

class TemplateService
{
    public function list(int $perPage = 15)
    {
        return Template::orderBy('nome')->paginate($perPage);
    }

    public function create(array $data): Template
    {
        return Template::create($data);
    }

    public function update(Template $template, array $data): Template
    {
        $template->update($data);

        return $template->fresh();
    }

    public function delete(Template $template): void
    {
        $template->delete();
    }
}