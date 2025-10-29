<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Add Payment') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
<div class="max-w-4xl mx-auto p-6 bg-white shadow-xl sm:rounded-lg">
    <h2 class="text-2xl font-semibold mb-6 text-gray-800">Add Payment for Invoice #{{ $invoice->id }}</h2>

    <p class="text-lg font-semibold text-gray-800 mb-2">
        <strong>Lead:</strong> {{ $invoice->lead->name }}
    </p>
    <p class="text-sm text-gray-600 mb-1">
        <strong>Total Amount:</strong> ₹{{ number_format($invoice->amount, 2) }}
    </p>
    <p class="text-sm font-bold text-red-600 mb-4">
        <strong>Balance:</strong> ₹{{ number_format($invoice->balance, 2) }}
    </p>
    
    <hr class="mb-6">

    <form action="{{ route('payments.store', $invoice->id) }}" method="POST">
        @csrf

        <div class="mb-4">
            <label for="amount" class="block font-medium text-sm text-gray-700">Payment Amount</label>
            <input type="number" id="amount" name="amount" 
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                   step="0.01" 
                   value="{{ old('amount') }}" 
                   required>
            {{-- OPTIONAL: Add a max attribute if the balance is the limit --}}
            {{-- max="{{ $invoice->balance }}" --}}
        </div>

        <div class="mb-6">
            <label for="payment_mode" class="block font-medium text-sm text-gray-700">Payment Mode</label>
            <select id="payment_mode" name="payment_mode" 
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                    required>
                <option value="">-- Select Mode --</option>
                <option value="Cash" {{ old('payment_mode') == 'Cash' ? 'selected' : '' }}>Cash</option>
                <option value="Bank Transfer" {{ old('payment_mode') == 'Bank Transfer' ? 'selected' : '' }}>Bank Transfer</option>
                <option value="UPI" {{ old('payment_mode') == 'UPI' ? 'selected' : '' }}>UPI</option>
            </select>
        </div>

        <div class="flex items-center justify-end mt-4">
            <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs uppercase tracking-widest hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                Record Payment
            </button>
            
            <a href="{{ route('invoices.index') }}" class="ml-4 inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                Cancel
            </a>
        </div>
    </form>
</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>