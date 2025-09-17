@extends('layouts.app')

@section('title', 'Frequently Asked Questions')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-4">Frequently Asked Questions</h1>
            <p class="text-lg text-gray-600">Find answers to common questions about the Unish portal</p>
        </div>

        <!-- Search -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                <input type="text" placeholder="Search FAQs..." class="flex-1 border-0 focus:ring-0 text-lg" id="faq-search">
            </div>
        </div>

        <!-- FAQ Categories -->
        <div class="mb-8">
            <div class="flex flex-wrap gap-2">
                <button class="faq-category px-4 py-2 bg-blue-600 text-white rounded-full text-sm font-medium" data-category="all">All</button>
                <button class="faq-category px-4 py-2 bg-gray-200 text-gray-700 rounded-full text-sm font-medium hover:bg-gray-300" data-category="account">Account</button>
                <button class="faq-category px-4 py-2 bg-gray-200 text-gray-700 rounded-full text-sm font-medium hover:bg-gray-300" data-category="assignments">Assignments</button>
                <button class="faq-category px-4 py-2 bg-gray-200 text-gray-700 rounded-full text-sm font-medium hover:bg-gray-300" data-category="exams">Exams</button>
                <button class="faq-category px-4 py-2 bg-gray-200 text-gray-700 rounded-full text-sm font-medium hover:bg-gray-300" data-category="payments">Payments</button>
                <button class="faq-category px-4 py-2 bg-gray-200 text-gray-700 rounded-full text-sm font-medium hover:bg-gray-300" data-category="technical">Technical</button>
            </div>
        </div>

        <!-- FAQ Items -->
        <div class="space-y-4">
            <!-- Account FAQs -->
            <div class="faq-item bg-white rounded-lg shadow-md" data-category="account">
                <button class="faq-question w-full text-left p-6 focus:outline-none focus:ring-2 focus:ring-blue-500 rounded-t-lg">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-medium text-gray-900">How do I reset my password?</h3>
                        <svg class="w-5 h-5 text-gray-400 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                </button>
                <div class="faq-answer hidden px-6 pb-6">
                    <p class="text-gray-600">Click on the "Forgot Password" link on the login page. Enter your email address and we'll send you a password reset link. Follow the instructions in the email to create a new password.</p>
                </div>
            </div>

            <div class="faq-item bg-white rounded-lg shadow-md" data-category="account">
                <button class="faq-question w-full text-left p-6 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-medium text-gray-900">How do I update my profile information?</h3>
                        <svg class="w-5 h-5 text-gray-400 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                </button>
                <div class="faq-answer hidden px-6 pb-6">
                    <p class="text-gray-600">Go to your dashboard and click on "Profile" in the navigation menu. You can update your personal information, contact details, and profile picture from there.</p>
                </div>
            </div>

            <!-- Assignment FAQs -->
            <div class="faq-item bg-white rounded-lg shadow-md" data-category="assignments">
                <button class="faq-question w-full text-left p-6 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-medium text-gray-900">How do I submit an assignment?</h3>
                        <svg class="w-5 h-5 text-gray-400 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                </button>
                <div class="faq-answer hidden px-6 pb-6">
                    <p class="text-gray-600">Navigate to the Assignments section from your dashboard. Find the assignment you want to submit and click "Submit Assignment". Upload your file and add any additional notes before submitting.</p>
                </div>
            </div>

            <div class="faq-item bg-white rounded-lg shadow-md" data-category="assignments">
                <button class="faq-question w-full text-left p-6 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-medium text-gray-900">What file formats are accepted for assignments?</h3>
                        <svg class="w-5 h-5 text-gray-400 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                </button>
                <div class="faq-answer hidden px-6 pb-6">
                    <p class="text-gray-600">We accept PDF, DOC, DOCX, PPT, PPTX, XLS, XLSX, TXT files up to 50MB in size. Make sure your file is not corrupted and can be opened by standard office applications.</p>
                </div>
            </div>

            <!-- Exam FAQs -->
            <div class="faq-item bg-white rounded-lg shadow-md" data-category="exams">
                <button class="faq-question w-full text-left p-6 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-medium text-gray-900">How do I take an online exam?</h3>
                        <svg class="w-5 h-5 text-gray-400 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                </button>
                <div class="faq-answer hidden px-6 pb-6">
                    <p class="text-gray-600">Go to the Exams section and find the exam you need to take. Click "Start Exam" when it's time. Make sure you have a stable internet connection and complete the exam within the allotted time.</p>
                </div>
            </div>

            <div class="faq-item bg-white rounded-lg shadow-md" data-category="exams">
                <button class="faq-question w-full text-left p-6 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-medium text-gray-900">What happens if I lose internet connection during an exam?</h3>
                        <svg class="w-5 h-5 text-gray-400 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                </button>
                <div class="faq-answer hidden px-6 pb-6">
                    <p class="text-gray-600">If you lose connection briefly, your answers are automatically saved. However, if the disconnection is prolonged, contact your teacher immediately. Do not refresh the page or close the browser.</p>
                </div>
            </div>

            <!-- Payment FAQs -->
            <div class="faq-item bg-white rounded-lg shadow-md" data-category="payments">
                <button class="faq-question w-full text-left p-6 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-medium text-gray-900">How do I pay my fees?</h3>
                        <svg class="w-5 h-5 text-gray-400 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                </button>
                <div class="faq-answer hidden px-6 pb-6">
                    <p class="text-gray-600">Go to the Fees section from your dashboard. Find the invoice you need to pay and click "Pay Now". Choose your payment method and complete the transaction.</p>
                </div>
            </div>

            <div class="faq-item bg-white rounded-lg shadow-md" data-category="payments">
                <button class="faq-question w-full text-left p-6 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-medium text-gray-900">What payment methods are accepted?</h3>
                        <svg class="w-5 h-5 text-gray-400 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                </button>
                <div class="faq-answer hidden px-6 pb-6">
                    <p class="text-gray-600">We accept credit/debit cards, bank transfers, and mobile money payments. All transactions are secured with industry-standard encryption.</p>
                </div>
            </div>

            <!-- Technical FAQs -->
            <div class="faq-item bg-white rounded-lg shadow-md" data-category="technical">
                <button class="faq-question w-full text-left p-6 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-medium text-gray-900">What are the system requirements?</h3>
                        <svg class="w-5 h-5 text-gray-400 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                </button>
                <div class="faq-answer hidden px-6 pb-6">
                    <p class="text-gray-600">You need a modern web browser (Chrome, Firefox, Safari, Edge), stable internet connection, and JavaScript enabled. For file uploads, ensure your files are not larger than 50MB.</p>
                </div>
            </div>

            <div class="faq-item bg-white rounded-lg shadow-md" data-category="technical">
                <button class="faq-question w-full text-left p-6 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-medium text-gray-900">Why can't I upload my file?</h3>
                        <svg class="w-5 h-5 text-gray-400 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                </button>
                <div class="faq-answer hidden px-6 pb-6">
                    <p class="text-gray-600">Check that your file is not larger than 50MB and is in a supported format (PDF, DOC, DOCX, etc.). Also ensure your internet connection is stable and try refreshing the page.</p>
                </div>
            </div>

            <div class="faq-item bg-white rounded-lg shadow-md" data-category="technical">
                <button class="faq-question w-full text-left p-6 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-medium text-gray-900">How do I clear my browser cache?</h3>
                        <svg class="w-5 h-5 text-gray-400 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                </button>
                <div class="faq-answer hidden px-6 pb-6">
                    <p class="text-gray-600">Press Ctrl+F5 (Windows) or Cmd+Shift+R (Mac) to hard refresh. For Chrome: Settings > Privacy > Clear browsing data. For Firefox: Settings > Privacy > Clear Data.</p>
                </div>
            </div>
        </div>

        <!-- Still Need Help -->
        <div class="mt-8 bg-blue-50 rounded-lg p-6 text-center">
            <h3 class="text-lg font-semibold text-blue-900 mb-2">Still need help?</h3>
            <p class="text-blue-700 mb-4">Can't find the answer you're looking for? Our support team is here to help.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('support.index') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                    </svg>
                    Contact Support
                </a>
                <a href="{{ route('help.index') }}" class="inline-flex items-center px-4 py-2 bg-white text-blue-600 border border-blue-600 rounded-md hover:bg-blue-50 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                    View Documentation
                </a>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // FAQ toggle functionality
    const faqQuestions = document.querySelectorAll('.faq-question');

    faqQuestions.forEach(question => {
        question.addEventListener('click', function() {
            const answer = this.nextElementSibling;
            const icon = this.querySelector('svg');

            answer.classList.toggle('hidden');
            icon.classList.toggle('rotate-180');
        });
    });

    // FAQ search functionality
    const searchInput = document.getElementById('faq-search');
    const faqItems = document.querySelectorAll('.faq-item');

    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();

        faqItems.forEach(item => {
            const question = item.querySelector('.faq-question h3').textContent.toLowerCase();
            const answer = item.querySelector('.faq-answer').textContent.toLowerCase();

            if (question.includes(searchTerm) || answer.includes(searchTerm)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    });

    // FAQ category filtering
    const categoryButtons = document.querySelectorAll('.faq-category');

    categoryButtons.forEach(button => {
        button.addEventListener('click', function() {
            const category = this.getAttribute('data-category');

            // Update button styles
            categoryButtons.forEach(btn => {
                btn.classList.remove('bg-blue-600', 'text-white');
                btn.classList.add('bg-gray-200', 'text-gray-700');
            });
            this.classList.remove('bg-gray-200', 'text-gray-700');
            this.classList.add('bg-blue-600', 'text-white');

            // Filter FAQ items
            faqItems.forEach(item => {
                if (category === 'all' || item.getAttribute('data-category') === category) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
});
</script>
@endsection