<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('layouts.partials.head')
    </head>
    <body class="font-sans antialiased" x-data="{ sidebarOpen: false }">
        <div class="flex min-h-screen bg-gray-100">
            <!-- Sidebar Navigation -->
            @include('layouts.sidenav')

            <!-- Main Content Area -->
            <div class="flex-1 flex flex-col min-w-0 h-screen overflow-hidden">
                <!-- Top Header Bar -->
                @include('layouts.partials.header')

                <!-- Page Content -->
                <main class="flex-1 overflow-y-auto bg-gray-50 p-4 md:p-6 lg:p-8">
                    {{ $slot }}
                </main>

                <!-- Footer -->
                @include('layouts.partials.footer')
            </div>
        </div>
    </body>
</html>
