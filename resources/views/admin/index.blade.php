<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="mb-6">
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">Admin Dashboard</h3>
                    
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
                </div>

                <!-- Stats Overview -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h4 class="text-lg font-semibold text-blue-800">Total Customers</h4>
                        <p class="text-3xl font-bold text-blue-600">{{ $users->count() }}</p>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h4 class="text-lg font-semibold text-green-800">Total Products</h4>
                        <p class="text-3xl font-bold text-green-600">{{ $products->count() }}</p>
                    </div>
                    <div class="bg-purple-50 p-6 rounded-lg">
                        <h4 class="text-lg font-semibold text-purple-800">Total Orders</h4>
                        <p class="text-3xl font-bold text-purple-600">{{ $orders->count() }}</p>
                    </div>
                    <div class="bg-yellow-50 p-6 rounded-lg">
                        <h4 class="text-lg font-semibold text-yellow-800">Total Employees</h4>
                        <p class="text-3xl font-bold text-yellow-600">{{ \App\Models\User::where('role', 'employee')->count() }}</p>
                    </div>
                </div>

                <!-- Recent Orders -->
                <div class="mb-8">
                    <h4 class="text-xl font-semibold text-gray-700 mb-4">Recent Orders</h4>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order ID</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($orders->take(5) as $order)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $order->id }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $order->user->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $order->product->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                {{ $order->status }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                                            No orders found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div>
                    <h4 class="text-xl font-semibold text-gray-700 mb-4">Quick Actions</h4>
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                        <a href="{{ route('products.create') }}" class="bg-green-600 text-white px-4 py-3 rounded hover:bg-green-700 transition duration-300 text-center">
                            Add Product
                        </a>
                        <a href="{{ route('admin.customers') }}" class="bg-blue-600 text-white px-4 py-3 rounded hover:bg-blue-700 transition duration-300 text-center">
                            Manage Customers
                        </a>
                        <a href="{{ route('orders.index') }}" class="bg-purple-600 text-white px-4 py-3 rounded hover:bg-purple-700 transition duration-300 text-center">
                            View All Orders
                        </a>
                        <a href="{{ route('admin.employees') }}" class="bg-yellow-600 text-white px-4 py-3 rounded hover:bg-yellow-700 transition duration-300 text-center">
                            Manage Employees
                        </a>
                        <a href="{{ route('admin.addEmployeeForm') }}" class="bg-indigo-600 text-white px-4 py-3 rounded hover:bg-indigo-700 transition duration-300 text-center">
                            Add Employee
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>