<?php

namespace App\Http\Controllers;

use App\Classes\ApiResponseClass;
use App\Http\Requests\Query\QueryRequest;
use App\Http\Resources\Query\QueryCollection;
use App\Services\HuggingFaceService;
use App\Models\DocumentPage;
use App\Models\QueryHistory;
use Tymon\JWTAuth\Facades\JWTAuth;

class QueryController extends Controller
{
    protected HuggingFaceService $huggingFace;

    public function __construct(HuggingFaceService $huggingFace)
    {
        $this->huggingFace = $huggingFace;
    }

    public function query(QueryRequest $request)
    {
        $query = $request->input('query');

        $embedding = $this->huggingFace->generateEmbedding($query);

        if (!$embedding) {
            return response()->json(['error' => 'Error al generar el embedding'], 500);
        }

        $vector = '[' . implode(',', $embedding) . ']';

        $results = DocumentPage::with('document')
            ->selectRaw("*, 1 - (embedding <=> ?) AS similarity", [$vector])
            ->orderByRaw("embedding <=> ?", [$vector])
            ->limit(3)
            ->get();

        try {
            $user = JWTAuth::parseToken()->authenticate();

            QueryHistory::create([
                'user_id' => $user->id,
                'query_text' => $request->input('query'),
                'results' => $results->map(function ($doc) {
                    return [
                        'document_id' => $doc->id,
                        'title' => $doc->title,
                        'path' => $doc->path,
                        'score' => $doc->similarity ?? null,
                    ];
                }),
                'embedding' => $embedding, // si quieres guardarlo
            ]);
        } catch (\Throwable $th) {
            // throw $th;
        }

        return ApiResponseClass::sendResponse(new QueryCollection($results), 'Consultas semánticas', 200);
    }
}
