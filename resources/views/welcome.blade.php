<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>GRMV - Global Recruiters of Moon Valley</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600" rel="stylesheet" />

        <!-- Styles / Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] flex p-6 lg:p-8 items-center justify-center min-h-screen flex-col">
        <div class="w-full max-w-4xl mx-auto">
            <header class="w-full mb-8">
                <div class="flex items-center justify-between">
                    <div class="text-3xl font-semibold text-[#0F4C81] dark:text-[#6B9AC4]">GRMV</div>
                    
                    <nav class="flex items-center gap-4">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="px-5 py-1.5 border border-[#0F4C81] text-[#0F4C81] hover:bg-[#0F4C81] hover:text-white dark:border-[#6B9AC4] dark:text-[#6B9AC4] dark:hover:bg-[#6B9AC4] dark:hover:text-[#0a0a0a] rounded-sm transition-colors duration-200">
                                    Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="px-5 py-1.5 border border-[#0F4C81] text-[#0F4C81] hover:bg-[#0F4C81] hover:text-white dark:border-[#6B9AC4] dark:text-[#6B9AC4] dark:hover:bg-[#6B9AC4] dark:hover:text-[#0a0a0a] rounded-sm transition-colors duration-200">
                                    Log in
                                </a>

                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="px-5 py-1.5 bg-[#0F4C81] text-white hover:bg-[#0a3a65] dark:bg-[#6B9AC4] dark:text-[#0a0a0a] dark:hover:bg-[#5989b3] rounded-sm transition-colors duration-200">
                                        Register
                                    </a>
                                @endif
                            @endauth
                        @endif
                    </nav>
                </div>
            </header>

            <main class="flex flex-col lg:flex-row gap-10 py-10">
                <div class="lg:w-1/2 flex flex-col justify-center">
                    <h1 class="text-4xl font-bold mb-4 text-[#0F4C81] dark:text-[#6B9AC4]">
                        Candidate Profile Automation
                    </h1>
                    <p class="text-lg mb-6 text-gray-700 dark:text-gray-300">
                        Streamline your recruitment process with our comprehensive candidate management system. 
                        Import resumes, track profiles, and match candidates to job listings with ease.
                    </p>
                    <div class="flex gap-4">
                        <a href="{{ route('login') }}" class="px-6 py-3 bg-[#0F4C81] text-white hover:bg-[#0a3a65] dark:bg-[#6B9AC4] dark:text-[#0a0a0a] dark:hover:bg-[#5989b3] rounded-sm transition-colors duration-200">
                            Get Started
                        </a>
                    </div>
                </div>
                <div class="lg:w-1/2 flex justify-center items-center">
                    <div class="w-full max-w-md aspect-video bg-[#EF6C00] dark:bg-[#d56000] rounded-lg flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-32 h-32 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                </div>
            </main>

            <footer class="mt-10 pt-6 border-t border-gray-200 dark:border-gray-800">
                <div class="flex justify-between items-center">
                    <div class="text-sm text-gray-600 dark:text-gray-400">
                        &copy; {{ date('Y') }} Global Recruiters of Moon Valley
                    </div>
                    <div class="text-sm text-gray-600 dark:text-gray-400">
                        Candidate Profile Automation
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
