const accountLink = document.querySelector(".login-btn");
let accountLoggedIn = false;

function showAccountLink(loggedIn) {
  accountLoggedIn = loggedIn;
  if (loggedIn) {
    accountLink.textContent = "Logout";
  } else {
    accountLink.textContent = "Log in / Sign up";
  }
  accountLink.hidden = false;
}

window.addEventListener("pageshow", async () => {
  accountLink.hidden = true;
  try {
    const response = await fetch("index.php?action=session");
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
    const response = await fetch("index.php?action=logout", {
      method: "POST",
      headers: { "Content-Type": "application/json" }
    });
    if (!response.ok) throw new Error("Logout failed.");
    const session = await response.json();
    if (session.loggedIn) throw new Error("Logout failed.");
    window.location.replace("index.php?page=login");
  } catch {
    showAccountLink(true);
    alert("Could not log out. Please try again.");
  }
});
