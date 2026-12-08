
// Mengambil elemen dari HTML
const form = document.getElementById("loginForm");
const email = document.getElementById("email");
const password = document.getElementById("password");
const togglePassword = document.getElementById("togglePassword");
const message = document.getElementById("formMessage");

// Fitur Show dan Hide Password
togglePassword.addEventListener("click", function () {
    if (password.type === "password") {
        password.type = "text";
        togglePassword.textContent = "Sembunyikan";
    } else {
        password.type = "password";
        togglePassword.textContent = "Lihat";
    }
});

// Validasi Form Login
form.addEventListener("submit", function (event) {
    event.preventDefault();

    if (email.value.trim() === "" || password.value.trim() === "") {
        message.textContent = "Email dan password wajib diisi!";
        message.style.color = "red";
    } else {
        message.textContent = "Form berhasil divalidasi. Login belum terhubung ke database.";
        message.style.color = "green";
    }
});
