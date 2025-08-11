<?php

namespace App\Http\Controllers\Lead;

use App\Http\Controllers\Controller;
use App\Models\CandidateLead;
use App\Models\LeadList;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CandidateLeadImportController extends Controller
{
    public function create()
    {
        return view('leads.candidate.import');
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
            'name' => 'Full Name',
            'email' => 'Email',
            'phone' => 'Phone',
            'location' => 'Location',
            'company' => 'Current Company',
            'title' => 'Current Title',
            'notes' => 'Notes',
        ];

        return view('leads.candidate.import-map', [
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
            $name = isset($mapIndices['name']) ? trim((string)($row[$mapIndices['name']] ?? '')) : null;
            if (!$name) { $skipped++; continue; }

            $email = isset($mapIndices['email']) ? trim((string)($row[$mapIndices['email']] ?? '')) : null;
            $phone = isset($mapIndices['phone']) ? trim((string)($row[$mapIndices['phone']] ?? '')) : null;

            $payload = [
                'lead_list_id' => $leadList->id,
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'location' => isset($mapIndices['location']) ? trim((string)($row[$mapIndices['location']] ?? '')) : null,
                'current_company' => isset($mapIndices['company']) ? trim((string)($row[$mapIndices['company']] ?? '')) : null,
                'current_title' => isset($mapIndices['title']) ? trim((string)($row[$mapIndices['title']] ?? '')) : null,
                'notes' => isset($mapIndices['notes']) ? trim((string)($row[$mapIndices['notes']] ?? '')) : null,
                'raw_data' => $row,
                'updated_by' => Auth::id(),
            ];

            $existing = null;
            if (!empty($email)) {
                $existing = CandidateLead::whereRaw('LOWER(email) = ?', [strtolower($email)])->first();
            }
            if (!$existing && !empty($phone)) {
                $normalized = preg_replace('/[^0-9]/', '', $phone);
                // Use DB raw normalization on both sides
                $existing = CandidateLead::whereRaw("REGEXP_REPLACE(COALESCE(phone,''), '[^0-9]', '') = ?", [$normalized])->first();
            }

            if ($existing) {
                $existing->fill($payload)->save();
                $updated++;
            } else {
                $payload['created_by'] = Auth::id();
                CandidateLead::create($payload);
                $created++;
            }
        }
        fclose($handle);

        return redirect()->route('leads.candidate.index')
            ->with('success', "Import complete. Created: {$created}, Updated: {$updated}, Skipped: {$skipped}");
    }
}


