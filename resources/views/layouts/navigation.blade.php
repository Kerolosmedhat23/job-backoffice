<nav class="w-[250px] h-screen bg-white border-r border-gray-200">
    <div class="flex items-center px-6 border-b border-gray-200 py-4">
        <a href="{{ route('dashboard') }}" class="flex items-center space-x-2">
          <x-application-logo class="h-6 w-auto fill-current text-gray-900"></x-application-logo>
          <span class="text-lg font-semibold">shaghalny</span>
        </a>
    </div>
    <ul class="flex flex-col px-4 py-6 space-y-2">
        <x-nav-link
            :href="route('dashboard')"
            :active="request()->routeIs('dashboard')">
            Dashboard
        </x-nav-link>
                @if(auth()->user()->role =='admin')
        <x-nav-link
            :href="route('companies.index')"
            :active="request()->routeIs('companies.index')">
         Companies
        </x-nav-link>
        @endif
            @if(auth()->user()->role =='company-owner')
        <x-nav-link
            :href="route('my-company.show')"
            :active="request()->routeIs('my-company.show')">
         my company
        </x-nav-link>
        @endif
             <x-nav-link :href="route('job_applications.index')" :active="request()->routeIs('job_applications.index')">
        Job Applications
        </x-nav-link>

        @if(auth()->user()->role =='admin')
           <x-nav-link
            :href="route('job_categories.index')"
            :active="request()->routeIs('job_categories.index')">
       Job Categories
        </x-nav-link>
            @endif
           <x-nav-link
            :href="route('job_vacancies.index')"
            :active="request()->routeIs('job_vacancies.index')">
         Job Vacancies
        </x-nav-link>
      @if(auth()->user()->role =='admin')
           <x-nav-link
            :href="route('users.index')"
            :active="request()->routeIs('users.index')">
         Users
        </x-nav-link>
        @endif
    </ul>
        <hr />
        <!-- Logout -->
        <form method="POST" action="{{ route('logout') }}" class="mt-4">
            @csrf
            <x-nav-link class="text-red-600" :href="route('logout')"
                onclick="event.preventDefault(); this.closest('form').submit();">
                {{ __('Log Out') }}
            </x-nav-link>
        </form>

      
</nav>