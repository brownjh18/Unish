<x-app-layout>
    <!-- Hero Section -->
    <div class="relative bg-gradient-to-br from-green-600 via-teal-600 to-cyan-500 text-white">
        <div class="absolute inset-0 bg-black bg-opacity-20"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="text-center">
                <h1 class="text-5xl md:text-6xl font-bold mb-6">
                    Get in <span class="text-yellow-300">Touch</span>
                </h1>
                <p class="text-xl md:text-2xl text-green-100 max-w-3xl mx-auto leading-relaxed">
                    Have questions? Need support? We're here to help you succeed with Unish.
                </p>
            </div>
        </div>
    </div>

    <!-- Contact Section -->
    <div class="bg-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
                <!-- Contact Form -->
                <div class="bg-gradient-to-br from-gray-50 to-gray-100 p-8 rounded-3xl shadow-lg">
                    <h2 class="text-3xl font-bold text-gray-900 mb-6">Send us a Message</h2>
                    <form class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">First Name</label>
                                <input type="text" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition duration-200" placeholder="John">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Last Name</label>
                                <input type="text" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition duration-200" placeholder="Doe">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
                            <input type="email" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition duration-200" placeholder="john@example.com">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Subject</label>
                            <select class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition duration-200">
                                <option>General Inquiry</option>
                                <option>Technical Support</option>
                                <option>Sales Question</option>
                                <option>Partnership Opportunity</option>
                                <option>Other</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Message</label>
                            <textarea rows="6" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition duration-200 resize-none" placeholder="Tell us how we can help you..."></textarea>
                        </div>

                        <button type="submit" class="w-full bg-gradient-to-r from-green-500 to-teal-600 text-white py-4 px-6 rounded-xl font-semibold text-lg hover:from-green-600 hover:to-teal-700 transition duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                            Send Message
                        </button>
                    </form>
                </div>

                <!-- Contact Information -->
                <div class="space-y-8">
                    <!-- Office Information -->
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-100 p-8 rounded-3xl shadow-lg">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Visit Our Office</h3>
                        <div class="space-y-4">
                            <div class="flex items-start">
                                <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900 mb-1">Address</h4>
                                    <p class="text-gray-600">123 Education Street<br>Suite 456<br>Learning City, LC 12345<br>United States</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Methods -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Phone -->
                        <div class="bg-gradient-to-br from-green-50 to-emerald-100 p-6 rounded-2xl shadow-lg">
                            <div class="flex items-center mb-4">
                                <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center mr-3">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Phone</h4>
                                    <p class="text-gray-600 text-sm">Mon-Fri 9AM-6PM EST</p>
                                </div>
                            </div>
                            <a href="tel:+15551234567" class="text-green-600 font-semibold hover:text-green-700 transition duration-200">
                                +1 (555) 123-4567
                            </a>
                        </div>

                        <!-- Email -->
                        <div class="bg-gradient-to-br from-purple-50 to-violet-100 p-6 rounded-2xl shadow-lg">
                            <div class="flex items-center mb-4">
                                <div class="w-10 h-10 bg-purple-500 rounded-full flex items-center justify-center mr-3">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Email</h4>
                                    <p class="text-gray-600 text-sm">We respond within 24 hours</p>
                                </div>
                            </div>
                            <a href="mailto:hello@unish.com" class="text-purple-600 font-semibold hover:text-purple-700 transition duration-200">
                                hello@unish.com
                            </a>
                        </div>
                    </div>

                    <!-- Support Hours -->
                    <div class="bg-gradient-to-br from-orange-50 to-red-100 p-8 rounded-3xl shadow-lg">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Support Hours</h3>
                        <div class="space-y-4">
                            <div class="flex justify-between items-center py-3 border-b border-orange-200">
                                <span class="font-medium text-gray-900">Monday - Friday</span>
                                <span class="text-orange-600 font-semibold">9:00 AM - 6:00 PM EST</span>
                            </div>
                            <div class="flex justify-between items-center py-3 border-b border-orange-200">
                                <span class="font-medium text-gray-900">Saturday</span>
                                <span class="text-orange-600 font-semibold">10:00 AM - 4:00 PM EST</span>
                            </div>
                            <div class="flex justify-between items-center py-3">
                                <span class="font-medium text-gray-900">Sunday</span>
                                <span class="text-gray-500">Closed</span>
                            </div>
                        </div>
                        <div class="mt-6 p-4 bg-orange-100 rounded-xl">
                            <p class="text-sm text-orange-800">
                                <strong>Emergency Support:</strong> For critical system issues, call our 24/7 emergency line at +1 (555) 911-HELP
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- FAQ Section -->
    <div class="bg-gray-50 py-20">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Frequently Asked Questions</h2>
                <p class="text-xl text-gray-600">Quick answers to common questions</p>
            </div>

            <div class="space-y-6">
                <div class="bg-white p-6 rounded-2xl shadow-lg">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">How quickly do you respond to support requests?</h3>
                    <p class="text-gray-600">We typically respond to all support requests within 24 hours during business days. For urgent technical issues, we aim to respond within 4 hours.</p>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-lg">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Do you offer phone support?</h3>
                    <p class="text-gray-600">Yes, we provide phone support for all our customers. Premium and Enterprise customers have access to priority phone support with dedicated account managers.</p>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-lg">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Can I schedule a demo?</h3>
                    <p class="text-gray-600">Absolutely! We offer personalized demos tailored to your specific needs. Contact our sales team to schedule a convenient time for your demonstration.</p>
                </div>
            </div>

            <div class="text-center mt-12">
                <a href="{{ route('faq.index') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-green-500 to-teal-600 text-white font-semibold rounded-xl hover:from-green-600 hover:to-teal-700 transition duration-300">
                    View All FAQs
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>
        </div>
    </div>

    <!-- Map Section -->
    <div class="bg-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Find Us</h2>
                <p class="text-xl text-gray-600">Visit our office or connect with us online</p>
            </div>

            <!-- Map Placeholder -->
            <div class="bg-gradient-to-br from-gray-200 to-gray-300 h-96 rounded-3xl shadow-lg flex items-center justify-center">
                <div class="text-center">
                    <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <h3 class="text-lg font-semibold text-gray-600 mb-2">Interactive Map</h3>
                    <p class="text-gray-500">123 Education Street, Learning City, LC 12345</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>