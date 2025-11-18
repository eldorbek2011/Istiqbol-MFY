<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;
use App\Models\ContactMessage;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'message' => 'required|string|max:1000',
        ]);

        try {
            if (Schema::hasTable('contact_messages')) {
                ContactMessage::create($validated);
            }
        } catch (\Throwable $e) {
            Log::error('Contact message save failed', ['error' => $e->getMessage()]);
        }

        try {
            Mail::send([], [], function ($message) use ($validated) {
                $message->to(env('MAIL_TO_ADDRESS', 'your-email@example.com'))
                        ->subject('Yangi murojaat - Istiqbol Mahallasi')
                        ->html("
                            <h2>Yangi murojaat</h2>
                            <p><strong>Ism:</strong> {$validated['name']}</p>
                            <p><strong>Telefon:</strong> {$validated['phone']}</p>
                            <p><strong>Xabar:</strong></p>
                            <p>{$validated['message']}</p>
                        ");
            });
        } catch (\Throwable $e) {
            Log::error('Contact email send failed', ['error' => $e->getMessage()]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Xabaringiz muvaffaqiyatli yuborildi!'
        ]);
    }
}
