<?php

include 'final_db.php';

$contentType = $_SERVER["CONTENT_TYPE"] ?? "";
$data = stripos($contentType, "application/json") !== false
    ? json_decode(file_get_contents("php://input"), true)
    : $_POST;
$data = is_array($data) ? $data : [];

function uploadEmployeePhoto() {
    if (!isset($_FILES["image"]) || $_FILES["image"]["error"] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($_FILES["image"]["error"] !== UPLOAD_ERR_OK) {
        throw new RuntimeException("อัปโหลดรูปพนักงานไม่สำเร็จ");
    }

    $extension = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
    if (!in_array($extension, ["jpg", "jpeg", "png", "gif", "webp", "avif"], true)) {
        throw new RuntimeException("รองรับรูป JPG, PNG, GIF, WEBP และ AVIF เท่านั้น");
    }

    $uploadDir = __DIR__ . DIRECTORY_SEPARATOR . "uploads" . DIRECTORY_SEPARATOR;
    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0775, true) && !is_dir($uploadDir)) {
        throw new RuntimeException("ไม่สามารถสร้างโฟลเดอร์ uploads ได้");
    }

    $filename = "employee_" . time() . "_" . bin2hex(random_bytes(6)) . "." . $extension;
    if (!move_uploaded_file($_FILES["image"]["tmp_name"], $uploadDir . $filename)) {
        throw new RuntimeException("บันทึกรูปไม่สำเร็จ ตรวจสอบสิทธิ์เขียนโฟลเดอร์ uploads");
    }
    return $filename;
}

if (
    !isset($data['firstName']) ||
    !isset($data['lastName']) ||
    !isset($data['phone']) ||
    !isset($data['username']) ||
    !isset($data['password'])
) {
    echo json_encode([
        "success" => false,
        "message" => "ข้อมูลไม่ครบ"
    ]);
    exit;
}

try {
    $image = uploadEmployeePhoto();
    $sql = "INSERT INTO employees
            (first_name, last_name, address, phone, image, username, password)
            VALUES
            (:firstName, :lastName, :address, :phone, :image, :username, :password)";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':firstName' => $data['firstName'],
        ':lastName'  => $data['lastName'],
        ':address'   => $data['address'] ?? null,
        ':phone'     => $data['phone'] ?? null,
        ':image'     => $image,
        ':username'  => $data['username'],
        ':password'  => password_hash($data['password'], PASSWORD_DEFAULT)
    ]);

    echo json_encode([
        "success" => true,
        "message" => "เพิ่มข้อมูลเรียบร้อย"
    ]);

} catch (Throwable $e) {
    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);
}
