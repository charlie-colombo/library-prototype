/** Validates login form fields before submission. */
// Get the login form
const loginForm = document.getElementById("login-form");

// Get all input fields
const email = document.getElementById("email");
const password = document.getElementById("password");

// Get all error message elements
const emailError = document.getElementById("email-error");
const passwordError = document.getElementById("password-error");

// Listen for form submission
loginForm.addEventListener("submit", function (event) {
  let isValid = true;

  // Clear previous error messages
  emailError.textContent = "";
  passwordError.textContent = "";

  // Remove unnecessary spaces from the email
  email.value = email.value.trim();

  // Check whether the email is empty
  if (email.value === "") {
    emailError.textContent = "Email is required.";
    isValid = false;
  }

  // Check whether the email has a valid format
  else if (!email.checkValidity()) {
    emailError.textContent = "Please enter a valid email address.";
    isValid = false;
  }

  // Get the password value
  const passwordValue = password.value;

  // Check whether the password is empty or contains only spaces
  if (passwordValue.trim() === "") {
    passwordError.textContent = "Password is required.";
    isValid = false;
  }

  // Prevent submission if validation fails
  if (!isValid) {
    event.preventDefault();
  }
});
