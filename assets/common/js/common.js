/*
 * File: assets/common/js/common.js
 * Purpose: Shared JS helpers matching StudentRegistration_Final syntax.
 */

// Click any alert box to dismiss it
let allDivs = document.getElementsByTagName("div");
for (let alertBox of allDivs) {
    if (alertBox.className.indexOf("alert") !== -1) {
        alertBox.style.cursor = "pointer";
        alertBox.addEventListener("click", function () {
            alertBox.style.display = "none";
        });
    }
}

function showFormErrors(boxId, errors) {
    let box = document.getElementById(boxId);
    if (!box) {
        if (errors.length > 0) { alert(errors.join(" ")); }
        return errors.length === 0;
    }
    box.textContent = errors.join(" ");
    box.style.display = errors.length > 0 ? "block" : "none";
    return errors.length === 0;
}

// Reusable AJAX GET request that expects JSON (from reference validation.js)
function requestJSON(url, onSuccess, onError) {
    let xhr = new XMLHttpRequest();
    xhr.open("GET", url, true);
    xhr.onload = function () {
        if (xhr.status !== 200) { onError(); return; }
        let data;
        try { data = JSON.parse(xhr.responseText); }
        catch (error) { onError(); return; }
        onSuccess(data);
    };
    xhr.onerror = onError;
    xhr.send();
}

function validateLoginForm(form) {
    let email = form.email.value.trim();
    let password = form.password.value;
    let errors = [];
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) errors.push("Enter a valid email address.");
    if (password === "") errors.push("Password is required.");
    return showFormErrors("js-form-error", errors);
}

function validateRegisterForm(form) {
    let fullName = form.full_name.value.trim();
    let email = form.email.value.trim();
    let password = form.password.value;
    let confirmPassword = form.confirm_password.value;
    let errors = [];
    if (fullName === "") errors.push("Full name is required.");
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) errors.push("Enter a valid email address.");
    if (password.length < 8) errors.push("Use at least 8 password characters.");
    if (!/[0-9]/.test(password)) errors.push("Password must contain at least one number.");
    if (password !== confirmPassword) errors.push("Passwords do not match.");
    return showFormErrors("js-form-error", errors);
}

function validateImageUpload(fileInput) {
    if (!fileInput || !fileInput.files || fileInput.files.length === 0) {
        return "";
    }
    let file = fileInput.files[0];
    let allowedTypes = ["image/jpeg", "image/png", "image/webp"];
    let allowedExts = ["jpg", "jpeg", "png", "webp"];
    let parts = file.name.toLowerCase().split(".");
    let ext = parts.length > 1 ? parts[parts.length - 1] : "";
    if (allowedExts.indexOf(ext) === -1) {
        return "Only JPG, JPEG, PNG, or WEBP allowed.";
    }
    if (file.type && allowedTypes.indexOf(file.type) === -1) {
        return "Selected file is not a valid image.";
    }
    if (file.size > 2 * 1024 * 1024) {
        return "Maximum image size is 2 MB.";
    }
    return "";
}

function previewImageFile(fileInput, previewId) {
    let preview = document.getElementById(previewId);
    let err = validateImageUpload(fileInput);
    if (err !== "") {
        fileInput.value = "";
        if (preview) {
            preview.style.display = "none";
            preview.src = "";
        }
        showFormErrors("js-form-error", [err]);
        return;
    }
    showFormErrors("js-form-error", []);
}
