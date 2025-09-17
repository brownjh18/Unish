<x-app-layout>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="text-center">
                        <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-red-100 mb-4">
                            <svg class="h-8 w-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                            </svg>
                        </div>
                        <h1 class="text-2xl font-bold text-gray-900">Payment Failed</h1>
                        <p class="mt-1 text-sm text-gray-600">We couldn't process your payment</p>
                    </div>
                </div>

                <div class="p-6">
                    <div class="bg-red-50 border border-red-200 rounded-lg p-6 mb-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <svg class="h-8 w-8 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-lg font-medium text-red-800">Payment Error</h3>
                                <p class="text-sm text-red-700">{{ $message ?? 'There was an error processing your payment. Please try again or contact support.' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Common Issues -->
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 mb-6">
                        <h3 class="text-lg font-medium text-yellow-800 mb-3">Common Issues & Solutions</h3>
                        <ul class="text-sm text-yellow-700 space-y-2">
                            <li>• <strong>Insufficient funds:</strong> Check your account balance and try again</li>
                            <li>• <strong>Card declined:</strong> Contact your bank or try a different card</li>
                            <li>• <strong>Expired card:</strong> Update your card information</li>
                            <li>• <strong>Network error:</strong> Check your internet connection and try again</li>
                        </ul>
                    </div>

                    <!-- Actions -->
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ url()->previous() }}" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-3 px-6 rounded-xl font-semibold text-center transition duration-300">
                            Try Again
                        </a>
                        <a href="{{ route('dashboard') }}" class="flex-1 bg-gray-600 hover:bg-gray-700 text-white py-3 px-6 rounded-xl font-semibold text-center transition duration-300">
                            Return to Dashboard
                        </a>
                    </div>

                    <!-- Support -->
                    <div class="mt-6 text-center">
                        <p class="text-sm text-gray-500 mb-2">Need help? Contact our support team</p>
                        <a href="{{ route('support.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                            <i class="fas fa-life-ring mr-2"></i>Contact Support
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>