<?php

namespace Database\Seeders;

use App\Models\Type;
use App\Models\TypeItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use App\Services\AccountService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;


class TypeItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        $items = array_merge(
            AccountService::getGovtDepartments(),
            AccountService::getUnits(),
            AccountService::getFinancialYears(),
            AccountService::getClientTypes(),
            AccountService::getTaxTypes(),
            AccountService::getAssetClass(),
            AccountService::getAssetLocation(),
            AccountService::getAssetDepartments(),
            AccountService::getVehicleModel(),
            AccountService::getVehicleType(),
            AccountService::getVehicleMake(),
            AccountService::getMaritalStatus(),
            AccountService::getLivingWith(),
            AccountService::getDeficiency(),
            AccountService::getIllness(),
            AccountService::getJobTitles(),
            AccountService::getEducationLevels(),
            AccountService::getFrequancies(),
        );

        try {
            $mapped_items = array_map(function ($type) {
                $typeId = Type::where('name', $type['type'])->pluck('id')->first();
    
                if (!$typeId) {
                    throw new \Exception("Type '{$type['type']}' not found.");
                }
    
                return [
                    'name' => $type['value'],
                    'parent_id' => $typeId
                ];
            }, $items);
    
            Type::insert($mapped_items);
            
        } catch (\Exception $exception) {
            $this->command->warn("Something went wrong, skipping...." . $exception->getMessage() . PHP_EOL);
        }
    }
}
