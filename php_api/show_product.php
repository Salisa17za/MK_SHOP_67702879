<?php
// เชื่อมต่อฐานข้อมูล
include 'condb.php';
header("Content-Type: application/json; charset=UTF-8");

try {
    $method = $_SERVER['REQUEST_METHOD'];

    if ($method == 'GET') {
        // ✅ ดึงข้อมูลสินค้า พร้อมชื่อหมวดหมู่
        $sql = "SELECT 
                    p.product_id,
                    p.product_name,
                    p.price,
                    p.image,
                    c.category_name
                FROM products p
                LEFT JOIN category c ON p.category_id = c.category_id
                ORDER BY p.product_id DESC";

        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            "success" => true,
            "data" => $data
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Invalid request method"
        ]);
    }

} catch (PDOException $e) {
    echo json_encode([
        "success" => false,
        "message" => "Database error: " . $e->getMessage()
    ]);
}
?>
