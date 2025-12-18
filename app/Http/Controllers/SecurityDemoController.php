<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class SecurityDemoController extends Controller
{
    public function index()
    {
        return view('websecurity.security-demos');
    }

    // SQL Injection Demo - Vulnerable Version
    public function sqlInjectionDemo(Request $request)
    {
        $userId = $request->input('user_id');
        $users = [];
        $query = '';
        $error = '';

        if ($userId) {
            try {
                // VULNERABLE CODE - Direct string interpolation
                $query = "SELECT * FROM users WHERE id = '$userId'";
                $users = DB::select(DB::raw($query));
            } catch (\Exception $e) {
                $error = $e->getMessage();
            }
        }

        return view('websecurity.sql-injection-demo', compact('users', 'query', 'error', 'userId'));
    }

    // SQL Injection Demo - Secure Version
    public function sqlInjectionSecureDemo(Request $request)
    {
        $userId = $request->input('user_id');
        $users = [];
        $query = '';
        $error = '';

        if ($userId) {
            try {
                // SECURE CODE - Using parameterized queries
                $query = "SELECT * FROM users WHERE id = ?";
                $users = DB::select($query, [$userId]);
            } catch (\Exception $e) {
                $error = $e->getMessage();
            }
        }

        return view('websecurity.sql-injection-secure-demo', compact('users', 'query', 'error', 'userId'));
    }

    // XSS Demo - Vulnerable Version
    public function xssDemo(Request $request)
    {
        $message = $request->input('message');
        $savedMessages = session('xss_messages', []);

        if ($message) {
            // VULNERABLE CODE - Storing raw user input
            $savedMessages[] = [
                'content' => $message,
                'timestamp' => now()->format('Y-m-d H:i:s')
            ];
            session(['xss_messages' => $savedMessages]);
        }

        return view('websecurity.xss-demo', compact('message', 'savedMessages'));
    }

    // XSS Demo - Secure Version
    public function xssSecureDemo(Request $request)
    {
        $message = $request->input('message');
        $savedMessages = session('xss_secure_messages', []);

        if ($message) {
            // SECURE CODE - Sanitizing user input
            $sanitizedMessage = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
            $savedMessages[] = [
                'content' => $sanitizedMessage,
                'timestamp' => now()->format('Y-m-d H:i:s')
            ];
            session(['xss_secure_messages' => $savedMessages]);
        }

        return view('websecurity.xss-secure-demo', compact('message', 'savedMessages'));
    }

    // Reflected XSS Demo
    public function reflectedXssDemo(Request $request)
    {
        $search = $request->input('search');
        return view('websecurity.reflected-xss-demo', compact('search'));
    }

    // DOM-based XSS Demo
    public function domXssDemo()
    {
        return view('websecurity.dom-xss-demo');
    }

    // Collect endpoint for XSS demos
    public function collect(Request $request)
    {
        $name = $request->input('name');
        $credit = $request->input('credit');
        
        // Log the collected data (in a real attack, this would be sent to attacker's server)
        \Log::info("XSS Collected Data - Name: $name, Credit: $credit");
        
        // Return a simple response
        return response()->json(['status' => 'collected']);
    }

    // SQL Injection with DB::unprepared (intentionally vulnerable)
    public function unsafeSqlDemo(Request $request)
    {
        $query = $request->input('query');
        $results = [];
        $error = '';

        if ($query) {
            try {
                // INTENTIONALLY UNSAFE - Using DB::unprepared
                // This is vulnerable to SQL injection by design for demonstration
                $results = DB::unprepared($query);
            } catch (\Exception $e) {
                $error = $e->getMessage();
            }
        }

        return view('websecurity.unsafe-sql-demo', compact('query', 'results', 'error'));
    }
}