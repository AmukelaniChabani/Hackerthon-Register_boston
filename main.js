// Toggle mobile menu
const menuToggle = document.getElementById("menu-toggle");
const navbar = document.querySelector(".navbar ul");

menuToggle.addEventListener("click", () => {
navbar.classList.toggle("active");
});

// Smooth scroll for navigation links
document.querySelectorAll(".navbar a").forEach(link => {
  link.addEventListener("click", function(e) {
    e.preventDefault();
    const target = document.querySelector(this.getAttribute("href"));
    if (target) {
      window.scrollTo({
        top: target.offsetTop - 60,
        behavior: "smooth"
      });
    }
    navbar.classList.remove("active");
  });
});

//Register button action
document.getElementById("register").addEventListener("click",function(){
window.location.href = "register.php";
})

//Admin button action
document.getElementById("admin").addEventListener("click",function(){
window.location.href = "admin.php";
})

//home button action
document.getElementById("home").addEventListener("click",function(){
window.location.href = "index.php";
})

// Toggle password visibility
const togglePasswordBtn = document.getElementById('togglePassword');
if (togglePasswordBtn) {
    togglePasswordBtn.addEventListener('click', function () {
        const passwordInput = document.getElementById('myInput');
        if (!passwordInput) return;

        const isPassword = passwordInput.type === 'password';
        passwordInput.type = isPassword ? 'text' : 'password';
        this.src = isPassword ? 'img/eye_open.svg' : 'img/eye_closed.svg';
    });
}


