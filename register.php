<?php
include 'header.php';
include 'ai_functions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = [
        'full_name' => $_POST['full_name'],
        'address' => $_POST['address'],
        'email' => $_POST['email'],
    ];
    $errors = validate_data($data);
    
    if (detect_duplicate($pdo, $data['full_name'], $data['address'])) {
        $errors[] = "Possible duplicate entry detected.";
    }
    
    if (empty($errors)) {
        $username = $_POST['username'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare("INSERT INTO users (username, password, full_name, address, email) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$username, $password, $data['full_name'], $data['address'], $data['email']]);
        
        $_SESSION['user_id'] = $pdo->lastInsertId();
        header('Location: index.php');
    } else {
        echo '<div style="color: red;">' . implode("<br>", $errors) . '</div>';
    }
}
?>

<form method="POST">
    <label>Username: <input type="text" name="username" required></label><br>
    <label>Password: <input type="password" name="password" required></label><br>
    <label>Full Name: <input type="text" name="full_name" required></label><br>
    <label>Address: <input type="text" name="address" required></label><br>
    <label>Email: <input type="email" name="email" required></label><br>
    <button type="submit">Register</button>
</form>

</body>
</html>