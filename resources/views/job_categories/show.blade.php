<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('show Job Category') }}
        </h2>
    </x-slot>
        <div class=" overflow-x-auto py-6">
            <div class="max-w-2xl mx-auto p-6 bg-white shadow-md sm:rounded-lg">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        {{-- // view content goes here --}}
                        <h1 class="text-2xl font-bold mb-6">Job Category Details</h1>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Category Name:</label>
                            <p class="text-gray-900 text-lg">{{ $jobcategory->name }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Created At:</label>
                            <p class="text-gray-900 text-lg">{{ $jobcategory->created_at->format('Y-m-d') }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Updated At:</label>
                            <p class="text-gray-900 text-lg">{{ $jobcategory->updated_at->format('Y-m-d') }}</p>
                        </div>
                        <div class="flex items          
                                justify-end">
                                <a href="{{ route('job_categories.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                    Back to Categories
                                </a>    
                        </div>
                    </div>
                </div>
            </div>
        </div>
</x-app-layout>