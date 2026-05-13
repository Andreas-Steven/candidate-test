@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Breadcrumb -->
    <nav class="flex text-sm text-gray-600">
        <a href="{{ route('suppliers.index') }}" class="text-blue-600 hover:text-blue-900">Suppliers</a>
        <span class="mx-2">/</span>
        <a href="{{ route('suppliers.show', $layup->supplier) }}" class="text-blue-600 hover:text-blue-900">{{ $layup->supplier->name }}</a>
        <span class="mx-2">/</span>
        <span class="text-gray-900 font-medium">{{ $layup->name }}</span>
    </nav>

    <!-- Layup Header Card -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ $layup->name }}</h1>
                <p class="mt-2 text-gray-600">From <a href="{{ route('suppliers.show', $layup->supplier) }}" class="text-blue-600 hover:text-blue-900 font-medium">{{ $layup->supplier->name }}</a></p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('suppliers.layups.edit', [$layup->supplier, $layup]) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                    <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Edit
                </a>
                <button type="button" onclick="confirmDelete('{{ route('suppliers.layups.destroy', [$layup->supplier, $layup]) }}')" class="inline-flex items-center px-4 py-2 border border-red-300 text-sm font-medium rounded-md text-red-700 bg-red-50 hover:bg-red-100">
                    <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    Delete
                </button>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    @if($layup->layers->count() > 0)
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
            <div class="bg-white rounded-lg shadow p-6">
                <p class="text-gray-600 text-sm font-medium">Total Layers</p>
                <p class="text-3xl font-bold text-gray-900 mt-2">{{ $layup->layers->count() }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <p class="text-gray-600 text-sm font-medium">Total Thickness</p>
                <p class="text-3xl font-bold text-gray-900 mt-2">{{ $layup->layers->sum('thickness') }}mm</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <p class="text-gray-600 text-sm font-medium">Average Width</p>
                <p class="text-3xl font-bold text-gray-900 mt-2">{{ round($layup->layers->avg('width')) }}mm</p>
            </div>
        </div>
    @endif

    <!-- Layers Section -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h2 class="text-lg font-semibold text-gray-900">Layer Composition</h2>
            <a href="{{ route('layups.layers.create', $layup) }}" class="inline-flex items-center px-3 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                <svg class="h-5 w-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Add Layer
            </a>
        </div>

        @if($layup->layers->count())
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Order</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Thickness</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Width</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Angle</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($layup->layers()->orderBy('layer_order')->get() as $layer)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center justify-center h-8 w-8 rounded-full bg-blue-100 text-blue-800 text-sm font-semibold">
                                        {{ $layer->layer_order }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $layer->thickness }}mm</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $layer->width }}mm</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $layer->angle }}°</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm space-x-3">
                                    <a href="{{ route('layups.layers.edit', [$layup, $layer]) }}" class="text-yellow-600 hover:text-yellow-900">Edit</a>
                                    <button type="button" onclick="confirmDeleteLayer('{{ route('layups.layers.destroy', [$layup, $layer]) }}')" class="text-red-600 hover:text-red-900">Delete</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <h3 class="mt-2 text-lg font-medium text-gray-900">No layers yet</h3>
                <p class="mt-1 text-sm text-gray-600">Add layers to define the composition of this layup.</p>
                <div class="mt-6">
                    <a href="{{ route('layups.layers.create', $layup) }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700">
                        Add Layer
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>

<script>
function confirmDelete(url) {
    if (confirm('Are you sure you want to delete this layup? All associated layers will also be deleted. This action cannot be undone.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = url;
        form.innerHTML = '@csrf @method("DELETE")';
        document.body.appendChild(form);
        form.submit();
    }
}

function confirmDeleteLayer(url) {
    if (confirm('Are you sure you want to delete this layer? This action cannot be undone.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = url;
        form.innerHTML = '@csrf @method("DELETE")';
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endsection
