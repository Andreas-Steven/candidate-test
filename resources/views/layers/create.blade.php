@extends('layouts.app')

@section('content')
<div class="max-w-2xl">
    <!-- Breadcrumb -->
    <nav class="flex text-sm text-gray-600 mb-6">
        <a href="{{ route('suppliers.index') }}" class="text-blue-600 hover:text-blue-900">Suppliers</a>
        <span class="mx-2">/</span>
        <a href="{{ route('suppliers.show', $layup->supplier) }}" class="text-blue-600 hover:text-blue-900">{{ $layup->supplier->name }}</a>
        <span class="mx-2">/</span>
        <a href="{{ route('layups.show', $layup) }}" class="text-blue-600 hover:text-blue-900">{{ $layup->name }}</a>
        <span class="mx-2">/</span>
        <span class="text-gray-900 font-medium">Create Layer</span>
    </nav>

    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h1 class="text-2xl font-bold text-gray-900">Create New Layer</h1>
            <p class="mt-1 text-sm text-gray-600">Add a new layer to {{ $layup->name }}</p>
        </div>

        <form method="POST" action="{{ route('layups.layers.store', $layup) }}" class="p-6">
            @csrf

            <div class="grid grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="layer_order" class="block text-sm font-medium text-gray-700 mb-2">Layer Order</label>
                    <input type="number" id="layer_order" name="layer_order" value="{{ old('layer_order') }}" placeholder="1" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('layer_order') border-red-500 @enderror" required min="1">
                    @error('layer_order')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="thickness" class="block text-sm font-medium text-gray-700 mb-2">Thickness (mm)</label>
                    <input type="number" id="thickness" name="thickness" value="{{ old('thickness') }}" placeholder="40.00" step="0.01" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('thickness') border-red-500 @enderror" required min="0.01">
                    @error('thickness')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="width" class="block text-sm font-medium text-gray-700 mb-2">Width (mm)</label>
                    <input type="number" id="width" name="width" value="{{ old('width') }}" placeholder="1200.00" step="0.01" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('width') border-red-500 @enderror" required min="0.01">
                    @error('width')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="angle" class="block text-sm font-medium text-gray-700 mb-2">Angle (degrees)</label>
                    <input type="number" id="angle" name="angle" value="{{ old('angle') }}" placeholder="0" step="0.01" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('angle') border-red-500 @enderror" required min="0" max="360">
                    @error('angle')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex gap-4">
                <button type="submit" class="inline-flex items-center px-6 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700">
                    <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Create Layer
                </button>
                <a href="{{ route('layups.show', $layup) }}" class="inline-flex items-center px-6 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
