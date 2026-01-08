<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Job Category') }}
        </h2>
    </x-slot>
     <div class=" overflow-x-auto py-6">
        <div class="max-w-2xl mx-auto p-6 bg-white shadow-md sm:rounded-lg">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{-- // view content goes here --}}
                    <h1 class="text-2xl font-bold mb-6">Edit Job Category</h1>
                    <form action="{{ route('job_categories.update', $jobcategory->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Category Name:</label>
                            <input value="{{ old('name', $jobcategory->name) }}" type="text" name="name" id="name" 
                            class="{{ $errors->has('name') ? 'outline-red-500 outline-2' : '' }} shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight  " >
                            @error('name')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>  
                            @enderror
                        </div>
                        <div class="flex items-center space-x-4 justify-end">
                            <a href="{{ route('job_categories.index') }}" class="mr-4 text-gray-700 hover:text-gray-900">Cancel</a>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Update Category
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>