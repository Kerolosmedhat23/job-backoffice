@php
$formaction = auth()->user()->role =='admin' ? route('companies.update', $company->id) : route('my-company.update');
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit company') }}
        </h2>
    </x-slot>
     <div class=" overflow-x-auto py-6">
        <div class="max-w-2xl mx-auto p-6 bg-white shadow-md sm:rounded-lg">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{-- // view content goes here --}}
                    <h1 class="text-2xl font-bold mb-6">Edit company</h1>

                    <form action="{{ $formaction }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Company Name:</label>
                            <input value="{{ old('name', $company->name) }}" type="text" name="name" id="name" 
                            class="{{ $errors->has('name') ? 'outline-red-500 outline-2' : '' }} shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight  " >
                            @error('name')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>  
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="address" class="block text-gray-700 text-sm font-bold mb-2">Address:</label>
                            <input value="{{ old('address', $company->address) }}" type="text" name="address" id="address" 
                            class="{{ $errors->has('address') ? 'outline-red-500 outline-2' : '' }} shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight  " >
                            @error('address')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>  
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="industry" class="block text-gray-700 text-sm font-bold mb-2">Industry:</label>
                            <input value="{{ old('industry', $company->industry) }}" type="text" name="industry" id="industry" 
                            class="{{ $errors->has('industry') ? 'outline-red-500 outline-2' : '' }} shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight  " >
                            @error('industry')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>  
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="website" class="block text-gray-700 text-sm font-bold mb-2">Website:</label>
                            <input value="{{ old('website', $company->website) }}" type="text" name="website" id="website" 
                            class="{{ $errors->has('website') ? 'outline-red-500 outline-2' : '' }} shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight  " >
                            @error('website')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>  
                            @enderror
                        </div>  
                        {{-- edit owner password --}}
                        <div class="mb-4">
                            <label for="password" class="block text-gray-700 text-sm font-bold mb-2">Owner Password (leave blank to keep current password):</label>
                            <input type="password" name="password" id="password" 
                            class="{{ $errors->has('password') ? 'outline-red-500 outline-2' : '' }} shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight  " >
                            @error('password')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>  
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="password_confirmation" class="block text-gray-700 text-sm font-bold mb-2">Confirm Password:</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" 
                            class="{{ $errors->has('password_confirmation') ? 'outline-red-500 outline-2' : '' }} shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight  " >
                        </div>
                        
                        <div class="flex items-center space-x-4 justify-end">
                            @if(auth()->user()->role =='admin')

                            <a href="{{ route('companies.index') }}" class="mr-4 text-gray-700 hover:text-gray-900">Cancel</a>
                            @else
                             <a href="{{ route('my-company.show') }}" class="mr-4 text-gray-700 hover:text-gray-900">Cancel</a>
                            @endif
                            
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Update Company
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>