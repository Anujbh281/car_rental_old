<?php
/**
 * User Login Page
 * 
 * This page handles user authentication
 * Users enter their email and password to access the system
 * Upon successful login, a session is created and user is redirected to cars page
 */

// Include database connection file
// This gives us access to the $conn variable for database queries
require_once 'config/db.php';

// Initialize empty variables for messages
$error = '';  // Will store error messages if login fails
$msg = '';    // Will store success messages (currently unused but good practice)

// Check if the login form was submitted
// isset() checks if the 'login' button was clicked
if (isset($_POST['login'])) {
    
    // Retrieve and sanitize user input from the form
    // $_POST is an array containing all form data submitted via POST method
    // trim() removes whitespace from beginning and end of string
    // mysqli_real_escape_string() prevents SQL injection by escaping special characters
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = trim($_POST['password']); // Password is not escaped yet (we'll hash it)
    
    // Validate that both fields are filled
    // empty() checks if a variable is empty (null, false, '', 0, etc.)
    if (empty($email) || empty($password)) {
        // If either field is empty, set error message
        $error = 'Please fill in all fields.';
    } else {
        // Both fields are filled - proceed with database query
        
        // SQL query to find user with matching email
        // We only select one user with LIMIT 1 for efficiency
        $sql = "SELECT * FROM user WHERE email='$email' LIMIT 1";
        
        // Execute the query and store result
        // mysqli_query() sends the SQL query to the database
        $result = mysqli_query($conn, $sql);
        
        // Check if exactly one user was found
        // mysqli_num_rows() returns the number of rows returned by the query
        if (mysqli_num_rows($result) === 1) {
            // User exists - fetch their data as an associative array
            // mysqli_fetch_assoc() converts the database row into a PHP array
            // Example: ['user_id' => 1, 'name' => 'John', 'email' => '...', etc.]
            $user = mysqli_fetch_assoc($result);
            
            // Verify the entered password against the hashed password in database
            // password_verify() compares plain text password with bcrypt hash
            // It returns true if they match, false otherwise
            if (password_verify($password, $user['password'])) {
                // Password is correct - create session and log the user in
                
                // Store user information in session variables
                // These variables will persist across pages until logout
                $_SESSION['user_id'] = $user['user_id'];       // Unique user ID
                $_SESSION['user_name'] = $user['name'];        // User's full name
                $_SESSION['user_email'] = $user['email'];      // User's email
                
                // Redirect user to the cars browsing page
                // header() sends an HTTP header to the browser
                // Location header tells browser to navigate to a new page
                header("Location: user/cars.php");
                
                // exit() stops script execution after redirect
                // This prevents any code below from running
                exit();
                
            } else {
                // Password is incorrect - set error message
                $error = 'Invalid email or password.';
            }
        } else {
            // No user found with that email - set error message
            // We use the same message as wrong password for security
            // This prevents attackers from knowing if an email exists in our system
            $error = 'Invalid email or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Car Rental Nepal</title>
    <!-- Bootstrap CSS for styling -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Custom CSS file -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- Include header navigation (contains logo, menu links) -->
<?php include 'includes/header.php'; ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <!-- Login Card -->
            <div class="card shadow-lg border-0 rounded-lg">
                <!-- Card Header -->
                <div class="card-header bg-gradient-primary text-white text-center">
                    <h3 class="mb-0">
                        <i class="fas fa-sign-in-alt mr-2"></i>User Login
                    </h3>
                </div>
                
                <!-- Card Body -->
                <div class="card-body p-4">
                    
                    <!-- Display error message if login failed -->
                    <?php if ($error): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle mr-2"></i><?php echo $error; ?>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Login Form -->
                    <!-- method="POST" sends data securely in HTTP body (not visible in URL) -->
                    <!-- action="" submits form to the same page (login.php) -->
                    <form method="POST" action="">
                        
                        <!-- Email Input Field -->
                        <div class="form-group">
                            <label for="email">
                                <i class="fas fa-envelope mr-1"></i>Email Address
                            </label>
                            <!-- type="email" provides browser validation for email format -->
                            <!-- required attribute prevents form submission if empty -->
                            <!-- name="email" is the key used in $_POST['email'] -->
                            <input type="email" 
                                   class="form-control" 
                                   id="email" 
                                   name="email" 
                                   placeholder="Enter your email" 
                                   required>
                        </div>
                        
                        <!-- Password Input Field -->
                        <div class="form-group">
                            <label for="password">
                                <i class="fas fa-lock mr-1"></i>Password
                            </label>
                            <!-- type="password" hides the entered characters -->
                            <input type="password" 
                                   class="form-control" 
                                   id="password" 
                                   name="password" 
                                   placeholder="Enter your password" 
                                   required>
                        </div>
                        
                        <!-- Submit Button -->
                        <!-- type="submit" sends the form data to the server -->
                        <!-- name="login" is checked in PHP using isset($_POST['login']) -->
                        <button type="submit" name="login" class="btn btn-primary btn-block btn-lg">
                            <i class="fas fa-sign-in-alt mr-2"></i>Login
                        </button>
                    </form>
                    
                    <!-- Divider -->
                    <hr class="my-4">
                    
                    <!-- Link to Registration Page -->
                    <p class="text-center mb-0">
                        Don't have an account? 
                        <a href="register.php" class="text-primary font-weight-bold">
                            Register here
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Include footer -->
<?php include 'includes/footer.php'; ?>

</body>
</html>
