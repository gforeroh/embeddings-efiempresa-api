<?php

namespace App\Http\Controllers;

use App\Http\Requests\Document\DocumentRequest;
use App\Models\Document;
use App\Models\DocumentPage;
use Smalot\PdfParser\Parser;
use Illuminate\Support\Facades\DB;
use App\Services\HuggingFaceService;

class DocumentController extends Controller
{
    protected HuggingFaceService $huggingFace;

    public function __construct(HuggingFaceService $huggingFace)
    {
        $this->huggingFace = $huggingFace;
    }

    public function upload(DocumentRequest $request)
    {

        $file = $request->file('pdf');
        $filename = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('documents', $filename, 'public');

        $document = Document::create([
            'name' => $file->getClientOriginalName(),
            'path' => $path,
        ]);

        $parser = new Parser();
        $pdf = $parser->parseFile(storage_path("app/public/{$path}"));
        $pages = $pdf->getPages();

        DB::beginTransaction();

        try {
            foreach ($pages as $index => $page) {
                $content = $page->getText();

                $embedding = $this->huggingFace->generateEmbedding($content);

                DocumentPage::create([
                    'document_id' => $document->id,
                    'page_number' => $index + 1,
                    'content' => $content,
                    'embedding' => $embedding,
                ]);
            }

            DB::commit();

            return response()->json([
                'message' => 'Documento subido y procesado correctamente.',
                'document_id' => $document->id,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Error al procesar el documento.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
