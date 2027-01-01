window.frameSpaceAuth = {
  user: null,
  csrfToken: "",
  ready: null
};

document.addEventListener("DOMContentLoaded", () => {
  window.frameSpaceAuth.ready = fetchAuthSession();
  bindLoginForm();
  bindRegisterForm();
});

async function fetchAuthSession() {
  try {
    const response = await fetch("api/auth.php?action=me", {
      credentials: "same-origin"
    });
    const data = await response.json();

    if (data.success && data.authenticated && data.user) {
      window.frameSpaceAuth.user = data.user;
      window.frameSpaceAuth.csrfToken = data.csrf_token || "";
    } else {
      window.frameSpaceAuth.user = null;
      window.frameSpaceAuth.csrfToken = data.csrf_token || "";
    }

    renderAuthNavbar(window.frameSpaceAuth.user);

    const path = window.location.pathname;
    if (window.frameSpaceAuth.user && (path.endsWith("login.html") || path.endsWith("register.html"))) {
      window.location.href = "index.html";
    }

    return window.frameSpaceAuth;
  } catch (error) {
    renderAuthNavbar(null);
    return window.frameSpaceAuth;
  }
}

function renderAuthNavbar(user) {
  const navLinks = document.querySelector("#navMenu .nav-links");
  if (!navLinks) return;

  navLinks.querySelectorAll(".nav-auth-item").forEach((el) => el.remove());

  const li = document.createElement("li");
  li.className = "nav-auth-item";

  if (user) {
    const profileBadge = document.createElement("a");
    profileBadge.href = `profile.html?id=${encodeURIComponent(user.id)}`;
    profileBadge.className = "nav-user-pill";
    profileBadge.textContent = user.username;

    const logoutBtn = document.createElement("button");
    logoutBtn.type = "button";
    logoutBtn.className = "btn btn-outline nav-auth-btn";
    logoutBtn.textContent = "Logout";
    logoutBtn.addEventListener("click", handleLogout);

    li.appendChild(profileBadge);
    li.appendChild(logoutBtn);
  } else {
    const loginLink = document.createElement("a");
    loginLink.href = "login.html";
    loginLink.className = "btn btn-outline nav-auth-btn";
    loginLink.textContent = "Login";

    const registerLink = document.createElement("a");
    registerLink.href = "register.html";
    registerLink.className = "btn btn-primary nav-auth-btn";
    registerLink.textContent = "Register";

    li.appendChild(loginLink);
    li.appendChild(registerLink);
  }

  navLinks.appendChild(li);
}

async function handleLogout() {
  try {
    const response = await fetch("api/auth.php?action=logout", {
      method: "POST",
      credentials: "same-origin",
      headers: {
        "X-CSRF-Token": window.frameSpaceAuth.csrfToken
      }
    });
    const data = await response.json();
    if (data.success) {
      window.location.href = "index.html";
    }
  } catch (error) {
    window.location.reload();
  }
}

function bindLoginForm() {
  const form = document.getElementById("loginForm");
  if (!form) return;

  form.addEventListener("submit", async (event) => {
    event.preventDefault();

    const identifier = document.getElementById("loginIdentifier").value.trim();
    const password = document.getElementById("loginPassword").value;
    const errorEl = document.getElementById("loginError");

    errorEl.hidden = true;

    if (!identifier || !password) {
      errorEl.textContent = "Please enter both your email/username and password.";
      errorEl.hidden = false;
      return;
    }

    try {
      const response = await fetch("api/auth.php?action=login", {
        method: "POST",
        credentials: "same-origin",
        headers: {
          "Content-Type": "application/json"
        },
        body: JSON.stringify({ identifier, password })
      });
      const data = await response.json();

      if (!response.ok || !data.success) {
        errorEl.textContent = data.message || "Login failed.";
        errorEl.hidden = false;
        return;
      }

      window.location.href = "index.html";
    } catch (error) {
      errorEl.textContent = "Network error. Please try again.";
      errorEl.hidden = false;
    }
  });
}

function bindRegisterForm() {
  const form = document.getElementById("registerForm");
  if (!form) return;

  form.addEventListener("submit", async (event) => {
    event.preventDefault();

    const payload = {
      full_name: document.getElementById("regFullName").value.trim(),
      username: document.getElementById("regUsername").value.trim(),
      email: document.getElementById("regEmail").value.trim(),
      location: document.getElementById("regLocation").value.trim(),
      interests: document.getElementById("regInterests").value.trim(),
      bio: document.getElementById("regBio").value.trim(),
      password: document.getElementById("regPassword").value,
      confirm_password: document.getElementById("regConfirmPassword").value
    };

    const errorEl = document.getElementById("registerError");
    errorEl.hidden = true;

    if (payload.full_name.length < 2) {
      errorEl.textContent = "Full name must be at least 2 characters.";
      errorEl.hidden = false;
      return;
    }
    if (payload.username.length < 3) {
      errorEl.textContent = "Username must be at least 3 characters.";
      errorEl.hidden = false;
      return;
    }
    if (!payload.email.includes("@")) {
      errorEl.textContent = "Please enter a valid email address.";
      errorEl.hidden = false;
      return;
    }
    if (payload.password.length < 6) {
      errorEl.textContent = "Password must be at least 6 characters.";
      errorEl.hidden = false;
      return;
    }
    if (payload.password !== payload.confirm_password) {
      errorEl.textContent = "Passwords do not match.";
      errorEl.hidden = false;
      return;
    }

    try {
      const response = await fetch("api/auth.php?action=register", {
        method: "POST",
        credentials: "same-origin",
        headers: {
          "Content-Type": "application/json"
        },
        body: JSON.stringify(payload)
      });
      const data = await response.json();

      if (!response.ok || !data.success) {
        errorEl.textContent = data.message || "Registration failed.";
        errorEl.hidden = false;
        return;
      }

      window.location.href = "index.html";
    } catch (error) {
      errorEl.textContent = "Network error. Please try again.";
      errorEl.hidden = false;
    }
  });
}