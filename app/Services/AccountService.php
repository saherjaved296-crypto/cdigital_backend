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
    public static function getMaritalStatus()
    {
        return [
            ['value' => 'Single', 'type' => 'marital_status'],
            ['value' => 'Married', 'type' => 'marital_status'],
            ['value' => 'Divorced', 'type' => 'marital_status'],
            ['value' => 'Widowed', 'type' => 'marital_status'],
        ];
    }

    public static function getLivingWith()
    {
        return [
            ['value' => 'Parents', 'type' => 'living_with'],
            ['value' => 'Spouse', 'type' => 'living_with'],
            ['value' => 'Alone', 'type' => 'living_with'],
            ['value' => 'Friends', 'type' => 'living_with'],
            ['value' => 'Relatives', 'type' => 'living_with'],
        ];
    }

    public static function getDeficiency()
    {
        return [
            ['value' => 'Hearing', 'type' => 'deficiency'],
            ['value' => 'Vision', 'type' => 'deficiency'],
            ['value' => 'Mobility', 'type' => 'deficiency'],
            ['value' => 'Speech', 'type' => 'deficiency'],
            ['value' => 'Learning', 'type' => 'deficiency'],
        ];
    }

    public static function getIllness()
    {
        return [
            ['value' => 'Diabetes', 'type' => 'illness'],
            ['value' => 'Hypertension', 'type' => 'illness'],
            ['value' => 'Asthma', 'type' => 'illness'],
            ['value' => 'Heart Disease', 'type' => 'illness'],
            ['value' => 'Epilepsy', 'type' => 'illness'],
        ];
    }

    public static function getJobTitles()
    {
        return [
            ['value' => 'Software Engineer', 'type' => 'job_title'],
            ['value' => 'Project Manager', 'type' => 'job_title'],
            ['value' => 'Human Resources Officer', 'type' => 'job_title'],
            ['value' => 'Accountant', 'type' => 'job_title'],
            ['value' => 'Marketing Specialist', 'type' => 'job_title'],
            ['value' => 'Sales Executive', 'type' => 'job_title'],
            ['value' => 'Customer Support Representative', 'type' => 'job_title'],
            ['value' => 'Business Analyst', 'type' => 'job_title'],
            ['value' => 'Quality Assurance Tester', 'type' => 'job_title'],
            ['value' => 'IT Administrator', 'type' => 'job_title'],
        ];
    }

    public static function getEducationLevels()
    {
        return [
            ['value' => 'Primary School', 'type' => 'education_level'],
            ['value' => 'Middle School', 'type' => 'education_level'],
            ['value' => 'High School', 'type' => 'education_level'],
            ['value' => 'Diploma', 'type' => 'education_level'],
            ['value' => 'Bachelor’s Degree', 'type' => 'education_level'],
            ['value' => 'Master’s Degree', 'type' => 'education_level'],
            ['value' => 'Doctorate (PhD)', 'type' => 'education_level'],
            ['value' => 'Post Doctorate', 'type' => 'education_level'],
            ['value' => 'Vocational Training', 'type' => 'education_level'],
            ['value' => 'Professional Certification', 'type' => 'education_level'],
        ];
    }
    public static function getFrequancies()
    {
        return [
            ['value' => 'Monthly', 'type' => 'frequancy'],
            ['value' => 'Quarterly', 'type' => 'frequancy'],
            ['value' => 'Bi Annually', 'type' => 'frequancy'],
            ['value' => 'Annually', 'type' => 'frequancy'],
        ];
    }
}
