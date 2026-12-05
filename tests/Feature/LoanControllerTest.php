<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LoanControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guests_can_browse_loans_and_see_the_requested_columns(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();
        $loanId = $this->insertLoan($debtorId);

        $this->get(route('loans.index'))
            ->assertOk()
            ->assertSeeText((string) $loanId)
            ->assertSeeText('Ana Reyes')
            ->assertSeeText('Monthly')
            ->assertSeeText('12')
            ->assertSeeText('₱12,000.00');
    }

    public function test_guests_can_view_a_loan_and_its_recorded_payments(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();
        $loanId = $this->insertLoan($debtorId);
        $firstScheduleId = $this->insertPaymentSchedule($loanId, '2026-02-01');
        $secondScheduleId = $this->insertPaymentSchedule($loanId, '2026-03-01');
        $paymentId = DB::table('payments')->insertGetId([
            'receipt_no' => 800000001,
            'paid_at' => '2026-03-02 10:30:00',
            'method' => 'cash',
            'amount' => 2200,
            'payor' => 'Ana Reyes',
        ]);

        foreach ([$firstScheduleId, $secondScheduleId] as $scheduleId) {
            DB::table('paid_payment_schedules')->insert([
                'payment_id' => $paymentId,
                'payment_schedule_id' => $scheduleId,
                'amount' => 1100,
                'principal' => 1000,
                'interest' => 100,
            ]);
        }

        $response = $this->get(route('loans.show', $loanId));

        $response->assertOk()
            ->assertViewIs('loans.show')
            ->assertSeeText('Loan #'.$loanId)
            ->assertSeeText('Ana Reyes')
            ->assertSeeText('Mar 2, 2026')
            ->assertSeeText('800000001')
            ->assertSeeText('₱2,200.00')
            ->assertSeeText('1 payment');
    }

    public function test_loan_pages_show_empty_states_when_records_are_missing(): void
    {
        $this->withoutVite();

        $this->get(route('loans.index'))
            ->assertOk()
            ->assertSeeText('No loans to display.');
    }

    public function test_the_view_page_returns_not_found_for_a_missing_loan(): void
    {
        $this->get(route('loans.show', 1))->assertNotFound();
    }

    private function insertDebtor(): int
    {
        return DB::table('debtors')->insertGetId([
            'fname' => 'Ana',
            'lname' => 'Reyes',
            'barangay' => 'Poblacion',
            'town' => 'Dauis',
            'province' => 'Bohol',
            'email' => 'ana@example.test',
            'cell_no' => '09000000001',
            'reference' => 'Leo Reyes',
            'reference_no' => '09000000002',
            'occupation' => 'Teacher',
            'credit_limit' => 30000,
        ]);
    }

    private function insertLoan(int $debtorId): int
    {
        return DB::table('loans')->insertGetId([
            'debtor_id' => $debtorId,
            'type' => 'monthly',
            'principal' => 12000,
            'terms' => 12,
            'interest_rate' => 12,
            'start_date' => '2026-01-01',
            'end_date' => '2026-12-01',
            'status' => 'approved',
            'release_date' => '2026-01-01',
        ]);
    }

    private function insertPaymentSchedule(int $loanId, string $date): int
    {
        return DB::table('payment_schedules')->insertGetId([
            'loan_id' => $loanId,
            'date' => $date,
            'payable' => 1100,
            'principal' => 1000,
            'interest' => 100,
            'balance' => 0,
        ]);
    }
}
