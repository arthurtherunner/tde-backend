<?php

namespace App\Modules\Template\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Template\Models\Template;
use App\Modules\Template\Requests\StoreTemplateRequest;
use App\Modules\Template\Requests\UpdateTemplateRequest;
use App\Modules\Template\Services\TemplateService;
use Illuminate\Http\Request;

class TemplateController extends Controller
{
    public function __construct(private TemplateService $templateService)
    {
    }

    public function index(Request $request)
    {
        $perPage = min(max((int) $request->query('per_page', 15), 1), 100);

        return response()->json($this->templateService->list($perPage), 200);
    }

    public function store(StoreTemplateRequest $request)
    {
        return response()->json($this->templateService->create($request->validated()), 201);
    }

    public function update(UpdateTemplateRequest $request, Template $template)
    {
        return response()->json($this->templateService->update($template, $request->validated()), 200);
    }

    public function destroy(Template $template)
    {
        $this->templateService->delete($template);

        return response()->json(null, 204);
    }
}