<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">Payment Analytics</h1>
                            <p class="mt-1 text-sm text-gray-600">Comprehensive payment statistics and insights</p>
                        </div>
                        <a href="{{ route('payments.history') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium text-sm">
                            <i class="fas fa-history mr-2"></i>View All Payments
                        </a>
                    </div>
                </div>

                <div class="p-6">
                    @if(session('success'))
                        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Key Metrics -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                        <div class="bg-gradient-to-r from-green-500 to-green-600 p-6 rounded-lg text-white">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-green-100 text-sm font-medium">Total Revenue</p>
                                    <p class="text-3xl font-bold">${{ number_format($totalRevenue, 2) }}</p>
                                </div>
                                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                                    <i class="fas fa-dollar-sign text-2xl"></i>
                                </div>
                            </div>
                            <div class="mt-4">
                                <span class="text-green-100 text-sm">All time revenue</span>
                            </div>
                        </div>

                        <div class="bg-gradient-to-r from-blue-500 to-blue-600 p-6 rounded-lg text-white">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-blue-100 text-sm font-medium">Monthly Revenue</p>
                                    <p class="text-3xl font-bold">${{ number_format($monthlyRevenue, 2) }}</p>
                                </div>
                                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                                    <i class="fas fa-calendar text-2xl"></i>
                                </div>
                            </div>
                            <div class="mt-4">
                                <span class="text-blue-100 text-sm">This month</span>
                            </div>
                        </div>

                        <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 p-6 rounded-lg text-white">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-yellow-100 text-sm font-medium">Pending Payments</p>
                                    <p class="text-3xl font-bold">${{ number_format($pendingPayments, 2) }}</p>
                                </div>
                                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                                    <i class="fas fa-clock text-2xl"></i>
                                </div>
                            </div>
                            <div class="mt-4">
                                <span class="text-yellow-100 text-sm">Outstanding invoices</span>
                            </div>
                        </div>

                        <div class="bg-gradient-to-r from-purple-500 to-purple-600 p-6 rounded-lg text-white">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-purple-100 text-sm font-medium">Success Rate</p>
                                    <p class="text-3xl font-bold">
                                        @php
                                            $totalPayments = \App\Models\Payment::count();
                                            $successfulPayments = \App\Models\Payment::where('status', 'completed')->count();
                                            $successRate = $totalPayments > 0 ? round(($successfulPayments / $totalPayments) * 100, 1) : 0;
                                        @endphp
                                        {{ $successRate }}%
                                    </p>
                                </div>
                                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                                    <i class="fas fa-chart-line text-2xl"></i>
                                </div>
                            </div>
                            <div class="mt-4">
                                <span class="text-purple-100 text-sm">Payment success rate</span>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Payments -->
                    <div class="bg-gray-50 p-6 rounded-lg mb-8">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Recent Payments</h3>
                        @php
                            $recentPayments = \App\Models\Payment::with(['user', 'invoice'])
                                ->orderBy('created_at', 'desc')
                                ->take(10)
                                ->get();
                        @endphp

                        @if($recentPayments->count() > 0)
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-white">
                                        <tr>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($recentPayments as $payment)
                                            <tr class="hover:bg-gray-50">
                                                <td class="px-4 py-3 whitespace-nowrap">
                                                    <div class="text-sm font-medium text-gray-900">{{ $payment->user->name }}</div>
                                                    <div class="text-sm text-gray-500">{{ $payment->user->email }}</div>
                                                </td>
                                                <td class="px-4 py-3 whitespace-nowrap">
                                                    <div class="text-sm font-medium text-gray-900">${{ number_format($payment->amount, 2) }}</div>
                                                </td>
                                                <td class="px-4 py-3 whitespace-nowrap">
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                        @if($payment->status === 'completed') bg-green-100 text-green-800
                                                        @elseif($payment->status === 'pending') bg-yellow-100 text-yellow-800
                                                        @elseif($payment->status === 'failed') bg-red-100 text-red-800
                                                        @else bg-gray-100 text-gray-800
                                                        @endif">
                                                        {{ ucfirst($payment->status) }}
                                                    </span>
                                                </td>
                                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">
                                                    {{ $payment->created_at->format('M d, Y') }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-8">
                                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-credit-card text-gray-400 text-2xl"></i>
                                </div>
                                <p class="text-gray-500">No recent payments found</p>
                            </div>
                        @endif
                    </div>

                    <!-- Payment Methods -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <!-- Payment Status Distribution -->
                        <div class="bg-white p-6 rounded-lg border border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Payment Status Distribution</h3>
                            @php
                                $statusCounts = [
                                    'completed' => \App\Models\Payment::where('status', 'completed')->count(),
                                    'pending' => \App\Models\Payment::where('status', 'pending')->count(),
                                    'failed' => \App\Models\Payment::where('status', 'failed')->count(),
                                    'refunded' => \App\Models\Payment::where('status', 'refunded')->count(),
                                ];
                            @endphp

                            <div class="space-y-3">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="w-4 h-4 bg-green-500 rounded mr-3"></div>
                                        <span class="text-sm text-gray-700">Completed</span>
                                    </div>
                                    <span class="text-sm font-medium text-gray-900">{{ $statusCounts['completed'] }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="w-4 h-4 bg-yellow-500 rounded mr-3"></div>
                                        <span class="text-sm text-gray-700">Pending</span>
                                    </div>
                                    <span class="text-sm font-medium text-gray-900">{{ $statusCounts['pending'] }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="w-4 h-4 bg-red-500 rounded mr-3"></div>
                                        <span class="text-sm text-gray-700">Failed</span>
                                    </div>
                                    <span class="text-sm font-medium text-gray-900">{{ $statusCounts['failed'] }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="w-4 h-4 bg-gray-500 rounded mr-3"></div>
                                        <span class="text-sm text-gray-700">Refunded</span>
                                    </div>
                                    <span class="text-sm font-medium text-gray-900">{{ $statusCounts['refunded'] }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Monthly Revenue Trend -->
                        <div class="bg-white p-6 rounded-lg border border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Monthly Revenue Trend</h3>
                            @php
                                $monthlyData = [];
                                for ($i = 5; $i >= 0; $i--) {
                                    $date = now()->subMonths($i);
                                    $monthlyData[$date->format('M Y')] = \App\Models\Payment::where('status', 'completed')
                                        ->whereMonth('created_at', $date->month)
                                        ->whereYear('created_at', $date->year)
                                        ->sum('amount');
                                }
                            @endphp

                            <div class="space-y-3">
                                @foreach($monthlyData as $month => $amount)
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm text-gray-700">{{ $month }}</span>
                                        <span class="text-sm font-medium text-gray-900">${{ number_format($amount, 2) }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Export Options -->
                    <div class="mt-8 bg-gray-50 p-6 rounded-lg">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Export Data</h3>
                        <div class="flex flex-wrap gap-4">
                            <button onclick="exportPayments('csv')" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium text-sm">
                                <i class="fas fa-file-csv mr-2"></i>Export as CSV
                            </button>
                            <button onclick="exportPayments('pdf')" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium text-sm">
                                <i class="fas fa-file-pdf mr-2"></i>Export as PDF
                            </button>
                            <button onclick="exportPayments('excel')" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium text-sm">
                                <i class="fas fa-file-excel mr-2"></i>Export as Excel
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function exportPayments(format) {
            const url = `{{ url('/admin/payments/export') }}?format=${format}`;
            window.open(url, '_blank');
        }
    </script>
</x-app-layout>