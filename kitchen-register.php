<?php
require_once "config.php";

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Get form data
    $name = trim($_POST["fullName"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $gender = trim($_POST["gender"] ?? "");
    $employeeId = trim($_POST["employeeId"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirmPassword"] ?? "";
    $shift = trim($_POST["shift"] ?? "");

    // 1. Check empty fields
    if (
        $name === "" ||
        $email === "" ||
        $phone === "" ||
        $gender === "" ||
        $employeeId === "" ||
        $password === "" ||
        $confirmPassword === "" ||
        $shift === ""
    ) {
        $message = "All fields are required.";
        $messageType = "error";
    }

    // 2. Validate email
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
        $messageType = "error";
    }

    // 3. Validate phone
    elseif (!preg_match("/^01[0-9]{9}$/", $phone)) {
        $message = "Phone number must be 11 digits and start with 01.";
        $messageType = "error";
    }

    // 4. Validate gender
    elseif (!in_array($gender, ["Male", "Female", "Other"], true)) {
        $message = "Invalid gender selection.";
        $messageType = "error";
    }

    // 5. Validate employee ID
    elseif (strlen($employeeId) > 50) {
        $message = "Employee ID is too long.";
        $messageType = "error";
    }

    // 6. Validate work shift
    elseif (!in_array($shift, ["morning", "evening"], true)) {
        $message = "Please select a valid work shift.";
        $messageType = "error";
    }

    // 7. Validate password length
    elseif (strlen($password) < 6) {
        $message = "Password must be at least 6 characters.";
        $messageType = "error";
    }

    // 8. Confirm password
    elseif ($password !== $confirmPassword) {
        $message = "Password and Confirm Password do not match.";
        $messageType = "error";
    }

    // 9. Check agreement
    elseif (!isset($_POST["agree"])) {
        $message = "You must agree to the terms and conditions.";
        $messageType = "error";
    }

    else {

        // 10. Check duplicate email or employee ID
        $checkSql = "SELECT staff_id
                     FROM kitchen_staff
                     WHERE email = ? OR employee_id = ?";

        $checkStmt = $conn->prepare($checkSql);

        $checkStmt->bind_param(
            "ss",
            $email,
            $employeeId
        );

        $checkStmt->execute();
        $checkStmt->store_result();

        if ($checkStmt->num_rows > 0) {

            $message = "Email or Employee ID already exists.";
            $messageType = "error";

        } else {

            // 11. Hash password
            $passwordHash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // 12. Insert into kitchen_staff table
            $sql = "INSERT INTO kitchen_staff
                    (
                        full_name,
                        email,
                        phone,
                        gender,
                        employee_id,
                        password_hash,
                        work_shift
                    )
                    VALUES (?, ?, ?, ?, ?, ?, ?)";

            $stmt = $conn->prepare($sql);

            $stmt->bind_param(
                "sssssss",
                $name,
                $email,
                $phone,
                $gender,
                $employeeId,
                $passwordHash,
                $shift
            );

            if ($stmt->execute()) {

                $message = "Registration successful! You can now login.";
                $messageType = "success";

            } else {

                $message = "Registration failed. Please try again.";
                $messageType = "error";
            }

            $stmt->close();
        }

        $checkStmt->close();
    }
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>FoodieRest | Kitchen Staff Registration</title>

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    />

    <link rel="stylesheet" href="kitchen-register.css" />
</head>

<body>

    <div class="auth-page">

        <!-- Left Side: Welcome Panel -->
        <section class="auth-left">

            <a href="index.html" class="logo">
                <img src="images/logo.svg" alt="FoodieRest logo" />
                <strong>Foodie<span>Rest</span></strong>
            </a>

            <h1>Join<br />FoodieRest</h1>

            <p>Create a staff account to manage cooking</p>

            <ul class="feature-list">
                <li><span class="icon">🥗</span> Fresh Ingredients</li>
                <li><span class="icon">⚡</span> Fast Service</li>
                <li><span class="icon">😋</span> Great Taste</li>
            </ul>

        </section>


        <!-- Right Side: Registration Form -->
        <section class="auth-right">

            <div class="auth-card">

                <span class="role-pill">Kitchen Staff</span>

                <h2>Kitchen Staff Registration</h2>

                <p class="sub">Fill in the form to create your account</p>


                <form
                    method="POST"
                    action="kitchen-register.php"
                    onsubmit="return validateRegister('kitchen');"
                    novalidate
                >

                    <!-- PHP Message -->
                    <?php if ($message !== ""): ?>

                        <p
                            id="formMessage"
                            class="form-message"
                            style="
                                display: block;
                                background-color: <?php echo $messageType === 'error' ? '#FEE2E2' : '#DCFCE7'; ?>;
                                color: <?php echo $messageType === 'error' ? '#B91C1C' : '#15803D'; ?>;
                            "
                        >
                            <?php echo htmlspecialchars($message); ?>
                        </p>

                    <?php else: ?>

                        <p id="formMessage" class="form-message"></p>

                    <?php endif; ?>


                    <!-- Personal Information -->
                    <fieldset>

                        <legend>Personal Information</legend>

                        <!-- Full Name -->
                        <div class="form-group">

                            <label for="fullName">Full Name</label>

                            <input
                                type="text"
                                id="fullName"
                                name="fullName"
                                placeholder="Enter your name"
                                value="<?php echo htmlspecialchars($_POST['fullName'] ?? ''); ?>"
                                required
                            />

                        </div>


                        <!-- Email and Phone -->
                        <div class="form-row">

                            <div class="form-group">

                                <label for="email">Email</label>

                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    placeholder="Enter your email"
                                    value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                                    required
                                />

                            </div>


                            <div class="form-group">

                                <label for="phone">Phone Number</label>

                                <input
                                    type="tel"
                                    id="phone"
                                    name="phone"
                                    placeholder="01XXXXXXXXX"
                                    pattern="01[0-9]{9}"
                                    value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>"
                                    required
                                />

                            </div>

                        </div>


                        <!-- Gender -->
                        <div class="form-group">

                            <label>Gender</label>

                            <div class="option-group">

                                <label for="male">

                                    <input
                                        type="radio"
                                        id="male"
                                        name="gender"
                                        value="Male"
                                        <?php echo (($_POST['gender'] ?? 'Male') === 'Male') ? 'checked' : ''; ?>
                                    />

                                    Male

                                </label>


                                <label for="female">

                                    <input
                                        type="radio"
                                        id="female"
                                        name="gender"
                                        value="Female"
                                        <?php echo (($_POST['gender'] ?? '') === 'Female') ? 'checked' : ''; ?>
                                    />

                                    Female

                                </label>


                                <label for="other">

                                    <input
                                        type="radio"
                                        id="other"
                                        name="gender"
                                        value="Other"
                                        <?php echo (($_POST['gender'] ?? '') === 'Other') ? 'checked' : ''; ?>
                                    />

                                    Other

                                </label>

                            </div>

                        </div>

                    </fieldset>


                    <!-- Account Information -->
                    <fieldset>

                        <legend>Account Information</legend>


                        <!-- Employee ID and Work Shift -->
                        <div class="form-row">

                            <div class="form-group">

                                <label for="employeeId">Employee ID</label>

                                <input
                                    type="text"
                                    id="employeeId"
                                    name="employeeId"
                                    placeholder="e.g. KS-1024"
                                    value="<?php echo htmlspecialchars($_POST['employeeId'] ?? ''); ?>"
                                    required
                                />

                            </div>


                            <div class="form-group">

                                <label for="shift">Work Shift</label>

                                <select id="shift" name="shift" required>

                                    <option value="">-- Select shift --</option>

                                    <option
                                        value="morning"
                                        <?php echo (($_POST['shift'] ?? '') === 'morning') ? 'selected' : ''; ?>
                                    >
                                        Morning (8 AM - 4 PM)
                                    </option>

                                    <option
                                        value="evening"
                                        <?php echo (($_POST['shift'] ?? '') === 'evening') ? 'selected' : ''; ?>
                                    >
                                        Evening (4 PM - 12 AM)
                                    </option>

                                </select>

                            </div>

                        </div>


                        <!-- Password and Confirm Password -->
                        <div class="form-row">

                            <div class="form-group">

                                <label for="password">Password</label>

                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    placeholder="Min 6 characters"
                                    minlength="6"
                                    required
                                />

                            </div>


                            <div class="form-group">

                                <label for="confirmPassword">Confirm Password</label>

                                <input
                                    type="password"
                                    id="confirmPassword"
                                    name="confirmPassword"
                                    placeholder="Type again"
                                    minlength="6"
                                    required
                                />

                            </div>

                        </div>


                        <!-- Terms and Conditions -->
                        <label class="check-label" for="agree">

                            <input
                                type="checkbox"
                                id="agree"
                                name="agree"
                                value="yes"
                                <?php echo isset($_POST['agree']) ? 'checked' : ''; ?>
                                required
                            />

                            I agree to the terms and conditions

                        </label>

                    </fieldset>


                    <!-- Form Buttons -->
                    <div class="form-buttons">

                        <input
                            type="submit"
                            value="Register"
                            class="btn btn-primary"
                        />

                        <input
                            type="reset"
                            value="Reset"
                            class="btn btn-outline"
                        />

                    </div>

                </form>


                <!-- Login Link -->
                <p class="auth-switch">
                    Already have an account?
                    <a href="kitchen-login.php">Login here</a>
                </p>

            </div>

        </section>

    </div>


    <!-- JavaScript -->
    <script src="kitchen-register.js"></script>

</body>

</html>