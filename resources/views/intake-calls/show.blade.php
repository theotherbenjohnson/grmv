<x-app-with-sidebar>
    <x-slot name="title">
        Intake Call - {{ $call->candidate->full_name }}
    </x-slot>

    <!-- Call Header -->
    <div class="bg-white dark:bg-gray-800 shadow-sm border-b border-gray-200 dark:border-gray-700 px-6 py-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">
                    📞 Intake Call - {{ $call->candidate->full_name }}
                </h1>
                <span class="px-3 py-1 rounded-full text-sm font-medium {{ $call->getStatusColor() }} dark:bg-opacity-20">
                    {{ $call->getStatusName() }}
                </span>
            </div>
            
            <!-- Call Controls -->
            <div class="flex items-center space-x-3">
                <!-- Timer -->
                <div id="call-timer" class="text-lg font-mono bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-white px-3 py-2 rounded">
                    {{ $call->calculateDuration() > 0 ? gmdate('H:i:s', $call->calculateDuration() * 60) : '00:00:00' }}
                </div>
                
                @if($call->canBeResumed())
                    <button id="start-call-btn" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded transition-colors">
                        {{ $call->status === 'not_started' ? 'Start Call' : 'Resume Call' }}
                    </button>
                @endif
                
                @if($call->isInProgress())
                    <button id="pause-call-btn" class="px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white rounded">
                        Pause
                    </button>
                    <button id="complete-call-btn" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded">
                        Complete
                    </button>
                @endif
            </div>
        </div>
    </div>

    <!-- Split Layout -->
    <div class="flex h-screen bg-gray-50 dark:bg-gray-900">
        <!-- Questions Side -->
        <div class="w-1/2 bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700 flex flex-col">
            <div class="bg-gray-50 dark:bg-gray-700 px-6 py-4 border-b border-gray-200 dark:border-gray-600">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                        Question {{ $call->getCurrentQuestionNumber() }} of {{ $questions->count() }}
                    </h2>
                    <span class="text-sm text-gray-600 dark:text-gray-400">
                        {{ number_format($call->getProgressPercentage(), 1) }}% Complete
                    </span>
                </div>
                
                <!-- Progress Bar -->
                <div class="w-full bg-gray-200 dark:bg-gray-600 rounded-full h-2">
                    <div class="bg-blue-600 dark:bg-blue-500 h-2 rounded-full transition-all duration-300" 
                         style="width: {{ $call->getProgressPercentage() }}%"></div>
                </div>
            </div>
            
            <div class="flex-1 p-6 overflow-y-auto">
                @if($currentQuestion)
                    <div class="space-y-6">
                        <div class="bg-blue-50 dark:bg-blue-900/30 border border-blue-200 dark:border-blue-600/70 rounded-lg p-5 shadow-sm dark:shadow-blue-900/20">
                            <h3 class="text-lg font-semibold text-blue-900 dark:text-blue-50 mb-2 leading-relaxed">{{ $currentQuestion->question_text }}</h3>
                            @if($currentQuestion->description)
                                <p class="text-sm text-blue-700 dark:text-blue-200 leading-relaxed">{{ $currentQuestion->description }}</p>
                            @endif
                        </div>
                        
                        <div class="space-y-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Candidate's Response
                            </label>
                            
                            <textarea id="current-response" rows="6" 
                                      class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-blue-500 focus:border-blue-500" 
                                      placeholder="Type response here...">{{ $existingResponses[$currentQuestion->key] ?? '' }}</textarea>
                            
                            <div class="flex items-center justify-between">
                                <button id="save-response-btn" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded transition-colors">
                                    Save Response
                                </button>
                                
                                @if($call->isInProgress())
                                    <div class="flex space-x-2">
                                        <button id="previous-question-btn" class="px-3 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded transition-colors {{ $call->getCurrentQuestionNumber() == 1 ? 'opacity-50 cursor-not-allowed' : '' }}" 
                                                {{ $call->getCurrentQuestionNumber() == 1 ? 'disabled' : '' }}>
                                            ← Previous
                                        </button>
                                        <button id="next-question-btn" class="px-3 py-2 bg-green-600 hover:bg-green-700 text-white rounded transition-colors {{ $call->getCurrentQuestionNumber() >= $questions->count() ? 'opacity-50 cursor-not-allowed' : '' }}" 
                                                {{ $call->getCurrentQuestionNumber() >= $questions->count() ? 'disabled' : '' }}>
                                            Next →
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </div>
                        
                        @if($call->isInProgress() && $call->getCurrentQuestionNumber() >= $questions->count())
                            <div class="mt-6 p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-700/50 rounded-lg">
                                <h4 class="font-semibold text-green-900 dark:text-green-100 mb-2">🎉 All Questions Complete!</h4>
                                <p class="text-sm text-green-700 dark:text-green-300 mb-3">You've completed all intake questions. Ready to finalize the call?</p>
                                <button id="complete-call-final-btn" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded transition-colors">
                                    Complete Intake Call
                                </button>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
        
        <!-- AI Coaching Side -->
        <div class="w-1/2 bg-gray-50 dark:bg-gray-900 flex flex-col">
            <div class="bg-purple-600 dark:bg-purple-700 px-6 py-4 text-white">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold">AI Coaching Assistant</h2>
                    <button id="get-ai-tips-btn" class="px-3 py-2 bg-purple-500 hover:bg-purple-600 dark:bg-purple-400 dark:hover:bg-purple-500 text-white rounded transition-colors shadow-sm">
                        Get Tips
                    </button>
                </div>
            </div>
            
            <div id="ai-coaching-content" class="flex-1 p-6 overflow-y-auto">
                <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                    <h3 class="font-semibold mb-3 text-gray-900 dark:text-white">General Tips</h3>
                    <ul class="space-y-2 text-sm text-gray-600 dark:text-gray-300">
                        <li>• Listen actively and take notes</li>
                        <li>• Ask follow-up questions</li>
                        <li>• Build rapport first</li>
                    </ul>
                </div>
            </div>
            
            <!-- Notes Section -->
            <div class="border-t border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-4">
                <h3 class="font-semibold mb-3 text-gray-900 dark:text-white">Call Notes</h3>
                <textarea id="call-notes" rows="3" 
                          class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 text-sm focus:ring-blue-500 focus:border-blue-500" 
                          placeholder="Add notes...">{{ $call->call_notes }}</textarea>
                <button id="save-notes-btn" class="mt-2 px-3 py-2 bg-gray-600 hover:bg-gray-700 dark:bg-gray-500 dark:hover:bg-gray-600 text-white rounded text-sm transition-colors">
                    Save Notes
                </button>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        let callId = {{ $call->id }};
        let currentQuestionId = {{ $currentQuestion->id ?? 'null' }};
        
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Intake Call JS loaded - Call ID:', callId, 'Question ID:', currentQuestionId);
            
            // Check CSRF token
            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            if (!csrfToken) {
                console.error('CSRF token not found');
            } else {
                console.log('CSRF token found');
            }
            
            // Initialize event listeners
            setupEventListeners();
        });
        
        function setupEventListeners() {
            // Start call
            document.getElementById('start-call-btn')?.addEventListener('click', function() {
                fetch(`/intake-calls/${callId}/start`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    }
                });
            });
            
            // Save response
            document.getElementById('save-response-btn')?.addEventListener('click', function(e) {
                e.preventDefault();
                console.log('Save Response clicked');
                
                const response = document.getElementById('current-response').value;
                console.log('Response to save:', response);
                
                fetch(`/intake-calls/${callId}/save-response`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        question_id: currentQuestionId,
                        response: response
                    })
                })
                .then(response => {
                    console.log('Save response status:', response.status);
                    return response.json();
                })
                .then(data => {
                    console.log('Save response data:', data);
                    if (data.success) {
                        showNotification('Response saved');
                    } else {
                        showNotification('Failed to save response', 'error');
                    }
                })
                .catch(error => {
                    console.error('Save response error:', error);
                    showNotification('Error saving response', 'error');
                });
            });
            
            // Save notes
            document.getElementById('save-notes-btn')?.addEventListener('click', function() {
                const notes = document.getElementById('call-notes').value;
                
                fetch(`/intake-calls/${callId}/update-notes`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        notes: notes,
                        type: 'call_notes'
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification('Notes saved');
                    }
                });
            });
            
            // Get AI tips
            document.getElementById('get-ai-tips-btn')?.addEventListener('click', function(e) {
                e.preventDefault();
                console.log('Get AI Tips clicked', { callId, currentQuestionId });
                
                if (!currentQuestionId) {
                    console.error('No current question ID');
                    showNotification('No question selected', 'error');
                    return;
                }
                
                console.log('Fetching AI tips...');
                fetch(`/intake-calls/${callId}/ai-tips/${currentQuestionId}`)
                .then(response => {
                    console.log('AI tips response:', response.status);
                    return response.json();
                })
                .then(data => {
                    console.log('AI tips data:', data);
                    if (data.success) {
                        displayAITips(data.tips);
                        showNotification('AI tips loaded');
                    } else {
                        showNotification('Failed to load AI tips', 'error');
                    }
                })
                .catch(error => {
                    console.error('AI tips error:', error);
                    showNotification('Error loading AI tips', 'error');
                });
            });
            
            // Question navigation
            document.getElementById('next-question-btn')?.addEventListener('click', function(e) {
                e.preventDefault();
                console.log('Next button clicked');
                navigateToQuestion('next');
            });
            
            document.getElementById('previous-question-btn')?.addEventListener('click', function(e) {
                e.preventDefault();
                console.log('Previous button clicked');
                navigateToQuestion('previous');
            });
            
            // Complete call
            document.getElementById('complete-call-final-btn')?.addEventListener('click', function() {
                completeCall();
            });
            
            // Auto-save setup
            const responseTextarea = document.getElementById('current-response');
            if (responseTextarea) {
                let saveTimeout;
                responseTextarea.addEventListener('input', function() {
                    clearTimeout(saveTimeout);
                    saveTimeout = setTimeout(() => {
                        saveCurrentResponse();
                    }, 2000); // Auto-save after 2 seconds of no typing
                });
            }
        }
        
        function displayAITips(tips) {
            const container = document.getElementById('ai-coaching-content');
            let html = '';
            
                         if (tips.conversation_starters?.length) {
                 html += `
                     <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-4 mb-4">
                         <h3 class="font-semibold mb-3 text-gray-900 dark:text-white">💬 Conversation Starters</h3>
                         <ul class="space-y-2 text-sm text-gray-600 dark:text-gray-300">
                             ${tips.conversation_starters.map(tip => `<li>• ${tip}</li>`).join('')}
                         </ul>
                     </div>
                 `;
             }
             
             if (tips.follow_up_questions?.length) {
                 html += `
                     <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-4 mb-4">
                         <h3 class="font-semibold mb-3 text-gray-900 dark:text-white">❓ Follow-up Questions</h3>
                         <ul class="space-y-2 text-sm text-gray-600 dark:text-gray-300">
                             ${tips.follow_up_questions.map(tip => `<li>• ${tip}</li>`).join('')}
                         </ul>
                     </div>
                 `;
             }
            
            container.innerHTML = html;
        }
        
        function navigateToQuestion(direction) {
            // Save current response before navigating
            saveCurrentResponse();
            
            const endpoint = direction === 'next' ? 'next-question' : 'previous-question';
            
            fetch(`/intake-calls/${callId}/${endpoint}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Reload page to show new question
                    location.reload();
                } else {
                    showNotification(data.message || 'Unable to navigate', 'error');
                }
            })
            .catch(error => {
                showNotification('Navigation failed', 'error');
            });
        }
        
        function saveCurrentResponse() {
            const response = document.getElementById('current-response').value;
            if (!response.trim() || !currentQuestionId) return;
            
            fetch(`/intake-calls/${callId}/save-response`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    question_id: currentQuestionId,
                    response: response
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success && data.auto_saved) {
                    showNotification('Response auto-saved', 'success');
                }
            });
        }
        
        function completeCall() {
            if (confirm('Are you sure you want to complete this intake call?')) {
                const notes = document.getElementById('call-notes').value;
                
                fetch(`/intake-calls/${callId}/complete`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        completion_status: 'full',
                        call_notes: notes,
                        follow_up_required: false
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification('Intake call completed successfully!');
                        setTimeout(() => {
                            window.location.href = data.redirect_url || '/intake-calls';
                        }, 1500);
                    }
                });
            }
        }
        
        function showNotification(message, type = 'success') {
            const notification = document.createElement('div');
            const bgColor = type === 'error' ? 'bg-red-500' : 'bg-green-500';
            notification.className = `fixed top-4 right-4 ${bgColor} text-white p-4 rounded z-50 shadow-lg`;
            notification.textContent = message;
            document.body.appendChild(notification);
            
            setTimeout(() => notification.remove(), 3000);
        }
    </script>
    @endpush
</x-app-with-sidebar> 