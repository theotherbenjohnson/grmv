<div class="p-6">
    <h3 class="text-xl font-semibold text-gray-900 mb-6">Step 2: Intake Call Questions</h3>
    
    <form action="{{ route('profiles.store') }}" method="POST" class="space-y-6">
        @csrf
        <input type="hidden" name="step" value="intake">
        <input type="hidden" name="profile_id" value="{{ $profile->id }}">
        
        <!-- Profile Context -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="ml-3">
                    <h4 class="text-sm font-medium text-blue-900">Profile Information</h4>
                    <div class="mt-1 text-sm text-blue-700">
                        <p><strong>Candidate:</strong> {{ $profile->candidate->first_name }} {{ $profile->candidate->last_name }}</p>
                        <p><strong>Profile Type:</strong> {{ ucfirst($profile->template_type) }} Template</p>
                        <p><strong>Profile Name:</strong> {{ $profile->name }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dynamic Intake Questions -->
        <div class="space-y-6">
            @php
                $intakeQuestions = App\Models\IntakeQuestion::active()->ordered()->get();
                $existingResponses = $profile->intakeResponses()->pluck('response', 'intake_question_id')->toArray();
            @endphp
            
            @foreach($intakeQuestions as $question)
                <div class="bg-white border border-gray-200 rounded-lg p-6">
                    <label for="question_{{ $question->id }}" class="block text-sm font-medium text-gray-900 mb-2">
                        {{ $question->question_text }}
                        @if($question->isRequired())
                            <span class="text-red-500">*</span>
                        @endif
                    </label>
                    
                                         @if($question->getInputType() === 'textarea')
                        <textarea 
                            id="question_{{ $question->id }}" 
                            name="question_{{ $question->id }}" 
                            rows="4"
                            {{ $question->isRequired() ? 'required' : '' }}
                            placeholder="Please provide details..."
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm">{{ old('question_' . $question->id, $existingResponses[$question->id] ?? ($question->question_text === 'Candidate name:' ? $profile->candidate->first_name . ' ' . $profile->candidate->last_name : '')) }}</textarea>
                    
                    @elseif($question->getInputType() === 'select')
                        <select 
                            id="question_{{ $question->id }}" 
                            name="question_{{ $question->id }}"
                            {{ $question->isRequired() ? 'required' : '' }}
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm">
                            <option value="">Choose an option...</option>
                            @if($question->hasOptions())
                                @foreach($question->options as $option)
                                    <option value="{{ $option }}" {{ old('question_' . $question->id, $existingResponses[$question->id] ?? '') === $option ? 'selected' : '' }}>
                                        {{ $option }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    
                    @else
                        @php
                            $defaultValue = '';
                            if ($question->question_text === 'Candidate name:') {
                                $defaultValue = $profile->candidate->first_name . ' ' . $profile->candidate->last_name;
                            }
                        @endphp
                        <input 
                            type="{{ $question->getInputType() }}" 
                            id="question_{{ $question->id }}" 
                            name="question_{{ $question->id }}" 
                            value="{{ old('question_' . $question->id, $existingResponses[$question->id] ?? $defaultValue) }}"
                            {{ $question->isRequired() ? 'required' : '' }}
                            placeholder="Enter your response..."
                            {{ $question->question_text === 'Candidate name:' ? 'readonly' : '' }}
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm {{ $question->question_text === 'Candidate name:' ? 'bg-gray-50' : '' }}">
                    @endif
                    
                    @error('question_' . $question->id)
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    
                    @if($question->description)
                        <p class="mt-2 text-sm text-gray-500">{{ $question->description }}</p>
                    @endif
                </div>
            @endforeach
        </div>

        <!-- Progress Indicator -->
        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
            <div class="flex items-center justify-between text-sm text-gray-600">
                <span>Step 2 of 4: Intake Questions</span>
                <span>{{ $intakeQuestions->where('required', true)->count() }} required questions</span>
            </div>
            <div class="mt-2 w-full bg-gray-200 rounded-full h-2">
                <div class="bg-blue-600 h-2 rounded-full" style="width: 50%"></div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex justify-between items-center pt-6 border-t border-gray-200">
            <a href="{{ route('profiles.create', ['step' => 'candidate']) }}" 
               class="flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:ring-4 focus:ring-gray-200">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Back to Candidate Selection
            </a>
            
            <div class="flex space-x-3">
                <button type="button" onclick="saveDraft()" 
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:ring-4 focus:ring-gray-200">
                    Save Draft
                </button>
                <button type="submit" 
                        class="flex items-center px-6 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-200">
                    Continue to Documents
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>
            </div>
        </div>
    </form>
</div>

<script>
function saveDraft() {
    // Get all form data
    const form = document.querySelector('form');
    const formData = new FormData(form);
    
    // Convert to JSON for AJAX request
    const data = {};
    formData.forEach((value, key) => {
        data[key] = value;
    });
    
    // Add draft flag
    data['is_draft'] = true;
    
    // Show saving indicator
    const button = event.target;
    const originalText = button.textContent;
    button.textContent = 'Saving...';
    button.disabled = true;
    
    // Send AJAX request
    fetch('{{ route("profiles.store") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        // Show success message
        button.textContent = 'Saved ✓';
        setTimeout(() => {
            button.textContent = originalText;
            button.disabled = false;
        }, 2000);
    })
    .catch(error => {
        console.error('Error:', error);
        button.textContent = 'Error saving';
        setTimeout(() => {
            button.textContent = originalText;
            button.disabled = false;
        }, 2000);
    });
}

// Auto-save functionality (optional)
let autoSaveTimer;
document.querySelectorAll('input, textarea, select').forEach(element => {
    element.addEventListener('input', function() {
        clearTimeout(autoSaveTimer);
        autoSaveTimer = setTimeout(() => {
            // Auto-save after 5 seconds of inactivity
            // saveDraft();
        }, 5000);
    });
});

// Form validation enhancement
document.querySelector('form').addEventListener('submit', function(e) {
    const requiredFields = document.querySelectorAll('[required]');
    let hasErrors = false;
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            hasErrors = true;
            field.classList.add('border-red-500');
            field.addEventListener('input', function() {
                if (this.value.trim()) {
                    this.classList.remove('border-red-500');
                }
            });
        }
    });
    
    if (hasErrors) {
        e.preventDefault();
        // Scroll to first error
        const firstError = document.querySelector('.border-red-500');
        if (firstError) {
            firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            firstError.focus();
        }
    }
});
</script> 