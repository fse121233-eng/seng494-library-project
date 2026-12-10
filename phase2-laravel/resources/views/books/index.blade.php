<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Library Books') }}</h2>
           <a href="{{ route('books.create') }}" class="bg-gray-800 text-white px-4 py-2 rounded-md text-sm font-medium">+ Add Book</a>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif

        <form method="GET" action="{{ route('books.index') }}" class="mb-4 flex gap-2">
            <input type="text" name="search" value="{{ $search }}" placeholder="Search by title, author, or ISBN..." class="border-gray-300 rounded-md shadow-sm w-full">
            <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-md">Search</button>
        </form>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <table class="min-w-full divide-y divide-gray-200 text-left">
                <thead>
                    <tr>
                        <th class="py-2">Title</th>
                        <th class="py-2">Author</th>
                        <th class="py-2">ISBN</th>
                        <th class="py-2">Category</th>
                        <th class="py-2">Available</th>
                        <th class="py-2">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($books as $book)
                        <tr>
                            <td class="py-3 font-medium">{{ $book->title }}</td>
                            <td class="py-3">{{ $book->author }}</td>
                            <td class="py-3">{{ $book->isbn }}</td>
                            <td class="py-3">{{ $book->category ?? '-' }}</td>
                            <td class="py-3">{{ $book->available_copies }}</td>
                            <td class="py-3 flex gap-3">
                                <a href="{{ route('books.edit', $book) }}" class="text-blue-600 hover:underline">Edit</a>
                                <form method="POST" action="{{ route('books.destroy', $book) }}" onsubmit="return confirm('Delete this book?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-4 text-center text-gray-500">No books found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>