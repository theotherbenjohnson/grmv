@php($header = 'Candidate Leads')
<x-app-with-sidebar>
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-4">
        <div class="lg:col-span-3">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
                <div class="flex items-center justify-between mb-4">
                    <form action="{{ route('leads.candidate.import.create') }}" method="GET">
                        <x-flowbite.button type="submit">Import Candidate Leads</x-flowbite.button>
                    </form>
                    <form method="GET" class="flex gap-2">
                        <input name="q" value="{{ request('q') }}" placeholder="Search name, email, phone..." class="w-64 rounded border-gray-300 dark:bg-gray-700 dark:border-gray-600" />
                        <select name="lead_list_id" class="rounded border-gray-300 dark:bg-gray-700 dark:border-gray-600">
                            <option value="">All Sources</option>
                            @foreach($leadLists as $list)
                                <option value="{{ $list->id }}" @selected(request('lead_list_id')==$list->id)>{{ $list->source_label }}</option>
                            @endforeach
                        </select>
                        <x-flowbite.button type="submit">Filter</x-flowbite.button>
                    </form>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="text-xs uppercase bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="px-3 py-2 text-left">Name</th>
                                <th class="px-3 py-2 text-left">Email</th>
                                <th class="px-3 py-2 text-left">Phone</th>
                                <th class="px-3 py-2 text-left">Company</th>
                                <th class="px-3 py-2 text-left">Title</th>
                                <th class="px-3 py-2 text-left">Source</th>
                                <th class="px-3 py-2 text-left">Status</th>
                                <th class="px-3 py-2 text-left">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($leads as $lead)
                                <tr class="border-b dark:border-gray-700">
                                    <td class="px-3 py-2 font-medium">{{ $lead->name }}</td>
                                    <td class="px-3 py-2">{{ $lead->email }}</td>
                                    <td class="px-3 py-2">{{ $lead->phone }}</td>
                                    <td class="px-3 py-2">{{ $lead->current_company }}</td>
                                    <td class="px-3 py-2">{{ $lead->current_title }}</td>
                                    <td class="px-3 py-2">{{ $lead->leadList->source_label ?? '-' }}</td>
                                    <td class="px-3 py-2">
                                        <span class="px-2 py-1 rounded text-xs bg-gray-100 dark:bg-gray-700">{{ ucfirst($lead->status) }}</span>
                                    </td>
                                    <td class="px-3 py-2">
                                        <form method="POST" action="{{ route('leads.interactions.store') }}" class="flex items-center gap-2">
                                            @csrf
                                            <input type="hidden" name="lead_type" value="App\\Models\\CandidateLead">
                                            <input type="hidden" name="lead_id" value="{{ $lead->id }}">
                                            <input type="hidden" name="lead_list_id" value="{{ $lead->lead_list_id }}">
                                            <input type="hidden" name="channel" value="email">
                                            <input type="hidden" name="outbound" value="1">
                                            <input type="hidden" name="contacted_at" value="{{ now()->toDateTimeString() }}">
                                            <input name="subject" placeholder="Subject" class="w-40 rounded border-gray-300 dark:bg-gray-700 dark:border-gray-600 text-xs" />
                                            <div class="flex items-center gap-1">
                                                <input name="message" placeholder="Paste note or conversation" class="w-64 rounded border-gray-300 dark:bg-gray-700 dark:border-gray-600 text-xs" id="msg-candidate-{{ $lead->id }}" />
                                                <button data-ai-suggest="{{ route('leads.ai.suggest', ['type' => 'candidate', 'id' => $lead->id]) }}" data-target="#msg-candidate-{{ $lead->id }}" data-label="Suggest" class="px-2 py-1 text-xs rounded bg-blue-600 text-white">Suggest</button>
                                            </div>
                                            <x-flowbite.button class="text-xs">Log</x-flowbite.button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $leads->links() }}</div>
            </div>
        </div>
        <div class="lg:col-span-1">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
                <h3 class="font-semibold mb-3">Quick Add</h3>
                <form method="POST" action="{{ route('leads.candidate.store') }}" class="space-y-3">
                    @csrf
                    <x-input-label value="Name" />
                    <x-text-input name="name" required />
                    <x-input-label value="Email" />
                    <x-text-input name="email" />
                    <x-input-label value="Phone" />
                    <x-text-input name="phone" />
                    <x-input-label value="Company" />
                    <x-text-input name="current_company" />
                    <x-input-label value="Title" />
                    <x-text-input name="current_title" />
                    <x-input-label value="Notes" />
                    <textarea name="notes" class="w-full rounded border-gray-300 dark:bg-gray-700 dark:border-gray-600" rows="3"></textarea>
                    <x-input-label value="Source" />
                    <select name="lead_list_id" class="w-full rounded border-gray-300 dark:bg-gray-700 dark:border-gray-600">
                        <option value="">None</option>
                        @foreach($leadLists as $list)
                            <option value="{{ $list->id }}">{{ $list->source_label }}</option>
                        @endforeach
                    </select>
                    <x-flowbite.button type="submit" class="w-full">Save</x-flowbite.button>
                </form>
            </div>
        </div>
    </div>
</x-app-with-sidebar>


