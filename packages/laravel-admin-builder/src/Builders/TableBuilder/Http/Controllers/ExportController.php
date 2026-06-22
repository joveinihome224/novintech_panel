<?php

namespace NovinTech\AdminBuilder\Builders\TableBuilder\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use NovinTech\AdminBuilder\Builders\TableBuilder\BaseTable;

class ExportController extends Controller
{
    /**
     * Export table data to file
     */
    public function export(Request $request)
    {
        $request->validate([
            'table' => 'required|string',
            'format' => 'required|string|in:excel,csv,pdf',
        ]);

        $tableClass = $request->input('table');

        if (!class_exists($tableClass) || !is_subclass_of($tableClass, BaseTable::class)) {
            abort(400, 'Invalid table class');
        }

        if (!auth(config("adminbuilder.guard"))->check()) {
            abort(401, 'Unauthenticated');
        }

        $table = $tableClass::make($request->input('identifier'));

        // Apply filters from session/request
        $table->applyFromRequest($request);

        return $table->export($request->input('format'));
    }
}
