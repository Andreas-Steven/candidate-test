@extends('layouts.app')

@section('content')
<div class="max-w-3xl">
    <!-- Breadcrumb -->
    <nav class="flex text-sm text-gray-600 mb-6">
        <a href="{{ route('suppliers.index') }}" class="text-blue-600 hover:text-blue-900">Suppliers</a>
        <span class="mx-2">/</span>
        <a href="{{ route('suppliers.show', $supplier) }}" class="text-blue-600 hover:text-blue-900">{{ $supplier->name }}</a>
        <span class="mx-2">/</span>
        <span class="text-gray-900 font-medium">Import</span>
    </nav>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h1 class="text-2xl font-bold text-gray-900">Import Supplier Data</h1>
            <p class="mt-1 text-sm text-gray-600">Upload a JSON file to import layups and layers for {{ $supplier->name }}</p>
        </div>

        <form id="importForm" method="POST" action="{{ route('suppliers.import.store', $supplier) }}" enctype="multipart/form-data" class="p-6">
            @csrf

            <div class="mb-6">
                <label for="file" class="block text-sm font-medium text-gray-700 mb-2">Upload JSON File</label>
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center cursor-pointer hover:border-blue-400 transition" id="dropZone">
                    <input type="file" id="file" name="file" accept=".json" class="hidden" required>
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                    </svg>
                    <p class="mt-2 text-sm text-gray-600">Click to upload or drag and drop</p>
                    <p class="text-xs text-gray-500">JSON file up to 10MB</p>
                </div>
                <p id="fileName" class="mt-2 text-sm text-gray-600"></p>
                @error('file')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="strategy" class="block text-sm font-medium text-gray-700 mb-2">Conflict Resolution Strategy</label>
                <select id="strategy" name="strategy" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('strategy') border-red-500 @enderror" required>
                    <option value="skip">Skip conflicts (Keep existing data)</option>
                    <option value="overwrite">Overwrite conflicts (Replace with incoming data)</option>
                </select>
                @error('strategy')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div id="conflictWarning" class="mb-6 hidden bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <div class="flex items-start">
                    <svg class="h-5 w-5 text-yellow-400 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-yellow-800">Conflicts Detected</h3>
                        <div id="conflictDetails" class="mt-2 text-sm text-yellow-700"></div>
                    </div>
                </div>
            </div>

            <div class="flex gap-4">
                <button type="button" id="detectBtn" class="inline-flex items-center px-6 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                    <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Detect Conflicts
                </button>
                <button type="submit" id="submitBtn" class="inline-flex items-center px-6 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                    <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Confirm Import
                </button>
                <a href="{{ route('suppliers.show', $supplier) }}" class="inline-flex items-center px-6 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    const dropZone = document.getElementById('dropZone');
    const fileInput = document.getElementById('file');
    const fileName = document.getElementById('fileName');
    const detectBtn = document.getElementById('detectBtn');
    const submitBtn = document.getElementById('submitBtn');
    const conflictWarning = document.getElementById('conflictWarning');
    const conflictDetails = document.getElementById('conflictDetails');
    const viewDetails = document.getElementById('viewDetails');
    const dryRun = document.getElementById('dryRun');

    dropZone.addEventListener('click', () => fileInput.click());
    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.classList.add('border-green-400', 'bg-green-50');
    });
    dropZone.addEventListener('dragleave', () => {
        dropZone.classList.remove('border-green-400', 'bg-green-50');
    });
    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('border-green-400', 'bg-green-50');
        fileInput.files = e.dataTransfer.files;
        updateFileName();
    });

    fileInput.addEventListener('change', updateFileName);

    function updateFileName() {
        if (fileInput.files.length > 0) {
            fileName.textContent = 'Selected: ' + fileInput.files[0].name;
            detectBtn.disabled = false;
        } else {
            fileName.textContent = '';
            detectBtn.disabled = true;
        }
    }

    detectBtn.addEventListener('click', async (e) => {
        e.preventDefault();
        if (!fileInput.files.length) return;

        const formData = new FormData();
        formData.append('file', fileInput.files[0]);

        try {
            const response = await fetch('{{ route("suppliers.import.detect", $supplier) }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                },
                body: formData,
            });

            const data = await response.json();

            if (data.hasConflicts) {
                conflictWarning.classList.remove('hidden');
                let details = `<p>${data.conflicts.length} Layups differ significantly from current suppliers in the database.</p>`;
                conflictDetails.innerHTML = details;
                submitBtn.disabled = false;
            } else {
                conflictWarning.classList.add('hidden');
                submitBtn.disabled = false;
            }
        } catch (error) {
            alert('Error detecting conflicts: ' + error.message);
        }
    });

    viewDetails.addEventListener('click', (e) => {
        e.preventDefault();
        alert('Conflict details would be shown here');
    });
</script>
@endsection
