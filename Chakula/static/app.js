const modal = document.querySelector("#auth-modal");
const form = document.querySelector("#auth-form");
const nameField = document.querySelector("#name-field");
const message = document.querySelector("#form-message");
const toast = document.querySelector("#toast");
const accountMenu = document.querySelector("#account-menu");
const loginButton = document.querySelector("#login-button");
const signupButton = document.querySelector("#signup-button");
let mode = "signup";
let toastTimer;

function showToast(text) {
  toast.textContent = text;
  toast.classList.add("show");
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => toast.classList.remove("show"), 2800);
}

function openAuth(nextMode = "signup") {
  mode = nextMode;
  updateAuthMode();
  modal.hidden = false;
  document.body.style.overflow = "hidden";
  modal.querySelector("input").focus();
}

function closeAuth() {
  modal.hidden = true;
  document.body.style.overflow = "";
  message.textContent = "";
  form.reset();
}

function updateAuthMode() {
  const isSignup = mode === "signup";
  nameField.hidden = !isSignup;
  nameField.querySelector("input").required = isSignup;
  nameField.querySelector("input").disabled = !isSignup;
  form.elements.password.autocomplete = isSignup ? "new-password" : "current-password";
  document.querySelector("#modal-eyebrow").textContent = isSignup ? "GOOD FOOD, GOOD COMPANY" : "WELCOME BACK";
  document.querySelector("#modal-title").textContent = isSignup ? "Come join our table." : "Good to see you again.";
  document.querySelector("#modal-intro").textContent = isSignup
    ? "Create an account to save your favorite things."
    : "Log in to your Chakula account.";
  document.querySelector("#submit-button").innerHTML = isSignup
    ? 'Create my account <span aria-hidden="true">↗</span>'
    : 'Log in <span aria-hidden="true">↗</span>';
  document.querySelector("#switch-copy").textContent = isSignup
    ? "Already have an account?"
    : "New to Chakula?";
  document.querySelector("#switch-mode").textContent = isSignup ? "Log in" : "Sign up";
  message.textContent = "";
}

function updateAccount(user) {
  loginButton.hidden = Boolean(user);
  signupButton.hidden = Boolean(user);
  accountMenu.hidden = !user;
  if (user) document.querySelector("#account-name").textContent = `Hi, ${user.name}`;
}

async function request(path, data) {
  const response = await fetch(path, {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    credentials: "same-origin",
    body: JSON.stringify(data),
  });
  const result = await response.json();
  if (!response.ok) throw new Error(result.error || "Something went wrong. Please try again.");
  return result;
}

document.querySelector("#login-button").addEventListener("click", () => openAuth("login"));
document.querySelector("#signup-button").addEventListener("click", () => openAuth("signup"));
document.querySelector("#story-signup").addEventListener("click", () => openAuth("signup"));
document.querySelector("#newsletter-signup").addEventListener("click", () => openAuth("signup"));
document.querySelector("#modal-close").addEventListener("click", closeAuth);
modal.addEventListener("click", (event) => {
  if (event.target === modal) closeAuth();
});
document.addEventListener("keydown", (event) => {
  if (event.key === "Escape" && !modal.hidden) closeAuth();
});
document.querySelector("#switch-mode").addEventListener("click", () => {
  mode = mode === "signup" ? "login" : "signup";
  updateAuthMode();
});

form.addEventListener("submit", async (event) => {
  event.preventDefault();
  const button = document.querySelector("#submit-button");
  const originalLabel = button.innerHTML;
  button.disabled = true;
  button.textContent = mode === "signup" ? "Creating your account..." : "Logging you in...";
  message.textContent = "";
  message.classList.remove("success");
  const values = new FormData(form);
  const payload = {
    email: values.get("email"),
    password: values.get("password"),
  };
  if (mode === "signup") payload.name = values.get("name");
  try {
    const result = await request(`/api.php?action=${mode}`, payload);
    updateAccount(result.user);
    closeAuth();
    showToast(`Welcome${mode === "signup" ? " to Chakula" : " back"}, ${result.user.name}!`);
  } catch (error) {
    message.textContent = error.message;
  } finally {
    button.disabled = false;
    button.innerHTML = originalLabel;
  }
});

document.querySelector("#logout-button").addEventListener("click", async () => {
  try {
    const response = await fetch("/api.php?action=logout", { method: "POST", headers: { "Content-Type": "application/json" }, body: "{}" });
    if (!response.ok) throw new Error("We couldn't log you out. Please try again.");
    updateAccount(null);
    showToast("You have logged out. See you soon!");
  } catch (error) {
    showToast(error.message);
  }
});

document.querySelectorAll(".category-chip").forEach((button) => {
  button.addEventListener("click", () => {
    document.querySelectorAll(".category-chip").forEach((chip) => chip.classList.remove("active"));
    button.classList.add("active");
    const category = button.dataset.category;
    document.querySelectorAll(".menu-card").forEach((card) => {
      card.hidden = category !== "all" && card.dataset.category !== category;
    });
  });
});

document.querySelectorAll(".favorite").forEach((button) => {
  button.addEventListener("click", () => {
    const saved = button.classList.toggle("saved");
    button.textContent = saved ? "♥" : "♡";
    button.setAttribute("aria-pressed", String(saved));
  });
});

fetch("/api.php?action=me")
  .then((response) => {
    if (!response.ok) throw new Error("Could not check your account.");
    return response.json();
  })
  .then(({ user }) => updateAccount(user))
  .catch((error) => console.error(error));
