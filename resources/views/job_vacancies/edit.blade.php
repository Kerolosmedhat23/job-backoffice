<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Job vacancy') }}
        </h2>
    </x-slot>
     <div class=" overflow-x-auto py-6">
        <div class="max-w-2xl mx-auto p-6 bg-white shadow-md sm:rounded-lg">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{-- // view content goes here --}}
                    <h1 class="text-2xl font-bold mb-6">Edit Job Vacancy</h1>
                    <form action="{{ route('job_vacancies.update', ['job_vacancy' => $jobVacancy->id, 'redirectToList' => request()->query('redirectToList')]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        {{-- job vacancy details --}}
                        <div class="mb-4">
                            {{-- enter job vacancy details --}}


                            <label for="title" class="block text-gray-700 text-sm font-bold mb-2">Job Vacancy title:</label>
                            <input value="{{ old('title', $jobVacancy->title) }}" type="text" name="title" id="title" 
                            class="{{ $errors->has('title') ? 'outline-red-500 outline-2' : '' }} shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight  " >
                            @error('title')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>  
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="description" class="block text-gray-700 text-sm font-bold mb-2">Description:</label>
                            <textarea name="description" id="description" 
                            class="{{ $errors->has('description') ? 'outline-red-500 outline-2' : '' }} shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight  " >{{ old('description', $jobVacancy->description) }}</textarea>
                            @error('description')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>  
                            @enderror
                        </div>
                        <div class="mb-4">
                            
                            <label for="salary" class="block text-gray-700 text-sm font-bold mb-2">salary:</label>
                            <input value="{{ old('salary', $jobVacancy->salary) }}" type="text" name="salary" id="salary" 
                            class="{{ $errors->has('salary') ? 'outline-red-500 outline-2' : '' }} shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight  " >
                    
                            @error('salary')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>  
                            @enderror
                            </select>
                        </div>
  
                        <div class="mb-4">
                            <label for="location" class="block text-gray-700 text-sm font-bold mb-2">Location:</label>
                            <input value="{{ old('location', $jobVacancy->location) }}" type="text" name="location" id="location" 
                            class="{{ $errors->has('location') ? 'outline-red-500 outline-2' : '' }} shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight  " >
                            @error('location')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>  
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="employment_type" class="block text-gray-700 text-sm font-bold mb-2">Employment Type:</label>
                            <select name="employment_type" id="employment_type" 
                            class="{{ $errors->has('employment_type') ? 'outline-red-500 outline-2' : '' }} shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight  " >
                                <option value="">Select Employment Type</option>
                                <option value="Full-time" {{ old('employment_type', $jobVacancy->employment_type) == 'Full-time' ? 'selected' : '' }}>Full-time</option>
                                <option value="Part-time" {{ old('employment_type', $jobVacancy->employment_type) == 'Part-time' ? 'selected' : '' }}>Part-time</option>
                                <option value="Contract" {{ old('employment_type', $jobVacancy->employment_type) == 'Contract' ? 'selected' : '' }}>Contract</option>
                                <option value="Hybrid" {{ old('employment_type', $jobVacancy->employment_type) == 'Hybrid' ? 'selected' : '' }}>Hybrid</option>
                                <option value="Remote" {{ old('employment_type', $jobVacancy->employment_type) == 'Remote' ? 'selected' : '' }}>Remote</option>
                            </select>
                            @error('employment_type')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                            @enderror   
                        </div>
                        {{-- company select dropdown --}}
                        <div class="mb-4">
                            <label for="company_id" class="block text-gray-700 text-sm font-bold mb-2">Company:</label>
                            <select name="company_id" id="company_id"
                                class="{{ $errors->has('company_id') ? 'outline-red-500 outline-2' : '' }} shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight  " >
                                    <option value="">Select a Company</option>
                                    @foreach ($companies as $company)
                                        <option value="{{ $company->id }}" {{ old('company_id', $jobVacancy->company_id) == $company->id ? 'selected' : '' }}>
                                            {{ $company->name }}
                                        </option>
                                    @endforeach 
                            </select>
                            @error('company_id')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                        {{-- job category select dropdown --}}
                        <div class="mb-4">
                            <label for="category_id" class="block text      -gray-700 text-sm font-bold mb-2">Job Category:</label>
                            <select name="category_id" id="category_id"
                                class="{{ $errors->has('category_id') ? 'outline-red-500 outline-2' : '' }} shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight  " >
                                    <option value="">Select a Job Category</option>
                                    @foreach ($jobCategories as $jobCategory)
                                        <option value="{{ $jobCategory->id }}" {{ old('category_id', $jobVacancy->category_id) == $jobCategory->id ? 'selected' : '' }}>
                                            {{ $jobCategory->name }}
                                        </option>
                                    @endforeach 
                            </select>
                            @error('category_id')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>  
                            @enderror
                        </div>
                        <div class="flex items-center justify-between">
                         <a href="{{ route('job_vacancies.index') }}" class="mr-4 text-gray-700 hover:text-gray-900 font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                            Cancel
                        </a>
                        {{-- submit button --}}
                        <div class="flex items-center justify-between">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Edit Job Vacancy
                            </button>   
                        </div>
                        </div>
                        {{-- end job vacancy details --}}         
                        {{-- cancel button             --}}

                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>