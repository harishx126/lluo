


  function setupDeleteButtons() {
      const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
      
    document.querySelectorAll(".delete-button").forEach(button => {

        button.addEventListener("click", function (e) {
            e.preventDefault();

            let type = this.dataset.type; // "post" or "thread"
            let id = this.dataset.deleteid;

            let elementToRemove;
            let url;

            if (type === "thread") {
                alert("working thread");
                elementToRemove = document.querySelector(`article[data-thread-id="${id}"]`);
                url = `/threads/${id}`;
            } else if (type === "post") {
            alert("working post");
                elementToRemove = this.closest(".each-reply-card");
                url = `/posts/${id}`;
            }

            if (!elementToRemove || !url) return;

            fetch(url, {
                method: "DELETE",
                headers: {
                    "X-CSRF-TOKEN": csrfToken,
                    "Accept": "application/json",
                },
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    // Smooth fade out
                    elementToRemove.style.transition = "opacity 0.3s ease, transform 0.3s ease";
                    elementToRemove.style.opacity = "0";
                    elementToRemove.style.transform = "scale(0.95)";
                    setTimeout(() => elementToRemove.remove(), 300);
                }
            })
            .catch(err => console.error(err));
        });
    });
}
document.addEventListener("DOMContentLoaded", setupDeleteButtons);
