<?php
// pages/projects.php
require_once '../includes/functions.php';
require_once '../config/database.php';
$database = new Database();
$db = $database->connect();
// Fetch profile info for header/footer
$profileStmt = $db->query("SELECT full_name FROM profile LIMIT 1");
$profile = $profileStmt->fetch(PDO::FETCH_ASSOC);

$page_title = 'My Projects - ' . htmlspecialchars($profile['full_name'] ?? 'Portfolio');
include '../includes/header.php';

// Fetch all projects with their technologies using GROUP_CONCAT
$projectsStmt = $db->query("
    SELECT 
        p.*, 
        GROUP_CONCAT(pt.technology_name SEPARATOR ', ') AS technologies
    FROM 
        projects p
    LEFT JOIN 
        project_technologies pt ON p.id = pt.project_id
    GROUP BY 
        p.id
    ORDER BY 
        p.display_order ASC, p.end_date DESC
");
$projects = $projectsStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<main id="projects">
    <section class="pt-32 pb-24 bg-zinc-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-6xl font-extrabold text-zinc-900">My Portfolio</h1>
            <p class="mt-4 max-w-3xl mx-auto text-lg text-zinc-600">
                A selection of projects that I'm proud of. Each one represents a challenge I've overcome and a skill I've honed.
            </p>
        </div>
    </section>

    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                <?php if (empty($projects)): ?>
                    <p class="col-span-full text-center text-zinc-500">No projects found.</p>
                <?php else: ?>
                    <?php foreach ($projects as $project): ?>
                    <div class="bg-white rounded-lg shadow-md overflow-hidden group transform hover:-translate-y-2 transition-transform duration-300">
                        <a href="project-detail.php?slug=<?php echo htmlspecialchars($project['slug']); ?>">
                            <div class="relative">
                                <img src="/assets/images/projects/<?php echo htmlspecialchars($project['featured_image']); ?>" alt="<?php echo htmlspecialchars($project['title']); ?>" class="w-full h-56 object-cover">
                                <div class="absolute inset-0 bg-black bg-opacity-20 group-hover:bg-opacity-10 transition-opacity duration-300"></div>
                            </div>
                            <div class="p-6">
                                <h3 class="text-xl font-bold text-zinc-900 mb-2"><?php echo htmlspecialchars($project['title']); ?></h3>
                                <p class="text-zinc-600 text-sm mb-4 h-16"><?php echo truncate_text(htmlspecialchars($project['short_description']), 120); ?></p>
                                
                                <?php if(!empty($project['technologies'])): ?>
                                <div class="flex flex-wrap gap-2">
                                    <?php $techs = explode(', ', $project['technologies']); ?>
                                    <?php foreach ($techs as $tech): ?>
                                    <span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded-full"><?php echo htmlspecialchars($tech); ?></span>
                                    <?php endforeach; ?>
                                </div>
                                <?php endif; ?>
                            </div>
                        </a>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>

<?php include '../includes/footer.php'; ?>