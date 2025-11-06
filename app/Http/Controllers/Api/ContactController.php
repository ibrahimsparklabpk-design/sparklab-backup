<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ContactForm;
use Validator;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        // ✅ Step 1: Validate input
        $validation = Validator::make($request->all(), [
            'full_name' => 'required|string|max:100',
            'email'     => 'required|email',
            'phone'     => 'required|string|max:20',
            'service'  => 'required|string|max:255',
            'message'   => 'required|string',
        ]);

        // ❌ Step 2: If validation fails
        if ($validation->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validation->errors(),
            ], 422);
        }

        // ✅ Step 3: Save data in database
        $contact = ContactForm::create([
            'full_name' => $request->full_name,
            'email'     => $request->email,
            'phone'     => $request->phone,
            'service'  => $request->service,
            'message'   => $request->message,
        ]);

        // ✅ Step 4: Return success response
        return response()->json([
            'status'  => true,
            'message' => 'Message received successfully',
            'data'    => $contact,
        ], 200);
    }
}
