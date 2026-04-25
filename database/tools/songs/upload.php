<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Song</title>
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
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            width: 80%;
            max-width: 600px;
            text-align: center;
        }
        h1 {
            color: #ffffff;
            margin-bottom: 20px;
        }
        p {
            color: #ff0000; /* Error messages in red */
            margin-bottom: 20px;
        }
        form {
            margin-top: 20px;
        }
        input[type="file"] {
            background-color: #444;
            color: #fff;
            border: 1px solid #666;
            border-radius: 5px;
            padding: 10px;
            margin: 5px;
            cursor: pointer;
        }
        input[type="submit"] {
            background-color: #28a745;
            color: #ffffff;
            border: none;
            border-radius: 5px;
            padding: 10px 20px;
            cursor: pointer;
            font-size: 16px;
        }
        input[type="submit"]:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Upload Song</h1>
        <p>
            <?php
            include "../incl/lib/connection.php";
            require_once "../incl/lib/exploitPatch.php";

            if ($_FILES && $_FILES['filename']['error'] == UPLOAD_ERR_OK) {
                $file_type = $_FILES['filename']['type'];
                $allowed = array("audio/mpeg", "audio/ogg", "audio/mp3");
                if (!in_array($file_type, $allowed)) {
                    $er = "You can upload only audios!";
                } else {
                    $maxsize = 8388608;
                    if ($_FILES['filename']['size'] >= $maxsize) {
                        $er = "Max file size is 8mb";
                    } else {
                        $length = 10;
                        $chars = 'abdefhiknrstyzABDEFGHKNQRSTYZ23456789';
                        $numChars = strlen($chars);
                        $string = '';
                        for ($i = 0; $i < $length; $i++) {
                            $string .= substr($chars, rand(1, $numChars) - 1, 1);
                        }
                        move_uploaded_file($_FILES['filename']['tmp_name'], "$string.mp3");
                        $hash = "";
                        $servername = $_SERVER['SERVER_NAME'];
                        $song = "http://gmd.2bstore.pp.ua/database/tools/songs/$string.mp3";
                        $query = $db->prepare("INSERT INTO songs (name, authorID, authorName, size, download, hash)
                            VALUES (:name, '9', :author, :size, :download, :hash)");
                        $query->execute([':name' => $string, ':download' => $song, ':author' => "Custom song", ':size' => "-0", ':hash' => $hash]);
                        $er = "Song reuploaded: <b>ID " . $db->lastInsertId() . "</b>";
                    }
                }
            } else {
                $er = ""; // Default empty error message
            }

            if ($er == "") {
                echo "Upload music";
            } else {
                echo $er;
            }
            ?>
        </p>
        <form method="post" action="upload.php" enctype='multipart/form-data'>
            <label for="filename">Choose file:</label>
            <input type='file' id="filename" name='filename' size='10' />
            <input type="submit" value="Upload" />
        </form>
    </div>
</body>
</html>
