<?php
session_start();

// Database connection
require_once __DIR__ . '/frostella_admin/config/database.php';

$message = "";
$messageType = "";

// CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $firstname  = trim($_POST['firstname'] ?? '');
    $lastname   = trim($_POST['lastname'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $phonenumber = trim($_POST['phonenumber'] ?? '');
    $address    = trim($_POST['address'] ?? '');
    $city       = trim($_POST['city'] ?? '');
    $postalcode = trim($_POST['postalcode'] ?? '');
    $country    = trim($_POST['country'] ?? '');
    $state      = trim($_POST['state'] ?? '');
    $password   = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    try {

        // CSRF validation
        if (
            !isset($_POST['csrf_token']) ||
            !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
        ) {
            throw new Exception("Invalid form request. Please refresh the page.");
        }

        // Required fields
        if (
            empty($firstname) || empty($lastname) ||
            empty($email) || empty($phonenumber) ||
            empty($city) || empty($country) ||
            empty($password) || empty($confirm_password)
        ) {
            throw new Exception("Please fill all required fields.");
        }

        // Email validation
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Please enter a valid email address.");
        }

        // Phone validation
        if (!preg_match('/^[0-9]{10}$/', $phonenumber)) {
            throw new Exception("Phone number must contain exactly 10 digits.");
        }

        // Password validation
        if (strlen($password) < 8) {
            throw new Exception("Password must be at least 8 characters long.");
        }

        if ($password !== $confirm_password) {
            throw new Exception("Password and confirm password do not match.");
        }

        // Check duplicate email
        $checkEmail = $pdo->prepare(
            "SELECT id FROM users WHERE email = :email LIMIT 1"
        );

        $checkEmail->execute([':email' => $email]);

        if ($checkEmail->fetch()) {
            throw new Exception("This email is already registered. Please login.");
        }

        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Insert user
        $sql = "INSERT INTO users
                (
                    firstname,
                    lastname,
                    email,
                    phonenumber,
                    address,
                    city,
                    postalcode,
                    country,
                    state,
                    password
                )
                VALUES
                (
                    :firstname,
                    :lastname,
                    :email,
                    :phonenumber,
                    :address,
                    :city,
                    :postalcode,
                    :country,
                    :state,
                    :password
                )";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':firstname'   => $firstname,
            ':lastname'    => $lastname,
            ':email'       => $email,
            ':phonenumber'=> $phonenumber,
            ':address'     => $address,
            ':city'        => $city,
            ':postalcode'  => $postalcode,
            ':country'     => $country,
            ':state'       => $state,
            ':password'    => $hashedPassword
        ]);

        // Success
        unset($_SESSION['csrf_token']);

        $_SESSION['register_success'] = "Registration successful! Please login.";

        header("Location: login.php");
        exit;

    } catch (PDOException $e) {

        if ($e->getCode() == 23000) {
            $message = "This email is already registered.";
        } else {
            $message = "Something went wrong. Please try again.";
        }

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
                    <h2 class="da-breadcrumb-title">Register</h2>
                    <ul class="da-breadcrumb-list">
                        <li class="da-breadcrumb-item">
                            <a href="index.php">Home</a>
                        </li>
                        <li><i class="ri-arrow-right-double-fill"></i></li>
                        <li class="da-breadcrumb-item active">Register</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Register Section -->
<section class="da-register padding-tb-40">
    <div class="container">

        <div class="row">
            <div class="col-12">
                <div class="section-title">
                    <div class="section-detail">
                        <h2 class="da-title">Create Your Account<span></span></h2>
                        <p>Join Cravella and enjoy delicious bakery treats.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="da-register-wrapper">
                <div class="da-register-container">
                    <div class="da-register-form">

                        <?php if (!empty($message)): ?>
                        <div class="alert alert-<?php echo htmlspecialchars($messageType); ?>">
                            <?php echo htmlspecialchars($message); ?>
                        </div>
                        <?php endif; ?>

                        <form action="" method="POST">

                            <input type="hidden" name="csrf_token"
                                value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

                            <span class="da-register-wrap da-register-half">
                                <label>First Name *</label>
                                <input type="text" name="firstname" placeholder="Enter your first name"
                                    value="<?php echo htmlspecialchars($_POST['firstname'] ?? ''); ?>" maxlength="100"
                                    required>
                            </span>

                            <span class="da-register-wrap da-register-half">
                                <label>Last Name *</label>
                                <input type="text" name="lastname" placeholder="Enter your last name"
                                    value="<?php echo htmlspecialchars($_POST['lastname'] ?? ''); ?>" maxlength="100"
                                    required>
                            </span>

                            <span class="da-register-wrap da-register-half">
                                <label>Email *</label>
                                <input type="email" name="email" placeholder="Enter your email address"
                                    value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" maxlength="150"
                                    required>
                            </span>

                            <span class="da-register-wrap da-register-half">
                                <label>Phone Number *</label>
                                <input type="tel" name="phonenumber" placeholder="Enter 10 digit phone number"
                                    value="<?php echo htmlspecialchars($_POST['phonenumber'] ?? ''); ?>"
                                    pattern="[0-9]{10}" maxlength="10" inputmode="numeric" required>
                            </span>

                            <span class="da-register-wrap">
                                <label>Address</label>
                                <input type="text" name="address" placeholder="Enter your full address"
                                    value="<?php echo htmlspecialchars($_POST['address'] ?? ''); ?>" maxlength="255">
                            </span>

                            <span class="da-register-wrap da-register-half">
                                <label>City *</label>
                                <input type="text" name="city" placeholder="Enter your city"
                                    value="<?php echo htmlspecialchars($_POST['city'] ?? ''); ?>" maxlength="100"
                                    required>
                            </span>

                            <span class="da-register-wrap da-register-half">
                                <label>Post Code</label>
                                <input type="text" name="postalcode" placeholder="Enter postal code"
                                    value="<?php echo htmlspecialchars($_POST['postalcode'] ?? ''); ?>" maxlength="10">
                            </span>

                            <span class="da-register-wrap da-register-half">
                                <label>Country *</label>
                                <span class="da-rg-select-inner">
                                    <select name="country" id="da-select-country" class="da-register-select" required>
                                        <option value="">Select Country</option>
                                        <option value="India"
                                            <?php echo (($_POST['country'] ?? '') === 'India') ? 'selected' : ''; ?>>
                                            India</option>
                                        <option value="United States"
                                            <?php echo (($_POST['country'] ?? '') === 'United States') ? 'selected' : ''; ?>>
                                            United States</option>
                                        <option value="United Kingdom"
                                            <?php echo (($_POST['country'] ?? '') === 'United Kingdom') ? 'selected' : ''; ?>>
                                            United Kingdom</option>
                                        <option value="Canada"
                                            <?php echo (($_POST['country'] ?? '') === 'Canada') ? 'selected' : ''; ?>>
                                            Canada</option>
                                        <option value="Australia"
                                            <?php echo (($_POST['country'] ?? '') === 'Australia') ? 'selected' : ''; ?>>
                                            Australia</option>
                                    </select>
                                </span>
                            </span>

                            <span class="da-register-wrap da-register-half">
                                <label>Region / State</label>
                                <span class="da-rg-select-inner">
                                    <select name="state" id="da-select-state" class="da-register-select">
                                        <option value="">Select State</option>
                                        <?php
                                        $states = [
                                            "Uttar Pradesh", "Delhi", "Maharashtra",
                                            "Rajasthan", "Madhya Pradesh", "Bihar",
                                            "Haryana", "Punjab", "Gujarat",
                                            "West Bengal", "Karnataka", "Tamil Nadu"
                                        ];

                                        foreach ($states as $s):
                                        ?>
                                        <option value="<?php echo htmlspecialchars($s); ?>"
                                            <?php echo (($_POST['state'] ?? '') === $s) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($s); ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </span>
                            </span>

                            <span class="da-register-wrap da-register-half">
                                <label>Password *</label>
                                <input type="password" name="password" placeholder="Create password" minlength="8"
                                    required>
                            </span>

                            <span class="da-register-wrap da-register-half">
                                <label>Confirm Password *</label>
                                <input type="password" name="confirm_password" placeholder="Confirm password"
                                    minlength="8" required>
                            </span>

                            <span class="da-register-wrap da-register-btn">
                                <span>
                                    Already have an account?
                                    <a href="login.php">Login</a>
                                </span>

                                <button class="da-btn-1" type="submit">
                                    Register
                                </button>
                            </span>

                        </form>

                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<?php include "footer.php"; ?>