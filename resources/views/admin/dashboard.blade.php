@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

<div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-3">
            <span class="text-sm font-medium text-gray-500">Total Categories</span>
            <span class="text-blue-600 bg-blue-50 p-2 rounded-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
            </span>
        </div>
        <div class="text-3xl font-extrabold text-gray-800">{{ $totalCategories }}</div>
        <a href="{{ route('admin.categories.index') }}" class="text-xs text-blue-600 hover:underline mt-1 inline-block">View all →</a>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-3">
            <span class="text-sm font-medium text-gray-500">Total Packages</span>
            <span class="text-green-600 bg-green-50 p-2 rounded-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            </span>
        </div>
        <div class="text-3xl font-extrabold text-gray-800">{{ $totalPackages }}</div>
        <a href="{{ route('admin.packages.index') }}" class="text-xs text-blue-600 hover:underline mt-1 inline-block">View all →</a>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-3">
            <span class="text-sm font-medium text-gray-500">Active Packages</span>
            <span class="text-purple-600 bg-purple-50 p-2 rounded-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </span>
        </div>
        <div class="text-3xl font-extrabold text-gray-800">{{ $activePackages }}</div>
        <span class="text-xs text-gray-400 mt-1 inline-block">Currently visible</span>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-3">
            <span class="text-sm font-medium text-gray-500">Featured Packages</span>
            <span class="text-yellow-600 bg-yellow-50 p-2 rounded-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
            </span>
        </div>
        <div class="text-3xl font-extrabold text-gray-800">{{ $featuredPackages }}</div>
        <span class="text-xs text-gray-400 mt-1 inline-block">Highlighted on homepage</span>
    </div>
</div>
@endsection
