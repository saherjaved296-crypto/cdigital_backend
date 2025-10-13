<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\TaxruleRepositoryInterface;
use Illuminate\Http\Request;

class TaxruleController extends Controller
{
    protected $taxruleRepository;

    public function __construct(TaxruleRepositoryInterface $taxruleRepository)
    {
        $this->taxruleRepository = $taxruleRepository;
    }

    public function index(Request $request)
    {
        $itemsPerPage = $request->input('itemsPerPage', 10);
        $search = $request->input('search', '');
        $taxrules = $this->taxruleRepository->all($itemsPerPage, $search);
        return ResponseHelper::success($taxrules);
    }

    public function show($id)
    {
        $taxrule = $this->taxruleRepository->find($id);
        return ResponseHelper::success($taxrule);
    }

    public function store(Request $request)
    {
        $taxrule = $this->taxruleRepository->create($request->all());
        return ResponseHelper::success($taxrule,201);
    }

    public function update(Request $request, $id)
    {
        $taxrule = $this->taxruleRepository->update($id, $request->all());
        return ResponseHelper::success($taxrule);
    }

    public function destroy($id)
    {
        $this->taxruleRepository->delete($id);
        return ResponseHelper::success(null);
    }

    public function getTaxRules()
    {
        $taxrules = $this->taxruleRepository->getTaxRules();
        return ResponseHelper::success($taxrules);
    }
}
