@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 dark:bg-zinc-950 p-4 md:p-8">

    {{-- Page Header --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-white tracking-tight">Recycle Bin</h1>
            <p class="text-gray-500 dark:text-zinc-400 text-sm mt-1">View and manage deleted items.</p>
        </div>
        <div class="mt-4 md:mt-0">
            <a href="{{ route('dashboard') }}" 
               class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-900 dark:text-zinc-400 dark:hover:text-white transition-colors text-sm font-medium">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Back to Dashboard
            </a>
        </div>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="mb-6 flex items-center p-4 text-sm text-green-800 border border-green-300 rounded-lg bg-green-50 dark:bg-green-800/20 dark:text-green-400 dark:border-green-800" role="alert">
            <svg class="flex-shrink-0 inline w-4 h-4 mr-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
            </svg>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    {{-- Trash Content --}}
    <div class="bg-white dark:bg-zinc-900 border border-gray-200 dark:border-zinc-800 rounded-2xl shadow-sm flex flex-col">
        
        <div class="p-5 border-b border-gray-100 dark:border-zinc-800 flex justify-between items-center">
            <h2 class="font-bold text-lg text-gray-800 dark:text-white">Deleted Items</h2>
            @if($lostItems->isNotEmpty())
                <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-red-900/30 dark:text-red-300">
                    {{ $lostItems->count() }} Items in Trash
                </span>
            @endif
        </div>

        @if($lostItems->isEmpty())
            <div class="p-12 text-center flex flex-col items-center justify-center">
                <div class="w-16 h-16 bg-gray-100 dark:bg-zinc-800 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-gray-400 dark:text-zinc-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-gray-900 dark:text-white">Trash is Empty</h3>
                <p class="text-gray-500 dark:text-zinc-400 mt-1 max-w-sm">
                    Items moved to trash will appear here. They can be restored or permanently deleted.
                </p>
                <a href="{{ route('dashboard') }}" class="mt-6 text-blue-600 dark:text-blue-400 hover:underline font-medium text-sm">
                    Return to Dashboard
                </a>
            </div>
        @else
            <div class="overflow-x-auto rounded-b-2xl">
                <table class="w-full text-sm text-left text-gray-500 dark:text-zinc-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-zinc-800 dark:text-zinc-300">
                        <tr>
                            <th scope="col" class="px-6 py-3">Item Details</th>
                            <th scope="col" class="px-6 py-3">Category</th>
                            <th scope="col" class="px-6 py-3">Deleted Date</th>
                            <th scope="col" class="px-6 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($lostItems as $item)
                            <tr class="bg-white border-b dark:bg-zinc-900 dark:border-zinc-800 hover:bg-gray-50 dark:hover:bg-zinc-800/50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        {{-- PHOTO DISPLAY --}}
                                        @if($item->photo)
                                            <img src="{{ asset('storage/'.$item->photo) }}" 
                                                 alt="{{ $item->item_name }}"
                                                 class="w-12 h-12 rounded-lg object-cover border border-gray-200 dark:border-zinc-700 shrink-0">
                                        @else
                                            <div class="w-12 h-12 rounded-lg bg-gray-100 text-gray-500 dark:bg-zinc-800 dark:text-zinc-400 flex items-center justify-center font-bold text-lg shrink-0">
                                                {{ strtoupper(substr($item->item_name, 0, 1)) }}
                                            </div>
                                        @endif

                                        <div>
                                            <div class="font-semibold text-gray-900 dark:text-white">{{ $item->item_name }}</div>
                                            <div class="text-xs text-gray-500">
                                                ID: #{{ $item->id }}
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-6 py-4">
                                    <span class="bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-gray-700 dark:text-gray-300">
                                        {{ $item->category?->name ?? 'Uncategorized' }}
                                    </span>
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        {{ $item->deleted_at?->format('M d, Y') }}
                                        <span class="text-xs text-gray-400">({{ $item->deleted_at?->diffForHumans() }})</span>
                                    </div>
                                </td>

                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end gap-3">

                                        {{-- Restore Button --}}
                                        <form method="POST" action="{{ route('lostfound.restore', $item->id) }}">
                                            @csrf
                                            <button type="submit" class="flex items-center gap-1 text-emerald-600 hover:text-emerald-800 dark:text-emerald-400 dark:hover:text-emerald-300 font-medium bg-emerald-50 hover:bg-emerald-100 dark:bg-emerald-900/20 dark:hover:bg-emerald-900/40 px-3 py-1.5 rounded-lg transition-colors text-xs">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                                Restore
                                            </button>
                                        </form>

                                        {{-- Permanent Delete Button --}}
                                        <form method="POST" action="{{ route('lostfound.force-delete', $item->id) }}"
                                              onsubmit="return confirm('Permanently delete this item? This cannot be undone.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="flex items-center gap-1 text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 font-medium bg-red-50 hover:bg-red-100 dark:bg-red-900/20 dark:hover:bg-red-900/40 px-3 py-1.5 rounded-lg transition-colors text-xs">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                Delete
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection