<?php
session_start();

// RESET CHAT (reliable)
if (isset($_GET['reset'])) {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit();
}

// INIT
if (!isset($_SESSION['chat'])) $_SESSION['chat'] = [];
if (!isset($_SESSION['mood'])) $_SESSION['mood'] = "";
if (!isset($_SESSION['last_topic'])) $_SESSION['last_topic'] = "";

// HANDLE MESSAGE
if (isset($_POST['message'])) {
    $msg = strtolower(trim($_POST['message']));
    $original = htmlspecialchars($_POST['message']);

    $_SESSION['chat'][] = ["sender" => "user", "text" => $original];

    $reply = "Hmm 🤔 di ko masyado gets. Try mo ulit.";

    // 🔥 GREETING DETECTION (IMPROVED)
    $greetings = ['hi', 'hello', 'good morning', 'good afternoon', 'good evening'];

    foreach ($greetings as $greet) {
        if (strpos($msg, $greet) !== false) {
            $responses = [
                "Hi! Kumusta ka today? 😊",
                "Hello! Ready ka na sa araw mo? 💪",
                "Uy! Good vibes lang tayo 😎"
            ];
            $reply = $responses[array_rand($responses)];
            break;
        }
    }

    // 🔥 OTHER KEYWORDS
    $data = [
        "study" => ["Focus muna 💯","Kahit konti lang, tuloy-tuloy 💪"],
        "exam" => ["Kaya mo yan 💪","Trust your review 😎"],
        "motivation" => ["Discipline > motivation 🔥","Simulan mo lang 💪"],
        "bye" => ["Ingat! 👋","Balik ka ha 😎"]
    ];

    foreach ($data as $keyword => $responses) {
        if (strpos($msg, $keyword) !== false) {
            $reply = $responses[array_rand($responses)];
            $_SESSION['last_topic'] = $keyword;
            break;
        }
    }

    $_SESSION['chat'][] = ["sender" => "bot", "text" => $reply];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kikoy AI</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="chat-container">
    <div class="header">
        Kikoy AI 🤖
        <!-- RESET BUTTON FIXED -->
        <a href="?reset=true" class="reset-btn">Reset</a>
    </div>

    <div class="messages" id="messages">
        <?php
        foreach ($_SESSION['chat'] as $chat) {
            $class = $chat['sender'] == "user" ? "user" : "bot";
            echo "<div class='message $class'>{$chat['text']}</div>";
        }
        ?>
    </div>

    <form method="post" class="input-area">
        <input type="text" name="message" placeholder="Type a message..." required>
        <button type="submit">Send</button>
    </form>
</div>

<!-- 🔥 AUTO SCROLL -->
<script>
    let box = document.getElementById("messages");
    box.scrollTop = box.scrollHeight;
</script>

</body>
</html>