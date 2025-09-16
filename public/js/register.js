document.addEventListener("DOMContentLoaded", async function () {
  const form = document.getElementById("registerForm");

  // Fetch CSRF token from Laravel backend
  const response = await fetch("/csrf-token");
  const data = await response.json();
  const csrfToken = data.token;

  form.addEventListener("submit", function (e) {
    e.preventDefault();
const text = this.querySelector(".btn-text");
  const loader = this.querySelector(".btn-loader");
const textcnt = this.querySelector(".btn");
const texterr = this.querySelector(".error");
const lenerr = this.querySelector(".min-len");
let emailInput = form.email;
let passinput= form.password;
  text.textContent = "Creating...";
  text.style.opacity="0.4";
  loader.style.display = "inline-block";
textcnt.style.backgroundColor = "#634999";

if (texterr.style.display =="block")
{
texterr.style.display="none";
emailInput.classList.remove("input-error");

}
if (lenerr.style.display =="block")
{
texterr.style.display="none";
emailInput.classList.remove("input-error");
passinput.classList.remove("input-error");
lenerr.style.display="none";
}
  // Simulate form submission
 /* setTimeout(() => {
    text.textContent = "Created";
    loader.style.display = "none";
  }, 3000);
  */
    let name1 = form.name1.value;
    let name2 = form.name2.value;
    let name = name1.concat(" ", name2); // ✅ was `cancat`, should be `concat`
    let password = form.password.value;

// Count how many digits (0–9) are in the password
const digitCount = (password.match(/\d/g) || []).length;

//console.log("Number of digits in password:", digitCount);



    const formData = {
      name1: name1,
      name2:name2,
      email: form.email.value,
      password: form.password.value,
    };
    
    fetch("/register", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "Accept": "application/json",
        "X-CSRF-TOKEN": csrfToken,
      },
      body: JSON.stringify(formData),
    })
      .then(async (res) => {
        const data = await res.json();

        if (!res.ok) {
          // Handle validation errors
          if (res.status === 422 && data.messages && data.messages.email) {
           // alert("Error: " + data.messages.email[0]); // shows: The email has already been taken.
            texterr.textContent = "Email already in Use";
            texterr.style.display="block";
            emailInput.classList.add("input-error");
          }
           else if (digitCount < 6) {
            lenerr.textContent = "password must be more than 6 digits";
            lenerr.style.display="block";
            loader.style.display = "none";
            text.style.opacity="1";
            passinput.classList.add("input-error");
}else {
            //alert("Registration failed.");
            texterr.textContent = "Something Went Wrong";
            texterr.style.display="block";
            loader.style.display = "none";
            text.style.opacity="1";
          }
          throw new Error(JSON.stringify(data));
        }

        text.textContent = "Registered Successfully";
        loader.style.display = "none";
        text.style.opacity="1";
        console.log(data);
      })
      .catch((err) => {
        //alert("Registration failed.");
        text.textContent = "Try Again";
        loader.style.display = "none";
        text.style.opacity="1";
        console.error(err);
      });
  });
});
