<?php

namespace App\Http\Controllers\Lead;

use App\Http\Controllers\Controller;
use App\Models\CompanyLead;
use App\Models\LeadList;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CompanyLeadImportController extends Controller
{
    public function create()
    {
        return view('leads.company.import');
    }

    public function preview(Request $request)
    {
        $validated = $request->validate([
            'file' => 'required|file|mimes:csv,txt',
        ]);

        // Ensure directory exists
        Storage::disk('local')->makeDirectory('imports/tmp');

        $file = $validated['file'];
        $path = $file->store('imports/tmp', 'local');

        $absolutePath = Storage::disk('local')->path($path);
        if (!is_file($absolutePath)) {
            return back()->with('error', 'Uploaded file was not saved. Please try again.');
        }

        $handle = fopen($absolutePath, 'r');
        if (!$handle) {
            return back()->with('error', 'Unable to open uploaded file');
        }

        $header = fgetcsv($handle) ?: [];
        $sample = [];
        for ($i = 0; $i < 5 && ($row = fgetcsv($handle)); $i++) {
            $sample[] = $row;
        }
        fclose($handle);

        $fields = [
            'name' => 'Company Name',
            'website' => 'Website',
            'phone' => 'Phone',
            'email' => 'Email',
            'booth' => 'Booth',
            'description' => 'Description',
        ];

        return view('leads.company.import-map', [
            'temp_path' => $path,
            'headers' => $header,
            'fields' => $fields,
            'sample' => $sample,
        ]);
    }

    public function perform(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'temp_path' => 'required|string',
            'source_label' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'map' => 'required|array',
        ]);

        $path = $validated['temp_path'];

        $leadList = LeadList::create([
            'source_label' => $validated['source_label'],
            'imported_file_name' => basename($path),
            'notes' => $validated['notes'] ?? null,
            'imported_at' => now(),
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]);

        $absolutePath = Storage::disk('local')->path($path);
        if (!is_file($absolutePath)) {
            return back()->with('error', 'Temporary file not found. Please re-upload.');
        }
        $handle = fopen($absolutePath, 'r');
        if (!$handle) {
            return back()->with('error', 'Unable to open temp file');
        }

        $header = fgetcsv($handle) ?: [];
        $mapIndices = [];
        foreach ($validated['map'] as $field => $headerName) {
            $index = array_search($headerName, $header);
            if ($index !== false) {
                $mapIndices[$field] = $index;
            }
        }

        $created = 0; $updated = 0; $skipped = 0;
        while (($row = fgetcsv($handle)) !== false) {
            $name = $mapIndices['name'] !== null ? trim((string)($row[$mapIndices['name']] ?? '')) : null;
            if (!$name) { $skipped++; continue; }

            $payload = [
                'lead_list_id' => $leadList->id,
                'name' => $name,
                'website' => isset($mapIndices['website']) ? trim((string)($row[$mapIndices['website']] ?? '')) : null,
                'phone' => isset($mapIndices['phone']) ? trim((string)($row[$mapIndices['phone']] ?? '')) : null,
                'email' => isset($mapIndices['email']) ? trim((string)($row[$mapIndices['email']] ?? '')) : null,
                'booth' => isset($mapIndices['booth']) ? trim((string)($row[$mapIndices['booth']] ?? '')) : null,
                'description' => isset($mapIndices['description']) ? trim((string)($row[$mapIndices['description']] ?? '')) : null,
                'raw_data' => $row,
                'updated_by' => Auth::id(),
            ];

            $existing = CompanyLead::whereRaw('LOWER(name) = ?', [strtolower($name)])->first();
            if ($existing) {
                $existing->fill($payload)->save();
                $updated++;
            } else {
                $payload['created_by'] = Auth::id();
                CompanyLead::create($payload);
                $created++;
            }
        }
        fclose($handle);

        return redirect()->route('leads.company.index')
            ->with('success', "Import complete. Created: {$created}, Updated: {$updated}, Skipped: {$skipped}");
    }
}


