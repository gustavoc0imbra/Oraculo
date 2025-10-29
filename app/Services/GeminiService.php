<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Http\File;
use Illuminate\Support\Facades\Http;

final class GeminiService
{
    public function __construct(private string $baseUrl,
                                private string $apiKey,
    )
    {
        $this->baseUrl = env('GEMINI_BASE_URL', null);
        $this->apiKey = env('GEMINI_API_KEY', null);
    }

    public function uploadFile(File $audio):bool
    {
        try {
            $result = Http::withHeaders([
                'x-goog-api-key' => $this->apiKey
            ])
            ->post();

            return true;
        }catch (\Exception $exception){
            return false;
        }
    }

    public function getAnswer($audio)
    {
        try {
            $response = Http::withHeaders([
                'x-goog-api-key' => $this->apiKey,
            ])
            ->post();
        }catch (\Throwable $throwable) {

        }
    }
}
