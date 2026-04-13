@extends('layouts.admin')

@section('title', 'Categories')
@section('page-title', 'Categories')

@section('content')

<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-gray-500">Manage your hosting categories.</p>
    <a href="{{ route('admin.categories.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition inline-flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Add Category
    </a>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="text-left px-5 py-3 font-semibold text-gray-600">#</th>
                <th class="text-left px-5 py-3 font-semibold text-gray-600">Name</th>
                <th class="text-left px-5 py-3 font-semibold text-gray-600">Icon</th>
                <th class="text-left px-5 py-3 font-semibold text-gray-600">Packages</th>
                <th class="text-left px-5 py-3 font-semibold text-gray-600">Status</th>
                <th class="text-left px-5 py-3 font-semibold text-gray-600">Order</th>
                <th class="text-right px-5 py-3 font-semibold text-gray-600">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($categories as $category)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-5 py-3 text-gray-400">{{ $category->id }}</td>
                    <td class="px-5 py-3 font-medium text-gray-800">{{ $category->name }}</td>
                    <td class="px-5 py-3 text-xl">{{ $category->icon ?: '—' }}</td>
                    <td class="px-5 py-3 text-gray-600">{{ $category->packages_count }}</td>
                    <td class="px-5 py-3">
                        @if($category->is_active)
                            <span class="bg-green-100 text-green-700 text-xs font-medium px-2 py-1 rounded-full">Active</span>
                        @else
                            <span class="bg-gray-100 text-gray-500 text-xs font-medium px-2 py-1 rounded-full">Inactive</span>
                        @endif
                    </td>
                    <td class="px-5 py-3 text-gray-600">{{ $category->sort_order }}</td>
                    <td class="px-5 py-3 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="text-blue-600 hover:text-blue-700 text-xs font-medium border border-blue-200 px-3 py-1 rounded-lg hover:bg-blue-50 transition">
                                Edit
                            </a>
                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Delete this category and all its packages?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-700 text-xs font-medium border border-red-200 px-3 py-1 rounded-lg hover:bg-red-50 transition">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-5 py-10 text-center text-gray-400">
                        No categories yet. <a href="{{ route('admin.categories.create') }}" class="text-blue-600 hover:underline">Create one</a>.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
