import $ from "jquery";
import "select2";

document.addEventListener("DOMContentLoaded", () => {
    const themeToggle = document.getElementById("theme-toggle");
    const currentTheme = localStorage.getItem("theme");

    if (currentTheme) {
        document.documentElement.setAttribute("data-theme", currentTheme);

        if (currentTheme === "dark") {
            themeToggle.checked = true;
        }
    } else {
        if (
            window.matchMedia &&
            window.matchMedia("(prefers-color-scheme: dark)").matches
        ) {
            document.documentElement.setAttribute("data-theme", "dark");
            themeToggle.checked = true;
        }
    }

    themeToggle.addEventListener("change", function () {
        if (this.checked) {
            document.documentElement.setAttribute("data-theme", "dark");
            localStorage.setItem("theme", "dark");
        } else {
            document.documentElement.setAttribute("data-theme", "light");
            localStorage.setItem("theme", "light");
        }
    });

    // Initialize Select2
    $("#roles").select2();

    const sidebar = document.getElementById('sidebar');
    const sidebarTexts = document.querySelectorAll('.sidebar-text');

    function toggleSidebar() {
        if (sidebar.classList.contains('w-20')) {
            sidebar.classList.remove('w-20');
            sidebar.classList.add('w-64');
            sidebarTexts.forEach(text => {
                text.classList.remove('hidden');
            });
        } else {
            sidebar.classList.remove('w-64');
            sidebar.classList.add('w-20');
            sidebarTexts.forEach(text => {
                text.classList.add('hidden');
            });
        }
    }

    sidebar.addEventListener('mouseenter', toggleSidebar);
    sidebar.addEventListener('mouseleave', toggleSidebar);

    // Set initial state
    if (sidebar.classList.contains('w-20')) {
        sidebarTexts.forEach(text => {
            text.classList.add('hidden');
        });
    }
});

window.togglePasswordVisibility = function (fieldId) {
    const field = document.getElementById(fieldId);
    const icon = field.nextElementSibling.querySelector("i");

    if (field.type === "password") {
        field.type = "text";
        icon.setAttribute("data-feather", "eye-off");
    } else {
        field.type = "password";
        icon.setAttribute("data-feather", "eye");
    }
    feather.replace(); // Re-render feather icons
};

window.showConfirmationModal = function (event, action, message, method) {
    event.preventDefault();
    const modal = document.getElementById("confirmationModal");
    const modalMessage = document.getElementById("modalMessage");
    const confirmButton = document.getElementById("confirmButton");

    modalMessage.textContent = message;
    confirmButton.onclick = function () {
        const form = document.createElement("form");
        form.method = "POST"; // Always use POST for Laravel forms
        form.action = action;
        form.style.display = "none";

        // Add CSRF token
        const csrfToken = document.querySelector('meta[name="csrf-token"]');
        if (csrfToken) {
            const csrfInput = document.createElement("input");
            csrfInput.type = "hidden";
            csrfInput.name = "_token";
            csrfInput.value = csrfToken.content;
            form.appendChild(csrfInput);
        }

        // Add method spoofing for non-POST requests
        if (method !== "POST") {
            const methodInput = document.createElement("input");
            methodInput.type = "hidden";
            methodInput.name = "_method";
            methodInput.value = method;
            form.appendChild(methodInput);
        }

        document.body.appendChild(form);
        form.submit();
    };
    modal.classList.remove("hidden");
};

window.hideConfirmationModal = function () {
    document.getElementById("confirmationModal").classList.add("hidden");
};

window.toggleModal = function (modalId) {
    const modal = document.getElementById(modalId);
    modal.classList.toggle('hidden');
    document.body.classList.toggle('overflow-hidden'); // Prevent scrolling when modal is open
};