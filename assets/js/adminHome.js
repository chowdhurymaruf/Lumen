fetch("index.php?action=adminProfile")
  .then(res => {
    if (res.status === 401 || res.status === 403) {
      window.location.href = "index.php?page=login";
    }
  })
  .catch(() => {
    window.location.href = "index.php?page=login";
  });
