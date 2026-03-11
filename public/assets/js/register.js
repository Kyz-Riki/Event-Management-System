// Form validation
const form = document.getElementById("registerForm");
const inputs = document.querySelectorAll(".form-input");

// Validation functions
function validateNIM(nim) {
  return nim.length >= 8 && /^\d+$/.test(nim);
}

function validateName(name) {
  return name.length >= 2 && /^[a-zA-Z\s]+$/.test(name);
}

function validateEmail(email) {
  return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function validatePassword(password) {
  return password.length >= 6;
}

function getPasswordStrength(password) {
  let strength = 0;
  if (password.length >= 6) strength++;
  if (/[a-z]/.test(password)) strength++;
  if (/[A-Z]/.test(password)) strength++;
  if (/[0-9]/.test(password)) strength++;
  if (/[^A-Za-z0-9]/.test(password)) strength++;
  return strength;
}

function validatePhone(phone) {
  return phone === "" || (/^\d+$/.test(phone) && phone.length >= 10);
}

function validateJurusan(jurusan) {
  return jurusan === "" || jurusan.length >= 2;
}

// Add event listeners
inputs.forEach((input) => {
  input.addEventListener("input", function () {
    const fieldName = this.name;
    const value = this.value;
    const icon = document.getElementById(fieldName + "Icon");

    let isValid = false;

    switch (fieldName) {
      case "nim":
        isValid = validateNIM(value);
        break;
      case "name":
        isValid = validateName(value);
        break;
      case "email":
        isValid = validateEmail(value);
        break;
      case "password":
        isValid = validatePassword(value);
        const strength = getPasswordStrength(value);
        const strengthDiv = document.getElementById("passwordStrength");

        if (value.length === 0) {
          strengthDiv.textContent = "";
        } else if (strength <= 2) {
          strengthDiv.textContent = "Kata sandi lemah";
          strengthDiv.className = "password-strength strength-weak";
        } else if (strength <= 3) {
          strengthDiv.textContent = "Kata sandi sedang";
          strengthDiv.className = "password-strength strength-medium";
        } else {
          strengthDiv.textContent = "Kata sandi kuat";
          strengthDiv.className = "password-strength strength-strong";
        }
        break;
      case "phone":
        isValid = validatePhone(value);
        break;
      case "jurusan":
        isValid = validateJurusan(value);
        break;
    }

    if (value && isValid) {
      icon.classList.remove("invalid");
      icon.classList.add("valid");
      this.style.borderColor = "#42b883";
    } else if (value && !isValid) {
      icon.classList.remove("valid");
      icon.classList.add("invalid");
      icon.textContent = "×";
      this.style.borderColor = "#e74c3c";
    } else {
      icon.classList.remove("valid", "invalid");
      this.style.borderColor = "#dddfe2";
    }
  });

  input.addEventListener("focus", function () {
    this.parentElement.style.transform = "scale(1.02)";
  });

  input.addEventListener("blur", function () {
    this.parentElement.style.transform = "scale(1)";
  });
});

// Form submission
form.addEventListener("submit", function (e) {
  const submitBtn = document.getElementById("submitBtn");
  submitBtn.innerHTML = '<span style="opacity: 0.7;">Memproses...</span>';
  submitBtn.style.background = "linear-gradient(45deg, #90949c, #65676b)";
  submitBtn.disabled = true;
});

// Auto-format phone number
document.getElementById("phone").addEventListener("input", function (e) {
  let value = e.target.value.replace(/\D/g, "");
  if (value.startsWith("0")) {
    value = "62" + value.slice(1);
  }
  if (value.length > 13) {
    value = value.slice(0, 13);
  }
  e.target.value = value;
});
