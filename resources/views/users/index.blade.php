<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{request()->input('archived') ? 'Archived users ' : 'Active users' }}
        </h2>
    </x-slot>
    {{-- make the two buttons side by side --}}

    <div class="py-12">
        <div class="mb-4 max-w-7xl mx-auto sm:px-6 lg:px-8 flex justify-end space-x-4">
            @if(request()->input('archived')=='true')
                {{-- show all --}}
                            {{-- active --}}
                        <a href="{{ route('users.index') }}" class="inline-flex items-center px-4 py-2 bg-green-500 hover:bg-green-700 focus:outline-none focus:shadow-outline focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 text-white font-bold rounded">Active </a>
  
            @else
                {{-- show archived --}}
                    <a href="{{ route('users.index', ['archived' => 'true']) }}" class="inline-flex items-center px-4 py-2 bg-black hover:bg-gray-700 focus:outline-none focus:shadow-outline focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 text-white font-bold rounded">Archived </a>
            
@endif


        </div>
        {{-- tost notification --}}
    <x-tost-notification></x-tost-notification>
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{-- // view content goes here --}}
                    <h1 class="text-2xl font-bold mb-6">Users</h1>

               <div class="overflow-x-auto">
                    <table class="min-w-full bg-white border border-gray-200">
                        <thead>
                            <tr>
                                <th class="py-2 px-4 border-b border-gray-200 text-left">ID</th>
                                <th class="py-2 px-4 border-b border-gray-200 text-left">Name</th>
                                <th class="py-2 px-4 border-b border-gray-200 text-left">Email</th>
                                <th class="py-2 px-4 border-b border-gray-200 text-left">role</th>
                                <th class="py-2 px-4 border-b border-gray-200 text-left">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                                <tr>
                                    <td class="py-2 px-4 border-b border-gray-200">{{ $user->id }}</td>
                                    <td class="py-2 px-4 border-b border-gray-200">{{ $user->name }}</td>
                                    <td class="py-2 px-4 border-b border-gray-200">{{ $user->email }}</td>
                                    <td class="py-2 px-4 border-b border-gray-200">{{ $user->role }}</td>
                                    <td class="py-2 px-4 border-b border-gray-200">
                                        <div class="flex space  x-2">
                                            {{-- if admin dont allow edit or delete --}}
                                            @if($user->role !== 'admin')

                                            @if(request()->input('archived')=='true')
                                                <form action="{{ route('users.restore', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to restore this user?');">
                                                    @csrf
                                                    <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-1 px-2 rounded">Restore</button>
                                                </form>
                                            @else
                                                 <a href="{{ route('users.edit', $user->id ) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-1 px-2 rounded">Edit</a>

                                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to archive this user?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded">Archive</button>
                                                </form>
                                            @endif
                                            @else
                                                <span class="text-gray-500">No actions available</span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $users->links() }}
                    </div>
            </div>
                   
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
