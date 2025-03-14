<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\Type;
use App\Repositories\Interfaces\ItemRepositoryInterface;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    protected $itemRepository;

    public function __construct(ItemRepositoryInterface $itemRepository)
    {
        $this->itemRepository = $itemRepository;
    }

    public function index(Request $request)
    {
        $itemsPerPage = $request->input('itemsPerPage', 10);
        $search = $request->input('search', '');
        $items = $this->itemRepository->all($itemsPerPage, $search);

        return response()->json([
            'success' => true,
            'data' => $items, 
        ]);
    }

    public function show($id)
    {
        $item = $this->itemRepository->find($id);
        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Item not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $item,
        ]);
    }

    public function store(Request $request)
    {
        $item = $this->itemRepository->create($request->all());
        return response()->json([
            'success' => true,
            'message' => 'Item created successfully',
            'data' => $item,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        
        $item = $this->itemRepository->update($id, $request->all());
        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Item not found or update failed',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Item updated successfully',
            'data' => $item,
        ]);
    }

    public function destroy($id)
    {
        $deleted = $this->itemRepository->delete($id);
        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Item not found or delete failed',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Item deleted successfully',
        ], 204);
    }

    public function getCategories()
    {
        $categories = Category::with('parent')->get();
        return response()->json([
            'success' => true,
            'data' => $categories,
        ]);
    }

    public function getItems()
    {
        $items = Item::all();
        return response()->json([
            'success' => true,
            'data' => $items,
        ]);
    }

    public function getUnits()
    {
        $units = Type::select('id', 'name')->get();
        return response()->json([
            'success' => true,
            'data' => $units,
        ]);
    }
}
