<div class="p-6">
    <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-6">Step 2: Document Upload</h3>
    
    <form action="{{ route('profiles.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        <input type="hidden" name="step" value="documents">
        <input type="hidden" name="profile_id" value="{{ $profile->id }}">
        
        <!-- Profile Context -->
        <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-700 rounded-lg p-4 mb-6">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="ml-3">
                    <h4 class="text-sm font-medium text-blue-900 dark:text-blue-300">📄 Optional Document Upload</h4>
                    <p class="mt-1 text-sm text-blue-700 dark:text-blue-400">
                        Upload LinkedIn PDF and resume to enhance profile generation with AI-powered content extraction. 
                        <span class="font-medium">This step is optional</span> - you can skip and proceed with intake questions only.
                    </p>
                </div>
            </div>
        </div>

        <!-- Upload Options -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- LinkedIn PDF Upload -->
            <div class="bg-white dark:bg-gray-700 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg p-6 hover:border-blue-400 dark:hover:border-blue-500 transition-colors">
                <div class="text-center">
                    <svg class="mx-auto h-12 w-12 text-blue-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <h4 class="text-lg font-medium text-gray-900 dark:text-white mb-2">LinkedIn Profile</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300 mb-4">Upload a PDF export of the LinkedIn profile for enhanced data extraction.</p>
                    
                    <input type="file" id="linkedin_pdf" name="linkedin_pdf" accept=".pdf" class="hidden" onchange="handleFileSelect(this, 'linkedin')">
                    <label for="linkedin_pdf" class="cursor-pointer inline-flex items-center px-4 py-2 border border-blue-300 text-sm font-medium rounded-lg text-blue-700 bg-blue-50 hover:bg-blue-100 focus:ring-4 focus:ring-blue-200">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                        </svg>
                        Choose LinkedIn PDF
                    </label>
                    
                    <div id="linkedin_preview" class="mt-4 hidden">
                        <div class="flex items-center justify-between p-3 bg-green-50 border border-green-200 rounded-lg">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                <span id="linkedin_filename" class="text-sm font-medium text-green-800"></span>
                            </div>
                            <button type="button" onclick="removeFile('linkedin')" class="text-green-600 hover:text-green-800">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                    
                    <p class="text-xs text-gray-500 mt-2">PDF format, max 10MB</p>
                </div>
            </div>

            <!-- Resume Upload -->
            <div class="bg-white dark:bg-gray-700 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg p-6 hover:border-blue-400 dark:hover:border-blue-500 transition-colors">
                <div class="text-center">
                    <svg class="mx-auto h-12 w-12 text-green-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <h4 class="text-lg font-medium text-gray-900 dark:text-white mb-2">Resume / CV</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300 mb-4">Upload the candidate's current resume for comprehensive data extraction.</p>
                    
                    <input type="file" id="resume" name="resume" accept=".pdf,.doc,.docx" class="hidden" onchange="handleFileSelect(this, 'resume')">
                    <label for="resume" class="cursor-pointer inline-flex items-center px-4 py-2 border border-green-300 text-sm font-medium rounded-lg text-green-700 bg-green-50 hover:bg-green-100 focus:ring-4 focus:ring-green-200">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                        </svg>
                        Choose Resume File
                    </label>
                    
                    <div id="resume_preview" class="mt-4 hidden">
                        <div class="flex items-center justify-between p-3 bg-green-50 border border-green-200 rounded-lg">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                <span id="resume_filename" class="text-sm font-medium text-green-800"></span>
                            </div>
                            <button type="button" onclick="removeFile('resume')" class="text-green-600 hover:text-green-800">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                    
                    <p class="text-xs text-gray-500 mt-2">PDF, DOC, DOCX, max 10MB</p>
                </div>
            </div>

            <!-- Skip Documents Option -->
            <div class="bg-white dark:bg-gray-700 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg p-6 hover:border-purple-400 dark:hover:border-purple-500 transition-colors">
                <div class="text-center">
                    <svg class="mx-auto h-12 w-12 text-purple-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                    <h4 class="text-lg font-medium text-gray-900 dark:text-white mb-2">Skip Documents</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300 mb-4">Proceed directly to intake questions without uploading documents.</p>
                    
                    <button type="submit" name="skip_documents" value="1" class="cursor-pointer inline-flex items-center px-4 py-2 border border-purple-300 text-sm font-medium rounded-lg text-purple-700 bg-purple-50 hover:bg-purple-100 dark:border-purple-600 dark:text-purple-300 dark:bg-purple-900/20 dark:hover:bg-purple-900/30">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                        Skip to Intake Questions
                    </button>
                    
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">Documents can be added later</p>
                </div>
            </div>
        </div>

        <!-- Existing Documents -->
        @if($profile->sourceDocuments()->count() > 0)
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-6">
                <h4 class="text-lg font-medium text-gray-900 mb-4">Previously Uploaded Documents</h4>
                <div class="space-y-3">
                    @foreach($profile->sourceDocuments() as $document)
                        <div class="flex items-center justify-between p-3 bg-white border border-gray-200 rounded-lg">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-gray-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $document->original_filename }}</p>
                                    <p class="text-xs text-gray-500">{{ ucfirst($document->type) }} • {{ $document->readable_file_size }}</p>
                                </div>
                            </div>
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                Uploaded
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Progress Indicator -->
        <div class="bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg p-4">
            <div class="flex items-center justify-between text-sm text-gray-600 dark:text-gray-300">
                <span>Step 2 of 4: Document Upload</span>
                <span class="text-green-600 dark:text-green-400 font-medium">Optional - Skip if no documents available</span>
            </div>
            <div class="mt-2 w-full bg-gray-200 dark:bg-gray-600 rounded-full h-2">
                <div class="bg-blue-600 h-2 rounded-full" style="width: 50%"></div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex justify-between items-center pt-6 border-t border-gray-200 dark:border-gray-600">
            <a href="{{ route('profiles.create', ['step' => 'candidate', 'profile_id' => $profile->id]) }}" 
               class="flex items-center px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600 focus:ring-4 focus:ring-gray-200">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Back to Candidate Selection
            </a>
            
            <div class="flex space-x-3">
                <button type="submit" name="skip_documents" value="1"
                        class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600 focus:ring-4 focus:ring-gray-200">
                    Skip to Intake Questions
                </button>
                <button type="submit" 
                        class="flex items-center px-6 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-200">
                    Continue to Intake Questions
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>
            </div>
        </div>
    </form>
</div>

<script>
function handleFileSelect(input, type) {
    const file = input.files[0];
    if (!file) return;
    
    // Validate file size (10MB max)
    if (file.size > 10 * 1024 * 1024) {
        alert('File size must be less than 10MB');
        input.value = '';
        return;
    }
    
    // Show preview
    const preview = document.getElementById(type + '_preview');
    const filename = document.getElementById(type + '_filename');
    
    filename.textContent = file.name;
    preview.classList.remove('hidden');
    
    // If start blank was checked, uncheck it
    document.getElementById('start_blank').checked = false;
}

function removeFile(type) {
    const input = document.getElementById(type === 'linkedin' ? 'linkedin_pdf' : 'resume');
    const preview = document.getElementById(type + '_preview');
    
    input.value = '';
    preview.classList.add('hidden');
}

function skipToGeneration() {
    // Set start_blank and submit form
    document.getElementById('start_blank').checked = true;
    document.querySelector('form').submit();
}

// Handle start blank checkbox
document.getElementById('start_blank').addEventListener('change', function() {
    if (this.checked) {
        // Clear any selected files
        removeFile('linkedin');
        removeFile('resume');
    }
});

// Drag and drop functionality
['linkedin_pdf', 'resume'].forEach(inputId => {
    const container = document.querySelector(`label[for="${inputId}"]`).closest('.border-dashed');
    
    container.addEventListener('dragover', function(e) {
        e.preventDefault();
        this.classList.add('border-blue-400', 'bg-blue-50');
    });
    
    container.addEventListener('dragleave', function(e) {
        e.preventDefault();
        this.classList.remove('border-blue-400', 'bg-blue-50');
    });
    
    container.addEventListener('drop', function(e) {
        e.preventDefault();
        this.classList.remove('border-blue-400', 'bg-blue-50');
        
        const input = document.getElementById(inputId);
        const files = e.dataTransfer.files;
        
        if (files.length > 0) {
            input.files = files;
            handleFileSelect(input, inputId === 'linkedin_pdf' ? 'linkedin' : 'resume');
        }
    });
});
</script> 