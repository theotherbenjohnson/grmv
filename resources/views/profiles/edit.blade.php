<x-app-with-sidebar>
    <x-slot name="header">Edit Profile: {{ $profile->name }}</x-slot>

    <form action="{{ route('profiles.update', $profile) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Basic Information -->
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700 p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-6">Basic Information</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Candidate Selection -->
                        <div>
                            <label for="candidate_id" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                Candidate <span class="text-red-500">*</span>
                            </label>
                            <select id="candidate_id" name="candidate_id" required
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                @foreach($candidates as $candidateOption)
                                    <option value="{{ $candidateOption->id }}" {{ old('candidate_id', $profile->candidate_id) == $candidateOption->id ? 'selected' : '' }}>
                                        {{ $candidateOption->full_name }} ({{ $candidateOption->email ?: 'No email' }})
                                    </option>
                                @endforeach
                            </select>
                            @error('candidate_id')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Template Type -->
                        <div>
                            <label for="template_type" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                Template Type <span class="text-red-500">*</span>
                            </label>
                            <select id="template_type" name="template_type" required
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                @foreach(App\Http\Controllers\CandidateProfileController::getTemplateOptions() as $value => $label)
                                    <option value="{{ $value }}" {{ old('template_type', $profile->template_type) === $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('template_type')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Profile Name -->
                    <div class="mt-6">
                        <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                            Profile Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="name" name="name" value="{{ old('name', $profile->name) }}" required
                               class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                        @error('name')
                            <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Profile Content -->
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700 p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-6">Profile Content</h3>
                    
                    <!-- Personal Summary -->
                    <div class="mb-6">
                        <label for="content_personal_summary" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Personal Summary</label>
                        <textarea id="content_personal_summary" name="content[personal_summary]" rows="4" 
                                  class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">{{ old('content.personal_summary', $profile->content['personal_summary'] ?? '') }}</textarea>
                    </div>

                    <!-- Key Skills -->
                    <div class="mb-6">
                        <label for="content_key_skills" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Key Skills</label>
                        <textarea id="content_key_skills" name="content[key_skills]" rows="3" 
                                  class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">{{ old('content.key_skills', $profile->content['key_skills'] ?? '') }}</textarea>
                    </div>

                    <!-- Experience Highlights -->
                    <div class="mb-6">
                        <label for="content_experience_highlights" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Experience Highlights</label>
                        <textarea id="content_experience_highlights" name="content[experience_highlights]" rows="5" 
                                  class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">{{ old('content.experience_highlights', $profile->content['experience_highlights'] ?? '') }}</textarea>
                    </div>

                    <!-- Education -->
                    <div class="mb-6">
                        <label for="content_education" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Education</label>
                        <textarea id="content_education" name="content[education]" rows="3" 
                                  class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">{{ old('content.education', $profile->content['education'] ?? '') }}</textarea>
                    </div>

                    <!-- Contact Preferences -->
                    <div class="mb-6">
                        <label for="content_contact_preferences" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Contact Preferences</label>
                        <textarea id="content_contact_preferences" name="content[contact_preferences]" rows="2" 
                                  class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">{{ old('content.contact_preferences', $profile->content['contact_preferences'] ?? '') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700 p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-6">Actions</h3>
                    
                    <!-- Action Buttons -->
                    <div class="flex flex-col space-y-3">
                        <button type="submit" class="w-full text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                            Update Profile
                        </button>
                        <a href="{{ route('profiles.show', $profile) }}" class="w-full text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:ring-gray-300 font-medium rounded-lg border border-gray-200 text-sm px-5 py-2.5 text-center dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700">
                            Cancel
                        </a>
                    </div>
                </div>

                <!-- Profile Info -->
                <div class="mt-6 bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700 p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Profile Details</h3>
                    <dl class="space-y-3">
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Created</dt>
                            <dd class="text-sm text-gray-900 dark:text-white">{{ $profile->created_at->format('M j, Y g:i A') }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Last Updated</dt>
                            <dd class="text-sm text-gray-900 dark:text-white">{{ $profile->updated_at->format('M j, Y g:i A') }}</dd>
                        </div>
                        @if($profile->creator)
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Created By</dt>
                                <dd class="text-sm text-gray-900 dark:text-white">{{ $profile->creator->name }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>

                <!-- Quick Tips -->
                <div class="mt-6 bg-green-50 border border-green-200 rounded-lg shadow-sm dark:bg-green-900 dark:border-green-700 p-6">
                    <h3 class="text-lg font-medium text-green-900 dark:text-green-100 mb-4">💡 Content Tips</h3>
                    <ul class="text-sm text-green-800 dark:text-green-200 space-y-2">
                        <li class="flex items-start">
                            <svg class="w-4 h-4 mr-2 mt-0.5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            Use bullet points for easy scanning
                        </li>
                        <li class="flex items-start">
                            <svg class="w-4 h-4 mr-2 mt-0.5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            Focus on quantifiable achievements
                        </li>
                        <li class="flex items-start">
                            <svg class="w-4 h-4 mr-2 mt-0.5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            Tailor content to target roles
                        </li>
                        <li class="flex items-start">
                            <svg class="w-4 h-4 mr-2 mt-0.5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            Keep language professional and concise
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </form>

    <!-- Delete Section - Outside of main form -->
    <div class="mt-6 bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700 p-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-medium text-gray-900 dark:text-white">Delete Profile</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">Once you delete this profile, all of its data will be permanently removed. This action cannot be undone.</p>
            </div>
            <form action="{{ route('profiles.destroy', $profile) }}" method="POST" class="inline" 
                  onsubmit="return confirm('Are you sure you want to delete this profile? This action cannot be undone.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-800">
                    Delete Profile
                </button>
            </form>
        </div>
    </div>

    <script>
        // Show/hide detailed sections based on template type
        document.getElementById('template_type').addEventListener('change', function() {
            const detailedSections = document.getElementById('detailed-sections');
            if (this.value === 'detailed') {
                detailedSections.classList.remove('hidden');
            } else {
                detailedSections.classList.add('hidden');
            }
        });
    </script>
</x-app-with-sidebar> 