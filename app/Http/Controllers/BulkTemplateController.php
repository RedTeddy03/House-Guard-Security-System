<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BulkTemplateController extends Controller
{
    public function download($role)
    {
        $role = strtolower($role);

        if (!in_array($role, ['guard', 'resident'], true)) {
            abort(404);
        }

        $filename = $role . '_template.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        return new StreamedResponse(function () use ($role) {
            $handle = fopen('php://output', 'w');

            if ($role === 'guard') {
                fputcsv($handle, ['name', 'email', 'phone', 'shift', 'ic_number']);
                // Example row
                fputcsv($handle, ['Guard Name', 'guard1@example.com', '0123456789', 'morning', '900101-01-1234']);
            } else {
                fputcsv($handle, ['name', 'email', 'phone', 'unit_number', 'resident_type']);
                // Example row
                fputcsv($handle, ['Resident Name', 'resident1@example.com', '0123456789', 'A-04-01', 'owner']);
            }

            fclose($handle);
        }, 200, $headers);
    }
}
