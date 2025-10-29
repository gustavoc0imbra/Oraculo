<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\GeminiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes\Post;
use OpenApi\Attributes\RequestBody;
use OpenApi\Attributes\Response;

final class AiController extends Controller
{
    function __construct(private readonly GeminiService $geminiService)
    {
    }

    #[Post(path: "/ai",
           description: "Enpoint que recebe o áudio enviado em formato mp3/m4a e envia ao Gemini para responder o áudio."
    )]
    #[RequestBody(
        request: "Arquivo do áudio",
        required:  true,
    )]
    #[Response(
        response: 200,
        description: "Resposta do Gemini com áudio"
    )]
    public function ai(Request $request): JsonResponse
    {
        $audio = $request->validate([
            'file' => 'required|file|mimetypes:audio/m4a,audio/mp3'
        ]);

        $uploadedFile = $request->file('file');

        try {
            if(!$this->geminiService->uploadFile($uploadedFile)) {
                return response()->json(['message' => "Falha ao enviar arquivo."], 412);
            }

            $answer = $this->geminiService->getAnswer($uploadedFile);
        }catch (\Exception $exception){

        }

        return response()->json(['answer' => $answer]);
    }
}
