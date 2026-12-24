const editButton = document.getElementById("edit-profile");
const photoEditButton = document.getElementById("edit-profile-photo");
const dialog = document.getElementById("profile-editor");
const form = document.getElementById("profile-form");
const photoInput = form.querySelector('input[name="photo"]');
const status = document.getElementById("profile-status");
const formError = document.getElementById("profile-form-error");
const saveButton = document.getElementById("save-profile");
const listFields = ["working_on", "skills"];
const profileFields = form.querySelectorAll("input[name], textarea[name]");
let profile;

for (const field of profileFields) {
  const error = document.createElement("small");
  error.id = "profile-error-" + field.name;
  error.className = "profile-field-error";
  const hint = field.getAttribute("aria-describedby");
  if (hint) {
    field.setAttribute("aria-describedby", hint + " " + error.id);
  } else {
    field.setAttribute("aria-describedby", error.id);
  }
  field.parentElement.append(error);
}

function showFieldError(field, message) {
  field.setAttribute("aria-invalid", message !== "");
  document.getElementById("profile-error-" + field.name).textContent = message;
}

function validateProfileField(field) {
  if (field.type === "file") {
    const photo = field.files[0];
    if (!photo) return "";
    if (!/\.(jpe?g|png)$/i.test(photo.name)) {
      return "Choose a JPG or PNG image.";
    }
    if (photo.size < 1 || photo.size > 2 * 1024 * 1024) {
      return "Choose an image no larger than 2 MB.";
    }
    return "";
  }

  const value = field.value.trim();
  if (!value) {
    if (field.required) return "Enter your name.";
    return "";
  }

  if (listFields.includes(field.name)) {
    const items = [];
    for (const line of value.split("\n")) {
      if (line.trim()) items.push(line.trim());
    }
    if (items.length > 30) return "Enter up to 30 items.";
    for (const item of items) {
      if (item.length > 120) return "Keep each item within 120 characters.";
    }
  } else if (value.length > field.maxLength) {
    return "Keep this field within " + field.maxLength + " characters.";
  }

  if (field.name === "email" && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
    return "Enter a valid contact email.";
  }
  if (field.name === "phone" && (!/^\+?[\d(). -]+$/.test(value) || !/\d/.test(value))) {
    return "Enter a valid phone number.";
  }
  return "";
}

function renderList(id, icon, items, emptyMessage) {
  const container = document.getElementById(id);
  container.replaceChildren();
  if (!Array.isArray(items) || items.length === 0) {
    container.textContent = emptyMessage;
    return;
  }

  for (const item of items) {
    const row = document.createElement("div");
    row.className = "info-row";
    const image = document.createElement("img");
    image.src = `assets/icons/${icon}.png`;
    image.alt = "";
    const label = document.createElement("span");
    label.textContent = item;
    row.append(image, label);
    container.append(row);
  }
}

function renderProfile(user) {
  profile = user;
  document.getElementById("avatar").src = user.avatar || "assets/icons/profile.png";
  document.getElementById("name").textContent = user.name;
  const rating = document.getElementById("rating");
  if (user.rating == null) {
    rating.textContent = "No rating yet";
  } else {
    rating.textContent = "Rating: " + user.rating + " ★ /5";
  }

  const fields = {
    job: "job_title",
    department: "department",
    organization: "organization",
    location: "location",
    email: "email",
    phone: "phone"
  };
  for (const id in fields) {
    const field = fields[id];
    const element = document.getElementById(id);
    element.textContent = "";
    if (user[field] != null) {
      element.textContent = user[field];
    }
    element.parentElement.classList.toggle("profile-empty-row", !user[field]);
  }

  renderList("working", "working", user.working_on, "No projects added yet.");
  renderList("skills", "skill", user.skills, "No skills added yet.");
  editButton.hidden = false;
  photoEditButton.hidden = false;
}

async function requestProfile(options) {
  let url = "index.php?action=profile";
  if (options) {
    url = "index.php?action=updateProfile";
  }
  const response = await fetch(url, options);
  if (response.status === 401) {
    window.location.replace("index.php?page=login");
    return null;
  }
  const result = await response.json();
  if (!response.ok || !result.success) {
    throw new Error(result.message || "The profile request failed.");
  }
  return result.profile;
}

function openProfileEditor() {
  form.reset();
  for (const field of profileFields) {
    showFieldError(field, "");
    if (field.type === "file") continue;
    const value = profile[field.name];
    field.value = "";
    if (listFields.includes(field.name)) {
      if (Array.isArray(value)) field.value = value.join("\n");
    } else if (value != null) {
      field.value = value;
    }
  }
  formError.textContent = "";
  status.textContent = "";
  dialog.showModal();
}

editButton.addEventListener("click", openProfileEditor);
photoEditButton.addEventListener("click", () => {
  openProfileEditor();
  photoInput.focus();
  photoInput.click();
});

document.getElementById("cancel-profile").addEventListener("click", () => dialog.close());
dialog.addEventListener("cancel", event => {
  if (saveButton.disabled) event.preventDefault();
});

form.addEventListener("submit", async event => {
  event.preventDefault();
  formError.textContent = "";
  let firstInvalidField;
  for (const field of profileFields) {
    const error = validateProfileField(field);
    showFieldError(field, error);
    if (error && !firstInvalidField) firstInvalidField = field;
  }
  if (firstInvalidField) {
    formError.textContent = "Check the highlighted fields.";
    firstInvalidField.focus();
    return;
  }

  saveButton.disabled = true;
  const cancelButton = document.getElementById("cancel-profile");
  cancelButton.disabled = true;
  formError.textContent = "";
  try {
    const updated = await requestProfile({
      method: "POST",
      headers: { "X-Lumen-Profile": "1" },
      body: new FormData(form)
    });
    if (!updated) return;
    renderProfile(updated);
    dialog.close();
    status.textContent = "Profile saved.";
  } catch (error) {
    if (error instanceof SyntaxError) {
      formError.textContent = "Could not save your profile. Please try again.";
    } else {
      formError.textContent = error.message;
    }
  } finally {
    saveButton.disabled = false;
    cancelButton.disabled = false;
  }
});

async function loadProfile() {
  try {
    const user = await requestProfile();
    if (user) renderProfile(user);
  } catch (error) {
    if (error instanceof SyntaxError) {
      status.textContent = "Could not load your profile. Please try again.";
    } else {
      status.textContent = error.message;
    }
  }
}

loadProfile();

window.addEventListener("pageshow", event => {
  if (event.persisted) window.location.reload();
});
