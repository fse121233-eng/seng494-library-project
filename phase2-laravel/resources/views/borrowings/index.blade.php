<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Borrowings Management') }}</h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        @if(session('success'))
            <div class="p-4 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="p-4 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
        @endif

        <div class="bg-white p-6 rounded-lg shadow-sm">
            <h3 class="font-semibold text-lg mb-4">Borrow a Book</h3>
            <form method="POST" action="{{ route('borrowings.store') }}" class="flex flex-wrap gap-4 items-end">
                @csrf
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-sm font-medium">Select Book</label>
                    <select name="book_id" required class="mt-1 block w-full border-gray-300 rounded-md">
                        @foreach($books as $book)
                            <option value="{{ $book->id }}">{{ $book->title }} ({{ $book->available_copies }} available)</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium">Due Date</label>
                    <input type="date" name="due_date" value="{{ now()->addDays(7)->toDateString() }}" required class="mt-1 block border-gray-300 rounded-md">
                </div>
                <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-md">Borrow</button>
            </form>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-sm">
            <h3 class="font-semibold text-lg mb-4">Borrowing Records</h3>
            <table class="min-w-full divide-y divide-gray-200 text-left">
                <thead>
                    <tr>
                        <th class="py-2">Book</th>
                        <th class="py-2">Borrower</th>
                        <th class="py-2">Borrowed At</th>
                        <th class="py-2">Due Date</th>
                        <th class="py-2">Status</th>
                        <th class="py-2">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($borrowings as $borrowing)
                        <tr>
                            <td class="py-3 font-medium">{{ $borrowing->book->title }}</td>
                            <td class="py-3">{{ $borrowing->user->name }}</td>
                            <td class="py-3">{{ $borrowing->borrowed_at }}</td>
                            <td class="py-3">{{ $borrowing->due_date }}</td>
                            <td class="py-3">
                                @if($borrowing->returned_at)
                                    <span class="px-2 py-1 text-xs bg-green-100 text-green-800 rounded">Returned ({{ $borrowing->returned_at }})</span>
                                @else
                                    <span class="px-2 py-1 text-xs bg-yellow-100 text-yellow-800 rounded">Borrowed</span>
                                @endif
                            </td>
                            <td class="py-3 flex gap-2">
    @if(is_null($borrowing->returned_at))
        <form method="POST" action="{{ route('borrowings.update', $borrowing) }}">
            @csrf
            @method('PUT')
            <button type="submit" style="background-color: #16a34a; color: white;" class="px-3 py-1 rounded text-sm font-medium">Return</button>
        </form>
    @endif
    <form method="POST" action="{{ route('borrowings.destroy', $borrowing) }}" onsubmit="return confirm('Cancel this record?');">
        @csrf
        @method('DELETE')
        <button type="submit" style="background-color: #dc2626; color: white;" class="px-3 py-1 rounded text-sm font-medium">Cancel</button>
    </form>
</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-4 text-center text-gray-500">No borrowing records yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>