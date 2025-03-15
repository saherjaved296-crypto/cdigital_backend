<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Requests\CategoryRequest;
use App\Repositories\Interfaces\CategoryRepositoryInterface;

class CategoryController extends Controller
{
    protected $categoryRepository;

    public function __construct(CategoryRepositoryInterface $categoryRepository)
    {
        $this->categoryRepository = $categoryRepository;
    }

    public function index(Request $request)
    {
        $itemsPerPage = $request->input('itemsPerPage', 10);
        $search = $request->input('search', '');

        $categories = $this->categoryRepository->all($itemsPerPage, $search);

        return response()->json([
            'success' => true,
            'data' => $categories, // This contains pagination metadata
        ]);
    }

    public function show($id)
    {
        $category = $this->categoryRepository->find($id);

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Category not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $category,
        ]);
    }

    public function store(CategoryRequest $request)
    {
        $category = $this->categoryRepository->create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Category created successfully',
            'data' => $category,
        ], 201);
    }

    public function update(CategoryRequest $request, $id)
    {
        $category = $this->categoryRepository->update($id, $request->validated());

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Category not found or update failed',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Category updated successfully',
            'data' => $category,
        ]);
    }

    public function destroy($id)
    {
        $deleted = $this->categoryRepository->delete($id);

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Category not found or delete failed',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Category deleted successfully',
        ], 204);
    }

    public function parentCategories()
    {
        $categories = Category::whereNull('parent_id')->get();
        return response()->json($categories);
    }

    public function subCategories()
    {
        $categories = Category::whereNotNull('parent_id')->get();
        return response()->json($categories);
    }

}
