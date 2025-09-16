document.addEventListener('DOMContentLoaded', () => {


const lottieURL = "https://lottie.host/a65f38cd-1467-4284-b357-873a51cb33e0/0cOGIBY92T.lottie";
const preloadLottie = new Image();
preloadLottie.src = lottieURL;


function initBookmarkAnimations(container = document) {
    container.addEventListener("click", (e) => {
        const bookmark = e.target.closest(".bookmark");
        if (!bookmark) return;

        bookmark.outerHTML = `
            <dotlottie-wc
                src="${lottieURL}"
                speed="1"
                autoplay>
            </dotlottie-wc>
        `;
    });
}

// Initialize
initBookmarkAnimations();

    function initThreadSharing(container = document) {
    container.addEventListener("click", (e) => {
        const shareBtn = e.target.closest(".share-btn");
        if (!shareBtn) return;

        const threadId = shareBtn.dataset.shareId;
        const threadURL = `${window.location.origin}/thread/${threadId}`; // adjust URL format
alert(threadURL);
        // Modern way: use Web Share API if available
        if (navigator.share) {
            navigator.share({
                title: "Check out this thread!",
                url: threadURL
            }).catch(err => console.error("Share failed:", err));
        } else {
            // Fallback: copy to clipboard
            navigator.clipboard.writeText(threadURL).then(() => {
                alert("Thread link copied to clipboard!");
            }).catch(err => console.error("Clipboard copy failed:", err));
        }
    });
}

// Initialize
initThreadSharing();

    
});
