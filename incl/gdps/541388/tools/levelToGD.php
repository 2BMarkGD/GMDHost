<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Level Reupload to GD</title>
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
        h3 {
            color: #ffffff;
            margin-top: 20px;
            margin-bottom: 10px;
        }
        h4 {
            margin-bottom: 20px;
            font-size: 18px;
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
        input[type="text"], input[type="password"] {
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
        details {
            margin-top: 20px;
            padding: 10px;
            border: 1px solid #444;
            border-radius: 5px;
            background-color: #3c3c3c;
        }
        summary {
            cursor: pointer;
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
        a {
            color: #00c6ff;
            text-decoration: none;
            transition: color 0.3s;
        }
        a:hover {
            color: #0072ff;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php
        function chkarray($source){
            return empty($source) ? "0" : $source;
        }

        include "../incl/lib/connection.php";
        require "../incl/lib/XORCipher.php";
        require_once "../incl/lib/generatePass.php";
        require_once "../incl/lib/exploitPatch.php";
        require_once "../incl/lib/generateHash.php";

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST["userhere"]) && !empty($_POST["passhere"]) && !empty($_POST["usertarg"]) && !empty($_POST["passtarg"]) && !empty($_POST["levelID"])) {
            $userhere = ExploitPatch::remove($_POST["userhere"]);
            $passhere = ExploitPatch::remove($_POST["passhere"]);
            $usertarg = ExploitPatch::remove($_POST["usertarg"]);
            $passtarg = ExploitPatch::remove($_POST["passtarg"]);
            $levelID = ExploitPatch::remove($_POST["levelID"]);
            $server = trim($_POST["server"]);
            $pass = GeneratePass::isValidUsrname($userhere, $passhere);

            if ($pass != 1) {
                exit("<p class='error'>Wrong local username/password combination</p>");
            }

            $query = $db->prepare("SELECT * FROM levels WHERE levelID = :level");
            $query->execute([':level' => $levelID]);
            $levelInfo = $query->fetch();
            
            if (!$levelInfo) {
                exit("<p class='error'>Level ID not found in the database.</p>");
            }

            $userID = $levelInfo["userID"];
            $query = $db->prepare("SELECT accountID FROM accounts WHERE userName = :user");
            $query->execute([':user' => $userhere]);
            $accountID = $query->fetchColumn();
            
            $query = $db->prepare("SELECT userID FROM users WHERE extID = :ext");
            $query->execute([':ext' => $accountID]);
            
            if($query->fetchColumn() != $userID){
                exit("<p class='error'>This level doesn't belong to the account you're trying to reupload from</p>");
            }

            $udid = "S" . mt_rand(111111111,999999999) . mt_rand(111111111,999999999) . mt_rand(111111111,999999999) . mt_rand(111111111,999999999) . mt_rand(1,9);
            $sid = mt_rand(111111111,999999999) . mt_rand(11111111,99999999);
            $post = [
                'userName' => $usertarg,
                'udid' => $udid,
                'password' => $passtarg,
                'sID' => $sid,
                'secret' => 'Wmfv3899gc9'
            ];

            $ch = curl_init($server . "/accounts/loginGJAccount.php");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
            curl_setopt($ch, CURLOPT_PROTOCOLS, CURLPROTO_HTTP | CURLPROTO_HTTPS);
            $result = curl_exec($ch);
            curl_close($ch);

            if ($result == "" || $result == "-1" || $result == "No no no") {
                $error_message = $result == "" ? "An error has occurred while connecting to the login server." :
                                ($result == "-1" ? "Login to the target server failed." : "RobTop doesn't like you or something...");
                exit("<p class='error'>$error_message<br>Error code: $result</p>");
            }

            if (!is_numeric($levelID)) {
                exit("<p class='error'>Invalid levelID</p>");
            }

            $levelString = file_get_contents("../data/levels/$levelID");
            $seed2 = base64_encode(XORCipher::cipher(GenerateHash::genSeed2noXor($levelString), 41274));
            $accountID = explode(",", $result)[0];
            $gjp = base64_encode(XORCipher::cipher($passtarg, 37526));
            $post = [
                'gameVersion' => $levelInfo["gameVersion"],
                'binaryVersion' => $levelInfo["binaryVersion"],
                'gdw' => "0",
                'accountID' => $accountID,
                'gjp' => $gjp,
                'userName' => $usertarg,
                'levelID' => "0",
                'levelName' => $levelInfo["levelName"],
                'levelDesc' => $levelInfo["levelDesc"],
                'levelVersion' => $levelInfo["levelVersion"],
                'levelLength' => $levelInfo["levelLength"],
                'audioTrack' => $levelInfo["audioTrack"],
                'auto' => $levelInfo["auto"],
                'password' => $levelInfo["password"],
                'original' => "0",
                'twoPlayer' => $levelInfo["twoPlayer"],
                'songID' => $levelInfo["songID"],
                'objects' => $levelInfo["objects"],
                'coins' => $levelInfo["coins"],
                'requestedStars' => $levelInfo["requestedStars"],
                'unlisted' => "0",
                'wt' => "0",
                'wt2' => "3",
                'extraString' => $levelInfo["extraString"],
                'seed' => "v2R5VPi53f",
                'seed2' => $seed2,
                'levelString' => $levelString,
                'levelInfo' => $levelInfo["levelInfo"],
                'secret' => "Wmfd2893gb7"
            ];

            if ($_POST["debug"] == 1) {
                echo "<pre>";
                var_dump($post);
                echo "</pre>";
            }

            $ch = curl_init($server . "/uploadGJLevel21.php");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
            curl_setopt($ch, CURLOPT_PROTOCOLS, CURLPROTO_HTTP | CURLPROTO_HTTPS);
            $result = curl_exec($ch);
            curl_close($ch);

            if ($result == "" || $result == "-1") {
                $error_message = $result == "" ? "An error has occurred while connecting to the upload server." : "Upload to the target server failed.";
                exit("<p class='error'>$error_message<br>Error code: $result</p>");
            }

            echo "<p class='success'>Level has been successfully reuploaded.</p>";
        }
        ?>
        <h1>Level Reupload to GD</h1>
        <h4>Enter details to reupload a level:</h4>
        <form method="post">
            <label for="userhere">Your GD Username:</label>
            <input type="text" id="userhere" name="userhere" placeholder="Your GD username" required>
            <label for="passhere">Your GD Password:</label>
            <input type="password" id="passhere" name="passhere" placeholder="Your GD password" required>
            <label for="usertarg">Target GD Username:</label>
            <input type="text" id="usertarg" name="usertarg" placeholder="Target GD username" required>
            <label for="passtarg">Target GD Password:</label>
            <input type="password" id="passtarg" name="passtarg" placeholder="Target GD password" required>
            <label for="levelID">Level ID:</label>
            <input type="text" id="levelID" name="levelID" placeholder="Level ID to reupload" required>
            <input type="submit" value="Reupload Level">
            <details>
                <summary>Debug Options</summary>
                <label for="debug">Enable Debug:</label>
                <input type="checkbox" id="debug" name="debug" value="1">
            </details>
        </form>
        <a href="../">Return to Main Page</a>
    </div>
</body>
</html>
