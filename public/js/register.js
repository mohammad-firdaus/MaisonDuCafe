// Registration validation
document
  .getElementById("password")
  .addEventListener("input", updatePasswordChecks);
document.getElementById("phone").addEventListener("input", filterPhoneInput);
document
  .getElementById("phone")
  .addEventListener("input", updatePhoneValidation);

function filterPhoneInput(e) {
  let value = e.target.value;

  // Step 1: Remove all non-digit and non-plus characters
  value = value.replace(/[^\d+]/g, "");

  // Step 2: Remove all + except the first one
  let plusIndex = value.indexOf("+");
  if (plusIndex > 0) {
    value =
      value.substring(0, plusIndex) +
      value.substring(plusIndex + 1).replace(/\+/g, "");
  }
  value = value
    .replace(/\+/g, "+")
    .replace(/\+/g, (match, offset) => (offset === 0 ? match : ""));

  // Step 3: If doesn't start with +6, reconstruct it
  if (!value.startsWith("+6")) {
    // Remove any existing +
    value = value.replace(/\+/g, "");
    // If starts with 0, remove it (assuming user typed 0XXXXXXXXX)
    if (value.startsWith("0")) {
      value = value.substring(1);
    }
    // Add +6 at the beginning
    value = "+6" + value;
  }

  // Step 4: Limit to +6 + 11 digits max (total 13 characters)
  if (value.length > 13) {
    value = value.substring(0, 13);
  }

  // Step 5: Update input
  e.target.value = value;
}

function updatePasswordChecks() {
  const password = document.getElementById("password").value;

  const checks = {
    length: password.length >= 6 && password.length <= 8,
    uppercase: /[A-Z]/.test(password),
    number: /[0-9]/.test(password),
    special: /[@$!%*?&#]/.test(password),
    space: !/\s/.test(password),
  };

  updateCheck("check-length", checks.length);
  updateCheck("check-uppercase", checks.uppercase);
  updateCheck("check-number", checks.number);
  updateCheck("check-special", checks.special);
  updateCheck("check-space", checks.space);
}

function updatePhoneValidation() {
  const phone = document.getElementById("phone").value;

  // Malaysian phone format: +6 followed by 10 or 11 digits
  const isValidPhone = /^\+6\d{10,11}$/.test(phone);

  const phoneElement = document.getElementById("phone-requirement");
  if (phoneElement) {
    if (isValidPhone) {
      phoneElement.classList.add("valid");
      phoneElement.classList.remove("invalid");
      const icon = phoneElement.querySelector(".requirement-icon");
      if (icon) icon.textContent = "✅";
    } else {
      phoneElement.classList.add("invalid");
      phoneElement.classList.remove("valid");
      const icon = phoneElement.querySelector(".requirement-icon");
      if (icon) icon.textContent = "❌";
    }
  }
}

function updateCheck(id, isValid) {
  const element = document.getElementById(id);
  if (element) {
    if (isValid) {
      element.classList.add("valid");
      element.classList.remove("invalid");
      const icon = element.querySelector(".requirement-icon");
      if (icon) icon.textContent = "✅";
    } else {
      element.classList.add("invalid");
      element.classList.remove("valid");
      const icon = element.querySelector(".requirement-icon");
      if (icon) icon.textContent = "❌";
    }
  }
}

document
  .getElementById("registerForm")
  .addEventListener("submit", async function (e) {
    e.preventDefault();

    const fullName = document.getElementById("fullName").value;
    const email = document.getElementById("email").value;
    const password = document.getElementById("password").value;
    const confirmPassword = document.getElementById("confirmPassword").value;
    const phone = document.getElementById("phone").value;
    const address = document.getElementById("address").value;

    // Clear errors
    const fullNameError = document.getElementById("fullNameError");
    const emailError = document.getElementById("emailError");
    const confirmPasswordError = document.getElementById(
      "confirmPasswordError"
    );
    const phoneError = document.getElementById("phoneError");

    if (fullNameError) fullNameError.classList.remove("show");
    if (emailError) emailError.classList.remove("show");
    if (confirmPasswordError) confirmPasswordError.classList.remove("show");
    if (phoneError) phoneError.classList.remove("show");

    // Validate full name
    if (!/^[a-zA-Z\s]+$/.test(fullName)) {
      if (fullNameError) {
        fullNameError.textContent = "Full name must contain only letters";
        fullNameError.classList.add("show");
      }
      return;
    }

    // Validate phone number (required and must be Malaysian format)
    if (!phone) {
      if (phoneError) {
        phoneError.textContent = "Phone number is required";
        phoneError.classList.add("show");
      }
      return;
    }

    if (!/^\+6\d{10,11}$/.test(phone)) {
      if (phoneError) {
        phoneError.textContent =
          "Phone must be in format +60XXXXXXXXXX or +601XXXXXXXXXXX (Malaysia)";
        phoneError.classList.add("show");
      }
      return;
    }

    // Validate password match
    if (password !== confirmPassword) {
      if (confirmPasswordError) {
        confirmPasswordError.textContent = "Passwords do not match";
        confirmPasswordError.classList.add("show");
      }
      return;
    }

    // Validate password requirements
    const passwordValid =
      /^(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&#])[A-Za-z\d@$!%*?&#]{6,8}$/.test(
        password
      );
    if (!passwordValid) {
      alert("❌ Please ensure password meets all requirements");
      return;
    }

    const submitBtn = e.target.querySelector('button[type="submit"]');
    const originalText = submitBtn.textContent;
    submitBtn.textContent = "Creating account...";
    submitBtn.disabled = true;

    try {
      const response = await fetch("api/register.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ fullName, email, password, phone, address }),
      });

      const data = await response.json();

      if (data.success) {
        alert("✅ Registration successful! Please login.");
        window.location.href = "login.php";
      } else {
        alert("❌ " + data.message);
        submitBtn.textContent = originalText;
        submitBtn.disabled = false;
      }
    } catch (error) {
      console.error("Registration error:", error);
      alert("❌ Registration failed. Please try again.");
      submitBtn.textContent = originalText;
      submitBtn.disabled = false;
    }
  });
