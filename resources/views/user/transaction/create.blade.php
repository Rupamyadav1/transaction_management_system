<x-app-layout>
    <h2 class="text-center text-xl font-semibold mb-6">Create Transaction</h2>

    <div class="flex justify-center">
        <form method="POST" action="{{ route('transaction.store') }}" class="w-1/2 bg-white p-6 rounded-2xl shadow">
            @csrf

            <div class="mb-4">
                <label for="title" class="block text-left font-medium mb-1">Title:</label>
                <input type="text" id="title" name="title"
                    class="form-control w-full border-gray-300 rounded-lg shadow-sm" required>
            </div>

            <!-- Description -->
            <div class="mb-4">
                <label for="description" class="block text-left font-medium mb-1">Description:</label>
                <textarea id="description" name="description" class="form-control w-full border-gray-300 rounded-lg shadow-sm"
                    rows="3"></textarea>
            </div>

            <!-- Type -->
            <div class="mb-4">
                <label for="type" class="block text-left font-medium mb-1">Type:</label>
                <select id="type" name="type" class="form-control w-full border-gray-300 rounded-lg shadow-sm"
                    required>
                    <option value="">-- Select Type --</option>
                    <option value="credit">Credit</option>
                    <option value="debit">Debit</option>
                </select>
            </div>

            <!-- Amount -->
            <div class="mb-4">
                <label for="amount" class="block text-left font-medium mb-1">Amount:</label>
                <input type="number" step="0.01" id="amount" name="amount"
                    class="form-control w-full border-gray-300 rounded-lg shadow-sm" required>
            </div>
            <!-- Submit -->
            <div class="text-right">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Save Transaction
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
