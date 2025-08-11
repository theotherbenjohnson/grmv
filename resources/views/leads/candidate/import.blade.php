@php($header = 'Import Candidate Leads')
<x-app-with-sidebar>
    <div class="max-w-2xl mx-auto bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <form method="POST" action="{{ route('leads.candidate.import.preview') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <x-input-label value="CSV File" />
                <input type="file" name="file" accept=".csv,text/csv" required class="mt-1 block w-full text-sm" />
                <p class="text-xs text-gray-500 mt-1">Upload to preview and map columns.</p>
            </div>
            <x-flowbite.button type="submit">Upload & Map</x-flowbite.button>
        </form>
    </div>
</x-app-with-sidebar>


