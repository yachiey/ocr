<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Receipt OCR</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 min-h-screen flex items-center justify-center font-sans antialiased selection:bg-indigo-500 selection:text-white">

    <div class="w-full max-w-4xl px-6 py-12">
        
        <!-- Header -->
        <div class="text-center mb-10">
            <h1 class="text-4xl font-extrabold tracking-tight text-gray-900 sm:text-5xl md:text-6xl mb-4">
                <span class="block xl:inline">Receipt to</span>
                <span class="block text-indigo-600 xl:inline">Digital Data</span>
            </h1>
            <p class="mt-3 max-w-md mx-auto text-base text-gray-500 sm:text-lg md:mt-5 md:text-xl md:max-w-3xl">
                Upload your receipt image and let our AI extract the details instantly. Simple, fast, and secure.
            </p>
        </div>

        <!-- Upload Card -->
        <div id="upload-card" class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100 relative">
            <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500"></div>
            
            <div class="p-8 sm:p-12">
                <div 
                    id="drop-zone"
                    class="border-3 border-dashed border-gray-300 rounded-2xl p-12 text-center hover:border-indigo-500 hover:bg-gray-50 transition-all duration-300 cursor-pointer group flex flex-col items-center justify-center min-h-[300px]"
                >
                    <input type="file" id="file-upload" class="hidden" accept="image/*" />
                    
                    <div id="upload-prompt" class="flex flex-col items-center transition-opacity duration-300">
                        <div class="w-20 h-20 bg-indigo-50 rounded-full flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                           <svg class="w-10 h-10 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Upload a Receipt</h3>
                        <p class="text-gray-500 mb-6 max-w-xs">Drag and drop your image here, or click to browse files</p>
                        <button class="px-8 py-3 bg-indigo-600 text-white font-medium rounded-xl shadow-lg shadow-indigo-200 hover:bg-indigo-700 hover:shadow-indigo-300 transition-all duration-200 transform hover:-translate-y-0.5">
                            Select File
                        </button>
                    </div>

                    <div id="image-preview-container" class="hidden w-full flex-col items-center">
                        <img id="image-preview" src="#" alt="Receipt Preview" class="max-h-[400px] rounded-lg shadow-md object-contain mb-6" />
                        <div class="flex gap-4">
                            <button id="remove-file-btn" class="px-6 py-2.5 bg-white text-gray-700 border border-gray-300 font-medium rounded-lg hover:bg-gray-50 transition-colors">
                                Remove
                            </button>
                            <button id="process-file-btn" class="px-6 py-2.5 bg-indigo-600 text-white font-medium rounded-lg shadow-md hover:bg-indigo-700 transition-colors">
                                Process Receipt
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Results Section -->
        <div id="results-container" class="w-full max-w-4xl pb-12 hidden">
            <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100">
                <div class="p-8 sm:p-12">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                        <svg class="w-8 h-8 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Extraction Results
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Key Details -->
                        <div class="space-y-6">
                            <div class="bg-gray-50 p-6 rounded-2xl border border-gray-100">
                                <p class="text-sm text-gray-500 mb-1">Store Name</p>
                                <p id="res-store" class="text-lg font-semibold text-gray-900">Loading...</p>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="bg-gray-50 p-6 rounded-2xl border border-gray-100">
                                    <p class="text-sm text-gray-500 mb-1">Date</p>
                                    <p id="res-date" class="text-lg font-semibold text-gray-900">Loading...</p>
                                </div>
                                <div class="bg-gray-50 p-6 rounded-2xl border border-gray-100">
                                    <p class="text-sm text-gray-500 mb-1">Total</p>
                                    <p id="res-total" class="text-lg font-semibold text-indigo-600">Loading...</p>
                                </div>
                            </div>
                        </div>

                        <!-- Items List -->
                        <div class="bg-gray-50 p-6 rounded-2xl border border-gray-100 h-full">
                             <p class="text-sm text-gray-500 mb-4">Items</p>
                             <ul id="res-items" class="space-y-3 max-h-[250px] overflow-y-auto pr-2 custom-scrollbar">
                                <!-- Items will be injected here -->
                             </ul>
                        </div>
                    </div>

                    <!-- Full Text Section -->
                    <div class="mt-8 bg-gray-50 p-6 rounded-2xl border border-gray-100">
                        <p class="text-sm text-gray-500 mb-2">Full Extracted Text</p>
                        <div id="res-full-text" class="text-gray-700 text-sm whitespace-pre-wrap font-mono bg-white p-4 rounded-xl border border-gray-200 max-h-[300px] overflow-y-auto">
                            Loading...
                        </div>
                    </div>

                    <div class="mt-8 pt-6 border-t border-gray-100">
                        <details class="group">
                            <summary class="flex justify-between items-center font-medium cursor-pointer list-none text-gray-500 hover:text-gray-900">
                                <span>View Raw Response</span>
                                <span class="transition group-open:rotate-180">
                                    <svg fill="none" height="24" shape-rendering="geometricPrecision" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" viewBox="0 0 24 24" width="24"><path d="M6 9l6 6 6-6"></path></svg>
                                </span>
                            </summary>
                            <div class="text-gray-500 mt-3 group-open:animate-fadeIn">
                                 <pre id="res-raw" class="bg-gray-800 text-gray-100 p-4 rounded-xl overflow-x-auto text-sm"></pre>
                            </div>
                        </details>
                    </div>
                    
                    <button id="reset-btn" class="mt-8 w-full py-3 bg-gray-100 text-gray-700 font-medium rounded-xl hover:bg-gray-200 transition-colors">
                        Scan Another Receipt
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <p class="text-center text-gray-400 text-sm mt-12 pb-6">
            &copy; {{ date('Y') }} Receipt OCR. All rights reserved.
        </p>

    </div>

    <script>
        const dropZone = document.getElementById('drop-zone');
        const fileInput = document.getElementById('file-upload');
        const uploadPrompt = document.getElementById('upload-prompt');
        const imagePreviewContainer = document.getElementById('image-preview-container');
        const imagePreview = document.getElementById('image-preview');
        const removeFileBtn = document.getElementById('remove-file-btn');
        const processFileBtn = document.getElementById('process-file-btn');
        const resultsContainer = document.getElementById('results-container');
        const uploadCard = document.getElementById('upload-card');
        const resetBtn = document.getElementById('reset-btn');

        // Click to upload
        dropZone.addEventListener('click', (e) => {
            if(e.target !== removeFileBtn && e.target !== processFileBtn && !imagePreviewContainer.contains(e.target)) {
                 fileInput.click();
            }
        });

        // Drag and drop events
        dropZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropZone.classList.add('border-indigo-500', 'bg-indigo-50');
        });

        dropZone.addEventListener('dragleave', () => {
             dropZone.classList.remove('border-indigo-500', 'bg-indigo-50');
        });

        dropZone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropZone.classList.remove('border-indigo-500', 'bg-indigo-50');
            const files = e.dataTransfer.files;
            if (files.length) {
                handleFile(files[0]);
            }
        });

        // File input change
        fileInput.addEventListener('change', () => {
            if (fileInput.files.length) {
                handleFile(fileInput.files[0]);
            }
        });

        function handleFile(file) {
            if (!file.type.startsWith('image/')) {
                alert('Please upload an image file.');
                return;
            }

            const reader = new FileReader();
            reader.onload = (e) => {
                imagePreview.src = e.target.result;
                uploadPrompt.classList.add('hidden');
                imagePreviewContainer.classList.remove('hidden');
                imagePreviewContainer.classList.add('flex');
            };
            reader.readAsDataURL(file);
        }

        removeFileBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            resetUI();
        });

        function resetUI() {
            fileInput.value = '';
            imagePreview.src = '#';
            imagePreviewContainer.classList.add('hidden');
            imagePreviewContainer.classList.remove('flex');
            uploadPrompt.classList.remove('hidden');
            resultsContainer.classList.add('hidden');
            uploadCard.classList.remove('hidden'); 
        }

        resetBtn.addEventListener('click', () => {
            resetUI();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        processFileBtn.addEventListener('click', async (e) => {
            e.stopPropagation();
            
            if (!fileInput.files.length) return;

            const file = fileInput.files[0];
            const formData = new FormData();
            formData.append('image', file);

            // Loading state
            const originalBtnText = processFileBtn.innerText;
            processFileBtn.innerText = 'Processing...';
            processFileBtn.disabled = true;
            processFileBtn.classList.add('opacity-75', 'cursor-not-allowed');

            try {
                const response = await fetch('/ocr/extract', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.error || 'Failed to process image');
                }

                displayResults(data);

            } catch (error) {
                alert('Error: ' + error.message);
                console.error(error);
            } finally {
                processFileBtn.innerText = originalBtnText;
                processFileBtn.disabled = false;
                processFileBtn.classList.remove('opacity-75', 'cursor-not-allowed');
            }
        });

        function displayResults(data) {
            const parsed = data.parsed;
            
            document.getElementById('res-store').innerText = parsed?.store_name || 'N/A';
            document.getElementById('res-date').innerText = parsed?.date || 'N/A';
            document.getElementById('res-total').innerText = parsed?.total_amount ? '$' + parsed.total_amount : 'N/A';
            
            // Display Full Text
            document.getElementById('res-full-text').innerText = parsed?.full_text || 'No text extracted';

            document.getElementById('res-raw').innerText = JSON.stringify(parsed || data, null, 2);

            const itemsList = document.getElementById('res-items');
            itemsList.innerHTML = '';

            if (parsed?.items && Array.isArray(parsed.items)) {
                parsed.items.forEach(item => {
                    const li = document.createElement('li');
                    li.className = 'flex justify-between items-center text-sm border-b border-gray-200 pb-2 last:border-0 last:pb-0';
                    li.innerHTML = `
                        <span class="text-gray-700 font-medium truncate w-2/3">${item.name || 'Unknown Item'}</span>
                        <span class="text-gray-900 font-semibold">${item.price ? '$' + item.price : '-'}</span>
                    `;
                    itemsList.appendChild(li);
                });
            } else {
                 itemsList.innerHTML = '<li class="text-gray-400 text-sm italic">No items detected</li>';
            }

            // Hide upload card and show results
            uploadCard.classList.add('hidden');
            resultsContainer.classList.remove('hidden');
        }
    </script>
</body>
</html>
