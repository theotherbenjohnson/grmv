<div class="p-6">
    <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-6">Step 1: Select Candidate</h3>
    
    <form action="{{ route('profiles.store') }}" method="POST" class="space-y-6">
        @csrf
        <input type="hidden" name="step" value="candidate">
        
        <!-- Candidate Search -->
        <div class="mb-6">
            <label for="candidate_search" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                Search for Candidate <span class="text-red-500">*</span>
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                    </svg>
                </div>
                <input type="text" 
                       id="candidate_search" 
                       placeholder="Type to search candidates..."
                       class="bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 p-2.5">
                
                <!-- Hidden input for actual candidate ID -->
                <input type="hidden" id="candidate_id" name="candidate_id" value="{{ old('candidate_id') }}" required>
                
                <!-- Search Results Dropdown -->
                <div id="search_results" 
                     class="absolute z-10 w-full mt-1 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg shadow-lg max-h-60 overflow-y-auto hidden">
                    @foreach($candidates as $candidateOption)
                        <div class="candidate-option px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 cursor-pointer border-b border-gray-200 dark:border-gray-600 last:border-b-0"
                             data-id="{{ $candidateOption->id }}"
                             data-name="{{ $candidateOption->first_name }} {{ $candidateOption->last_name }}"
                             data-email="{{ $candidateOption->email ?? '' }}">
                            <div class="font-medium text-gray-900 dark:text-white">
                                {{ $candidateOption->first_name }} {{ $candidateOption->last_name }}
                            </div>
                            @if($candidateOption->email)
                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $candidateOption->email }}</div>
                            @endif
                            @if($candidateOption->phone)
                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $candidateOption->phone }}</div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
            @error('candidate_id')
                <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Profile Name -->
        <div class="mb-6">
            <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                Profile Name <span class="text-red-500">*</span>
            </label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required readonly
                   placeholder="Select a candidate first..."
                   class="bg-gray-100 dark:bg-gray-600 border border-gray-300 dark:border-gray-500 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 text-sm rounded-lg block w-full p-2.5">
            @error('name')
                <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Hidden template type - always comprehensive -->
        <input type="hidden" name="template_type" value="comprehensive">

        <!-- Profile Info -->
        <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-700 rounded-lg p-6">
            <h4 class="text-lg font-medium text-blue-900 dark:text-blue-300 mb-3">📋 Comprehensive Profile Creation</h4>
            <p class="text-sm text-blue-700 dark:text-blue-400 mb-4">
                We'll create a complete professional profile with all sections including personal summary, experience highlights, skills, 
                education, certifications, career objectives, achievements, and additional information.
            </p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="flex items-start space-x-3">
                    <div class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-medium">
                        2
                    </div>
                    <div>
                        <h5 class="font-medium text-blue-900 dark:text-blue-300">Document Upload</h5>
                        <p class="text-sm text-blue-700 dark:text-blue-400">Upload LinkedIn PDF and resume (optional) for enhanced content generation</p>
                    </div>
                </div>
                <div class="flex items-start space-x-3">
                    <div class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-medium">
                        3
                    </div>
                    <div>
                        <h5 class="font-medium text-blue-900 dark:text-blue-300">Intake Questions</h5>
                        <p class="text-sm text-blue-700 dark:text-blue-400">Complete detailed intake form (optional) with career goals and preferences</p>
                    </div>
                </div>
                <div class="flex items-start space-x-3">
                    <div class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-medium">
                        4
                    </div>
                    <div>
                        <h5 class="font-medium text-blue-900 dark:text-blue-300">AI Generation & Review</h5>
                        <p class="text-sm text-blue-700 dark:text-blue-400">Generate comprehensive profile sections with AI and review/edit content</p>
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
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('candidate_search');
        const candidateIdInput = document.getElementById('candidate_id');
        const profileNameInput = document.getElementById('name');
        const searchResults = document.getElementById('search_results');
        const candidateOptions = document.querySelectorAll('.candidate-option');
        
        let selectedCandidate = null;
        
        // Handle search input
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase().trim();
            
            if (searchTerm.length === 0) {
                searchResults.classList.add('hidden');
                return;
            }
            
            let hasVisibleResults = false;
            
            candidateOptions.forEach(option => {
                const name = option.dataset.name.toLowerCase();
                const email = option.dataset.email.toLowerCase();
                
                if (name.includes(searchTerm) || email.includes(searchTerm)) {
                    option.style.display = 'block';
                    hasVisibleResults = true;
                } else {
                    option.style.display = 'none';
                }
            });
            
            if (hasVisibleResults) {
                searchResults.classList.remove('hidden');
            } else {
                searchResults.classList.add('hidden');
            }
        });
        
        // Handle candidate selection
        candidateOptions.forEach(option => {
            option.addEventListener('click', function() {
                const candidateId = this.dataset.id;
                const candidateName = this.dataset.name;
                
                // Set the selected candidate
                selectedCandidate = {
                    id: candidateId,
                    name: candidateName
                };
                
                // Update form fields
                searchInput.value = candidateName;
                candidateIdInput.value = candidateId;
                profileNameInput.value = `${candidateName} - Professional Profile`;
                profileNameInput.classList.remove('bg-gray-100', 'dark:bg-gray-600');
                profileNameInput.classList.add('bg-gray-50', 'dark:bg-gray-700');
                profileNameInput.removeAttribute('readonly');
                
                // Hide search results
                searchResults.classList.add('hidden');
            });
        });
        
        // Hide search results when clicking outside
        document.addEventListener('click', function(event) {
            if (!searchInput.contains(event.target) && !searchResults.contains(event.target)) {
                searchResults.classList.add('hidden');
            }
        });
        
        // Show search results when focusing on search input
        searchInput.addEventListener('focus', function() {
            if (this.value.trim().length > 0) {
                searchResults.classList.remove('hidden');
            }
        });
        
        // Clear selection when search is cleared
        searchInput.addEventListener('keyup', function() {
            if (this.value.trim() === '') {
                candidateIdInput.value = '';
                profileNameInput.value = '';
                profileNameInput.placeholder = 'Select a candidate first...';
                profileNameInput.classList.remove('bg-gray-50', 'dark:bg-gray-700');
                profileNameInput.classList.add('bg-gray-100', 'dark:bg-gray-600');
                profileNameInput.setAttribute('readonly', true);
                selectedCandidate = null;
            }
        });
    });
</script> 