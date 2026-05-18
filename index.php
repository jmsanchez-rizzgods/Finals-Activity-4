<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP If and Switch Statement Labs</title>
    <style>
        :root {
            --primary-color: #2c3e50;
            --accent-color: #3498db;
            --success-color: #27ae60;
            --bg-color: #ecf0f1;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-color);
            margin: 0;
            padding: 40px 20px;
        }

        .container {
            max-width: 900px;
            margin: auto;
        }

        h1 {
            text-align: center;
            color: var(--primary-color);
            margin-bottom: 30px;
        }

        .box {
            background: white;
            padding: 25px;
            margin-bottom: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border-left: 5px solid var(--accent-color);
        }

        h2 {
            margin-top: 0;
            font-size: 1.2rem;
            color: var(--primary-color);
            border-bottom: 1px solid #ddd;
            padding-bottom: 10px;
        }

        form {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            margin-top: 15px;
        }

        input, select {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            outline: none;
        }

        input:focus {
            border-color: var(--accent-color);
        }

        button {
            padding: 10px 20px;
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: var(--accent-color);
        }

        .result {
            margin-top: 15px;
            padding: 10px;
            background: #f9f9f9;
            border-radius: 6px;
            font-weight: bold;
            color: var(--success-color);
        }
    </style>
</head>
<body>

<div class="container">
    <h1>PHP Control Structures Lab</h1>

    <div class="box">
        <h2>Lab 1: Basic If Statement (Voting Age)</h2>
        <form method="post">
            <input type="number" name="age" placeholder="Enter Your Age" required>
            <button type="submit" name="lab1">Check Eligibility</button>
        </form>
        <?php if(isset($_POST['lab1'])): ?>
            <div class="result">
                <?php echo ($_POST['age'] >= 18) ? "You are eligible to vote" : "You are not eligible to vote"; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="box">
        <h2>Lab 2: Positive or Negative</h2>
        <form method="post">
            <input type="number" name="num2" placeholder="Enter Number" required>
            <button type="submit" name="lab2">Check Value</button>
        </form>
        <?php if(isset($_POST['lab2'])): ?>
            <div class="result">
                <?php echo ($_POST['num2'] >= 0) ? "Positive Number" : "Negative Number"; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="box">
        <h2>Lab 3: Grade Checker</h2>
        <form method="post">
            <input type="number" name="grade" placeholder="Enter Grade (0-100)" required>
            <button type="submit" name="lab3">Check Grade</button>
        </form>
        <?php if(isset($_POST['lab3'])): ?>
            <div class="result">
                <?php 
                    $g = $_POST['grade'];
                    if($g >= 90 && $g <= 100) echo "Excellent";
                    elseif($g >= 80) echo "Good";
                    elseif($g >= 70) echo "Average";
                    else echo "Failed";
                ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="box">
        <h2>Lab 4: Even or Odd</h2>
        <form method="post">
            <input type="number" name="num4" placeholder="Enter Number" required>
            <button type="submit" name="lab4">Check Parity</button>
        </form>
        <?php if(isset($_POST['lab4'])): ?>
            <div class="result">
                <?php echo ($_POST['num4'] % 2 == 0) ? "Even Number" : "Odd Number"; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="box">
        <h2>Lab 5: Largest of Three Numbers</h2>
        <form method="post">
            <input type="number" name="n1" placeholder="First Number" required>
            <input type="number" name="n2" placeholder="Second Number" required>
            <input type="number" name="n3" placeholder="Third Number" required>
            <button type="submit" name="lab5">Find Largest</button>
        </form>
        <?php if(isset($_POST['lab5'])): ?>
            <div class="result">
                <?php 
                    $a = $_POST['n1']; $b = $_POST['n2']; $c = $_POST['n3'];
                    if($a >= $b && $a >= $c) echo "Largest: $a";
                    elseif($b >= $a && $b >= $c) echo "Largest: $b";
                    else echo "Largest: $c";
                ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="box">
        <h2>Lab 6: Password Checker</h2>
        <form method="post">
            <input type="password" name="pass" placeholder="Enter Password" required>
            <button type="submit" name="lab6">Login</button>
        </form>
        <?php if(isset($_POST['lab6'])): ?>
            <div class="result">
                <?php echo ($_POST['pass'] == "admin123") ? "Access Granted" : "Access Denied"; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="box">
        <h2>Lab 7: Leap Year Checker</h2>
        <form method="post">
            <input type="number" name="year" placeholder="Enter Year" required>
            <button type="submit" name="lab7">Check Year</button>
        </form>
        <?php if(isset($_POST['lab7'])): ?>
            <div class="result">
                <?php 
                    $y = $_POST['year'];
                    if(($y % 4 == 0 && $y % 100 != 0) || ($y % 400 == 0)) echo "$y is a Leap Year";
                    else echo "$y is NOT a Leap Year";
                ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="box">
        <h2>Lab 8: Nested If (Voter Verification)</h2>
        <form method="post">
            <input type="number" name="age8" placeholder="Enter Age" required>
            <input type="text" name="citizen" placeholder="Citizenship (e.g. Filipino)" required>
            <button type="submit" name="lab8">Verify</button>
        </form>
        <?php if(isset($_POST['lab8'])): ?>
            <div class="result">
                <?php 
                    if($_POST['age8'] >= 18) {
                        if(strtolower($_POST['citizen']) == "filipino") echo "Eligible to Vote";
                        else echo "Not a Filipino Citizen";
                    } else {
                        echo "Underage";
                    }
                ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="box">
        <h2>Lab 9: Discount Calculator</h2>
        <form method="post">
            <input type="number" name="amount" placeholder="Amount" required>
            <input type="number" name="discountPercent" placeholder="Discount %" required>
            <button type="submit" name="lab9">Calculate Total</button>
        </form>
        <?php if(isset($_POST['lab9'])): ?>
            <div class="result">
                <?php 
                    $amt = $_POST['amount']; $per = $_POST['discountPercent'];
                    $disc = ($amt * $per) / 100;
                    echo "Original: ₱$amt | Discount: $per% (₱$disc) | Total: ₱" . ($amt - $disc);
                ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="box">
        <h2>Lab 10: Simple Login System</h2>
        <form method="post">
            <input type="text" name="user10" placeholder="Username" required>
            <input type="password" name="pass10" placeholder="Password" required>
            <button type="submit" name="lab10">Authenticate</button>
        </form>
        <?php if(isset($_POST['lab10'])): ?>
            <div class="result">
                <?php echo ($_POST['user10'] == "admin" && $_POST['pass10'] == "1234") ? "Login Successful" : "Invalid Credentials"; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="box">
        <h2>Lab 11: Day of the Week (Switch)</h2>
        <form method="post">
            <input type="number" name="day" placeholder="1-7" min="1" max="7" required>
            <button type="submit" name="lab11">Get Day</button>
        </form>
        <?php if(isset($_POST['lab11'])): ?>
            <div class="result">
                <?php 
                    switch($_POST['day']){
                        case 1: $d = "Monday"; break; case 2: $d = "Tuesday"; break;
                        case 3: $d = "Wednesday"; break; case 4: $d = "Thursday"; break;
                        case 5: $d = "Friday"; break; case 6: $d = "Saturday"; break;
                        case 7: $d = "Sunday"; break; default: $d = "Invalid";
                    }
                    echo "Result: $d";
                ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="box">
        <h2>Lab 12: Grade Description (Switch)</h2>
        <form method="post">
            <input type="text" name="letter" placeholder="Grade Letter (A-F)" maxlength="1" required>
            <button type="submit" name="lab12">Describe</button>
        </form>
        <?php if(isset($_POST['lab12'])): ?>
            <div class="result">
                <?php 
                    switch(strtoupper($_POST['letter'])){
                        case "A": echo "Excellent"; break; case "B": echo "Good"; break;
                        case "C": echo "Average"; break; case "D": echo "Poor"; break;
                        case "F": echo "Failed"; break; default: echo "Invalid Grade";
                    }
                ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="box">
        <h2>Lab 13: Simple Calculator</h2>
        <form method="post">
            <input type="number" name="num1" placeholder="Num 1" required>
            <select name="operator">
                <option value="+">+</option><option value="-">-</option>
                <option value="*">*</option><option value="/">/</option>
            </select>
            <input type="number" name="num2" placeholder="Num 2" required>
            <button type="submit" name="lab13">=</button>
        </form>
        <?php if(isset($_POST['lab13'])): ?>
            <div class="result">
                <?php 
                    $n1 = $_POST['num1']; $n2 = $_POST['num2'];
                    switch($_POST['operator']){
                        case "+": echo $n1 + $n2; break; case "-": echo $n1 - $n2; break;
                        case "*": echo $n1 * $n2; break;
                        case "/": echo ($n2 != 0) ? $n1 / $n2 : "Error: Zero Division"; break;
                    }
                ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="box">
        <h2>Lab 14: Menu Selection</h2>
        <form method="post">
            <input type="number" name="menu" placeholder="1-3" required>
            <button type="submit" name="lab14">Select Action</button>
        </form>
        <?php if(isset($_POST['lab14'])): ?>
            <div class="result">
                <?php 
                    switch($_POST['menu']){
                        case 1: echo "Add Selected"; break; case 2: echo "Edit Selected"; break;
                        case 3: echo "Delete Selected"; break; default: echo "Invalid Option";
                    }
                ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="box">
        <h2>Lab 15: Month Generator</h2>
        <form method="post">
            <input type="number" name="month" placeholder="1-12" required>
            <button type="submit" name="lab15">Get Month</button>
        </form>
        <?php if(isset($_POST['lab15'])): ?>
            <div class="result">
                <?php 
                    $months = [1=>"January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
                    echo isset($months[$_POST['month']]) ? $months[$_POST['month']] : "Invalid Month";
                ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="box">
        <h2>Lab 16: Traffic Light System</h2>
        <form method="post">
            <input type="text" name="color" placeholder="red/yellow/green" required>
            <button type="submit" name="lab16">Signal Status</button>
        </form>
        <?php if(isset($_POST['lab16'])): ?>
            <div class="result">
                <?php 
                    switch(strtolower($_POST['color'])){
                        case "red": echo "STOP"; break; case "yellow": echo "READY"; break;
                        case "green": echo "GO"; break; default: echo "Invalid Color";
                    }
                ?>
            </div>
        <?php endif; ?>
    </div>

</div>

</body>
</html>