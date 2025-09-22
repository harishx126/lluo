    document.addEventListener('DOMContentLoaded', () => {
        // --- DOM Elements ---
        const codeBlock = document.getElementById('code-block');
        const languageName = document.getElementById('language-name');
        const copyButton = document.getElementById('copy-button');
        const copyText = document.getElementById('copy-text');
        const editButton = document.getElementById('edit-button');
        const contextMenu = document.getElementById('context-menu');
        const replaceModal = document.getElementById('replace-modal');

        // --- Theme Toggling Elements and Icons ---
        const themeToggleButton = document.getElementById('theme-toggle-button');
        const docHtml = document.documentElement;
        const hljsDarkTheme = document.getElementById('hljs-dark-theme');
        const hljsLightTheme = document.getElementById('hljs-light-theme');
        const sunIcon = `<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-sun"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>`;
        const moonIcon = `<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-moon"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>`;

        // --- State ---
        let isEditMode = false;
        let selectedText = '';

        // --- Functions ---
        const clearSearchHighlights = () => codeBlock.querySelectorAll('mark').forEach(mark => mark.outerHTML = mark.innerHTML);

        const highlightAndUpdate = () => {
            clearSearchHighlights();
            const codeText = codeBlock.innerText;
            if (codeText.trim() === '') {
                languageName.textContent = 'Text';
                codeBlock.className = '';
                return;
            }
            const result = hljs.highlightAuto(codeText);
            codeBlock.innerHTML = result.value;
            languageName.textContent = result.language || 'text';
        };
        
        const toggleEditMode = () => {
            isEditMode = !isEditMode;
            codeBlock.setAttribute('contenteditable', isEditMode);
            
            if (isEditMode) {
                editButton.classList.add('rce-btn-primary-k8l3');
                editButton.classList.remove('rce-btn-outline-i7j4');
                editButton.title = 'Finish Editing';
                codeBlock.focus();
                codeBlock.addEventListener('mouseup', handleSelection);
                codeBlock.addEventListener('touchend', handleSelection);
            } else {
                editButton.classList.remove('rce-btn-primary-k8l3');
                editButton.classList.add('rce-btn-outline-i7j4');
                editButton.title = 'Edit Code';
                hideContextMenu();
                highlightAndUpdate(); 
                codeBlock.removeEventListener('mouseup', handleSelection);
                codeBlock.removeEventListener('touchend', handleSelection);
            }
        };

        const showContextMenu = (x, y) => {
            contextMenu.style.left = `${x}px`;
            contextMenu.style.top = `${y}px`;
            contextMenu.classList.add('rce-is-active-s3t8');
        };

        const hideContextMenu = () => contextMenu.classList.remove('rce-is-active-s3t8');

        const handleSelection = (e) => {
             const selection = window.getSelection();
             selectedText = selection.toString().trim();
             
             if (selectedText.length > 0) {
                 const rect = selection.getRangeAt(0).getBoundingClientRect();
                 showContextMenu(rect.left + window.scrollX, rect.bottom + window.scrollY + 5);
             } else {
                 hideContextMenu();
             }
        };

        const setTheme = (theme) => {
            if (theme === 'light') {
                docHtml.setAttribute('data-theme', 'light');
                hljsDarkTheme.disabled = true;
                hljsLightTheme.disabled = false;
                themeToggleButton.innerHTML = moonIcon;
                themeToggleButton.title = 'Switch to Dark Mode';
            } else {
                docHtml.setAttribute('data-theme', 'dark');
                hljsDarkTheme.disabled = false;
                hljsLightTheme.disabled = true;
                themeToggleButton.innerHTML = sunIcon;
                themeToggleButton.title = 'Switch to Light Mode';
            }
            localStorage.setItem('theme', theme);
            highlightAndUpdate();
        };
        
        const showModal = () => replaceModal.classList.add('rce-is-active-s3t8');
        const hideModal = () => replaceModal.classList.remove('rce-is-active-s3t8');

        // --- Event Listeners ---
        editButton.addEventListener('click', toggleEditMode);
        document.addEventListener('click', (e) => {
            if (!contextMenu.contains(e.target) && !codeBlock.contains(e.target)) {
                hideContextMenu();
            }
        });
        
        document.getElementById('menu-copy').addEventListener('click', () => { document.execCommand('copy'); hideContextMenu(); });
        document.getElementById('menu-cut').addEventListener('click', () => { document.execCommand('cut'); hideContextMenu(); });
        document.getElementById('menu-paste').addEventListener('click', () => { navigator.clipboard.readText().then(text => document.execCommand('insertText', false, text)); hideContextMenu(); });

        document.getElementById('menu-search').addEventListener('click', () => {
            if (!selectedText) return;
            highlightAndUpdate();
            const searchTerm = selectedText.replace(/[-\/\\^$*+?.()|[\]{}]/g, '\\$&');
            codeBlock.innerHTML = codeBlock.innerHTML.replace(new RegExp(searchTerm, 'gi'), (match) => `<mark>${match}</mark>`);
            hideContextMenu();
        });
        
        document.getElementById('menu-replace-all').addEventListener('click', () => {
            if (!selectedText) return;
            document.getElementById('text-to-replace').textContent = selectedText;
            showModal();
            hideContextMenu();
        });

        document.getElementById('confirm-replace').addEventListener('click', () => {
            const originalText = document.getElementById('text-to-replace').textContent;
            const newText = document.getElementById('replacement-text').value;
            const regex = new RegExp(originalText.replace(/[-\/\\^$*+?.()|[\]{}]/g, '\\$&'), 'g');
            codeBlock.innerText = codeBlock.innerText.replace(regex, newText);
            highlightAndUpdate();
            hideModal();
            document.getElementById('replacement-text').value = '';
        });
        
        replaceModal.addEventListener('click', (e) => {
            if (e.target === replaceModal || e.target.closest('[data-dismiss="modal"]')) {
                hideModal();
            }
        });

        copyButton.addEventListener('click', () => {
            navigator.clipboard.writeText(codeBlock.innerText).then(() => {
                copyText.textContent = 'Copied!';
                setTimeout(() => { copyText.textContent = 'Copy'; }, 2000);
            });
        });

        themeToggleButton.addEventListener('click', () => {
            const currentTheme = docHtml.getAttribute('data-theme');
            setTheme(currentTheme === 'dark' ? 'light' : 'dark');
        });

        // --- Initialization ---
        const savedTheme = localStorage.getItem('theme');
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        const initialTheme = savedTheme || (prefersDark ? 'dark' : 'light');
        setTheme(initialTheme);
        
        highlightAndUpdate();
    });