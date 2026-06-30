<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Measurements') }}
            </h2>
            <a href="{{ route('measurements.create') }}"
                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-200">
                Add Measurement
            </a>
        </div>
    </x-slot>

    <!-- Search Section -->
    <div class="mb-6 bg-white shadow-sm rounded-xl border border-gray-200/80 p-4">
        <form action="{{ route('measurements.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1 relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text" name="search" value="{{ $search }}"
                    placeholder="Search by customer name or phone..."
                    class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-sm">
            </div>
            <div class="flex gap-2">
                <button type="submit"
                    class="inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-white bg-slate-800 hover:bg-slate-700 focus:outline-none transition duration-200">
                    Search
                </button>
                @if ($search)
                    <a href="{{ route('measurements.index') }}"
                        class="inline-flex items-center justify-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none transition duration-200">
                        Clear
                    </a>
                @endif
            </div>
        </form>
    </div>

    @if (session('success'))
        <div
            class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-lg flex items-center gap-3">
            <svg class="h-5 w-5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span class="text-sm font-medium">{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-white shadow-sm rounded-xl border border-gray-200/80 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col"
                            class="py-3.5 pl-6 pr-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            #</th>
                        <th scope="col"
                            class="px-3 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Customer</th>
                        <th scope="col"
                            class="px-3 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Neck (")</th>
                        <th scope="col"
                            class="px-3 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Chest (")</th>
                        <th scope="col"
                            class="px-3 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Waist (")</th>
                        <th scope="col"
                            class="px-3 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Shoulder (")</th>
                        <th scope="col"
                            class="px-3 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Sleeve (")</th>
                        <th scope="col"
                            class="px-3 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Hip (")</th>
                        <th scope="col"
                            class="px-3 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Length (")</th>
                        <th scope="col"
                            class="px-3 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Arm Hole (")</th>
                        <th scope="col"
                            class="px-3 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Bicep (")</th>
                        <th scope="col"
                            class="px-3 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Elbow Round (")</th>
                        <th scope="col"
                            class="px-3 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Thigh Circum (")</th>
                        <th scope="col"
                            class="px-3 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Knee Round (")</th>
                        <th scope="col"
                            class="px-3 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Leg Opening (")</th>
                        <th scope="col"
                            class="px-3 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Inseam (")</th>
                        <th scope="col"
                            class="px-3 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Bottom Opening (")</th>
                        <th scope="col"
                            class="px-3 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Bust (")</th>
                        <th scope="col"
                            class="px-3 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Underbust (")</th>
                        <th scope="col"
                            class="px-3 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Front Neck (")</th>
                        <th scope="col"
                            class="px-3 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Back Neck (")</th>
                        <th scope="col"
                            class="px-3 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Actions</th>
                            
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse($measurements as $measurement)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="whitespace-nowrap py-4 pl-6 pr-3 text-sm font-medium text-gray-900">
                                {{ $measurement->id }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm">
                                <div class="font-semibold text-gray-900">{{ $measurement->customer->name }}</div>
                                <div class="text-xs text-gray-500">{{ $measurement->customer->phone }}</div>
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-600">
                                {{ $measurement->neck ?? '—' }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-600">
                                {{ $measurement->chest ?? '—' }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-600">
                                {{ $measurement->waist ?? '—' }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-600">
                                {{ $measurement->shoulder ?? '—' }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-600">
                                {{ $measurement->sleeve ?? '—' }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-600">
                                {{ $measurement->hip ?? '—' }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-600">
                                {{ $measurement->length ?? '—' }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-600">
                                {{ $measurement->arm_hole ?? '—' }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-600">
                                {{ $measurement->bicep ?? '—' }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-600">
                                {{ $measurement->elbow_round ?? '—' }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-600">
                                {{ $measurement->thigh_circumference ?? '—' }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-600">
                                {{ $measurement->knee_round ?? '—' }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-600">
                                {{ $measurement->leg_opening ?? '—' }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-600">
                                {{ $measurement->inseam ?? '—' }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-600">
                                {{ $measurement->bottom_opening ?? '—' }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-600">
                                {{ $measurement->bust ?? '—' }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-600">
                                {{ $measurement->underbust ?? '—' }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-600">
                                {{ $measurement->front_neck ?? '—' }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-600">
                                {{ $measurement->back_neck ?? '—' }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm font-medium text-center">
                                <div class="flex items-center justify-center gap-3">
                                    <a href="{{ route('measurements.edit', $measurement) }}"
                                        class="inline-flex items-center text-sm font-semibold text-blue-600 hover:text-blue-800 transition duration-150">
                                        Edit
                                    </a>
                                    <form action="{{ route('measurements.destroy', $measurement) }}" method="POST"
                                        class="inline-block"
                                        onsubmit="return confirm('Are you sure you want to delete this measurement record?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="inline-flex items-center text-sm font-semibold text-red-600 hover:text-red-800 transition duration-150">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="22" class="py-12 text-center text-sm text-gray-500">
                                <div class="flex flex-col items-center justify-center">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                    </svg>
                                    <p class="mt-4 text-sm text-gray-500 font-semibold">No Measurements Found</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($measurements->hasPages())
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50/50">
                {{ $measurements->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
