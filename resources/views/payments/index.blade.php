<x-layouts.app title="Daily Payment Allocations">

    <div class="flex flex-col gap-6">

        {{-- Page heading --}}
        <div>
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">
                Daily Payment Allocations
            </h1>

            <p class="mt-2 text-sm text-stone-600 dark:text-stone-400">
                Recorded payments for daily loans.
            </p>
        </div>

        {{-- Debtor ID search --}}
        <form method="GET"
              action="{{ route('payments.index') }}"
              class="flex flex-col gap-2 sm:flex-row sm:items-end">

            <div class="w-full sm:max-w-md">

                <label for="debtor_id"
                       class="mb-2 block text-sm font-medium">
                    Search by Debtor ID
                </label>

                <input
                    type="number"
                    name="debtor_id"
                    id="debtor_id"
                    value="{{ $search }}"
                    min="1"
                    step="1"
                    placeholder="Enter Debtor ID"
                    class="w-full rounded-lg border border-stone-300 bg-white px-4 py-2.5 text-sm text-stone-900 outline-none focus:border-teal-700 focus:ring-2 focus:ring-teal-700/20 dark:border-stone-700 dark:bg-stone-900 dark:text-white"
                >

            </div>

            <div class="flex gap-2">

                <button type="submit"
                        class="rounded-lg bg-teal-800 px-5 py-2.5 text-sm font-semibold text-white hover:bg-teal-700">
                    Search
                </button>

                @if ($search !== '')
                    <a href="{{ route('payments.index') }}"
                       class="rounded-lg border border-stone-300 px-5 py-2.5 text-sm font-semibold hover:bg-stone-100 dark:border-stone-700 dark:hover:bg-stone-800">
                        Clear
                    </a>
                @endif

            </div>

        </form>

        {{-- Results information --}}
        <div class="text-sm text-stone-600 dark:text-stone-400">

            @if ($search !== '')
                Results for Debtor ID: <strong>{{ $search }}</strong>
            @endif

            <div class="mt-1">
                Showing {{ $payments->firstItem() ?? 0 }}
                to {{ $payments->lastItem() ?? 0 }}
                of {{ number_format($payments->total()) }} payments
            </div>

        </div>

        {{-- Payments table --}}
        <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">

            <table class="w-full min-w-[950px] border-collapse text-left text-sm">

                <thead class="border-b border-stone-200 bg-stone-50 text-stone-700 dark:border-stone-800 dark:bg-stone-800 dark:text-stone-300">

                    <tr>
                        <th class="px-5 py-4 font-semibold">Time</th>
                        <th class="px-5 py-4 font-semibold">Loan ID</th>
                        <th class="px-5 py-4 font-semibold">Debtor</th>
                        <th class="px-5 py-4 text-right font-semibold">Amount</th>
                        <th class="px-5 py-4 font-semibold">Payment Allocation</th>
                    </tr>

                </thead>

                <tbody class="divide-y divide-stone-200 dark:divide-stone-800">

                    @forelse ($payments as $payment)

                        @php
                            $allocations = $payment->paidPaymentSchedules;

                            $loans = $allocations
                                ->map(fn ($allocation) => $allocation->paymentSchedule?->loan)
                                ->filter()
                                ->unique('id');

                            $loanIds = $loans
                                ->pluck('id')
                                ->implode(', ');

                            $debtorNames = $loans
                                ->map(function ($loan) {
                                    $debtor = $loan->debtor;

                                    return $debtor
                                        ? $debtor->fname . ' ' . $debtor->lname
                                        : 'Unknown debtor';
                                })
                                ->unique()
                                ->implode(', ');
                        @endphp

                        <tr class="align-top hover:bg-stone-50 dark:hover:bg-stone-800/50">

                            {{-- Time --}}
                            <td class="whitespace-nowrap px-5 py-4">

                                {{ \Carbon\Carbon::parse($payment->paid_at)->format('g:i:s A') }}

                                <div class="mt-1 text-xs text-stone-500">
                                    {{ \Carbon\Carbon::parse($payment->paid_at)->format('M d, Y') }}
                                </div>

                            </td>

                            {{-- Loan ID --}}
                            <td class="px-5 py-4 font-medium">
                                {{ $loanIds ?: 'N/A' }}
                            </td>

                            {{-- Debtor --}}
                            <td class="px-5 py-4">
                                {{ $debtorNames ?: 'N/A' }}
                            </td>

                            {{-- Amount --}}
                            <td class="whitespace-nowrap px-5 py-4 text-right font-semibold tabular-nums">
                                ₱{{ number_format((float) $payment->amount, 2) }}
                            </td>

                            {{-- Payment Allocation --}}
                            <td class="min-w-[300px] px-5 py-4">

                                <div class="flex flex-col gap-3">

                                    @forelse ($allocations as $allocation)

                                        @php
                                            $schedule = $allocation->paymentSchedule;
                                        @endphp

                                        @if ($schedule)

                                            <div class="border-b border-stone-100 pb-3 last:border-0 dark:border-stone-700">

                                                <div class="font-semibold text-stone-800 dark:text-stone-200">
                                                    OR #{{ $payment->receipt_no }}
                                                </div>

                                                <div class="mt-1 text-xs text-stone-500">
                                                    {{ \Carbon\Carbon::parse($schedule->date)->format('F d, Y') }}
                                                </div>

                                                <div class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-xs">

                                                    <span class="text-stone-600 dark:text-stone-400">
                                                        Paid:
                                                        <strong class="text-stone-900 dark:text-white">
                                                            ₱{{ number_format((float) $allocation->amount, 2) }}
                                                        </strong>
                                                    </span>

                                                    <span class="{{ (float) $schedule->balance <= 0 ? 'text-green-600' : 'text-amber-600' }}">
                                                        Balance:
                                                        <strong>
                                                            ₱{{ number_format((float) $schedule->balance, 2) }}
                                                        </strong>
                                                    </span>

                                                </div>

                                            </div>

                                        @endif

                                    @empty

                                        <span class="text-stone-500">
                                            No payment allocations found.
                                        </span>

                                    @endforelse

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5"
                                class="px-5 py-12 text-center text-stone-500">

                                @if ($search !== '')
                                    No daily payment records found for Debtor ID {{ $search }}.
                                @else
                                    No daily payment records found.
                                @endif

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        <div>
            {{ $payments->links() }}
        </div>

    </div>

</x-layouts.app>
