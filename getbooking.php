<?php
session_start();
require_once 'db_connect.php';

$allBookings = [];

try {
    $stmt = $pdo->query("
        SELECT b.*, s.service_name, s.max_capacity,
        (SELECT COUNT(*) FROM bookings b2 
         WHERE b2.service_id = b.service_id 
         AND b2.booking_date = b.booking_date 
         AND b2.booking_time = b.booking_time) as total_booked
        FROM bookings b
        JOIN services s ON b.service_id = s.service_id
        ORDER BY b.booking_date ASC, b.booking_time ASC
    ");
    
    $dbBookings = $stmt->fetchAll();
    
    foreach ($dbBookings as $booking) {
        $allBookings[] = [
            'booking_id' => $booking['booking_id'],
            'name' => $booking['customer_name'],
            'email' => $booking['customer_email'],
            'service' => $booking['service_name'],
            'date' => $booking['booking_date'],
            'time' => date("g:i A", strtotime($booking['booking_time'])),
            'spots_taken' => $booking['total_booked'],
            'max_capacity' => $booking['max_capacity']
        ];
    }
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
    exit;
}

header('Content-Type: application/json');
echo json_encode($allBookings);
?>