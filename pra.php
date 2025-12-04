<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blur Background Form</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.6.0/css/bootstrap.min.css">
    <style>
        /* Full-page overlay background */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5); /* Dark overlay */
            backdrop-filter: blur(5px); /* Blur effect */
            display: none; /* Initially hidden */
            justify-content: center;
            align-items: center;
        }

        /* Form container */
        .form-container {
            background: white;
            padding: 20px;
            border-radius: 8px;
            width: 50%;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.3);
        }

        /* Blur effect for background */
        .blurred {
            filter: blur(5px);
        }
    </style>
</head>
<body>

    <!-- Main content -->
    <div id="content">
        <div class="container mt-5">
            <h2>Click the button to show the form</h2>
            <button class="btn btn-primary" onclick="showForm()">Open Form</button>
        </div>
    </div>

    <!-- Overlay with form -->
    <div id="overlay" class="overlay">
        <div class="form-container">
            <h3>Fill the Form</h3>
            <form>
                <div class="form-group">
                    <label>Name:</label>
                    <input type="text" class="form-control">
                </div>
                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" class="form-control">
                </div>
                <button type="submit" class="btn btn-success">Submit</button>
                <button type="button" class="btn btn-danger" onclick="hideForm()">Close</button>
            </form>
        </div>
    </div>

    <script>
        function showForm() {
            document.getElementById("overlay").style.display = "flex";
            document.getElementById("content").classList.add("blurred");
        }

        function hideForm() {
            document.getElementById("overlay").style.display = "none";
            document.getElementById("content").classList.remove("blurred");
        }
    </script>

</body>
</html>
