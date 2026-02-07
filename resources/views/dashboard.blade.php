<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                @if (Auth::user()->role == 1)
                    <div class="p-6 text-gray-900">
                        {{ __("You're logged in!") }}
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                        <!-- Total Users -->
                        <div class="bg-white p-6 rounded-xl shadow">
                            <h4 class="text-gray-500 text-sm">Total Users</h4>
                            <p class="text-3xl font-bold text-blue-600 mt-2">
                                {{ $totalUsers }}
                            </p>
                        </div>

                        <!-- Total Transactions -->
                        <div class="bg-white p-6 rounded-xl shadow">
                            <h4 class="text-gray-500 text-sm">Total Transactions</h4>
                            <p class="text-3xl font-bold text-green-600 mt-2">
                                {{ $totalTransactions }}
                            </p>
                        </div>

                        <!-- Total Transaction Amount -->
                        <div class="bg-white p-6 rounded-xl shadow">
                            <h4 class="text-gray-500 text-sm">Total Amount</h4>
                            <p class="text-3xl font-bold text-purple-600 mt-2">
                                ₹{{ number_format($totalAmount, 2) }}
                            </p>
                        </div>

                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
