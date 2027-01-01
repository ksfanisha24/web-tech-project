<?php
function handleProductImageUpload($fileInputName) {
    $photo = $_FILES[$fileInputName] ?? null;
    if ($photo === null || $photo["error"] === UPLOAD_ERR_NO_FILE) {
        return ["ok" => true, "path" => ""];
    }
    if ($photo["error"] !== UPLOAD_ERR_OK || !is_string($photo["tmp_name"]) || !is_uploaded_file($photo["tmp_name"])) {
        return ["ok" => false, "message" => "Upload failed."];
    }
    if ($photo["size"] > 2 * 1024 * 1024) {
        return ["ok" => false, "message" => "Maximum size is 2 MB."];
    }

    $type = mime_content_type($photo["tmp_name"]);
    if ($type === "image/jpeg") { $ext = ".jpg"; }
    elseif ($type === "image/png") { $ext = ".png"; }
    elseif ($type === "image/webp") { $ext = ".webp"; }
    else { return ["ok" => false, "message" => "Only JPG, PNG, or WEBP allowed."]; }

    if (getimagesize($photo["tmp_name"]) === false) {
        return ["ok" => false, "message" => "Uploaded file is not a valid image."];
    }

    $uploadDir = __DIR__ . "/../../uploads/products";
    $fileName = bin2hex(random_bytes(16)) . $ext;
    if (!move_uploaded_file($photo["tmp_name"], $uploadDir . "/" . $fileName)) {
        return ["ok" => false, "message" => "Could not save photo. Check uploads/products/ permissions."];
    }
    return ["ok" => true, "path" => "uploads/products/" . $fileName];
}
