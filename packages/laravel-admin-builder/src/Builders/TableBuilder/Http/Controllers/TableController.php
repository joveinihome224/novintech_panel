<?php

namespace NovinTech\AdminBuilder\Builders\TableBuilder\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use NovinTech\AdminBuilder\Builders\TableBuilder\BaseTable;
class TableController extends Controller
{
    /**
     * Get table data for AJAX requests
     */
    public function getData(Request $request)
    {
        $request->validate([
            'table_class' => 'required|string',
            'identifier' => 'nullable|string',
        ]);

        $tableClass = $request->input('table_class');
        $identifier = $request->input('identifier');

        if (!class_exists($tableClass) || !is_subclass_of($tableClass, BaseTable::class)) {
            return response()->json(['error' => 'Invalid table class'], 400);
        }

        $table = $tableClass::make($identifier);

        // Apply filters, search, sorting from request
        $table->applyFromRequest($request);

        $data = $table->getData();

        return response()->json([
            'data' => $data->items(),
            'total' => $data->total(),
            'per_page' => $data->perPage(),
            'current_page' => $data->currentPage(),
            'last_page' => $data->lastPage(),
        ]);
    }
}
