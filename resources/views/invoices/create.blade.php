<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Generate Invoice') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
<div class="max-w-4xl mx-auto p-6 bg-white shadow-xl sm:rounded-lg">
    <h2 class="text-2xl font-semibold mb-6 text-gray-800">Generate Invoice</h2>

    <form action="{{ route('invoices.store') }}" method="POST">
    @csrf

    <div class="mb-4">
        <label for="lead_id" class="block font-medium text-sm text-gray-700">Select Lead</label>
        <select id="lead_id" name="lead_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
            <option value="">-- Choose Lead --</option>
            @foreach ($leads as $lead)
                <option value="{{ $lead->id }}" {{ old('lead_id') == $lead->id ? 'selected' : '' }}>
                    {{ $lead->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-6">
        <label for="amount" class="block font-medium text-sm text-gray-700">Amount (₹)</label>
        <input type="number" id="amount" name="amount" 
               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
               step="0.01" 
               value="{{ old('amount') }}" 
               required>
    </div>
<div class="mb-3">
            <label class="form-label">Due Date</label>
            <input type="date" name="due_date" class="form-control" required>
        </div>
    <div class="flex items-center justify-end mt-4">
        <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs uppercase tracking-widest hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
            Generate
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