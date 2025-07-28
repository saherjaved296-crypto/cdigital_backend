<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Models\AccountCategory;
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

        return ResponseHelper::success($item,200,'Item updated Succussfully.');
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

    public function getAccountCategories()
    {
        // $categories = AccountCategory::whereHas('chartOfAccount')
        // ->with('chartOfAccount')->get();

        $accountCategories = AccountCategory::when(request()->has('with_out_linkage'),function($query){
            if(request()->boolean('with_out_linkage')){
                $query->whereNull('chart_of_account_id');
            }
        })->when(request()->has('with_account_id'),function($query) {
            $query->orWhere('chart_of_account_id', request()->string('with_account_id'));
        })->get();

        return response()->json([
            'success' => true,
            'data' => $accountCategories,
        ]);
    }

    public function getNewAccountCategories()
    {
        $categories = AccountCategory::whereDoesntHave('chartOfAccount')->get();
        return response()->json([
            'success' => true,
            'data' => $categories,
        ]);
    }

    public function getItems($sub_category_id=null)
    {
        $items = Item::with('parentcategory','subcategory')
        ->when($sub_category_id, function ($query, $sub_category_id) {
            return $query->where('sub_category_id', $sub_category_id);
        })->get();
        return response()->json($items);
    }

    public function getUnits()
    {
        $units = Type::where('parent_id', 4)->select('id', 'name')->get();
        return response()->json($units);
    }
}
