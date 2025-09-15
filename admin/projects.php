<?php
// /admin/projects.php
$page_title = 'Manage Projects';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/../config/database.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // CREATE - Add New Project
    if (isset($_POST['add_project'])) {
        $title = trim($_POST['title']);
        $category = trim($_POST['category']);
        $description = trim($_POST['description']);
        $github_url = trim($_POST['github_url']);
        $live_url = trim($_POST['live_url']);
        $technologies = trim($_POST['technologies']);
        $display_order = intval($_POST['display_order']);
        
        // Handle file upload
        $featured_image = '';
        if (!empty($_FILES['featured_image']['name'])) {
            $upload_dir = __DIR__ . '/../assets/images/projects/';
            $file_extension = pathinfo($_FILES['featured_image']['name'], PATHINFO_EXTENSION);
            $featured_image = 'project_' . time() . '.' . $file_extension;
            $upload_path = $upload_dir . $featured_image;
            
            if (move_uploaded_file($_FILES['featured_image']['tmp_name'], $upload_path)) {
                // File uploaded successfully
            } else {
                $featured_image = '';
            }
        }
        
        try {
            $stmt = $db->prepare("INSERT INTO projects (title, category, description, featured_image, github_url, live_url, technologies, display_order, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
            $stmt->execute([$title, $category, $description, $featured_image, $github_url, $live_url, $technologies, $display_order]);
            $message = "Project added successfully!";
            $message_type = "success";
        } catch(PDOException $e) {
            $message = "Error adding project: " . $e->getMessage();
            $message_type = "error";
        }
    }
    
    // UPDATE - Edit Project
    elseif (isset($_POST['update_project'])) {
        $id = intval($_POST['project_id']);
        $title = trim($_POST['title']);
        $category = trim($_POST['category']);
        $description = trim($_POST['description']);
        $github_url = trim($_POST['github_url']);
        $live_url = trim($_POST['live_url']);
        $technologies = trim($_POST['technologies']);
        $display_order = intval($_POST['display_order']);
        
        // Handle file upload
        $featured_image = $_POST['current_image'];
        if (!empty($_FILES['featured_image']['name'])) {
            $upload_dir = __DIR__ . '/../assets/images/projects/';
            $file_extension = pathinfo($_FILES['featured_image']['name'], PATHINFO_EXTENSION);
            $new_image = 'project_' . time() . '.' . $file_extension;
            $upload_path = $upload_dir . $new_image;
            
            if (move_uploaded_file($_FILES['featured_image']['tmp_name'], $upload_path)) {
                // Delete old image
                if ($featured_image && file_exists($upload_dir . $featured_image)) {
                    unlink($upload_dir . $featured_image);
                }
                $featured_image = $new_image;
            }
        }
        
        try {
            $stmt = $db->prepare("UPDATE projects SET title=?, category=?, description=?, featured_image=?, github_url=?, live_url=?, technologies=?, display_order=?, updated_at=NOW() WHERE id=?");
            $stmt->execute([$title, $category, $description, $featured_image, $github_url, $live_url, $technologies, $display_order, $id]);
            $message = "Project updated successfully!";
            $message_type = "success";
        } catch(PDOException $e) {
            $message = "Error updating project: " . $e->getMessage();
            $message_type = "error";
        }
    }
    
    // DELETE - Remove Project
    elseif (isset($_POST['delete_project'])) {
        $project_id = intval($_POST['project_id']);
        
        try {
            // Get image filename before deleting
            $stmt = $db->prepare("SELECT featured_image FROM projects WHERE id = ?");
            $stmt->execute([$project_id]);
            $image_to_delete = $stmt->fetchColumn();
            
            // Delete from database
            $deleteStmt = $db->prepare("DELETE FROM projects WHERE id = ?");
            if ($deleteStmt->execute([$project_id])) {
                // Delete image file
                if ($image_to_delete && file_exists(__DIR__ . '/../assets/images/projects/' . $image_to_delete)) {
                    unlink(__DIR__ . '/../assets/images/projects/' . $image_to_delete);
                }
                $message = "Project deleted successfully!";
                $message_type = "success";
            }
        } catch(PDOException $e) {
            $message = "Error deleting project: " . $e->getMessage();
            $message_type = "error";
        }
    }
}

// Get project for editing
$editing_project = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $stmt = $db->prepare("SELECT * FROM projects WHERE id = ?");
    $stmt->execute([intval($_GET['edit'])]);
    $editing_project = $stmt->fetch();
}

// Get all projects
$projectsStmt = $db->query("SELECT * FROM projects ORDER BY display_order ASC, created_at DESC");
$projects = $projectsStmt->fetchAll();

?>

<div class="max-w-6xl mx-auto">
    
    <?php if (isset($message)): ?>
        <div class="mb-4 p-4 rounded-md <?php echo $message_type === 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <!-- ADD/EDIT FORM -->
    <div class="bg-white shadow-md rounded-lg p-6 mb-6">
        <h3 class="text-lg font-semibold mb-4"><?php echo $editing_project ? 'Edit Project' : 'Add New Project'; ?></h3>
        
        <form method="POST" enctype="multipart/form-data" class="space-y-4">
            <?php if ($editing_project): ?>
                <input type="hidden" name="project_id" value="<?php echo $editing_project['id']; ?>">
                <input type="hidden" name="current_image" value="<?php echo $editing_project['featured_image']; ?>">
            <?php endif; ?>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Title *</label>
                    <input type="text" name="title" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500" 
                           value="<?php echo $editing_project ? htmlspecialchars($editing_project['title']) : ''; ?>">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Category *</label>
                    <select name="category" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">Select Category</option>
                        <option value="Web Development" <?php echo ($editing_project && $editing_project['category'] === 'Web Development') ? 'selected' : ''; ?>>Web Development</option>
                        <option value="Mobile App" <?php echo ($editing_project && $editing_project['category'] === 'Mobile App') ? 'selected' : ''; ?>>Mobile App</option>
                        <option value="Desktop App" <?php echo ($editing_project && $editing_project['category'] === 'Desktop App') ? 'selected' : ''; ?>>Desktop App</option>
                        <option value="UI/UX Design" <?php echo ($editing_project && $editing_project['category'] === 'UI/UX Design') ? 'selected' : ''; ?>>UI/UX Design</option>
                        <option value="Other" <?php echo ($editing_project && $editing_project['category'] === 'Other') ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Description *</label>
                <textarea name="description" required rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500"><?php echo $editing_project ? htmlspecialchars($editing_project['description']) : ''; ?></textarea>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Featured Image</label>
                <input type="file" name="featured_image" accept="image/*" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <?php if ($editing_project && $editing_project['featured_image']): ?>
                    <p class="text-sm text-gray-500 mt-1">Current: <?php echo htmlspecialchars($editing_project['featured_image']); ?></p>
                <?php endif; ?>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">GitHub URL</label>
                    <input type="url" name="github_url" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500" 
                           value="<?php echo $editing_project ? htmlspecialchars($editing_project['github_url']) : ''; ?>">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Live Demo URL</label>
                    <input type="url" name="live_url" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500" 
                           value="<?php echo $editing_project ? htmlspecialchars($editing_project['live_url']) : ''; ?>">
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Technologies (comma separated)</label>
                    <input type="text" name="technologies" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500" 
                           value="<?php echo $editing_project ? htmlspecialchars($editing_project['technologies']) : ''; ?>" placeholder="PHP, MySQL, JavaScript">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Display Order</label>
                    <input type="number" name="display_order" min="1" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500" 
                           value="<?php echo $editing_project ? $editing_project['display_order'] : '1'; ?>">
                </div>
            </div>
            
            <div class="flex gap-2">
                <?php if ($editing_project): ?>
                    <button type="submit" name="update_project" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md">Update Project</button>
                    <a href="projects.php" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md">Cancel</a>
                <?php else: ?>
                    <button type="submit" name="add_project" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md">Add Project</button>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- PROJECTS LIST -->
    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold">All Projects (<?php echo count($projects); ?>)</h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Image</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Title</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Technologies</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php if (empty($projects)): ?>
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                <i class="fas fa-folder-open text-4xl mb-2"></i>
                                <p>No projects found. Add your first project above!</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($projects as $project): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <?php if ($project['featured_image']): ?>
                                        <img src="/assets/images/projects/<?php echo htmlspecialchars($project['featured_image']); ?>" 
                                             alt="Project Image" class="h-12 w-16 object-cover rounded-md">
                                    <?php else: ?>
                                        <div class="h-12 w-16 bg-gray-200 rounded-md flex items-center justify-center">
                                            <i class="fas fa-image text-gray-400"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900"><?php echo htmlspecialchars($project['title']); ?></div>
                                    <div class="text-sm text-gray-500"><?php echo htmlspecialchars(substr($project['description'], 0, 50)) . '...'; ?></div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900"><?php echo htmlspecialchars($project['category']); ?></td>
                                <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate"><?php echo htmlspecialchars($project['technologies'] ?: 'N/A'); ?></td>
                                <td class="px-6 py-4 text-sm text-gray-900"><?php echo $project['display_order']; ?></td>
                                <td class="px-6 py-4 text-right text-sm font-medium space-x-2">
                                    <a href="?edit=<?php echo $project['id']; ?>" 
                                       class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                    <form method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this project?');">
                                        <input type="hidden" name="project_id" value="<?php echo $project['id']; ?>">
                                        <button type="submit" name="delete_project" class="text-red-600 hover:text-red-900">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>