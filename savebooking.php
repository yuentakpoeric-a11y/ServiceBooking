<?php
session_start();
require_once 'sendemail.php';
require_once 'db_connect.php';

$response = ['success' => false, 'message' => ''];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $service = $_POST['service'] ?? '';
    $date = $_POST['date'] ?? '';
    $time = $_POST['timeslot'] ?? '';
    
    $errors = [];
    
    if (empty($name)) {
        $errors[] = "Name is required";
    }
    
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    if (empty($service)) {
        $errors[] = "Please select a service";
    }
    
    if (empty($date)) {
        $errors[] = "Please select a date";
    } elseif ($date < date('Y-m-d')) {
        $errors[] = "Cannot book past dates";
    }
    
    if (empty($time)) {
        $errors[] = "Please select a time";
    }
    
    if (empty($errors)) {
        try {
            // Get service_id and max_capacity
            $stmt = $pdo->prepare("SELECT service_id, max_capacity FROM services WHERE service_name = ?");
            $stmt->execute([$service]);
            $serviceData = $stmt->fetch();
            
            if (!$serviceData) {
                $response['message'] = "Invalid service selected";
                echo json_encode($response);
                exit;
            }
            
            $service_id = $serviceData['service_id'];
            $max_capacity = $serviceData['max_capacity'];
            
            // Count how many people already booked this slot
            $time_24h = date("H:i:s", strtotime($time));
            $stmt = $pdo->prepare("
                SELECT COUNT(*) as booked_count 
                FROM bookings 
                WHERE service_id = ? AND booking_date = ? AND booking_time = ?
            ");
            $stmt->execute([$service_id, $date, $time_24h]);
            $result = $stmt->fetch();
            $booked_count = $result['booked_count'];
            
            // Check if slot is full
            if ($booked_count >= $max_capacity) {
                $response['message'] = "This time slot is full (max $max_capacity people). Please choose another time.";
                echo json_encode($response);
                exit;
            }
            
            // Save to database
            $stmt = $pdo->prepare("INSERT INTO bookings (customer_name, customer_email, service_id, booking_date, booking_time) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $email, $service_id, $date, $time_24h]);
            
            // Also save to session
            if (!isset($_SESSION['bookings'])) {
                $_SESSION['bookings'] = [];
            }
            $_SESSION['bookings'][] = [
                'name' => $name,
                'email' => $email,
                'service' => $service,
                'date' => $date,
                'time' => $time
            ];
            
            sendBookingEmail($email, $name, $service, $date, $time);
            
            $remaining = $max_capacity - ($booked_count + 1);
            $response['success'] = true;
            $response['message'] = "$service booked on $date at $time. ($remaining spots left)";
            
        } catch (PDOException $e) {
            $response['message'] = "Database error: " . $e->getMessage();
        }
    } else {
        $response['message'] = implode(", ", $errors);
    }
}

header('Content-Type: application/json');
echo json_encode($response);
?>