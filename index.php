<?php
// index.php
include "config.php"; // [cite: 164]

$error = "";
$success = "";

// --- CREATE OPERATION (Form Submission & Validation) ---
if (isset($_POST['submit'])) { // [cite: 166]
    // Server-side validation [cite: 198]
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);

    if (empty($name) || empty($email) || empty($message)) {
        $error = "All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) { // Valid email format [cite: 199]
        $error = "Invalid email format!";
    } else {
        // Prevent SQL Injection
        $name = $conn->real_escape_string($name);
        $email = $conn->real_escape_string($email);
        $message = $conn->real_escape_string($message);

        // INSERT Query [cite: 168-169]
        $sql = "INSERT INTO feedback (name, email, message) VALUES ('$name', '$email', '$message')";
        
        if ($conn->query($sql) === TRUE) {
            $success = "Feedback submitted successfully!";
            // Redirect to avoid form resubmission on refresh
            header("Location: index.php");
            exit();
        } else {
            $error = "Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback System</title>
    <link rel="stylesheet" href="style.css"> </head>
<body>
    <div class="container">
        <div class="form-section">
            <h2>Submit Your Feedback</h2>
            
            <?php if(!empty($error)) echo "<div class='alert error'>$error</div>"; ?>
            <?php if(!empty($success)) echo "<div class='alert success'>$success</div>"; ?>

            <form action="index.php" method="POST">
                <label>Name:</label>
                <input type="text" name="name" placeholder="Enter your name">

                <label>Email:</label>
                <input type="text" name="email" placeholder="Enter your email">

                <label>Feedback Message:</label>
                <textarea name="message" rows="4" placeholder="Write your feedback here..."></textarea>

                <button type="submit" name="submit">Submit Feedback</button>
            </form>
        </div>

        <div class="table-section">
            <h2>All Feedback Entries</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Message</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // SELECT Query [cite: 172-174]
                    $sql = "SELECT * FROM feedback ORDER BY id DESC";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo "<tr>
                                    <td>{$row['id']}</td>
                                    <td>" . htmlspecialchars($row['name']) . "</td>
                                    <td>" . htmlspecialchars($row['email']) . "</td>
                                    <td>" . htmlspecialchars($row['message']) . "</td>
                                    <td>
                                        <a href='delete.php?id={$row['id']}' class='btn-delete' onclick='return confirm(\"Are you sure you want to delete this?\")'>Delete</a> </td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' style='text-align:center;'>No feedback found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html> 