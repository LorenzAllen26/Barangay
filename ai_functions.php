<?php
function validate_data($data) {
    // Rule-based AI validation
    $errors = [];
    if (!preg_match("/^[a-zA-Z ]+$/", $data['full_name'])) {
        $errors[] = "Invalid name format.";
    }
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email.";
    }
    if (strlen($data['address']) < 10) {
        $errors[] = "Address too short.";
    }
    return $errors;
}

function detect_duplicate($pdo, $full_name, $address) {
    // Simple AI duplicate detection using Levenshtein similarity
    $stmt = $pdo->prepare("SELECT full_name, address FROM users");
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($users as $user) {
        $name_sim = levenshtein($full_name, $user['full_name']);
        $addr_sim = levenshtein($address, $user['address']);
        if ($name_sim < 5 && $addr_sim < 10) { // Threshold for "similar"
            return true; // Duplicate detected
        }
    }
    return false;
}

function chatbot_response($user_input, $step) {
    // Simple state-based chatbot AI
    session_start();
    if (!isset($_SESSION['chat_step'])) $_SESSION['chat_step'] = 0;
    
    if ($user_input) {
        $_SESSION['chat_step']++;
    }
    
    switch ($_SESSION['chat_step']) {
        case 0:
            return "Welcome! What do you need help with? Type 'request' for clearance.";
        case 1:
            if (stripos($user_input, 'request') !== false) {
                return "Great! First, enter your full name.";
            }
            return "Sorry, I didn't understand. Try 'request'.";
        case 2:
            $_SESSION['full_name'] = $user_input;
            return "Now, enter your address.";
        case 3:
            $_SESSION['address'] = $user_input;
            return "Enter your email.";
        case 4:
            $_SESSION['email'] = $user_input;
            return "Enter the purpose of the request.";
        case 5:
            $_SESSION['purpose'] = $user_input;
            // Simulate submission
            // In real, insert to DB here
            unset($_SESSION['chat_step']);
            return "Request submitted! Track it in the dashboard.";
        default:
            unset($_SESSION['chat_step']);
            return "Chat reset. Start over.";
    }
}
?>