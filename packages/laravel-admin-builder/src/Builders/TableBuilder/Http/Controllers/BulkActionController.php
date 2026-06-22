<?php

namespace NovinTech\AdminBuilder\Builders\TableBuilder\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\RateLimiter;
use NovinTech\AdminBuilder\Builders\TableBuilder\BaseTable;

class BulkActionController extends Controller
{
    /**
     * Handle an AJAX bulk action request for multiple table rows.
     *
     * This method validates the incoming request, enforces rate limiting,
     * checks authentication, resolves the requested table class, finds the
     * matching bulk action, and executes it against the selected row IDs.
     *
     * Security and validation steps:
     * - Rate limiting per client IP
     * - Input validation for action name, selected IDs, and table class
     * - Table class existence and inheritance validation
     * - Authentication check
     * - Bulk action existence verification
     *
     * Expected request parameters:
     * - action (string, required): Fully qualified class name or identifier of the bulk action.
     * - ids (array, required): List of selected row IDs.
     * - ids.* (integer, required): Each selected row ID must be a positive integer.
     * - table_class (string, required): Fully qualified table class name.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function handle(Request $request)
    {
        // Build a rate limit key based on the client IP address
        $key = 'bulk_' . $request->ip();

        // Prevent too many bulk requests in a short period
        if (RateLimiter::tooManyAttempts($key, 10)) {
            return response()->json([
                'success' => false,
                'message' => 'Too many requests. Please try again later.',
            ], 429);
        }

        // Register this request attempt for 60 seconds
        RateLimiter::hit($key, 60);

        // Validate incoming request payload
        $validated = $request->validate([
            'action' => 'required|string',
            'ids' => 'required|array',
            'ids.*' => 'required|integer|min:1',
            'table_class' => 'required|string',
        ]);

        $tableClass = $validated['table_class'];

        // Ensure the provided table class exists and extends BaseTable
        if (!class_exists($tableClass) || !is_subclass_of($tableClass, BaseTable::class)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid table class.'
            ], 400);
        }

        // Ensure the user is authenticated before executing bulk actions
        if (!auth(config("adminbuilder.guard"))->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.'
            ], 401);
        }

        // Create the target table instance
        $table = $tableClass::make();

        // Search through all registered bulk actions on the table
        foreach ($table->getFlatBulkActions() as $bulkAction) {
            // Match the requested action against the bulk action class name
            if (get_class($bulkAction) === $validated['action']) {
                try {
                    // Execute the bulk action for the selected row IDs
                    $result = $bulkAction->execute($table, $validated['ids'], $request);

                    return response()->json(array_merge([
                        'success' => true
                    ], $result));
                } catch (\Exception $e) {
                    // Return a server error if execution fails unexpectedly
                    return response()->json([
                        'success' => false,
                        'message' => $e->getMessage()
                    ], 500);
                }
            }
        }

        // No matching bulk action was found on the table
        return response()->json([
            'success' => false,
            'message' => 'Bulk action not found.'
        ], 404);
    }
}
