<?php

// namespace App\Http\Controllers;

// use App\Models\Category;
// use App\Http\Requests\StoreCategoryRequest;
// use App\Http\Requests\UpdateCategoryRequest;

// class CategoryController extends Controller
// {
//     public function index()
//     {
//         return Category::all();
//     }

//     public function store(Request $request)
//     {
//         if (auth()->user()->cannot('create-category')) {
//             return response()->json(['message' => 'Unauthorized'], 403);
//         }
    
//         $validated = $request->validate([
//             'name' => 'required|string|max:255',
//         ]);
    
//         $category = Category::create($validated);
    
//         return response()->json($category, 201);
//     }
//     public function show(Category $category)
//     {
//         return $category->load('documents');
//     }

//     public function update(UpdateCategoryRequest $request, Category $category)
//     {
//         $category->update($request->validated());

//         return response()->json($category);
//     }

//     public function destroy(Category $category)
//     {
//         $category->delete();

//         return response()->json(null, 204);
//     }
// }


namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;  // Correct request import
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;

class CategoryController extends Controller
{
    public function index()
    {
        return Category::all();
    }
    public function store(Request $request)
{
    // Debug: Log if the user has permission
    if (!auth()->user()->hasPermissionTo('create categories')) {
        \Log::info('User does not have permission to create categories.');
        return response()->json(['message' => 'Unauthorized'], 403);
    }

    $validated = $request->validate([
        'name' => 'required|string|max:255',
    ]);

    $category = Category::create([
        'name' => $validated['name'],
        'user_id' => auth()->user()->id, // Ensure user_id is set
    ]);

    return response()->json($category, 201);
}

   

    public function show(Category $category)
    {
        return $category->load('documents');
    }

    public function update(Request $request, Category $category)
    {
        if (auth()->user()->cannot('edit categories')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
    
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);
    
        $category->update($validated);
    
        return response()->json($category);
    }
    

    public function destroy(Category $category)
    {
        $category->delete();

        return response()->json(null, 204);
    }
}
