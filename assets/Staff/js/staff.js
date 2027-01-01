/*
 * File: assets/Staff/js/staff.js
 * Purpose: Staff form validation matching StudentRegistration_Final syntax.
 */

function validateNoteForm(form) {
    let note = form.note_text.value.trim();
    let errors = [];
    if (note === "") errors.push("Please write a processing note before submitting.");
    return showFormErrors("js-form-error", errors);
}

function validateDeliveryForm(form) {
    let address = form.delivery_address.value.trim();
    let errors = [];
    if (address === "") errors.push("Delivery address is required.");
    return showFormErrors("js-form-error", errors);
}
