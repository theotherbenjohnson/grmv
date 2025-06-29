<x-app-with-sidebar>
    <x-slot name="title">
        Intake Call - {{ $call->candidate->full_name }}
    </x-slot>

    <!-- Call Header -->
    <div class="bg-white shadow-sm border-b px-6 py-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <h1 class="text-2xl font-semibold text-gray-900">
                    📞 Intake Call - {{ $call->candidate->full_name }}
                </h1>
                <span class="px-3 py-1 rounded-full text-sm font-medium {{ $call->getStatusColor() }}">
                    {{ $call->getStatusName() }}
                </span>
            </div>
            
            <!-- Call Controls -->
            <div class="flex items-center space-x-3">
                <!-- Timer -->
                <div id="call-timer" class="text-lg font-mono bg-gray-100 px-3 py-2 rounded">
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
    <div class="flex h-screen bg-gray-50">
        <!-- Questions Side -->
        <div class="w-1/2 bg-white border-r flex flex-col">
            <div class="bg-gray-50 px-6 py-4 border-b">
                <h2 class="text-lg font-semibold">
                    Question {{ $call->getCurrentQuestionNumber() }} of {{ $questions->count() }}
                </h2>
            </div>
            
            <div class="flex-1 p-6 overflow-y-auto">
                @if($currentQuestion)
                    <div class="space-y-6">
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <h3 class="text-lg font-medium text-blue-900 mb-2">{{ $currentQuestion->question }}</h3>
                            @if($currentQuestion->description)
                                <p class="text-sm text-blue-700">{{ $currentQuestion->description }}</p>
                            @endif
                        </div>
                        
                        <div class="space-y-4">
                            <label class="block text-sm font-medium text-gray-700">
                                Candidate's Response
                            </label>
                            
                            <textarea id="current-response" rows="6" 
                                      class="w-full px-3 py-2 border rounded-md focus:ring-blue-500 focus:border-blue-500" 
                                      placeholder="Type response here...">{{ $existingResponses[$currentQuestion->key] ?? '' }}</textarea>
                            
                            <button id="save-response-btn" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded">
                                Save Response
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </div>
        
        <!-- AI Coaching Side -->
        <div class="w-1/2 bg-gray-50 flex flex-col">
            <div class="bg-purple-600 px-6 py-4 text-white">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold">AI Coaching Assistant</h2>
                    <button id="get-ai-tips-btn" class="px-3 py-2 bg-white bg-opacity-20 text-white rounded">
                        Get Tips
                    </button>
                </div>
            </div>
            
            <div id="ai-coaching-content" class="flex-1 p-6 overflow-y-auto">
                <div class="bg-white rounded-lg p-4">
                    <h3 class="font-semibold mb-3">General Tips</h3>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li>• Listen actively and take notes</li>
                        <li>• Ask follow-up questions</li>
                        <li>• Build rapport first</li>
                    </ul>
                </div>
            </div>
            
            <!-- Notes Section -->
            <div class="border-t bg-white p-4">
                <h3 class="font-semibold mb-3">Call Notes</h3>
                <textarea id="call-notes" rows="3" 
                          class="w-full px-3 py-2 border rounded-md text-sm" 
                          placeholder="Add notes...">{{ $call->call_notes }}</textarea>
                <button id="save-notes-btn" class="mt-2 px-3 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded text-sm">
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
            document.getElementById('save-response-btn')?.addEventListener('click', function() {
                const response = document.getElementById('current-response').value;
                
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
                    if (data.success) {
                        showNotification('Response saved');
                    }
                });
            });
            
            // Get AI tips
            document.getElementById('get-ai-tips-btn')?.addEventListener('click', function() {
                if (!currentQuestionId) return;
                
                fetch(`/intake-calls/${callId}/ai-tips/${currentQuestionId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        displayAITips(data.tips);
                    }
                });
            });
        }
        
        function displayAITips(tips) {
            const container = document.getElementById('ai-coaching-content');
            let html = '';
            
            if (tips.conversation_starters?.length) {
                html += `
                    <div class="bg-white rounded-lg p-4 mb-4">
                        <h3 class="font-semibold mb-3">💬 Conversation Starters</h3>
                        <ul class="space-y-2 text-sm">
                            ${tips.conversation_starters.map(tip => `<li>• ${tip}</li>`).join('')}
                        </ul>
                    </div>
                `;
            }
            
            if (tips.follow_up_questions?.length) {
                html += `
                    <div class="bg-white rounded-lg p-4 mb-4">
                        <h3 class="font-semibold mb-3">❓ Follow-up Questions</h3>
                        <ul class="space-y-2 text-sm">
                            ${tips.follow_up_questions.map(tip => `<li>• ${tip}</li>`).join('')}
                        </ul>
                    </div>
                `;
            }
            
            container.innerHTML = html;
        }
        
        function showNotification(message) {
            const notification = document.createElement('div');
            notification.className = 'fixed top-4 right-4 bg-green-500 text-white p-4 rounded z-50';
            notification.textContent = message;
            document.body.appendChild(notification);
            
            setTimeout(() => notification.remove(), 3000);
        }
    </script>
    @endpush
</x-app-with-sidebar> 