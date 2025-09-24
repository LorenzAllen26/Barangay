<?php
include 'ai_functions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_input = $_POST['input'];
    $response = chatbot_response($user_input, null);
} else {
    $response = chatbot_response('', null);
}
?>
<form method="POST">
    <p>Chatbot: <?php echo $response; ?></p>
    <input type="text" name="input">
    <button type="submit">Send</button>
</form>