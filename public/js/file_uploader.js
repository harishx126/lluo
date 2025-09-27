document.addEventListener('DOMContentLoaded', () => {const dragArea = document.querySelector('.drag-area');
    const browseBtn = document.querySelector('#browseBtn');
     
    const fileInput = document.querySelector('#fileInput');
    const fileListSection = document.querySelector('.file-list');
     const mediaListSection = document.querySelector('.media-list');
    const fileItemTemplate = document.querySelector('#fileItemTemplate');
     const threadId = window.winthreadId;
     const userId = window.userId;
       const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
       
        
           const removeButtons = document.querySelectorAll('.remove-file');
                        const addAttachmentBtn = document.getElementById('attachfiles');
    const addMediaBtn = document.getElementById('attachmedias');
    const attachmentCard = document.getElementById('attachmentCard');
    const mediaCard = document.getElementById('mediaCard');
    const removecardmedia = document.getElementById('remove-card-media-btn-xyz');
    const cardxsvgdelete=document.getElementById('cardx-svg-delete');
    const removecardfiles = document.getElementById('remove-card-file-btn-xyz');
      const postModalOverlay = document.getElementById('post-modal-overlay');
            removeButtons.forEach(button => {
                button.addEventListener('click', (event) => {
                    // Find the parent .file-item and remove it from the DOM
                    const fileItem = event.currentTarget.closest('.file-item');
                    if (fileItem) {
                        fileItem.remove();
                    }
                });
            });
        let uploadQueue = [];
    let isUploading = false;

    // --- Utility Functions ---
    const formatBytes = (bytes, decimals = 2) => {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const dm = decimals < 0 ? 0 : decimals;
        const sizes = ['Bytes', 'KB', 'MB', 'GB', 'TB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
    };

    // --- Event Listeners ---
    browseBtn.addEventListener('click', () => fileInput.click());
    fileInput.addEventListener('change', (e) => handleFiles(e.target.files));

    // Drag and Drop Events
    dragArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        dragArea.classList.add('active');
    });

    dragArea.addEventListener('dragleave', () => {
        dragArea.classList.remove('active');
    });

    dragArea.addEventListener('drop', (e) => {
        e.preventDefault();
        dragArea.classList.remove('active');
        handleFiles(e.dataTransfer.files);
    });

    // --- Core Functions ---
    function handleFiles(files) {
        if (!files.length) return;
        // Add all selected files to the queue
        [...files].forEach(file => uploadQueue.push(file));
        // Start processing the queue if not already started
        processQueue();
    }

    function processQueue() {
        // If an upload is already in progress, or queue is empty, do nothing
        if (isUploading || uploadQueue.length === 0) {
            return;
        }
        
        isUploading = true;
        const fileToUpload = uploadQueue.shift(); // Get the next file from the queue
        uploadFile(fileToUpload);
    }
let fileType; // keep it global if you need it elsewhere

function setupFileLoader(id, type) {
    const el = document.getElementById(id);
    if (!el) return;

    el.addEventListener('click', () => {
        fileType = type; // ✅ always update
        loadFiles(threadId, userId, fileType);
        

        // Show the modal / attachment UI
        postModalOverlay?.classList.remove('active');
        document.getElementById('attachment').style.display = 'flex';

        // --- Update file size limit text ---
        const fileSizeTextEl = document.querySelector('.file-size-limit');
        if (fileSizeTextEl) {
            if (fileType === 1) {
                fileSizeTextEl.textContent = '30 MB max file size';
            } else if (fileType === 2) {
                fileSizeTextEl.textContent = '3 GB max file size';
            }
        }
    });
}

// Attach all in one place
[
    { id: 'attachmentCard', type: 2 },
    { id: 'mediaCard', type: 1 },
    { id: 'attachfiles', type: 2 },
    { id: 'attachmedias', type: 1 }
].forEach(({ id, type }) => setupFileLoader(id, type));



        document.getElementById('Close-Attachment-Div').addEventListener('click', function() {
        fileListSection.innerHTML = ""; 
        filesLenfunc();
        document.getElementById('attachment').style.display = 'none';
        postModalOverlay.classList.add('active');
        });
        
        
        function fileIcons(iconDiv, extension ) {

        
        if (['apk', 'apks'].includes(extension)) {
                            
                iconDiv.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="100" height="100" viewBox="0 0 24 24">
    <path d="M 7.5 1 C 7.372 1 7.2439844 1.0489844 7.1464844 1.1464844 C 6.9514844 1.3414844 6.9514844 1.6585156 7.1464844 1.8535156 L 8.4570312 3.1640625 C 6.9691108 4.2559188 6 6.0127547 6 8 L 18 8 C 18 6.0127547 17.030889 4.2559188 15.542969 3.1640625 L 16.853516 1.8535156 C 17.048516 1.6575156 17.048516 1.3424844 16.853516 1.1464844 C 16.658516 0.95148437 16.341484 0.95148438 16.146484 1.1464844 L 14.664062 2.6289062 C 13.860616 2.2295595 12.95819 2 12 2 C 11.04181 2 10.139384 2.2295595 9.3359375 2.6289062 L 7.8535156 1.1464844 C 7.7560156 1.0489844 7.628 1 7.5 1 z M 9 5 L 10 5 L 10 6 L 9 6 L 9 5 z M 14 5 L 15 5 L 15 6 L 14 6 L 14 5 z M 4 9 C 3.448 9 3 9.448 3 10 L 3 16 C 3 16.552 3.448 17 4 17 C 4.552 17 5 16.552 5 16 L 5 10 C 5 9.448 4.552 9 4 9 z M 6 9 L 6 17 C 6 17.552 6.448 18 7 18 L 8 18 L 8 21.5 C 8 22.328 8.672 23 9.5 23 C 10.328 23 11 22.328 11 21.5 L 11 18 L 13 18 L 13 21.5 C 13 22.328 13.672 23 14.5 23 C 15.328 23 16 22.328 16 21.5 L 16 18 L 17 18 C 17.552 18 18 17.552 18 17 L 18 9 L 6 9 z M 20 9 C 19.448 9 19 9.448 19 10 L 19 16 C 19 16.552 19.448 17 20 17 C 20.552 17 21 16.552 21 16 L 21 10 C 21 9.448 20.552 9 20 9 z"></path>
</svg>`;
        } else if (['zip', '7z'].includes(extension)) {
            iconDiv.innerHTML = `<svg fill="#000000" version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" 
	 width="800px" height="800px" viewBox="0 0 550.801 550.801"
	 xml:space="preserve">
<g>
	<g>
		<path d="M475.095,131.992c-0.032-2.526-0.833-5.021-2.568-6.993L366.324,3.694c-0.021-0.034-0.053-0.045-0.084-0.076
			c-0.633-0.707-1.36-1.29-2.141-1.804c-0.232-0.15-0.465-0.285-0.707-0.422c-0.686-0.366-1.393-0.67-2.131-0.892
			c-0.2-0.058-0.379-0.14-0.58-0.192C359.87,0.114,359.047,0,358.203,0H97.2C85.292,0,75.6,9.693,75.6,21.601v507.6
			c0,11.913,9.692,21.601,21.6,21.601H453.6c11.918,0,21.601-9.688,21.601-21.601V133.202
			C475.2,132.796,475.137,132.398,475.095,131.992z M243.599,523.494H141.75v-15.936l62.398-89.797v-0.785h-56.565v-24.484h95.051
			v17.106l-61.038,88.636v0.771h62.002V523.494z M292.021,523.494h-29.744V392.492h29.744V523.494z M399.705,463.44
			c-10.104,9.524-25.069,13.796-42.566,13.796c-3.893,0-7.383-0.19-10.104-0.58v46.849h-29.352V394.242
			c9.134-1.561,21.958-2.721,40.036-2.721c18.277,0,31.292,3.491,40.046,10.494c8.354,6.607,13.996,17.486,13.996,30.322
			C411.761,445.163,407.479,456.053,399.705,463.44z M97.2,366.752V21.601h129.167v-3.396h32.756v3.396h88.28v110.515
			c0,5.961,4.831,10.8,10.8,10.8H453.6l0.011,223.836H97.2z"/>
		<path d="M359.279,413.87c-6.033,0-10.114,0.586-12.245,1.171v38.676c2.521,0.585,5.632,0.785,9.914,0.785
			c15.736,0,25.46-7.979,25.46-21.378C382.408,421.063,374.045,413.87,359.279,413.87z"/>
		<rect x="259.124" y="39.918" width="32.756" height="13.516"/>
		<rect x="226.368" y="21.601" width="32.756" height="10.125"/>
		<rect x="226.368" y="60.146" width="32.756" height="13.516"/>
		<rect x="259.124" y="82.274" width="32.756" height="13.518"/>
		<rect x="259.124" y="124.983" width="32.756" height="13.516"/>
		<rect x="226.368" y="103.275" width="32.756" height="13.516"/>
		<path d="M259.124,149.537c-23.193,0-34.225,18.792-34.225,41.99l-7.765,70.348c0,23.198,18.792,42.003,41.984,42.003
			c23.19,0,41.974-18.805,41.974-42.003l-7.741-70.348C293.361,168.334,282.318,149.537,259.124,149.537z M273.04,285.431h-27.799
			v-58.728h27.799V285.431z"/>
	</g>
</g>
</svg>`;
        } 
        else if (['jpg', 'jpeg','png','webp'].includes(extension)) {
        iconDiv.innerHTML = `<svg fill="#000000" height="200px" width="200px" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 368 368" xml:space="preserve" stroke="#000000" stroke-width="7.728"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round" stroke="#CCCCCC" stroke-width="0.736"></g><g id="SVGRepo_iconCarrier"> <g> <g> <g> <path d="M328,32H40C18,32,0,50,0,72v224c0,22,18,40,40,40h288c22,0,40-18,40-40V72C368,50,350,32,328,32z M352,185.6l-38-38 c-6.4-6.4-16-6.4-22.4,0L200,238.8l-0.4-0.4L153.2,192c-6-6-16.4-6-22.4,0l-39.2,39.2c-3.2,3.2-3.2,8,0,11.2 c3.2,3.2,8,3.2,11.2,0l39.2-39.2l46.4,46.4l0.4,0.4l-32.4,32.4c-3.2,3.2-3.2,8,0,11.2c1.6,1.6,3.6,2.4,5.6,2.4s4-0.8,5.6-2.4 l135.2-134.8l47.6,47.6c0.4,0.4,1.2,0.8,1.6,1.2V296c0,13.2-10.8,24-24,24H40c-13.2,0-24-10.8-24-24V72c0-13.2,10.8-24,24-24h288 c13.2,0,24,10.8,24,24V185.6z"></path> <path d="M72.4,250.4l-8,8c-3.2,3.2-3.2,8,0,11.2C66,271.2,68,272,70,272s4-0.8,5.6-2.4l8-8c3.2-3.2,3.2-8,0-11.2 C80.4,247.2,75.6,247.2,72.4,250.4z"></path> <path d="M88,80c-22,0-40,18-40,40s18,40,40,40s40-18,40-40S110,80,88,80z M88,144c-13.2,0-24-10.8-24-24s10.8-24,24-24 s24,10.8,24,24S101.2,144,88,144z"></path> </g> </g> </g> </g></svg>`;
        }
        else if (['mp4', 'webm','mkv','wmv'].includes(extension)) {
        iconDiv.innerHTML = `<svg fill="#000000" height="200px" width="200px" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 368 368" xml:space="preserve" stroke="#000000" stroke-width="7.728"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round" stroke="#CCCCCC" stroke-width="0.736"></g><g id="SVGRepo_iconCarrier"> <g> <g> <g> <path d="M328,32H40C18,32,0,50,0,72v224c0,22,18,40,40,40h288c22,0,40-18,40-40V72C368,50,350,32,328,32z M352,185.6l-38-38 c-6.4-6.4-16-6.4-22.4,0L200,238.8l-0.4-0.4L153.2,192c-6-6-16.4-6-22.4,0l-39.2,39.2c-3.2,3.2-3.2,8,0,11.2 c3.2,3.2,8,3.2,11.2,0l39.2-39.2l46.4,46.4l0.4,0.4l-32.4,32.4c-3.2,3.2-3.2,8,0,11.2c1.6,1.6,3.6,2.4,5.6,2.4s4-0.8,5.6-2.4 l135.2-134.8l47.6,47.6c0.4,0.4,1.2,0.8,1.6,1.2V296c0,13.2-10.8,24-24,24H40c-13.2,0-24-10.8-24-24V72c0-13.2,10.8-24,24-24h288 c13.2,0,24,10.8,24,24V185.6z"></path> <path d="M72.4,250.4l-8,8c-3.2,3.2-3.2,8,0,11.2C66,271.2,68,272,70,272s4-0.8,5.6-2.4l8-8c3.2-3.2,3.2-8,0-11.2 C80.4,247.2,75.6,247.2,72.4,250.4z"></path> <path d="M88,80c-22,0-40,18-40,40s18,40,40,40s40-18,40-40S110,80,88,80z M88,144c-13.2,0-24-10.8-24-24s10.8-24,24-24 s24,10.8,24,24S101.2,144,88,144z"></path> </g> </g> </g> </g></svg>`;
        }
        else {
        iconDiv.innerHTML = `<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M19 9V17.8C19 18.9201 19 19.4802 18.782 19.908C18.5903 20.2843 18.2843 20.5903 17.908 20.782C17.4802 21 16.9201 21 15.8 21H8.2C7.07989 21 6.51984 21 6.09202 20.782C5.71569 20.5903 5.40973 20.2843 5.21799 19.908C5 19.4802 5 18.9201 5 17.8V6.2C5 5.07989 5 4.51984 5.21799 4.09202C5.40973 3.71569 5.71569 3.40973 6.09202 3.21799C6.51984 3 7.0799 3 8.2 3H13M19 9L13 3M19 9H14C13.4477 9 13 8.55228 13 8V3" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g></svg>`;
        }
        }
// Function to fetch files JSON

async function fetchFiles(threadId, userId, file_type) {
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

        const files = await res.json(); // directly parse JSON
        console.log("Document names:", files);

        return files;
    } catch (e) {
        console.error("Failed to fetch or parse JSON:", e);
        return [];
    }
}

async function filesLenfunc() {
    const types = [
        { type: 2, cardId: "attachmentCard", label: "Attachment" },
        { type: 1, cardId: "mediaCard", label: "Medias" }
    ];

    const uploadContainer = document.querySelector('.upload-container-xyz');
    let hasFiles = false;

    for (const { type, cardId, label } of types) {
        const files = await fetchFiles(threadId, userId, type);
        const card = document.getElementById(cardId);

        if (files.length > 0) {
            hasFiles = true;
            card.classList.add('show');
            card.querySelector("span").textContent = `${label}• ${files.length}`;
        } else {
            card.classList.remove('show');
        }
    }

    // Show container only if at least one type has files
    uploadContainer.classList.toggle('hidden', !hasFiles);
}

filesLenfunc();

// Function to render files from variable
function renderFiles(files, threadId, userId, file_type) {
  if (file_type == 3) {
  toggleCardx(true);
  
    return; // exit function early
  }
  
    fileListSection.innerHTML = ""; // Clear existing list

    files.forEach((file, index) => {
        const fileItem = fileItemTemplate.content.cloneNode(true).querySelector('.file-item');
        const fileId = `file-${index}`;
        fileItem.id = fileId;

        fileItem.querySelector('.file-name').textContent = file.name;
        fileItem.querySelector('.file-info').textContent = `${file.size} - `;

        fileListSection.appendChild(fileItem);
        feather.replace();

        const iconDiv = fileItem.querySelector('.file-icon');
        const extension = file.name.split('.').pop().toLowerCase();
        fileIcons(iconDiv, extension);

        fileItem.dataset.status = 'done';
        fileItem.querySelector('.status-percent').textContent = ``;
        fileItem.querySelector('.progress-bar').style.display = 'none';

        const fileInfoSpan = fileItem.querySelector('.file-info span') || document.createElement('span');
        fileInfoSpan.textContent = 'Done';
        fileInfoSpan.className = 'status-done';

        const statusIconDiv = fileItem.querySelector('.status-icon');
        if (statusIconDiv) {
            statusIconDiv.innerHTML = `
                <svg style="color: #34c759" xmlns="http://www.w3.org/2000/svg"  
                viewBox="0 0 24 24" fill="currentColor">
                <path fill-rule="evenodd"  
                d="M12 2C6.477 2 2 6.477 2 12s4.477  
                10 10 10 10-4.477 10-10S17.523 2 12 2ZM16.707  
                9.293a1 1 0 0 0-1.414-1.414L11 12.172l-1.793-1.793a1  
                1 0 0 0-1.414 1.414l2.5 2.5a1 1 0 0 0 1.414  
                0l5-5Z" clip-rule="evenodd"></path>
                </svg>`;
        }

        const deleteCacheFile = fileItem.querySelector('.remove-file');
        deleteCacheFile.dataset.threadId = threadId;
        deleteCacheFile.dataset.userId = userId;
        deleteCacheFile.dataset.fileIndex = index;

        deleteCacheFile.addEventListener('click', function () {
            fileItem.remove();
            deleteFile(
                this.dataset.threadId,
                this.dataset.userId,
                this.dataset.fileIndex,
                file_type
            );
        });

        fileItem.querySelector('.file-info').appendChild(fileInfoSpan);
    });
    
}

// Combined loader function (uses both above)
async function loadFiles(threadId, userId, file_type) {
  const files = await fetchFiles(threadId, userId, file_type);

  if (files.code || files.length > 0) {
    // Run only if files exist and not empty
    renderFiles(files, threadId, userId, file_type);
  }
}


loadFiles(threadId, userId, 3);

function deleteFile(threadId=null, userId, index=null, file_type) {
    let url = `/cache/files/${file_type}/${threadId}/${userId}`;
    if (index !== null) {
        url += `/${index}`;
    }

    fetch(url, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        }
    })
    
    .then(res => res.json())
    
    .then(data => {
        console.log(data.message);
        loadFiles(threadId, userId, file_type);
    })
    .catch(err => console.error('Error deleting file:', err));
}


    function uploadFile(file) {

        // 1. Create the UI element from the template
        const fileItem = fileItemTemplate.content.cloneNode(true).querySelector('.file-item');
        const fileId = `file-${Date.now()}-${Math.random().toString(36).substr(2, 9)}`;
        fileItem.id = fileId;

        // Populate UI with file details
        fileItem.querySelector('.file-name').textContent = file.name;
        fileItem.querySelector('.file-info').textContent = `0 KB / ${formatBytes(file.size)}`;
        
        // Add specific file-type class for styling if needed
        const extension = file.name.split('.').pop().toLowerCase();
        const iconDiv = fileItem.querySelector('.file-icon');
        fileIcons(iconDiv,extension);
 // Add more else-if for other file types (pdf, jpg, etc.)
        
        fileListSection.appendChild(fileItem);
        feather.replace(); // Re-initialize icons for the new element

        // 2. Prepare FormData and XMLHttpRequest
        const formData = new FormData();
        
        formData.append('file', file);
        formData.append('thread_id', threadId); // add thread_id here
        formData.append('file_type', fileType);
        

        const xhr = new XMLHttpRequest();

        // 3. Set up event listeners for the upload
        xhr.upload.addEventListener('progress', (e) => {
            if (e.lengthComputable) {
                const percentComplete = Math.round((e.loaded / e.total) * 100);
                const ui = document.getElementById(fileId);
                if (ui) {
                    ui.querySelector('.progress').style.width = `${percentComplete}%`;
                    ui.querySelector('.status-percent').textContent = `${percentComplete}%`;
                    ui.querySelector('.file-info').textContent = `${formatBytes(e.loaded)} / ${formatBytes(e.total)}`;
                }
            }
        });
        
        xhr.addEventListener('load', () => {
            const ui = document.getElementById(fileId);
            if (!ui) return;

            if (xhr.status >= 200 && xhr.status < 300) {
                // SUCCESS
                ui.dataset.status = 'done';
                ui.querySelector('.status-percent').textContent = ``;
                ui.querySelector('.progress-bar').style.display='none';
                
                const fileInfoSpan = ui.querySelector('.file-info span') || document.createElement('span');
                fileInfoSpan.textContent = 'Done';
                fileInfoSpan.className = 'status-done';
                ui.querySelector('.file-info').innerHTML = `${formatBytes(file.size)} - `;
                ui.querySelector('.file-info').appendChild(fileInfoSpan);
                
                // Replace spinner with checkmark
                const statusIconDiv = ui.querySelector('.status-icon');
                statusIconDiv.innerHTML = `<svg style="color: #34c759" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path fill-rule="evenodd" d="M12 2C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2ZM16.707 9.293a1 1 0 0 0-1.414-1.414L11 12.172l-1.793-1.793a1 1 0 0 0-1.414 1.414l2.5 2.5a1 1 0 0 0 1.414 0l5-5Z" clip-rule="evenodd"></path></svg>`;
            } else {
                // ERROR
                ui.dataset.status = 'error';
                const fileInfoSpan = ui.querySelector('.file-info span') || document.createElement('span');
                fileInfoSpan.textContent = ` Failed`;
                fileInfoSpan.className = 'status-error'; // You'll need to style this class
                ui.querySelector('.file-info').innerHTML = `${formatBytes(file.size)} - `;
                ui.querySelector('.file-info').appendChild(fileInfoSpan);
                ui.querySelector('.progress').style.backgroundColor = '#ff3b30'; // Red background for error
                ui.querySelector('.progress-bar').style.display='none';
                const statusIconDiv = ui.querySelector('.status-icon');
                ui.querySelector('.status-percent').textContent = ``;
                statusIconDiv.innerHTML = ` <i data-feather="alert-circle" style="color:#ff3b30;"></i>`;

                
                feather.replace(); 
            }
            
            // Mark upload as finished and process the next file
            finishUploadAndContinue();
        });

        xhr.addEventListener('error', () => {
             const ui = document.getElementById(fileId);
             if (ui) {
                ui.dataset.status = 'error';
                ui.querySelector('.file-info').textContent = 'Network Error';
                ui.querySelector('.progress-bar').style.backgroundColor = '#ff3b30';
             }
             finishUploadAndContinue();
        });
        
        // Setup cancellation
        fileItem.querySelector('.remove-file').addEventListener('click', () => {
            xhr.abort(); // Abort the request
            fileItem.remove(); // Remove UI element
            // If this was the file being uploaded, we can start the next one
            if (ui.dataset.status === 'uploading') {
                 finishUploadAndContinue();
            }
        });


        // 4. Send the request
xhr.open('POST', uploadUrl, true);
xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);

        xhr.setRequestHeader('Accept', 'application/json'); // Expect a JSON response
        xhr.send(formData);
        
    }
    
    function finishUploadAndContinue() {
        isUploading = false;
        processQueue(); // Try to process the next
        }
        
        
        

    // Show cards
    addAttachmentBtn.addEventListener('click', () => {
        attachmentCard.classList.add('show');
    });
    addMediaBtn.addEventListener('click', () => {
        mediaCard.classList.add('show');
    });

    // Card clicks (open attachments UI)

    cardxsvgdelete.addEventListener('click', (e) => {
        e.stopPropagation();
        toggleCardx(false);
        
        deleteFile(threadId, userId, null, 3);
    });
    
    // Remove buttons
    removecardmedia.addEventListener('click', (e) => {
        e.stopPropagation();
        mediaCard.classList.remove('show');
        deleteFile(threadId, userId, null, 1);
    });

    removecardfiles.addEventListener('click', (e) => {
        e.stopPropagation();
        attachmentCard.classList.remove('show');
        deleteFile(threadId, userId, null, 2);
    });

 });