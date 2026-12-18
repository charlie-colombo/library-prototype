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
  let isValid = true;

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
    isValid = false;
  }

  // Get the email and remove unnecessary spaces
  email.value = email.value.trim();

  // Check whether the email has a valid format
  if (!email.checkValidity()) {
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

  // Check whether an account type has been selected
  if (role.value === "") {
    roleError.textContent = "Please select an account type.";
    isValid = false;
  }

  // Get the registration code and remove unnecessary spaces
  const registrationCodeValue = registrationCode.value.trim();

  // Check whether the registration code is empty
  if (registrationCodeValue === "") {
    registrationCodeError.textContent = "Registration code is required.";
    isValid = false;
  }

  // Check whether the registration code matches the selected role
  if (registrationCodeValue !== "") {
    if (role.value === "member" && registrationCodeValue !== "MEMB2026") {
      registrationCodeError.textContent =
        "Members must use the code given by the library.";
      isValid = false;
    } else if (
      role.value === "librarian" &&
      registrationCodeValue !== "LIBR2026"
    ) {
      registrationCodeError.textContent =
        "Librarians must use the code given by the library.";
      isValid = false;
    }
  }

  if (!isValid) {
    event.preventDefault(); // Prevent form submission if validation fails
  }
});
