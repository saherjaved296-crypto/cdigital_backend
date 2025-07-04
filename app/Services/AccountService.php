<?php
/**
 * Created by PhpStorm.
 * User: hp
 * Date: 25/06/2022
 * Time: 1:14 PM
 */

namespace App\Services;


class AccountService
{
    public static function getGovtDepartments()
    {
        return [
            ['value' => 'Electricity', 'type' => 'govt_departments'],
            ['value' => 'Education', 'type' => 'govt_departments'],
            ['value' => 'Health', 'type' => 'govt_departments'],
            ['value' => 'Police', 'type' => 'govt_departments'],
            ['value' => 'Information Technology', 'type' => 'govt_departments'],
        ];
    }

    public static function getUnits()
    {
        return [
            ['value' => 'Kilogram', 'type' => 'units'],
            ['value' => 'Gram', 'type' => 'units'],
            ['value' => 'Milligram', 'type' => 'units'],
            ['value' => 'Ton', 'type' => 'units'],
            ['value' => 'Liter', 'type' => 'units'],
            ['value' => 'Milliliter', 'type' => 'units'],
            ['value' => 'Meter', 'type' => 'units'],
            ['value' => 'Centimeter', 'type' => 'units'],
            ['value' => 'Millimeter', 'type' => 'units'],
            ['value' => 'Inch', 'type' => 'units'],
            ['value' => 'Foot', 'type' => 'units'],
            ['value' => 'Yard', 'type' => 'units'],
            ['value' => 'Square Meter', 'type' => 'units'],
            ['value' => 'Cubic Meter', 'type' => 'units'],
            ['value' => 'Piece', 'type' => 'units'],
            ['value' => 'Packet', 'type' => 'units'],
            ['value' => 'Dozen', 'type' => 'units'],
            ['value' => 'Box', 'type' => 'units'],
            ['value' => 'Pair', 'type' => 'units'],
            ['value' => 'Set', 'type' => 'units'],
        ];        
    }

    public static function getRequisitionTypes()
    {
        return [
            ['value' => 'Project BOQ', 'type' => 'requisition_types'],
            ['value' => 'Project Others', 'type' => 'requisition_types'],
            ['value' => 'Vendor Others', 'type' => 'requisition_types'],
            ['value' => 'Others', 'type' => 'requisition_types'],
        ];
    }
    public static function getClientTypes()
    {
        return [
            ['value' => 'Government', 'type' => 'client_type'],
            ['value' => 'Private', 'type' => 'client_type'],
        ];
    }
    public static function getTaxTypes()
    {
        return [
            ['value' => 'GST', 'type' => 'tax_types'],
            ['value' => 'PST', 'type' => 'tax_types'],
            ['value' => 'SST', 'type' => 'tax_types'],
        ];
    }
    public static function getFinancialYears()
    {
        return [
            ['value' => '2022-23', 'type' => 'financial_years'],
            ['value' => '2023-24', 'type' => 'financial_years'],
            ['value' => '2024-25', 'type' => 'financial_years'],
            ['value' => '2025-26', 'type' => 'financial_years'],
        ];
    }
    public static function getAssetClass()
    {
        return [
            ['value' => 'Furniture Asset', 'type' => 'asset_class'],
            ['value' => 'Computer Asset', 'type' => 'asset_class'],
        ];
    }
    public static function getAssetLocation()
    {
        return [
            ['value' => 'Rawalpindi', 'type' => 'asset_location'],
            ['value' => 'Lahore', 'type' => 'asset_location'],
        ];
    }
    public static function getAssetDepartments()
    {
        return [
            ['value' => 'ICT', 'type' => 'departments'],
            ['value' => 'Bio-Tech', 'type' => 'departments'],
        ];
    }
    public static function getVehicleModel()
    {
        return [
            ['value' => '2020', 'type' => 'vehicle_model'],
            ['value' => '2021', 'type' => 'vehicle_model'],
            ['value' => '2022', 'type' => 'vehicle_model'],
            ['value' => '2023', 'type' => 'vehicle_model'],
        ];
    }
    public static function getVehicleType()
    {
        return [
            ['value' => 'Honda', 'type' => 'vehicle_type'],
            ['value' => 'Toyota', 'type' => 'vehicle_type'],
            ['value' => 'Suzuki', 'type' => 'vehicle_type'],
            ['value' => 'Daihatsu', 'type' => 'vehicle_type'],
            ['value' => 'Hyundai', 'type' => 'vehicle_type'],
        ];
    }
    public static function getVehicleMake()
    {
        return [
            ['value' => 'Honda', 'type' => 'vehicle_make'],
            ['value' => 'Toyota', 'type' => 'vehicle_make'],
            ['value' => 'Suzuki', 'type' => 'vehicle_make'],
            ['value' => 'Daihatsu', 'type' => 'vehicle_make'],
            ['value' => 'Hyundai', 'type' => 'vehicle_make'],
        ];
    }

    
}