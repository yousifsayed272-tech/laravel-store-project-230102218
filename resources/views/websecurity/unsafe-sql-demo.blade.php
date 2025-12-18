<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Unsafe DB::unprepared SQL Demo') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="unsafe-sql-demo-container">
                        <div class="text-center mb-8">
                            <h3 class="text-2xl font-bold mb-2">Unsafe DB::unprepared SQL Demo</h3>
                            <p class="text-gray-600">This page demonstrates the dangers of using DB::unprepared for SQL execution</p>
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
                                        <strong>WARNING:</strong> This page uses DB::unprepared which is inherently unsafe and should never be used with user input.
                                        This is for educational purposes only to demonstrate why this function is dangerous.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                            <div>
                                <h4 class="text-xl font-bold mb-4">Execute Raw SQL Query</h4>
                                <form method="GET" action="{{ route('security.unsafe-sql') }}" class="mb-6">
                                    <div class="mb-4">
                                        <label class="block text-gray-700 text-sm font-bold mb-2" for="query">
                                            SQL Query
                                        </label>
                                        <textarea name="query" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                                                  id="query" rows="6" placeholder="Enter SQL query">{{ $query ?? '' }}</textarea>
                                        <p class="text-gray-500 text-xs mt-1">Try: <code class="bg-gray-200 px-1">SELECT * FROM users</code></p>
                                    </div>
                                    
                                    <div class="flex items-center justify-between">
                                        <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" type="submit">
                                            Execute Query
                                        </button>
                                    </div>
                                </form>

                                <div class="bg-gray-50 p-4 rounded">
                                    <h5 class="font-bold mb-2">Dangerous Code Example:</h5>
                                    <pre class="bg-black text-green-400 p-3 rounded text-sm overflow-x-auto"><code>// DANGEROUS CODE - Using DB::unprepared
DB::unprepared($query); // Executes raw SQL without any protection

// Why this is dangerous:
// 1. No parameter binding
// 2. No query validation
// 3. Direct execution of user input
// 4. Vulnerable to all SQL injection techniques</code></pre>
                                </div>
                            </div>

                            <div>
                                <h4 class="text-xl font-bold mb-4">Query Results</h4>
                                
                                @if($error)
                                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                                        <strong>Database Error:</strong> 
                                        <pre class="mt-2 text-sm">{{ $error }}</pre>
                                    </div>
                                @endif

                                @if($query)
                                    <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded mb-4">
                                        <strong>Executed Query:</strong> 
                                        <pre class="mt-2">{{ $query }}</pre>
                                    </div>
                                @endif

                                @if(isset($results))
                                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                                        <strong>Query Executed Successfully</strong>
                                        <p class="mt-2">Results: {{ $results ? 'TRUE' : 'FALSE or no results' }}</p>
                                    </div>
                                @elseif($query)
                                    <div class="bg-gray-100 border border-gray-400 text-gray-700 px-4 py-3 rounded">
                                        Submit a query to see results
                                    </div>
                                @endif

                                <div class="mt-6 bg-yellow-50 border border-yellow-200 rounded p-4">
                                    <h5 class="font-bold mb-2">Why DB::unprepared Exists</h5>
                                    <ul class="list-disc pl-5 text-sm text-gray-600 space-y-1">
                                        <li>For executing complex SQL statements that can't be parameterized</li>
                                        <li>For running database-specific commands (CREATE DATABASE, etc.)</li>
                                        <li>For bulk operations where prepared statements have overhead</li>
                                        <li><strong>NEVER</strong> for handling user input directly</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="mt-8 bg-orange-50 border-l-4 border-orange-400 p-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-orange-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-orange-800">Safe Usage of DB::unprepared</h3>
                                    <div class="mt-2 text-sm text-orange-700">
                                        <ul class="list-disc pl-5 space-y-1">
                                            <li>Only use with trusted, hardcoded SQL statements</li>
                                            <li>Never pass user input directly to this function</li>
                                            <li>Validate and sanitize all inputs before constructing queries</li>
                                            <li>Consider using parameterized queries instead when possible</li>
                                            <li>Use prepared statements for dynamic queries with user input</li>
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