<?php
// Simple upload helper. Returns filename relative to images/uploads/ on success or false on failure.
function handle_upload($fieldname) {
    if (empty($_FILES[$fieldname]) || $_FILES[$fieldname]['error'] !== UPLOAD_ERR_OK) {
        return false;
    }
    $f = $_FILES[$fieldname];
    $allowed = ['image/png','image/jpeg','image/gif','image/webp'];
    if (!in_array($f['type'], $allowed, true)) {
        return false;
    }
    $ext = pathinfo($f['name'], PATHINFO_EXTENSION);
    $name = bin2hex(random_bytes(8)) . '.' . $ext;
    $dest = UPLOAD_DIR . $name;
    if (!move_uploaded_file($f['tmp_name'], $dest)) {
        return false;
    }
    return 'images/uploads/' . $name;
}
