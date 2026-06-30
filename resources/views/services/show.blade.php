<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Service Details') }}
            </h2>
            <div class="flex items-center gap-3">
                <a href="{{ route('services.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none transition duration-200">
                    Back to List
                </a>
                <a href="{{ route('services.edit', $service) }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-white bg-blue-600 hover:bg-blue-700 focus:outline-none transition duration-200">
                    Edit Service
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
                        ₹
                    </div>
                    <div>
                        <h1 class="text-2xl md:text-3xl font-bold tracking-tight">{{ $service->service_name }}</h1>
                        <p class="text-emerald-400 mt-1 flex items-center gap-1.5 text-lg font-bold">
                            ₹{{ number_format($service->price, 2) }}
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
                            <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400">Service Price</h3>
                            <p class="mt-2 text-xl font-bold text-gray-900">
                                ₹{{ number_format($service->price, 2) }}
                            </p>
                        </div>

                        <div>
                            <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400">Created On</h3>
                            <p class="mt-2 text-sm font-medium text-gray-900">
                                {{ $service->created_at ? $service->created_at->format('M d, Y h:i A') : 'N/A' }}
                            </p>
                        </div>

                        <div>
                            <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400">Last Updated</h3>
                            <p class="mt-2 text-sm font-medium text-gray-900">
                                {{ $service->updated_at ? $service->updated_at->format('M d, Y h:i A') : 'N/A' }}
                            </p>
                        </div>
                    </div>

                    <!-- Main content columns: Tailor Details -->
                    <div class="md:col-span-2 border-t md:border-t-0 md:border-l border-gray-100 pt-6 md:pt-0 md:pl-8">
                        <h3 class="text-sm font-bold text-gray-800 mb-4">Assigned Tailor Shop</h3>
                        
                        @if($service->tailor)
                            <div class="bg-gray-50 p-5 rounded-xl border border-gray-150 space-y-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-100 text-blue-700 font-bold text-lg">
                                        {{ strtoupper(substr($service->tailor->shop_name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-900">
                                            <a href="{{ route('tailors.show', $service->tailor) }}" class="hover:underline text-blue-600">
                                                {{ $service->tailor->shop_name }}
                                            </a>
                                        </h4>
                                        <p class="text-xs text-gray-500">Location: {{ $service->tailor->location }}</p>
                                    </div>
                                </div>

                                <div class="pt-3 border-t border-gray-200 grid grid-cols-2 gap-4 text-sm">
                                    <div>
                                        <span class="text-gray-450 block text-xs uppercase tracking-wider font-semibold">Phone</span>
                                        <span class="font-semibold text-gray-800">{{ $service->tailor->phone }}</span>
                                    </div>
                                    <div>
                                        <span class="text-gray-450 block text-xs uppercase tracking-wider font-semibold">Owner</span>
                                        <span class="font-semibold text-gray-800">{{ $service->tailor->user->name ?? 'N/A' }}</span>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="bg-amber-50 border border-amber-200 text-amber-800 p-4 rounded-xl text-sm flex items-center gap-2">
                                <svg class="h-5 w-5 text-amber-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                <span>No Tailor Shop has been associated with this service. You can update this by editing the service.</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
