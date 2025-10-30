<?php
require 'config.php';

$stmt = $pdo->prepare("SELECT name, story, created_at FROM stories WHERE status = 'approved' ORDER BY created_at DESC");
$stmt->execute();
$stories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>

<head>
  <meta charset='utf-8'>
  <title>OCTOBER ROSE</title>
  <meta name='description' content='قوتك تبدا بالوعي ....و وعيك ينقذ حياة'>
  <link rel='stylesheet' href='stylestories.css'>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
  <script src='stories.js'></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
  <link rel="icon" href="faviconlogo.ico" type="image/x-icon">
</head>

<body>
  <header>
    <div id="div1">



      <nav>

        <ul class="navbar">
          <li><a href="home.html" class="active">الرئيسية</a></li>
          <li><a href="action.html" class="active">الإجراءات</a></li>
          <li><a href="advice.html" class="active">نصائح وإرشادات</a></li>
          <li><a href="stories.php" class="active">القصص</a></li>
          <li><a href="sharestories.html"> &#127895شاركي قصتكِ </a></li>
          <li><img src="tzlogo.png" alt="logo" class="logo"></li>
        </ul>
      </nav>

    </div>

    <div class="hero">
      <img class="photo-section" src="photo3.png" alt="Pink Ribbon">
      <div class="hero-text">

        <h1>قصص ايجابية </h1>
        <h2>قصص حقيقية تضيء طريق الأمل في أكتوبر الوردي.</h2>
      </div>


    </div>

    </section>

  </header>
  <main>


    <div class="page">
      <div class="chat-list">

        <?php if (empty($stories)): ?>
          <p>No stories yet. Check back later.</p>
        <?php else: ?>
          <?php foreach ($stories as $s): ?>
            <article class="card">
              <div class="card-inner">

                <div class="card-content">
                  <div class="meta">
                    <div class="name"><?= htmlspecialchars($s['name'] ?: '—') ?></div>
                  </div>

                  <div class="text">
                    <?= nl2br(htmlspecialchars($s['story'])) ?>
                  </div>
                </div>

                <div class="avatar" title="<?= htmlspecialchars($s['name'] ?: 'مستخدم') ?>">
                  <?= mb_substr($s['name'], 0, 1, 'UTF-8') ?: 'م' ?>
                </div>

              </div>
            </article>
          <?php endforeach; ?>
        <?php endif; ?>

      </div>
    </div>







  </main>
  <footer>
    <div class="fouter">
      <div class="words">
        <div class="heading">
          <h1>
            <span class="accent">معنا</span>
            <span class="light">تواصلي</span>

          </h1>
        </div>
        <form id="footer-form" action="https://formspree.io/f/xjkajkrz" method="POST" dir="rtl">
          <input type="text" name="name" placeholder="ادخلي اسمك" required>
          <input type="email" name="email" placeholder="ادخلي بريدك الإلكتروني" required>
          <textarea name="message" placeholder="اكتبي رسالتك" required></textarea>
          <button type="submit">إرسال</button>
        </form>
        <p id="footer-success" style="display:none; color: hotpink; margin-top:10px;">
          تم إرسال رسالتكِ بنجاح. شكرًا لكِ!&#10084;
        </p>

        <script>
          const form = document.getElementById('footer-form');
          const successMessage = document.getElementById('footer-success');

          form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const data = new FormData(form);

            const response = await fetch(form.action, {
              method: form.method,
              body: data,
              headers: {
                'Accept': 'application/json'
              }
            });

            if (response.ok) {
              successMessage.style.display = 'block';
              form.reset();
            } else {
              alert('❌ Something went wrong, try again.');
            }
          });
        </script>
      </div>
      <!-- Sitemap -->


      <!-- Logo -->
      <div class="logo-section">
        <img src="tzlogo.png" alt="Breast Cancer Logo">


      </div>
  </footer>

</body>

</html>