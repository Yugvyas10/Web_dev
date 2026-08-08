<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Electricity Bill Calculator</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 500px;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #777;
            margin-bottom: 25px;
        }

        label {
            display: block;
            font-weight: bold;
            color: #333;
            margin-bottom: 8px;
        }

        input[type="number"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            margin-bottom: 15px;
        }

        input[type="number"]:focus {
            border-color: #667eea;
            outline: none;
        }

        button {
            width: 100%;
            padding: 13px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #5568d9;
        }

        .result {
            margin-top: 25px;
            padding: 20px;
            background: #f4f6ff;
            border-left: 5px solid #667eea;
            border-radius: 8px;
        }

        .result h2 {
            color: #333;
            margin-bottom: 15px;
        }

        .result p {
            font-size: 16px;
            margin: 8px 0;
            color: #444;
        }

        .total {
            font-size: 22px !important;
            font-weight: bold;
            color: #667eea !important;
            margin-top: 15px !important;
        }

        .slabs {
            margin-top: 25px;
            padding: 15px;
            background: #f9f9f9;
            border-radius: 8px;
        }

        .slabs h3 {
            margin-bottom: 10px;
            color: #333;
        }

        .slabs p {
            margin: 5px 0;
            color: #555;
        }

        .error {
            margin-top: 15px;
            padding: 12px;
            background: #ffe6e6;
            color: #d00;
            border-radius: 6px;
            text-align: center;
        }

        @media (max-width: 600px) {
            .container {
                padding: 20px;
            }

            h1 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Electricity Bill Calculator</h1>
    <p class="subtitle">Calculate your electricity bill easily</p>

    <form method="POST">

        <label for="units">Enter Electricity Units:</label>

        <input
            type="number"
            id="units"
            name="units"
            min="0"
            step="1"
            placeholder="Enter units consumed"
            required
        >

        <button type="submit">Calculate Bill</button>

    </form>

    <?php

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $units = (int) $_POST["units"];

        if ($units < 0) {

            echo '<div class="error">
                    Please enter a valid number of units.
                  </div>';

        } else {

            $bill = 0;

            if ($units <= 50) {

                $bill = $units * 3.50;

            } elseif ($units <= 150) {

                $bill = (50 * 3.50)
                      + (($units - 50) * 4.00);

            } elseif ($units <= 250) {

                $bill = (50 * 3.50)
                      + (100 * 4.00)
                      + (($units - 150) * 5.20);

            } else {

                $bill = (50 * 3.50)
                      + (100 * 4.00)
                      + (100 * 5.20)
                      + (($units - 250) * 6.50);
            }

            ?>

            <div class="result">

                <h2>Bill Details</h2>

                <p>
                    <strong>Units Consumed:</strong>
                    <?php echo $units; ?> units
                </p>

                <p class="total">
                    Total Electricity Bill:
                    ₹<?php echo number_format($bill, 2); ?>
                </p>

            </div>

            <?php
        }
    }

    ?>

    <div class="slabs">

        <h3>Electricity Rate Slabs</h3>

        <p>First 50 units — ₹3.50/unit</p>
        <p>Next 100 units — ₹4.00/unit</p>
        <p>Next 100 units — ₹5.20/unit</p>
        <p>Above 250 units — ₹6.50/unit</p>

    </div>

</div>

</body>
</html>