const inputs = document.querySelectorAll(".form-input");

inputs.forEach((input) => {
  input.addEventListener("focus", function () {
    this.parentElement.style.transform = "scale(1.02)";
  });

  input.addEventListener("blur", function () {
    this.parentElement.style.transform = "scale(1)";
  });
});

// Efek loading pada tombol submit
const loginBtn = document.querySelector(".login-btn");
const form = document.querySelector("form");

form.addEventListener("submit", function () {
  loginBtn.innerHTML = '<span style="opacity: 0.7;">Memproses...</span>';
  loginBtn.style.background = "linear-gradient(45deg, #90949c, #65676b)";
});
