<?php

require_once "config.php";

// ========================================
// CHECK IF ALREADY LOGGED IN
// ========================================

if (isset($_SESSION["kitchen_staff_id"])) {
    header("Location: kitchen-dashboard.php");
    exit();
}


// ========================================
// INITIAL VARIABLES
// ========================================

$message = "";
$email = $_COOKIE["kitchen_remember_email"] ?? "";


// ========================================
// LOGIN PROCESS
// ========================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $remember = isset($_POST["remember"]);


    // Check empty fields

    if ($email === "" || $password === "") {

        $message = "Email and password are required.";

    } else {

        // Find staff by email

        $stmt = $conn->prepare(
            "SELECT staff_id, full_name, password_hash
             FROM kitchen_staff
             WHERE email = ?
             LIMIT 1"
        );

        $stmt->bind_param("s", $email);

        $stmt->execute();

        $stmt->store_result();


        // Check account existence

        if ($stmt->num_rows === 1) {

            $stmt->bind_result(
                $staffId,
                $fullName,
                $passwordHash
            );

            $stmt->fetch();


            // Verify password

            if (password_verify($password, $passwordHash)) {

                // Regenerate session ID

                session_regenerate_id(true);


                // Store session information

                $_SESSION["kitchen_staff_id"] = $staffId;

                $_SESSION["kitchen_staff_name"] = $fullName;


                // Remember email

                if ($remember) {

                    setcookie(
                        "kitchen_remember_email",
                        $email,
                        time() + (86400 * 30),
                        "/",
                        "",
                        false,
                        true
                    );

                } else {

                    setcookie(
                        "kitchen_remember_email",
                        "",
                        time() - 3600,
                        "/"
                    );

                }


                // Redirect to dashboard

                header("Location: kitchen-dashboard.php");

                exit();

            } else {

                $message = "Incorrect email or password.";

            }

        } else {

            $message = "Incorrect email or password.";

        }

        $stmt->close();

    }

}

?>

<!doctype html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FoodieRest | Kitchen Staff Login</title>

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="kitchen-login.css">

</head>


<body>

    <div class="auth-page">


        <!-- LEFT PANEL -->

        <section class="auth-left">

            <a href="index.html" class="logo">

                <img src="images/logo.svg" alt="FoodieRest logo">

                <strong>Foodie<span>Rest</span></strong>

            </a>

            <h1>Welcome Back!</h1>

            <p>Login to continue</p>

            <ul class="feature-list">

                <li>
                    <span class="icon">🥗</span>
                    Fresh Ingredients
                </li>

                <li>
                    <span class="icon">⚡</span>
                    Fast Service
                </li>

                <li>
                    <span class="icon">😋</span>
                    Great Taste
                </li>

            </ul>

        </section>


        <!-- RIGHT PANEL -->

        <section class="auth-right">

            <div class="auth-card">

                <span class="role-pill">
                    Kitchen Staff
                </span>

                <h2>Kitchen Staff Login</h2>

                <p class="sub">
                    Login to see and prepare orders
                </p>


                <!-- LOGIN FORM -->

                <form method="POST" action="" novalidate>


                    <!-- PHP MESSAGE -->

                    <?php if ($message !== ""): ?>

                        <p class="form-message">
                            <?php echo htmlspecialchars($message); ?>
                        </p>

                    <?php endif; ?>


                    <div class="form-group">

                        <label for="email">
                            Email
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Enter your email"
                            value="<?php echo htmlspecialchars($email); ?>"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label for="password">
                            Password
                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            required
                        >

                    </div>


                    <!-- REMEMBER ME -->

                    <div class="remember-row">

                        <label class="check-label" for="remember">

                            <input
                                type="checkbox"
                                id="remember"
                                name="remember"
                                value="yes"
                                <?php echo isset($_COOKIE["kitchen_remember_email"]) ? "checked" : ""; ?>
                            >

                            Remember me

                        </label>

                        <a href="forgot-password.html">
                            Forgot password?
                        </a>

                    </div>


                    <!-- LOGIN BUTTON -->

                    <input
                        type="submit"
                        value="Login"
                        class="btn btn-primary btn-block"
                    >

                </form>


                <!-- REGISTER LINK -->

                <p class="auth-switch">

                    Don't have an account?

                    <a href="kitchen-register.php">
                        Register here
                    </a>

                </p>


                <!-- ROLE CHANGE -->

                <p class="auth-switch">

                    <a href="role.html">
                        Change role
                    </a>

                </p>

            </div>

        </section>

    </div>

</body>

</html>