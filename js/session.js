const accountLink = document.querySelector(".login-btn");
let accountLoggedIn = false;

function showAccountLink(loggedIn) {
  accountLoggedIn = loggedIn;
  accountLink.textContent = loggedIn ? "Logout" : "Log in / Sign up";
  accountLink.hidden = false;
}

window.addEventListener("pageshow", async () => {
  accountLink.hidden = true;
  try {
    const response = await fetch("php/session.php");
    if (!response.ok) throw new Error("Session request failed.");
    const session = await response.json();
    showAccountLink(session.loggedIn);
  } catch {
    accountLink.hidden = true;
  }
});

accountLink.addEventListener("click", async event => {
  if (!accountLoggedIn) return;
  event.preventDefault();
  accountLink.hidden = true;
  try {
    const response = await fetch("php/session.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" }
    });
    if (!response.ok) throw new Error("Logout failed.");
    const session = await response.json();
    if (session.loggedIn) throw new Error("Logout failed.");
    window.location.replace("login.html");
  } catch {
    showAccountLink(true);
    alert("Could not log out. Please try again.");
  }
});
