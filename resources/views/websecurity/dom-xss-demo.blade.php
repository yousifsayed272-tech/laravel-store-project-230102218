<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('DOM-based XSS Demo') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="dom-xss-demo-container">
                        <div class="text-center mb-8">
                            <h3 class="text-2xl font-bold mb-2">DOM-based Cross-Site Scripting (XSS) Demo</h3>
                            <p class="text-gray-600">This page demonstrates how DOM-based XSS vulnerabilities can be exploited</p>
                        </div>

                        <div class="bg-red-100 border-l-4 border-red-500 p-4 mb-6">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-red-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm text-red-700">
                                        <strong>WARNING:</strong> This page contains intentionally vulnerable JavaScript code for educational purposes only.
                                        Never use this approach in production code.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                            <div>
                                <h4 class="text-xl font-bold mb-4">Dynamic Content Generator</h4>
                                
                                <div class="mb-4">
                                    <label class="block text-gray-700 text-sm font-bold mb-2" for="dynamic-content">
                                        Content to Display
                                    </label>
                                    <input id="dynamic-content" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                                           type="text" placeholder='Try: <script>alert("DOM XSS Attack!")</script>'>
                                    <p class="text-gray-500 text-xs mt-1">Try entering: <code class="bg-gray-200 px-1">&lt;script&gt;alert("DOM XSS Attack!")&lt;/script&gt;</code></p>
                                </div>
                                
                                <div class="flex items-center justify-between mb-6">
                                    <button id="generate-btn" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                        Generate Content
                                    </button>
                                    <button id="clear-btn" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                        Clear
                                    </button>
                                </div>

                                <div class="bg-gray-50 p-4 rounded">
                                    <h5 class="font-bold mb-2">Vulnerable JavaScript Code:</h5>
                                    <pre class="bg-black text-green-400 p-3 rounded text-sm overflow-x-auto"><code>// VULNERABLE CODE - Direct DOM manipulation
document.getElementById('generate-btn').addEventListener('click', function() {
    const content = document.getElementById('dynamic-content').value;
    // DANGEROUS: Using innerHTML with unsanitized user input
    document.getElementById('result').innerHTML = content;
});</code></pre>
                                </div>
                            </div>

                            <div>
                                <h4 class="text-xl font-bold mb-4">Generated Content</h4>
                                
                                <div id="result" class="bg-white border-2 border-dashed border-gray-300 rounded p-6 min-h-[200px] flex items-center justify-center text-gray-500">
                                    Generated content will appear here
                                </div>

                                <div class="mt-6 bg-yellow-50 border border-yellow-200 rounded p-4">
                                    <h5 class="font-bold mb-2">How DOM-based XSS Works</h5>
                                    <ul class="list-disc pl-5 text-sm text-gray-600 space-y-1">
                                        <li>JavaScript directly manipulates the DOM using unsanitized user input</li>
                                        <li>No server interaction is needed for the attack to occur</li>
                                        <li>The malicious script executes in the victim's browser context</li>
                                        <li>Traditional server-side protections don't prevent this type of attack</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="mt-8 bg-blue-50 border-l-4 border-blue-400 p-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                                        <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-blue-800">Prevention Techniques</h3>
                                    <div class="mt-2 text-sm text-blue-700">
                                        <ul class="list-disc pl-5 space-y-1">
                                            <li>Use <code class="bg-gray-200 px-1">textContent</code> instead of <code class="bg-gray-200 px-1">innerHTML</code> when inserting user data</li>
                                            <li>Sanitize user input before DOM manipulation with libraries like DOMPurify</li>
                                            <li>Use safe DOM manipulation methods that automatically escape content</li>
                                            <li>Implement Content Security Policy (CSP) headers</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // VULNERABLE CODE - Direct DOM manipulation with unsanitized input
        document.getElementById('generate-btn').addEventListener('click', function() {
            const content = document.getElementById('dynamic-content').value;
            // DANGEROUS: Using innerHTML with unsanitized user input
            document.getElementById('result').innerHTML = content;
        });

        document.getElementById('clear-btn').addEventListener('click', function() {
            document.getElementById('result').innerHTML = 'Generated content will appear here';
            document.getElementById('dynamic-content').value = '';
        });
    </script>
</x-app-layout>