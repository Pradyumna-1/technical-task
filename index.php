

<?php

$host="localhost";
$user="root";
$pass="";
$dbname="contact_db";

$conn=new mysqli($host,$user,$pass,$dbname);

if ($conn->connect_error) {
    die("Connection failed". $conn->connect_err);
}

$success="";
$error="";

// Submit form logic

if($_SERVER["REQUEST_METHOD"]==="POST"){

    $name=trim($_POST["name"]);
    $email=trim($_POST["email"]);
    $phone=trim($_POST["phone"]);
    $message=trim($_POST["message"]);


        // Validation
    if (empty($name) || empty($email) || empty($phone) || empty($message)) {
        $error = "All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format!";
    } else {
      
$stmt = $conn->prepare("INSERT INTO contact_form (name, email, phone, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $phone, $message);

    if ($stmt->execute()) {
        header("Location: view.php");
        exit();

    } else {
        $error = "Failed to submit data!";
    }

    $stmt->close();
}
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>


    <?php if ($success) echo "<p style='color:green;text-align:center;'>$success</p>"; ?>
    <?php if ($error) echo "<p style='color:red;text-align:center;'>$error</p>"; ?>
    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" class="form-container">
        
        <div class="submit-form">
            <h2>Contact Form</h2>
            <label for="name">Name
            </label>
            <input type="text" placeholder="Enter your name" name="name">

            <label for="email">Email
            </label>
            <input type="email" placeholder="Enter your email" name="email">

            <label for="phone">Phone
            </label>
            <input type="tel" placeholder="Enter your phone" name="phone">

            <label for="message">Message

            </label>
            <textarea name="message" placeholder="Write your Message here..." id="message" rows="10"></textarea>
            <div class="btn">

                <button type="submit">Submit</button>
                <button type="reset">Reset</button>
            </div>
        </div>
    </form>
</body>

</html>

