<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

</body>
<!-- to be replaced with the end point of techxzone email dont forget it !-->

<form id="footer-form" action="https://formspree.io/f/xjkajkrz" method="POST" dir="rtl">
    <input type="text" name="name" placeholder="اسمكِ" required>
    <input type="email" name="email" placeholder="بريدكِ الإلكتروني" required>
    <textarea name="message" placeholder="اكتبي رسالتكِ هنا..." required></textarea>
    <button type="submit">إرسال</button>
</form>

<p id="footer-success" style="display:none; color: hotpink; margin-top:10px;">
    تم إرسال رسالتكِ بنجاح. شكرًا لكِ!&#10084;
</p>


<script>
    const form = document.getElementById('footer-form');
    const successMessage = document.getElementById('footer-success');

    form.addEventListener('submit', async (e) => {
        e.preventDefault(); // Prevent page reload
        const data = new FormData(form);

        const response = await fetch(form.action, {
            method: form.method,
            body: data,
            headers: {
                'Accept': 'application/json'
            }
        });

        if (response.ok) {
            successMessage.style.display = 'block'; // Show success message
            form.reset(); // Clear the form
        } else {
            alert('❌ Something went wrong, try again.');
        }
    });
</script>


</form>
</footer>

</html>