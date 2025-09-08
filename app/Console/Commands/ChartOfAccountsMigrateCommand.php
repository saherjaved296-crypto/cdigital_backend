<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ChartOfAccount;
use App\Models\Company;
use Illuminate\Support\Facades\DB;

class ChartOfAccountsMigrateCommand extends Command
{
    protected $signature = 'chart:accounts-migrate 
                            {source_company_id : ID of the source company}
                            {target_company_id : ID of the target company}
                            {--update-existing : Update existing accounts instead of skipping}
                            {--dry-run : Show what would be done without actually making changes}
                            {--keep-original-code : Keep original account code structure without modifying company prefix}';

    protected $description = 'Migrate chart of accounts from one company to another with company-specific numbering';

    public function handle()
    {
        $sourceCompanyId = $this->argument('source_company_id');
        $targetCompanyId = $this->argument('target_company_id');
        $updateExisting = $this->option('update-existing');
        $dryRun = $this->option('dry-run');
        $keepOriginalCode = $this->option('keep-original-code');

        // Validate companies exist
        $sourceCompany = Company::find($sourceCompanyId);
        $targetCompany = Company::find($targetCompanyId);

        if (!$sourceCompany) {
            $this->error("Source company with ID {$sourceCompanyId} not found.");
            return 1;
        }

        if (!$targetCompany) {
            $this->error("Target company with ID {$targetCompanyId} not found.");
            return 1;
        }

        $this->info("Migrating chart of accounts from '{$sourceCompany->name}' to '{$targetCompany->name}'");

        // Get source accounts
        $sourceAccounts = ChartOfAccount::where('company_id', $sourceCompanyId)
            ->where('type','GROUP')
            ->get();

        if ($sourceAccounts->isEmpty()) {
            $this->warn("No chart of accounts found for source company.");
            return 0;
        }

        $this->info("Found {$sourceAccounts->count()} accounts to migrate.");

        $migrated = 0;
        $skipped = 0;
        $errors = 0;

        // Use transaction unless it's a dry run
        if (!$dryRun) {
            DB::beginTransaction();
        }

        try {
            foreach ($sourceAccounts as $sourceAccount) {
                $newAccountCode = $keepOriginalCode 
                    ? $sourceAccount->account_number
                    : $this->convertAccountCode($sourceAccount->account_number, $sourceCompanyId, $targetCompanyId);

                // Check if account with new code already exists
                $existingAccount = ChartOfAccount::where('company_id', $targetCompanyId)
                    ->where('account_number', $newAccountCode)
                    ->first();

                if ($existingAccount) {
                    if ($updateExisting) {
                        // Update existing account
                        $updateData = $this->prepareAccountData($sourceAccount, $targetCompanyId, $newAccountCode);
                        
                        if (!$dryRun) {
                            $existingAccount->update($updateData);
                        }
                        
                        $this->line("Updated: {$newAccountCode} - {$sourceAccount->account_name}");
                        $migrated++;
                    } else {
                        $this->line("Skipped (exists): {$newAccountCode} - {$sourceAccount->account_name}");
                        $skipped++;
                    }
                    continue;
                }

                // Create new account
                $newAccountData = $this->prepareAccountData($sourceAccount, $targetCompanyId, $newAccountCode);
                
                if (!$dryRun) {
                    ChartOfAccount::create($newAccountData);
                }
                
                $this->line("Created: {$newAccountCode} - {$sourceAccount->account_name}");
                $migrated++;
            }

            if (!$dryRun) {
                DB::commit();
            }

            $this->info("\nMigration completed!");
            $this->info("Migrated: {$migrated}");
            $this->info("Skipped: {$skipped}");
            $this->info("Errors: {$errors}");

            if ($dryRun) {
                $this->info("\nThis was a dry run. No changes were made to the database.");
            }

        } catch (\Exception $e) {
            if (!$dryRun) {
                DB::rollBack();
            }
            
            $this->error("Migration failed: " . $e->getMessage());
            return 1;
        }

        return 0;
    }

    protected function prepareAccountData(ChartOfAccount $sourceAccount, $targetCompanyId, $newAccountCode): array
    {
        return [
            'company_id' => $targetCompanyId,
            'parent_id' => $this->getNewParentId($sourceAccount, $targetCompanyId),
            'account_category_id' => $sourceAccount->account_category_id,
            'account_type' => $sourceAccount->account_type,
            'account_nature' => $sourceAccount->account_nature,
            'type' => $sourceAccount->type,
            'name' => $sourceAccount->name,
            'account_number' => $newAccountCode,
            'level' => $sourceAccount->level,
            'number' => $sourceAccount->number,
            'extention' => $sourceAccount->extention,
            'active' => $sourceAccount->active,
            'allow_negative_balance' => $sourceAccount->allow_negative_balance,
            'credit_days' => $sourceAccount->credit_days,
            'credit_limit' => $sourceAccount->credit_limit,
            'rate' => $sourceAccount->rate,
            'created_by_id' => 1,
            'updated_by_id' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    protected function getNewParentId(ChartOfAccount $sourceAccount, $targetCompanyId): ?int
    {
        if (!$sourceAccount->parent_id) {
            return null;
        }

        $sourceParent = ChartOfAccount::find($sourceAccount->parent_id);
        if (!$sourceParent) {
            return null;
        }

        // Convert parent account code to target company format
        $newParentCode = $this->convertAccountCode(
            $sourceParent->account_number, 
            $sourceParent->company_id, 
            $targetCompanyId
        );

        $newParent = ChartOfAccount::where('company_id', $targetCompanyId)
            ->where('account_number', $newParentCode)
            ->first();

        return $newParent ? $newParent->id : null;
    }

    protected function convertAccountCode(string $originalCode, int $sourceCompanyId, int $targetCompanyId): string
    {
        // Extract the first character (company ID digit)
        $firstChar = substr($originalCode, 0, 1);
        
        // Check if the first character matches the source company ID
        if ($firstChar === (string)$sourceCompanyId) {
            // Replace first digit with target company ID
            return (string)$targetCompanyId . substr($originalCode, 1);
        }
        
        // If first digit doesn't match source company ID, prepend target company ID
        return (string)$targetCompanyId . $originalCode;
    }
}