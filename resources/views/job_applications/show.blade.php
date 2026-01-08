<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $jobApplication->user->name }}'s Application for {{ $jobApplication->jobVacancy->title }}
        </h2>
    </x-slot>

    @php
        $activeTab = request('tab', 'Resume');
    @endphp

    {{-- Main Container --}}
    <div class="overflow-x-auto min-w-full p-6 flex flex-col lg:flex-row gap-6">

        {{-- ================= Job Vacancy Details ================= --}}
        <div class="w-full lg:w-1/3 p-6 bg-white shadow-md rounded-lg">

            <h1 class="text-2xl font-bold mb-6">Job Application Details</h1>

            <div class="mb-4">
                <strong>Job Vacancy Name:</strong>
                <p class="text-lg">{{ $jobApplication->jobVacancy->title }}</p>
            </div>

            <div class="mb-4">
                <strong>Address:</strong>
                <p class="text-lg">{{ $jobApplication->jobVacancy->location }}</p>
            </div>

            <div class="mb-4">
                <strong>Description:</strong>
                <p class="text-lg">{{ $jobApplication->jobVacancy->description }}</p>
            </div>

            <div class="mb-4">
                <strong>Company:</strong><br>
                <a href="{{ $jobApplication->jobVacancy->companies->website }}" target="_blank"
                   class="text-blue-600 underline">
                    {{ $jobApplication->jobVacancy->companies->name }}
                </a>
            </div>

            <div class="mb-4">
                <strong>Owner Name:</strong>
                <p class="font-bold">
                    {{ $jobApplication->jobVacancy->companies->owner->name ?? 'N/A' }}
                </p>
            </div>

        </div>
        {{-- ================= End Job Vacancy Details ================= --}}

        {{-- ================= Right Side ================= --}}
        <div class="w-full lg:w-2/3 p-6 bg-white shadow-md rounded-lg">

            {{-- Tabs --}}
            <ul class="flex space-x-6 border-b mb-6">
                @foreach (['Resume', 'Applicants', 'Aifeedback'] as $tab)
                    <li>
                        <a href="{{ route('job_applications.show', ['job_application' => $jobApplication->id, 'tab' => $tab]) }}"
                           class="inline-block py-2 px-4 font-semibold
                           {{ $activeTab === $tab
                                ? 'text-blue-600 border-b-2 border-blue-600'
                                : 'text-gray-500 hover:text-blue-600' }}">
                            {{ $tab }}
                        </a>
                    </li>
                @endforeach
            </ul>

{{-- ================= Resume Tab ================= --}}
@if ($activeTab === 'Resume')
    <h3 class="text-lg font-semibold mb-4">Resume</h3>

    {{-- Scroll Container --}}
    <div class="overflow-x-auto w-full">
        <table class="min-w-[1200px] border text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 border whitespace-nowrap">File Name</th>
                    <th class="px-4 py-2 border whitespace-nowrap"> file uri</th>
                    <th class="px-4 py-2 border whitespace-nowrap">Contact</th>
                    <th class="px-4 py-2 border whitespace-nowrap">Education</th>
                    <th class="px-4 py-2 border whitespace-nowrap">Summary</th>
                    <th class="px-4 py-2 border whitespace-nowrap">Skills</th>
                    <th class="px-4 py-2 border whitespace-nowrap">Experience</th>
                </tr>
            </thead>
            <tbody>
                <tr class="align-top">
                    <td class="px-4 py-2 border break-words max-w-[200px]">
                        {{ $jobApplication->resume->file_name }}
                    </td>
                    <td class="px-4 py-2 border break-words max-w-[250px]">
                      <a href="{{ $jobApplication->resume->file_url }}" target="_blank" class="text-blue-600 underline">
                        {{ $jobApplication->resume->file_url }}
                      </a>
                    </td>   

                    <td class="px-4 py-2 border break-words max-w-[250px]">
                        {{ $jobApplication->resume->contact_details }}
                    </td>

                    <td class="px-4 py-2 border break-words max-w-[250px]">
                        {{ $jobApplication->resume->education }}
                    </td>

                    <td class="px-4 py-2 border break-words max-w-[300px]">
                        {{ $jobApplication->resume->summary }}
                    </td>

                    <td class="px-4 py-2 border break-words max-w-[250px]">
                        {{ $jobApplication->resume->skills }}
                    </td>

                    <td class="px-4 py-2 border break-words max-w-[300px]">
                        {{ $jobApplication->resume->experience }}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
@endif

            {{-- ================= Applicants Tab ================= --}}
            @if ($activeTab === 'Applicants')
                <h3 class="text-lg font-semibold mb-4">Applicants</h3>

                <table class="min-w-full border">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 border">Applicant Name</th>
                            <th class="px-4 py-2 border">Job Title</th>
                            <th class="px-4 py-2 border">Company</th>
                            <th class="px-4 py-2 border">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($jobApplication->jobVacancy->jobapplication as $application)
                            <tr>
                                <td class="px-4 py-2 border">{{ $application->user->name }}</td>
                                <td class="px-4 py-2 border">{{ $application->jobVacancy->title }}</td>
                                <td class="px-4 py-2 border">{{ $application->jobVacancy->companies->name }}</td>
                                <td class="px-4 py-2 border">{{ $application->status }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif

            {{-- ================= AI Feedback Tab ================= --}}
            @if ($activeTab === 'Aifeedback')
                <h3 class="text-lg font-semibold mb-4">AI Feedback</h3>

                <table class="min-w-full border">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 border">Feedback</th>
                            <th class="px-4 py-2 border">Score</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="px-4 py-2 border">{{ $jobApplication->Aifeedback }}</td>
                            <td class="px-4 py-2 border">{{ $jobApplication->AiGeneratedscore }}</td>
                        </tr>
                    </tbody>
                </table>
            @endif

        </div>
        {{-- ================= End Right Side ================= --}}
    </div>

    {{-- ================= Action Buttons ================= --}}
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mb-6">
        <div class="flex justify-end space-x-4">
            <a href="{{ route('job_applications.edit',[$jobApplication->id , 'redirectToList' => 'false']) }}"
               class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Edit
            </a>

            <form action="{{ route('job_applications.destroy', $jobApplication->id) }}" method="POST"
                  onsubmit="return confirm('Are you sure?');">
                @csrf
                @method('DELETE')
                <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                    Delete
                </button>
            </form>

            <a href="{{ route('job_applications.index') }}"
               class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Back
            </a>
        </div>
    </div>

</x-app-layout>
