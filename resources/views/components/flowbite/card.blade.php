<div {{ $attributes->merge(['class' => 'max-w-sm p-6 bg-white border border-gray-200 rounded-lg shadow dark:bg-gray-800 dark:border-gray-700']) }}>
    @if (isset($icon))
        <div class="flex items-center justify-center w-10 h-10 mb-4 rounded-full bg-primary-100 dark:bg-primary-900">
            {{ $icon }}
        </div>
    @endif
    
    @if (isset($title))
        <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white">{{ $title }}</h5>
    @endif
    
    <div class="mb-3 font-normal text-gray-700 dark:text-gray-400">
        {{ $slot }}
    </div>
    
    @if (isset($footer))
        <div class="mt-4">
            {{ $footer }}
        </div>
    @endif
</div> 