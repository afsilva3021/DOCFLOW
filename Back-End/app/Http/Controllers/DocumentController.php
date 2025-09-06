<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function index(Request $request)
    {
        $documents = $request->user()->documents()->latest()->get();

        return response()->json([
            'documents' => $documents
        ]);
    }


    public function store(Request $request)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'template_id' => ['nullable', 'exists:templates,id']
        ]);

        $document = $request->user()->documents()->create([
            'title' => $request->title,
            'content' => $request->content,
            'template_id' => $request->template_id,
            'status' => 'darft'
        ]);

        return response()->json([
            'message' => 'Document created seccessfully',
            'document' => $document
        ], 201);
    }

    public function update(Request $request, $id) 
    {
        $document = $request->user()->documents()->findOrFail($id);

        $request->validate([
            'title' => ['sometimes', 'string', 'max:255'],
            'content' => ['sometimes', 'string'],
            'status' => ['sometimes', 'in:draft,pending,signed,expered']
        ]);

        $document->update($request->all());

        return response()->json([
            'message' => 'Document updated sucessefully',
            'document' => $document
        ]);
        
    }
}
