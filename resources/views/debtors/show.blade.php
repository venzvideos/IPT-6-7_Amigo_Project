<x-layouts.app title="View Debtor">
    <div class="flex flex-col gap-6">
        <div>
            <a href="{{ route('debtors.index') }}" class="text-sm font-semibold text-teal-800 hover:underline dark:text-teal-300">&larr; All debtors</a>
            <h1 class="mt-3 text-3xl font-semibold tracking-tight sm:text-4xl">{{ $debtor->fname }} {{ $debtor->lname }}</h1>
            <p class="mt-2 text-sm text-stone-600 dark:text-stone-400">Debtor #{{ $debtor->id }}</p>
        </div>

        <section class="rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900 sm:p-6" aria-labelledby="debtor-details-heading">
            <h2 id="debtor-details-heading" class="text-lg font-semibold">Debtor details</h2>
            <dl class="mt-4 grid grid-cols-1 gap-x-8 gap-y-5 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <dt class="text-sm text-stone-600 dark:text-stone-400">Address</dt>
                    <dd class="mt-1 font-medium">{{ $debtor->barangay }}, {{ $debtor->town }}, {{ $debtor->province }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-stone-600 dark:text-stone-400">Phone</dt>
                    <dd class="mt-1 font-medium">{{ $debtor->cell_no }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-stone-600 dark:text-stone-400">Email</dt>
                    <dd class="mt-1 font-medium">{{ $debtor->email }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-stone-600 dark:text-stone-400">Credit limit</dt>
                    <dd class="mt-1 font-medium tabular-nums">₱{{ number_format($debtor->credit_limit, 2) }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-stone-600 dark:text-stone-400">Occupation</dt>
                    <dd class="mt-1 font-medium">{{ $debtor->occupation }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-stone-600 dark:text-stone-400">Reference</dt>
                    <dd class="mt-1 font-medium">{{ $debtor->reference }} · {{ $debtor->reference_no }}</dd>
                </div>
            </dl>
        </section>

        <section class="flex flex-col gap-4" aria-labelledby="debtor-loans-heading">
            <div>
                <h2 id="debtor-loans-heading" class="text-xl font-semibold">Loans</h2>
                <p class="mt-1 text-sm text-stone-600 dark:text-stone-400">{{ number_format($debtor->loans->count()) }} {{ Str::plural('loan', $debtor->loans->count()) }}</p>
            </div>
            <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
                <table class="w-full whitespace-nowrap text-left text-sm">
                    <caption class="sr-only">Loans for {{ $debtor->fname }} {{ $debtor->lname }}</caption>
                    <thead class="border-b border-stone-200 bg-stone-50 text-stone-700 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-300">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-semibold">ID</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Type</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Terms</th>
                            <th scope="col" class="px-5 py-3 text-right font-semibold">Principal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                        @forelse ($debtor->loans as $loan)
                            <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/50">
                                <th scope="row" class="px-5 py-4 font-semibold">
                                    <a href="{{ route('loans.show', $loan) }}" class="text-teal-800 hover:underline dark:text-teal-300">{{ $loan->id }}</a>
                                </th>
                                <td class="px-5 py-4">{{ ucfirst($loan->type) }}</td>
                                <td class="px-5 py-4">{{ $loan->terms }}</td>
                                <td class="px-5 py-4 text-right tabular-nums">₱{{ number_format($loan->principal, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-10 text-center text-stone-600 dark:text-stone-400">No loans recorded for this debtor.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-layouts.app>
