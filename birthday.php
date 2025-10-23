<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$user = "Mariam"; // Your name here

// Step 1: Connect to Database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "testdb";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Step 2: Initialize variables
$comment = "";
$commentErr = "";
$successMessage = "";

// Step 3: Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $valid = true;

  // Validation
  if (empty($_POST["comment"])) {
    $commentErr = "Please write your birthday wish!";
    $valid = false;
  } else {
    $comment = trim($_POST["comment"]);
  }

  // Step 4: Insert into database if valid
  if ($valid) {
    $stmt = $conn->prepare("INSERT INTO users (comment) VALUES (?)");
    $stmt->bind_param("s", $comment);

    if ($stmt->execute()) {
      $successMessage = "<p class='success'>🎉I'm so grateful for each and every one of you for taking the time to celebrate my special day with me 🎉❤. Your love, wishes, and presence mean the world to me 🙏. Thank you for making my birthday so special 🎂🎁!!</p>";
      $comment = ""; // clear field
    } else {
      echo "<p class='error'>Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
  }
}

// Step 5: Fetch all comments to display
$sql = "SELECT comment FROM users ORDER BY id DESC"; // newest first
$result = $conn->query($sql);

$conn->close();
?>

<style>
  body {
    font-family: 'Courier New', Courier, monospace;
    text-align: center;
    padding: 80px 20px;
    min-height: 100vh;
    margin: 0;
    background: linear-gradient(rgba(30, 60, 90, 0.4), rgba(30, 60, 90, 0.4)), 
                url('https://images.rawpixel.com/image_800/cHJpdmF0ZS9zdGF0aWMvaW1hZ2VzL3dlYnNpdGUvMjAyMy0wNC9ybTQ2N2JhdGNoNS1ibG9nYmFubmVyLTAwMy5qcGc.jpg') no-repeat center center fixed;
    background-size: cover;
    color: #f0f0f0;
  }

  h2 {
    color: white;
    font-size: 32px;
    text-shadow: 2px 2px 8px rgba(0,0,0,0.4);
    line-height: 1.6;
    max-width: 900px;
    margin: 0 auto 40px auto;
  }

  form {
    display: inline-block;
    background-color: rgba(70, 130, 180, 0.85); /* nice navy-blue overlay instead of black */
    padding: 30px 35px;
    border-radius: 20px;
    box-shadow: 0 12px 25px rgba(0,0,0,0.3);
    transition: transform 0.3s;
  }

  form:hover {
    transform: scale(1.02);
  }

  label {
    font-weight: bold;
    font-size: 18px;
    display: block;
    margin-bottom: 12px;
    color: #cceeff;
  }

  textarea {
    width: 100%;
    max-width: 400px;
    padding: 15px;
    border-radius: 15px;
    border: 2px solid #00aaff;
    font-size: 16px;
    font-family: 'Courier New', monospace;
    resize: none;
    transition: border-color 0.3s, box-shadow 0.3s, transform 0.2s;
  }

  textarea:focus {
    border-color: #00ffff;
    box-shadow: 0 0 12px #00ffff;
    outline: none;
    transform: scale(1.02);
  }

  button {
    background: linear-gradient(45deg, #00aaff, #004f9e);
    color: white;
    font-weight: bold;
    font-size: 16px;
    border: none;
    padding: 12px 30px;
    border-radius: 50px;
    cursor: pointer;
    margin-top: 15px;
    transition: transform 0.2s, box-shadow 0.3s;
  }

  button:hover {
    transform: scale(1.05);
    box-shadow: 0 0 15px #00cfff;
  }

  .success {
    color: #00ff00;
    font-weight: bold;
    margin-top: 15px;
    font-size: 18px;
  }

  .error {
    color: #ff3300;
    font-weight: bold;
    margin-top: 10px;
    font-size: 16px;
  }

  .comments-section {
    margin-top: 50px;
    max-width: 700px;
    margin-left: auto;
    margin-right: auto;
    background-color: rgba(135, 206, 250, 0.85); /* soft sky-blue overlay */
    padding: 25px;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    text-align: left;
    color:blue
  }

  .comment {
    background-color: rgba(173, 216, 230, 0.4); /* lighter blue for comments */
    padding: 12px 15px;
    margin-bottom: 15px;
    border-left: 5px solid #00aaff;
    border-radius: 10px;
    font-size: 16px;
    font-family: Arial, sans-serif;
    transition: transform 0.2s, box-shadow 0.2s;
  }

  .comment:hover {
    transform: scale(1.02);
    box-shadow: 0 3px 10px rgba(0,0,0,0.15);
  }
</style>


</head>
<body>

<h2>Today, I'm celebrating another year of life with love ❤, wisdom 🤓, understanding 💡, and wonderful health 🏥. I'm grateful to have people around me who are sharing in this special moment 🎉. Happy birthday to me! 🎂</h2>

<?php 
if ($commentErr) echo "<p class='error'>$commentErr</p>";
if ($successMessage) echo $successMessage;
?>

<form method="post" action="">
  <label>Share your birthday wishes with me! 🎂:</label><br>
  <textarea name="comment" rows="4" placeholder="Write your birthday wish here..."><?php echo htmlspecialchars($comment); ?></textarea><br><br>
  <button type="submit">Thanks for celebrating with me! 🎉</button>
</form>

<!-- Display all comments here -->
<div class="comments-section">
  <h3>Let's have it 🫴🫴</h3>
  <?php
  if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
      echo "<div class='comment'>" . htmlspecialchars($row['comment']) . "</div>";
    }
  } else {
    echo "<p>No birthday wishes yet. Be the first to leave one!</p>";
  }
  ?>
</div>

</body>
</html>
