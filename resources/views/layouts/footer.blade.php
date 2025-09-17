<footer class="bg-gradient-to-r from-gray-900 via-gray-800 to-gray-900 text-white">
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- Brand Section -->
            <div class="col-span-1 md:col-span-2">
                <div class="flex items-center mb-4">
                    <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-600 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-graduation-cap text-white text-xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold bg-gradient-to-r from-blue-400 to-purple-400 bg-clip-text text-transparent">
                        Unish
                    </h3>
                </div>
                <p class="text-gray-300 mb-6 leading-relaxed">
                    Empowering education through innovative technology. Connecting students, teachers, and administrators in a seamless digital ecosystem.
                </p>
                <div class="flex space-x-4">
                    <a href="#" class="w-10 h-10 bg-gray-700 hover:bg-blue-600 rounded-full flex items-center justify-center transition-colors duration-300">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-gray-700 hover:bg-blue-400 rounded-full flex items-center justify-center transition-colors duration-300">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-gray-700 hover:bg-pink-600 rounded-full flex items-center justify-center transition-colors duration-300">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-gray-700 hover:bg-red-600 rounded-full flex items-center justify-center transition-colors duration-300">
                        <i class="fab fa-youtube"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="text-lg font-semibold mb-4 text-white">Quick Links</h4>
                <ul class="space-y-2">
                    <li><a href="{{ route('about') }}" class="text-gray-300 hover:text-blue-400 transition-colors duration-300">About Us</a></li>
                    <li><a href="{{ route('features') }}" class="text-gray-300 hover:text-blue-400 transition-colors duration-300">Features</a></li>
                    <li><a href="{{ route('pricing') }}" class="text-gray-300 hover:text-blue-400 transition-colors duration-300">Pricing</a></li>
                    <li><a href="{{ route('support.index') }}" class="text-gray-300 hover:text-blue-400 transition-colors duration-300">Support</a></li>
                    <li><a href="{{ route('contact') }}" class="text-gray-300 hover:text-blue-400 transition-colors duration-300">Contact</a></li>
                </ul>
            </div>

            <!-- Support -->
            <div>
                <h4 class="text-lg font-semibold mb-4 text-white">Support</h4>
                <ul class="space-y-2">
                    <li><a href="{{ route('help.index') }}" class="text-gray-300 hover:text-blue-400 transition-colors duration-300">Help Center</a></li>
                    <li><a href="{{ route('documentation') }}" class="text-gray-300 hover:text-blue-400 transition-colors duration-300">Documentation</a></li>
                    <li><a href="{{ route('api') }}" class="text-gray-300 hover:text-blue-400 transition-colors duration-300">API Reference</a></li>
                    <li><a href="{{ route('status') }}" class="text-gray-300 hover:text-blue-400 transition-colors duration-300">Status Page</a></li>
                    <li><a href="{{ route('privacy-policy') }}" class="text-gray-300 hover:text-blue-400 transition-colors duration-300">Privacy Policy</a></li>
                </ul>
            </div>
        </div>

        <!-- Bottom Section -->
        <div class="border-t border-gray-700 mt-8 pt-8 flex flex-col md:flex-row justify-between items-center">
            <p class="text-gray-400 text-sm">
                © {{ date('Y') }} Unish. All rights reserved.
            </p>
            <div class="flex space-x-6 mt-4 md:mt-0">
                <a href="{{ route('terms') }}" class="text-gray-400 hover:text-blue-400 text-sm transition-colors duration-300">Terms of Service</a>
                <a href="{{ route('privacy-policy') }}" class="text-gray-400 hover:text-blue-400 text-sm transition-colors duration-300">Privacy Policy</a>
                <a href="{{ route('cookie-policy') }}" class="text-gray-400 hover:text-blue-400 text-sm transition-colors duration-300">Cookie Policy</a>
            </div>
        </div>
    </div>
</footer>