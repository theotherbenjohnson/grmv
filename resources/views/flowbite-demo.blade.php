<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Flowbite Components Demo') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg p-6">
                <h2 class="text-2xl font-bold mb-6">Flowbite Components for GRMV</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                    <!-- Card Example -->
                    <x-flowbite.card>
                        <x-slot name="icon">
                            <svg class="w-6 h-6 text-primary-600 dark:text-primary-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM10 15a1 1 0 1 1 0-2 1 1 0 0 1 0 2Zm1-4a1 1 0 0 1-2 0V6a1 1 0 0 1 2 0v5Z"/>
                            </svg>
                        </x-slot>
                        <x-slot name="title">Card with Icon</x-slot>
                        This is a sample card component with an icon. You can use this for displaying candidate information, job listings, or statistics.
                        <x-slot name="footer">
                            <x-flowbite.button size="sm">View Details</x-flowbite.button>
                        </x-slot>
                    </x-flowbite.card>
                    
                    <!-- Simple Card -->
                    <x-flowbite.card>
                        <x-slot name="title">Simple Card</x-slot>
                        A basic card without an icon. Perfect for displaying content in a clean, organized manner.
                    </x-flowbite.card>
                    
                    <!-- Card with Custom Classes -->
                    <x-flowbite.card class="border-l-4 border-l-blue-500">
                        <x-slot name="title">Custom Styled Card</x-slot>
                        This card has custom styling with a blue left border. You can customize cards to indicate different types of content or status.
                    </x-flowbite.card>
                </div>
                
                <h3 class="text-xl font-bold mb-4">Button Examples</h3>
                <div class="flex flex-wrap gap-4 mb-8">
                    <x-flowbite.button>Default Button</x-flowbite.button>
                    <x-flowbite.button color="green">Success Button</x-flowbite.button>
                    <x-flowbite.button color="red">Danger Button</x-flowbite.button>
                    <x-flowbite.button color="yellow">Warning Button</x-flowbite.button>
                    <x-flowbite.button color="purple">Info Button</x-flowbite.button>
                    <x-flowbite.button color="gray">Secondary Button</x-flowbite.button>
                </div>
                
                <h3 class="text-xl font-bold mb-4">Button Sizes</h3>
                <div class="flex flex-wrap items-center gap-4 mb-8">
                    <x-flowbite.button size="xs">Extra Small</x-flowbite.button>
                    <x-flowbite.button size="sm">Small</x-flowbite.button>
                    <x-flowbite.button size="md">Medium</x-flowbite.button>
                    <x-flowbite.button size="lg">Large</x-flowbite.button>
                    <x-flowbite.button size="xl">Extra Large</x-flowbite.button>
                </div>
                
                <h3 class="text-xl font-bold mb-4">Modal Example</h3>
                <div class="mb-8">
                    <x-flowbite.modal id="default-modal" title="Default Modal">
                        <x-slot name="trigger">
                            <x-flowbite.button>Open Modal</x-flowbite.button>
                        </x-slot>
                        
                        <p class="text-base leading-relaxed text-gray-500 dark:text-gray-400">
                            This is a sample modal that can be used for various purposes in your application, such as confirmation dialogs, forms, or displaying detailed information.
                        </p>
                        <p class="text-base leading-relaxed text-gray-500 dark:text-gray-400 mt-4">
                            You can customize the size, content, and behavior of the modal to suit your needs.
                        </p>
                        
                        <x-slot name="footer">
                            <x-flowbite.button data-modal-hide="default-modal" color="gray">Cancel</x-flowbite.button>
                            <x-flowbite.button data-modal-hide="default-modal">Confirm</x-flowbite.button>
                        </x-slot>
                    </x-flowbite.modal>
                    
                    <x-flowbite.modal id="large-modal" title="Large Modal" size="xl">
                        <x-slot name="trigger">
                            <x-flowbite.button class="ml-4">Open Large Modal</x-flowbite.button>
                        </x-slot>
                        
                        <p class="text-base leading-relaxed text-gray-500 dark:text-gray-400">
                            This is a larger modal that provides more space for content. It's useful for displaying forms, tables, or other complex information.
                        </p>
                        
                        <x-slot name="footer">
                            <x-flowbite.button data-modal-hide="large-modal" color="gray">Cancel</x-flowbite.button>
                            <x-flowbite.button data-modal-hide="large-modal">Confirm</x-flowbite.button>
                        </x-slot>
                    </x-flowbite.modal>
                </div>
                
                <div class="mt-8 pt-8 border-t border-gray-200 dark:border-gray-700">
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        These are just a few examples of the components available with Flowbite. For more components and customization options, 
                        visit the <a href="https://flowbite.com/docs/components/alerts/" class="text-blue-600 hover:underline dark:text-blue-500" target="_blank">Flowbite documentation</a>.
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 