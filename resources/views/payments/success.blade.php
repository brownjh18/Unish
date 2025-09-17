<x-app-layout>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="text-center">
                        <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-4">
                            <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h1 class="text-2xl font-bold text-gray-900">Payment Successful!</h1>
                        <p class="mt-1 text-sm text-gray-600">Your payment has been processed successfully</p>
                    </div>
                </div>

                <div class="p-6">
                    <div class="bg-green-50 border border-green-200 rounded-lg p-6 mb-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <svg class="h-8 w-8 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-lg font-medium text-green-800">Payment Confirmed</h3>
                                <p class="text-sm text-green-700">Thank you for your payment. Your transaction has been completed successfully.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Details -->
                    <div class="bg-gray-50 p-6 rounded-lg">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Payment Details</h3>
                        <dl class="space-y-3">
                            <div class="flex justify-between">
                                <dt class="text-sm font-medium text-gray-500">Transaction ID</dt>
                                <dd class="text-sm text-gray-900">{{ $payment->transaction_id }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-sm font-medium text-gray-500">Amount Paid</dt>
                                <dd class="text-sm text-gray-900">${{ number_format($payment->amount, 2) }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-sm font-medium text-gray-500">Payment Method</dt>
                                <dd class="text-sm text-gray-900">{{ $payment->payment_method ?? 'Card' }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-sm font-medium text-gray-500">Date & Time</dt>
                                <dd class="text-sm text-gray-900">{{ $payment->created_at->format('M d, Y \a\t g:i A') }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-sm font-medium text-gray-500">Status</dt>
                                <dd class="text-sm">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        {{ ucfirst($payment->status) }}
                                    </span>
                                </dd>
                            </div>
                        </dl>
                    </div>

                    <!-- Actions -->
                    <div class="mt-6 flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('payments.history') }}" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-3 px-6 rounded-xl font-semibold text-center transition duration-300">
                            View Payment History
                        </a>
                        <a href="{{ route('dashboard') }}" class="flex-1 bg-gray-600 hover:bg-gray-700 text-white py-3 px-6 rounded-xl font-semibold text-center transition duration-300">
                            Return to Dashboard
                        </a>
                    </div>

                    <!-- Receipt Download -->
                    <div class="mt-4 text-center">
                        <a href="{{ route('payments.invoice.download', $payment->invoice) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                            <i class="fas fa-download mr-2"></i>Download Receipt
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>