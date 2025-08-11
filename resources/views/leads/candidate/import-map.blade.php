@php($header = 'Map Candidate Lead Columns')
<x-app-with-sidebar>
    <div class="max-w-4xl mx-auto bg-white dark:bg-gray-800 rounded-lg shadow p-6 space-y-6">
        <form method="POST" action="{{ route('leads.candidate.import.perform') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="temp_path" value="{{ $temp_path }}" />
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <x-input-label value="Source Label" />
                    <x-text-input name="source_label" required class="w-full" />
                </div>
                <div class="md:col-span-2">
                    <x-input-label value="Notes (optional)" />
                    <textarea name="notes" rows="1" class="w-full rounded border-gray-300 dark:bg-gray-700 dark:border-gray-600"></textarea>
                </div>
            </div>

            <div>
                <h3 class="font-semibold mb-2">Field Mapping</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @foreach($fields as $key => $label)
                        <div>
                            <label class="block text-sm mb-1">{{ $label }}</label>
                            <select name="map[{{ $key }}]" class="w-full rounded border-gray-300 dark:bg-gray-700 dark:border-gray-600">
                                <option value="">-- Not Mapped --</option>
                                @foreach($headers as $h)
                                    <option value="{{ $h }}" @selected(strtolower($h)===strtolower($label))>{{ $h }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endforeach
                </div>
                <p class="text-xs text-gray-500 mt-2">Name is required. De-dupe: email (case-insensitive) primary, fallback normalized phone.</p>
            </div>

            <div>
                <h3 class="font-semibold mb-2">Sample Rows</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="text-xs uppercase bg-gray-50 dark:bg-gray-700">
                            <tr>
                                @foreach($headers as $h)
                                    <th class="px-3 py-2 text-left">{{ $h }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sample as $row)
                                <tr class="border-b dark:border-gray-700">
                                    @foreach($row as $cell)
                                        <td class="px-3 py-2">{{ $cell }}</td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <x-flowbite.button type="submit">Import</x-flowbite.button>
        </form>
    </div>
</x-app-with-sidebar>


