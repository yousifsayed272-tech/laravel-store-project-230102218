<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('File Encryption/Decryption Tools') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="encryption-tools-container">
                        <div class="text-center mb-8">
                            <h3 class="text-2xl font-bold mb-2">Secure File Encryption Utility</h3>
                            <p class="text-gray-600">Encrypt and decrypt your files securely with password protection</p>
                        </div>

                        <!-- Tabs -->
                        <div class="mb-6 border-b border-gray-200">
                            <nav class="flex flex-wrap -mb-px">
                                <button id="encrypt-tab" class="tab-button inline-block py-2 px-4 text-blue-600 font-semibold border-b-2 border-blue-600" onclick="showTab('encrypt')">Encrypt File</button>
                                <button id="decrypt-tab" class="tab-button inline-block py-2 px-4 text-gray-500 hover:text-gray-700 font-semibold" onclick="showTab('decrypt')">Decrypt File</button>
                            </nav>
                        </div>

                        <!-- Encrypt File Tab -->
                        <div id="encrypt-tab-content" class="tab-content">
                            <h4 class="text-xl font-bold mb-4">Encrypt a File</h4>
                            <p class="mb-4 text-gray-600">Upload a file and protect it with a password. The encrypted file will be downloaded automatically.</p>
                            
                            @if(session('error'))
                                <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                                    {{ session('error') }}
                                </div>
                            @endif
                            
                            <form action="{{ route('encryption.encrypt') }}" method="POST" enctype="multipart/form-data" class="mb-6">
                                @csrf
                                <div class="mb-4">
                                    <label class="block text-gray-700 text-sm font-bold mb-2" for="encrypt-file">
                                        Select File to Encrypt
                                    </label>
                                    <input name="file" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                                           id="encrypt-file" type="file" required>
                                    <p class="text-gray-500 text-xs mt-1">Maximum file size: 10MB</p>
                                </div>
                                
                                <div class="mb-4">
                                    <label class="block text-gray-700 text-sm font-bold mb-2" for="encrypt-password">
                                        Encryption Password
                                    </label>
                                    <input name="password" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                                           id="encrypt-password" type="password" placeholder="Enter a strong password" required minlength="6">
                                    <p class="text-gray-500 text-xs mt-1">Minimum 6 characters</p>
                                </div>
                                
                                <div class="flex items-center justify-between">
                                    <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" type="submit">
                                        Encrypt File
                                    </button>
                                </div>
                            </form>
                            
                            <div class="bg-blue-50 p-4 rounded">
                                <h5 class="font-bold text-blue-800 mb-2">How It Works:</h5>
                                <ul class="list-disc pl-5 text-blue-700 text-sm">
                                    <li>Your file is encrypted using Laravel's built-in encryption</li>
                                    <li>The password is used to secure the encryption key</li>
                                    <li>Encrypted files have a .enc extension</li>
                                    <li>Only someone with the correct password can decrypt the file</li>
                                </ul>
                            </div>
                        </div>

                        <!-- Decrypt File Tab -->
                        <div id="decrypt-tab-content" class="tab-content hidden">
                            <h4 class="text-xl font-bold mb-4">Decrypt a File</h4>
                            <p class="mb-4 text-gray-600">Upload an encrypted file and enter the password to decrypt it.</p>
                            
                            @if(session('error'))
                                <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                                    {{ session('error') }}
                                </div>
                            @endif
                            
                            <form action="{{ route('encryption.decrypt') }}" method="POST" enctype="multipart/form-data" class="mb-6">
                                @csrf
                                <div class="mb-4">
                                    <label class="block text-gray-700 text-sm font-bold mb-2" for="decrypt-file">
                                        Select Encrypted File
                                    </label>
                                    <input name="encrypted_file" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                                           id="decrypt-file" type="file" accept=".enc" required>
                                    <p class="text-gray-500 text-xs mt-1">Only .enc files are accepted</p>
                                </div>
                                
                                <div class="mb-4">
                                    <label class="block text-gray-700 text-sm font-bold mb-2" for="decrypt-password">
                                        Decryption Password
                                    </label>
                                    <input name="password" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                                           id="decrypt-password" type="password" placeholder="Enter the password used for encryption" required minlength="6">
                                </div>
                                
                                <div class="flex items-center justify-between">
                                    <button class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" type="submit">
                                        Decrypt File
                                    </button>
                                </div>
                            </form>
                            
                            <div class="bg-green-50 p-4 rounded">
                                <h5 class="font-bold text-green-800 mb-2">Security Notes:</h5>
                                <ul class="list-disc pl-5 text-green-700 text-sm">
                                    <li>Files are encrypted using AES-256-CBC algorithm</li>
                                    <li>Passwords are never stored on the server</li>
                                    <li>Files are automatically deleted after download</li>
                                    <li>Always use a strong, unique password for each file</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showTab(tabName) {
            // Hide all tab contents
            document.getElementById('encrypt-tab-content').classList.add('hidden');
            document.getElementById('decrypt-tab-content').classList.add('hidden');
            
            // Remove active class from all tab buttons
            document.getElementById('encrypt-tab').classList.remove('text-blue-600', 'font-semibold', 'border-b-2', 'border-blue-600');
            document.getElementById('encrypt-tab').classList.add('text-gray-500', 'hover:text-gray-700');
            document.getElementById('decrypt-tab').classList.remove('text-blue-600', 'font-semibold', 'border-b-2', 'border-blue-600');
            document.getElementById('decrypt-tab').classList.add('text-gray-500', 'hover:text-gray-700');
            
            // Show the selected tab content
            if (tabName === 'encrypt') {
                document.getElementById('encrypt-tab-content').classList.remove('hidden');
                document.getElementById('encrypt-tab').classList.remove('text-gray-500', 'hover:text-gray-700');
                document.getElementById('encrypt-tab').classList.add('text-blue-600', 'font-semibold', 'border-b-2', 'border-blue-600');
            } else if (tabName === 'decrypt') {
                document.getElementById('decrypt-tab-content').classList.remove('hidden');
                document.getElementById('decrypt-tab').classList.remove('text-gray-500', 'hover:text-gray-700');
                document.getElementById('decrypt-tab').classList.add('text-blue-600', 'font-semibold', 'border-b-2', 'border-blue-600');
            }
        }
    </script>
</x-app-layout>