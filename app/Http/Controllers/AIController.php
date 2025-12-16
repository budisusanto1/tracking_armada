<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\Http;
class AIController extends Controller
{
    public function chat(Request $request)
    {
        try {
            $prompt = $request->input('prompt');

            // Kirim request ke API OpenRouter
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . env('OPENROUTER_API_KEY'),
                'HTTP-Referer' => url('/'), // rekomendasi OpenRouter
                'X-Title' => 'Laravel AI Chat', // nama project kamu
                'Content-Type' => 'application/json',
            ])->post('https://openrouter.ai/api/v1/chat/completions', [
                'model' => 'gpt-3.5-turbo',
                'messages' => [
                    ['role' => 'system', 'content' => 'Kamu adalah asisten ramah yang berbicara dalam Bahasa Indonesia.'],
                    ['role' => 'user', 'content' => $prompt],
                ],
            ]);

            if ($response->failed()) {
                return response()->json([
                    'response' => 'Gagal menghubungi API: ' . $response->body(),
                ]);
            }

            $data = $response->json();

            return response()->json([
                'response' => $data['choices'][0]['message']['content'] ?? 'Tidak ada respon dari AI.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'response' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ]);
        }
    }
}
