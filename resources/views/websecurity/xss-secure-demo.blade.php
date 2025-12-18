<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Secure XSS Prevention') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="xss-secure-demo-container">
                        <div class="text-center mb-8">
                            <h3 class="text-2xl font-bold mb-2">Secure Cross-Site Scripting (XSS) Prevention</h3>
                            <p class="text-gray-600">This page demonstrates how to prevent XSS vulnerabilities</p>
                        </div>

                        <div class="bg-green-100 border-l-4 border-green-500 p-4 mb-6">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-green-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm text-green-700">
                                        <strong>SECURE:</strong> This page uses proper output escaping to prevent XSS attacks.
                                        This is the recommended approach for displaying user-generated content.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                            <div>
                                <h4 class="text-xl font-bold mb-4">Post a Message (Secure)</h4>
                                <form method="GET" action="{{ route('security.xss-secure') }}" class="mb-6">
                                    <div class="mb-4">
                                        <label class="block text-gray-700 text-sm font-bold mb-2" for="message">
                                            Message
                                        </label>
                                        <textarea name="message" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                                                  id="message" rows="4" placeholder='Try: <script>alert("XSS Attack!")</script>'>{{ $message ?? '' }}</textarea>
                                        <p class="text-gray-500 text-xs mt-1">Try the same malicious inputs - they won't execute here</p>
                                    </div>
                                    
                                    <div class="flex items-center justify-between">
                                        <button class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" type="submit">
                                            Post Message
                                        </button>
                                    </div>
                                </form>

                                <div class="bg-gray-50 p-4 rounded">
                                    <h5 class="font-bold mb-2">Secure Code Example:</h5>
                                    <pre class="bg-black text-green-400 p-3 rounded text-sm overflow-x-auto"><code>// SECURE CODE - Sanitizing user input
$sanitizedMessage = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
$savedMessages[] = [
    'content' => $sanitizedMessage,  // Properly escaped!
    'timestamp' => now()->format('Y-m-d H:i:s')
];</code></pre>
                                </div>
                            </div>

                            <div>
                                <h4 class="text-xl font-bold mb-4">Posted Messages</h4>
                                
                                @if(count($savedMessages) > 0)
                                    <div class="space-y-4">
                                        @foreach(array_reverse($savedMessages) as $msg)
                                            <div class="bg-white border border-gray-200 rounded p-4">
                                                <div class="text-sm text-gray-500 mb-2">{{ $msg['timestamp'] }}</div>
                                                <div class="message-content">
                                                    {{ $msg['content'] }} <!-- SECURE: Escaping output with double curly braces -->
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="bg-gray-100 border border-gray-400 text-gray-700 px-4 py-3 rounded">
                                        No messages posted yet. Post a message to see it displayed here.
                                    </div>
                                @endif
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
                                    <h3 class="text-sm font-medium text-blue-800">Security Best Practices</h3>
                                    <div class="mt-2 text-sm text-blue-700">
                                        <ul class="list-disc pl-5 space-y-1">
                                            <li>Always escape output when displaying user-generated content</li>
                                            <li>Use <code class="bg-gray-200 px-1">{{ '{' }}{ $variable }}</code> in Blade templates for automatic escaping</li>
                                            <li>Sanitize input with <code class="bg-gray-200 px-1">htmlspecialchars()</code> or similar functions</li>
                                            <li>Use Content Security Policy (CSP) headers</li>
                                            <li>Validate and sanitize all user input</li>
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
</x-app-layout>