<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Helpers\ResponseHelper;
use App\Http\Requests\CompanyRequest;
use App\Repositories\Interfaces\CompanyRepositoryInterface;

class CompanyController extends Controller
{
    protected $companyRepository;

    public function __construct(CompanyRepositoryInterface $companyRepository)
    {
        $this->companyRepository = $companyRepository;
    }

    public function index(Request $request)
    {
        $itemsPerPage = $request->input('itemsPerPage', 10);
        $search = $request->input('search', '');
        $companies = $this->companyRepository->all($itemsPerPage, $search);

        return response()->json([
            'success' => true,
            'data' => $companies, 
        ]);
    }

    public function show($id)
    {
        $company = $this->companyRepository->find($id);
        return ResponseHelper::success($company);
    }

    public function store(CompanyRequest $request)
    {
        $company = $this->companyRepository->create($request->all());
        
        return ResponseHelper::success($company,201);
    }

    public function edit($id)
    {
        $company = $this->companyRepository->find($id);
        return ResponseHelper::success($company);
    }

    public function update(CompanyRequest $request, $id)
    {
        $company = $this->companyRepository->update($id, $request->all());
        return ResponseHelper::success($company);
    }

    public function destroy($id)
    {
        $this->companyRepository->delete($id);
        return ResponseHelper::success(null);
    }
    public function getCompanies()
    {
        $companies = $this->companyRepository->getCompanies();
        return ResponseHelper::success($companies);
    }
}
