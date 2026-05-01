<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Satisfaction Survey</title>
    <link rel="stylesheet" href="style5.css">
</head>
<body>
    <div class="survey-container">
        <h2>User Satisfaction Survey</h2>
        <form action="survey.php" method="post">
          <div class="question">
            <label>Name:</label>
            <input type="text" name="name" placeholder="Enter your name">
          </div>
          <div class="question">
            <label>How satisfied are you with our service?</label>
            <div class="options">
              <label><input type="radio" name="satisfaction" value="very_satisfied"> Very Satisfied</label>
              <label><input type="radio" name="satisfaction" value="satisfied"> Satisfied</label>
              <label><input type="radio" name="satisfaction" value="neutral"> Neutral</label>
              <label><input type="radio" name="satisfaction" value="unsatisfied"> Unsatisfied</label>
              <label><input type="radio" name="satisfaction" value="very_unsatisfied"> Very Unsatisfied</label>
            </div>
          </div>
    
          <div class="question">
            <label>Would you recommend us to others?</label>
            <div class="options">
              <label><input type="radio" name="recommend" value="yes"> Yes</label>
              <label><input type="radio" name="recommend" value="no"> No</label>
            </div>
          </div>
    
          <div class="question">
            <label>Additional comments:</label>
            <textarea name="comment" placeholder="Your feedback..."></textarea>
          </div>
    
          <button type="submit">Submit</button>
        </form>
      </div>
</body>
</html>

<?php
session_start();

if (!isset($_SESSION['user_ID'])) {
    //echo "You must be logged in to submit a survey.";
    header("Location: login.php");
    exit;
}

include("database.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = filter_input(INPUT_POST, "name", FILTER_SANITIZE_SPECIAL_CHARS);
    $satisfaction = filter_input(INPUT_POST, "satisfaction", FILTER_SANITIZE_SPECIAL_CHARS);
    $recommend = filter_input(INPUT_POST, "recommend", FILTER_SANITIZE_SPECIAL_CHARS);
    $comment = filter_input(INPUT_POST, "comment", FILTER_SANITIZE_SPECIAL_CHARS);
    $user_ID = $_SESSION['user_ID'];

    if ($name && $satisfaction && $recommend) {
        $stmt = $conn->prepare("INSERT INTO survey (name, satisfaction, recommendation, comment, user_ID) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssi", $name, $satisfaction, $recommend, $comment, $user_ID);
        $stmt->execute();
        $stmt->close();
        echo "<p style='color:green;text-align:center;'>Thank you for your feedback!</p>";
    } else {
        echo "<p style='color:red;text-align:center;'>Please answer all required questions.</p>";
    }
}
?>