<x-app-with-sidebar>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-white leading-tight">
                Create New Profile
                @if(isset($candidate))
                    for {{ $candidate->first_name }} {{ $candidate->last_name }}
                @endif
            </h2>
            
            <!-- Step indicator -->
            <div class="hidden sm:flex items-center space-x-4">
                <div class="flex items-center">
                    <div class="flex items-center space-x-2">
                        <!-- Step 1: Candidate -->
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full {{ $step === 'candidate' ? 'bg-blue-600 text-white' : ($step === 'documents' || $step === 'intake' || $step === 'generation' ? 'bg-green-600 text-white' : 'bg-gray-300 text-gray-600') }} flex items-center justify-center text-sm font-medium">
                                1
                            </div>
                            <span class="ml-2 text-sm text-gray-600 dark:text-gray-300">Candidate</span>
                        </div>
                        
                        <div class="w-6 h-0.5 {{ $step === 'documents' || $step === 'intake' || $step === 'generation' ? 'bg-green-600' : 'bg-gray-300' }}"></div>
                        
                        <!-- Step 2: Documents -->
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full {{ $step === 'documents' ? 'bg-blue-600 text-white' : ($step === 'intake' || $step === 'generation' ? 'bg-green-600 text-white' : 'bg-gray-300 text-gray-600') }} flex items-center justify-center text-sm font-medium">
                                2
                            </div>
                            <span class="ml-2 text-sm text-gray-600 dark:text-gray-300">Documents</span>
                        </div>
                        
                        <div class="w-6 h-0.5 {{ $step === 'intake' || $step === 'generation' ? 'bg-green-600' : 'bg-gray-300' }}"></div>
                        
                        <!-- Step 3: Intake -->
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full {{ $step === 'intake' ? 'bg-blue-600 text-white' : ($step === 'generation' ? 'bg-green-600 text-white' : 'bg-gray-300 text-gray-600') }} flex items-center justify-center text-sm font-medium">
                                3
                            </div>
                            <span class="ml-2 text-sm text-gray-600 dark:text-gray-300">Intake</span>
                        </div>
                        
                        <div class="w-6 h-0.5 {{ $step === 'generation' ? 'bg-green-600' : 'bg-gray-300' }}"></div>
                        
                        <!-- Step 4: Generation -->
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full {{ $step === 'generation' ? 'bg-blue-600 text-white' : 'bg-gray-300 text-gray-600' }} flex items-center justify-center text-sm font-medium">
                                4
                            </div>
                            <span class="ml-2 text-sm text-gray-600 dark:text-gray-300">Generation</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if ($errors->any())
                <div class="mb-6 bg-red-50 dark:bg-red-900/50 border border-red-200 dark:border-red-700 text-red-700 dark:text-red-300 px-4 py-3 rounded relative" role="alert">
                    <strong class="font-bold">There were some problems with your input:</strong>
                    <ul class="mt-2 ml-4 list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                @if($step === 'candidate')
                    @include('profiles.steps.candidate', ['candidates' => $candidates])
                @elseif($step === 'documents')
                    @include('profiles.steps.documents', ['profile' => $profile, 'existingDocuments' => $existingDocuments])
                @elseif($step === 'intake')
                    @include('profiles.steps.intake', ['profile' => $profile, 'intakeQuestions' => $intakeQuestions, 'existingResponses' => $existingResponses])
                @elseif($step === 'generation')
                    @include('profiles.steps.generation', ['profile' => $profile, 'existingDocuments' => $existingDocuments])
                @endif
            </div>
        </div>
    </div>
</x-app-with-sidebar> 