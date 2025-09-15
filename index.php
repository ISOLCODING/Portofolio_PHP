<?php
// 1. Inisialisasi & Koneksi Database
require_once 'config/database.php';
$database = new Database();
$db = $database->connect();

// Fungsi untuk mengambil data agar tidak duplikasi kode
function fetchData($db, $query, $fetchAll = true)
{
    $stmt = $db->prepare($query);
    $stmt->execute();
    return $fetchAll ? $stmt->fetchAll(PDO::FETCH_ASSOC) : $stmt->fetch(PDO::FETCH_ASSOC);
}

// 2. Mengambil semua data yang diperlukan dari database
try {
    // Ambil data profil (diasumsikan hanya ada satu profil)
    $profile = fetchData($db, "SELECT * FROM profile LIMIT 1", false);

    // Ambil layanan/expertise
    $services = fetchData($db, "SELECT * FROM services WHERE is_active = TRUE ORDER BY display_order ASC LIMIT 4");

    // Ambil proyek unggulan
    $projects = fetchData($db, "SELECT * FROM projects WHERE is_featured = TRUE ORDER BY display_order ASC LIMIT 6");

    // Ambil testimoni yang disetujui
    $testimonials = fetchData($db, "SELECT * FROM testimonials WHERE is_approved = TRUE AND is_featured = TRUE ORDER BY display_order ASC");

    // Ambil FAQ
    $faqs = fetchData($db, "SELECT * FROM faqs WHERE is_active = TRUE ORDER BY display_order ASC");

    // Ambil pengaturan situs (untuk footer)
    $settings_query = fetchData($db, "SELECT * FROM site_settings WHERE setting_key IN ('footer_text', 'contact_email')");
    $settings = [];
    foreach ($settings_query as $row) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
} catch (PDOException $e) {
    die("Error fetching data: " . $e->getMessage());
}

// Sertakan Header
include 'includes/header.php';

?>

<main>
    <!-- ================================================== -->
    <!-- HERO SECTION (SESUAI GAMBAR DENGAN PRESISI)       -->
    <!-- ================================================== -->
     <section id="home" class="relative min-h-screen flex items-center justify-center p-6 overflow-hidden">
        
        <!-- Layer 1: Teks "FAISHOL" Raksasa sebagai Latar Belakang -->
        <div class="absolute inset-0 flex items-start justify-center pt-20 md:pt-32 z-10">
            <h1 class="font-brand font-medium select-none text-stroke" 
                style="font-size: clamp(10rem, 30vw, 25rem); line-height: 0.8;">
                FAISHOL
            </h1>
        </div>

        <!-- Layer 2: Konten Utama -->
        <div class="relative z-20 container mx-auto flex flex-col md:flex-row items-center justify-center w-full md:gap-x-8 lg:gap-x-16">

            <!-- ============================================= -->
            <!-- KOLOM KIRI: Sapaan                           -->
            <!-- KUNCI PERUBAHAN: Lebar kolom teks dikurangi menjadi w-1/4 -->
            <!-- ============================================= -->
            <div class="w-full md:w-1/4 text-center md:text-right animate-fade-in-up" style="animation-delay: 400ms;">
                <div class="space-y-1">
                    <h2 class="text-3xl md:text-4xl font-black text-zinc-900">Hello, I'm Faishol</h2>
                    <p class="text-lg text-zinc-600">Junior Developer</p>
                </div>
            </div>

            <!-- ============================================= -->
            <!-- KOLOM TENGAH: FOTO PROFIL                      -->
            <!-- ============================================= -->
            <div class="my-8 md:my-0 w-3/4 max-w-sm md:w-auto md:max-w-none animate-fade-in-up" style="animation-delay: 200ms;">
                <img src="/assets/images/<?php echo htmlspecialchars($profile['profile_image']); ?>"
                    alt="<?php echo htmlspecialchars($profile['full_name']); ?>"
                    class="max-h-[950px] w-auto object-contain drop-shadow-2xl transition-transform duration-300 hover:scale-105">
            </div>

            <!-- ============================================= -->
            <!-- KOLOM KANAN: Tagline                         -->
            <!-- KUNCI PERUBAHAN: Lebar kolom teks dikurangi menjadi w-1/4 -->
            <!-- ============================================= -->
            <div class="w-full md:w-1/4 text-center md:text-left animate-fade-in-up" style="animation-delay: 400ms;">
                <p class="max-w-xs mx-auto md:mx-0 text-lg text-zinc-600 leading-relaxed">
                    Saya merancang pengalaman digital yang intuitif dengan fondasi kode yang bersih dan efisien. Fokus saya adalah mengubah masalah kompleks menjadi solusi yang skalabel dan ramah pengguna.
                </p>
            </div>
        </div>
    </section>
    <!-- About Me Section -->
    <section id="about" class="py-24 bg-white">
        <div class="container mx-auto px-6">
            <div class="text-sm uppercase font-semibold text-zinc-500 mb-2">(About Me)</div>
            <h2 class="text-4xl md:text-5xl font-bold max-w-3xl leading-tight">A Deep Dive into My Life's Experiences and Lessons Learned</h2>
            <div class="flex flex-col md:flex-row items-center mt-12 gap-12">
                <div class="md:w-5/12">
                    <img src="/assets/images/<?php echo htmlspecialchars($profile['profile_image']); ?>" alt="Baskara" class="rounded-2xl shadow-xl w-full">
                </div>
                <div class="md:w-7/12 text-lg text-zinc-600 space-y-4">
                    <p><?php echo nl2br(htmlspecialchars($profile['about_me'])); ?></p>
                    <p>With experience in my field, I can tackle challenges and provide solutions. My skills enhance my problem-solving and make me a valuable asset to any team.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Expertise Section (Services) -->
    <section class="py-24 bg-zinc-50">
        <div class="container mx-auto px-6">
            <p class="text-sm font-bold uppercase tracking-widest text-zinc-500">OUR FEATURES</p>
            <h2 class="text-4xl md:text-5xl font-bold mt-2">I Have Expertise to Tackle Challenges</h2>
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8 mt-12">
                <?php foreach ($services as $service): ?>
                    <div class="bg-white p-8 rounded-2xl shadow-lg transition-transform transform hover:-translate-y-2">
                        <div class="bg-yellow-300 w-12 h-12 rounded-full flex items-center justify-center mb-5">
                            <!-- Anda bisa menyimpan path SVG di kolom 'icon' -->
                            <img src="/assets/images/icons/<?php echo htmlspecialchars($service['icon']); ?>" class="h-6 w-6">
                        </div>
                        <h3 class="text-xl font-bold"><?php echo htmlspecialchars($service['title']); ?></h3>
                        <p class="mt-2 text-zinc-600 text-sm"><?php echo htmlspecialchars($service['description']); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- My Best Projects Section -->
    <section id="projects" class="py-24 bg-black text-white">
        <div class="container mx-auto px-6">
            <h2 class="text-6xl md:text-8xl font-black tracking-tighter">My Best Projects</h2>
            <div class="flex justify-between items-end mt-4">
                <p class="text-zinc-400 max-w-lg">Whether it's creating a brand identity, designing a website, or developing marketing materials, I strive to understand needs and deliver results that resonate.</p>
                <a href="/pages/projects.php" class="hidden md:inline-block border border-zinc-700 rounded-full py-3 px-6 hover:bg-white hover:text-black transition-colors">See More Works →</a>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 mt-16">
                <?php foreach ($projects as $project): ?>
                    <a href="/pages/project-detail.php?slug=<?php echo htmlspecialchars($project['slug']); ?>" class="block group">
                        <div class="bg-zinc-900 rounded-2xl overflow-hidden h-full flex flex-col">
                            <div class="bg-zinc-800 h-64 overflow-hidden">
                                <img src="/assets/images/projects/<?php echo htmlspecialchars($project['featured_image']); ?>" alt="<?php echo htmlspecialchars($project['title']); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            </div>
                            <div class="p-6 flex-grow">
                                <h3 class="text-2xl font-bold"><?php echo htmlspecialchars($project['title']); ?></h3>
                                <p class="text-zinc-400"><?php echo htmlspecialchars($project['category']); ?></p>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="py-24">
        <div class="container mx-auto px-6">
            <h2 class="text-4xl md:text-5xl font-bold text-center">Testimonials</h2>
            <p class="text-center text-zinc-600 mt-3">Explore customer feedback on my service and its impact on their experiences.</p>
            <div class="relative mt-12">
                <div class="flex overflow-x-auto snap-x snap-mandatory scrollbar-hide">
                    <?php foreach ($testimonials as $testimonial): ?>
                        <div class="snap-center flex-shrink-0 w-full md:w-1/2 lg:w-1/3 p-4">
                            <div class="bg-zinc-100 rounded-2xl p-8 h-full">
                                <p class="text-zinc-700">"<?php echo htmlspecialchars($testimonial['content']); ?>"</p>
                                <div class="flex items-center mt-6">
                                    <img src="/assets/images/avatars/<?php echo htmlspecialchars($testimonial['client_avatar']); ?>" class="w-12 h-12 rounded-full mr-4">
                                    <div>
                                        <p class="font-bold"><?php echo htmlspecialchars($testimonial['client_name']); ?></p>
                                        <p class="text-sm text-zinc-500"><?php echo htmlspecialchars($testimonial['client_position']); ?>, <?php echo htmlspecialchars($testimonial['client_company']); ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

<section id="faq" class="py-20 lg:py-28 bg-white">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-5 lg:gap-16">
            
            <!-- Kolom Kiri: Judul -->
            <div class="lg:col-span-2 text-center lg:text-left mb-12 lg:mb-0">
                <h2 class="text-5xl lg:text-6xl font-black text-zinc-900">
                    Frequently Asked Question
                </h2>
                <p class="mt-4 text-lg text-zinc-500">
                    Here are some common questions along with their answers to help clear up any confusion.
                </p>
            </div>

            <!-- Kolom Kanan: Accordion -->
            <div class="lg:col-span-3">
                <div class="space-y-4" id="faq-accordion">
                    <?php foreach ($faqs as $faq): ?>
                        <div class="faq-item rounded-2xl overflow-hidden transition-all duration-300">
                            <button class="faq-toggle w-full flex justify-between items-center text-left p-5 md:p-6 bg-white border border-zinc-200">
                                <span class="font-bold text-lg text-zinc-900"><?php echo htmlspecialchars($faq['question']); ?></span>
                                <svg class="w-5 h-5 text-zinc-500 transition-transform duration-300 flex-shrink-0 ml-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            <div class="faq-content max-h-0">
                                <p class="p-5 md:p-6 pt-0 text-zinc-600">
                                    <?php echo nl2br(htmlspecialchars($faq['answer'])); ?>
                                </p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

        </div>
    </div>
</section>

</main>
<script src="assets/js/main.js"></script>
<?php
// Sertakan Footer
include 'includes/footer.php';
// Jika sudah login, arahkan ke dashboard
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: admin/dashboard.php');
    exit;
}
?>