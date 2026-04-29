<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../php/session.php");

$message = "";

/* ------------------------------
   GET CUSTOMER DATA
------------------------------ */
if (!isset($_GET["id"])) {
    die("No customer ID provided.");
}

$id = intval($_GET["id"]);

$stmt = $db_connection->prepare("SELECT * FROM Customers WHERE CustomerID = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$customer = $result->fetch_assoc();
$stmt->close();

if (!$customer) {
    die("Customer not found.");
}

/* ------------------------------
   UPDATE CUSTOMER
------------------------------ */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $first = trim($_POST["FirstName"]);
    $last = trim($_POST["LastName"]);
    $email = trim($_POST["Email"]);
    $phone = trim($_POST["Phone"]);
    $address = trim($_POST["Address"]);
    $city = trim($_POST["City"]);
    $country = trim($_POST["Country"]);

    if (empty($first) || empty($last) || empty($email)) {
        $message = "First name, last name, and email are required.";
    } else {
        $update = $db_connection->prepare(
            "UPDATE Customers
             SET FirstName=?, LastName=?, Email=?, Phone=?, Address=?, City=?, Country=?
             WHERE CustomerID=?"
        );

        $update->bind_param("sssssssi",
            $first, $last, $email, $phone, $address, $city, $country, $id
        );

        if ($update->execute()) {
            header("Location: customers.php");
            exit();
        } else {
            $message = "Error updating customer: " . $update->error;
        }

        $update->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Customer</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }
        .container {
            background: white;
            padding: 25px;
            border-radius: 10px;
            max-width: 700px;
            margin: auto;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        h1 {
            margin-bottom: 20px;
        }
        form input {
            width: 100%;
            padding: 10px;
            margin: 6px 0 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            background: #28a745;
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover {
            background: #218838;
        }
        .back-btn {
            background: #6c757d;
            padding: 8px 14px;
            color: white;
            border-radius: 6px;
            text-decoration: none;
        }
        .back-btn:hover {
            background: #5a6268;
        }
        .message {
            padding: 10px;
            background: #f8d7da;
            color: #721c24;
            border-left: 5px solid #dc3545;
            margin-bottom: 20px;
            border-radius: 5px;
        }
    </style>
</head>

<body>
<div class="container">

<h1>Edit Customer</h1>

<?php if (!empty($message)) { ?>
    <div class="message"><?= $message ?></div>
<?php } ?>

<form method="POST">

    <label>First Name *</label>
    <input type="text" name="FirstName" value="<?= $customer['FirstName'] ?>" required>

    <label>Last Name *</label>
    <input type="text" name="LastName" value="<?= $customer['LastName'] ?>" required>

    <label>Email *</label>
    <input type="email" name="Email" value="<?= $customer['Email'] ?>" required>

    <label>Phone</label>
    <input type="text" name="Phone" value="<?= $customer['Phone'] ?>">

    <label>Address</label>
    <input type="text" name="Address" value="<?= $customer['Address'] ?>">

    <label>City</label>
    <input type="text" name="City" value="<?= $customer['City'] ?>">

    <label>Country</label>
    <input type="text" name="Country" value="<?= $customer['Country'] ?>">

    <button type="submit">Save Changes</button>
    <a class="back-btn" href="customers.php">Cancel</a>

</form>

</div>
</body>
</html>
