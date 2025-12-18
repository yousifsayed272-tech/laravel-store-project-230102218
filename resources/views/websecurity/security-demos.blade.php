<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Security Vulnerability Demonstrations') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="security-demos-container">
                        <div class="text-center mb-8">
                            <h3 class="text-2xl font-bold mb-2">Web Security Vulnerability Demonstrations</h3>
                            <p class="text-gray-600">Educational examples of common web security vulnerabilities</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- SQL Injection Section -->
                            <div class="bg-red-50 border border-red-200 rounded-lg p-6">
                                <h4 class="text-xl font-bold text-red-800 mb-3">SQL Injection</h4>
                                <p class="text-red-700 mb-4">Demonstrates how malicious SQL code can be injected into queries</p>
                                
                                <div class="space-y-3">
                                    <a href="{{ route('security.sql-injection') }}" class="block w-full bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded text-center transition duration-300">
                                        Vulnerable SQL Injection Demo
                                    </a>
                                    <a href="{{ route('security.sql-injection-secure') }}" class="block w-full bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded text-center transition duration-300">
                                        Secure SQL Injection Prevention
                                    </a>
                                    <a href="{{ route('security.unsafe-sql') }}" class="block w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-2 px-4 rounded text-center transition duration-300">
                                        Unsafe DB::unprepared Demo
                                    </a>
                                </div>
                            </div>

                            <!-- XSS Section -->
                            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6">
                                <h4 class="text-xl font-bold text-yellow-800 mb-3">Cross-Site Scripting (XSS)</h4>
                                <p class="text-yellow-700 mb-4">Shows how malicious scripts can be injected into web pages</p>
                                
                                <div class="space-y-3">
                                    <a href="{{ route('security.xss') }}" class="block w-full bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded text-center transition duration-300">
                                        Stored XSS Demo
                                    </a>
                                    <a href="{{ route('security.xss-secure') }}" class="block w-full bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded text-center transition duration-300">
                                        Secure XSS Prevention
                                    </a>
                                    <a href="{{ route('security.reflected-xss') }}" class="block w-full bg-purple-500 hover:bg-purple-600 text-white font-bold py-2 px-4 rounded text-center transition duration-300">
                                        Reflected XSS Demo
                                    </a>
                                    <a href="{{ route('security.dom-xss') }}" class="block w-full bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded text-center transition duration-300">
                                        DOM-based XSS Demo
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
                            <h4 class="text-xl font-bold text-blue-800 mb-3">Important Security Notes</h4>
                            <ul class="list-disc pl-5 text-blue-700 space-y-2">
                                <li>These demos are for educational purposes only</li>
                                <li>Never use vulnerable code in production environments</li>
                                <li>Always sanitize and validate user input</li>
                                <li>Use parameterized queries to prevent SQL injection</li>
                                <li>Escape output to prevent XSS attacks</li>
                                <li>Regularly update dependencies and frameworks</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>