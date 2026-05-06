<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Success</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <h1>Registration Success</h1>
        <div class="data-display">
            <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $firstName = htmlspecialchars($_POST['first_name']);
                $lastName  = htmlspecialchars($_POST['last_name']);
                $dob       = htmlspecialchars($_POST['dob']);
                $gender    = htmlspecialchars($_POST['gender']);

                echo "<div class='data-row'><strong>First Name:</strong> $firstName</div>";
                echo "<div class='data-row'><strong>Last Name:</strong> $lastName</div>";
                echo "<div class='data-row'><strong>Date of Birth:</strong> $dob</div>";
                echo "<div class='data-row'><strong>Gender:</strong> $gender</div>";
            } else {
                header("Location: register.html");
                exit();
            }
            ?>
        </div>
        <a href="register.html" class="btn-back">← Back to Form</a>
    </div>
</body>
</html>