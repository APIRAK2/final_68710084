<?php
include 'final_db.php';
header("Content-Type: application/json; charset=UTF-8");

function uploadEmployeeImage() {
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

try {
    $method = $_SERVER['REQUEST_METHOD'];

    // ✅ ดึงข้อมูลพนักงานทั้งหมด
    if ($method === "GET") {
        $stmt = $conn->prepare("SELECT emp_id, first_name AS firstName, last_name AS lastName, address, phone, image, username FROM employees ORDER BY emp_id DESC");
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(["success" => true, "data" => $result]);
    }

    // ✅ เพิ่มข้อมูลพนักงาน
    elseif ($method === "POST") {
        // รองรับ JSON เดิม และ FormData ที่มีรูปภาพ
        $contentType = $_SERVER["CONTENT_TYPE"] ?? '';

        if (stripos($contentType, "application/json") !== false) {
            $data = json_decode(file_get_contents("php://input"), true);
        } else {
            $data = $_POST;
        }

        // อัปเดตข้อมูล (FormData จากหน้า CRUD)
        if (($data["action"] ?? "") === "update") {
            if (empty($data["emp_id"]) || empty($data["firstName"]) || empty($data["lastName"]) || empty($data["username"])) {
                echo json_encode(["success" => false, "message" => "กรุณากรอกข้อมูลพนักงานให้ครบ"]);
                exit;
            }

            $filename = uploadEmployeeImage();
            $sql = "UPDATE employees SET first_name = :firstName, last_name = :lastName,
                    address = :address, phone = :phone, username = :username";
            if ($filename !== null) {
                $sql .= ", image = :image";
            }
            if (!empty($data["password"])) {
                $sql .= ", password = :password";
            }
            $sql .= " WHERE emp_id = :id";

            $stmt = $conn->prepare($sql);
            $params = [
                ":firstName" => $data["firstName"],
                ":lastName" => $data["lastName"],
                ":address" => ($data["address"] ?? "") !== "" ? $data["address"] : null,
                ":phone" => ($data["phone"] ?? "") !== "" ? $data["phone"] : null,
                ":username" => $data["username"],
                ":id" => (int) $data["emp_id"]
            ];
            if ($filename !== null) $params[":image"] = $filename;
            if (!empty($data["password"])) $params[":password"] = password_hash($data["password"], PASSWORD_BCRYPT);
            $stmt->execute($params);
            echo json_encode(["success" => true, "message" => "แก้ไขข้อมูลพนักงานเรียบร้อย"]);
            exit;
        }

        // ตรวจสอบค่าว่าง
        if (empty($data["firstName"]) || empty($data["lastName"]) || empty($data["username"]) || empty($data["password"])) {
            echo json_encode(["success" => false, "message" => "กรุณากรอกข้อมูลให้ครบ"]);
            exit;
        }

        // เข้ารหัสรหัสผ่าน
        $password_hash = password_hash($data["password"], PASSWORD_BCRYPT);

        // เพิ่มข้อมูลพนักงาน
        $filename = uploadEmployeeImage();
        $stmt = $conn->prepare("INSERT INTO employees (first_name, last_name, address, phone, image, username, password)
                VALUES (:firstName, :lastName, :address, :phone, :image, :username, :password)");
        $stmt->execute([
            ":firstName" => $data["firstName"],
            ":lastName" => $data["lastName"],
            ":address" => ($data["address"] ?? "") !== "" ? $data["address"] : null,
            ":phone" => ($data["phone"] ?? "") !== "" ? $data["phone"] : null,
            ":image" => $filename,
            ":username" => $data["username"],
            ":password" => $password_hash
        ]);

        echo json_encode(["success" => true, "message" => "เพิ่มข้อมูลพนักงานเรียบร้อย"]);
    }

    // ✅ แก้ไขข้อมูล
    elseif ($method === "PUT") {
        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data["emp_id"])) {
            echo json_encode(["success" => false, "message" => "ไม่พบค่า emp_id"]);
            exit;
        }

        $emp_id = intval($data["emp_id"]);
        if (empty($data["firstName"]) || empty($data["lastName"]) || empty($data["username"])) {
            echo json_encode(["success" => false, "message" => "กรุณากรอกชื่อ นามสกุล และชื่อผู้ใช้"]);
            exit;
        }

        if (!empty($data["password"])) {
            $password_hash = password_hash($data["password"], PASSWORD_BCRYPT);
            $sql = "UPDATE employees 
                    SET first_name = :firstName, 
                        last_name = :lastName, 
                        address = :address,
                        phone = :phone, 
                        username = :username,
                        password = :password
                    WHERE emp_id = :id";
        } else {
            $sql = "UPDATE employees 
                    SET first_name = :firstName, 
                        last_name = :lastName, 
                        address = :address,
                        phone = :phone, 
                        username = :username
                    WHERE emp_id = :id";
        }

        $stmt = $conn->prepare($sql);
        $stmt->bindParam(":firstName", $data["firstName"]);
        $stmt->bindParam(":lastName", $data["lastName"]);
        $address = $data["address"] ?? null;
        $stmt->bindParam(":address", $address);
        $phone = $data["phone"] ?? null;
        $stmt->bindParam(":phone", $phone);
        $stmt->bindParam(":username", $data["username"]);
        if (!empty($data["password"])) {
            $stmt->bindParam(":password", $password_hash);
        }
        $stmt->bindParam(":id", $emp_id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            echo json_encode(["success" => true, "message" => "แก้ไขข้อมูลเรียบร้อย"]);
        } else {
            echo json_encode(["success" => false, "message" => "ไม่สามารถแก้ไขข้อมูลได้"]);
        }
    }

    // ✅ ลบข้อมูล
    elseif ($method === "DELETE") {
        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data["emp_id"])) {
            echo json_encode(["success" => false, "message" => "ไม่พบค่า customer_id"]);
            exit;
        }

        $stmt = $conn->prepare("DELETE FROM employees WHERE emp_id = :id");
        $stmt->bindParam(":id", $data["emp_id"], PDO::PARAM_INT);

        if ($stmt->execute()) {
            echo json_encode(["success" => true, "message" => "ลบข้อมูลเรียบร้อย"]);
        } else {
            echo json_encode(["success" => false, "message" => "ไม่สามารถลบข้อมูลได้"]);
        }
    }

    else {
        echo json_encode(["success" => false, "message" => "Method ไม่ถูกต้อง"]);
    }

} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
?>
