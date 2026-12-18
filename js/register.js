// Get the registration form
const registerForm = document.getElementById("register-form");

// Get all input fields
const username = document.getElementById("username");
const email = document.getElementById("email");
const password = document.getElementById("password");
const role = document.getElementById("role");
const registrationCode = document.getElementById("registration_code");

// Get all error message elements
const usernameError = document.getElementById("username-error");
const emailError = document.getElementById("email-error");
const passwordError = document.getElementById("password-error");
const roleError = document.getElementById("role-error");
const registrationCodeError = document.getElementById(
  "registration_code-error",
);

// Listen for form submission
registerForm.addEventListener("submit", function (event) {
  // Prevent the form from being submitted immediately
  event.preventDefault();

  // Clear previous error messages
  usernameError.textContent = "";
  emailError.textContent = "";
  passwordError.textContent = "";
  roleError.textContent = "";
  registrationCodeError.textContent = "";

  // Get the username and remove unnecessary spaces
  const usernameValue = username.value.trim();

  // Check whether the username is empty
  if (usernameValue === "") {
    usernameError.textContent = "Username is required.";
  }

  // Get the email and remove unnecessary spaces
  const emailValue = email.value.trim();

  // Check whether the email has a valid format
  if (!email.checkValidity()) {
    emailError.textContent = "Please enter a valid email address.";
  }

  // Get the password and remove unnecessary spaces
  const passwordValue = password.value.trim();

  // Check whether the password is empty
  if (passwordValue === "") {
    passwordError.textContent = "Password is required.";
  }

  // Get the role and remove unnecessary spaces
  const roleValue = role.value.trim();

  // Check whether the role is empty
  if (roleValue === "") {
    roleError.textContent = "Role is required.";
  }

  // Get the registration code and remove unnecessary spaces
  const registrationCodeValue = registrationCode.value.trim();

  // Check whether the registration code is empty
  if (registrationCodeValue === "") {
    registrationCodeError.textContent = "Registration code is required.";
  }
});
