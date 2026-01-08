<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __($company->name) }}
        </h2>
    </x-slot>
    {{-- make the horizontal content area on large screens --}}
<div class="overflow-x-auto min-w-full p-6 flex flex-col lg:flex-row gap-6">

    {{-- ================= Company Details ================= --}}
    <div class="w-full lg:w-1/3 p-6 bg-white shadow-md sm:rounded-lg">

        <h1 class="text-2xl font-bold mb-6">Company Details</h1>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                <strong>Company Name:</strong>
            </label>
            <p class="text-gray-900 text-lg">{{ $company->name }}</p>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                <strong>Address:</strong>
            </label>
            <p class="text-gray-900 text-lg">{{ $company->address }}</p>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                <strong>Industry:</strong>
            </label>
            <p class="text-gray-900 text-lg">{{ $company->industry }}</p>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                <strong>Website:</strong>
            </label>
            <a href="{{ $company->website }}" target="_blank"
               class="text-blue-600 underline">
                {{ $company->website }}
            </a>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                <strong>Owner Name:</strong>
            </label>
            <p class="text-black font-bold text-lg">
                {{ $company->owner->name }}
            </p>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                <strong>Owner Name:</strong>
            </label>
            <p class="text-black font-bold text-lg">
                {{ $company->owner->email }}
            </p>
        </div>
    </div>

    {{-- ================= Jobs & Applicants ================= --}}
   @if (auth()->user()->role =='admin')
    <div class="w-full lg:w-2/3 p-6 bg-white shadow-md sm:rounded-lg">

        {{-- Buttons --}}


        {{-- Tabs --}} 
    
    
        <div class="mb-6">
            <ul class="flex space-x-4 border-b">
                <li>
                    <a href="{{ route('companies.show', ['company' => $company->id, 'tab' => 'jobs']) }}"
                       class="{{ request('tab')=='jobs'|| !request('tab')
                       ? 'text-blue-500 border-b-2 border-blue-500'
                       : 'text-gray-500 hover:text-blue-500 border-b-2 border-transparent hover:border-blue-500' }}
                       inline-block py-2 px-4 font-semibold">
                        Jobs
                    </a>
                </li>

                <li>
                    <a href="{{ route('companies.show', ['company' => $company->id, 'tab' => 'applicants']) }}"
                       class="{{ request('tab')=='applicants'
                       ? 'text-blue-500 border-b-2 border-blue-500'
                       : 'text-gray-500 hover:text-blue-500 border-b-2 border-transparent hover:border-blue-500' }}
                       inline-block py-2 px-4 font-semibold">
                        Applicants
                    </a>
                </li>
            </ul>
        </div>

        {{-- Tab Content --}}
        <div>
            {{-- Jobs --}}
            <div class="{{ request('tab')=='jobs'|| !request('tab') ? 'block' : 'hidden' }}">
                <h3 class="text-lg font-semibold mb-4">Jobs</h3>
                <table class="min-w-full border">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 border">Job Title</th>
                            <th class="px-4 py-2 border">Location</th>
                            <th class="px-4 py-2 border">Type</th>
                            <th class="px-4 py-2 border">action</th>

                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($company->jobVacancies as $job)
                            <tr>
                                <td class="px-4 py-2 border">{{ $job->title }}</td>
                                <td class="px-4 py-2 border">{{ $job->location }}</td>
                                <td class="px-4 py-2 border">{{ $job->employment_type }}</td>
                                <td class="px-4 py-2 border">
                                    <a href="{{ route('job_vacancies.show', $job->id) }}"
                                       class="text-blue-600 hover:text-blue-900">
                                        View
                                    </a>
                            </tr>
                        @endforeach
                </table>
            </div>
            {{-- Applicants --}}
            <div class="{{ request('tab')=='applicants' ? 'block' : 'hidden' }}">
                <h3 class="text-lg font-semibold mb-4">Applicants</h3>
                <table class="min-w-full border">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 border">applicant name</th>
                            <th class="px-4 py-2 border">job title</th>
                            <th class="px-4 py-2 border">status</th>
                            <th class="px-4 py-2 border">action</th>    
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($company->applications as $application)
                                <tr>
                                    <td class="px-4 py-2 border">{{ $application->user->name }}</td>
                                    <td class="px-4 py-2 border">{{ $application->jobvacancy->title ?? 'N/A' }}</td>
                                    <td class="px-4 py-2 border">{{ $application->status }}</td>
                                    <td class="px-4 py-2 border">
                                        <a href="{{ route('job_applications.show', $application->id) }}"
                                           class="text-blue-600 hover:text-blue-900">
                                            View
                                        </a>

                                </tr>
                     
                        @endforeach
                </table>
            </div>
        </div>


    </div>
@endif
</div>
{{-- make buttons under the tabs to navigate back to companies index and to edit the company --}}
<div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mb    -6">
        <div class="flex justify-end space-x-4 mb-6">
            @if(auth()->user()->role =='company-owner')
            <a href="{{ route('my-company.edit') }}"
               class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Edit Company
            </a>
            @else
            <a href="{{ route('companies.edit', $company->id) }}"
               class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Edit Company
            </a>
            @endif
@if(auth()->user()->role =='admin')
            <form action="{{ route('companies.destroy', $company->id) }}"
                  method="POST"
                  onsubmit="return confirm('Are you sure you want to delete this company?');">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                    Delete Company
                </button>
            </form>
@endif
@if(auth()->user()->role =='admin')
            <a href="{{ route('companies.index') }}"
               class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Back
            </a>
@endif
        </div>
</div>

</x-app-layout>