<x-layouts.app title="View Loan">

    <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Loans Details</h1>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 mt-5">
        <div>
            <h2 class="text-xl font-semibold">Loan Info</h2>
            
            <hr>

            <div class="grid-cols-2 grid">
                <div class="px-2 py-1"><b>Loan ID:</b></div>
                <div class="px-2 py-1">{{ $loan->id }}</div>
            </div>
            <div class="grid-cols-2 grid">
                <div class="px-2 py-1"><b>Last Name:</b></div>
                <div class="px-2 py-1">{{ $loan->debtor->lname }}</div>
            </div>
             
            <div class="grid-cols-2 grid">
                <div class="px-2 py-1"><b>First Name:</b></div>
                <div class="px-2 py-1">{{ $loan->debtor->fname }}</div>
            </div>
            <div class="grid-cols-2 grid">
                <div class="px-2 py-1"><b>Loan Type:</b></div>
                <div class="px-2 py-1">{{ $loan->type }}</div>
            </div>
            <div class="grid-cols-2 grid">
                <div class="px-2 py-1"><b>Terms:</b></div>
                <div class="px-2 py-1">{{ $loan->terms }}</div>
            </div>
            <div class="grid-cols-2 grid">
                <div class="px-2 py-1"><b>Principal:</b></div>
                <div class="px-2 py-1">{{ $loan->principal }}</div>
            </div>
        </div>
        <div>
            <h2 class="text-xl font-semibold">Payment</h2>
            <hr>

            <table class="w-100">
                <thead>
                    <tr>
                        <th class="px-2 py-1">Payment ID</th>
                        <th class="px-2 py-1">Loan ID</th>
                        <th class="px-2 py-1">Date</th>
                        <th class="px-2 py-1">OR No</th>
                        <th class="px-2 py-1">Payee</th>
                        <th class="px-2 py-2">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($loan->paymentSchedules as $payment)
                        <tr>
                            <td class="px-2 py-1">{{ $payment->id }}</td>
                            <td class="px-2 py-1">{{ $payment->loan_id }}</td>
                            <td class="px-2 py-1">{{ $payment->date }}</td>
                            <td class="px-2 py-1">{{ $payment->or_no }}</td>
                            <td class="px-2 py-1">{{ $payment->payee }}</td>
                            <td class="px-2 py-1">₱{{ number_format($payment->amount, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-3">
                                No payments recorded.
                            </td>
                        </tr>
                    @endforelse
            </table>
        </div>
    </div>
</x-layouts.app>