<?php
function sendBookingEmail($to, $name, $service, $date, $time) {
    $subject = "Your Booking Confirmation - $service";
    
    $message = "Dear $name,\n\n";
    $message .= "Thank you for using our Service Booking System.\n\n";
    $message .= "Your Booking Details:\n";
    $message .= "----------------------------------------\n";
    $message .= "Service: $service\n";
    $message .= "Date: $date\n";
    $message .= "Time: $time\n";
    $message .= "----------------------------------------\n\n";
    $message .= "Please arrive on time. If you need to cancel, please do so at least 24 hours in advance.\n\n";
    $message .= "Best regards,\n";
    $message .= "Service Booking Team";
    
    $headers = "From: zikangguo@ln.hk\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    
    return @mail($to, $subject, $message, $headers);
}
?>