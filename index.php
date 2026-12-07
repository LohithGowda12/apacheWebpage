
<!DOCTYPE html>
<html>
<head>
    <title>My Terraform Web Server</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #74ebd5, #ACB6E5);
            text-align: center;
            padding: 60px;
        }

        .container {
            background: white;
            padding: 35px;
            max-width: 600px;
            margin: auto;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        h1 {
            color: #2c3e50;
        }

        p {
            font-size: 18px;
            color: #555;
        }

        .button {
            display: inline-block;
            background: #3498db;
            color: white;
            padding: 12px 25px;
            border-radius: 6px;
            text-decoration: none;
            margin-top: 15px;
        }

        .footer {
            margin-top: 25px;
            font-size: 14px;
            color: #888;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Welcome to My Web Server!</h1>

    <p>Successfully Deployed Using Terraform</p>

    <h2>🚀 AWS EC2 Web Server</h2>

    <p><strong>Web Server:</strong> Apache</p>
    <p><strong>Programming Language:</strong> PHP</p>
    <p><strong>Infrastructure:</strong> Terraform</p>
    <p><strong>Cloud Platform:</strong> Amazon Web Services</p>

    <p><strong>Server Date & Time:</strong><br>
    <?php echo date("d-m-Y h:i:s A"); ?>
    </p>

    <a href="#" class="button">Server is Running!</a>

    <div class="footer">
        Created with Terraform | Powered by AWS
    </div>

</div>

</body>
</html>
