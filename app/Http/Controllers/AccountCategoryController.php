<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\AccountCategoryRepositoryInterface;
use Illuminate\Http\Request;
use App\Http\Requests\AccountCategoryRequest;

class AccountCategoryController extends Controller
{
    protected $accountCategoryRepository;

    public function __construct(AccountCategoryRepositoryInterface $accountCategoryRepository)
    {
        $this->accountCategoryRepository = $accountCategoryRepository;
    }

    public function index(Request $request)
    {
        $itemsPerPage = $request->input('itemsPerPage', 10);
        $search = $request->input('search', '');

        $accountCategorys = $this->accountCategoryRepository->all($itemsPerPage, $search);
        return ResponseHelper::success($accountCategorys);
    }

    public function show($id)
    {
        $accountCategory = $this->accountCategoryRepository->find($id);
        return ResponseHelper::success($accountCategory);
    }

    public function store(AccountCategoryRequest $request)
    {
        $accountCategory = $this->accountCategoryRepository->create($request->all());
        return ResponseHelper::success($accountCategory,201);
    }

    public function update(AccountCategoryRequest $request, $id)
    {
        $accountCategory = $this->accountCategoryRepository->update($id, $request->all());
        return ResponseHelper::success($accountCategory);
    }

    public function destroy($id)
    {
        $this->accountCategoryRepository->delete($id);
        return ResponseHelper::success(null);
    }

    public function getAccountCategories()
    {
        $accountCategories = $this->accountCategoryRepository->getAccountCategories();
        return ResponseHelper::success($accountCategories);
    }
}
