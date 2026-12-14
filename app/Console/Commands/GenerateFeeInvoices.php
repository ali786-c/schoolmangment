<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Modules\Finance\Services\FeeBillingService;

class GenerateFeeInvoices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fee:generate-invoices
                            {--month= : Month to bill, format YYYY-MM (default: this month)}
                            {--class= : Only this class id}
                            {--one-time : Also bill one-time items}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create student fee invoices for a month from the active fee plans';

    public function handle(FeeBillingService $billing): int
    {
        $period = $this->option('month') ?: $billing->currentPeriod();

        if (! preg_match('/^\d{4}-\d{2}$/', $period)) {
            $this->error('Month must look like 2026-01.');

            return self::FAILURE;
        }

        $classId = $this->option('class') ? (int) $this->option('class') : null;

        // Fines for older unpaid bills are stored before new bills are made,
        // so the amounts never change again afterwards.
        $fined = $billing->applyDueFines();

        $result = $billing->generateForPeriod($period, $classId, (bool) $this->option('one-time'));

        $this->info("Month {$period}: {$result['created']} invoice(s) created, {$result['skipped']} student(s) already billed.");
        $this->info("Overdue fines updated on {$fined} invoice(s).");

        return self::SUCCESS;
    }
}
