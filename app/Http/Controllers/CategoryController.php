<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Helpers\ResponseHelper;
use App\Http\Requests\CategoryRequest;
use App\Repositories\Interfaces\CategoryRepositoryInterface;

class CategoryController extends Controller
{
    protected $categoryRepository;

    public function __construct(CategoryRepositoryInterface $categoryRepository)
    {
        $this->categoryRepository = $categoryRepository;
    }

    public function index(Request $request,$type=null)
    {
        $itemsPerPage = $request->input('itemsPerPage', 10);
        $search = $request->input('search', '');

        $categories = $this->categoryRepository->all($itemsPerPage, $search,$type);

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
        $category = $this->categoryRepository->create($request->all());
        return ResponseHelper::success($category,201);
    }

    public function update(CategoryRequest $request, $id)
    {
        $category = $this->categoryRepository->update($id, $request->all());
        return ResponseHelper::success($category);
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

    public function subCategories($categoryId=null)
    {
        $categories = Category::whereNotNull('parent_id')
        ->when($categoryId, function ($query, $categoryId) {
            return $query->where('parent_id', $categoryId);
        })->get();
        return response()->json($categories);
    }

}
