// Akun uji coba PT. Kopi Pilihan
var emailTerdaftar = "admin@kopipilihan.id";
var passwordTerdaftar = "enakeun123";
var namaPengguna = "Admin PT. Kopi Pilihan";

Fungsi validasi login menggunakan percabangan if
function validasiLogin(event) {
  event.preventDefault();

  var inputEmail = document.getElementById("email").value.trim();
  var inputPassword = document.getElementById("password").value.trim();
  var pesanError = document.getElementById("pesan-error");

  if (inputEmail === "" || inputPassword === "") {
    pesanError.innerHTML = "Email dan password wajib diisi terlebih dahulu.";
    pesanError.classList.remove("d-none");
    return false;
  }

  if (inputEmail === emailTerdaftar && inputPassword === passwordTerdaftar) {
    localStorage.setItem("isLoggedIn", "true");
    localStorage.setItem("userEmail", inputEmail);
    localStorage.setItem("userName", namaPengguna);
    window.location.href = "menu.html";
    return true;
  } else {
    pesanError.innerHTML = "Email atau password salah. Coba: admin@kopipilihan.id / enakeun123";
    pesanError.classList.remove("d-none");
    return false;
  }
}