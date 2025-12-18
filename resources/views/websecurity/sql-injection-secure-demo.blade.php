<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Secure SQL Injection Prevention') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="sql-injection-secure-demo-container">
                        <div class="text-center mb-8">
                            <h3 class="text-2xl font-bold mb-2">Secure SQL Injection Prevention</h3>
                            <p class="text-gray-600">This page demonstrates how to prevent SQL injection vulnerabilities</p>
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
                                        <strong>SECURE:</strong> This page uses parameterized queries to prevent SQL injection attacks.
                                        This is the recommended approach for database interactions.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                            <div>
                                <h4 class="text-xl font-bold mb-4">Search Users by ID (Secure)</h4>
                                <form method="GET" action="{{ route('security.sql-injection-secure') }}" class="mb-6">
                                    <div class="mb-4">
                                        <label class="block text-gray-700 text-sm font-bold mb-2" for="user_id">
                                            User ID
                                        </label>
                                        <input name="user_id" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                                               id="user_id" type="text" placeholder="Enter user ID" value="{{ $userId ?? '' }}">
                                        <p class="text-gray-500 text-xs mt-1">Try the same malicious inputs - they won't work here</p>
                                    </div>
                                    
                                    <div class="flex items-center justify-between">
                                        <button class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" type="submit">
                                            Search User
                                        </button>
                                    </div>
                                </form>

                                <div class="bg-gray-50 p-4 rounded">
                                    <h5 class="font-bold mb-2">Secure Code Example:</h5>
                                    <pre class="bg-black text-green-400 p-3 rounded text-sm overflow-x-auto"><code>// SECURE CODE - Using parameterized queries
$query = "SELECT * FROM users WHERE id = ?";
$users = DB::select($query, [$userId]);</code></pre>
                                </div>
                            </div>

                            <div>
                                <h4 class="text-xl font-bold mb-4">Results</h4>
                                
                                @if($error)
                                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                                        <strong>Error:</strong> {{ $error }}
                                    </div>
                                @endif

                                @if($query)
                                    <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded mb-4">
                                        <strong>Executed Query:</strong> 
                                        <pre class="mt-2">{{ $query }}</pre>
                                    </div>
                                @endif

                                @if(count($users) > 0)
                                    <div class="overflow-x-auto">
                                        <table class="min-w-full bg-white border border-gray-200">
                                            <thead>
                                                <tr class="bg-gray-100">
                                                    <th class="py-2 px-4 border-b">ID</th>
                                                    <th class="py-2 px-4 border-b">Name</th>
                                                    <th class="py-2 px-4 border-b">Email</th>
                                                    <th class="py-2 px-4 border-b">Role</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($users as $user)
                                                    <tr>
                                                        <td class="py-2 px-4 border-b">{{ $user->id }}</td>
                                                        <td class="py-2 px-4 border-b">{{ $user->name }}</td>
                                                        <td class="py-2 px-4 border-b">{{ $user->email }}</td>
                                                        <td class="py-2 px-4 border-b">{{ $user->role }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @elseif($userId)
                                    <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded">
                                        No users found for ID: {{ $userId }}
                                    </div>
                                @else
                                    <div class="bg-gray-100 border border-gray-400 text-gray-700 px-4 py-3 rounded">
                                        Enter a user ID to search for users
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
                                            <li>Always use parameterized queries or prepared statements</li>
                                            <li>Never concatenate user input directly into SQL queries</li>
                                            <li>Validate and sanitize all user input</li>
                                            <li>Use ORM frameworks that automatically handle parameterization</li>
                                            <li>Apply principle of least privilege for database accounts</li>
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