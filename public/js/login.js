document.addEventListener("DOMContentLoaded", async function () {
  const form = document.getElementById("login-form");

  // Get CSRF token from backend
  const res = await fetch("/csrf-token");
  const data = await res.json();
  const csrfToken = data.token;

  form.addEventListener("submit", function (e) {
    e.preventDefault();

    // Clear old errors
    document.querySelectorAll(".error-message").forEach(el => el.style.display = "none");
    document.querySelectorAll("input").forEach(input => input.classList.remove("input-error"));
const texterr = this.querySelector(".error");
    const email = form.email.value;
    const password = form.password.value;
const remember = form.remember.checked; // ✅ true/false
const lastUrl = localStorage.getItem('last_url') || null;
 // 👈 current page before login

    const formData = { email, password, remember, last_url: lastUrl};
texterr.style.display="none";
    fetch("/login", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "Accept": "application/json",
        "X-CSRF-TOKEN": csrfToken
      },
      body: JSON.stringify(formData)
    })
    .then(res => {
      if (!res.ok) return res.json().then(err => { throw err; });
      return res.json();
    })
    .then(data => {
      window.location.href = data.redirect;
      
      //alert("Login successful!");
      texterr.style.display="none";
      console.log(data);
      // Redirect or handle session here
    })
    .catch(err => {
      if (err.errors) {
        if (err.errors.email) {
        texterr.textContent = "Invalid Email-id or Password";
        texterr.style.display="block";
        //form.email.classList.add("input-error");
          
        }
        if (err.errors.password) {
        texterr.textContent = "Invalid Email-id or Password";
   texterr.style.display="block";
        }
      } else {
        alert("Login failed. Please try again.");
      }
      console.error(err);
    });
  });
});
