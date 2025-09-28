document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("login-form");
    const texterr = form.querySelector(".error");

    form.addEventListener("submit", async function (e) {
        e.preventDefault();

        // Clear old errors
        texterr.style.display = "none";
        document.querySelectorAll("input").forEach(input => input.classList.remove("input-error"));

        const email = form.email.value;
        const password = form.password.value;
        const remember = form.remember.checked;
        const lastUrl = localStorage.getItem('last_url') || null;

        // Get CSRF token from meta tag (or endpoint)
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        const formData = { email, password, remember, last_url: lastUrl };

        try {
        document.getElementById('login-spinner').classList.remove('hidden');
            const res = await fetch("/login", {
                method: "POST",
                credentials: "same-origin", // include cookies
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": csrfToken
                },
                body: JSON.stringify(formData)
            });

            const data = await res.json();

            if (!res.ok) throw data;
document.getElementById('login-spinner').classList.add('hidden');
            // Redirect if backend provides a redirect URL
            if (data.redirect) {
                window.location.href = data.redirect;
            } else {
                console.log("No redirect URL sent by backend", data);
            }

        } catch (err) {
        document.getElementById('login-spinner').classList.add('hidden');
            if (err.errors) {
                texterr.textContent = "Invalid Email-id or Password";
                texterr.style.display = "block";
            } else {
                alert("Login failed. Please try again.");
            }
            console.error(err);
        }
    });
});
