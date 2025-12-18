<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class WebSecurityController extends Controller
{
    public function miniTest()
    {
        // Get questions from session or use default questions
        $questions = session('mini_test_questions', [
            [
                'id' => 1,
                'question' => 'What is the capital of France?',
                'options' => ['London', 'Berlin', 'Paris', 'Madrid'],
                'correct_answer' => 2
            ],
            [
                'id' => 2,
                'question' => 'What is 2 + 2?',
                'options' => ['3', '4', '5', '6'],
                'correct_answer' => 1
            ],
            [
                'id' => 3,
                'question' => 'Which planet is known as the Red Planet?',
                'options' => ['Earth', 'Mars', 'Jupiter', 'Venus'],
                'correct_answer' => 1
            ]
        ]);

        return view('websecurity.mini-test', compact('questions'));
    }

    public function addQuestion(Request $request)
    {
        // Validate the request
        $request->validate([
            'question' => 'required|string|max:255',
            'option1' => 'required|string|max:255',
            'option2' => 'required|string|max:255',
            'option3' => 'required|string|max:255',
            'option4' => 'required|string|max:255',
            'correct_answer' => 'required|integer|min:0|max:3',
        ]);

        // Get existing questions from session
        $questions = session('mini_test_questions', [
            [
                'id' => 1,
                'question' => 'What is the capital of France?',
                'options' => ['London', 'Berlin', 'Paris', 'Madrid'],
                'correct_answer' => 2
            ],
            [
                'id' => 2,
                'question' => 'What is 2 + 2?',
                'options' => ['3', '4', '5', '6'],
                'correct_answer' => 1
            ],
            [
                'id' => 3,
                'question' => 'Which planet is known as the Red Planet?',
                'options' => ['Earth', 'Mars', 'Jupiter', 'Venus'],
                'correct_answer' => 1
            ]
        ]);

        // Create new question
        $newQuestion = [
            'id' => count($questions) + 1,
            'question' => $request->input('question'),
            'options' => [
                $request->input('option1'),
                $request->input('option2'),
                $request->input('option3'),
                $request->input('option4')
            ],
            'correct_answer' => $request->input('correct_answer')
        ];

        // Add new question to array
        $questions[] = $newQuestion;

        // Save questions to session
        session(['mini_test_questions' => $questions]);

        return redirect()->back()->with('success', 'Question added successfully!');
    }

    public function submitTest(Request $request)
    {
        // Get questions from session
        $questions = session('mini_test_questions', [
            [
                'id' => 1,
                'question' => 'What is the capital of France?',
                'options' => ['London', 'Berlin', 'Paris', 'Madrid'],
                'correct_answer' => 2
            ],
            [
                'id' => 2,
                'question' => 'What is 2 + 2?',
                'options' => ['3', '4', '5', '6'],
                'correct_answer' => 1
            ],
            [
                'id' => 3,
                'question' => 'Which planet is known as the Red Planet?',
                'options' => ['Earth', 'Mars', 'Jupiter', 'Venus'],
                'correct_answer' => 1
            ]
        ]);

        $answers = $request->input('answers', []);
        $score = 0;
        $total = count($questions);

        foreach ($questions as $question) {
            $questionId = $question['id'];
            if (isset($answers[$questionId]) && $answers[$questionId] == $question['correct_answer']) {
                $score++;
            }
        }

        $percentage = ($score / $total) * 100;

        return view('websecurity.test-results', compact('questions', 'answers', 'score', 'total', 'percentage'));
    }

    public function productsCatalog()
    {
        // Sample products data
        $products = [
            [
                'name' => 'Laptop',
                'image' => 'https://via.placeholder.com/300x200?text=Laptop',
                'price' => 999.99,
                'description' => 'High-performance laptop for gaming and work.'
            ],
            [
                'name' => 'Smartphone',
                'image' => 'https://via.placeholder.com/300x200?text=Smartphone',
                'price' => 699.99,
                'description' => 'Latest smartphone with advanced camera features.'
            ],
            [
                'name' => 'Headphones',
                'image' => 'https://via.placeholder.com/300x200?text=Headphones',
                'price' => 199.99,
                'description' => 'Noise-cancelling wireless headphones.'
            ],
            [
                'name' => 'Tablet',
                'image' => 'https://via.placeholder.com/300x200?text=Tablet',
                'price' => 399.99,
                'description' => 'Lightweight tablet for entertainment and productivity.'
            ]
        ];

        return view('websecurity.products-catalog', compact('products'));
    }

    public function calculator()
    {
        return view('websecurity.calculator');
    }

    public function gpaSimulator()
    {
        // Sample courses catalog
        $coursesCatalog = [
            ['code' => 'CS101', 'title' => 'Introduction to Computer Science', 'credits' => 3],
            ['code' => 'CS102', 'title' => 'Data Structures', 'credits' => 4],
            ['code' => 'CS103', 'title' => 'Algorithms', 'credits' => 3],
            ['code' => 'CS104', 'title' => 'Database Systems', 'credits' => 3],
            ['code' => 'CS105', 'title' => 'Web Development', 'credits' => 3],
            ['code' => 'CS106', 'title' => 'Software Engineering', 'credits' => 4],
            ['code' => 'CS107', 'title' => 'Computer Networks', 'credits' => 3],
            ['code' => 'CS108', 'title' => 'Operating Systems', 'credits' => 3]
        ];

        return view('websecurity.gpa-simulator', compact('coursesCatalog'));
    }
}