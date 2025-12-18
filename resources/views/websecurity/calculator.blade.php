<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Simple Calculator') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="calculator-container max-w-md mx-auto">
                        <div class="mb-4">
                            <label for="number1" class="block text-gray-700 text-sm font-bold mb-2">First Number:</label>
                            <input type="number" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="number1" step="any">
                        </div>
                        
                        <div class="mb-4">
                            <label for="number2" class="block text-gray-700 text-sm font-bold mb-2">Second Number:</label>
                            <input type="number" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="number2" step="any">
                        </div>
                        
                        <div class="mb-4">
                            <label for="operation" class="block text-gray-700 text-sm font-bold mb-2">Operation:</label>
                            <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="operation">
                                <option value="add">Addition (+)</option>
                                <option value="subtract">Subtraction (-)</option>
                                <option value="multiply">Multiplication (×)</option>
                                <option value="divide">Division (÷)</option>
                            </select>
                        </div>
                        
                        <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline w-full" onclick="calculate()">
                            Calculate
                        </button>
                        
                        <div class="result mt-6 p-4 bg-gray-100 rounded">
                            <h3 class="text-lg font-bold">Result: <span id="result" class="text-blue-600">-</span></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    function calculate() {
        const num1 = parseFloat(document.getElementById('number1').value);
        const num2 = parseFloat(document.getElementById('number2').value);
        const operation = document.getElementById('operation').value;
        let result;
        
        if (isNaN(num1) || isNaN(num2)) {
            result = "Please enter valid numbers";
        } else {
            switch(operation) {
                case 'add':
                    result = num1 + num2;
                    break;
                case 'subtract':
                    result = num1 - num2;
                    break;
                case 'multiply':
                    result = num1 * num2;
                    break;
                case 'divide':
                    if (num2 === 0) {
                        result = "Cannot divide by zero";
                    } else {
                        result = num1 / num2;
                    }
                    break;
                default:
                    result = "Invalid operation";
            }
        }
        
        document.getElementById('result').textContent = result;
    }
    </script>
</x-app-layout>