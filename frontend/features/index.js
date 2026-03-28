document.addEventListener("DOMContentLoaded", function () {
  const loginBtn = document.getElementById("login-btn");
  const errorMsg = document.getElementById("erreur-message");

  loginBtn.addEventListener("click", function () {
    const user = document.getElementById("username").value;
    const pass = document.getElementById("password").value;

    if (user === "admin" && pass === "cinema2026") {
      localStorage.setItem("cinema_logged", "true");
      // le  local storage vas retenir la connexion avec le user et pass = true e memoire dans le navigateur pour eviter des pb de refresh.
      window.location.href = "Home.html";
    } else {
      errorMsg.style.display = "block";
      document.getElementById("password").value = "";
    }
  });
});
