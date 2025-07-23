<?php

namespace Database\Seeders;

use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $totalTransactions = 10000;
        $chunkSize = 1000;

        $transactionId = Transaction::max('id') ?? 0;
        $detailId = TransactionDetail::max('id') ?? 0;

        try {
           DB::beginTransaction();
        for ($i = 0; $i < $totalTransactions; $i += $chunkSize) {
            $transactions = [];
            $details = [];

            for ($j = 0; $j < $chunkSize && ($i + $j) < $totalTransactions; $j++) {
                $currentTransactionId = ++$transactionId;

                $transactions[] = [
                    'id' => $currentTransactionId,
                    'company_id' => 1,
                    'transactionable_id' => 1,
                    'transactionable_type' => 'App\Models\PurchaseVoucher',
                    'date' => now()->toDateString(),
                    'created_by_id' => 2,
                    'updated_by_id' => 2,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                // CREDIT entry
                $details[] = [
                    'id' => ++$detailId,
                    'transaction_id' => $currentTransactionId,
                    'chart_of_account_id' => 13,
                    'amount' => 10000,
                    'type' => 'CREDIT',
                    'description' => '<p>asdf</p>',
                    'reference' => 'PV-25-0001',
                    'created_by_id' => 2,
                    'updated_by_id' => 2,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                // DEBIT entries
                $details[] = [
                    'id' => ++$detailId,
                    'transaction_id' => $currentTransactionId,
                    'chart_of_account_id' => 29,
                    'amount' => 6600,
                    'type' => 'DEBIT',
                    'description' => '<p>asdf</p>',
                    'reference' => 'PV-25-0001',
                    'created_by_id' => 2,
                    'updated_by_id' => 2,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                $details[] = [
                    'id' => ++$detailId,
                    'transaction_id' => $currentTransactionId,
                    'chart_of_account_id' => 36,
                    'amount' => 1700,
                    'type' => 'DEBIT',
                    'description' => '<p>asdf</p>',
                    'reference' => 'PV-25-0001',
                    'created_by_id' => 2,
                    'updated_by_id' => 2,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                $details[] = [
                    'id' => ++$detailId,
                    'transaction_id' => $currentTransactionId,
                    'chart_of_account_id' => 37,
                    'amount' => 1700,
                    'type' => 'DEBIT',
                    'description' => '<p>asdf</p>',
                    'reference' => 'PV-25-0001',
                    'created_by_id' => 2,
                    'updated_by_id' => 2,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            DB::table('transactions')->insert($transactions);
            DB::table('transaction_details')->insert($details);

            echo "Inserted " . ($i + $chunkSize) . " transactions (" . (($i + $chunkSize) * 4) . " details)...\n";
        }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }

        echo "✅ Seeder completed: 500,000 transactions and 2,000,000 transaction_details.\n";
    }
}
