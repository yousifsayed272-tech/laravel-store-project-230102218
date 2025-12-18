<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        // Only admin can access
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $users = User::where('role', 'customer')->get();
        $products = Product::all();
        $orders = Order::with(['user', 'product'])->get();

        return view('admin.index', compact('users', 'products', 'orders'));
    }

    public function customers()
    {
        // Only admin can access
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $customers = User::where('role', 'customer')->get();
        return view('admin.customers', compact('customers'));
    }

    public function employees()
    {
        // Only admin can access
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $employees = User::where('role', 'employee')->get();
        return view('admin.employees', compact('employees'));
    }

    public function addEmployeeForm()
    {
        // Only admin can access
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        return view('admin.add-employee');
    }

    public function addCredit(Request $request)
    {
        // Only admin can access
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:0.01'
        ]);

        $user = User::findOrFail($request->user_id);
        $user->credit += $request->amount;
        $user->save();

        return redirect()->back()->with('success', 'Credit added successfully!');
    }

    public function addEmployee(Request $request)
    {
        // Only admin can access
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'employee',
            'credit' => 0.00,
        ]);

        return redirect()->back()->with('success', 'Employee added successfully!');
    }

    public function deleteEmployee(User $employee)
    {
        // Only admin can access
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        // Prevent deleting the current admin
        if (auth()->id() == $employee->id) {
            return redirect()->back()->with('error', 'You cannot delete yourself.');
        }

        // Only delete employees, not other admins
        if ($employee->role !== 'employee') {
            return redirect()->back()->with('error', 'You can only delete employees.');
        }

        $employee->delete();

        return redirect()->back()->with('success', 'Employee deleted successfully!');
    }
}