<?php
session_start();
require 'config.php';

// require login
if (empty($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

// Basic POST checks
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: admin_dashboard.php');
    exit;
}

// CSRF
$token = $_POST['csrf'] ?? '';
if (empty($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
    $_SESSION['flash'] = 'CSRF token mismatch. Try again.';
    header('Location: admin_dashboard.php');
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
if ($id <= 0) {
    $_SESSION['flash'] = 'Invalid story ID.';
    header('Location: admin_dashboard.php');
    exit;
}

// Fetch story info first (to get email)
$stmt = $pdo->prepare("SELECT name, email FROM stories WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$story = $stmt->fetch(PDO::FETCH_ASSOC);

if ($story) {
    // Update status to approved
    $stmt = $pdo->prepare("UPDATE stories SET status = 'approved' WHERE id = :id");
    $stmt->execute([':id' => $id]);

    // Send email if email exists (best-effort)
    if (!empty($story['email'])) {
        $to = $story['email'];
        $subject = "قِصَّتُكِ تم اعتمادها!";

        $storyLink = "https://yourwebsite.com/story.php?id=" . $id; //to be replaced after we host it 

        $message = "
        <html lang='ar' dir='rtl'>
        <head>
            <meta charset='UTF-8'>
        </head>
        <body style='font-family: Tahoma, sans-serif; background-color:#fff0f6; color:#d63384; padding:20px; text-align:right;'>

            <h2>مرحبًا {$story['name']}،</h2>
            <p>نُبشّرك بأن قصتكِ تم <strong>اعتمادها</strong> وهي الآن مرئية على موقعنا!</p>

            <p style='font-size:18px;'>💗 <strong>قصتكِ ستمنح الأمل لكثير من النساء… شكرًا لأنكِ تحليتِ بالشجاعة وشاركتيها. أنتِ مُحاربة حقيقية، ولستِ امرأة عادية.</strong></p>

            <p>يمكنكِ مشاهدتها من هنا:<br>
                <a href='{$storyLink}' style='color:#b0256d; font-weight:bold;'>اضغطي هنا لعرض قصتكِ</a>
            </p>

            <br>
            <p>مع كل الحب،<br>فريق <strong>PinkMonth</strong> 💞</p>
        </body>
        </html>";

        $headers  = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8\r\n";
        $headers .= "From: PinkMonth <no-reply@yourwebsite.com>\r\n";

        @mail($to, $subject, $message, $headers);
    }
}

$_SESSION['flash'] = 'Story approved.';
header('Location: admin_dashboard.php');
exit;
