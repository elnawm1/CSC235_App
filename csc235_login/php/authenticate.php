<?php

/**
 * Authentication Script
 *
 * @author    Joshua Connor <connorj4@southernct.edu>
 * @date      2026-02-24
 * @version   1.0
 */

// Include necessary configuration and path files
include_once(realpath(dirname(__FILE__) . '/path.php'));
include_once(realpath(dirname(__FILE__) . '/config.php'));

//-----------------------------------------------------
// Authenticate
//-----------------------------------------------------
if (isset($_POST['submit'])) {
    // Validate input
    if (empty($_POST['username']) || empty($_POST['password'])) {
        $error = "Username or Password is empty!";
        return $error;
    }
} else {

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        // Define variables
        $username = $_POST['username'];
        $pass = crypt($_POST["password"], SALT);

        // Protect against MYSQL injection
        $username = stripslashes($username);
        $pass = stripslashes($pass);
        $username = mysqli_real_escape_string($db_connection, $username);
        $pass = mysqli_real_escape_string($db_connection, $pass);

        // SQL query to fetch user details
        $select_users = $db_connection->prepare(
            "SELECT u.user_id, u.role_id, cr.username
             FROM Users u
             JOIN Credentials cr ON u.user_id = cr.user_id
             WHERE cr.username = ? AND cr.password_salted = ?
             LIMIT 1"
        );

        $select_users->bind_param("ss", $username, $pass);
        $select_users->execute();
        $select_users->bind_result($user_id, $user_role, $username);
        $select_users->store_result();

        // Checking the result of the query for a match
        if ($select_users->num_rows == 1) {

            if ($select_users->fetch()) {

                // Successful login
                session_start();
                $_SESSION['user_id'] = $user_id;
                $_SESSION['login_user'] = $username;
                $_SESSION['user_role'] = $user_role;

                //-----------------------------------------------------
                // Redirect based on user role
                //-----------------------------------------------------
                if ($_SESSION['user_role'] == 1) {
                    // Administrator
                    header("Location: " . BASE_URL . "/admin/index.php");
                    exit();
                } elseif ($_SESSION['user_role'] == 2) {
                    // Standard user → go directly to customers page
                    header("Location: " . BASE_URL . "/user/customers.php");
                    exit();
                } elseif ($_SESSION['user_role'] == 3) {
                    // Guest
                    header("Location: " . BASE_URL . "/guest/index.php");
                    exit();
                } else {
                    $_SESSION['error'] = "Login Failed";
                }
            }

        } else {
            // Invalid login
            session_start();
            $_SESSION['message'] = "Username or Password did not match!";
            header("Location: " . SRC_PATH . "/logout.php");
            exit();
        }

        // Close the mysql connection
        $select_users->close();

    } else {
        // Direct access without POST data
        header("Location: " . SRC_PATH . "/logout.php");
        exit();
    }
}

?>
