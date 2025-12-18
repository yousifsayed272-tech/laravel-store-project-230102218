<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('GPA Simulator') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="gpa-simulator-container">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <h3 class="text-xl font-bold mb-4">Add Courses</h3>
                                <div class="mb-4">
                                    <label for="courseSelect" class="block text-gray-700 text-sm font-bold mb-2">Select Course:</label>
                                    <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="courseSelect">
                                        <option value="">-- Select a Course --</option>
                                        @foreach($coursesCatalog as $course)
                                        <option value="{{ $course['code'] }}" data-title="{{ $course['title'] }}" data-credits="{{ $course['credits'] }}">
                                            {{ $course['code'] }} - {{ $course['title'] }} ({{ $course['credits'] }} credits)
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <div class="mb-4">
                                    <label for="gradeSelect" class="block text-gray-700 text-sm font-bold mb-2">Grade:</label>
                                    <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="gradeSelect">
                                        <option value="">-- Select Grade --</option>
                                        <option value="A">A</option>
                                        <option value="A-">A-</option>
                                        <option value="B+">B+</option>
                                        <option value="B">B</option>
                                        <option value="B-">B-</option>
                                        <option value="C+">C+</option>
                                        <option value="C">C</option>
                                        <option value="C-">C-</option>
                                        <option value="D+">D+</option>
                                        <option value="D">D</option>
                                        <option value="F">F</option>
                                    </select>
                                </div>
                                
                                <button class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" onclick="addCourse()">
                                    Add Course
                                </button>
                            </div>
                            
                            <div>
                                <h3 class="text-xl font-bold mb-4">Course Catalog</h3>
                                <div class="overflow-x-auto">
                                    <table class="min-w-full table-auto border-collapse border border-gray-300">
                                        <thead>
                                            <tr class="bg-gray-100">
                                                <th class="border border-gray-300 px-4 py-2">Code</th>
                                                <th class="border border-gray-300 px-4 py-2">Title</th>
                                                <th class="border border-gray-300 px-4 py-2">Credits</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($coursesCatalog as $course)
                                            <tr>
                                                <td class="border border-gray-300 px-4 py-2">{{ $course['code'] }}</td>
                                                <td class="border border-gray-300 px-4 py-2">{{ $course['title'] }}</td>
                                                <td class="border border-gray-300 px-4 py-2 text-center">{{ $course['credits'] }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        
                        <hr class="my-6">
                        
                        <h3 class="text-xl font-bold mb-4">Added Courses</h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full table-auto border-collapse border border-gray-300" id="addedCoursesTable">
                                <thead>
                                    <tr class="bg-gray-100">
                                        <th class="border border-gray-300 px-4 py-2">Course Code</th>
                                        <th class="border border-gray-300 px-4 py-2">Course Title</th>
                                        <th class="border border-gray-300 px-4 py-2">Credits</th>
                                        <th class="border border-gray-300 px-4 py-2">Grade</th>
                                        <th class="border border-gray-300 px-4 py-2">Grade Points</th>
                                        <th class="border border-gray-300 px-4 py-2">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="addedCoursesBody">
                                    <!-- Added courses will appear here -->
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="gpa-summary mt-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <h4 class="text-lg font-bold mb-3">GPA Summary</h4>
                                    <p><strong>Total Credits Attempted:</strong> <span id="totalCredits">0</span></p>
                                    <p><strong>Total Grade Points:</strong> <span id="totalPoints">0</span></p>
                                    <p><strong>GPA:</strong> <span id="gpa">0.00</span></p>
                                </div>
                                <div class="flex items-end">
                                    <button class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" onclick="clearAllCourses()">
                                        Clear All
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    // Grade point values
    const gradePoints = {
        'A': 4.0,
        'A-': 3.7,
        'B+': 3.3,
        'B': 3.0,
        'B-': 2.7,
        'C+': 2.3,
        'C': 2.0,
        'C-': 1.7,
        'D+': 1.3,
        'D': 1.0,
        'F': 0.0
    };

    let addedCourses = [];

    function addCourse() {
        const courseSelect = document.getElementById('courseSelect');
        const gradeSelect = document.getElementById('gradeSelect');
        
        const courseCode = courseSelect.value;
        const grade = gradeSelect.value;
        
        if (!courseCode || !grade) {
            alert('Please select both a course and a grade.');
            return;
        }
        
        // Get course details
        const selectedOption = courseSelect.options[courseSelect.selectedIndex];
        const courseTitle = selectedOption.getAttribute('data-title');
        const credits = parseInt(selectedOption.getAttribute('data-credits'));
        const gradePoint = gradePoints[grade];
        
        // Check if course is already added
        const existingCourseIndex = addedCourses.findIndex(course => course.code === courseCode);
        if (existingCourseIndex !== -1) {
            alert('This course is already added. Please remove it first if you want to change the grade.');
            return;
        }
        
        // Add course to array
        const course = {
            code: courseCode,
            title: courseTitle,
            credits: credits,
            grade: grade,
            gradePoint: gradePoint
        };
        
        addedCourses.push(course);
        
        // Update table
        updateCourseTable();
        
        // Reset selects
        courseSelect.value = '';
        gradeSelect.value = '';
    }

    function removeCourse(index) {
        addedCourses.splice(index, 1);
        updateCourseTable();
    }

    function updateCourseTable() {
        const tbody = document.getElementById('addedCoursesBody');
        tbody.innerHTML = '';
        
        let totalCredits = 0;
        let totalPoints = 0;
        
        addedCourses.forEach((course, index) => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td class="border border-gray-300 px-4 py-2">${course.code}</td>
                <td class="border border-gray-300 px-4 py-2">${course.title}</td>
                <td class="border border-gray-300 px-4 py-2 text-center">${course.credits}</td>
                <td class="border border-gray-300 px-4 py-2 text-center">${course.grade}</td>
                <td class="border border-gray-300 px-4 py-2 text-center">${(course.gradePoint * course.credits).toFixed(2)}</td>
                <td class="border border-gray-300 px-4 py-2 text-center"><button class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded text-sm" onclick="removeCourse(${index})">Remove</button></td>
            `;
            tbody.appendChild(row);
            
            totalCredits += course.credits;
            totalPoints += course.gradePoint * course.credits;
        });
        
        // Update summary
        document.getElementById('totalCredits').textContent = totalCredits;
        document.getElementById('totalPoints').textContent = totalPoints.toFixed(2);
        
        const gpa = totalCredits > 0 ? (totalPoints / totalCredits).toFixed(2) : '0.00';
        document.getElementById('gpa').textContent = gpa;
    }

    function clearAllCourses() {
        if (confirm('Are you sure you want to clear all courses?')) {
            addedCourses = [];
            updateCourseTable();
        }
    }
    </script>
</x-app-layout>