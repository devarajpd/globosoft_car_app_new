<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit lead') }}
        </h2>
    </x-slot>

    <div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">

                <div class="max-w-4xl mx-auto p-6 bg-white shadow-xl sm:rounded-lg">
                    <h2 class="text-2xl font-semibold mb-6 text-gray-800">Edit Lead</h2>

                    <form action="{{ route('leads.update', $lead->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="name" class="block font-medium text-sm text-gray-700">Lead Name</label>
                            <input type="text" id="name" name="name" 
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                                   value="{{ old('name', $lead->name) }}" required>
                        </div>

                        <div class="mb-4">
                            <label for="phone" class="block font-medium text-sm text-gray-700">Phone</label>
                            <input type="text" id="phone" name="phone" 
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                                   value="{{ old('phone', $lead->phone) }}">
                        </div>

                        <div class="mb-4">
                            <label for="serviceType" class="block font-medium text-sm text-gray-700">Service Type</label>
                            <input type="text" id="serviceType" name="serviceType" 
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                                   value="{{ old('serviceType', $lead->serviceType) }}">
                        </div>

                        <div class="mb-6">
                            <label for="amount" class="block font-medium text-sm text-gray-700">Amount</label>
                            <input type="text" id="amount" name="amount" 
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                                   value="{{ old('amount', $lead->amount) }}">
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs uppercase tracking-widest hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Update Lead
                            </button>
                            
                            <a href="{{ route('leads.index') }}" class="ml-4 inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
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