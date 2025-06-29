<div class="p-6">
    <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-6">Step 4: Profile Generation & Review</h3>
    
    <!-- Profile Header -->
    <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-700 rounded-lg p-6 mb-6">
        <div class="flex items-start justify-between">
            <div>
                <h4 class="text-lg font-medium text-blue-900 dark:text-blue-300">{{ $profile->name }}</h4>
                <p class="text-sm text-blue-700 dark:text-blue-400 mt-1">
                    {{ $profile->candidate->first_name }} {{ $profile->candidate->last_name }} • 
                    Comprehensive Profile
                </p>
                <div class="flex items-center mt-2 space-x-4">
                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                        {{ $profile->generation_status }}
                    </span>
                    @if($profile->generated_at)
                        <span class="text-xs text-blue-600">
                            Generated {{ $profile->generated_at->diffForHumans() }}
                        </span>
                    @endif
                </div>
            </div>
            <div class="flex space-x-2">
                @if(!$profile->generated_at)
                    <button onclick="generateFullProfile()" 
                            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-200">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                        Generate Profile
                    </button>
                @else
                    <button onclick="regenerateFullProfile()" 
                            class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:ring-4 focus:ring-gray-200">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        Regenerate All
                    </button>
                @endif
            </div>
        </div>
    </div>

    <!-- Generation Status -->
    <div id="generation_status" class="hidden mb-6">
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="animate-spin h-5 w-5 text-yellow-400" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </div>
                <div class="ml-3">
                    <h4 class="text-sm font-medium text-yellow-900">Generating Profile Content</h4>
                    <p id="generation_message" class="text-sm text-yellow-700 mt-1">Processing documents and generating profile sections...</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Profile Sections -->
    <div class="space-y-6">
        @php
            $profileSections = \App\Models\ProfileSection::forTemplate('comprehensive')->ordered()->get();
        @endphp

        @foreach($profileSections as $section)
            @php
                $sectionContent = $profile->sectionContents()->where('profile_section_id', $section->id)->first();
            @endphp
            
            <div class="bg-white border border-gray-200 rounded-lg" id="section_{{ $section->id }}">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <h5 class="text-lg font-medium text-gray-900">{{ $section->name }}</h5>
                            <p class="text-sm text-gray-500 mt-1">{{ $section->description }}</p>
                        </div>
                        <div class="flex items-center space-x-2">
                            @if($sectionContent)
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    Generated
                                </span>
                                @if($sectionContent->edit_count > 0)
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        Edited {{ $sectionContent->edit_count }}x
                                    </span>
                                @endif
                            @else
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                    Pending
                                </span>
                            @endif
                            
                            <div class="flex space-x-1">
                                <button onclick="editSection({{ $section->id }})" 
                                        class="p-2 text-gray-400 hover:text-gray-600 focus:ring-2 focus:ring-blue-500 rounded">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </button>
                                <button onclick="regenerateSection({{ $section->id }})" 
                                        class="p-2 text-gray-400 hover:text-gray-600 focus:ring-2 focus:ring-blue-500 rounded">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="p-6">
                    @if($sectionContent && $sectionContent->content)
                        <!-- Display Mode -->
                        <div id="display_{{ $section->id }}" class="prose max-w-none">
                            {!! nl2br(e($sectionContent->content)) !!}
                        </div>
                        
                        <!-- Edit Mode -->
                        <div id="edit_{{ $section->id }}" class="hidden">
                            <textarea 
                                class="w-full h-40 px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm"
                                placeholder="Enter content for {{ $section->name }}..."
                            >{{ $sectionContent->content }}</textarea>
                            <div class="flex justify-end space-x-2 mt-4">
                                <button onclick="cancelEdit({{ $section->id }})" 
                                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                                    Cancel
                                </button>
                                <button onclick="saveSection({{ $section->id }})" 
                                        class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                                    Save Changes
                                </button>
                            </div>
                        </div>
                    @else
                        <!-- Empty State -->
                        <div class="text-center py-8">
                            <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <h6 class="text-lg font-medium text-gray-900 mb-2">No content generated yet</h6>
                            <p class="text-sm text-gray-500 mb-4">This section will be populated when you generate the profile.</p>
                            <button onclick="regenerateSection({{ $section->id }})" 
                                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-blue-700 bg-blue-100 hover:bg-blue-200">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                                Generate This Section
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <!-- Progress Indicator -->
    <div class="bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg p-4 mt-6">
        <div class="flex items-center justify-between text-sm text-gray-600 dark:text-gray-300">
            <span>Step 4 of 4: Profile Generation Complete</span>
            <span class="text-green-600 dark:text-green-400 font-medium">{{ $profile->sectionContents()->count() }}/{{ $profileSections->count() }} sections generated</span>
        </div>
        <div class="mt-2 w-full bg-gray-200 dark:bg-gray-600 rounded-full h-2">
            <div class="bg-green-600 h-2 rounded-full" style="width: {{ $profileSections->count() > 0 ? ($profile->sectionContents()->count() / $profileSections->count()) * 100 : 0 }}%"></div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="flex justify-between items-center pt-6 border-t border-gray-200 dark:border-gray-600 mt-6">
        <a href="{{ route('profiles.create', ['step' => 'intake', 'profile_id' => $profile->id]) }}" 
           class="flex items-center px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600 focus:ring-4 focus:ring-gray-200">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Back to Intake Questions
        </a>
        
        <div class="flex space-x-3">
            <a href="{{ route('profiles.show', $profile->id) }}" 
               class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600 focus:ring-4 focus:ring-gray-200">
                Preview Profile
            </a>
            <button onclick="finalizeProfile()" 
                    class="flex items-center px-6 py-2 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700 focus:ring-4 focus:ring-green-200">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                Complete Profile
            </button>
        </div>
    </div>
</div>

<script>
// CSRF token for requests
const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

// Generate full profile
function generateFullProfile() {
    showGenerationStatus();
    updateGenerationMessage('Analyzing uploaded documents...');
    
    fetch(`/profiles/{{ $profile->id }}/generate`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateGenerationMessage('Profile generated successfully!');
            setTimeout(() => {
                location.reload();
            }, 1500);
        } else {
            hideGenerationStatus();
            alert('Error generating profile: ' + (data.message || 'Unknown error'));
        }
    })
    .catch(error => {
        hideGenerationStatus();
        console.error('Error:', error);
        alert('Error generating profile. Please try again.');
    });
}

// Regenerate full profile
function regenerateFullProfile() {
    if (confirm('This will regenerate all sections. Any manual edits will be lost. Continue?')) {
        generateFullProfile();
    }
}

// Regenerate individual section
function regenerateSection(sectionId) {
    const section = document.getElementById(`section_${sectionId}`);
    const originalContent = section.innerHTML;
    
    // Show loading state
    section.querySelector('.p-6').innerHTML = `
        <div class="flex items-center justify-center py-8">
            <svg class="animate-spin h-8 w-8 text-blue-500 mr-3" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span class="text-gray-600">Regenerating section...</span>
        </div>
    `;
    
    fetch(`/profiles/{{ $profile->id }}/sections/${sectionId}/regenerate`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            section.innerHTML = originalContent;
            alert('Error regenerating section: ' + (data.message || 'Unknown error'));
        }
    })
    .catch(error => {
        section.innerHTML = originalContent;
        console.error('Error:', error);
        alert('Error regenerating section. Please try again.');
    });
}

// Edit section
function editSection(sectionId) {
    document.getElementById(`display_${sectionId}`).classList.add('hidden');
    document.getElementById(`edit_${sectionId}`).classList.remove('hidden');
}

// Cancel edit
function cancelEdit(sectionId) {
    document.getElementById(`edit_${sectionId}`).classList.add('hidden');
    document.getElementById(`display_${sectionId}`).classList.remove('hidden');
}

// Save section
function saveSection(sectionId) {
    const textarea = document.querySelector(`#edit_${sectionId} textarea`);
    const content = textarea.value;
    
    fetch(`/profiles/{{ $profile->id }}/sections/${sectionId}/update`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify({ content: content })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Error saving section: ' + (data.message || 'Unknown error'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error saving section. Please try again.');
    });
}

// Finalize profile
function finalizeProfile() {
    if (confirm('This will mark the profile as complete. You can still edit it later. Continue?')) {
        fetch(`/profiles/{{ $profile->id }}/finalize`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.href = `/profiles/{{ $profile->id }}`;
            } else {
                alert('Error finalizing profile: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error finalizing profile. Please try again.');
        });
    }
}

// Generation status helpers
function showGenerationStatus() {
    document.getElementById('generation_status').classList.remove('hidden');
}

function hideGenerationStatus() {
    document.getElementById('generation_status').classList.add('hidden');
}

function updateGenerationMessage(message) {
    document.getElementById('generation_message').textContent = message;
}
</script> 