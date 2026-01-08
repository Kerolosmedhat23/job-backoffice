<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Application Status
        </h2>
    </x-slot>

    @php
        $activeTab = request('tab', 'Resume');
    @endphp

    <form action="{{ route('job_applications.update', [$jobApplication->id, 'redirectToList' => request()->query('redirectToList')]) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Main Container --}}
        <div class="overflow-x-auto min-w-full p-6 flex flex-col lg:flex-row gap-6">

            {{-- ================= Job Vacancy Details (Static) ================= --}}
            <div class="w-full lg:w-1/3 p-6 bg-white shadow-md rounded-lg">

                <h1 class="text-2xl font-bold mb-6">Job Application Details</h1>

                <div class="mb-4">
                    <strong>Applicant Name:</strong>
                    <p class="text-lg">{{ $jobApplication->user->name }}</p>
                </div>

                <div class="mb-4">
                    <strong>Job Title:</strong>
                    <p class="text-lg">{{ $jobApplication->jobVacancy->title }}</p>
                </div>

                <div class="mb-4">
                    <strong>Location:</strong>
                    <p class="text-lg">{{ $jobApplication->jobVacancy->location }}</p>
                </div>

                <div class="mb-4">
                    <strong>Company:</strong>
                    <p class="text-lg">{{ $jobApplication->jobVacancy->companies->name }}</p>
                </div>

                {{-- ✅ Status (Editable) --}}
                <div class="mb-4">
                    <label class="block font-bold mb-2">Application Status</label>
                    <select name="status"
                            class="w-full border rounded px-4 py-2 focus:ring focus:ring-blue-300">
                        <option value="pending" {{ $jobApplication->status == 'pending' ? 'selected' : '' }}>
                            Pending
                        </option>
                        <option value="accepted" {{ $jobApplication->status == 'accepted' ? 'selected' : '' }}>
                            Accepted
                        </option>
                        <option value="rejected" {{ $jobApplication->status == 'rejected' ? 'selected' : '' }}>
                            Rejected
                        </option>
                    </select>
                </div>

            </div>
            {{-- ================= End Job Vacancy Details ================= --}}

            {{-- ================= Right Side ================= --}}
            <div class="w-full lg:w-2/3 p-6 bg-white shadow-md rounded-lg">

                {{-- Tabs --}}
                <ul class="flex space-x-6 border-b mb-6">
                    @foreach (['Resume', 'Applicants', 'Aifeedback'] as $tab)
                        <li>
                            <a href="{{ route('job_applications.edit', ['job_application' => $jobApplication->id, 'tab' => $tab]) }}"
                               class="inline-block py-2 px-4 font-semibold
                               {{ $activeTab === $tab
                                    ? 'text-blue-600 border-b-2 border-blue-600'
                                    : 'text-gray-500 hover:text-blue-600' }}">
                                {{ $tab }}
                            </a>
                        </li>
                    @endforeach
                </ul>

                {{-- ================= Resume (Static) ================= --}}
                @if ($activeTab === 'Resume')
                    <h3 class="text-lg font-semibold mb-4">Resume</h3>

                    <div class="overflow-x-auto w-full">
                        <table class="min-w-[1200px] border text-sm">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-4 py-2 border">File</th>
                                    <th class="px-4 py-2 border">Contact</th>
                                    <th class="px-4 py-2 border">Education</th>
                                    <th class="px-4 py-2 border">Summary</th>
                                    <th class="px-4 py-2 border">Skills</th>
                                    <th class="px-4 py-2 border">Experience</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="align-top">
                                    <td class="px-4 py-2 border">{{ $jobApplication->resume->file_name }}</td>
                                    <td class="px-4 py-2 border">{{ $jobApplication->resume->contact_details }}</td>
                                    <td class="px-4 py-2 border">{{ $jobApplication->resume->education }}</td>
                                    <td class="px-4 py-2 border">{{ $jobApplication->resume->summary }}</td>
                                    <td class="px-4 py-2 border">{{ $jobApplication->resume->skills }}</td>
                                    <td class="px-4 py-2 border">{{ $jobApplication->resume->experience }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                @endif

                {{-- ================= Applicants (Static) ================= --}}
                @if ($activeTab === 'Applicants')
                    <h3 class="text-lg font-semibold mb-4">Applicants</h3>

                    <table class="min-w-full border">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 border">Name</th>
                                <th class="px-4 py-2 border">Job</th>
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

                {{-- ================= AI Feedback (Static) ================= --}}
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
        </div>

        {{-- ================= Actions ================= --}}
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mb-6">
            <div class="flex justify-end space-x-4">
                <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    Update Status
                </button>

                <a href="{{ route('job_applications.show', $jobApplication->id) }}"
                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Cancel
                </a>
            </div>
        </div>

    </form>
</x-app-layout>
