<div class="p-6">
    <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-6">Step 3: Intake Questions</h3>
    
    <!-- Profile Context -->
    <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-700 rounded-lg p-4 mb-6">
        <div class="flex items-start">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                </svg>
            </div>
            <div class="ml-3">
                <h4 class="text-sm font-medium text-blue-900 dark:text-blue-300">💬 Optional Intake Questions</h4>
                <div class="mt-1 text-sm text-blue-700 dark:text-blue-400">
                    <p><strong>Candidate:</strong> {{ $profile->candidate->first_name }} {{ $profile->candidate->last_name }}</p>
                    <p><strong>Profile Name:</strong> {{ $profile->name }}</p>
                    <p class="mt-2"><span class="font-medium">This step is optional</span> - choose how you'd like to proceed below.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Two Options -->
    <div id="optionsSection" class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <!-- Option 1: Fill Out Now -->
        <div class="bg-white dark:bg-gray-700 border-2 border-gray-200 dark:border-gray-600 rounded-lg p-6 hover:border-blue-500 dark:hover:border-blue-400 transition-colors cursor-pointer" onclick="showIntakeForm()">
            <div class="text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 dark:bg-blue-900/50 mb-4">
                    <svg class="h-6 w-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">Fill Out Intake Questions Now</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Complete detailed intake questions to enhance profile generation quality</p>
                <button type="button" onclick="showIntakeForm()" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Start Questions
                </button>
            </div>
        </div>

        <!-- Option 2: Skip For Now -->
        <div class="bg-white dark:bg-gray-700 border-2 border-gray-200 dark:border-gray-600 rounded-lg p-6 hover:border-green-500 dark:hover:border-green-400 transition-colors cursor-pointer" onclick="skipIntake()">
            <div class="text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-green-100 dark:bg-green-900/50 mb-4">
                    <svg class="h-6 w-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">Perform Intake Later</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Skip intake questions and proceed directly to profile generation</p>
                <button type="button" onclick="skipIntake()" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                    Skip to Generation
                </button>
            </div>
        </div>
    </div>

    <!-- Hidden Skip Form -->
    <form id="skipForm" action="{{ route('profiles.store') }}" method="POST" style="display: none;">
        @csrf
        <input type="hidden" name="step" value="intake">
        <input type="hidden" name="profile_id" value="{{ $profile->id }}">
        <input type="hidden" name="skip_intake" value="1">
    </form>

    <!-- Intake Questions Form (Initially Hidden) -->
    <div id="intakeFormSection" style="display: none;">
        <form action="{{ route('profiles.store') }}" method="POST" class="space-y-6">
            @csrf
            <input type="hidden" name="step" value="intake">
            <input type="hidden" name="profile_id" value="{{ $profile->id }}">
            <input type="hidden" name="fill_intake" value="1">

            <!-- Dynamic Intake Questions -->
            <div class="space-y-6">
                @if($intakeQuestions && $intakeQuestions->count() > 0)
                    @foreach($intakeQuestions as $question)
                        <div class="bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg p-6">
                            <label for="question_{{ $question->id }}" class="block text-sm font-medium text-gray-900 dark:text-white mb-2">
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
                                    placeholder="Please provide details..."
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm">{{ old('question_' . $question->id, ($existingResponses && isset($existingResponses[$question->id])) ? $existingResponses[$question->id]->response : ($question->question_text === 'Candidate name:' ? $profile->candidate->first_name . ' ' . $profile->candidate->last_name : '')) }}</textarea>
                        
                            @elseif($question->getInputType() === 'select')
                                <select 
                                    id="question_{{ $question->id }}" 
                                    name="question_{{ $question->id }}"
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm">
                                    <option value="">Choose an option...</option>
                                    @if($question->hasOptions())
                                        @foreach($question->options as $option)
                                            <option value="{{ $option }}" {{ old('question_' . $question->id, ($existingResponses && isset($existingResponses[$question->id])) ? $existingResponses[$question->id]->response : '') === $option ? 'selected' : '' }}>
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
                                    $currentValue = old('question_' . $question->id, ($existingResponses && isset($existingResponses[$question->id])) ? $existingResponses[$question->id]->response : $defaultValue);
                                @endphp
                                <input 
                                    type="{{ $question->getInputType() }}" 
                                    id="question_{{ $question->id }}" 
                                    name="question_{{ $question->id }}" 
                                    value="{{ $currentValue }}"
                                    placeholder="Enter your response..."
                                    {{ $question->question_text === 'Candidate name:' ? 'readonly' : '' }}
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm {{ $question->question_text === 'Candidate name:' ? 'bg-gray-50 dark:bg-gray-600' : '' }}">
                            @endif
                            
                            @error('question_' . $question->id)
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                            
                            @if($question->description)
                                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">{{ $question->description }}</p>
                            @endif
                            <!-- Get Tips Button & Tip Container -->
                            <div class="mt-4">
                                <button type="button" class="get-tip-btn px-3 py-1.5 bg-blue-600 text-white text-xs rounded hover:bg-blue-700 focus:ring-2 focus:ring-blue-400" id="get_tip_btn_{{ $question->id }}" onclick="getTipForQuestion({{ $question->id }})">
                                    <svg class="w-4 h-4 inline-block mr-1 -mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 20a8 8 0 100-16 8 8 0 000 16z" /></svg>
                                    Get Tips
                                </button>
                                <div class="flex items-center space-x-2 mt-2" id="tip_spinner_{{ $question->id }}" style="display:none;">
                                    <svg class="animate-spin h-5 w-5 text-blue-400" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <span class="text-blue-500 text-sm">Generating tip...</span>
                                </div>
                                <div class="text-sm text-blue-700 dark:text-blue-300 mt-2" id="tip_text_{{ $question->id }}" style="display:none;"></div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-700 rounded-lg p-6 text-center">
                        <h4 class="text-lg font-medium text-yellow-800 dark:text-yellow-300 mb-2">No Intake Questions Available</h4>
                        <p class="text-sm text-yellow-600 dark:text-yellow-400">No intake questions have been configured. You can proceed directly to generation.</p>
                    </div>
                @endif
            </div>

            <!-- Progress Indicator -->
            <div class="bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg p-4">
                <div class="flex items-center justify-between text-sm text-gray-600 dark:text-gray-300">
                    <span>Step 3 of 4: Intake Questions</span>
                    <span class="text-green-600 dark:text-green-400 font-medium">
                        @if($intakeQuestions && $intakeQuestions->count() > 0)
                            Optional - {{ $intakeQuestions->count() }} questions available
                        @else
                            Optional - No questions configured
                        @endif
                    </span>
                </div>
                <div class="mt-2 w-full bg-gray-200 dark:bg-gray-600 rounded-full h-2">
                    <div class="bg-blue-600 h-2 rounded-full" style="width: 75%"></div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-between items-center pt-6 border-t border-gray-200 dark:border-gray-600">
                <button type="button" onclick="showOptions()" 
                   class="flex items-center px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600 focus:ring-4 focus:ring-gray-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    Back to Options
                </button>
                
                <button type="submit" 
                        class="flex items-center px-6 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-200">
                    Complete Intake & Continue
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>
            </div>
        </form>
    </div>

    <!-- Back to Documents Link (shown when viewing options) -->
    <div id="backToDocuments" class="flex justify-start pt-6 border-t border-gray-200 dark:border-gray-600">
        <a href="{{ route('profiles.create', ['step' => 'documents', 'profile_id' => $profile->id]) }}" 
           class="flex items-center px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600 focus:ring-4 focus:ring-gray-200">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Back to Documents
        </a>
    </div>
</div>

<script>
function showIntakeForm() {
    document.getElementById('optionsSection').style.display = 'none';
    document.getElementById('backToDocuments').style.display = 'none';
    document.getElementById('intakeFormSection').style.display = 'block';
}

function showOptions() {
    document.getElementById('intakeFormSection').style.display = 'none';
    document.getElementById('optionsSection').style.display = 'grid';
    document.getElementById('backToDocuments').style.display = 'flex';
}

function skipIntake() {
    document.getElementById('skipForm').submit();
}

// Tip fetching logic
const profileId = @json($profile->id);
const intakeQuestions = @json($intakeQuestions->pluck('id'));
let tipCache = {};

function getTipForQuestion(questionId) {
    // Hide all tip containers
    intakeQuestions.forEach(function(qid) {
        document.getElementById('tip_text_' + qid).style.display = 'none';
        document.getElementById('tip_spinner_' + qid).style.display = 'none';
        document.getElementById('get_tip_btn_' + qid).style.display = 'inline-block';
    });
    // Hide button, show spinner
    document.getElementById('get_tip_btn_' + questionId).style.display = 'none';
    document.getElementById('tip_spinner_' + questionId).style.display = 'flex';
    // If cached, show tip instantly
    if (tipCache[questionId]) {
        document.getElementById('tip_spinner_' + questionId).style.display = 'none';
        document.getElementById('tip_text_' + questionId).textContent = tipCache[questionId];
        document.getElementById('tip_text_' + questionId).style.display = 'block';
        return;
    }
    // Fetch tip from backend
    fetch(`/profiles/${profileId}/ai-tip/${questionId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                tipCache[questionId] = data.tip;
                document.getElementById('tip_spinner_' + questionId).style.display = 'none';
                document.getElementById('tip_text_' + questionId).textContent = data.tip;
                document.getElementById('tip_text_' + questionId).style.display = 'block';
            } else {
                document.getElementById('tip_spinner_' + questionId).style.display = 'none';
                document.getElementById('tip_text_' + questionId).textContent = 'No tip available.';
                document.getElementById('tip_text_' + questionId).style.display = 'block';
            }
        })
        .catch(() => {
            document.getElementById('tip_spinner_' + questionId).style.display = 'none';
            document.getElementById('tip_text_' + questionId).textContent = 'Failed to load tip.';
            document.getElementById('tip_text_' + questionId).style.display = 'block';
        });
}
</script> 