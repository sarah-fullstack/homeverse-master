<?php
require_once 'db.php';
  include("header.php"); 



$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $message = $_POST['message'] ?? '';

    $stmt = $conn->prepare("
        INSERT INTO contact_messages (name, email, phone, message)
        VALUES (?, ?, ?, ?)
    ");

    $stmt->execute([$name, $email, $phone, $message]);

    $success = "Your message has been sent successfully!";

   } ?>




         

<main>

<section class="contact" style="padding: 100px 0;">

    <div class="container">


        <h2 class="h2 section-title">
            Get In Touch With Us
        </h2>

        <p style="margin-bottom: 30px;">
            Have a question or need more information?
            Send us a message and we will get back to you.
        </p>


        <?php if ($success): ?>

            <div style="
                background: #e8f8ee;
                color: #198754;
                padding: 15px;
                margin-bottom: 25px;
                border-radius: 8px;
            ">
                <?= htmlspecialchars($success) ?>
            </div>

        <?php endif; ?>


        <form method="POST">

            <div style="margin-bottom: 20px;">

                <label for="name">
                    Name
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Your Name"
                    required
                    style="
                        width: 100%;
                        padding: 15px;
                        margin-top: 8px;
                        border: 1px solid #ddd;
                        border-radius: 6px;
                    "
                >

            </div>


            <div style="margin-bottom: 20px;">

                <label for="email">
                    Email
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Your Email"
                    required
                    style="
                        width: 100%;
                        padding: 15px;
                        margin-top: 8px;
                        border: 1px solid #ddd;
                        border-radius: 6px;
                    "
                >

            </div>


            <div style="margin-bottom: 20px;">

                <label for="phone">
                    Phone
                </label>

                <input
                    type="text"
                    id="phone"
                    name="phone"
                    placeholder="Your Phone"
                    style="
                        width: 100%;
                        padding: 15px;
                        margin-top: 8px;
                        border: 1px solid #ddd;
                        border-radius: 6px;
                    "
                >

            </div>


            <div style="margin-bottom: 20px;">

                <label for="message">
                    Message
                </label>

                <textarea
                    id="message"
                    name="message"
                    placeholder="Write your message..."
                    rows="6"
                    required
                    style="
                        width: 100%;
                        padding: 15px;
                        margin-top: 8px;
                        border: 1px solid #ddd;
                        border-radius: 6px;
                        resize: vertical;
                    "
                ></textarea>

            </div>


            <button type="submit" class="btn">
                Send Message
            </button>

        </form>

    </div>

</section>

</main>


<footer class="footer">

    <div class="footer-bottom">

        <div class="container">

            <p class="copyright">
                &copy; 2026 Homeverse. All Rights Reserved
            </p>

        </div>

    </div>

</footer>


<script src="./assets/js/script.js"></script>

<script
    type="module"
    src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js">
</script>

<script
    nomodule
    src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js">
</script>

</body>
</html>