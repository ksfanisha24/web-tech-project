/*
 * File: assets/Admin/js/admin.js
 * Purpose: Admin form validation matching StudentRegistration_Final syntax.
 */

function validateUserForm(form) {
    let fullName = form.full_name.value.trim();
    let email = form.email.value.trim();
    let errors = [];
    if (fullName === "") errors.push("Full name is required.");
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) errors.push("Enter a valid email address.");
    if (form.password && form.password.value !== "" && form.password.value.length < 8) {
        errors.push("Use at least 8 password characters.");
    }
    return showFormErrors("js-form-error", errors);
}

function validateCategoryForm(form) {
    let categoryName = form.category_name.value.trim();
    let errors = [];
    if (categoryName === "") errors.push("Category name is required.");
    return showFormErrors("js-form-error", errors);
}

function validateProductForm(form) {
    let productName = form.product_name.value.trim();
    let price = parseFloat(form.price.value);
    let errors = [];
    if (productName === "") errors.push("Product name is required.");
    if (isNaN(price) || price < 0) errors.push("Enter a valid non-negative price.");
    if (form.product_image) {
        let imgErr = validateImageUpload(form.product_image);
        if (imgErr !== "") errors.push(imgErr);
    }
    let imgUrl = form.image_url ? form.image_url.value.trim() : "";
    if (imgUrl !== "" && imgUrl.indexOf("http://") !== 0 &&
        imgUrl.indexOf("https://") !== 0 && imgUrl.indexOf("uploads/products/") !== 0) {
        errors.push("Image URL must start with http:// or https://.");
    }
    return showFormErrors("js-form-error", errors);
}
