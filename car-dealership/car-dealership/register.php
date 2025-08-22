<?php
require_once 'includes/db_connect.php';
require_once 'includes/auth.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if (empty($first_name) || empty($last_name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = 'Please fill in all required fields.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters long.';
    } else {
        $result = register_user($mysqli, $first_name, $last_name, $email, $password, $phone, $address);
        if ($result['success']) {
            $success = 'Registration successful! You can now login.';
            // Redirect to login page after 3 seconds
            header("refresh:3;url=login.php");
        } else {
            $error = $result['message'];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Register</title>
    <style>
        /* Combined CSS */
        :root {
            --primary-color: #2874f0;
            --secondary-color: #fbbc04;
            --accent-color: #fb641b;
            --background-color: #f1f3f6;
            --text-color: #212121;
            --light-text-color: #878787;
            --border-radius: 4px;
            --transition: all 0.3s ease;
            --shadow-light: 0 2px 8px rgba(0, 0, 0, 0.1);
            --shadow-hover: 0 8px 20px rgba(0, 0, 0, 0.15);
            --font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: var(--font-family); background-color: var(--background-color); color: var(--text-color); line-height: 1.5; min-height: 100vh; display: flex; flex-direction: column; }
        .container { width: 90%; max-width: 1200px; margin: 0 auto; }
        header { background-color: white; box-shadow: var(--shadow-light); position: sticky; top: 0; z-index: 1000; padding: 0.75rem 0; display: flex; align-items: center; justify-content: space-between; }
        .navbar-brand { font-size: 1.8rem; font-weight: 700; color: var(--primary-color); text-decoration: none; padding-left: 1rem; transition: var(--transition); }
        .navbar-brand:hover { color: var(--accent-color); }
        .navbar-nav { list-style: none; display: flex; gap: 1.5rem; padding-right: 1rem; align-items: center; }
        .nav-item { position: relative; }
        .nav-link { text-decoration: none; color: var(--text-color); font-weight: 600; padding: 0.5rem 1rem; border-radius: var(--border-radius); transition: var(--transition); display: inline-flex; align-items: center; gap: 0.3rem; }
        .nav-link:hover, .nav-link.active { background-color: var(--primary-color); color: white; box-shadow: var(--shadow-hover); transform: translateY(-2px); }
        .user-box { display: flex; align-items: center; gap: 0.5rem; background-color: var(--primary-color); color: white; padding: 0.3rem 0.8rem; border-radius: var(--border-radius); cursor: pointer; user-select: none; transition: var(--transition); }
        .user-box:hover { background-color: var(--accent-color); }
        .user-name { font-weight: 700; font-size: 1rem; }
        .logout-btn { background: transparent; border: none; color: white; cursor: pointer; font-size: 1.2rem; display: flex; align-items: center; padding: 0; transition: var(--transition); }
        .logout-btn:hover { color: var(--secondary-color); }
        .logout-icon { width: 18px; height: 18px; fill: currentColor; }

        .auth-container {
            max-width: 400px;
            margin: 3rem auto 5rem auto;
            background-color: white;
            padding: 2rem 2.5rem;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-light);
            animation: fadeInUp 0.6s ease forwards;
            display: flex;
            flex-direction: column;
            align-items: stretch; /* Ensure children stretch to container width */
        }

        .auth-container h2 {
            text-align: center;
            margin-bottom: 1.5rem;
            color: var(--primary-color);
            font-weight: 700;
        }

        .auth-form {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }

        .auth-form label {
            font-weight: 600;
            color: var(--text-color);
            display: block; /* Ensure label takes full width */
        }

        .auth-form input[type="text"],
        .auth-form input[type="email"],
        .auth-form input[type="password"],
        .auth-form input[type="tel"],
        .auth-form textarea {
            padding: 0.6rem 1rem;
            border: 1px solid #ccc;
            border-radius: var(--border-radius);
            font-size: 1rem;
            transition: border-color 0.3s ease;
            width: 100%; /* Force input to take full width */
            box-sizing: border-box; /* Include padding and border in width */
        }

        .auth-form input[type="text"]:focus,
        .auth-form input[type="email"]:focus,
        .auth-form input[type="password"]:focus,
        .auth-form input[type="tel"]:focus,
        .auth-form textarea:focus {
            border-color: var(--primary-color);
            outline: none;
            box-shadow: 0 0 5px rgba(40, 116, 240, 0.5);
        }

        .auth-form button {
            background-color: var(--primary-color);
            color: white;
            font-weight: 700;
            padding: 0.75rem 1rem;
            border: none;
            border-radius: var(--border-radius);
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
            box-shadow: var(--shadow-light);
        }

        .auth-form button:hover,
        .auth-form button:focus {
            background-color: var(--accent-color);
            box-shadow: var(--shadow-hover);
            transform: translateY(-2px);
        }

        .auth-error {
            background-color: #ffe0e0;
            color: #d32f2f;
            padding: 0.75rem 1rem;
            border-radius: var(--border-radius);
            margin-bottom: 1rem;
            font-weight: 600;
            text-align: center;
            border: 1px solid #d32f2f;
        }

        .auth-success {
            background-color: #e6ffe6;
            color: #388e3c;
            padding: 0.75rem 1rem;
            border-radius: var(--border-radius);
            margin-bottom: 1rem;
            font-weight: 600;
            text-align: center;
            border: 1px solid #388e3c;
        }

        .auth-container p {
            text-align: center;
            margin-top: 1rem;
            color: var(--light-text-color);
        }

        .auth-container a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .auth-container a:hover {
            color: var(--accent-color);
        }

        .name-row {
            display: flex;
            gap: 1rem;
            width: 100%; /* Ensure the row takes full width */
        }

        .name-row > div {
            flex: 1;
            display: flex; /* Add flex to the inner div */
            flex-direction: column; /* Stack label and input vertically */
            align-items: stretch; /* Ensure input stretches */
        }

        .name-row > div > input[type="text"] {
            width: 100%; /* Explicitly set input width */
        }

        /* Footer */
        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 1rem 0;
            margin-top: auto; /* Push footer to the bottom */
        }

        footer p {
            margin: 0;
            font-size: 0.9rem;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .auth-container {
                margin: 2rem 1rem 4rem 1rem;
                padding: 1.5rem;
            }

            .name-row {
                flex-direction: column;
                gap: 0.5rem;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <div class="auth-container">
        <h2>Create an Account</h2>
        <?php if ($error): ?>
            <div class="auth-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="auth-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        <form method="POST" action="register.php" class="auth-form" novalidate>
            <div class="name-row">
                <div>
                    <label for="first_name">First Name:</label>
                    <input type="text" id="first_name" name="first_name" required value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>" />
                </div>
                <div>
                    <label for="last_name">Last Name:</label>
                    <input type="text" id="last_name" name="last_name" required value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>" />
                </div>
            </div>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" />
            <label for="phone">Phone (optional):</label>
            <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>" />
            <label for="address">Address (optional):</label>
            <textarea id="address" name="address"><?php echo htmlspecialchars($_POST['address'] ?? ''); ?></textarea>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required />
            <label for="confirm_password">Confirm Password:</label>
            <input type="password" id="confirm_password" name="confirm_password" required />
            <button type="submit">Register</button>
        </form>
        <p>Already have an account? <a href="login.php">Login here</a>.</p>
    </div>
    <?php include 'includes/footer.php'; ?>
</body>
</html>