<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LEVEL REUPLOAD</title>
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
            margin-bottom: 20px;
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
        function chkarray($source, $default = 0){
            return $source == "" ? $default : $source;
        }

        include "../incl/lib/connection.php";
        require "../incl/lib/XORCipher.php";
        require "../config/reuploadAcc.php";
        require_once "../incl/lib/mainLib.php";

        $gs = new mainLib();
        if (!empty($_POST["levelid"])) {
            $levelID = preg_replace("/[^0-9]/", '', $_POST["levelid"]);
            $url = $_POST["server"];
            $post = [
                'gameVersion' => '22',
                'binaryVersion' => '37',
                'gdw' => '0',
                'levelID' => $levelID,
                'secret' => 'Wmfd2893gb7',
                'inc' => '0',
                'extras' => '0'
            ];

            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
            curl_setopt($ch, CURLOPT_PROTOCOLS, CURLPROTO_HTTP | CURLPROTO_HTTPS);
            $result = curl_exec($ch);
            curl_close($ch);

            if ($result == "" || $result == "-1" || $result == "No no no") {
                if ($result == "") {
                    echo "<p class='error'>An error has occurred while connecting to the server.</p>";
                } elseif ($result == "-1") {
                    echo "<p class='error'>This level doesn't exist.</p>";
                } else {
                    echo "<p class='error'>RobTop doesn't like you or something...</p>";
                }
                echo "<p>Error code: $result</p>";
            } else {
                $level = explode('#', $result)[0];
                $resultarray = explode(':', $level);
                $levelarray = [];
                $x = 1;
                foreach ($resultarray as &$value) {
                    if ($x % 2 == 0) {
                        $levelarray["a$arname"] = $value;
                    } else {
                        $arname = $value;
                    }
                    $x++;
                }

                if ($_POST["debug"] == 1) {
                    echo "<p>Debug Mode Active:</p><pre>" . htmlspecialchars($result, ENT_QUOTES) . "</pre>";
                    echo "<pre>" . var_export($levelarray, true) . "</pre>";
                }

                if ($levelarray["a4"] == "") {
                    echo "<p class='error'>An error has occurred.<br>Error code: " . htmlspecialchars($result, ENT_QUOTES) . "</p>";
                } else {
                    $uploadDate = time();
                    $levelString = chkarray($levelarray["a4"]);
                    $gameVersion = chkarray($levelarray["a13"]);
                    if (substr($levelString, 0, 2) == 'eJ') {
                        $levelString = str_replace("_", "/", $levelString);
                        $levelString = str_replace("-", "+", $levelString);
                        $levelString = gzuncompress(base64_decode($levelString));
                        if ($gameVersion > 18) {
                            $gameVersion = 18;
                        }
                    }

                    $query = $db->prepare("SELECT count(*) FROM levels WHERE originalReup = :lvl OR original = :lvl");
                    $query->execute([':lvl' => $levelarray["a1"]]);
                    if ($query->fetchColumn() == 0) {
                        $parsedurl = parse_url($url);
                        if ($parsedurl["host"] == $_SERVER['SERVER_NAME']) {
                            exit("<p class='error'>You're attempting to reupload from the target server.</p>");
                        }
                        $hostname = $gs->getIP();

                        $twoPlayer = chkarray($levelarray["a31"]);
                        $songID = chkarray($levelarray["a35"]);
                        $coins = chkarray($levelarray["a37"]);
                        $reqstar = chkarray($levelarray["a39"]);
                        $extraString = chkarray($levelarray["a36"], "");
                        $starStars = chkarray($levelarray["a18"]);
                        $isLDM = chkarray($levelarray["a40"]);
                        $password = chkarray($levelarray["a27"]);
                        if ($password != "0") {
                            $password = XORCipher::cipher(base64_decode($password), 26364);
                        }

                        $starCoins = 0;
                        $starDiff = 0;
                        $starDemon = 0;
                        $starAuto = 0;
                        if ($parsedurl["host"] == "www.boomlings.com") {
                            if ($starStars != 0) {
                                $starCoins = chkarray($levelarray["a38"]);
                                $starDiff = chkarray($levelarray["a9"]);
                                $starDemon = chkarray($levelarray["a17"]);
                                $starAuto = chkarray($levelarray["a25"]);
                            }
                        } else {
                            $starStars = 0;
                        }

                        $targetUserID = chkarray($levelarray["a6"]);

                        $query = $db->prepare("SELECT accountID, userID FROM links WHERE targetUserID = :target AND server = :url");
                        $query->execute([':target' => $targetUserID, ':url' => $parsedurl["host"]]);
                        if ($query->rowCount() == 0) {
                            $userID = $reupUID;
                            $extID = $reupAID;
                        } else {
                            $userInfo = $query->fetchAll()[0];
                            $userID = $userInfo["userID"];
                            $extID = $userInfo["accountID"];
                        }

                        $query = $db->prepare("INSERT INTO levels (levelName, gameVersion, binaryVersion, userName, levelDesc, levelVersion, levelLength, audioTrack, auto, password, original, twoPlayer, songID, objects, coins, requestedStars, extraString, levelString, levelInfo, secret, uploadDate, updateDate, originalReup, userID, extID, unlisted, hostname, starStars, starCoins, starDifficulty, starDemon, starAuto, isLDM, songIDs, sfxIDs, ts)
                                                VALUES (:name, :gameVersion, '27', 'Reupload', :desc, :version, :length, :track, :auto, :password, :original, :twoPlayer, :songID, :objects, :coins, :reqStars, :extraString, :levelString, :levelInfo, 'Reupload', :uploadDate, :updateDate, :originalReup, :userID, :extID, '0', :hostname, :starStars, :starCoins, :starDiff, :starDemon, :starAuto, :isLDM, :songIDs, :sfxIDs, :timestamp)");

                        $res = $query->execute([
                            ':name' => htmlspecialchars($levelarray["a2"]),
                            ':gameVersion' => htmlspecialchars($gameVersion),
                            ':desc' => htmlspecialchars($levelarray["a3"]),
                            ':version' => htmlspecialchars($levelarray["a5"]),
                            ':length' => htmlspecialchars($levelarray["a8"]),
                            ':track' => htmlspecialchars($levelarray["a10"]),
                            ':auto' => htmlspecialchars($levelarray["a11"]),
                            ':password' => htmlspecialchars($password),
                            ':original' => htmlspecialchars($levelarray["a1"]),
                            ':twoPlayer' => htmlspecialchars($twoPlayer),
                            ':songID' => htmlspecialchars($songID),
                            ':objects' => htmlspecialchars($levelarray["a14"]),
                            ':coins' => htmlspecialchars($coins),
                            ':reqStars' => htmlspecialchars($reqstar),
                            ':extraString' => htmlspecialchars($extraString),
                            ':levelString' => htmlspecialchars($levelString),
                            ':levelInfo' => htmlspecialchars($levelarray["a15"]),
                            ':uploadDate' => $uploadDate,
                            ':updateDate' => $uploadDate,
                            ':originalReup' => htmlspecialchars($levelarray["a1"]),
                            ':userID' => $userID,
                            ':extID' => $extID,
                            ':hostname' => $hostname,
                            ':starStars' => htmlspecialchars($starStars),
                            ':starCoins' => htmlspecialchars($starCoins),
                            ':starDiff' => htmlspecialchars($starDiff),
                            ':starDemon' => htmlspecialchars($starDemon),
                            ':starAuto' => htmlspecialchars($starAuto),
                            ':isLDM' => htmlspecialchars($isLDM),
                            ':songIDs' => htmlspecialchars($levelarray["a34"]),
                            ':sfxIDs' => htmlspecialchars($levelarray["a33"]),
                            ':timestamp' => time()
                        ]);

                        if ($res) {
                            echo "<p class='success'>Level reuploaded successfully!</p>";
                        } else {
                            echo "<p class='error'>An error occurred during the level upload.</p>";
                        }
                    } else {
                        echo "<p class='success'>This level is already in the database.</p>";
                    }
                }
            }
        }
        ?>
        <form method="post" action="">
            <h4>Reupload Level</h4>
            <label for="levelid">Level ID:</label>
            <input type="text" id="levelid" name="levelid" required>
            
            <label for="server">Server URL:</label>
            <input type="text" id="server" name="server" required>
            
            <label for="debug">Debug Mode:</label>
            <input type="checkbox" id="debug" name="debug" value="1">
            
            <input type="submit" value="Reupload Level">
        </form>
        <details>
            <summary>Техническая поддержка</summary>
            <p>Если у вас возникли проблемы, обратитесь в <a href="mailto:support@example.com">поддержку</a>.</p>
        </details>
    </div>
</body>
</html>
