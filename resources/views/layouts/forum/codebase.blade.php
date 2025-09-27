<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>CodeBase</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/styles/default.min.css">
  <!-- Highlight.js Library -->
  <link href="{{ asset('css/app.css') }}" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Inter', sans-serif;
      background-color: #f8fafc; /* bg-slate-50 */
      color: #334155; /* text-slate-800 */
      overflow-x: hidden; /* Prevent horizontal scroll */
    }
    .code-editor-container {
      font-family: 'JetBrains Mono', monospace;
      line-height: 1.6;
    }

    #line-numbers {
      font-size: 14px;
      padding-right: 16px;
      text-align: right;
      color: #9ca3af;
      user-select: none;
      border-right: 1px solid #e5e7eb;
      white-space: pre;
      overflow: hidden;
      background-color: #f8fafc; /* bg-slate-50 */
    }

    #code-editor {
      font-size: 14px;
      outline: none;
      white-space: pre-wrap;
      word-wrap: break-word;
      line-height: 1.6;
      min-height: 200px;
      padding: 1rem; /* p-4 */
      padding-top: 0.75rem; /* pt-3 */
    }

    /* Custom scrollbar to match original UI */
    ::-webkit-scrollbar { width: 8px; height: 8px; }
    ::-webkit-scrollbar-track { background: #f1f5f9; }
    ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

    .btn-custom {
      background-color: rgba(59, 130, 246, 0.1); /* blue-500/10 */
      color: #2563eb; /* blue-600 */
    }

    /* --- Styles for the Modal --- */

    /* The semi-transparent backdrop */
    #modal-overlay {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: rgba(15, 23, 42, 0.5); /* slate-900 with 50% opacity */
      z-index: 1000;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 1rem;
      /* Animation for showing/hiding */
      opacity: 0;
      visibility: hidden;
      transition: opacity 0.3s ease, visibility 0.3s ease;
    }

    /* Show the modal overlay */
    #modal-overlay.show {
      opacity: 1;
      visibility: visible;
    }

    /* The modal card itself */
    #popup-container {
      background-color: white;
      border-radius: 0.75rem; /* rounded-xl */
      box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
      width: 100%;
      max-width: 26rem; /* max-w-md, slightly larger for padding */
      /* Animation for pop effect */
      transform: scale(0.95);
      transition: transform 0.3s ease;
    }

    /* Animate the card when the modal is shown */
    #modal-overlay.show #popup-container {
      transform: scale(1);
    }

    /* Utility styles for the popup content */
    .text-gray-900 { color: #111827; }
    .text-gray-500 { color: #6b7280; }
    .text-green-500 { color: #22c55e; }
    .text-red-500 { color: #ef4444; }
    .text-danger { color: #dc3545; }
    .text-gray-200 { color: #e5e7eb; }
    .fill-blue-600 { fill: #2563eb; }
    .animate-spin {
      animation: spin 1s linear infinite;
    }
    @keyframes spin {
      from { transform: rotate(0deg); }
      to { transform: rotate(360deg); }
    }
  </style>
</head>
<body class="bg-slate-50 text-slate-800">

  <div class="container-fluid py-4">
    <div class="card mx-auto" style="max-width: 900px;">
      <!-- Toolbar -->
      <div class="card-header d-flex justify-content-between align-items-center bg-white p-2 border-bottom">
        <div class="d-flex align-items-center gap-2"></div>
        <div class="px-4 py-1 rounded-md fw-medium text-secondary">CodeBase</div>
        <button id="upload-button" class="btn btn-custom rounded-3">⇪</button>
      </div>

      <!-- Editor -->
      <div class="d-flex code-editor-container">
        <div id="line-numbers" class="p-4 pt-3 bg-light">1</div>
        <div id="code-editor" class="p-4 pt-3 flex-grow-1 overflow-auto" contenteditable="true" spellcheck="false"></div>
      </div>
    </div>
  </div>

  <!-- Modal Overlay -->
  <div id="modal-overlay">
    <!-- Pop-up Card -->
    <div id="popup-container">
        <div class="p-4 position-relative">
            <button id="close-popup-button" type="button" class="btn-close position-absolute top-0 end-0 m-3" aria-label="Close"></button>
            <h2 class="mb-3 fs-6 fw-semibold text-gray-900">Uploading your code:</h2>

            <!-- Progress List -->
            <ul id="progress-list" class="list-unstyled space-y-2 text-gray-500">
                <!-- Step 1: Line Check -->
                <li id="step-line-check" class="d-flex align-items-center mt-2">
                  <span class="icon-container me-2" style="width: 1rem; height: 1rem;"></span>
                  <span class="text-container"></span>
                </li>
                <!-- Step 2: Analyze Code -->
                <li id="step-analyze" class="d-flex align-items-center mt-2" style="display: none;">
                   <span class="icon-container me-2" style="width: 1rem; height: 1rem;"></span>
                   <span class="text-container"></span>
                </li>
                <!-- Step 3: Upload -->
                <li id="step-upload" class="d-flex align-items-center mt-2" style="display: none;">
                   <span class="icon-container me-2" style="width: 1rem; height: 1rem;"></span>
                   <span class="text-container"></span>
                </li>
            </ul>

            <!-- Error Message -->
            <div id="modal-error-message" class="mt-3 text-danger fw-medium" style="display: none;"></div>
        </div>
    </div>
  </div>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/highlight.min.js"></script>
    <script>
    const userId = @json(Auth::id());
</script>

<script>
// --- Editor Logic ---
const codeEditor = document.getElementById('code-editor');
const lineNumbers = document.getElementById('line-numbers');
let extension;

function htmlToLines(html) {
  if (!html) return [''];
  // Simplified conversion from contenteditable innerHTML to text lines
  let text = html.replace(/<div><br><\/div>/gi, '\n')
                 .replace(/<\/div>|<\/p>/gi, '\n')
                 .replace(/<div[^>]*>|<p[^>]*>/gi, '')
                 .replace(/<br\s*\/?>/gi, '\n');
  const tempEl = document.createElement('div');
  tempEl.innerHTML = text;
  return (tempEl.textContent || tempEl.innerText || "").split('\n');
}

function updateLineNumbers() {
  const lines = htmlToLines(codeEditor.innerHTML);
  const lineCount = lines.length > 0 ? lines.length : 1;
  lineNumbers.innerHTML = Array.from({ length: lineCount }, (_, i) => i + 1).join('<br>');
  lineNumbers.scrollTop = codeEditor.scrollTop;
}

function highlightCode(editorContent) {
  const result = hljs.highlightAuto(editorContent);
  // Store detected language
  extension = result.language;
}

codeEditor.addEventListener('input', updateLineNumbers);
codeEditor.addEventListener('scroll', () => { lineNumbers.scrollTop = codeEditor.scrollTop; });
codeEditor.addEventListener('keydown', (e) => {
  if (e.key === 'Tab') {
    e.preventDefault();
    document.execCommand('insertText', false, '    ');
  }
  setTimeout(updateLineNumbers, 0);
});
codeEditor.addEventListener('paste', () => { setTimeout(updateLineNumbers, 0); });

// Initial state
codeEditor.innerHTML = '<div><br></div>';
updateLineNumbers();

// --- Modal Logic ---
const uploadButton = document.getElementById('upload-button');
const modalOverlay = document.getElementById('modal-overlay');
const closePopupButton = document.getElementById('close-popup-button');
const modalErrorMessage = document.getElementById('modal-error-message');

// Define SVG icons for reuse
const svgs = {
    spinner: `
        <div role="status" class="d-flex align-items-center">
            <svg aria-hidden="true" class="animate-spin text-gray-200 fill-blue-600" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg" style="width: 1rem; height: 1rem;">
                <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="currentColor"/>
                <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentFill"/>
            </svg>
        </div>`,
    tick: `
        <svg class="text-green-500 flex-shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20" style="width: 1rem; height: 1rem;">
            <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z"/>
        </svg>`,
    cross: `
         <svg class="text-red-500 flex-shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20" style="width: 1rem; height: 1rem;">
             <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16zM8.28 7.22a.75.75 0 0 0-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 1 0 1.06 1.06L10 11.06l1.72 1.72a.75.75 0 1 0 1.06-1.06L11.06 10l1.72-1.72a.75.75 0 0 0-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd" />
        </svg>`
};

const stepLineCheck = document.getElementById('step-line-check');
const stepAnalyze = document.getElementById('step-analyze');
const stepUpload = document.getElementById('step-upload');

function setStepState(stepElement, icon, text) {
    stepElement.querySelector('.icon-container').innerHTML = icon;
    stepElement.querySelector('.text-container').textContent = text;
}

function resetModalState() {
    modalErrorMessage.style.display = 'none';
    modalErrorMessage.textContent = '';
    
    // Set initial state for step 1, hide others
    setStepState(stepLineCheck, svgs.spinner, 'Checking line count...');
    stepLineCheck.style.display = 'flex';
    stepAnalyze.style.display = 'none';
    stepUpload.style.display = 'none';
}

function showModal() {
  resetModalState();
  modalOverlay.classList.add('show');
}

function hideModal() {
  modalOverlay.classList.remove('show');
}

uploadButton.addEventListener('click', startUploadProcess);
closePopupButton.addEventListener('click', hideModal);

modalOverlay.addEventListener('click', (event) => {
  if (event.target === modalOverlay) hideModal();
});
document.addEventListener('keydown', (event) => {
  if (event.key === 'Escape' && modalOverlay.classList.contains('show')) hideModal();
});

// The main upload sequence
async function startUploadProcess() {
    showModal();
    const editorContent = document.getElementById('code-editor').innerText;
    
    // --- Step 1: Check Line Count ---
    await new Promise(r => setTimeout(r, 500)); // simulate work
    
    // Make sure to count even if there is no trailing newline
    const lineCount = (editorContent.trim() === '') ? 0 : editorContent.split('\n').length;

    if (lineCount > 50) {
        setStepState(stepLineCheck, svgs.cross, `Error: Code exceeds 50 lines (found ${lineCount}).`);
        modalErrorMessage.textContent = 'Please reduce the code length and try again.';
        modalErrorMessage.style.display = 'block';
        return; // Stop the process
    }
    setStepState(stepLineCheck, svgs.tick, `Line count is OK (${lineCount} lines).`);

    // --- Step 2: Analyze Code ---
    stepAnalyze.style.display = 'flex';
    setStepState(stepAnalyze, svgs.spinner, 'Analyzing code...');
    await new Promise(r => setTimeout(r, 1000)); // simulate analysis
    highlightCode(editorContent); 
    setStepState(stepAnalyze, svgs.tick, 'Code analysis complete.');

    // --- Step 3: Upload File ---
    stepUpload.style.display = 'flex';
    setStepState(stepUpload, svgs.spinner, 'Uploading file...');
    await new Promise(r => setTimeout(r, 500)); 
    
    const blob = new Blob([editorContent], { type: 'text/plain' });
    const file = new File([blob], 'code.txt', { type: 'text/plain' });
    
    const formData = new FormData();
    formData.append('file', file);
    formData.append('thread_id', null);
    formData.append('file_type', 3);

    try {
        const response = await fetch('/upload', {
            method: 'POST',
            body: formData,
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
        });

        if (!response.ok) {
            throw new Error(`Server responded with status: ${response.status}`);
        }
if (response.status >= 200 && response.status < 300) {
        const data = await response.json();
        console.log('Upload successful:', data);
        setStepState(stepUpload, svgs.tick, 'Upload successful!');

        await new Promise(r => setTimeout(r, 1000)); // Show final tick
        
        // As requested, go back to the previous page
        window.history.back();
        }

    } catch (error) {
        console.error('Upload failed:', error);
        setStepState(stepUpload, svgs.cross, 'Upload failed.');
        modalErrorMessage.textContent = 'An error occurred during upload. Please try again.';
        modalErrorMessage.style.display = 'block';
    }
}


async function loadCode(threadId, userId, file_type) {
    try {
        const res = await fetch(`/cache/files`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ threadId, userId, file_type })
        });

        if (!res.ok) throw new Error(`HTTP error! status: ${res.status}`);

        const data = await res.json(); // use 'res', not 'response'
        const editor = document.getElementById('code-editor');

        if (data.code) {
            editor.innerText = data.code;
        } else {
            editor.innerText = "";
        }

        updateLineNumbers(); // Update line numbers after loading code
    } catch (error) {
        console.error("Error loading code:", error);
    }
}




// Example usage:
loadCode(null, userId, 3);
</script>
<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>

