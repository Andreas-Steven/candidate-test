@extends('layouts.app')

@section('content')
<div class="max-w-2xl">
    <!-- Breadcrumb -->
    <nav class="flex text-sm text-gray-600 mb-6">
        <a href="{{ route('suppliers.index') }}" class="text-blue-600 hover:text-blue-900">Suppliers</a>
        <span class="mx-2">/</span>
        <a href="{{ route('suppliers.show', $supplier) }}" class="text-blue-600 hover:text-blue-900">{{ $supplier->name }}</a>
        <span class="mx-2">/</span>
        <span class="text-gray-900 font-medium">Create Layup</span>
    </nav>

    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h1 class="text-2xl font-bold text-gray-900">Create New Layup</h1>
            <p class="mt-1 text-sm text-gray-600">Add a new layup specification for {{ $supplier->name }}</p>
        </div>

        <form method="POST" action="{{ route('suppliers.layups.store', $supplier) }}" class="p-6">
            @csrf

            <div class="mb-6">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Layup Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="e.g., Standard 3-Ply Wall" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-500 @enderror" required>
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-4">
                <button type="submit" class="inline-flex items-center px-6 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700">
                    <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Create Layup
                </button>
                <a href="{{ route('suppliers.show', $supplier) }}" class="inline-flex items-center px-6 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
