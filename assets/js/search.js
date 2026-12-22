var peopleQuery = document.getElementById("people-query");
var peopleResults = document.getElementById("people-results");
var lastSearch = "";

function searchPeople() {
  var name = peopleQuery.value;
  if (name === lastSearch) {
    return;
  }
  lastSearch = name;
  peopleResults.innerHTML = "";
  if (name === "") {
    return;
  }

  var xhr = new XMLHttpRequest();
  xhr.open("POST", "index.php?action=search", true);
  xhr.setRequestHeader("Content-Type", "application/json");
  xhr.onreadystatechange = function () {
    // Ignore replies for an earlier search.
    if (xhr.readyState === 4 && peopleQuery.value === name) {
      if (xhr.status === 200) {
        peopleResults.innerHTML = xhr.responseText;
      } else {
        peopleResults.textContent = "Search unavailable. Please try again.";
      }
    }
  };
  xhr.send(JSON.stringify({name: name}));
}

peopleQuery.addEventListener("keyup", searchPeople);
peopleQuery.addEventListener("change", searchPeople);
