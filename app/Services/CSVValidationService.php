<?php

namespace App\Services;

use Illuminate\Support\Facades\Validator;

class CSVValidationService
{
    public function parseAndValidate(string $path, string $role): array
    {
        $rows = [];
        if (!is_readable($path)) {
            return ['rows' => [], 'errors' => ['File could not be read']];
        }

        if (($handle = fopen($path, 'r')) === false) {
            return ['rows' => [], 'errors' => ['File could not be opened']];
        }

        $header = null;
        while (($data = fgetcsv($handle, 0, ',')) !== false) {
            if ($header === null) {
                $header = array_map('trim', $data);
                continue;
            }
            if (count(array_filter($data, fn($v) => $v !== null && $v !== '')) === 0) {
                continue; // skip empty lines
            }
            $row = [];
            foreach ($header as $i => $key) {
                $row[$key] = $data[$i] ?? null;
            }
            $rows[] = $row;
        }
        fclose($handle);

        $validationErrors = [];
        foreach ($rows as $index => $row) {
            $validator = Validator::make($row, $this->rulesForRole($role));
            if ($validator->fails()) {
                $validationErrors[$index] = $validator->errors()->all();
            }
        }

        return ['rows' => $rows, 'errors' => $validationErrors];
    }

    protected function rulesForRole(string $role): array
    {
        if ($role === 'guard') {
            return [
                'name' => 'required|string|max:100',
                'email' => 'required|email',
                'phone' => 'nullable|string|max:20',
                'shift' => 'required|in:morning,evening,night',
                'ic_number' => 'nullable|string|max:50',
            ];
        }

        // resident
        return [
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
            'unit_number' => 'required|string|max:50',
            'resident_type' => 'required|in:owner,tenant',
        ];
    }
}
