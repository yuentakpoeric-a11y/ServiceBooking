<?php
session_start();
require_once 'db_connect.php';
require_once 'cancelsendemail.php';

$response = ['success' => false, 'message' => ''];

if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST['booking_id'])) {
    $booking_id = $_POST['booking_id'];
    
    try {
        // Get booking details
        $stmt = $pdo->prepare("
            SELECT b.*, s.service_name 
            FROM bookings b
            JOIN services s ON b.service_id = s.service_id
            WHERE b.booking_id = ?
        ");
        $stmt->execute([$booking_id]);
        $booking = $stmt->fetch();
        
        if ($booking) {
            // Delete booking
            $stmt = $pdo->prepare("DELETE FROM bookings WHERE booking_id = ?");
            $stmt->execute([$booking_id]);
            
            $response['success'] = true;
            $response['message'] = "Booking cancelled";
            
            // Send email
            sendCancelEmail(
                $booking['customer_email'],
                $booking['customer_name'],
                $booking['service_name'],
                $booking['booking_date'],
                date("g:i A", strtotime($booking['booking_time']))
            );
        } else {
            $response['message'] = "Booking not found";
        }
    } catch (PDOException $e) {
        $response['message'] = "Error: " . $e->getMessage();
    }
} else {
    $response['message'] = "No booking ID provided";
}

header('Content-Type: application/json');
echo json_encode($response);
?>