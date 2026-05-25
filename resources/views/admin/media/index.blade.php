@extends('admin.layouts.app')

@section('title', 'Kelola Media')
@section('page-title', 'Media')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <p class="text-gray-600">Upload dan kelola gambar, dokumen untuk website</p>
    </div>
    <button onclick="document.getElementById('fileInput').click()" class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-3 rounded-lg font-medium transition-colors flex items-center">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
        </svg>
        Upload File
    </button>
</div>

<!-- Hidden file input -->
<input type="file" id="fileInput" multiple accept="image/*,application/pdf,.doc,.docx" style="display: none;" onchange="uploadFiles()">

<!-- Drag & Drop Upload Area -->
<div id="dropZone" class="mb-6 border-2 border-dashed border-gray-300 rounded-xl p-8 text-center bg-gray-50 hover:bg-gray-100 transition-colors cursor-pointer">
    <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
    </svg>
    <h3 class="text-lg font-medium text-gray-900 mb-2">Drag & Drop File di Sini</h3>
    <p class="text-gray-500 mb-4">atau klik untuk memilih file</p>
    <p class="text-sm text-gray-400">Mendukung: JPG, PNG, GIF, PDF, DOC, DOCX (Max: 10MB)</p>
</div>

<!-- Upload Progress -->
<div id="uploadProgress" class="hidden mb-6 bg-blue-50 border border-blue-200 text-blue-700 px-4 py-3 rounded-lg">
    <div class="flex items-center">
        <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        <span id="uploadText">Mengupload file...</span>
    </div>
    <div class="mt-2 bg-blue-200 rounded-full h-2">
        <div id="progressBar" class="bg-blue-600 h-2 rounded-full transition-all duration-300" style="width: 0%"></div>
    </div>
</div>

<!-- Filter and Search -->
<div class="mb-6 flex flex-col sm:flex-row gap-4">
    <div class="flex-1">
        <input type="text" id="searchInput" placeholder="Cari file..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500">
    </div>
    <select id="filterType" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500">
        <option value="">Semua File</option>
        <option value="image">Gambar</option>
        <option value="document">Dokumen</option>
    </select>
</div>

<!-- Media Grid -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4" id="mediaGrid">
        @forelse($images as $image)
        <div class="media-item group relative bg-gray-50 rounded-lg overflow-hidden hover:shadow-lg transition-all duration-300" data-name="{{ strtolower($image['name']) }}" data-type="{{ in_array(strtolower(pathinfo($image['name'], PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'webp']) ? 'image' : 'document' }}">
            @if(in_array(strtolower(pathinfo($image['name'], PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                <img src="{{ $image['path'] }}" alt="{{ $image['name'] }}" class="w-full h-32 object-cover cursor-pointer" onclick="previewImage('{{ $image['path'] }}', '{{ $image['name'] }}')">
            @else
                <div class="w-full h-32 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                    @php
                        $ext = strtolower(pathinfo($image['name'], PATHINFO_EXTENSION));
                    @endphp
                    @if($ext === 'pdf')
                        <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    @elseif(in_array($ext, ['doc', 'docx']))
                        <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    @else
                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    @endif
                </div>
            @endif
            
            <div class="p-3">
                <p class="text-xs text-gray-600 truncate font-medium" title="{{ $image['name'] }}">{{ $image['name'] }}</p>
                <p class="text-xs text-gray-400">{{ $image['year'] }}/{{ $image['month'] }}</p>
            </div>
            
            <!-- Action buttons -->
            <div class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity flex space-x-1">
                <button onclick="copyToClipboard('{{ $image['path'] }}')" class="bg-blue-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs hover:bg-blue-600" title="Copy URL">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                    </svg>
                </button>
                <button onclick="deleteFile('{{ $image['name'] }}')" class="bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs hover:bg-red-600" title="Hapus">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada media</h3>
            <p class="text-gray-500 mb-4">Mulai dengan mengupload gambar atau dokumen pertama.</p>
            <button onclick="document.getElementById('fileInput').click()" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg">
                Upload File Pertama
            </button>
        </div>
        @endforelse
    </div>
</div>

<!-- Image Preview Modal -->
<div id="imageModal" class="fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center z-50 hidden">
    <div class="max-w-4xl max-h-full p-4">
        <div class="bg-white rounded-lg overflow-hidden">
            <div class="flex justify-between items-center p-4 border-b">
                <h3 id="modalTitle" class="text-lg font-medium"></h3>
                <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div class="p-4">
                <img id="modalImage" src="" alt="" class="max-w-full max-h-96 mx-auto">
            </div>
        </div>
    </div>
</div>

<script>
// Drag and Drop functionality
const dropZone = document.getElementById('dropZone');
const fileInput = document.getElementById('fileInput');

dropZone.addEventListener('click', () => fileInput.click());

dropZone.addEventListener('dragover', (e) => {
    e.preventDefault();
    dropZone.classList.add('border-yellow-500', 'bg-yellow-50');
});

dropZone.addEventListener('dragleave', (e) => {
    e.preventDefault();
    dropZone.classList.remove('border-yellow-500', 'bg-yellow-50');
});

dropZone.addEventListener('drop', (e) => {
    e.preventDefault();
    dropZone.classList.remove('border-yellow-500', 'bg-yellow-50');
    
    const files = e.dataTransfer.files;
    if (files.length > 0) {
        fileInput.files = files;
        uploadFiles();
    }
});

// Upload files function
function uploadFiles() {
    const files = fileInput.files;
    
    if (files.length === 0) return;
    
    const formData = new FormData();
    for (let i = 0; i < files.length; i++) {
        formData.append('files[]', files[i]);
    }
    
    // Show progress
    const progressDiv = document.getElementById('uploadProgress');
    const progressBar = document.getElementById('progressBar');
    const uploadText = document.getElementById('uploadText');
    
    progressDiv.classList.remove('hidden');
    progressBar.style.width = '0%';
    uploadText.textContent = 'Mengupload file...';
    
    // Simulate progress
    let progress = 0;
    const progressInterval = setInterval(() => {
        progress += Math.random() * 30;
        if (progress > 90) progress = 90;
        progressBar.style.width = progress + '%';
    }, 200);
    
    fetch('{{ route("admin.media.upload") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        clearInterval(progressInterval);
        progressBar.style.width = '100%';
        uploadText.textContent = 'Upload selesai!';
        
        setTimeout(() => {
            progressDiv.classList.add('hidden');
            if (data.success) {
                location.reload(); // Reload to show new files
            } else {
                alert('Error: ' + data.message);
            }
        }, 1000);
    })
    .catch(error => {
        clearInterval(progressInterval);
        progressDiv.classList.add('hidden');
        alert('Error uploading files: ' + error.message);
    });
    
    // Reset file input
    fileInput.value = '';
}

// Delete file function
function deleteFile(filename) {
    if (!confirm('Yakin ingin menghapus file ini?')) return;
    
    fetch(`{{ route("admin.media.destroy", "") }}/${filename}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        alert('Error deleting file: ' + error.message);
    });
}

// Copy to clipboard function
function copyToClipboard(url) {
    const fullUrl = window.location.origin + url;
    navigator.clipboard.writeText(fullUrl).then(() => {
        // Show temporary success message
        const button = event.target.closest('button');
        const originalHTML = button.innerHTML;
        button.innerHTML = '<svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>';
        button.classList.remove('bg-blue-500', 'hover:bg-blue-600');
        button.classList.add('bg-green-500');
        
        setTimeout(() => {
            button.innerHTML = originalHTML;
            button.classList.remove('bg-green-500');
            button.classList.add('bg-blue-500', 'hover:bg-blue-600');
        }, 1000);
    });
}

// Preview image function
function previewImage(src, name) {
    document.getElementById('modalImage').src = src;
    document.getElementById('modalTitle').textContent = name;
    document.getElementById('imageModal').classList.remove('hidden');
}

// Close modal function
function closeModal() {
    document.getElementById('imageModal').classList.add('hidden');
}

// Search and filter functionality
document.getElementById('searchInput').addEventListener('input', filterMedia);
document.getElementById('filterType').addEventListener('change', filterMedia);

function filterMedia() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const filterType = document.getElementById('filterType').value;
    const mediaItems = document.querySelectorAll('.media-item');
    
    mediaItems.forEach(item => {
        const name = item.dataset.name;
        const type = item.dataset.type;
        
        const matchesSearch = name.includes(searchTerm);
        const matchesFilter = !filterType || type === filterType;
        
        if (matchesSearch && matchesFilter) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}

// Close modal when clicking outside
document.getElementById('imageModal').addEventListener('click', (e) => {
    if (e.target.id === 'imageModal') {
        closeModal();
    }
});
</script>
@endsection