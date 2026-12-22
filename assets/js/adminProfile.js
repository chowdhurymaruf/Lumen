fetch("index.php?action=adminProfile")
  .then(res => {
    if (res.status === 401 || res.status === 403) {
      window.location.href = "index.php?page=login";
      return null;
    }
    return res.json();
  })
  .then(data => {
    if (!data) return;
    if (!data.success) {
      document.getElementById("name").textContent = "Profile not found";
      return;
    }
    const p = data.profile;
    document.getElementById("name").textContent = p.name || "Admin";
    document.getElementById("email").textContent = p.email || "";
  })
  .catch(() => {
    document.getElementById("name").textContent = "Server error";
  });
