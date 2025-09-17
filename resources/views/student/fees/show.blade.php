<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">Invoice #{{ $invoice->id }}</h1>
                            <p class="mt-1 text-sm text-gray-600">{{ $invoice->description ?? 'School fees' }}</p>
                        </div>
                        <a href="{{ route('student.fees.index') }}"
                           class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded-lg">
                            Back to Fees
                        </a>
                    </div>
                </div>

                <div class="p-6">
                    @if(session('success'))
                        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                            {{ session('error') }}
                        </div>
                    @endif

                    <!-- Invoice Details -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div class="bg-gray-50 p-6 rounded-lg">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Invoice Details</h3>
                            <div class="space-y-3">
                                <div>
                                    <span class="text-sm font-medium text-gray-500">Invoice Number:</span>
                                    <span class="ml-2 text-sm text-gray-900">#{{ $invoice->id }}</span>
                                </div>
                                <div>
                                    <span class="text-sm font-medium text-gray-500">Issue Date:</span>
                                    <span class="ml-2 text-sm text-gray-900">{{ $invoice->created_at->format('M d, Y') }}</span>
                                </div>
                                <div>
                                    <span class="text-sm font-medium text-gray-500">Due Date:</span>
                                    <span class="ml-2 text-sm text-gray-900">{{ $invoice->due_date ? $invoice->due_date->format('M d, Y') : 'N/A' }}</span>
                                </div>
                                <div>
                                    <span class="text-sm font-medium text-gray-500">Status:</span>
                                    <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        {{ $invoice->status === 'paid' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                        {{ ucfirst($invoice->status) }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="bg-blue-50 p-6 rounded-lg">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Payment Summary</h3>
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-sm font-medium text-blue-700">Total Amount:</span>
                                    <span class="text-lg font-bold text-blue-900">${{ $invoice->amount }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm font-medium text-blue-700">Amount Paid:</span>
                                    <span class="text-lg font-bold text-green-600">${{ $invoice->payments->sum('amount') }}</span>
                                </div>
                                <div class="flex justify-between pt-2 border-t border-blue-200">
                                    <span class="text-sm font-medium text-blue-700">Remaining Balance:</span>
                                    <span class="text-lg font-bold text-orange-600">${{ $invoice->amount - $invoice->payments->sum('amount') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Invoice Description -->
                    @if($invoice->description)
                        <div class="mb-8">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Description</h3>
                            <div class="bg-gray-50 p-6 rounded-lg">
                                <p class="text-gray-700 whitespace-pre-line">{{ $invoice->description }}</p>
                            </div>
                        </div>
                    @endif

                    <!-- Payment History -->
                    @if($invoice->payments->count() > 0)
                        <div class="mb-8">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Payment History</h3>
                            <div class="space-y-4">
                                @foreach($invoice->payments as $payment)
                                    <div class="bg-gray-50 p-4 rounded-lg">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <h4 class="text-sm font-medium text-gray-900">Payment #{{ $payment->id }}</h4>
                                                <p class="text-xs text-gray-500">{{ $payment->created_at->format('M d, Y \a\t H:i') }}</p>
                                            </div>
                                            <div class="text-right">
                                                <p class="text-sm font-medium text-gray-900">${{ $payment->amount }}</p>
                                                <p class="text-xs text-gray-500">{{ ucfirst($payment->payment_method) }}</p>
                                                <span class="inline-block mt-1 px-2 py-1 bg-green-100 text-green-800 text-xs rounded">
                                                    Transaction: {{ $payment->transaction_id }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Payment Section -->
                    @if($invoice->status !== 'paid')
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-credit-card text-yellow-400"></i>
                                </div>
                                <div class="ml-3 flex-1">
                                    <h3 class="text-sm font-medium text-yellow-800">Make a Payment</h3>
                                    <div class="mt-2 text-sm text-yellow-700">
                                        <p>Outstanding balance: <strong>${{ $invoice->amount - $invoice->payments->sum('amount') }}</strong></p>
                                    </div>
                                    <div class="mt-4">
                                        <form method="POST" action="{{ route('student.fees.pay', $invoice) }}">
                                            @csrf
                                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                                <div>
                                                    <label for="amount" class="block text-sm font-medium text-gray-700">Payment Amount</label>
                                                    <input type="number"
                                                           name="amount"
                                                           id="amount"
                                                           step="0.01"
                                                           min="0.01"
                                                           max="{{ $invoice->amount - $invoice->payments->sum('amount') }}"
                                                           value="{{ $invoice->amount - $invoice->payments->sum('amount') }}"
                                                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                                           required>
                                                </div>
                                                <div>
                                                    <label for="payment_method" class="block text-sm font-medium text-gray-700">Payment Method</label>
                                                    <select name="payment_method" id="payment_method" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
                                                        <option value="card">Credit/Debit Card</option>
                                                        <option value="bank_transfer">Bank Transfer</option>
                                                        <option value="cash">Cash</option>
                                                    </select>
                                                </div>
                                                <div class="flex items-end">
                                                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg">
                                                        Pay Now
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="bg-green-50 border border-green-200 rounded-lg p-6">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-check-circle text-green-400"></i>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-green-800">Payment Complete</h3>
                                    <div class="mt-2 text-sm text-green-700">
                                        <p>This invoice has been fully paid. Thank you for your payment!</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>