<?php
// Helper functions 
function get_book_cover($cover_image)
{
    if (!empty($cover_image) && file_exists('assets/uploads/' . $cover_image)) {
        return 'assets/uploads/' . $cover_image;
    }
    return 'assets/uploads/placeholder.jpg';
}

function get_author_image($image)
{
    if (!empty($image) && file_exists('assets/uploads/' . $image)) {
        return 'assets/uploads/' . $image;
    }
    return 'assets/uploads/placeholder.jpg';
}

function safe_input($conn, $data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return mysqli_real_escape_string($conn, $data);
}

function paginate($total, $per_page, $current_page)
{
    $total_pages = ceil($total / $per_page);
    return array(
        'total_pages' => $total_pages,
        'current_page' => $current_page,
        'offset' => ($current_page - 1) * $per_page
    );
}

function handle_image_upload($file_input_name, $upload_dir = 'assets/uploads/')
{
    if (!isset($_FILES[$file_input_name]) || $_FILES[$file_input_name]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    $allowed_types = array('image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp');
    $file_type = $_FILES[$file_input_name]['type'];

    if (!in_array($file_type, $allowed_types)) {
        return null;
    }

    $ext = pathinfo($_FILES[$file_input_name]['name'], PATHINFO_EXTENSION);
    $filename = uniqid('img_') . '.' . strtolower($ext);
    $destination = $upload_dir . $filename;

    if (move_uploaded_file($_FILES[$file_input_name]['tmp_name'], $destination)) {
        return $filename;
    }
    return null;
}
?>