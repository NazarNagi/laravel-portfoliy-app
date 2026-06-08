<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ContactMessage;

class ContactMessageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'sender_name' => 'required|string|max:150',
            'sender_email' => 'required|email|max:150',
            'subject' => 'required|string|max:200',
            'message' => 'required|string',
            'return_url' => 'nullable|string',
        ]);

        ContactMessage::create([
            'user_id' => $data['user_id'],
            'sender_name' => $data['sender_name'],
            'sender_email' => $data['sender_email'],
            'subject' => $data['subject'],
            'message' => $data['message'],
            'is_read' => 0,
        ]);

        $returnUrl = url()->previous();
        
        // Append success message parameter (similar to old system)
        $separator = parse_url($returnUrl, PHP_URL_QUERY) ? '&' : '?';
        return redirect($returnUrl . $separator . 'success=Message sent successfully!#contact');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $message = ContactMessage::findOrFail($id);
        
        if ($message->user_id !== auth()->id()) {
            abort(403);
        }

        $message->update(['is_read' => 1]);

        return redirect()->route('dashboard', ['page' => 'messages'])->with('success', 'Message marked as read.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $message = ContactMessage::findOrFail($id);
        
        // Verify ownership
        if ($message->user_id !== auth()->id()) {
            abort(403);
        }

        $message->delete();

        return redirect()->route('dashboard', ['page' => 'messages'])->with('success', 'Message deleted successfully.');
    }
}
