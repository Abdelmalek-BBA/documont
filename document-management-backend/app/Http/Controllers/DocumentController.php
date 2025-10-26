<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    /**
     * Display a listing of the documents.
     */
        /**
     * List all documents.
     *
     * This endpoint retrieves all documents along with their categories and users.
     * 
     * @group Document Management
     * @response 200 {
     *   "id": 1,
     *   "title": "Sample Document",
     *   "category_id": 1,
     *   "file_path": "documents/sample.pdf",
     *   "user_id": 1
     * }
     */
    // public function index()
    // {
    //     // Get the authenticated user's ID
    //     $userId = auth()->id();
    
    //     // Fetch documents where the user_id matches the authenticated user
    //     $documents = Document::with('category', 'user')
    //                          ->where('user_id', $userId)
    //                          ->get();
        
    //     return response()->json($documents);
    // }
    
    
    public function index()
    {

        // Fetch documents where the user_id matches the authenticated user
        $documents = Document::with('category', 'user') ->get();
        
        return response()->json($documents);
    }
    
     /**
     * Create a new document.
     * 
     * This endpoint allows authenticated users to create new documents.
     *
     * @group Document Management
     * @bodyParam title string required The title of the document. Example: Sample Document
     * @bodyParam file file required The document file. Example: file.pdf
     * @bodyParam category_id integer required The ID of the category. Example: 1
     * @response 201 {
     *   "id": 2,
     *   "title": "New Document",
     *   "file_path": "documents/new-file.pdf",
     *   "category_id": 1,
     *   "user_id": 1
     * }
     */

    /**
     * Store a newly created document in storage.
     */
//     public function store(Request $request)
// {
//     $validated = $request->validate([
//         'title' => 'required|string|max:255',
//         'file' => 'required|file|mimes:pdf,doc,docx',
//         'category_id' => 'required|integer|exists:categories,id',
//     ]);

//     // Handle file upload
//     if ($request->hasFile('file')) {
//         $filePath = $request->file('file')->store('documents', 'public');
//     }

//     $document = Document::create([
//         'title' => $validated['title'],
//         'file_path' => $filePath,
//         'category_id' => $validated['category_id'],
//         'user_id' => auth()->id(),
//     ]);

//     return response()->json($document, 201);
// }

public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'file' => 'required|file|mimes:pdf,doc,docx',
        'category_id' => 'required|integer|exists:categories,id',
    ]);

    if ($request->hasFile('file')) {
        $filePath = $request->file('file')->store('documents', 'public');
    }

    $document = Document::create([
        'title' => $validated['title'],
        'file_path' => $filePath,
        'category_id' => $validated['category_id'],
        'user_id' => auth()->id(),
    ]);

    return response()->json($document, 201);
}

    /**
     * Display the specified document.
     */
    public function show(Document $document)
    {
        // Return the document with its related category and user
        return $document->load('category', 'user');
    }

    /**
     * Download the specified document.
     */
    public function download(Document $document)
    {
        // Check if the file exists in storage
        if (Storage::disk('public')->exists($document->file_path)) {
            
            return Storage::disk('public')->download($document->file_path);
        }

        return response()->json(['error' => 'File not found.'], 404);
    }

    /**
     * Update the specified document in storage.
     */
    
    public function update(Request $request, Document $document)
    {
        // Validate the request input
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'file' => 'nullable|file|mimes:pdf,doc,docx' // File is optional
        ]);

        // Handle file upload if a new file is uploaded
        if ($request->hasFile('file')) {
            // Delete the old file from storage if it exists
            if (Storage::disk('public')->exists($document->file_path)) {
                Storage::disk('public')->delete($document->file_path);
            }

            // Store the new file in the 'documents' folder inside 'storage/app/public'
            $filePath = $request->file('file')->store('documents', 'public');
            $document->file_path = $filePath;
        }

        // Update the document's information
        $document->update([
            'title' => $validated['title'],
            'category_id' => $validated['category_id'],
            'file_path' => $document->file_path, // Keep old file path if no new file is uploaded
        ]);

        return response()->json($document);
    }

    /**
     * Remove the specified document from storage.
     */
    public function destroy(Document $document)
    {
        // Delete the document's file from storage
        if (Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }

        // Delete the document from the database
        $document->delete();

        return response()->json(null, 204); // Return no content on success
    }
    

}