<?php

namespace App\Http\Controllers;

use App\Services\CSVValidationService;
use App\Services\BulkInsertService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BulkUploadController extends Controller
{
    public function __construct(
        private CSVValidationService $csvValidationService,
        private BulkInsertService $bulkInsertService,
    ) {}

    private function ensureAdmin(): void
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'Admin') {
            abort(403, 'Unauthorized access. Admin role required.');
        }
    }

    public function showForm()
    {
        $this->ensureAdmin();
        $result = session('bulk_result');

        return view('admin.bulk-add', [
            'result' => $result,
        ]);
    }

    public function upload(Request $request, $role)
    {
        $this->ensureAdmin();
        $role = strtolower($role);

        if (!in_array($role, ['guard', 'resident'], true)) {
            abort(404);
        }

        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt',
        ]);

        $path = $request->file('csv_file')->getRealPath();

        $parsed = $this->csvValidationService->parseAndValidate($path, $role);
        $rows = $parsed['rows'];
        $rowErrors = $parsed['errors'];

        $skipped = [];
        // Skip rows that failed basic validation
        foreach ($rowErrors as $index => $errors) {
            $skipped[] = [
                'row' => $index + 2,
                'data' => $rows[$index] ?? [],
                'reason' => implode('; ', $errors),
            ];
            unset($rows[$index]);
        }

        $rows = array_values($rows);

        if ($role === 'guard') {
            $result = $this->bulkInsertService->processGuards($rows);
        } else {
            $result = $this->bulkInsertService->processResidents($rows);
        }

        $finalSkipped = array_merge($skipped, $result['skipped'] ?? []);

        return redirect()->route('admin.bulk.add.form')->with('bulk_result', [
            'role' => $role,
            'inserted' => $result['inserted'] ?? 0,
            'skipped' => $finalSkipped,
        ]);
    }
}
