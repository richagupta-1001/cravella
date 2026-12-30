<?php
session_start();

// Database connection
require_once __DIR__ . '/frostella_admin/config/database.php';
 
// Already logged-in customer
if (isset($_SESSION['customer_id'])) {
    header("Location: index.php");
    exit;
}

$message = "";
$messageType = "";

// Login form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    try {

        // Validate fields
        if (empty($email) || empty($password)) {
            throw new Exception("Please enter email and password.");
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Please enter a valid email address.");
        }

        // Fetch registered user
        $sql = "SELECT id, firstname, lastname, email, password, status
                FROM users
                WHERE email = :email
                LIMIT 1";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':email' => $email
        ]);

        $customer = $stmt->fetch(PDO::FETCH_ASSOC);

        // Check user exists
        if (!$customer) {
            throw new Exception("Invalid email address or password.");
        }

        // Check password
        if (!password_verify($password, $customer['password'])) {
            throw new Exception("Invalid email address or password.");
        }

        // Check account status
        if (strtolower(trim($customer['status'])) !== 'active') {
    throw new Exception("Your account is inactive. Please contact support.");
}

        // Regenerate session ID
        session_regenerate_id(true);

        // Store customer details in session
        $_SESSION['customer_id'] = $customer['id'];

        $_SESSION['customer_name'] = trim(
            $customer['firstname'] . ' ' . $customer['lastname']
        );

        $_SESSION['customer_email'] = $customer['email'];

        // Redirect to homepage
        header("Location: index.php");
        exit;

    } catch (PDOException $e) {

        $message = "Something went wrong. Please try again.";
        $messageType = "danger";

    } catch (Exception $e) {

        $message = $e->getMessage();
        $messageType = "danger";
    }
}

// Header
include "header.php";
?>

<!-- Breadcrumb -->
<section class="da-breadcrumb-2 margin-b-50">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="da-breadcrumb-inner">

                    <h2 class="da-breadcrumb-title">Login</h2>

                    <ul class="da-breadcrumb-list">
                        <li class="da-breadcrumb-item">
                            <a href="index.php">Home</a>
                        </li>

                        <li>
                            <i class="ri-arrow-right-double-fill"></i>
                        </li>

                        <li class="da-breadcrumb-item active">
                            Login
                        </li>
                    </ul>

                </div>
            </div>
        </div>
    </div>
</section>

<!-- Login Section -->
<section class="da-login padding-tb-40">
    <div class="container">

        <div class="row">
            <div class="col-12">

                <div class="section-title">
                    <div class="section-detail">
                        <h2 class="da-title">Login</h2>
                        <p>
                            Get access to your Orders, Wishlist and Recommendations.
                        </p>
                    </div>
                </div>

            </div>
        </div>

        <div class="da-login-content">

            <!-- Login Image -->
            <div class="da-login-box d-n-991">
                <div class="da-login-img">
                    <img src="assets/img/login.png" alt="Cravella Login">
                </div>
            </div>

            <!-- Login Form -->
            <div class="da-login-box">

                <div class="da-login-wrapper">
                    <div class="da-login-container">
                        <div class="da-login-form">

                            <!-- Error Message -->
                            <?php if (!empty($message)): ?>
                            <div class="alert alert-<?php echo htmlspecialchars($messageType); ?>">
                                <?php echo htmlspecialchars($message); ?>
                            </div>
                            <?php endif; ?>

                            <!-- Registration Success -->
                            <?php if (isset($_SESSION['register_success'])): ?>

                            <div class="alert alert-success">
                                <?php
                                    echo htmlspecialchars($_SESSION['register_success']);
                                    unset($_SESSION['register_success']);
                                    ?>
                            </div>

                            <?php endif; ?>

                            <!-- Password Reset Success -->
                            <?php if (isset($_GET['reset']) && $_GET['reset'] === 'success'): ?>

                            <div class="alert alert-success">
                                Password updated successfully!
                                Please login with your new password.
                            </div>

                            <?php endif; ?>

                            <form action="" method="POST">

                                <!-- Email -->
                                <span class="da-login-wrap">

                                    <label>Email Address *</label>

                                    <input type="email" name="email" placeholder="Enter your email..."
                                        value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" maxlength="150"
                                        required>

                                </span>

                                <!-- Password -->
                                <span class="da-login-wrap">

                                    <label>Password *</label>

                                    <input type="password" name="password" placeholder="Enter your password" required>

                                </span>

                                <!-- Login Button -->
                                <span class="da-login-wrap da-login-btn m-t-30">

                                    <span>
                                        Don't have an account?
                                        <a href="register.php">Create Account</a>
                                    </span>

                                    <button class="da-btn-1 btn" type="submit">
                                        Login
                                    </button>

                                </span>

                            </form>

                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</section>

<?php include "footer.php"; ?>