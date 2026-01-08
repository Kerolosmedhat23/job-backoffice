<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{request()->input('archived') ? 'Archived job vacancies' : 'Active Job Vacancies' }}
        </h2>
    </x-slot>
    {{-- make the two buttons side by side --}}

    <div class="py-12">
        <div class="mb-4 max-w-7xl mx-auto sm:px-6 lg:px-8 flex justify-end space-x-4">
            @if(request()->input('archived')=='true')
                {{-- show all --}}
                            {{-- active --}}
                        <a href="{{ route('job_vacancies.index') }}" class="inline-flex items-center px-4 py-2 bg-green-500 hover:bg-green-700 focus:outline-none focus:shadow-outline focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 text-white font-bold rounded">Active </a>
  
            @else
                {{-- show archived --}}
                    <a href="{{ route('job_vacancies.index', ['archived' => 'true']) }}" class="inline-flex items-center px-4 py-2 bg-black hover:bg-gray-700 focus:outline-none focus:shadow-outline focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 text-white font-bold rounded">Archived </a>
            
@endif
            <a href="{{ route('job_vacancies.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-500 hover:bg-blue-700 focus:outline-none focus:shadow-outline focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 text-white font-bold rounded">Add Job Vacancy</a>

        </div>
        {{-- tost notification --}}
    <x-tost-notification></x-tost-notification>
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{-- // view content goes here --}}
                    <h1 class="text-2xl font-bold mb-6">Job Vacancies</h1>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                {{-- display the following company fields:
                                id name address ,industry ,website --}}
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    title
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    location
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    salary
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    employment type
                                </th>
                                @if(auth()->user()->role=='admin')
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    company
                                </th>
                                @endif
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Actions
                                </th>

                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($jobVacancies as $jobVacancy)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                      <a href="{{ route('job_vacancies.show', $jobVacancy->id) }}" class="text-blue-600 hover:text-blue-900">
                                        {{ $jobVacancy->title }}
                                        </a>  
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $jobVacancy->location }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">$
                                        {{number_format($jobVacancy->salary, 2) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $jobVacancy->employment_type }}
                                    </td>
                                    @if(auth()->user()->role=='admin')
                                    <td>{{ $jobVacancy->companies->name ?? 'N/A' }}</td>
                                    @endif
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-4">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            @if (request()->input('archived')=='true')
                                                {{-- restore button --}}
                                                <form action="{{ route('job_vacancies.restore', $jobVacancy->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" class="text-green-600 hover:text-green-900 mr-4" onclick="return confirm('Are you sure you want to restore this category?');">♻️Restore</button>
                                                </form>
                                            @else
                                                 <a href="{{ route('job_vacancies.edit', $jobVacancy->id) }}" class="text-indigo-600 hover:text-indigo-900">🖊️Edit</a>
                                            <a href="{{ route('job_vacancies.show', $jobVacancy->id) }}" class="text-blue-600 hover:text-blue-900">🔍View</a>
                                            {{-- dellete button --}}
                                            <form action="{{ route('job_vacancies.destroy', $jobVacancy->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900 ml-4" onclick="return confirm('Are you sure you want to delete this category?');">🗃️archive</button>
                                            @endif
                                         
                                            </form>
                                            <!-- #region -->
                                   </div>
                                   </td>

                                </tr>

                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        No job categories found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-4">
                        {{ $jobVacancies->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
