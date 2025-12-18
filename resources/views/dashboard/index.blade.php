<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <div class="mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">Welcome, {{ auth()->user()->name }}!</h3>
                    <p class="text-gray-600">You are logged in as {{ auth()->user()->role }}</p>
                    
                    @if(auth()->user()->role === 'customer')
                        <p class="text-gray-600">Your Credit: ${{ number_format(auth()->user()->credit, 2) }}</p>
                    @endif
                </div>
                
                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                        {{ session('success') }}
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                        {{ session('error') }}
                    </div>
                @endif
                
                <!-- Role-based Buttons -->
                @if(auth()->check() && trim(strtolower(auth()->user()->role)) === 'admin')
                    <div class="mb-6">
                        <p class="text-gray-700 mb-2">Admin Functions:</p>
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('admin.index') }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition duration-300">Admin Panel</a>
                            <a href="{{ route('products.index') }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition duration-300">Manage Products</a>
                            <a href="{{ route('orders.index') }}" class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700 transition duration-300">View Orders</a>
                        </div>
                    </div>
                @elseif(auth()->check() && trim(strtolower(auth()->user()->role)) === 'employee')
                    <div class="mb-6">
                        <p class="text-gray-700 mb-2">Employee Functions:</p>
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('products.index') }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition duration-300">Manage Products</a>
                            <a href="{{ route('orders.index') }}" class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700 transition duration-300">View Orders</a>
                        </div>
                    </div>
                @elseif(auth()->check() && trim(strtolower(auth()->user()->role)) === 'customer')
                    <div class="mb-6">
                        <a href="{{ route('orders.index') }}" class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700 transition duration-300">My Orders</a>
                    </div>
                @endif

                <!-- Products Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($products as $product)
                        <div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-200">
                            <div class="p-6">
                                <h3 class="text-xl font-semibold mb-2 text-gray-800">{{ $product->name }}</h3>
                                <p class="text-lg font-bold text-green-600 mb-2">${{ $product->price }}</p>
                                <p class="text-gray-600 mb-4">{{ $product->description ?? 'No description available.' }}</p>
                                
                                @if(auth()->check() && (trim(strtolower(auth()->user()->role)) === 'admin' || trim(strtolower(auth()->user()->role)) === 'employee'))
                                    <p class="text-gray-500 text-sm mb-3">Quantity: {{ $product->quantity }}</p>
                                @endif
                                
                                <div class="flex justify-between items-center">
                                    @if(auth()->check() && (trim(strtolower(auth()->user()->role)) === 'admin' || trim(strtolower(auth()->user()->role)) === 'employee'))
                                        <div class="space-x-2">
                                            <a href="{{ route('products.edit', $product->id) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm transition duration-300">Edit</a>
                                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded text-sm transition duration-300" onclick="return confirm('Are you sure you want to delete this product?')">Delete</button>
                                            </form>
                                        </div>
                                    @elseif(auth()->check() && trim(strtolower(auth()->user()->role)) === 'customer')
                                        <!-- Always show Buy button for customers -->
                                        <form action="{{ route('checkout', $product->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded transition duration-300">Buy Now</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if($products->count() === 0)
                    <div class="text-center py-8">
                        <p class="text-gray-500 text-lg">No products available.</p>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>