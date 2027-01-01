/*
 * File: assets/Manager/js/manager.js
 * Purpose: Manager form validation matching StudentRegistration_Final syntax.
 */

function validateStockForm(form) {
    let stock = parseInt(form.stock_quantity.value, 10);
    if (isNaN(stock) || stock < 0) {
        alert("Stock quantity must be 0 or greater.");
        return false;
    }
    return true;
}

function validateManagerProductForm(form) {
    let name = form.product_name.value.trim();
    let price = parseFloat(form.price.value);
    let errors = [];
    if (name === "") errors.push("Product name is required.");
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
