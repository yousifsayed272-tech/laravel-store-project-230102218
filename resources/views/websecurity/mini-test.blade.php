<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mini Test') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="test-container">
                        <!-- Tabs -->
                        <div class="mb-6 border-b border-gray-200">
                            <nav class="flex flex-wrap -mb-px">
                                <button id="add-tab" class="tab-button inline-block py-2 px-4 text-blue-600 font-semibold border-b-2 border-blue-600" onclick="showTab('add')">Add Questions</button>
                                <button id="test-tab" class="tab-button inline-block py-2 px-4 text-gray-500 hover:text-gray-700 font-semibold" onclick="showTab('test')">Take Test</button>
                            </nav>
                        </div>

                        <!-- Add Questions Tab -->
                        <div id="add-tab-content" class="tab-content">
                            <h3 class="text-xl font-bold mb-4">Add New Question</h3>
                            <form action="{{ route('mini-test.add-question') }}" method="POST" class="mb-8">
                                @csrf
                                <div class="mb-4">
                                    <label class="block text-gray-700 text-sm font-bold mb-2" for="question">
                                        Question
                                    </label>
                                    <input name="question" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                                           id="question" type="text" placeholder="Enter your question" required>
                                </div>
                                
                                <div class="mb-4">
                                    <label class="block text-gray-700 text-sm font-bold mb-2">
                                        Options
                                    </label>
                                    <div class="space-y-2">
                                        <input name="option1" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                                               type="text" placeholder="Option 1" required>
                                        <input name="option2" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                                               type="text" placeholder="Option 2" required>
                                        <input name="option3" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                                               type="text" placeholder="Option 3" required>
                                        <input name="option4" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                                               type="text" placeholder="Option 4" required>
                                    </div>
                                </div>
                                
                                <div class="mb-4">
                                    <label class="block text-gray-700 text-sm font-bold mb-2" for="correct_answer">
                                        Correct Answer
                                    </label>
                                    <select name="correct_answer" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                                            id="correct_answer" required>
                                        <option value="0">Option 1</option>
                                        <option value="1">Option 2</option>
                                        <option value="2">Option 3</option>
                                        <option value="3">Option 4</option>
                                    </select>
                                </div>
                                
                                <div class="flex items-center justify-between">
                                    <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" type="submit">
                                        Add Question
                                    </button>
                                </div>
                            </form>
                            
                            <h3 class="text-xl font-bold mb-4">Existing Questions</h3>
                            <div class="bg-gray-50 p-4 rounded">
                                @if(count($questions) > 0)
                                    @foreach($questions as $question)
                                    <div class="mb-4 p-3 border border-gray-200 rounded">
                                        <p class="font-semibold">{{ $loop->iteration }}. {{ $question['question'] }}</p>
                                        <div class="ml-4 mt-2">
                                            @foreach($question['options'] as $index => $option)
                                            <p class="{{ $index == $question['correct_answer'] ? 'text-green-600 font-bold' : '' }}">
                                                {{ chr(65 + $index) }}. {{ $option }}
                                                @if($index == $question['correct_answer'])
                                                (Correct)
                                                @endif
                                            </p>
                                            @endforeach
                                        </div>
                                    </div>
                                    @endforeach
                                @else
                                    <p class="text-gray-500">No questions added yet.</p>
                                @endif
                            </div>
                        </div>

                        <!-- Take Test Tab -->
                        <div id="test-tab-content" class="tab-content hidden">
                            <h3 class="text-xl font-bold mb-4">Take the Test</h3>
                            @if(count($questions) > 0)
                            <form action="{{ route('mini-test.submit') }}" method="POST">
                                @csrf
                                @foreach($questions as $question)
                                <div class="mb-6 p-4 border border-gray-200 rounded">
                                    <p class="font-semibold mb-3">{{ $loop->iteration }}. {{ $question['question'] }}</p>
                                    @foreach($question['options'] as $index => $option)
                                    <div class="mb-2">
                                        <label class="inline-flex items-center">
                                            <input type="radio" class="form-radio" name="answers[{{ $question['id'] }}]" value="{{ $index }}" required>
                                            <span class="ml-2">{{ chr(65 + $index) }}. {{ $option }}</span>
                                        </label>
                                    </div>
                                    @endforeach
                                </div>
                                @endforeach
                                
                                <div class="flex items-center justify-between">
                                    <button class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" type="submit">
                                        Submit Test
                                    </button>
                                </div>
                            </form>
                            @else
                            <div class="bg-yellow-50 border border-yellow-200 rounded p-4">
                                <p class="text-yellow-700">No questions available. Please add questions in the "Add Questions" tab first.</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showTab(tabName) {
            // Hide all tab contents
            document.getElementById('add-tab-content').classList.add('hidden');
            document.getElementById('test-tab-content').classList.add('hidden');
            
            // Remove active class from all tab buttons
            document.getElementById('add-tab').classList.remove('text-blue-600', 'font-semibold', 'border-b-2', 'border-blue-600');
            document.getElementById('add-tab').classList.add('text-gray-500', 'hover:text-gray-700');
            document.getElementById('test-tab').classList.remove('text-blue-600', 'font-semibold', 'border-b-2', 'border-blue-600');
            document.getElementById('test-tab').classList.add('text-gray-500', 'hover:text-gray-700');
            
            // Show the selected tab content
            if (tabName === 'add') {
                document.getElementById('add-tab-content').classList.remove('hidden');
                document.getElementById('add-tab').classList.remove('text-gray-500', 'hover:text-gray-700');
                document.getElementById('add-tab').classList.add('text-blue-600', 'font-semibold', 'border-b-2', 'border-blue-600');
            } else if (tabName === 'test') {
                document.getElementById('test-tab-content').classList.remove('hidden');
                document.getElementById('test-tab').classList.remove('text-gray-500', 'hover:text-gray-700');
                document.getElementById('test-tab').classList.add('text-blue-600', 'font-semibold', 'border-b-2', 'border-blue-600');
            }
        }
    </script>
</x-app-layout>