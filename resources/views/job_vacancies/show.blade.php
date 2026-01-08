<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __($jobVacancy->title) }}
        </h2>
    </x-slot>

    {{-- Main Container --}}
    <div class="overflow-x-auto min-w-full p-6 flex flex-col lg:flex-row gap-6">

        {{-- ================= Job Vacancy Details ================= --}}
        <div class="w-full lg:w-1/3 p-6 bg-white shadow-md sm:rounded-lg">

            <h1 class="text-2xl font-bold mb-6">Job Vacancy Details</h1>

            <div class="mb-4">
                <strong>Job Vacancy Name:</strong>
                <p class="text-gray-900 text-lg">{{ $jobVacancy->title }}</p>
            </div>

            <div class="mb-4">
                <strong>Address:</strong>
                <p class="text-gray-900 text-lg">{{ $jobVacancy->location }}</p>
            </div>

            <div class="mb-4">
                <strong>Description:</strong>
                <p class="text-gray-900 text-lg">{{ $jobVacancy->description }}</p>
            </div>

            <div class="mb-4">
                <strong>Company:</strong><br>
                <a href="{{ $jobVacancy->companies->website }}" target="_blank"
                   class="text-blue-600 underline">
                    {{ $jobVacancy->companies->name }}
                </a>
            </div>

            <div class="mb-4">
                <strong>Owner Name:</strong>
                <p class="font-bold">
                    {{ $jobVacancy->companies->owner->name ?? 'N/A' }}
                </p>
            </div>

        </div>
        {{-- ================= End Job Vacancy Details ================= --}}


        {{-- ================= Applicants ================= --}}
        <div class="w-full lg:w-2/3 p-6 bg-white shadow-md sm:rounded-lg">

            {{-- Tabs --}}
            <div class="mb-6">
                <ul class="flex space-x-4 border-b">
                    <li>
                        <a href="{{ route('job_vacancies.show', ['job_vacancy' => $jobVacancy->id, 'tab' => 'applicants']) }}"
                           class="{{ request('tab')=='applicants'
                           ? 'text-blue-500 border-b-2 border-blue-500'
                           : 'text-gray-500 hover:text-blue-500 border-b-2 border-transparent hover:border-blue-500' }}
                           inline-block py-2 px-4 font-semibold">
                            Applicants
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Applicants Table --}}
            <h3 class="text-lg font-semibold mb-4">Applicants</h3>

            <table class="min-w-full border">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 border">Applicant Name</th>
                        <th class="px-4 py-2 border">Job Title</th>
                        <th class="px-4 py-2 border">Status</th>
                        <th class="px-4 py-2 border">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($jobVacancy->jobapplication as $application)
                        <tr>
                            <td class="px-4 py-2 border">{{ $application->user->name }}</td>
                            <td class="px-4 py-2 border">{{ $application->jobVacancy->title }}</td>
                            <td class="px-4 py-2 border">{{ $application->status }}</td>
                            <td class="px-4 py-2 border">
                                <a href="{{ route('job_applications.show', $application->id) }}"
                                   class="text-blue-600 hover:text-blue-900">
                                    View
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
        {{-- ================= End Applicants ================= --}}

    </div>

    {{-- Action Buttons --}}
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mb-6">
        <div class="flex justify-end space-x-4">
            <a href="{{ route('job_vacancies.edit', ['job_vacancy' => $jobVacancy->id, 'redirectToList' => request()->query('redirectToList')]) }}"
               class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Edit Job Vacancy
            </a>

            <form action="{{ route('job_vacancies.destroy', $jobVacancy->id) }}"
                  method="POST"
                  onsubmit="return confirm('Are you sure you want to delete this job vacancy?');">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                    Delete Job Vacancy
                </button>
            </form>

            <a href="{{ route('job_vacancies.index') }}"
               class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Back
            </a>
        </div>
    </div>

</x-app-layout>
