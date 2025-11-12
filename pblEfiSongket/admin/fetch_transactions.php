<?php
// Start session (only if needed, remove if session is already started)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Database configuration
$host = 'localhost';
$dbname = 'efisongket'; // Database name
$username = 'root'; // Database username
$password = ''; // Database password

try {
    // Create a PDO instance to connect to the database
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    // Set PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Handle connection error
    die("Connection failed: " . $e->getMessage());
}

// Fetch all transactions with user details
try {
    $stmt = $pdo->query("SELECT t.id AS transaction_id, u.full_name AS user_name, t.total_price, t.status, t.created_at
                         FROM transactions t
                         JOIN users u ON t.user_id = u.id");
    
    // Fetch the data
    $transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Handle query error
    die("Error fetching transactions: " . $e->getMessage());
}

// Display the transactions
if (!empty($transactions)) {
    echo "<table border='1'>
            <thead>
                <tr>
                    <th>Transaction ID</th>
                    <th>User Name</th>
                    <th>Total Price</th>
                    <th>Status</th>
                    <th>Created At</th>
                </tr>
            </thead>
            <tbody>";
    
    foreach ($transactions as $transaction) {
        echo "<tr>
                <td>" . htmlspecialchars($transaction['transaction_id']) . "</td>
                <td>" . htmlspecialchars($transaction['user_name']) . "</td>
                <td>Rp" . number_format($transaction['total_price'], 2, ',', '.') . "</td>
                <td>" . htmlspecialchars($transaction['status']) . "</td>
                <td>" . htmlspecialchars($transaction['created_at']) . "</td>
              </tr>";
    }
    
    echo "</tbody></table>";
} else {
    echo "No transactions found.";
}
?>

