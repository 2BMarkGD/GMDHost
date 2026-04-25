<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Song Reupload</title>
    <style>
        body {
            background-color: #1e1e1e;
            color: #ffffff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background-color: #2c2c2c;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            width: 500px;
            max-width: 100%;
        }
        h1 {
            color: #ffffff;
            margin-bottom: 20px;
        }
        p, b {
            color: #ffffff;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        label {
            margin-bottom: 10px;
            font-size: 16px;
            color: #ffffff;
        }
        input[type="text"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #444;
            border-radius: 5px;
            background-color: #3c3c3c;
            color: #ffffff;
        }
        input[type="submit"] {
            padding: 15px;
            background-color: #0072ff;
            border: none;
            border-radius: 5px;
            color: #ffffff;
            font-size: 18px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        input[type="submit"]:hover {
            background-color: #0056d6;
        }
        .success, .error {
            margin-top: 20px;
            padding: 10px;
            border-radius: 5px;
            text-align: center;
        }
        .success {
            background-color: #28a745;
            color: #ffffff;
        }
        .error {
            background-color: #dc3545;
            color: #ffffff;
        }
        .info {
            margin-top: 20px;
            font-size: 18px;
        }
        a {
            color: #00c6ff;
            text-decoration: none;
            transition: color 0.3s;
        }
        a:hover {
            color: #0072ff;
        }
        .captcha-container {
            margin-top: 20px;
            padding: 10px;
            background-color: #3c3c3c;
            border: 1px solid #444;
            border-radius: 5px;
        }
        .captcha-container img {
            display: block;
            margin: 0 auto;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php
        include "../incl/lib/connection.php";
        require_once "../incl/lib/exploitPatch.php";
        require_once "../incl/lib/mainLib.php";
        require_once "../incl/lib/Captcha.php";

        $gs = new mainLib();

        if (!empty($_POST['songlink'])) {

            if (!Captcha::validateCaptcha())
                exit("<p class='error'>Invalid captcha response</p>");

            $result = $gs->songReupload($_POST['songlink']);
            if ($result == "-4") {
                echo "<p class='error'>This URL doesn't point to a valid audio file.</p>";
            } elseif ($result == "-3") {
                echo "<p class='error'>This song already exists in our database.</p>";
            } elseif ($result == "-2") {
                echo "<p class='error'>The download link isn't a valid URL.</p>";
            } else {
                echo "<p class='success'>Song reuploaded: <b>${result}</b></p><hr>";
            }

        } else {
            echo '<p class="info"><b>Direct links</b> or <b>Dropbox links</b> only accepted, <b><font size="5">NO YOUTUBE LINKS</font></b></p>
            <form action="songAdd.php" method="post">
                <label for="songlink">Link:</label>
                <input type="text" id="songlink" name="songlink" placeholder="Enter song link" required><br>';

            Captcha::displayCaptcha();

            echo '<input type="submit" value="Add Song"></form>';
        }
        ?>
    </div>
</body>
</html>
