<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Department</title>
    <style>
        /* General Styling */
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            background: #f8f9fa;
            padding: 50px;
        }

        /* Form Container */
        .form-container {
            max-width: 400px;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            margin: auto;
            text-align: left;
        }

        /* Header */
        .form-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .form-header h1 {
            font-size: 24px;
            color: #333;
        }

        /* Section Header */
        .form-section h2 {
            font-size: 18px;
            color: #007bff;
        }

        .underline {
            width: 50px;
            height: 3px;
            background: #007bff;
            margin-bottom: 15px;
        }

        /* Radio Buttons */
        .form-group {
            display: flex;
            align-items: center;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            transition: 0.3s;
            background: #f8f9fa;
            cursor: pointer;
            margin: 5px 0;
        }

        .form-group:hover {
            background: #e7f0ff;
        }

        .form-group input[type="radio"] {
            margin-right: 10px;
            transform: scale(1.2);
            cursor: pointer;
        }

        /* Highlight Selected Radio */
        .form-group input[type="radio"]:checked + span {
            font-weight: bold;
            color: #007bff;
        }

        /* Ensure full label is clickable */
        .form-group label {
            display: flex;
            align-items: center;
            width: 100%;
            cursor: pointer;
        }

        /* Submit Button */
        .submit-btn {
            width: 100%;
            padding: 10px;
            border: none;
            cursor: pointer;
            font-size: 16px;
            border-radius: 5px;
            background: #007bff;
            color: white;
            margin-top: 15px;
            transition: 0.3s;
        }

        .submit-btn:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>

    <div class="form-container">
        <div class="form-header">
            <h1>Select Department</h1>
        </div>

        <form class="signup-form" method="POST">
            <div class="form-section">
                <h2>Department Details</h2>
                <div class="underline"></div>

                <!-- Radio Buttons Wrapped in Labels -->
                <label class="form-group">
                    <input type="radio" id="hr" name="department" value="HR">
                    <span>HR</span>
                </label>

                <label class="form-group">
                    <input type="radio" id="it" name="department" value="IT">
                    <span>IT</span>
                </label>

                <label class="form-group">
                    <input type="radio" id="finance" name="department" value="FIN">
                    <span>Finance</span>
                </label>

                <label class="form-group">
                    <input type="radio" id="marketing" name="department" value="MKT">
                    <span>Marketing</span>
                </label>

                <!-- Submit Button -->
                <button type="submit" class="submit-btn">Submit</button>
            </div>
        </form>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['department'])) {
            echo "<h3>Selected Department: " . htmlspecialchars($_POST['department']) . "</h3>";
        }
        ?>
    </div>

</body>
</html>
