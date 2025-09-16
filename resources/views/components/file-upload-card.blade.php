<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Upload UI</title>
    <!-- Importing a font from Google Fonts to match the design -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        /* --- Basic Reset and Setup --- */
        :root {
            --background-color: #f0f2f5;
            --card-background: #ffffff;
            --primary-text: #1c1e21;
            --secondary-text: #606770;
            --border-color: #e4e6eb;
            --dashed-border-color: #d0d5dd;
            --blue-accent: #4b89e8;
            --green-accent: #34c759;
            --excel-green: #1d6f42;
            --word-blue: #2b579a;
            --ppt-red: #d24726;
            --font-family: 'Poppins', sans-serif;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-family);
            background-color: var(--background-color);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 1rem;
            color: var(--primary-text);
        }

        /* --- Main Uploader Card --- */
        .uploader-card {
            background-color: var(--card-background);
            border-radius: 20px;
            padding: 20px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.07);
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        /* --- Card Header --- */
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-icons {
            display: flex;
            gap: 16px;
        }

        .header-icons svg, .more-options svg {
            width: 20px;
            height: 20px;
            color: var(--secondary-text);
            cursor: pointer;
        }

        /* --- Main Content Area --- */
        .card-content {


            text-align: center;
        }

        .card-content h1 {
            font-size: 24px;
            font-weight: 600;
            color: var(--primary-text);
        }

        .card-content p {
            font-size: 16px;
            color: var(--secondary-text);
            margin-top: 4px;
        }

        /* --- Drag and Drop Area --- */
        .drag-area {

            margin-top: 24px;
            border: 2px dashed var(--dashed-border-color);
            border-radius: 16px;
            padding: 32px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }
        
        .drag-area:hover {
            background-color: #f7f8fa;
        }

        .drag-area-icon {
            width: 64px;
            height: 64px;
            background-color: #e7f0fe;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }
        
        .drag-area-icon svg {
            width: 32px;
            height: 32px;
            color: var(--blue-accent);
        }

        .drag-area-icon::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            background-color: var(--card-background);
            border-radius: 50%;
            border: 3px solid #e7f0fe;
            bottom: 5px;
            right: 0px;
        }

        .drag-area-text {
            margin-top: 16px;
            font-size: 16px;
            font-weight: 500;
        }

        .drag-area-text span {
            color: var(--blue-accent);
            font-weight: 600;
        }

        .file-size-limit {
            margin-top: 8px;
            font-size: 12px;
            color: var(--secondary-text);
        }

        /* --- File List --- */
        .file-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
max-height: 200px;
overflow-y: auto;
        }

        .file-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            border: 1px solid var(--border-color);
            border-radius: 12px;
        }

        .file-icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-shrink: 0;
        }

        .file-icon svg {
            width: 20px;
            height: 20px;
            color: white;
        }

        .file-icon.excel { background-color: var(--excel-green); }
        .file-icon.word { background-color: var(--word-blue); }
        .file-icon.powerpoint { background-color: var(--ppt-red); }

        .file-details {
            flex-grow: 1;
            min-width: 0; /* Prevents text overflow issues */
        }

        .file-name {
            font-size: 14px;
            font-weight: 500;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .file-info {
            font-size: 12px;
            color: var(--secondary-text);
        }
        
        .file-info .status-done {
            color: var(--green-accent);
            font-weight: 500;
        }

        .progress-bar {
            width: 100%;
            height: 4px;
            background-color: #e9ecef;
            border-radius: 2px;
            margin-top: 6px;
            overflow: hidden;
        }

        .progress {
            height: 100%;
            background-color: var(--green-accent);
            border-radius: 2px;
        }
        
        .file-item[data-status="uploading"] .progress {
            background-color: var(--blue-accent);
        }

        .file-status {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-left: auto;
            padding-left: 16px;
        }

        .status-percent {
            font-size: 14px;
            font-weight: 500;
            color: var(--secondary-text);
        }

        .status-icon svg {
            width: 19px;
            height: 19px;
           margin-top:5px;
        }
        
        .status-icon .spinner {
            animation: spin 1.5s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .remove-file {
            background: none;
            border: none;
            cursor: pointer;
            color: var(--secondary-text);
            padding: 4px;
        }
        
        .remove-file svg {
            width: 16px;
            height: 16px;
        }
    </style>
</head>
<body>

    <div class="uploader-card">
        <!-- Card Header -->
        <header class="card-header">
            <div class="header-icons">
                <!-- Minimize Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M5 11V13H19V11H5Z"></path></svg>
                <!-- Expand Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M5 5H9V7H7V9H5V5ZM15 5H19V9H17V7H15V5ZM5 15H7V17H9V19H5V15ZM17 15H19V19H15V17H17V15Z"></path></svg>
            </div>
            <div class="more-options">
                <!-- More Options Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M5 10C3.9 10 3 10.9 3 12C3 13.1 3.9 14 5 14C6.1 14 7 13.1 7 12C7 10.9 6.1 10 5 10ZM19 10C17.9 10 17 10.9 17 12C17 13.1 17.9 14 19 14C20.1 14 21 13.1 21 12C21 10.9 20.1 10 19 10ZM12 10C10.9 10 10 10.9 10 12C10 13.1 10.9 14 12 14C13.1 14 14 13.1 14 12C14 10.9 13.1 10 12 10Z"></path></svg>
            </div>
        </header>

        <!-- Main Content -->
        <main class="card-content">
            <h1>Upload your files</h1>
            <p>to attach to a project</p>

            <!-- Drag & Drop Area -->
            <div class="drag-area">
                <div class="drag-area-icon">
                    <!-- Folder Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M4 6C4 4.89543 4.89543 4 6 4H10.4142C10.9478 4 11.4609 4.21071 11.8284 4.57843L13.4216 6.17157C13.7893 6.5391 14.3022 6.75 14.8358 6.75H18C19.1046 6.75 20 7.64543 20 8.75V18C20 19.1046 19.1046 20 18 20H6C4.89543 20 4 19.1046 4 18V6Z"></path></svg>
                </div>
                <p class="drag-area-text">Drag & drop your files here or <span>choose file</span></p>
                <p class="file-size-limit">50 MB max file size</p>
            </div>
        </main>

        <!-- File List -->
        <section class="file-list">
            <!-- File 1: Done -->
            <div class="file-item" data-status="done">
                <div class="file-icon excel">
                    <!-- Excel Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M14 18L16.29 15.71L18.59 18L20 16.59L17.71 14.29L20 12L18.59 10.59L16.29 12.88L14 10.59L12.59 12L14.88 14.29L12.59 16.59L14 18ZM6 2C4.9 2 4 2.9 4 4V20C4 21.1 4.9 22 6 22H12V20H6V4H13V9H18V12H20V8L14 2H6Z"></path></svg>
                </div>
                <div class="file-details">
                    <p class="file-name">Summary table.xls</p>
                    <p class="file-info">358 KB - <span class="status-done">Done</span></p>
                    <div class="progress-bar">
                        <div class="progress" style="width: 100%;"></div>
                    </div>
                </div>
                <div class="file-status">
                    <span class="status-percent">100%</span>
                    <div class="status-icon">
                        <!-- Checkmark Icon -->
                        <svg style="color: #34c759" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path fill-rule="evenodd" d="M12 2C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2ZM16.707 9.293a1 1 0 0 0-1.414-1.414L11 12.172l-1.793-1.793a1 1 0 0 0-1.414 1.414l2.5 2.5a1 1 0 0 0 1.414 0l5-5Z" clip-rule="evenodd"></path></svg>
                    </div>
                    <button class="remove-file" aria-label="Remove file">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M12 10.586l4.95-4.95 1.414 1.414-4.95 4.95 4.95 4.95-1.414 1.414-4.95-4.95-4.95 4.95-1.414-1.414 4.95-4.95-4.95-4.95L7.05 5.636z"></path></svg>
                    </button>
                </div>
            </div>

            <!-- File 2: Uploading -->
            <div class="file-item" data-status="uploading">
                <div class="file-icon word">
                    <!-- Word Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M20 8L14 2H6C4.9 2 4 2.9 4 4V20C4 21.1 4.9 22 6 22H18C19.1 22 20 21.1 20 20V8ZM12.1 18H10.5L9 13.2L7.5 18H5.9L3.8 12H5.5L6.8 16.3L8.2 12H9.8L11.2 16.3L12.5 12H14.2L12.1 18ZM18.5 15H16.9V18H15.3V15H13.7V13.4H18.5V15Z"></path></svg>
                </div>
                <div class="file-details">
                    <p class="file-name">Document.docx</p>
                    <p class="file-info">356 KB / 1.2 MB</p>
                    <div class="progress-bar">
                        <div class="progress" style="width: 28%;"></div>
                    </div>
                </div>
                <div class="file-status">
                    <span class="status-percent">28%</span>
                    <div class="status-icon">
                        <!-- Spinner Icon -->
                        <svg class="spinner" style="color: #4b89e8" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3a9 9 0 1 0 9 9"></path></svg>
                    </div>
                    <button class="remove-file" aria-label="Remove file">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M12 10.586l4.95-4.95 1.414 1.414-4.95 4.95 4.95 4.95-1.414 1.414-4.95-4.95-4.95 4.95-1.414-1.414 4.95-4.95-4.95-4.95L7.05 5.636z"></path></svg>
                    </button>
                </div>
            </div>
            


        </section>
    </div>

    <script>
        // This script adds functionality to the 'remove' buttons.
        document.addEventListener('DOMContentLoaded', () => {
            const removeButtons = document.querySelectorAll('.remove-file');
            
            removeButtons.forEach(button => {
                button.addEventListener('click', (event) => {
                    // Find the parent .file-item and remove it from the DOM
                    const fileItem = event.currentTarget.closest('.file-item');
                    if (fileItem) {
                        fileItem.remove();
                    }
                });
            });
        });
    </script>

</body>
</html>