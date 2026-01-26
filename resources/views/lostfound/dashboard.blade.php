@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 dark:bg-zinc-950 p-4 md:p-8">

    {{-- Page Header --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-white tracking-tight">Lost & Found Dashboard</h1>
            <p class="text-gray-500 dark:text-zinc-400 text-sm mt-1">Manage reported items and claims.</p>
        </div>
        <div class="mt-4 md:mt-0 flex gap-2">
            </div>
    </div>

    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white dark:bg-zinc-900 border border-gray-200 dark:border-zinc-800 rounded-2xl p-6 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 dark:text-zinc-400">Total Lost Items</p>
                <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ $totalItems }}</p>
            </div>
            <div class="p-3 bg-blue-50 dark:bg-blue-900/20 rounded-xl text-blue-600 dark:text-blue-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
            </div>
        </div>

        <div class="bg-white dark:bg-zinc-900 border border-gray-200 dark:border-zinc-800 rounded-2xl p-6 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 dark:text-zinc-400">Total Claimed</p>
                <p class="text-3xl font-bold text-emerald-600 dark:text-emerald-400 mt-1">{{ $totalClaimed }}</p>
            </div>
            <div class="p-3 bg-emerald-50 dark:bg-emerald-900/20 rounded-xl text-emerald-600 dark:text-emerald-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>

        <div class="bg-white dark:bg-zinc-900 border border-gray-200 dark:border-zinc-800 rounded-2xl p-6 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 dark:text-zinc-400">Unclaimed Items</p>
                <p class="text-3xl font-bold text-orange-600 dark:text-orange-400 mt-1">{{ $totalUnclaimed }}</p>
            </div>
            <div class="p-3 bg-orange-50 dark:bg-orange-900/20 rounded-xl text-orange-600 dark:text-orange-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>
    </div>

    {{-- Flash Message --}}
    @if(session('success'))
        <div class="mb-6 flex items-center p-4 text-sm text-green-800 border border-green-300 rounded-lg bg-green-50 dark:bg-green-800/20 dark:text-green-400 dark:border-green-800" role="alert">
            <svg class="flex-shrink-0 inline w-4 h-4 mr-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
            </svg>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    {{-- Toolbar --}}
    <div class="bg-white dark:bg-zinc-900 p-4 rounded-2xl border border-gray-200 dark:border-zinc-800 shadow-sm mb-6">
        <form method="GET" class="flex flex-col md:flex-row gap-4 justify-between items-center">
            
            <div class="flex flex-col md:flex-row gap-3 w-full md:w-auto">
                <div class="relative w-full md:w-64">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                        </svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}"
                        class="block w-full p-2.5 pl-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-zinc-800 dark:border-zinc-700 dark:placeholder-zinc-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" 
                        placeholder="Search items...">
                </div>

                <select name="category"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full md:w-48 p-2.5 dark:bg-zinc-800 dark:border-zinc-700 dark:placeholder-zinc-400 dark:text-white">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>

                <button class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800 transition-colors">
                    Filter
                </button>
            </div>

            <div class="flex gap-2 w-full md:w-auto">
                @if(request()->has('search') || request()->has('category'))
                <a href="{{ route('dashboard') }}"
                   class="text-gray-900 hover:text-white border border-gray-800 hover:bg-gray-900 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:border-zinc-600 dark:text-zinc-400 dark:hover:text-white dark:hover:bg-zinc-600 dark:focus:ring-zinc-800 transition-colors">
                    Clear
                </a>
                @endif

                <a href="{{ route('lostfound.export', request()->query()) }}"
                   class="flex items-center gap-2 focus:outline-none text-white bg-emerald-700 hover:bg-emerald-800 focus:ring-4 focus:ring-emerald-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-emerald-600 dark:hover:bg-emerald-700 dark:focus:ring-emerald-800 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Export
                </a>
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Add Lost Item Form --}}
        <div class="bg-white dark:bg-zinc-900 rounded-2xl shadow-sm border border-gray-200 dark:border-zinc-800 h-fit sticky top-6">
            <div class="p-5 border-b border-gray-100 dark:border-zinc-800">
                <h2 class="font-bold text-lg text-gray-800 dark:text-white">Record New Item</h2>
            </div>

            <div class="p-5">
                <form action="{{ route('lost-items.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Item Name</label>
                        <input name="item_name" placeholder="e.g. Blue Umbrella"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-zinc-800 dark:border-zinc-700 dark:placeholder-zinc-400 dark:text-white">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                         <div>
                            <label class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Category</label>
                            <select name="category_id"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white">
                                <option value="">Select...</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                         <div>
                            <label class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Status</label>
                            <select name="status"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white">
                                <option value="Unclaimed">Unclaimed</option>
                                <option value="Claimed">Claimed</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Date Found</label>
                        <input type="date" name="date_found"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white">
                    </div>

                    <div>
                        <label class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Location Found</label>
                        <input name="location_found" placeholder="e.g. Library 2nd Floor"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-zinc-800 dark:border-zinc-700 dark:placeholder-zinc-400 dark:text-white">
                    </div>
                    
                    <div>
                        <label class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Found By</label>
                        <input name="found_by" placeholder="Name of finder"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-zinc-800 dark:border-zinc-700 dark:placeholder-zinc-400 dark:text-white">
                    </div>

                    <div>
                        <label class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Description</label>
                        <textarea name="description" rows="3" placeholder="Additional details..."
                            class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-zinc-800 dark:border-zinc-700 dark:placeholder-zinc-400 dark:text-white"></textarea>
                    </div>

                    <div>
                        <label class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Photo</label>
                        <input type="file" name="photo" accept="image/png,image/jpeg"
                            class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-zinc-800 dark:border-zinc-600 dark:placeholder-zinc-400">
                    </div>

                    <button class="w-full text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 mr-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800 transition-colors">
                        Save Item
                    </button>
                </form>
            </div>
        </div>

{{-- Lost Items Table --}}
        <div class="bg-white dark:bg-zinc-900 border border-gray-200 dark:border-zinc-800 rounded-2xl shadow-sm lg:col-span-2 flex flex-col">
            
{{-- Lost Items Table --}}
        <div class="bg-white dark:bg-zinc-900 border border-gray-200 dark:border-zinc-800 rounded-2xl shadow-sm lg:col-span-2 flex flex-col">
            
            {{-- Header with Actions --}}
            <div class="p-5 border-b border-gray-100 dark:border-zinc-800 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <h2 class="font-bold text-lg text-gray-800 dark:text-white">Recent Items</h2>
                
                <div class="flex flex-wrap gap-2">
                    {{-- Manage Categories Button --}}
                    <a href="{{ route('categories.index') }}" 
                       class="inline-flex items-center justify-center gap-2 px-4 py-2 text-sm font-medium text-indigo-700 bg-indigo-50 hover:bg-indigo-100 rounded-lg transition-colors dark:bg-indigo-900/30 dark:text-indigo-300 dark:hover:bg-indigo-900/50">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                        Manage Categories
                    </a>

                    {{-- View Trash Button --}}
                    <a href="{{ route('lostfound.trash') }}"
                       class="inline-flex items-center justify-center gap-2 px-4 py-2 text-sm font-medium text-red-700 bg-red-50 hover:bg-red-100 rounded-lg transition-colors dark:bg-red-900/30 dark:text-red-300 dark:hover:bg-red-900/50">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        View Trash
                    </a>
                </div>
            </div>
            
            <div class="overflow-x-auto flex-grow rounded-b-2xl">
                <table class="w-full text-sm text-left text-gray-500 dark:text-zinc-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-zinc-800 dark:text-zinc-300">
                        <tr>
                            <th scope="col" class="px-6 py-3">Item Details</th>
                            <th scope="col" class="px-6 py-3">Category</th>
                            <th scope="col" class="px-6 py-3">Location & Date</th>
                            <th scope="col" class="px-6 py-3">Status</th>
                            <th scope="col" class="px-6 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lostItems as $item)
                            <tr class="bg-white border-b dark:bg-zinc-900 dark:border-zinc-800 hover:bg-gray-50 dark:hover:bg-zinc-800/50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        {{-- PHOTO DISPLAY LOGIC --}}
                                        @if($item->photo)
                                            <img src="{{ asset('storage/'.$item->photo) }}" 
                                                 alt="{{ $item->item_name }}"
                                                 class="w-12 h-12 rounded-lg object-cover border border-gray-200 dark:border-zinc-700 shrink-0">
                                        @else
                                            <div class="w-12 h-12 rounded-lg bg-indigo-100 text-indigo-600 dark:bg-indigo-900/50 dark:text-indigo-300 flex items-center justify-center font-bold text-lg shrink-0">
                                                {{ strtoupper(substr($item->item_name, 0, 1)) }}
                                            </div>
                                        @endif

                                        <div>
                                            <div class="font-semibold text-gray-900 dark:text-white">{{ $item->item_name }}</div>
                                            <div class="text-xs text-gray-500 truncate max-w-[150px]">{{ $item->description }}</div>
                                        </div>
                                    </div>
                                </td>
                                
                                <td class="px-6 py-4">
                                    <span class="bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-gray-700 dark:text-gray-300">
                                        {{ $item->category?->name ?? 'N/A' }}
                                    </span>
                                </td>

                                <td class="px-6 py-4">
                                    <div class="text-gray-900 dark:text-zinc-200">{{ $item->location_found }}</div>
                                    <div class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($item->date_found)->format('M d, Y') }}</div>
                                </td>

                                <td class="px-6 py-4">
                                    @if($item->status === 'Claimed')
                                        <span class="inline-flex items-center bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded-full dark:bg-green-900 dark:text-green-300">
                                            <span class="w-2 h-2 mr-1 bg-green-500 rounded-full"></span>
                                            Claimed
                                        </span>
                                    @else
                                        <span class="inline-flex items-center bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded-full dark:bg-yellow-900 dark:text-yellow-300">
                                            <span class="w-2 h-2 mr-1 bg-yellow-500 rounded-full"></span>
                                            Unclaimed
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        <button
                                            onclick="document.getElementById('edit-{{ $item->id }}').showModal()"
                                            class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300 p-1 hover:bg-indigo-50 dark:hover:bg-indigo-900/30 rounded transition-colors" title="Edit">
                                            Edit
                                        </button>

                                        <form method="POST" action="{{ route('lost-items.destroy', $item) }}"
                                              class="inline"
                                              onsubmit="return confirm('Move to trash?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300 p-1 hover:bg-red-50 dark:hover:bg-red-900/30 rounded transition-colors" title="Delete">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            {{-- Edit Modal --}}
                            <dialog id="edit-{{ $item->id }}" class="rounded-2xl p-0 w-full max-w-2xl backdrop:bg-gray-900/50 open:animate-fade-in shadow-2xl dark:bg-zinc-900 border dark:border-zinc-700">
                                <div class="p-6">
                                    <div class="flex justify-between items-center mb-6">
                                        <h3 class="text-xl font-bold text-gray-900 dark:text-white">Edit Item Details</h3>
                                        <form method="dialog">
                                            <button class="text-gray-400 hover:text-gray-500 focus:outline-none">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                    
                                    <form method="POST" action="{{ route('lost-items.update', $item) }}" enctype="multipart/form-data" class="space-y-4">
                                        @csrf
                                        @method('PUT')

                                        {{-- Item Info Section --}}
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <div class="md:col-span-2">
                                                <label class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Item Name</label>
                                                <input name="item_name" value="{{ $item->item_name }}"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white">
                                            </div>

                                            <div>
                                                <label class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Category</label>
                                                <select name="category_id"
                                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white">
                                                    <option value="">N/A</option>
                                                    @foreach($categories as $cat)
                                                        <option value="{{ $cat->id }}" {{ $item->category_id == $cat->id ? 'selected' : '' }}>
                                                            {{ $cat->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div>
                                                <label class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Date Found</label>
                                                <input type="date" name="date_found" value="{{ $item->date_found }}"
                                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white">
                                            </div>
                                            
                                            <div>
                                                 <label class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Location</label>
                                                 <input name="location_found" value="{{ $item->location_found }}"
                                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white">
                                            </div>

                                            <div>
                                                 <label class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Found By</label>
                                                 <input name="found_by" value="{{ $item->found_by }}"
                                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white">
                                            </div>
                                        </div>

                                        <div>
                                            <label class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Description</label>
                                            <textarea name="description" rows="2"
                                                class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white">{{ $item->description }}</textarea>
                                        </div>

                                        {{-- Image Upload Section (Added Back) --}}
                                        <div>
                                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Photo</label>
                                            <div class="flex items-center gap-4">
                                                @if($item->photo)
                                                    <div class="shrink-0">
                                                        <img src="{{ asset('storage/'.$item->photo) }}" class="h-16 w-16 object-cover rounded-lg border border-gray-200 dark:border-zinc-700">
                                                        <p class="text-[10px] text-gray-500 text-center mt-1">Current</p>
                                                    </div>
                                                @endif
                                                <div class="flex-grow">
                                                    <input type="file" name="photo" accept="image/png,image/jpeg"
                                                        class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-zinc-800 dark:border-zinc-600 dark:placeholder-zinc-400">
                                                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Leave blank to keep current photo.</p>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Claim Info Section (Separator) --}}
                                        <div class="border-t border-gray-100 dark:border-zinc-800 my-4 pt-4">
                                            <h4 class="text-sm font-bold uppercase text-gray-500 dark:text-zinc-400 mb-3 tracking-wider">Claim Status & Details</h4>
                                            
                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                <div class="md:col-span-2">
                                                    <label class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Status</label>
                                                    <select name="status"
                                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white">
                                                        <option value="Unclaimed" {{ $item->status === 'Unclaimed' ? 'selected' : '' }}>Unclaimed</option>
                                                        <option value="Claimed" {{ $item->status === 'Claimed' ? 'selected' : '' }}>Claimed</option>
                                                    </select>
                                                </div>

                                                <div>
                                                    <label class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Claimant Name</label>
                                                    <input name="claimant_name" value="{{ $item->claimant_name }}" placeholder="N/A"
                                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white">
                                                </div>

                                                <div>
                                                    <label class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Claimant Contact</label>
                                                    <input name="claimant_contact" value="{{ $item->claimant_contact }}" placeholder="Phone or Email"
                                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="flex justify-end gap-3 pt-2">
                                            <button type="button"
                                                onclick="document.getElementById('edit-{{ $item->id }}').close()"
                                                class="text-gray-900 hover:text-white border border-gray-800 hover:bg-gray-900 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:border-zinc-600 dark:text-zinc-400 dark:hover:text-white dark:hover:bg-zinc-600 dark:focus:ring-zinc-800 transition-colors">
                                                Cancel
                                            </button>
                                            <button class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800 transition-colors">
                                                Update Item
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </dialog>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500 dark:text-zinc-400">
                                    <div class="flex flex-col items-center justify-center">
                                        <svg class="w-10 h-10 mb-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                        <p>No lost items recorded yet.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
</div>
@endsection