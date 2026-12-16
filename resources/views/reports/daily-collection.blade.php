
<x-layouts.app title="Daily Collection Report">

    <div class="space-y-6">

        <h1 class="text-2xl font-bold">
            Daily Collection Report
        </h1>

        {{-- Date Selection --}}
        <form method="GET"
              action="{{ route('reports.daily-collection') }}"
              class="flex items-end gap-3">

            <div>
                <label for="date" class="block text-sm font-medium mb-1">
                    Select Date
                </label>

                <input
                    type="date"
                    id="date"
                    name="date"
                    value="{{ $selectedDate }}"
                    required
                    class="rounded-md border border-gray-400 bg-white px-3 py-2 text-sm text-black"
                >
            </div>

            <button
                type="submit"
                class="rounded-md border border-teal-900 bg-teal-800 px-5 py-2 text-sm font-semibold text-white hover:bg-teal-900"
            >
             Generate
            </button>

        </form>

        {{-- Report --}}
        @if ($selectedDate)

            <div>
                <h2 class="text-lg font-semibold">
                    Collection Report -
                    {{ \Carbon\Carbon::parse($selectedDate)->format('F d, Y') }}
                </h2>
            </div>

            <div class="overflow-x-auto">

                <table class="w-full border-collapse border border-gray-300 bg-white text-sm">

                    <thead>
                        <tr class="bg-gray-100 text-left text-gray-800">
                            <th class="border border-gray-300 px-4 py-3">TIME</th>
                            <th class="border border-gray-300 px-4 py-3">DEBTOR NAME</th>
                            <th class="border border-gray-300 px-4 py-3 text-right">AMOUNT</th>
                            <th class="border border-gray-300 px-4 py-3">PAYMENT ALLOCATION</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($payments as $payment)

                            @php
                                $allocations = $payment->paidPaymentSchedules;
                                $firstAllocation = $allocations->first();
                                $debtor = $firstAllocation?->paymentSchedule?->loan?->debtor;
                            @endphp

                            @if ($debtor)

                                <tr class="text-gray-900">

                                    <td class="border border-gray-300 px-4 py-3 whitespace-nowrap text-gray-900">
                                        {{ \Carbon\Carbon::parse($payment->paid_at)->format('g:i A') }}
                                    </td>

                                    <td class="border border-gray-300 px-4 py-3 whitespace-nowrap font-medium text-gray-900">
                                        {{ strtoupper(trim(($debtor->fname ?? '') . ' ' . ($debtor->lname ?? ''))) }}
                                    </td>

                                    <td class="border border-gray-300 px-4 py-3 text-right whitespace-nowrap text-gray-900">
                                        {{ number_format((float) $payment->amount, 2) }}
                                    </td>

                                    <td class="border border-gray-300 px-4 py-3 text-gray-900">

                                        @foreach ($allocations as $allocation)

                                            @php
                                                $schedule = $allocation->paymentSchedule;
                                            @endphp

                                            @if ($schedule)
                                                <div class="mb-1 text-gray-900">
                                                    {{ \Carbon\Carbon::parse($schedule->date)->format('M Y') }}
                                                    {{ number_format((float) $allocation->amount, 2) }}
                                                    Bal: {{ number_format((float) $schedule->balance, 2) }}
                                                </div>
                                            @endif

                                        @endforeach

                                    </td>

                                </tr>

                            @endif

                        @empty

                            <tr>
                                <td colspan="4" class="border border-gray-300 px-4 py-6 text-center text-gray-600">
                                    No Daily loan payments found for this date.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        @else

            <p class="text-sm text-gray-600">
                Select a date and click Generate to display the report.
            </p>

        @endif

    </div>

</x-layouts.app>
