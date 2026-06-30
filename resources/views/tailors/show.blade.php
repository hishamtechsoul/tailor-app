<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Tailor Profile Details') }}
            </h2>
            <div class="flex items-center gap-3">
                <a href="{{ route('tailors.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none transition duration-200">
                    Back to List
                </a>
                <a href="{{ route('tailors.edit', $tailor) }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-white bg-blue-600 hover:bg-blue-700 focus:outline-none transition duration-200">
                    Edit Profile
                </a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto">
        <div class="bg-white shadow-sm rounded-xl border border-gray-200/80 overflow-hidden">
            <!-- Banner / Header -->
            <div class="bg-gradient-to-r from-slate-900 to-indigo-950 p-6 md:p-8 text-white relative">
                <div class="flex flex-col md:flex-row md:items-center gap-6">
                    <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl bg-white/10 backdrop-blur-md text-white font-extrabold text-3xl border border-white/20">
                        {{ strtoupper(substr($tailor->shop_name, 0, 2)) }}
                    </div>
                    <div>
                        <h1 class="text-2xl md:text-3xl font-bold tracking-tight">{{ $tailor->shop_name }}</h1>
                        <p class="text-slate-300 mt-1 flex items-center gap-1.5 text-sm">
                            <svg class="h-4.5 w-4.5 text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            {{ $tailor->location }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Details Body -->
            <div class="p-6 md:p-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Sidebar info columns -->
                    <div class="md:col-span-1 space-y-6">
                        <div>
                            <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400">Phone Number</h3>
                            <p class="mt-2 text-sm font-semibold text-gray-900 flex items-center gap-2">
                                <svg class="h-4 w-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                <a href="tel:{{ $tailor->phone }}" class="hover:underline text-blue-600">{{ $tailor->phone }}</a>
                            </p>
                        </div>

                        <div>
                            <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400">Owner Account</h3>
                            <div class="mt-2 flex items-center gap-2.5">
                                <div class="h-8 w-8 rounded-full bg-slate-100 flex items-center justify-center text-xs font-bold text-slate-700">
                                    {{ strtoupper(substr($tailor->user->name ?? 'N', 0, 2)) }}
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-900">{{ $tailor->user->name ?? 'N/A' }}</p>
                                    <p class="text-xs text-gray-500">{{ $tailor->user->email ?? 'No email' }}</p>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400">Registered On</h3>
                            <p class="mt-2 text-sm font-medium text-gray-900">
                                {{ $tailor->created_at ? $tailor->created_at->format('M d, Y h:i A') : 'N/A' }}
                            </p>
                        </div>

                        <div>
                            <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400">Last Updated</h3>
                            <p class="mt-2 text-sm font-medium text-gray-900">
                                {{ $tailor->updated_at ? $tailor->updated_at->format('M d, Y h:i A') : 'N/A' }}
                            </p>
                        </div>
                    </div>

                    <!-- Main content description column -->
                    <div class="md:col-span-2 border-t md:border-t-0 md:border-l border-gray-100 pt-6 md:pt-0 md:pl-8">
                        <h3 class="text-sm font-bold text-gray-800 mb-4">About / Description</h3>
                        <div class="prose prose-sm text-gray-650 bg-gray-50 p-5 rounded-xl border border-gray-150 leading-relaxed whitespace-pre-wrap min-h-[160px]">
                            {{ $tailor->description ?? 'No description provided for this tailor profile.' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
