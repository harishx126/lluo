        document.addEventListener('DOMContentLoaded', function() {
           Object.entries(window.slidesDataAttachments).forEach(([threadId, files]) => {
        console.log("Thread:", threadId, "Attachment:", files);
            
            

/*const files = [
                { name: 'Project-Brief-2024.pdf', size: 1258291, url: '#' },
                { name: 'Marketing-Assets.zip', size: 15728640, url: '#' },
                { name: 'Website-Mockups-Final.fig', size: 5242880, url: '#' },
                { name: 'Competitor-Analysis.xlsx', size: 819200, url: '#' },
                { name: 'Meeting-Notes-Sept-1.docx', size: 45056, url: '#' },
                { name: 'Brand-Guidelines-v2.pdf', size: 3145728, url: '#' },
                { name: 'User-Flow-Diagrams.svg', size: 122880, url: '#' },
                { name: 'Development-Roadmap-Q4.pptx', size: 2097152, url: '#' },
                { name: 'Server-Deployment-Config.yml', size: 15360, url: '#' },                { name: 'Server-Deployment-Config.yml', size: 15360, url: '#' },
                { name: 'Server-Deployment-Config.yml', size: 15360, url: '#' },
                { name: 'Server-Deployment-Config.yml', size: 15360, url: '#' },
                { name: 'Server-Deployment-Config.yml', size: 15360, url: '#' },
                { name: 'Server-Deployment-Config.yml', size: 15360, url: '#' }

            ];
            */
            if(files.length){
            const downloadContainer = document.getElementById(`download-${threadId}-Container`);
            const fileListElement = document.getElementById(`file-${threadId}-List`);
            const fileCountElement = document.getElementById(`file-${threadId}-Count`);
            const headerElement = document.getElementById(`container-${threadId}-Header`);
alert(threadId);
            // --- 1. Update the file count ---
            if (fileCountElement) {
                fileCountElement.textContent = `Attachments • ${files.length} `;
            }

            // --- 2. Format file size utility ---
            function formatFileSize(bytes) {
                if (bytes === 0) return '0 Bytes';
                const k = 1024;
                const sizes = ['Bytes', 'KB', 'MB', 'GB', 'TB'];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return parseFloat((bytes / Math.pow(k, i)).toFixed(1)) + ' ' + sizes[i];
            }
            
            // --- 3. Populate the file list ---
            if (headerElement){
            files.forEach(file => {
                const listItem = document.createElement('li');
                listItem.className = 'file-item-attachment';
                
                listItem.innerHTML = `
                    <div class="file-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m.75 12l3 3m0 0l3-3m-3 3v-6m-1.5-9H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                        </svg>              
                    </div>
                    <div class="file-details">
                        <h3 class="file-name">${file.title}</h3>
                        <span class="file-size">${file.size}</span>
                    </div>
                    <a href="${file.src}" download="${file.title}" class="download-button" aria-label="Download ${file.title}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                        </svg>
                    </a>
                `;
                
                fileListElement.appendChild(listItem);
            });
            }

            // --- 4. Add click listener to the header to toggle the list ---
            headerElement.addEventListener('click', () => {
                // Toggle classes for animation
                downloadContainer.classList.toggle('is-open');
                fileListElement.classList.toggle('visible');

                // Update aria-expanded attribute for accessibility
                const isExpanded = headerElement.getAttribute('aria-expanded') === 'true';
                headerElement.setAttribute('aria-expanded', !isExpanded);
            });
            
            }
            
        });
        });