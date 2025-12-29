<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class StudentController extends Controller
{
    public function store(Request $request)
    {
        try {
            Log::info('Student form submitted', ['data' => $request->all()]);

            // Validate request
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'phone' => 'required|string|max:20|unique:students,phone',
                'email' => 'nullable|email|max:255',
                'passport' => 'nullable|string|max:50',
                'dob' => 'nullable|date',
                'file' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
            ]);

            $data = $request->except(['file', '_token']);

            // Handle file upload
            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('students'), $filename);
                $data['photo'] = 'students/' . $filename;
            }

            Log::info('Creating student with data', ['data' => $data]);

            $student = Student::create($data);

            Log::info('Student created successfully', ['student_id' => $student->id]);

            return response()->json([
                'success' => true,
                'message' => 'Student added successfully!',
                'student' => $student
            ]);
        } catch (\Illuminate\Validation\ValidationException $ve) {
            // Return validation errors as JSON
            return response()->json([
                'success' => false,
                'errors' => $ve->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error creating student', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }
}
