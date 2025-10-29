<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
             Invoice #{{ $invoice->id }} Payments
        </h2>
    </x-slot>

<div class="p-6 bg-white shadow-xl sm:rounded-lg">
    <div class="grid grid-cols-2 gap-4 mb-6 text-gray-700">
        <p>
            <strong class="font-bold text-gray-900">Lead:</strong> 
            {{ $invoice->lead->name }}
        </p>
        <p>
            <strong class="font-bold text-gray-900">Total Amount:</strong> 
            ₹{{ number_format($invoice->amount, 2) }}
        </p>
        <p>
            <strong class="font-bold text-gray-900">Paid:</strong> 
            ₹{{ number_format($invoice->paid_amount, 2) }}
        </p>
        <p>
            <strong class="font-bold text-gray-900">Balance:</strong> 
            <span class="text-red-600 font-bold">₹{{ number_format($invoice->balance, 2) }}</span>
        </p>
        <p class="col-span-2">
            <strong class="font-bold text-gray-900">Status:</strong> 
            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                {{ ucfirst($invoice->status) }}
            </span>
        </p>
    </div>

    <div class="mb-4">
        <a href="{{ route('payments.create', $invoice->id) }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
            Add Payment
        </a>
    </div>

    <h3 class="text-xl font-semibold mb-4 text-gray-800">Payment History</h3>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 border border-gray-200">
            <thead>
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider bg-gray-50 border-b border-gray-200">ID</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider bg-gray-50 border-b border-gray-200">Amount</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider bg-gray-50 border-b border-gray-200">Mode</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider bg-gray-50 border-b border-gray-200">Date</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach ($invoice->payments as $payment)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $payment->id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">₹{{ number_format($payment->amount, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $payment->payment_mode }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ \Carbon\Carbon::parse($payment->payment_date)->format('d M Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
</x-app-layout>