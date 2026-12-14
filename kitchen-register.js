function validateRegister(role) {
  let fullName = document.getElementById("fullName").value.trim();
  let email = document.getElementById("email").value.trim();
  let phone = document.getElementById("phone").value.trim();
  let password = document.getElementById("password").value;
  let confirmPassword = document.getElementById("confirmPassword").value;
  let agree = document.getElementById("agree").checked;

  let errors = [];

  // Full Name validation
  if (fullName === "") {
    errors.push("Full name is required.");
  }

  // Email validation
  let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  if (!emailPattern.test(email)) {
    errors.push("Please enter a valid email address.");
  }

  // Phone validation
  let phonePattern = /^01[0-9]{9}$/;

  if (!phonePattern.test(phone)) {
    errors.push("Phone number must be 11 digits and start with 01.");
  }

  // Kitchen Staff validation
  if (role === "kitchen") {
    let employeeId = document.getElementById("employeeId").value.trim();
    let shift = document.getElementById("shift").value;

    if (employeeId === "") {
      errors.push("Employee ID is required.");
    }

    if (shift !== "morning" && shift !== "evening") {
      errors.push("Please select a valid work shift.");
    }
  }

  // Gender validation
  let genderBoxes = document.getElementsByName("gender");
  let genderSelected = false;

  for (let i = 0; i < genderBoxes.length; i++) {
    if (genderBoxes[i].checked) {
      genderSelected = true;
      break;
    }
  }

  if (!genderSelected) {
    errors.push("Please select your gender.");
  }

  // Password validation
  if (password.length < 6) {
    errors.push("Password must be at least 6 characters.");
  }

  // Confirm Password validation
  if (password !== confirmPassword) {
    errors.push("Password and Confirm Password do not match.");
  }

  // Terms and Conditions
  if (!agree) {
    errors.push("You must agree to the terms and conditions.");
  }

  // Display errors
  let messageBox = document.getElementById("formMessage");

  if (errors.length > 0) {
    messageBox.innerHTML = errors.join("<br>");
    messageBox.style.display = "block";
    messageBox.style.backgroundColor = "#FEE2E2";
    messageBox.style.color = "#B91C1C";

    return false;
  }

  // Validation successful
  messageBox.style.display = "none";

  return true;
}
