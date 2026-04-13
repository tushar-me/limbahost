@extends('layouts.admin')

@section('title', 'Packages')
@section('page-title', 'Packages')

@section('content')

<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-gray-500">Manage your hosting packages.</p>
    <a href="{{ route('admin.packages.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition inline-flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Add Package
    </a>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="text-left px-5 py-3 font-semibold text-gray-600">#</th>
                <th class="text-left px-5 py-3 font-semibold text-gray-600">Name</th>
                <th class="text-left px-5 py-3 font-semibold text-gray-600">Category</th>
                <th class="text-left px-5 py-3 font-semibold text-gray-600">Price</th>
                <th class="text-left px-5 py-3 font-semibold text-gray-600">Billing</th>
                <th class="text-left px-5 py-3 font-semibold text-gray-600">Featured</th>
                <th class="text-left px-5 py-3 font-semibold text-gray-600">Status</th>
                <th class="text-right px-5 py-3 font-semibold text-gray-600">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($packages as $package)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-5 py-3 text-gray-400">{{ $package->id }}</td>
                    <td class="px-5 py-3 font-medium text-gray-800">
                        {{ $package->name }}
                        @if($package->badge_text)
                            <span class="ml-2 text-xs bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full">{{ $package->badge_text }}</span>
                        @endif
                    </td>
                    <td class="px-5 py-3 text-gray-600">{{ $package->category->name ?? '—' }}</td>
                    <td class="px-5 py-3 font-semibold text-gray-800">৳{{ number_format($package->price) }}</td>
                    <td class="px-5 py-3 text-gray-600 capitalize">{{ $package->billing_cycle }}</td>
                    <td class="px-5 py-3">
                        @if($package->is_featured)
                            <span class="text-yellow-600">★</span>
                        @else
                            <span class="text-gray-300">★</span>
                        @endif
                    </td>
                    <td class="px-5 py-3">
                        @if($package->is_active)
                            <span class="bg-green-100 text-green-700 text-xs font-medium px-2 py-1 rounded-full">Active</span>
                        @else
                            <span class="bg-gray-100 text-gray-500 text-xs font-medium px-2 py-1 rounded-full">Inactive</span>
                        @endif
                    </td>
                    <td class="px-5 py-3 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.packages.edit', $package) }}" class="text-blue-600 hover:text-blue-700 text-xs font-medium border border-blue-200 px-3 py-1 rounded-lg hover:bg-blue-50 transition">
                                Edit
                            </a>
                            <form method="POST" action="{{ route('admin.packages.destroy', $package) }}" onsubmit="return confirm('Delete this package?')">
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
                    <td colspan="8" class="px-5 py-10 text-center text-gray-400">
                        No packages yet. <a href="{{ route('admin.packages.create') }}" class="text-blue-600 hover:underline">Create one</a>.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
