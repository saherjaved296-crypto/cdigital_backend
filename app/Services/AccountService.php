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
    public static function getTaxTypesForTaxes()
    {
        return [
            ['value' => 'Percentage', 'type' => 'tax_types_for_taxes'],
            ['value' => 'Fixed Amount', 'type' => 'tax_types_for_taxes'],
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
}