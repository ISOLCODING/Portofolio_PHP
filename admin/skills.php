<?php
// /admin/skills.php
$page_title = 'Manage Skills';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/../config/database.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // CREATE - Add New Skill
    if (isset($_POST['add_skill'])) {
        $name = trim($_POST['name']);
        $category = trim($_POST['category']);
        $proficiency_level = trim($_POST['proficiency_level']);
        $icon = trim($_POST['icon']);
        $description = trim($_POST['description']);
        $display_order = intval($_POST['display_order']);
        $is_featured = isset($_POST['is_featured']) ? 1 : 0;
        
        try {
            $stmt = $db->prepare("INSERT INTO skills (name, category, proficiency_level, icon, description, display_order, is_featured, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
            $stmt->execute([$name, $category, $proficiency_level, $icon, $description, $display_order, $is_featured]);
            $message = "Skill added successfully!";
            $message_type = "success";
        } catch(PDOException $e) {
            $message = "Error adding skill: " . $e->getMessage();
            $message_type = "error";
        }
    }
    
    // UPDATE - Edit Skill
    elseif (isset($_POST['update_skill'])) {
        $id = intval($_POST['skill_id']);
        $name = trim($_POST['name']);
        $category = trim($_POST['category']);
        $proficiency_level = trim($_POST['proficiency_level']);
        $icon = trim($_POST['icon']);
        $description = trim($_POST['description']);
        $display_order = intval($_POST['display_order']);
        $is_featured = isset($_POST['is_featured']) ? 1 : 0;
        
        try {
            $stmt = $db->prepare("UPDATE skills SET name=?, category=?, proficiency_level=?, icon=?, description=?, display_order=?, is_featured=?, updated_at=NOW() WHERE id=?");
            $stmt->execute([$name, $category, $proficiency_level, $icon, $description, $display_order, $is_featured, $id]);
            $message = "Skill updated successfully!";
            $message_type = "success";
        } catch(PDOException $e) {
            $message = "Error updating skill: " . $e->getMessage();
            $message_type = "error";
        }
    }
    
    // DELETE - Remove Skill
    elseif (isset($_POST['delete_skill'])) {
        $skill_id = intval($_POST['skill_id']);
        
        try {
            $stmt = $db->prepare("DELETE FROM skills WHERE id = ?");
            if ($stmt->execute([$skill_id])) {
                $message = "Skill deleted successfully!";
                $message_type = "success";
            }
        } catch(PDOException $e) {
            $message = "Error deleting skill: " . $e->getMessage();
            $message_type = "error";
        }
    }
}

// Get skill for editing
$editing_skill = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $stmt = $db->prepare("SELECT * FROM skills WHERE id = ?");
    $stmt->execute([intval($_GET['edit'])]);
    $editing_skill = $stmt->fetch();
}

// Get all skills grouped by category
$skillsStmt = $db->query("SELECT * FROM skills ORDER BY category ASC, display_order ASC, name ASC");
$all_skills = $skillsStmt->fetchAll();

// Group skills by category
$skills_by_category = [];
foreach ($all_skills as $skill) {
    $skills_by_category[$skill['category']][] = $skill;
}

// Get skill categories for stats
$categories = array_keys($skills_by_category);

?>

<div class="max-w-6xl mx-auto">
    
    <?php if (isset($message)): ?>
        <div class="mb-4 p-4 rounded-md <?php echo $message_type === 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <!-- STATS CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="p-2 rounded-md bg-blue-100">
                    <i class="fas fa-code text-blue-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Total Skills</p>
                    <p class="text-2xl font-semibold text-gray-900"><?php echo count($all_skills); ?></p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="p-2 rounded-md bg-green-100">
                    <i class="fas fa-star text-green-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Featured Skills</p>
                    <p class="text-2xl font-semibold text-gray-900">
                        <?php echo count(array_filter($all_skills, function($skill) { return $skill['is_featured']; })); ?>
                    </p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="p-2 rounded-md bg-purple-100">
                    <i class="fas fa-layer-group text-purple-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Categories</p>
                    <p class="text-2xl font-semibold text-gray-900"><?php echo count($categories); ?></p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="p-2 rounded-md bg-yellow-100">
                    <i class="fas fa-chart-line text-yellow-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Expert proficiency_level</p>
                    <p class="text-2xl font-semibold text-gray-900">
                        <?php echo count(array_filter($all_skills, function($skill) { return $skill['proficiency_level'] === 'Expert'; })); ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- ADD/EDIT FORM -->
    <div class="bg-white shadow-md rounded-lg p-6 mb-6">
        <h3 class="text-lg font-semibold mb-4"><?php echo $editing_skill ? 'Edit Skill' : 'Add New Skill'; ?></h3>
        
        <form method="POST" class="space-y-4">
            <?php if ($editing_skill): ?>
                <input type="hidden" name="skill_id" value="<?php echo $editing_skill['id']; ?>">
            <?php endif; ?>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Skill Name *</label>
                    <input type="text" name="name" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500" 
                           value="<?php echo $editing_skill ? htmlspecialchars($editing_skill['name']) : ''; ?>" placeholder="e.g. PHP, JavaScript, React">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Category *</label>
                    <select name="category" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">Select Category</option>
                        <option value="Programming Languages" <?php echo ($editing_skill && $editing_skill['category'] === 'Programming Languages') ? 'selected' : ''; ?>>Programming Languages</option>
                        <option value="Frontend Development" <?php echo ($editing_skill && $editing_skill['category'] === 'Frontend Development') ? 'selected' : ''; ?>>Frontend Development</option>
                        <option value="Backend Development" <?php echo ($editing_skill && $editing_skill['category'] === 'Backend Development') ? 'selected' : ''; ?>>Backend Development</option>
                        <option value="Database" <?php echo ($editing_skill && $editing_skill['category'] === 'Database') ? 'selected' : ''; ?>>Database</option>
                        <option value="DevOps & Tools" <?php echo ($editing_skill && $editing_skill['category'] === 'DevOps & Tools') ? 'selected' : ''; ?>>DevOps & Tools</option>
                        <option value="Design" <?php echo ($editing_skill && $editing_skill['category'] === 'Design') ? 'selected' : ''; ?>>Design</option>
                        <option value="Mobile Development" <?php echo ($editing_skill && $editing_skill['category'] === 'Mobile Development') ? 'selected' : ''; ?>>Mobile Development</option>
                        <option value="Other" <?php echo ($editing_skill && $editing_skill['category'] === 'Other') ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Skill proficiency_level *</label>
                    <select name="proficiency_level" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">Select proficiency_level</option>
                        <option value="Beginner" <?php echo ($editing_skill && $editing_skill['proficiency_level'] === 'Beginner') ? 'selected' : ''; ?>>Beginner</option>
                        <option value="Intermediate" <?php echo ($editing_skill && $editing_skill['proficiency_level'] === 'Intermediate') ? 'selected' : ''; ?>>Intermediate</option>
                        <option value="Advanced" <?php echo ($editing_skill && $editing_skill['proficiency_level'] === 'Advanced') ? 'selected' : ''; ?>>Advanced</option>
                        <option value="Expert" <?php echo ($editing_skill && $editing_skill['proficiency_level'] === 'Expert') ? 'selected' : ''; ?>>Expert</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Icon (Font Awesome)</label>
                    <input type="text" name="icon" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500" 
                           value="<?php echo $editing_skill ? htmlspecialchars($editing_skill['icon']) : ''; ?>" placeholder="fas fa-code">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Display Order</label>
                    <input type="number" name="display_order" min="1" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500" 
                           value="<?php echo $editing_skill ? $editing_skill['display_order'] : '1'; ?>">
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea name="description" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500" 
                <textarea name="description" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500" 
                          placeholder="Brief description of your experience with this skill"><?php echo $editing_skill ? htmlspecialchars($editing_skill['description'] ?? '') : ''; ?></textarea>
            </div>
            
            <div>
                <label class="flex items-center">
                    <input type="checkbox" name="is_featured" <?php echo ($editing_skill && $editing_skill['is_featured']) ? 'checked' : ''; ?> 
                           class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                    <span class="ml-2 text-sm text-gray-700">Featured Skill (show on homepage)</span>
                </label>
            </div>
            
            <div class="flex gap-2">
                <?php if ($editing_skill): ?>
                    <button type="submit" name="update_skill" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md">Update Skill</button>
                    <a href="skills.php" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md">Cancel</a>
                <?php else: ?>
                    <button type="submit" name="add_skill" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md">Add Skill</button>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- SKILLS LIST -->
    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold">All Skills</h3>
        </div>
        
        <?php if (empty($all_skills)): ?>
            <div class="px-6 py-8 text-center text-gray-500">
                <i class="fas fa-tools text-4xl mb-2"></i>
                <p>No skills found. Add your first skill above!</p>
            </div>
        <?php else: ?>
            <?php foreach ($skills_by_category as $category => $skills): ?>
                <div class="border-b border-gray-200 last:border-b-0">
                    <div class="px-6 py-3 bg-gray-50">
                        <h4 class="font-medium text-gray-900"><?php echo htmlspecialchars($category); ?> (<?php echo count($skills); ?>)</h4>
                    </div>
                    <div class="px-6 py-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            <?php foreach ($skills as $skill): ?>
                                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                                    <div class="flex items-start justify-between">
                                        <div class="flex items-center">
                                            <?php if (!empty($skill['icon'])): ?>
                                                <i class="<?php echo htmlspecialchars($skill['icon']); ?> text-indigo-600 mr-2"></i>
                                            <?php endif; ?>
                                            <div>
                                                <h5 class="font-medium text-gray-900"><?php echo htmlspecialchars($skill['name']); ?></h5>
                                                <div class="flex items-center mt-1">
                                                    <span class="text-xs px-2 py-1 rounded-full 
                                                        <?php 
                                                        switch($skill['proficiency_level']) {
                                                            case 'Expert': echo 'bg-green-100 text-green-800'; break;
                                                            case 'Advanced': echo 'bg-blue-100 text-blue-800'; break;
                                                            case 'Intermediate': echo 'bg-yellow-100 text-yellow-800'; break;
                                                            case 'Beginner': echo 'bg-gray-100 text-gray-800'; break;
                                                        }
                                                        ?>">
                                                        <?php echo htmlspecialchars($skill['proficiency_level']); ?>
                                                    </span>
                                                    <?php if ($skill['is_featured']): ?>
                                                        <span class="ml-1 text-xs px-2 py-1 bg-purple-100 text-purple-800 rounded-full">Featured</span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex space-x-1">
                                            <a href="?edit=<?php echo $skill['id']; ?>" 
                                               class="text-indigo-600 hover:text-indigo-900 text-sm">Edit</a>
                                            <form method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this skill?');">
                                                <input type="hidden" name="skill_id" value="<?php echo $skill['id']; ?>">
                                                <button type="submit" name="delete_skill" class="text-red-600 hover:text-red-900 text-sm ml-2">Delete</button>
                                            </form>
                                        </div>
                                    </div>
                                    <?php if (!empty($skill['description'])): ?>
                                        <p class="text-sm text-gray-600 mt-2"><?php echo htmlspecialchars($skill['description']); ?></p>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>