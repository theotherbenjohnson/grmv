<div class="p-6">
    <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-6">Step 1: Select Candidate & Profile Type</h3>
    
    <form action="{{ route('profiles.store') }}" method="POST" class="space-y-6">
        @csrf
        <input type="hidden" name="step" value="candidate">
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Candidate Selection -->
            <div>
                <label for="candidate_id" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                    Select Candidate <span class="text-red-500">*</span>
                </label>
                <select id="candidate_id" name="candidate_id" required
                        class="bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                    <option value="">Choose a candidate...</option>
                    @foreach($candidates as $candidateOption)
                        <option value="{{ $candidateOption->id }}" {{ old('candidate_id') == $candidateOption->id ? 'selected' : '' }}>
                            {{ $candidateOption->first_name }} {{ $candidateOption->last_name }}
                            @if($candidateOption->email)
                                ({{ $candidateOption->email }})
                            @endif
                        </option>
                    @endforeach
                </select>
                @error('candidate_id')
                    <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Profile Name -->
            <div>
                <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                    Profile Name <span class="text-red-500">*</span>
                </label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                       placeholder="e.g., John Smith - Executive Profile"
                       class="bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                @error('name')
                    <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Template Type Selection -->
        <div>
            <label class="block mb-3 text-sm font-medium text-gray-900 dark:text-white">
                Profile Template Type <span class="text-red-500">*</span>
            </label>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Brief Template -->
                <div class="relative">
                    <input type="radio" id="brief" name="template_type" value="brief" 
                           {{ old('template_type', 'brief') === 'brief' ? 'checked' : '' }}
                           class="sr-only peer">
                    <label for="brief" class="flex flex-col p-6 bg-white dark:bg-gray-700 border-2 border-gray-200 dark:border-gray-600 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-600 peer-checked:border-blue-600 peer-checked:bg-blue-50 dark:peer-checked:bg-blue-900/20">
                        <div class="flex items-center justify-between mb-2">
                            <h4 class="text-lg font-semibold text-gray-900 dark:text-white">Brief Profile</h4>
                            <span class="px-2 py-1 text-xs font-medium text-blue-800 bg-blue-100 rounded-full">Recommended</span>
                        </div>
                        <p class="text-sm text-gray-600 dark:text-gray-300 mb-3">Perfect for client introductions and quick overviews</p>
                        <ul class="text-xs text-gray-500 dark:text-gray-400 space-y-1">
                            <li>• 1-2 pages</li>
                            <li>• 5 core sections</li>
                            <li>• Quick generation</li>
                            <li>• Client-ready format</li>
                        </ul>
                    </label>
                </div>

                <!-- Detailed Template -->
                <div class="relative">
                    <input type="radio" id="detailed" name="template_type" value="detailed" 
                           {{ old('template_type') === 'detailed' ? 'checked' : '' }}
                           class="sr-only peer">
                    <label for="detailed" class="flex flex-col p-6 bg-white dark:bg-gray-700 border-2 border-gray-200 dark:border-gray-600 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-600 peer-checked:border-purple-600 peer-checked:bg-purple-50 dark:peer-checked:bg-purple-900/20">
                        <div class="flex items-center justify-between mb-2">
                            <h4 class="text-lg font-semibold text-gray-900 dark:text-white">Detailed Profile</h4>
                            <span class="px-2 py-1 text-xs font-medium text-purple-800 bg-purple-100 rounded-full">Comprehensive</span>
                        </div>
                        <p class="text-sm text-gray-600 dark:text-gray-300 mb-3">Complete professional presentation for formal submissions</p>
                        <ul class="text-xs text-gray-500 dark:text-gray-400 space-y-1">
                            <li>• 3-4 pages</li>
                            <li>• 9 comprehensive sections</li>
                            <li>• Full career overview</li>
                            <li>• Professional presentations</li>
                        </ul>
                    </label>
                </div>
            </div>
            @error('template_type')
                <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Profile Workflow Info -->
        <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-700 rounded-lg p-6">
            <h4 class="text-lg font-medium text-blue-900 dark:text-blue-300 mb-3">🚀 What happens next?</h4>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="flex items-start space-x-3">
                    <div class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-medium">
                        2
                    </div>
                    <div>
                        <h5 class="font-medium text-blue-900 dark:text-blue-300">Intake Questions</h5>
                        <p class="text-sm text-blue-700 dark:text-blue-400">Complete the candidate intake form with motivation, goals, and preferences</p>
                    </div>
                </div>
                <div class="flex items-start space-x-3">
                    <div class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-medium">
                        3
                    </div>
                    <div>
                        <h5 class="font-medium text-blue-900 dark:text-blue-300">Document Upload</h5>
                        <p class="text-sm text-blue-700 dark:text-blue-400">Upload LinkedIn PDF and resume (optional) for content generation</p>
                    </div>
                </div>
                <div class="flex items-start space-x-3">
                    <div class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-medium">
                        4
                    </div>
                    <div>
                        <h5 class="font-medium text-blue-900 dark:text-blue-300">Generate Profile</h5>
                        <p class="text-sm text-blue-700 dark:text-blue-400">Automatically create the profile content that you can then edit</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex justify-between items-center pt-6 border-t border-gray-200 dark:border-gray-600">
            <a href="{{ route('profiles.index') }}" 
               class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-600">
                Cancel
            </a>
            <button type="submit" 
                    class="px-6 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-200">
                Start Profile Creation
                <svg class="w-4 h-4 ml-2 inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </button>
        </div>
    </form>
</div>

<script>
    // Auto-populate profile name based on candidate selection
    document.getElementById('candidate_id').addEventListener('change', function() {
        const candidateName = this.options[this.selectedIndex].text.split(' (')[0];
        const templateInputs = document.querySelectorAll('input[name="template_type"]');
        let templateType = '';
        
        templateInputs.forEach(input => {
            if (input.checked) {
                templateType = input.value;
            }
        });
        
        if (candidateName && candidateName !== 'Choose a candidate...' && templateType) {
            const templateLabel = templateType === 'brief' ? 'Brief Profile' : 'Detailed Profile';
            document.getElementById('name').value = `${candidateName} - ${templateLabel}`;
        }
    });
    
    // Update profile name when template type changes
    document.querySelectorAll('input[name="template_type"]').forEach(input => {
        input.addEventListener('change', function() {
            const candidateSelect = document.getElementById('candidate_id');
            const candidateName = candidateSelect.options[candidateSelect.selectedIndex].text.split(' (')[0];
            
            if (candidateName && candidateName !== 'Choose a candidate...' && candidateSelect.value) {
                const templateLabel = this.value === 'brief' ? 'Brief Profile' : 'Detailed Profile';
                document.getElementById('name').value = `${candidateName} - ${templateLabel}`;
            }
        });
    });
</script> 