@extends('layouts.app')

@section('content')
<div class="px-6 py-4">

    <h1 class="text-xl font-semibold mb-4 text-black dark:text-zinc-100">Item Categories</h1>

    @if (session('success'))
        <div class="mb-4 rounded-md bg-green-50 dark:bg-green-900/40 p-4 text-green-700 dark:text-green-200">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 rounded-md bg-red-50 dark:bg-red-900/40 p-4 text-red-700 dark:text-red-200">
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Add Category Form --}}
        <div class="bg-white dark:bg-zinc-900 shadow rounded-xl p-4">
            <h2 class="text-lg font-semibold mb-4 text-black dark:text-zinc-100">Add New Category</h2>

            <form action="{{ route('categories.store') }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-black dark:text-zinc-100">Name</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           class="mt-1 w-full border rounded-md px-3 py-2 text-sm
                                  bg-white text-zinc-900 placeholder-zinc-500
                                  dark:bg-zinc-800 dark:text-zinc-100">
                </div>
                <div>
                    <label class="block text-sm font-medium text-black dark:text-zinc-100">Description</label>
                    <textarea name="description" rows="3"
                              class="mt-1 w-full border rounded-md px-3 py-2 text-sm
                                     bg-white text-zinc-900 placeholder-zinc-500
                                     dark:bg-zinc-800 dark:text-zinc-100">{{ old('description') }}</textarea>
                </div>
                <button type="submit"
                        class="w-full mt-2 inline-flex justify-center rounded-md px-4 py-2 text-sm font-semibold
                               bg-blue-600 text-white hover:bg-blue-700">
                    Save Category
                </button>
            </form>
        </div>

        {{-- Categories Table --}}
        <div class="bg-white dark:bg-zinc-900 shadow rounded-xl p-4 lg:col-span-2">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-black dark:text-zinc-100">All Categories</h2>
                <a href="{{ route('dashboard') }}" class="text-sm text-blue-600 hover:underline">
                    Back to Dashboard
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="text-left border-b">
                            <th class="px-3 py-2 text-black dark:text-zinc-100">Name</th>
                            <th class="px-3 py-2 text-black dark:text-zinc-100">Description</th>
                            <th class="px-3 py-2 text-black dark:text-zinc-100">Lost Items Count</th>
                            <th class="px-3 py-2 text-black dark:text-zinc-100">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                            <tr class="border-b text-black dark:text-zinc-100">
                                <td class="px-3 py-2 font-medium">{{ $category->name }}</td>
                                <td class="px-3 py-2 text-xs text-gray-600 dark:text-zinc-400">{{ $category->description }}</td>
                                <td class="px-3 py-2">{{ $category->lost_items_count }}</td>
                                <td class="px-3 py-2 space-x-2">
                                    <button type="button"
                                            onclick="document.getElementById('edit-category-{{ $category->id }}').showModal()"
                                            class="text-xs px-2 py-1 rounded-md border hover:bg-gray-50 dark:hover:bg-zinc-800">
                                        Edit
                                    </button>

                                    <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Delete this category? Items will become N/A.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="text-xs px-2 py-1 rounded-md border border-red-500 text-red-600 hover:bg-red-50 dark:hover:bg-red-900/30">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            {{-- Edit Category Modal --}}
                            <dialog id="edit-category-{{ $category->id }}" class="rounded-lg p-0 w-full max-w-md">
                                <form method="dialog">
                                    <button class="absolute right-3 top-2 text-gray-400 text-xl">&times;</button>
                                </form>
                                <div class="p-5 bg-white dark:bg-zinc-900">
                                    <h3 class="text-lg font-semibold mb-4 text-black dark:text-zinc-100">Edit Category</h3>

                                    <form action="{{ route('categories.update', $category) }}" method="POST" class="space-y-3">
                                        @csrf
                                        @method('PUT')

                                        <div>
                                            <label class="block text-sm font-medium text-black dark:text-zinc-100">Name</label>
                                            <input type="text" name="name" value="{{ $category->name }}"
                                                   class="mt-1 w-full border rounded-md px-3 py-2 text-sm
                                                          bg-white text-zinc-900
                                                          dark:bg-zinc-800 dark:text-zinc-100">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-black dark:text-zinc-100">Description</label>
                                            <textarea name="description" rows="3"
                                                      class="mt-1 w-full border rounded-md px-3 py-2 text-sm
                                                             bg-white text-zinc-900
                                                             dark:bg-zinc-800 dark:text-zinc-100">{{ $category->description }}</textarea>
                                        </div>

                                        <div class="flex justify-end space-x-2 mt-4">
                                            <button type="button"
                                                    onclick="document.getElementById('edit-category-{{ $category->id }}').close()"
                                                    class="px-4 py-2 text-sm border rounded-md">
                                                Cancel
                                            </button>
                                            <button type="submit"
                                                    class="px-4 py-2 text-sm rounded-md bg-blue-600 text-white hover:bg-blue-700">
                                                Update
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </dialog>
                        @empty
                            <tr>
                                <td colspan="4" class="px-3 py-4 text-center text-gray-500 dark:text-zinc-400">
                                    No categories yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
@endsection