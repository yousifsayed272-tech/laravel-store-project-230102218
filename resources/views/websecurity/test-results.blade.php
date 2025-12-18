<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Test Results') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="test-results-container">
                        <div class="text-center mb-6">
                            <h3 class="text-2xl font-bold">Test Results</h3>
                            <div class="mt-4 p-4 bg-blue-100 rounded">
                                <p class="text-xl">
                                    <strong>Score: {{ $score }}/{{ $total }}</strong>
                                </p>
                                <p class="text-lg">
                                    <strong>Percentage: {{ number_format($percentage, 2) }}%</strong>
                                </p>
                            </div>
                        </div>
                        
                        <div class="mt-8">
                            <h4 class="text-xl font-bold mb-4">Review Answers</h4>
                            @foreach($questions as $question)
                            <div class="mb-6 p-4 border border-gray-200 rounded">
                                <p class="font-semibold mb-2">{{ $loop->iteration }}. {{ $question['question'] }}</p>
                                
                                <div class="ml-4">
                                    @foreach($question['options'] as $index => $option)
                                    <div class="mb-1">
                                        <label class="flex items-start">
                                            <span class="mr-2">
                                                @if(isset($answers[$question['id']]) && $answers[$question['id']] == $index)
                                                    @if($index == $question['correct_answer'])
                                                        <span class="text-green-600 font-bold">✓</span>
                                                    @else
                                                        <span class="text-red-600 font-bold">✗</span>
                                                    @endif
                                                @elseif($index == $question['correct_answer'])
                                                    <span class="text-green-600 font-bold">✓</span>
                                                @else
                                                    <span class="inline-block w-4"></span>
                                                @endif
                                            </span>
                                            <span class="{{ (isset($answers[$question['id']]) && $answers[$question['id']] == $index) ? 'font-bold' : '' }} 
                                                  {{ ($index == $question['correct_answer']) ? 'text-green-600' : '' }}">
                                                {{ $option }}
                                            </span>
                                        </label>
                                    </div>
                                    @endforeach
                                </div>
                                
                                @if(!isset($answers[$question['id']]) || $answers[$question['id']] != $question['correct_answer'])
                                <div class="mt-2 text-green-600 font-semibold">
                                    Correct Answer: {{ $question['options'][$question['correct_answer']] }}
                                </div>
                                @endif
                            </div>
                            @endforeach
                        </div>
                        
                        <div class="mt-6 text-center">
                            <a href="{{ route('mini-test') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Take Test Again
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>