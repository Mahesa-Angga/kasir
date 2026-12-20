<?php
// page/update_kadaluarsa.php

header('Content-Type: application/json');

// Include or require your database connection file here
// Example:
// require_once '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['id_menu']) && isset($_POST['kadaluarsa'])) {
        $id_menu = intval($_POST['id_menu']);
        $kadaluarsa = $_POST['kadaluarsa']; // Expect yyyy-mm-dd format

        // Validate date format
        $date_obj = DateTime::createFromFormat('Y-m-d', $kadaluarsa);
        if (!$date_obj || $date_obj->format('Y-m-d') !== $kadaluarsa) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Format tanggal kadaluarsa salah']);
            exit;
        }

        // Connect to database
        // Adjust or reuse your existing $koneksi connection:
        include '../koneksi.php'; // Adjust path accordingly

        // Prepare statement to prevent SQL injection
        $stmt = $koneksi->prepare("UPDATE menu SET kadaluarsa = ?, updated_at = NOW() WHERE id_menu = ?");
        if (!$stmt) {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Gagal menyiapkan query']);
            exit;
        }

        $stmt->bind_param('si', $kadaluarsa, $id_menu);

        if ($stmt->execute()) {
            http_response_code(200);
            echo json_encode(['status' => 'success', 'message' => 'Tanggal kadaluarsa berhasil diperbarui']);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Gagal memperbarui tanggal kadaluarsa']);
        }

        $stmt->close();
        $koneksi->close();

    } else {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Parameter tidak lengkap']);
    }
} else {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Metode request tidak diizinkan']);
}
?>

