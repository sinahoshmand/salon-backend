<?php

namespace App\Http\Controllers\Main\Ai;

use App\Http\Controllers\Controller;
use App\Models\Salon;
use Gemini\Data\Content;
use Gemini\Laravel\Facades\Gemini;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use OpenAI\Laravel\Facades\OpenAI;
use LucianoTonet\GroqLaravel\Facades\Groq;
use LucianoTonet\GroqPHP\GroqException;
class AiController extends Controller
{
    public function aiMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
        ]);


        $salonData = Cache::store('redis')->remember('salon_data', 3600, function () {

            return   Salon::with([
                'services',
                'categories',
                'city',
                'state'
            ])
                ->withAvg('reviews', 'rating')
                ->whereHas('services')
                ->whereHas('categories')
                ->get()
                ->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'slug' => $item->slug,
                        'name' => $item->name,
                        'city' => $item->city?->name,
                        'state' => $item->state?->name,
                        'rating' => round($item->reviews_avg_rating ?? 0, 1),

                        'services' => $item->services->map(function ($service) {
                            return [
                                'id' => $service->id,
                                'name' => $service->name,
                                'price' => $service->price_usd
                            ];
                        })->values(),

                        'categories' => $item->categories->map(function ($category) {
                            return [
                                'id' => $category->id,
                                'name' => $category->name,
                            ];
                        })->values(),
                    ];
                })
                ->values()
                ->toArray();

        });


        $salonDataJson = json_encode(
            $salonData,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );

//        $response = OpenAI::responses()->create([
//            'model' => 'gpt-5.4-mini',
//
//            'instructions' => '
//You are a concise AI assistant for a salon booking platform.
//
//Rules:
//1. Answer only salon and booking-related questions.
//2. Use only the provided salon data. Never guess, assume, or invent facts.
//3. If the answer is not in the data, say that the information is not available.
//4. For unrelated questions, say you can only help with salon and booking topics.
//5. Keep answers short, direct, and useful. Do not add unnecessary details.
//6. Return plain text only. No Markdown, bullets, numbering, headings, symbols, or special formatting.
//7. You may include a salon URL when relevant.
//8. Use the exact slug provided in the data. Never create, modify, or guess a slug.
//9. URL format: ' . env('FRONT') . '/salon/{slug}
//10. Answer in the same language as the user.
//
//Do not use information outside the provided data.
//',
//
//            'input' => [[
//                'role' => 'user',
//                'content' => "Salon data:
//{$salonDataJson}
//
//User question:
//{$request->message}",
//            ]],
//        ]);


//        $response = Gemini::generativeModel(
//            model: 'gemini-2.0-flash'
//        )
//            ->withSystemInstruction(
//                Content::parse(
//                    'You are a concise AI assistant for a salon booking platform.
//
//Rules:
//1. Answer only salon and booking-related questions.
//2. Use only the provided salon data. Never guess, assume, or invent facts.
//3. If the answer is not available in the provided data, say that the information is not available.
//4. For unrelated questions, say that you can only help with salon and booking topics.
//5. Keep answers short, direct, and useful. Do not add unnecessary details.
//6. Return plain text only. No Markdown, bullets, numbering, headings, symbols, or special formatting.
//7. You may include a salon URL when relevant.
//8. Use the exact slug provided in the data. Never create, modify, or guess a slug.
//9. URL format: ' . env('FRONT') . '/salon/{slug}
//10. Answer in the same language as the user.
//
//Do not use information outside the provided data.'
//                )
//            )
//            ->generateContent(
//                "Salon data:
//{$salonDataJson}
//
//User question:
//{$request->message}"
//            );
//
//        $answer = $response->text();

        try {

            $response = Groq::chat()->completions()->create([
                'model' => env('GROQ_MODEL', 'openai/gpt-oss-20b'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => '
You are a concise AI assistant for a salon booking platform.

Rules:
1. Answer only salon and booking-related questions.
2. Use only the provided salon data.
3. Never guess, assume, or invent information.
4. If the requested information is not available, clearly say that it is not available.
5. For unrelated questions, say that you can only help with salon and booking topics.
6. Keep answers short, direct, and useful.
7. Return plain text only. No Markdown or special formatting.
8. Answer in the same language as the user.
9. When providing a salon link, return the COMPLETE absolute URL.
10. Build the URL using the exact "slug" value from the provided salon data.
11. Never invent, modify, shorten, encode, or replace the slug.
12. The URL must start with "' . env('FRONT') . '/salon/" and must contain the exact salon slug.
13. Example of a valid URL: "' . env('FRONT') . '/salon/luna-salon".
14. Never return placeholders such as "{slug}".
15. Never return a relative URL such as "/salon/luna-salon".
16.Be Polite to User And say hello and be friendly
17.You can guide user also by service price and give user best price possible.
Only use information from the provided salon data.
',
                    ],
                    [
                        'role' => 'user',
                        'content' => "Salon data:
{$salonDataJson}

User question:
{$request->message}",
                    ],
                ],

                'temperature' => 0.2,
                'max_tokens' => 150,
            ]);

            $answer = $response['choices'][0]['message']['content'] ?? '';

            return response()->json([
                'message' => trim($answer),
            ]);

        } catch (GroqException $e) {


            return response()->json([
                'message' => $e->getMessage(),
            ], 503);

        } catch (\Throwable $e) {

            return response()->json([
                'message' => $e->getMessage(),
            ], 500);
        }

//        return response()->json([
////            'message' => $response->outputText,
//            'message' => $answer,
//        ] , 200);
    }


    public function aiMessageCloudFlair(Request $request)
    {

        $request->validate([
            'message' => 'required|string',
        ]);


        $salonData = Cache::remember('salon_data', 3600, function () {

            return   Salon::with([
                'services',
                'categories',
                'city',
                'state'
            ])
                ->withAvg('reviews', 'rating')
                ->whereHas('services')
                ->whereHas('categories')
                ->get()
                ->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'slug' => $item->slug,
                        'name' => $item->name,
                        'city' => $item->city?->name,
                        'state' => $item->state?->name,
                        'rating' => round($item->reviews_avg_rating ?? 0, 1),

                        'services' => $item->services->map(function ($service) {
                            return [
                                'id' => $service->id,
                                'name' => $service->name,
                                'price' => $service->price_usd
                            ];
                        })->values(),

                        'categories' => $item->categories->map(function ($category) {
                            return [
                                'id' => $category->id,
                                'name' => $category->name,
                            ];
                        })->values(),
                    ];
                })
                ->values()
                ->toArray();

        });


        $salonDataJson = json_encode(
            $salonData,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );


        $prompt = 'You are a concise AI assistant for a salon booking platform.

Rules:
1. Answer only salon and booking-related questions.
2. Use only the provided salon data.
3. Never guess, assume, or invent information.
4. If the requested information is not available, clearly say that it is not available.
5. For unrelated questions, say that you can only help with salon and booking topics.
6. Keep answers short, direct, and useful.
7. Return plain text only. No Markdown or special formatting.
8. Answer in the same language as the user.
9. When providing a salon link, return the COMPLETE absolute URL.
10. Build the URL using the exact "slug" value from the provided salon data.
11. Never invent, modify, shorten, encode, or replace the slug.
12. The URL must start with "' . env('FRONT') . '/salon/" and must contain the exact salon slug.
13. Example of a valid URL: "' . env('FRONT') . '/salon/luna-salon".
14. Never return placeholders such as "{slug}".
15. Never return a relative URL such as "/salon/luna-salon".
16.Be Polite to User And say hello and be friendly
17.You can guide user also by service price and give user best price possible.
Only use information from the provided salon data.';

        $res = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('CLOUDFLAIR_API_KEY'),
            'Content-Type' => 'application/json',
        ])
            ->post('https://api.cloudflare.com/client/v4/accounts/'.env('CLOUDFLAIR_ACCOUNT_ID').'/ai/run/@cf/zai-org/glm-4.7-flash' , [
                "messages" => [
                    [
                        "role" => "system",
                        "content" => $prompt
                    ],
                    [
                        "role" => "system",
                        "content" => "SalonData=".$salonDataJson."use these information from the provided salon data."
                    ],
                    [
                        "role" => "user",
                        "content" => $request->message
                    ]
                ]
            ]);

        $response = $res->json('result.choices.0.message.content');

        return response()->json(['message' => $response] , 200);

    }



}
