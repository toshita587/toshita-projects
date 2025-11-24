<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Smalot\PdfParser\Parser;
use Illuminate\Support\Facades\Storage;

class GeminiController extends Controller
{
    public function analyzeResume(Request $request)
{
    $jobs = json_decode($request->input('jobs'), true);
    $resumeText = '';

    if ($request->hasFile('resumeFile')) {
        $file = $request->file('resumeFile');

        if ($file->getClientOriginalExtension() === 'pdf') {
            $parser = new Parser();
            $pdf = $parser->parseFile($file->getPathname());
            $resumeText = $pdf->getText();
        } else {
            return response()->json(['result' => 'Only PDF files are supported right now.'], 400);
        }
    }

    if (!$resumeText || empty($jobs)) {
        return response()->json(['result' => 'Please provide both resume and job descriptions.'], 400);
    }

    // Use the same prompt logic as before
    $prompt = "Here is a resume:\n\n$resumeText\n\nMatch it with these job descriptions:\n\n";
    foreach ($jobs as $index => $job) {
        $prompt .= ($index + 1) . ". " . $job . "\n";
    }
    $prompt .= "\nTell me the best match and explain why. Keep the answer clear and concise, limited to 10 key bullet points or sentences.";

        $apiKey = env('GEMINI_API_KEY');
    
        try {
            $response = Http::post("https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=$apiKey", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ]
            ]);
    
            $result = $response->json();
    
            if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
                return response()->json([
                    'result' => $result['candidates'][0]['content']['parts'][0]['text']
                ]);
            } else {
                return response()->json(['result' => 'No valid response from Gemini API.'], 500);
            }
        } catch (\Exception $e) {
            return response()->json(['result' => 'Error contacting Gemini API: ' . $e->getMessage()], 500);
        }
    }
    


    public function resumeai(){
        return view('front.account.analyze-resume');

    }
}
