<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Lookup Results</title>
  <link rel="stylesheet" href="styles/main.css">
</head>
<body>

<?php
// Set the request method
if ($_SERVER["REQUEST_METHOD"] === "POST") {

  // Velidate email address
  $email = trim($_POST["email"]);
  $email = filter_var($email, FILTER_SANITIZE_EMAIL);

  // Connect to my database
  $conn = mysqli_connect("localhost", "root", "mysql", "taus_data");

  if (!$conn) {
      echo "<div class='message'>Database connection failed.</div>";
      exit();
  }

  // Query the email in tbl_student
  $query = "SELECT firstName, lastName, email FROM tbl_student WHERE email = '$email'";
  $result = mysqli_query($conn, $query);

  echo "<div class='message'>";

  if ($result && mysqli_num_rows($result) > 0) {
      $row = mysqli_fetch_assoc($result);

      // Combine first and last name
      $fullName = $row['firstName'] . " " . $row['lastName'];

      echo "<p><strong>Email found!</strong></p>";
      echo "<p>Name: $fullName</p>";
      echo "<p>Email: " . $row['email'] . "</p>";
  } else {
      echo "<p>The email <strong>$email</strong> was not found, pleae enter a valid email address.</p>";
  }

  echo "</div>";

  mysqli_close($conn);

}
?>

<p><a href="index.php">Return to Search</a></p>

</body>
</html>
