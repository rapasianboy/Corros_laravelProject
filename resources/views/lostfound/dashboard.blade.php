@extends('layouts.app')

@section('content')
<div class="px-6 py-4">

    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white dark:bg-zinc-900 shadow rounded-xl p-4">
            <h3 class="text-sm font-semibold text-gray-500 dark:text-zinc-300">Total Lost Items</h3>
            <p class="mt-2 text-2xl font-bold text-black dark:text-zinc-100">{{ $totalItems }}</p>
        </div>
        <div class="bg-white dark:bg-zinc-900 shadow rounded-xl p-4">
            <h3 class="text-sm font-semibold text-gray-500 dark:text-zinc-300">Total Claimed</h3>
            <p class="mt-2 text-2xl font-bold text-black dark:text-zinc-100">{{ $totalClaimed }}</p>
        </div>
        <div class="bg-white dark:bg-zinc-900 shadow rounded-xl p-4">
            <h3 class="text-sm font-semibold text-gray-500 dark:text-zinc-300">Unclaimed Items</h3>
            <p class="mt-2 text-2xl font-bold text-black dark:text-zinc-100">{{ $totalUnclaimed }}</p>
        </div>
    </div>

    {{-- Flash Messages --}}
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
        {{-- Add New Lost Item Form --}}
        <div class="bg-white dark:bg-zinc-900 shadow rounded-xl p-4 lg:col-span-1">
            <h2 class="text-lg font-semibold mb-4 text-black dark:text-zinc-100">Add New Lost Item</h2>
            <form action="{{ route('lost-items.store') }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-black dark:text-zinc-100">Item Name</label>
                    <input type="text" name="item_name" value="{{ old('item_name') }}"
                        class="mt-1 w-full border rounded-md px-3 py-2 text-sm
                               bg-white text-zinc-900 placeholder-zinc-500
                               dark:bg-zinc-800 dark:text-zinc-100">
                </div>

                <div>
                    <label class="block text-sm font-medium text-black dark:text-zinc-100">Description</label>
                    <textarea name="description" rows="2"
                        class="mt-1 w-full border rounded-md px-3 py-2 text-sm
                               bg-white text-zinc-900 placeholder-zinc-500
                               dark:bg-zinc-800 dark:text-zinc-100">{{ old('description') }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-black dark:text-zinc-100">Date Found</label>
                    <input type="date" name="date_found" value="{{ old('date_found') }}"
                        class="mt-1 w-full border rounded-md px-3 py-2 text-sm
                               bg-white text-zinc-900
                               dark:bg-zinc-800 dark:text-zinc-100">
                </div>

                <div>
                    <label class="block text-sm font-medium text-black dark:text-zinc-100">Location Found</label>
                    <input type="text" name="location_found" value="{{ old('location_found') }}"
                        class="mt-1 w-full border rounded-md px-3 py-2 text-sm
                               bg-white text-zinc-900
                               dark:bg-zinc-800 dark:text-zinc-100">
                </div>

                <div>
                    <label class="block text-sm font-medium text-black dark:text-zinc-100">Status</label>
                    <select name="status"
                        class="mt-1 w-full border rounded-md px-3 py-2 text-sm
                               bg-white text-zinc-900
                               dark:bg-zinc-800 dark:text-zinc-100">
                        <option value="Unclaimed" {{ old('status') == 'Claimed' ? '' : 'selected' }}>Unclaimed</option>
                        <option value="Claimed"  {{ old('status') == 'Claimed' ? 'selected' : '' }}>Claimed</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-black dark:text-zinc-100">Found By</label>
                    <input type="text" name="found_by" value="{{ old('found_by') }}"
                        class="mt-1 w-full border rounded-md px-3 py-2 text-sm
                               bg-white text-zinc-900
                               dark:bg-zinc-800 dark:text-zinc-100">
                </div>

                <div>
                    <label class="block text-sm font-medium text-black dark:text-zinc-100">Category</label>
                    <select name="category_id"
                        class="mt-1 w-full border rounded-md px-3 py-2 text-sm
                               bg-white text-zinc-900
                               dark:bg-zinc-800 dark:text-zinc-100">
                        <option value="">N/A</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit"
                    class="w-full mt-2 inline-flex justify-center rounded-md px-4 py-2 text-sm font-semibold
                           bg-blue-600 text-white hover:bg-blue-700">
                    Save Item
                </button>
            </form>
        </div>

        {{-- Lost Items Table --}}
        <div class="bg-white dark:bg-zinc-900 shadow rounded-xl p-4 lg:col-span-2">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-black dark:text-zinc-100">Lost Items</h2>
                <a href="{{ route('categories.index') }}" class="text-sm text-blue-600 hover:underline">
                    Manage Categories
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="text-left border-b">
                            <th class="px-3 py-2 text-black dark:text-zinc-100">Item</th>
                            <th class="px-3 py-2 text-black dark:text-zinc-100">Category</th>
                            <th class="px-3 py-2 text-black dark:text-zinc-100">Date Found</th>
                            <th class="px-3 py-2 text-black dark:text-zinc-100">Location</th>
                            <th class="px-3 py-2 text-black dark:text-zinc-100">Status</th>
                            <th class="px-3 py-2 text-black dark:text-zinc-100">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lostItems as $item)
                            <tr class="border-b text-black dark:text-zinc-100">
                                <td class="px-3 py-2">
                                    <div class="font-medium">{{ $item->item_name }}</div>
                                    <div class="text-xs text-gray-500 dark:text-zinc-400">{{ $item->description }}</div>
                                </td>
                                <td class="px-3 py-2">
                                    {{ $item->category?->name ?? 'N/A' }}
                                </td>
                                <td class="px-3 py-2">
                                    {{ \Carbon\Carbon::parse($item->date_found)->format('M d, Y') }}
                                </td>
                                <td class="px-3 py-2">{{ $item->location_found }}</td>
                                <td class="px-3 py-2">
                                    <span class="px-2 py-1 rounded-full text-xs
                                        {{ $item->status === 'Claimed'
                                            ? 'bg-green-100 text-green-700 dark:bg-green-900/50 dark:text-green-200'
                                            : 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/50 dark:text-yellow-200' }}">
                                        {{ $item->status }}
                                    </span>
                                </td>
                                <td class="px-3 py-2 space-x-2">
                                    <button type="button"
                                        onclick="document.getElementById('edit-{{ $item->id }}').showModal()"
                                        class="text-xs px-2 py-1 rounded-md border hover:bg-gray-50 dark:hover:bg-zinc-800">
                                        Edit
                                    </button>

                                    <form action="{{ route('lost-items.destroy', $item) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Are you sure you want to delete this item?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="text-xs px-2 py-1 rounded-md border border-red-500 text-red-600 hover:bg-red-50 dark:hover:bg-red-900/30">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            {{-- Edit Modal --}}
                            <dialog id="edit-{{ $item->id }}" class="rounded-lg p-0 w-full max-w-xl">
                                <form method="dialog">
                                    <button class="absolute right-3 top-2 text-gray-400 text-xl">&times;</button>
                                </form>
                                <div class="p-5 bg-white dark:bg-zinc-900">
                                    <h3 class="text-lg font-semibold mb-4 text-black dark:text-zinc-100">Edit Lost Item</h3>
                                    <form action="{{ route('lost-items.update', $item) }}" method="POST" class="space-y-3">
                                        @csrf
                                        @method('PUT')

                                        <div>
                                            <label class="block text-sm font-medium text-black dark:text-zinc-100">Item Name</label>
                                            <input type="text" name="item_name" value="{{ $item->item_name }}"
                                                class="mt-1 w-full border rounded-md px-3 py-2 text-sm
                                                       bg-white text-zinc-900
                                                       dark:bg-zinc-800 dark:text-zinc-100">
                                        </div>

                                        <div>
                                            <label class="block text-sm font-medium text-black dark:text-zinc-100">Description</label>
                                            <textarea name="description" rows="2"
                                                class="mt-1 w-full border rounded-md px-3 py-2 text-sm
                                                       bg-white text-zinc-900
                                                       dark:bg-zinc-800 dark:text-zinc-100">{{ $item->description }}</textarea>
                                        </div>

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                            <div>
                                                <label class="block text-sm font-medium text-black dark:text-zinc-100">Date Found</label>
                                                <input type="date" name="date_found" value="{{ $item->date_found }}"
                                                    class="mt-1 w-full border rounded-md px-3 py-2 text-sm
                                                           bg-white text-zinc-900
                                                           dark:bg-zinc-800 dark:text-zinc-100">
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-black dark:text-zinc-100">Location Found</label>
                                                <input type="text" name="location_found" value="{{ $item->location_found }}"
                                                    class="mt-1 w-full border rounded-md px-3 py-2 text-sm
                                                           bg-white text-zinc-900
                                                           dark:bg-zinc-800 dark:text-zinc-100">
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                            <div>
                                                <label class="block text-sm font-medium text-black dark:text-zinc-100">Status</label>
                                                <select name="status"
                                                    class="mt-1 w-full border rounded-md px-3 py-2 text-sm
                                                           bg-white text-zinc-900
                                                           dark:bg-zinc-800 dark:text-zinc-100">
                                                    <option value="Unclaimed" {{ $item->status === 'Unclaimed' ? 'selected' : '' }}>Unclaimed</option>
                                                    <option value="Claimed"  {{ $item->status === 'Claimed'  ? 'selected' : '' }}>Claimed</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-black dark:text-zinc-100">Found By</label>
                                                <input type="text" name="found_by" value="{{ $item->found_by }}"
                                                    class="mt-1 w-full border rounded-md px-3 py-2 text-sm
                                                           bg-white text-zinc-900
                                                           dark:bg-zinc-800 dark:text-zinc-100">
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                            <div>
                                                <label class="block text-sm font-medium text-black dark:text-zinc-100">Claimant Name</label>
                                                <input type="text" name="claimant_name" value="{{ $item->claimant_name }}"
                                                    class="mt-1 w-full border rounded-md px-3 py-2 text-sm
                                                           bg-white text-zinc-900
                                                           dark:bg-zinc-800 dark:text-zinc-100">
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-black dark:text-zinc-100">Claimant Contact</label>
                                                <input type="text" name="claimant_contact" value="{{ $item->claimant_contact }}"
                                                    class="mt-1 w-full border rounded-md px-3 py-2 text-sm
                                                           bg-white text-zinc-900
                                                           dark:bg-zinc-800 dark:text-zinc-100">
                                            </div>
                                        </div>

                                        <div>
                                            <label class="block text-sm font-medium text-black dark:text-zinc-100">Category</label>
                                            <select name="category_id"
                                                class="mt-1 w-full border rounded-md px-3 py-2 text-sm
                                                       bg-white text-zinc-900
                                                       dark:bg-zinc-800 dark:text-zinc-100">
                                                <option value="">N/A</option>
                                                @foreach($categories as $category)
                                                    <option value="{{ $category->id }}"
                                                        {{ $item->category_id == $category->id ? 'selected' : '' }}>
                                                        {{ $category->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="flex justify-end space-x-2 mt-4">
                                            <button type="button"
                                                onclick="document.getElementById('edit-{{ $item->id }}').close()"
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
                                <td colspan="6" class="px-3 py-4 text-center text-gray-500 dark:text-zinc-400">
                                    No lost items recorded yet.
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