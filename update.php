<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            color: #333;
            padding: 20px;
            margin: 0;
        }
        .form-container {
            background-color: #fff;
            max-width: 600px;
            margin: 0 auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            color: #444;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }
        input[type="text"], 
        input[type="email"], 
        input[type="tel"], 
        select, 
        textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 16px;
            border: 1px solid #ccc;
            border-radius: 4px;
            background-color: #f9f9f9;
            box-sizing: border-box;
            font-size: 16px;
        }
        textarea {
            resize: vertical;
            min-height: 120px;
        }
        button {
            background-color: #28a745;
            color: white;
            padding: 15px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
            transition: background-color 0.3s ease;
        }
        button:hover {
            background-color: #218838;
        }
        .back-link {
            text-align: center;
            margin-top: 20px;
        }
        .back-link a {
            color: #007bff;
            text-decoration: none;
            font-weight: bold;
        }
        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="form-container">
        <h2>Update Report</h2>

        <!-- The form sends data to updatenow.php -->
        <form action="updatenow.php" method="POST">
            <!-- Hidden field to store ID -->

            <label for="id">ID</label>
            <input type="text" id="id" name="id"  placeholder="Enter your name">
            

            <label for="fullName">Full Name</label>
            <input type="text" id="fullName" name="fullname"  placeholder="Enter your name">

            <label for="email">Email</label>
            <input type="email" id="email" name="email"  placeholder="Enter your email">

            <label for="contactNumber">Contact Number</label>
            <input type="tel" id="contactNumber" name="contactnumber"  placeholder="Enter your contact number">

            <label for="errortype">Error Type</label>
            <select id="errortype" name="errortype">
                <option> Booking Issue</option>
                <option>Payment Issue</option>
                <option>Other</option>
            </select>

            <label for="description">Description</label>
            <textarea id="description" name="description" placeholder="Describe the issue"></textarea>

            <button type="submit">Update</button>
        </form>

        <div class="back-link">
            <a href="page2.php">Back to Reports</a>
        </div>
    </div>

</body>
</html>
