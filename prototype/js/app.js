/**
 * Client-side behavior for the Municipal Library web application:
 * - Responsive mobile navigation toggle
 * - Password visibility toggles
 * - Interactive Leaflet.js library location map
 * - Client-side validation for registration and login forms (bilingual EL/EN)
 */

document.addEventListener("DOMContentLoaded", () => {
  initNavigationToggle();
  initPasswordToggles();
  initLibraryMap();
  initAuthValidation();
});

/**
 * Returns localized UI/validation string from window.APP_I18N with Greek fallback.
 *
 * @param {string} key      Translation key
 * @param {string} fallback Fallback text
 * @returns {string} Localized text
 */
function i18n(key, fallback) {
  const dict = window.APP_I18N || {};
  return typeof dict[key] === "string" && dict[key].length > 0 ? dict[key] : fallback;
}

/**
 * Enables collapsing/expanding the navigation bar on mobile screens.
 *
 * @returns {void}
 */
function initNavigationToggle() {
  const toggleBtn = document.querySelector(".nav-toggle");
  const navMenu = document.getElementById("mainNav");
  if (!toggleBtn || !navMenu) {
    return;
  }

  toggleBtn.addEventListener("click", () => {
    const isOpen = navMenu.classList.toggle("is-open");
    toggleBtn.setAttribute("aria-expanded", String(isOpen));
  });
}

/**
 * Attaches show/hide behavior to password toggle buttons.
 *
 * @returns {void}
 */
function initPasswordToggles() {
  const buttons = document.querySelectorAll("[data-toggle-password]");
  buttons.forEach((btn) => {
    btn.addEventListener("click", () => {
      const targetId = btn.getAttribute("data-toggle-password");
      const input = targetId ? document.getElementById(targetId) : null;
      if (!input) {
        return;
      }

      const showing = input.type === "text";
      input.type = showing ? "password" : "text";
      btn.textContent = showing
        ? i18n("show", "Εμφάνιση")
        : i18n("hide", "Απόκρυψη");
    });
  });
}

/**
 * Initializes the Leaflet.js map with a marker for the Municipal Library.
 *
 * @returns {void}
 */
function initLibraryMap() {
  const mapEl = document.getElementById("library-map");
  if (!mapEl || typeof L === "undefined") {
    return;
  }

  const lat = parseFloat(mapEl.dataset.lat || "38.0185");
  const lng = parseFloat(mapEl.dataset.lng || "23.8065");
  const title = mapEl.dataset.title || "Δημοτική Βιβλιοθήκη";
  const address = mapEl.dataset.address || "";

  const map = L.map("library-map").setView([lat, lng], 15);
  L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
    maxZoom: 19,
    attribution: "&copy; OpenStreetMap contributors"
  }).addTo(map);

  const popupNode = document.createElement("div");
  const titleEl = document.createElement("strong");
  titleEl.textContent = title;
  popupNode.appendChild(titleEl);

  if (address) {
    popupNode.appendChild(document.createElement("br"));
    const addressEl = document.createElement("span");
    addressEl.textContent = address;
    popupNode.appendChild(addressEl);
  }

  L.marker([lat, lng]).addTo(map).bindPopup(popupNode).openPopup();

  window.addEventListener("resize", () => {
    map.invalidateSize();
  });
}

/**
 * Binds client-side validation handlers to registration and login forms.
 *
 * @returns {void}
 */
function initAuthValidation() {
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  const registerForm = document.getElementById("registerForm");
  if (registerForm) {
    attachClearOnInput(registerForm);

    registerForm.addEventListener("submit", (event) => {
      clearFormErrors(registerForm);

      const username = registerForm.username.value.trim();
      const email = registerForm.email.value.trim();
      const password = registerForm.password.value;
      const role = registerForm.role.value;
      const regCode = registerForm.reg_code.value.trim();

      let hasErrors = false;

      if (username.length < 3 || username.length > 50) {
        setFieldError(
          registerForm,
          "username",
          i18n("errUsername", "Το username πρέπει να έχει 3–50 χαρακτήρες.")
        );
        hasErrors = true;
      }

      if (!emailRegex.test(email)) {
        setFieldError(
          registerForm,
          "email",
          i18n("errEmail", "Εισάγετε έγκυρη διεύθυνση email.")
        );
        hasErrors = true;
      }

      if (password.length < 6) {
        setFieldError(
          registerForm,
          "password",
          i18n("errPasswordMin", "Ο κωδικός πρόσβασης πρέπει να έχει τουλάχιστον 6 χαρακτήρες.")
        );
        hasErrors = true;
      }

      if (!["member", "librarian"].includes(role)) {
        setFieldError(
          registerForm,
          "role",
          i18n("errRole", "Επιλέξτε έγκυρο ρόλο (Μέλος ή Βιβλιοθηκονόμος).")
        );
        hasErrors = true;
      }

      if (regCode === "") {
        setFieldError(
          registerForm,
          "reg_code",
          i18n("errCode", "Συμπληρώστε τον ειδικό κωδικό εγγραφής.")
        );
        hasErrors = true;
      }

      if (hasErrors) {
        event.preventDefault();
      }
    });
  }

  const loginForm = document.getElementById("loginForm");
  if (loginForm) {
    attachClearOnInput(loginForm);

    loginForm.addEventListener("submit", (event) => {
      clearFormErrors(loginForm);

      const email = loginForm.email.value.trim();
      const password = loginForm.password.value;
      let hasErrors = false;

      if (!emailRegex.test(email)) {
        setFieldError(
          loginForm,
          "email",
          i18n("errEmail", "Εισάγετε έγκυρη διεύθυνση email.")
        );
        hasErrors = true;
      }

      if (password.length === 0) {
        setFieldError(
          loginForm,
          "password",
          i18n("errPasswordReq", "Εισάγετε τον κωδικό πρόσβασής σας.")
        );
        hasErrors = true;
      }

      if (hasErrors) {
        event.preventDefault();
      }
    });
  }
}

/**
 * Displays a validation message beneath the specified form control.
 *
 * @param {HTMLFormElement} form      Target form element
 * @param {string}          fieldName Field name matching input and data-error-for
 * @param {string}          message   Error text to display
 * @returns {void}
 */
function setFieldError(form, fieldName, message) {
  const input = form.elements.namedItem(fieldName);
  const errorEl = form.querySelector(`[data-error-for="${fieldName}"]`);

  if (input instanceof HTMLElement) {
    input.classList.add("is-invalid");
  }
  if (errorEl) {
    errorEl.textContent = message;
  }
}

/**
 * Clears all client-side field validation errors inside a form.
 *
 * @param {HTMLFormElement} form Target form element
 * @returns {void}
 */
function clearFormErrors(form) {
  form.querySelectorAll(".is-invalid").forEach((el) => el.classList.remove("is-invalid"));
  form.querySelectorAll("[data-error-for]").forEach((el) => {
    el.textContent = "";
  });
}

/**
 * Clears an individual field's validation state when the user edits it.
 *
 * @param {HTMLFormElement} form Target form element
 * @returns {void}
 */
function attachClearOnInput(form) {
  form.querySelectorAll(".form-control").forEach((control) => {
    const eventName = control.tagName === "SELECT" ? "change" : "input";
    control.addEventListener(eventName, () => {
      control.classList.remove("is-invalid");
      const errorEl = form.querySelector(`[data-error-for="${control.name}"]`);
      if (errorEl) {
        errorEl.textContent = "";
      }
    });
  });
}
