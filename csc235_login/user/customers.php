<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../php/session.php");

// Message for success or errors
$message = "";

/* ------------------------------
   DELETE CUSTOMER
------------------------------ */
if (isset($_GET["delete"])) {
    $id = intval($_GET["delete"]);

    $delete = $db_connection->prepare("DELETE FROM Customers WHERE CustomerID = ?");
    $delete->bind_param("i", $id);
    $delete->execute();
    $delete->close();

    header("Location: customers.php");
    exit();
}

/* ------------------------------
   ADD CUSTOMER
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
        $stmt = $db_connection->prepare(
            "INSERT INTO Customers
            (FirstName, LastName, Email, Phone, Address, City, Country)
            VALUES (?, ?, ?, ?, ?, ?, ?)"
        );

        if (!$stmt) {
            $message = "Prepare failed: " . $db_connection->error;
        } else {
            $stmt->bind_param("sssssss",
                $first, $last, $email, $phone, $address, $city, $country
            );

            if ($stmt->execute()) {
                $message = "Customer added successfully!";
            } else {
                $message = "Error inserting customer: " . $stmt->error;
            }

            $stmt->close();
        }
    }
}

/* ------------------------------
   FETCH CUSTOMERS
------------------------------ */
$result = $db_connection->query("SELECT * FROM Customers ORDER BY CreatedAt DESC");
if (!$result) {
    die("Error fetching customers: " . $db_connection->error);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customers</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            margin: 0;
            padding: 20px;
        }
        .container {
            background: white;
            padding: 25px;
            border-radius: 10px;
            max-width: 900px;
            margin: auto;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        h1, h2 {
            color: #333;
        }
        .message {
            padding: 10px;
            background: #d4edda;
            color: #155724;
            border-left: 5px solid #28a745;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        form input {
            width: 100%;
            padding: 10px;
            margin: 6px 0 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            background: #007bff;
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #f0f0f0;
        }
        .delete-btn {
            background: #dc3545;
            padding: 6px 12px;
            color: white;
            border-radius: 5px;
            text-decoration: none;
        }
        .delete-btn:hover {
            background: #b52a37;
        }
        .edit-btn {
            background: #ffc107;
            padding: 6px 12px;
            color: black;
            border-radius: 5px;
            text-decoration: none;
        }
        .edit-btn:hover {
            background: #e0a800;
        }
        .logout-btn {
            float: right;
            background: #6c757d;
            color: white;
            padding: 8px 14px;
            text-decoration: none;
            border-radius: 6px;
        }
        .logout-btn:hover {
            background: #5a6268;
        }
    </style>


</head>

<body>
<div class="container">

<a href="../php/logout.php" class="logout-btn">Logout</a>
<h1>Customers</h1>

<?php if (!empty($message)) { ?>
    <div class="message"><?= $message ?></div>
<?php } ?>

<h2>Add New Customer</h2>

<form method="POST">
    <label>First Name *</label>
    <input type="text" name="FirstName" required>

    <label>Last Name *</label>
    <input type="text" name="LastName" required>

    <label>Email *</label>
    <input type="email" name="Email" required>

    <label>Phone</label>
    <input type="text" name="Phone">

    <label>Address</label>
    <input type="text" name="Address">

    <label>City</label>
    <input type="text" name="City">

    <label>Country</label>
    <input type="text" name="Country" value="USA">

    <button type="submit">Add Customer</button>
</form>

<h2>All Customers</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Address</th>
            <th>City</th>
            <th>Country</th>
            <th>Created At</th>
            <th>Edit</th>
            <th>Delete</th>
        </tr>
    </thead>

    <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= $row["CustomerID"] ?></td>
                <td><?= $row["FirstName"] . " " . $row["LastName"] ?></td>
                <td><?= $row["Email"] ?></td>
                <td><?= $row["Phone"] ?></td>
                <td><?= $row["Address"] ?></td>
                <td><?= $row["City"] ?></td>
                <td><?= $row["Country"] ?></td>
                <td><?= $row["CreatedAt"] ?></td>

                <td>
                    <a class="edit-btn" href="edit_customer.php?id=<?= $row['CustomerID'] ?>">Edit</a>
                </td>

                <td>
                    <a class="delete-btn"
                       href="customers.php?delete=<?= $row['CustomerID'] ?>"
                       onclick="return confirm('Delete this customer?');">
                       Delete
                    </a>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>

</div>
</body>
</html>

