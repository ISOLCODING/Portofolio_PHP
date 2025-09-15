<?php
// pages/contact.php
require_once '../includes/functions.php';
require_once '../config/database.php';
$database = new Database();
$db = $database->connect();
// Fetch profile info
$profileStmt = $db->query("SELECT full_name, email, phone, location FROM profile LIMIT 1");
$profile = $profileStmt->fetch(PDO::FETCH_ASSOC);

$page_title = 'Contact Me - ' . htmlspecialchars($profile['full_name'] ?? 'Portfolio');

// Form processing logic
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Validate CSRF token
    if (!validate_csrf_token($_POST['csrf_token'])) {
        set_flash_message('Invalid request. Please try again.', 'error', 'Security Error');
        redirect('/pages/contact.php');
    }

    // 2. Sanitize inputs
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $subject = sanitize($_POST['subject']);
    $message = sanitize($_POST['message']);

    // 3. Simple validation
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        set_flash_message('Please fill out all fields.', 'error', 'Validation Error');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        set_flash_message('Please provide a valid email address.', 'error', 'Validation Error');
    } else {
        // 4. Send email (basic example)
        $to = $profile['email'] ?? 'your-email@example.com'; // Your email address
        $headers = "From: " . $name . " <" . $email . ">\r\n";
        $headers .= "Reply-To: " . $email . "\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
        
        $email_body = "You have received a new message from your portfolio contact form.\n\n";
        $email_body .= "Name: $name\n";
        $email_body .= "Email: $email\n";
        $email_body .= "Subject: $subject\n";
        $email_body .= "Message:\n$message\n";

        if (mail($to, $subject, $email_body, $headers)) {
            set_flash_message('Your message has been sent successfully! I will get back to you soon.', 'success', 'Thank You!');
        } else {
            set_flash_message('Sorry, there was an error sending your message. Please try again later.', 'error', 'Mail Error');
        }
        redirect('/pages/contact.php');
    }
}


include '../includes/header.php';
?>
<main id="contact">
    <section class="pt-32 pb-24 bg-zinc-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-6xl font-extrabold text-zinc-900">Get in Touch</h1>
            <p class="mt-4 max-w-3xl mx-auto text-lg text-zinc-600">
                Have a project in mind, a question, or just want to say hello? I'd love to hear from you.
            </p>
        </div>
    </section>

    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-3 gap-16">
            <!-- Contact Info -->
            <div class="lg:col-span-1 space-y-8">
                <div class="flex items-start space-x-4">
                    <div class="bg-yellow-100 p-3 rounded-full text-yellow-600"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg></div>
                    <div>
                        <h3 class="text-xl font-bold text-zinc-800">Email</h3>
                        <p class="text-zinc-600"><?php echo htmlspecialchars($profile['email'] ?? ''); ?></p>
                    </div>
                </div>
                 <div class="flex items-start space-x-4">
                    <div class="bg-yellow-100 p-3 rounded-full text-yellow-600"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg></div>
                    <div>
                        <h3 class="text-xl font-bold text-zinc-800">Phone</h3>
                        <p class="text-zinc-600"><?php echo htmlspecialchars($profile['phone'] ?? ''); ?></p>
                    </div>
                </div>
                 <div class="flex items-start space-x-4">
                    <div class="bg-yellow-100 p-3 rounded-full text-yellow-600"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg></div>
                    <div>
                        <h3 class="text-xl font-bold text-zinc-800">Location</h3>
                        <p class="text-zinc-600"><?php echo htmlspecialchars($profile['location'] ?? ''); ?></p>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="lg:col-span-2 bg-zinc-50 p-8 rounded-lg">
                <form action="contact.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                    <div class="grid sm:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-zinc-700">Full Name</label>
                            <input type="text" name="name" id="name" required class="mt-1 block w-full px-4 py-3 border border-zinc-300 rounded-md shadow-sm focus:ring-yellow-500 focus:border-yellow-500">
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-zinc-700">Email Address</label>
                            <input type="email" name="email" id="email" required class="mt-1 block w-full px-4 py-3 border border-zinc-300 rounded-md shadow-sm focus:ring-yellow-500 focus:border-yellow-500">
                        </div>
                    </div>
                    <div class="mt-6">
                        <label for="subject" class="block text-sm font-medium text-zinc-700">Subject</label>
                        <input type="text" name="subject" id="subject" required class="mt-1 block w-full px-4 py-3 border border-zinc-300 rounded-md shadow-sm focus:ring-yellow-500 focus:border-yellow-500">
                    </div>
                     <div class="mt-6">
                        <label for="message" class="block text-sm font-medium text-zinc-700">Message</label>
                        <textarea name="message" id="message" rows="5" required class="mt-1 block w-full px-4 py-3 border border-zinc-300 rounded-md shadow-sm focus:ring-yellow-500 focus:border-yellow-500"></textarea>
                    </div>
                    <div class="mt-6">
                        <button type="submit" class="w-full py-3 px-6 border border-transparent rounded-md shadow-sm text-base font-medium text-white bg-zinc-900 hover:bg-zinc-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-zinc-800 transition-colors">
                            Send Message
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</main>

<?php include '../includes/footer.php'; ?>