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
          <h2 class="mb-3 fs-6 fw-semibold text-gray-900">Converting your image:</h2>
          <ul class="list-unstyled space-y-2 text-gray-500">
              <li class="d-flex align-items-center mt-2">
                  <svg class="me-2 text-green-500 flex-shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20" style="width: 1rem; height: 1rem;">
                      <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z"/>
                  </svg>
                  Upload your file to our website
              </li>
              <li class="d-flex align-items-center mt-2">
                  <svg class="me-2 text-green-500 flex-shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20" style="width: 1rem; height: 1rem;">
                      <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z"/>
                  </svg>
                  Choose your file format
              </li>
              <li class="d-flex align-items-center mt-2">
                  <div role="status" class="me-2 d-flex align-items-center">
                      <svg aria-hidden="true" class="animate-spin text-gray-200 fill-blue-600" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg" style="width: 1rem; height: 1rem;">
                          <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="currentColor"/>
                          <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentFill"/>
                      </svg>
                      <span class="visually-hidden">Loading...</span>
                  </div>
                  Preparing your file
              </li>
          </ul>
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
  let s = html.replace(/<div><br><\/div>/gi, '\n').replace(/<\/div>|<\/p>/gi, '\n').replace(/<div[^>]*>|<p[^>]*>/gi, '').replace(/<br\s*\/?>/gi, '\n').replace(/<\/?[^>]+(>|$)/g, '');
  const ta = document.createElement('textarea');
  ta.innerHTML = s;
  return ta.value.split('\n');
}

function updateLineNumbers() {
  const lines = htmlToLines(codeEditor.innerHTML);
  const lineCount = lines.length > 0 ? lines.length : 1;
  lineNumbers.innerHTML = Array.from({ length: lineCount }, (_, i) => i + 1).join('\n');
  lineNumbers.scrollTop = codeEditor.scrollTop;
}
    function highlightCode(editorContent) {
    
      const result = hljs.highlightAuto(editorContent);

      // Show detected language
       extension=result.language;

      // Highlight code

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

function showModal() {
  modalOverlay.classList.add('show');
}

function hideModal() {
  modalOverlay.classList.remove('show');
}

uploadButton.addEventListener('click', showModal);
closePopupButton.addEventListener('click', hideModal);

// Close the modal if the user clicks on the backdrop
modalOverlay.addEventListener('click', (event) => {
  if (event.target === modalOverlay) {
    hideModal();
  }
});

// Close the modal if the user presses the Escape key
document.addEventListener('keydown', (event) => {
  if (event.key === 'Escape' && modalOverlay.classList.contains('show')) {
    hideModal();
  }
});

uploadButton.addEventListener('click', async function() {
 
  alert("editorContent");
  const editorContent = document.getElementById('code-editor').innerText; 
  console.log(editorContent);
  // Convert to file
highlightCode(editorContent);


  const blob = new Blob([editorContent], { type: 'text/plain' });
  const file = new File([blob], 'code.txt', { type: 'text/plain' });
console.log(file);
  // Prepare form data
  const formData = new FormData();
  formData.append('file', file);
       formData.append('thread_id', null); // add thread_id here
        formData.append('file_type', 3);
  // Send request

  const response = await fetch('/upload', {
    method: 'POST',
    body: formData,
    headers: {
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
    }
  });

  const data = await response.json();
  toggleCardx(true, extension);
  console.log(data);
});
async function loadCode(threadId, userId, fileType) {
    try {
        const response = await fetch(`/cache/files/${threadId}/${userId}/${fileType}`);
        const data = await response.json();

        const editor = document.getElementById('code-editor');

        if (data.code) {
            editor.innerText = data.code; // ✅ fill with code
        } else {
            editor.innerText = ""; // or leave it empty if null
        }
    } catch (error) {
        console.error("Error loading code:", error);
    }
}

// Example usage:
loadCode(null,userId, 3);
</script>
      <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>


