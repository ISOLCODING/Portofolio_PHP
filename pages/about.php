<?php
// pages/about.php
require_once '../includes/functions.php';

require_once '../config/database.php';
// Asumsi ada file config untuk koneksi DB dan fungsi getDatabase()
$database = new Database();
$db = $database->connect();

// Fetch profile info
$profileStmt = $db->query("SELECT * FROM profile LIMIT 1");
$profile = $profileStmt->fetch(PDO::FETCH_ASSOC);

$page_title = 'About Me - ' . htmlspecialchars($profile['full_name'] ?? 'Portfolio');
include '../includes/header.php';

// Fetch experiences
$expStmt = $db->query("SELECT * FROM experiences ORDER BY is_current DESC, end_date DESC, start_date DESC");
$experiences = $expStmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch education
$eduStmt = $db->query("SELECT * FROM education ORDER BY is_current DESC, end_date DESC, start_date DESC");
$education = $eduStmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch skills grouped by category
$skillStmt = $db->query("SELECT * FROM skills ORDER BY category, display_order ASC, proficiency_level DESC");
$skillsRaw = $skillStmt->fetchAll(PDO::FETCH_ASSOC);
$skills = [];
foreach ($skillsRaw as $skill) {
    $skills[$skill['category']][] = $skill;
}
?>

<main id="about">
    <!-- Section: About Me Header -->
    <section class="pt-32 pb-20 bg-zinc-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-3 gap-12 items-center">
                <div class="md:col-span-1 flex justify-center">
                    <img src="/assets/images/<?php echo htmlspecialchars($profile['profile_image'] ?? 'default.jpg'); ?>" alt="Profile Picture" class="w-64 h-64 rounded-full object-cover shadow-2xl border-8 border-white">
                </div>
                <div class="md:col-span-2 text-center md:text-left">
                    <span class="text-yellow-500 font-bold">ABOUT ME</span>
                    <h1 class="text-5xl md:text-6xl font-extrabold text-zinc-900 mt-2 mb-4"><?php echo htmlspecialchars($profile['full_name'] ?? 'Your Name'); ?></h1>
                    <h2 class="text-2xl text-zinc-700 font-semibold mb-6"><?php echo htmlspecialchars($profile['title'] ?? 'Professional Title'); ?></h2>
                    <p class="text-lg text-zinc-600 leading-relaxed"><?php echo htmlspecialchars($profile['bio'] ?? ''); ?></p>
                    <?php if (!empty($profile['resume_file'])): ?>
                        <a href="/assets/files/<?php echo htmlspecialchars($profile['resume_file']); ?>" target="_blank" class="inline-block mt-8 px-8 py-3 bg-zinc-900 text-white rounded-lg font-semibold hover:bg-zinc-700 transition duration-300">
                            Download My Resume
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Section: Experience & Education Timeline -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid md:grid-cols-2 gap-16">
            <!-- Experience -->
            <div>
                <h3 class="text-3xl font-bold text-zinc-900 mb-10">Work Experience</h3>
                <div class="relative border-l-2 border-zinc-200 pl-8 space-y-12">
                    <?php foreach ($experiences as $exp): ?>
                    <div class="relative">
                        <div class="absolute -left-10 top-1 w-4 h-4 bg-yellow-400 rounded-full border-4 border-white"></div>
                        <p class="text-sm font-semibold text-zinc-500">
                            <?php echo format_date($exp['start_date'], 'M Y'); ?> - <?php echo $exp['is_current'] ? 'Present' : format_date($exp['end_date'], 'M Y'); ?>
                        </p>
                        <h4 class="text-xl font-bold text-zinc-800 mt-1"><?php echo htmlspecialchars($exp['position']); ?></h4>
                        <p class="text-zinc-600 font-medium"><?php echo htmlspecialchars($exp['company_name']); ?></p>
                        <p class="mt-2 text-zinc-500 text-sm leading-relaxed"><?php echo nl2br(htmlspecialchars($exp['description'])); ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Education -->
            <div>
                <h3 class="text-3xl font-bold text-zinc-900 mb-10">Education</h3>
                <div class="relative border-l-2 border-zinc-200 pl-8 space-y-12">
                     <?php foreach ($education as $edu): ?>
                    <div class="relative">
                        <div class="absolute -left-10 top-1 w-4 h-4 bg-yellow-400 rounded-full border-4 border-white"></div>
                         <p class="text-sm font-semibold text-zinc-500">
                            <?php echo format_date($edu['start_date'], 'M Y'); ?> - <?php echo $edu['is_current'] ? 'Present' : format_date($edu['end_date'], 'M Y'); ?>
                        </p>
                        <h4 class="text-xl font-bold text-zinc-800 mt-1"><?php echo htmlspecialchars($edu['degree']); ?></h4>
                        <p class="text-zinc-600 font-medium"><?php echo htmlspecialchars($edu['institution']); ?></p>
                         <p class="mt-2 text-zinc-500 text-sm leading-relaxed"><?php echo nl2br(htmlspecialchars($edu['description'])); ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Section: Skills -->
    <section class="py-24 bg-zinc-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl font-extrabold text-zinc-900">My Skills</h2>
            <p class="mt-4 max-w-2xl mx-auto text-lg text-zinc-600">A showcase of my technical and professional abilities.</p>
            
            <?php foreach ($skills as $category => $skillList): ?>
            <div class="mt-16">
                <h3 class="text-2xl font-bold text-zinc-800 capitalize mb-8"><?php echo htmlspecialchars($category); ?></h3>
                <div class="flex flex-wrap justify-center gap-6">
                    <?php foreach ($skillList as $skill): ?>
                    <div class="bg-white rounded-lg shadow-sm p-5 flex items-center space-x-4 min-w-[200px] hover:shadow-md transition-shadow">
                        <?php if (!empty($skill['icon'])): ?>
                            <img src="/assets/icons/<?php echo htmlspecialchars($skill['icon']); ?>" alt="<?php echo htmlspecialchars($skill['name']); ?>" class="w-10 h-10">
                        <?php endif; ?>
                        <div>
                            <h4 class="font-semibold text-zinc-800"><?php echo htmlspecialchars($skill['name']); ?></h4>
                            <div class="w-24 bg-zinc-200 rounded-full h-1.5 mt-1">
                                <div class="bg-yellow-400 h-1.5 rounded-full" style="width: <?php echo intval($skill['proficiency_level']) * 20; ?>%"></div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

</main>

<?php include '../includes/footer.php'; ?>