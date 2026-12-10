<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Add New Book') }}</h2>
    </x-slot>

    <div class="py-8 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded-lg shadow-sm">
            <form method="POST" action="{{ route('books.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium">Title</label>
                    <input type="text" name="title" value="{{ old('title') }}" required class="mt-1 block w-full border-gray-300 rounded-md">
                    @error('title') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium">Author</label>
                    <input type="text" name="author" value="{{ old('author') }}" required class="mt-1 block w-full border-gray-300 rounded-md">
                    @error('author') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium">ISBN</label>
                    <input type="text" name="isbn" value="{{ old('isbn') }}" required class="mt-1 block w-full border-gray-300 rounded-md">
                    @error('isbn') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium">Category</label>
                    <input type="text" name="category" value="{{ old('category') }}" class="mt-1 block w-full border-gray-300 rounded-md">
                </div>
                <div>
                    <label class="block text-sm font-medium">Available Copies</label>
                    <input type="number" name="available_copies" value="{{ old('available_copies', 1) }}" min="0" required class="mt-1 block w-full border-gray-300 rounded-md">
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-md">Save Book</button>
                    <a href="{{ route('books.index') }}" class="bg-gray-200 px-4 py-2 rounded-md">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>