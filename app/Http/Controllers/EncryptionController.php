<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EncryptionController extends Controller
{
    public function index()
    {
        return view('websecurity.encryption-tools');
    }

    public function encryptFile(Request $request)
    {
        // Validate the request
        $request->validate([
            'file' => 'required|file|max:10240', // Max 10MB
            'password' => 'required|string|min:6',
        ]);

        // Get the uploaded file
        $file = $request->file('file');
        $fileName = $file->getClientOriginalName();
        $fileContent = file_get_contents($file->getPathname());

        // Create a custom encryption key based on user password
        $customKey = hash('sha256', $request->password);
        
        // Store the original filename and content together
        $dataToEncrypt = json_encode([
            'filename' => $fileName,
            'content' => base64_encode($fileContent)
        ]);

        // Encrypt the data
        $encryptedData = openssl_encrypt($dataToEncrypt, 'AES-256-CBC', $customKey, 0, substr($customKey, 0, 16));

        // Generate encrypted file name
        $encryptedFileName = 'encrypted_' . time() . '_' . $fileName . '.enc';

        // Return the encrypted data as download
        return response($encryptedData)
            ->header('Content-Type', 'application/octet-stream')
            ->header('Content-Disposition', 'attachment; filename="' . $encryptedFileName . '"');
    }

    public function decryptFile(Request $request)
    {
        // Validate the request
        $request->validate([
            'encrypted_file' => 'required|file|mimes:enc|max:10240', // Max 10MB
            'password' => 'required|string|min:6',
        ]);

        // Get the encrypted file
        $file = $request->file('encrypted_file');
        $encryptedData = file_get_contents($file->getPathname());

        // Create a custom decryption key based on user password
        $customKey = hash('sha256', $request->password);

        // Decrypt the data
        $decryptedData = openssl_decrypt($encryptedData, 'AES-256-CBC', $customKey, 0, substr($customKey, 0, 16));
        
        // Decode the JSON data
        $fileData = json_decode($decryptedData, true);
        
        $originalFileName = $fileData['filename'];
        $originalContent = base64_decode($fileData['content']);

        // Return the decrypted data as download
        return response($originalContent)
            ->header('Content-Type', 'application/octet-stream')
            ->header('Content-Disposition', 'attachment; filename="' . $originalFileName . '"');
    }
}