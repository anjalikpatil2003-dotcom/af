<?php include 'db.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Transaction Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            margin: 0;
            background-color: lightblue;
            background-image: url('https://img.freepik.com/free-vector/digital-money-transfer-technology-background_1017-17454.jpg?semt=ais_incoming&w=740&q=80'); 
            background-size: cover;      
            background-repeat: no-repeat; 
            background-position: center;
        }

        h2 {
            text-align: center;
            color: red;
            font-size: 28px;
            background-color:lightgray;
        }

        form {
            
            height:50vh;
            max-width: 500px;
            margin: 0 auto;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            background-color: lightsteelblue;
            
        }

        form input, form select {
            width: 100%;
            padding: 10px 8px;
            margin: 8px 0 20px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 16px;
        }

        form input:focus, form select:focus {
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0,123,255,0.3);
            outline: none;
        }

        form input[readonly] {
            background-color: #bcdaf8;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 22px;
            cursor: pointer;
        }

        button:hover {
            background-color: #0056b3;
        }

        @media screen and (max-width: 600px) {
            form {
                margin: 10px;
            }
        }
    </style>
</head>
<body>

<h2>Transaction Form</h2>

<br>

<form method="POST">
    <input type="text" name="name" placeholder="Name" required>

    <select name="type" id="type">
        <option value="credit">Credit</option>
        <option value="debit">Debit</option>
        <option value="transfer">Transfer</option>
    </select>


    <input type="number" id="amount" name="amount" placeholder="Enter Amount">

    <!-- total value calculate  -->
    <input type="text" id="net_balance" name="net_balance" placeholder="Net Balance" readonly>

    <button type="submit" name="submit">Submit</button>
</form>

<script>
const amount = document.getElementById('amount');
const type = document.getElementById('type');
const net = document.getElementById('net_balance');

// calcu net
function calculateNet() {
    let a = parseFloat(amount.value) || 0;
    let t = type.value;

    let result = 0;

    if (t === "credit") {
        result = a;
    } else if (t === "debit" || t === "transfer") {
        result = -a;
    }

    net.value = result.toFixed(2);
}

amount.addEventListener('input', calculateNet);
type.addEventListener('change', calculateNet);
</script>

<?php
if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $type = $_POST['type'];
    $amount = floatval($_POST['amount']);

    // assign values
    $credit = 0;
    $debit = 0;
    $transfers = 0;

    if ($type == "credit") {
        $credit = $amount;
    } elseif ($type == "debit") {
        $debit = $amount;
    } else {
        $transfers = $amount;
    }

    $net_balance = $credit - $debit - $transfers;
    $date = date('Y-m-d');

    $sql = "INSERT INTO transactions 
    (name, credit, debit, transfers, net_balance, transaction_date)
    VALUES 
    ('$name', '$credit', '$debit', '$transfers', '$net_balance', '$date')";

    if(mysqli_query($conn, $sql)){
        echo "<script>alert('Saved Successfully');</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

</body>
</html>