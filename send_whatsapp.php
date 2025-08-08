<?php
include 'config.php';

if (isset($_GET['booking_id']) && isset($_GET['template_id'])) {
    $booking_id = $_GET['booking_id'];
    $template_id = $_GET['template_id'];

    // 1. Ambil data booking dan user
    $booking_sql = "
        SELECT b.id, b.total_price, u.full_name, u.phone_number
        FROM bookings b
        JOIN users u ON b.user_id = u.id
        WHERE b.id = ?
    ";
    $stmt = $conn->prepare($booking_sql);
    $stmt->bind_param("i", $booking_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $booking = $result->fetch_assoc();

    // 2. Ambil konten template
    $template_sql = "SELECT content FROM message_templates WHERE id = ?";
    $stmt = $conn->prepare($template_sql);
    $stmt->bind_param("i", $template_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $template = $result->fetch_assoc();

    if ($booking && $template) {
        // 3. Ganti variabel di template dengan data booking
        $message = $template['content'];
        $message = str_replace('{nama_pelanggan}', $booking['full_name'], $message);
        $message = str_replace('{booking_id}', $booking['id'], $message);
        $message = str_replace('{total_harga}', 'Rp' . number_format($booking['total_price']), $message);
        
        $target_number = $booking['phone_number'];

        // 4. Kirim ke API Fonnte
        $curl = curl_init();
        curl_setopt_array($curl, array(
          CURLOPT_URL => 'https://api.fonnte.com/send',
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS => array(
            'target' => $target_number,
            'message' => $message
           ),
          CURLOPT_HTTPHEADER => array(
            'Authorization: ' . FONNTE_API_KEY
          ),
        ));

        $response = curl_exec($curl);
        curl_close($curl);
        
        // Redirect kembali ke halaman booking dengan status
        header("Location: bookings.php?send_status=success&response=" . urlencode($response));
        exit();
    }
}

header("Location: bookings.php?send_status=error");
exit();

?>