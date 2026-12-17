<?php

namespace App\Http\Controllers;

use App\Models\Module;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    private function data(Request $request, ?Module $module = null): array
    {
        return $request->validate([
            'code' => 'required|max:20|unique:modules,code,'.$module?->id,
            'title' => 'required|max:255',
            'program' => 'required|max:255',
            'manager' => 'nullable|max:255',
            'semester' => 'required|integer|between:1,6',
            'status' => 'required|in:Actif,En attente,Archivé',
        ]);
    }

    public function store(Request $request)
    {
        return Module::create($this->data($request));
    }

    public function update(Request $request, Module $module)
    {
        $module->update($this->data($request, $module));

        return $module;
    }

    public function destroy(Module $module)
    {
        $module->delete();

        return response()->noContent();
    }
}
