fetch("php/adminProfile.php")
  .then(res => {
    if (res.status === 401 || res.status === 403) {
      window.location.href = "login.html";
    }
  })
  .catch(() => {
    window.location.href = "login.html";
  });