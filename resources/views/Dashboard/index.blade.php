<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
{{-- overview cards --}}
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <h3 class="text-lg font-semibold mb-4">active Users</h3>
                <p class="text-2xl justify-center text-indigo-600">{{ $analytics['activeusers'] }}</p>
                <p class="text-gray-500 text-sm">last 30 days</p>
            </div>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">total Jobs</h3>
                <p class="text-2xl justify-center text-indigo-600">{{ $analytics['totaljobs'] }}</p>
                <p class="text-gray-500 text-sm">all time</p>
                {{-- <p class="text-2xl">{{ $activeJobs }}</p> --}}
            </div>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">total Applications Received</h3>
                <p class="text-2xl justify-center text-indigo-600">{{ $analytics['totalApplications'] }}</p>
                <p class="text-gray-500 text-sm">all time</p>
                {{-- <p class="text-2xl">{{ $applicationsReceived }}</p> --}}
            </div>
        </div>
{{-- most applied jobs --}}
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mt-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Most Applied Jobs</h3>
             
                <table class="min-w-full bg-white border divide-gray-100 border-gray-200">
                    <thead>
                        <tr>
                            <th class="py-2 px-4 border-b border-gray-200 text-gray-500 text-left">Job Title</th>
                            @if(auth()->user()->role=='admin')
                            <th class="py-2 px-4 border-b border-gray-200 text-gray-500 text-left">Company</th>
                            @endif
                            <th class="py-2 px-4 border-b border-gray-200 text-gray-500 text-left">Applications</th>
                        </tr>
                    </thead>
                    <tbody class="divide-gray-100 divide-y">
                        @foreach ($analytics['mostAppliedJobs'] as $job)
                            <tr>
                                <td class="py-2 px-4 border-b dvi border-gray-200">{{ $job->title }}</td>
                                @if(auth()->user()->role=='admin')
                                <td class="py-2 px-4 border-b border-gray-200">{{ $job->companies->name }}</td>
                                @endif
                                <td class="py-2 px-4 border-b border-gray-200">{{ $job->total_count }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
{{-- conversion rates --}}
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mt-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Conversion Rates</h3>
             
                <table class="min-w-full bg-white border border-gray-200">
                    <thead>
                        <tr>
                            <th class="py-2 px-4 border-b border-gray-200 text-gray-500 text-left">job title</th>
                            <th class="py-2 px-4 border-b border-gray-200 text-gray-500 text-left"> views</th>
                            <th class="py-2 px-4 border-b border-gray-200 text-gray-500 text-left"> applications</th>
                            <th class="py-2 px-4 border-b border-gray-200 text-gray-500 text-left"> conversion rate</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($analytics['conversionRates'] as $conversionRate)
                            <tr>
                                <td class="py-2 px-4 border-b border-gray-200">{{ $conversionRate->title }}</td>
                                <td class="py-2 px-4 border-b border-gray-200">{{ $conversionRate->view_count }}</td>
                                <td class="py-2 px-4 border-b border-gray-200">{{ $conversionRate->total_count }}</td>
                                <td class="py-2 px-4 border-b border-gray-200">{{ $conversionRate->conversion_rate }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        
    </div>
</x-app-layout>
