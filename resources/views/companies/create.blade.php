<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Add Job company') }}
        </h2>
    </x-slot>
     <div class=" overflow-x-auto py-6">
        <div class="max-w-2xl mx-auto p-6 bg-white shadow-md sm:rounded-lg">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{-- // view content goes here --}}
                    <h1 class="text-2xl font-bold mb-6">Create new Company</h1>
                    <form action="{{ route('companies.store') }}" method="POST">
                        @csrf
                        {{-- company details --}}
                        <div class="mb-4">
                            {{-- enter company details --}}


                            <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Company Name:</label>
                            <input value="{{ old('name') }}" type="text" name="name" id="name" 
                            class="{{ $errors->has('name') ? 'outline-red-500 outline-2' : '' }} shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight  " >
                            @error('name')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>  
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="address" class="block text-gray-700 text-sm font-bold mb-2">Address:</label>
                            <input value="{{ old('address') }}" type="text" name="address" id="address" 
                            class="{{ $errors->has('address') ? 'outline-red-500 outline-2' : '' }} shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight  " >
                            @error('address')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>  
                            @enderror
                        </div>
                        <div class="mb-4">
                            
                            <label for="industry" class="block text-gray-700 text-sm font-bold mb-2">Industry:</label>
                            <select value="{{ old('industry') }}" type="text" name="industry" id="industry" 
                            class="{{ $errors->has('industry') ? 'outline-red-500 outline-2' : '' }} shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight  " >
                            @foreach ($industries as $industry)
                                <option value="{{ $industry }}">{{ $industry }}</option>
                            
                            @endforeach
                            @error('industry')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>  
                            @enderror
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="website" class="block text-gray-700 text-sm font-bold mb-2">Website(optional):</label>
                            <input value="{{ old('website') }}" type="text" name="website" id="website" 
                            class="{{ $errors->has('website') ? 'outline-red-500 outline-2' : '' }} shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight  " >
                            @error('website')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>  
                            @enderror
                        </div>  
                        {{-- company owner --}}
                               <div class="mb-4">
                            <label for="owner_name" class="block text-gray-700 text-sm font-bold mb-2">Owner Name</label>
                            <input value="{{ old('owner_name') }}" type="text" name="owner_name" id="owner_name" 
                            class="{{ $errors->has('owner_name') ? 'outline-red-500 outline-2' : '' }} shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight  " >
                            @error('owner_name')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>  
                            @enderror
                            <div class="mb-4">
                            <label for="owner_email" class="block text-gray-700 text-sm font-bold mb-2">Owner email</label>
                            <input value="{{ old('owner_email') }}" type="text" name="owner_email" id="owner_email" 
                            class="{{ $errors->has('owner_email') ? 'outline-red-500 outline-2' : '' }} shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight  " >
                            @error('owner_email')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>  
                            @enderror
                        </div> 
                      {{-- owner password --}}
                   
            <div class="relative">
                <label for="password" class="block text-gray-700 text-sm font-bold mb-2">Owner Password</label>
                <div x-data="{ show: false }" class="relative">
                <x-text-input id="owner_password" class="block mt-1 w-full pr-10" x-bind:type="show ? 'text' : 'password'"
                    name="owner_password" required autocomplete="current-password" />

                <!-- Eye Icon for Show/Hide Password -->
                <button type="button" class="absolute inset-y-0 right-2 flex items-center text-gray-500"
                    @click="show = !show">
                    <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.478 0-8.268-2.943-9.542-7z" />
                    </svg>

                    <svg x-show="show" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13.875 18.825a9.56 9.56 0 01-1.875.175c-4.478 0-8.268-2.943-9.542-7 1.002-3.364 3.843-6 7.542-7.575M15 12a3 3 0 00-6 0 3 3 0 006 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18" />
                    </svg>
                </button>
            </div>
            @error('password')
                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>  
            @enderror
        </div>
                        {{-- submit button --}}
                        <div class="flex items-center space-x-4 justify-end">
                            <a href="{{ route('companies.index') }}" class="mr-4 text-gray-700 hover:text-gray-900">Cancel</a>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Create company
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>