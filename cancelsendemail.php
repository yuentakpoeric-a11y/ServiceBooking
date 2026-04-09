<?php
function sendCancelEmail($to, $name, $service, $date, $time) {
    $subject = "Booking Cancellation Confirmation - $service";
    
    $message = "Dear $name,\n\n";
    $message .= "Your booking has been successfully cancelled.\n\n";
    $message .= "Cancelled Booking Details:\n";
    $message .= "----------------------------------------\n";
    $message .= "Service: $service\n";
    $message .= "Date: $date\n";
    $message .= "Time: $time\n";
    $message .= "----------------------------------------\n\n";
    $message .= "We hope to serve you again in the future.\n\n";
    $message .= "Best regards,\n";
    $message .= "Service Booking Team";
    
    $headers = "From: zikangguo@ln.hk\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    
    return @mail($to, $subject, $message, $headers);
}
?>