<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ auth()->user()->role === 'admin' ? 'All Orders' : 'My Orders' }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if($orders->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    @if(auth()->user()->role === 'admin')
                                        <th class="py-2 px-4 border-b text-left text-gray-600 font-semibold">Customer</th>
                                    @endif
                                    <th class="py-2 px-4 border-b text-left text-gray-600 font-semibold">Product</th>
                                    <th class="py-2 px-4 border-b text-left text-gray-600 font-semibold">Status</th>
                                    <th class="py-2 px-4 border-b text-left text-gray-600 font-semibold">Ordered At</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $order)
                                    <tr class="hover:bg-gray-50">
                                        @if(auth()->user()->role === 'admin')
                                            <td class="py-2 px-4 border-b">{{ $order->user->name }}</td>
                                        @endif
                                        <td class="py-2 px-4 border-b">{{ $order->product->name }}</td>
                                        <td class="py-2 px-4 border-b">
                                            <span class="px-2 py-1 text-xs rounded-full 
                                                @if($order->status === 'pending') bg-yellow-100 text-yellow-800
                                                @elseif($order->status === 'completed') bg-green-100 text-green-800
                                                @else bg-red-100 text-red-800
                                                @endif">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </td>
                                        <td class="py-2 px-4 border-b">{{ $order->created_at->format('d-m-Y H:i') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-gray-500 text-center py-4">{{ auth()->user()->role === 'admin' ? 'No orders yet.' : 'You have no orders yet.' }}</p>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
