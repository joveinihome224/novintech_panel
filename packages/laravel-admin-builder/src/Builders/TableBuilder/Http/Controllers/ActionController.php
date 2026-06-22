<?php

namespace NovinTech\AdminBuilder\Builders\TableBuilderHttp\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\RateLimiter;
use NovinTech\AdminBuilder\Builders\TableBuilder\BaseTable;

class ActionController extends Controller
{
    /**
     * Execute an AJAX action for a specific table row.
     *
     * This endpoint receives an action request from the frontend,
     * validates the request, applies rate limiting, resolves the
     * corresponding table and action, and executes the action
     * against the requested row.
     *
     * Security layers included:
     * - Rate limiting per IP + action ID
     * - Table class validation
     * - Authentication check
     * - Action existence verification
     * - Row existence validation
     * - Visibility/permission check via `shouldShow`
     *
     * Expected request parameters:
     * - table_class (string, required): Fully qualified table class name.
     * - action_id (string, required): Unique hashed identifier of the action.
     * - row_id (int, required): Target row ID.
     * - table_id (string|null): Optional table instance identifier.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function execute(Request $request)
    {
        // Apply rate limiting based on client IP and action ID
        $key = 'action_' . $request->ip() . '_' . $request->input('action_id');

        if (RateLimiter::tooManyAttempts($key, 30)) {
            return response()->json([
                'success' => false,
                'message' => 'Too many requests. Please try again later.',
            ], 429);
        }

        // Register the request attempt with a decay of 60 seconds
        RateLimiter::hit($key, 60);

        // Validate incoming request data
        $validated = $request->validate([
            'table_class' => 'required|string',
            'action_id' => 'required|string|size:32',
            'row_id' => 'required|integer|min:1',
            'table_id' => 'nullable|string|max:255',
        ]);

        $tableClass = $validated['table_class'];

        // Ensure the provided table class exists and extends BaseTable
        if (!class_exists($tableClass) || !is_subclass_of($tableClass, BaseTable::class)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid table class.'
            ], 400);
        }

        // Ensure the user is authenticated
        if (!auth(config("adminbuilder.guard"))->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.'
            ], 401);
        }

        // Create the table instance
        $table = $tableClass::make($validated['table_id']);

        // Resolve the requested action by its hashed identifier
        $action = $this->findAction($table, $validated['action_id']);

        // Ensure the action exists and is allowed to run via AJAX
        if (!$action || !$action->isAjax()) {
            return response()->json([
                'success' => false,
                'message' => 'Action not found.'
            ], 404);
        }

        // Retrieve the row from the table's data source
        $dataSource = $table->getDataSource();
        $row = $dataSource->getSource()
            ->where('id', $validated['row_id'])
            ->first();

        if (!$row) {
            return response()->json([
                'success' => false,
                'message' => 'Record not found.'
            ], 404);
        }

        // Check if the action should be visible/executable for this row
        if (!$action->shouldShow($row, $table)) {
            return response()->json([
                'success' => false,
                'message' => 'Permission denied.'
            ], 403);
        }

        try {
            // Execute the action handler
            $result = $action->execute($row, $table, $request->all());

            return response()->json(array_merge([
                'success' => true
            ], $result));
        } catch (\Exception $e) {
            // Handle unexpected exceptions
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Find an action instance by its hashed identifier.
     *
     * The identifier is generated using an MD5 hash of the action label
     * and its handler serialization. This method searches through all
     * available action groups on the table.
     *
     * @param  \NovinTech\AdminBuilder\TableBuilder\BaseTable  $table
     * @param  string  $actionId
     * @return mixed|null
     */
    protected function findAction(BaseTable $table, string $actionId)
    {
        // Merge all possible action sources
        $allActions = array_merge(
            $table->actions(),
            $table->bulkActions(),
            $table->toolbarButtons()
        );

        // Locate the action by comparing hashed identifiers
        foreach ($allActions as $action) {
            $id = md5($action->getLabel() . serialize($action->getHandler()));

            if ($id === $actionId) {
                return $action;
            }
        }

        return null;
    }
}
