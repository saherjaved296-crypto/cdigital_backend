<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\TaxRepositoryInterface;
use Illuminate\Http\Request;
use App\Http\Requests\TaxRequest;

class TaxController extends Controller
{
    protected $taxRepository;

    public function __construct(TaxRepositoryInterface $taxRepository)
    {
        $this->taxRepository = $taxRepository;
    }

    public function index()
    {
        $taxs = $this->taxRepository->all();
        return ResponseHelper::success($taxs);
    }

    public function show($id)
    {
        $tax = $this->taxRepository->find($id);
        return ResponseHelper::success($tax);
    }

    public function store(TaxRequest $request)
    {
        $tax = $this->taxRepository->create($request->all());
        return ResponseHelper::success($tax,201);
    }

    public function update(TaxRequest $request, $id)
    {
        $tax = $this->taxRepository->update($id, $request->all());
        return ResponseHelper::success($tax);
    }

    public function destroy($id)
    {
        $this->taxRepository->delete($id);
        return ResponseHelper::success(null);
    }

    public function getTaxes($id)
    {
        $taxes = $this->taxRepository->getTaxes($id);
        return ResponseHelper::success($taxes);
    }
}
