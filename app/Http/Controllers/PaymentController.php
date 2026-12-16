<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    // EXISTING PAYMENTS PAGE
    public function index(Request $request)
    {
        $search = trim($request->query('debtor_id', ''));

        $payments = Payment::query()
            ->whereHas(
                'paidPaymentSchedules.paymentSchedule.loan',
                function ($query) use ($search) {
                    $query->where('type', 'daily');

                    if ($search !== '') {
                        if (ctype_digit($search)) {
                            $query->where('debtor_id', (int) $search);
                        } else {
                            $query->whereRaw('1 = 0');
                        }
                    }
                }
            )
            ->with([
                'paidPaymentSchedules' => function ($query) use ($search) {
                    $query->whereHas(
                        'paymentSchedule.loan',
                        function ($loanQuery) use ($search) {
                            $loanQuery->where('type', 'daily');

                            if ($search !== '' && ctype_digit($search)) {
                                $loanQuery->where('debtor_id', (int) $search);
                            } elseif ($search !== '') {
                                $loanQuery->whereRaw('1 = 0');
                            }
                        }
                    )->with('paymentSchedule.loan.debtor');
                }
            ])
            ->orderByDesc('paid_at')
            ->paginate(50)
            ->withQueryString();

        return view('payments.index', compact(
            'payments',
            'search'
        ));
    }

    // NEW DAILY COLLECTION REPORT
    public function dailyCollection(Request $request)
    {
        $validated = $request->validate([
            'date' => ['nullable', 'date'],
        ]);

        $selectedDate = $validated['date'] ?? null;

        $payments = collect();

        if ($selectedDate) {
            $payments = Payment::query()
                ->whereDate('paid_at', $selectedDate)
                ->whereHas(
                    'paidPaymentSchedules.paymentSchedule.loan',
                    function ($query) {
                        $query->where('type', 'daily');
                    }
                )
                ->with([
                    'paidPaymentSchedules' => function ($query) {
                        $query->whereHas(
                            'paymentSchedule.loan',
                            function ($loanQuery) {
                                $loanQuery->where('type', 'daily');
                            }
                        )->with('paymentSchedule.loan.debtor');
                    }
                ])
                ->orderBy('paid_at', 'asc')
                ->get();
        }

        return view('reports.daily-collection', compact(
            'payments',
            'selectedDate'
        ));
    }
}
