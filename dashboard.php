<?php
session_start();
require_once '../assets/db_config.php';
require_once 'includes/functions.php';

validateAdminSession();

// Handle user deletion
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        // After deletion, reorder IDs
        $conn->query("SET @count = 0");
        $conn->query("UPDATE users SET id = @count:= @count + 1");
        $conn->query("ALTER TABLE users AUTO_INCREMENT = 1");
        
        logAuditTrail('User Deletion', "User ID: $id was deleted");
        $success_message = "User deleted successfully!";
    } else {
        $error = "Error deleting user";
    }
}

// Fetch statistics
$total_users = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
$total_departments = $conn->query("SELECT COUNT(DISTINCT department) as count FROM users")->fetch_assoc()['count'];
$recent_activities = $conn->query("SELECT * FROM audit_logs ORDER BY created_at DESC LIMIT 5");

// Fetch all users with search and pagination
$search = isset($_GET['search']) ? $_GET['search'] : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 10;
$offset = ($page - 1) * $per_page;

$where = '';
$params = [];
$types = '';

if ($search) {
    $where = "WHERE full_name LIKE ? OR department LIKE ? OR job_title LIKE ?";
    $search_param = "%$search%";
    $params = [$search_param, $search_param, $search_param];
    $types = "sss";
}

// Get total records for pagination
$count_sql = "SELECT COUNT(*) as total FROM users $where";
if ($params) {
    $stmt = $conn->prepare($count_sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $total = $stmt->get_result()->fetch_assoc()['total'];
} else {
    $total = $conn->query($count_sql)->fetch_assoc()['total'];
}

// Get users with ordered IDs
$sql = "SELECT * FROM users $where ORDER BY id ASC LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);

if ($params) {
    $params[] = $per_page;
    $params[] = $offset;
    $types .= "ii";
    $stmt->bind_param($types, ...$params);
} else {
    $stmt->bind_param("ii", $per_page, $offset);
}

$stmt->execute();
$users = $stmt->get_result();

$total_pages = ceil($total / $per_page);

include 'includes/header.php';
?>

<div class="flex">
    <?php include 'sidebar.php'; ?>

    <div class="ml-64 p-8 w-full">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Dashboard Overview</h1>
            <p class="text-gray-600">Welcome to the SEDCO Staff Directory administration panel.</p>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="stats-card">
                <div class="flex items-center">
                    <div class="stats-icon bg-blue-100">
                        <i class="fas fa-users text-blue-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500">Total Users</p>
                        <h3 class="text-2xl font-bold text-gray-900"><?php echo $total_users; ?></h3>
                    </div>
                </div>
            </div>
            <div class="stats-card">
                <div class="flex items-center">
                    <div class="stats-icon bg-green-100">
                        <i class="fas fa-building text-green-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500">Departments</p>
                        <h3 class="text-2xl font-bold text-gray-900"><?php echo $total_departments; ?></h3>
                    </div>
                </div>
            </div>
            <div class="stats-card">
                <div class="flex items-center">
                    <div class="stats-icon bg-purple-100">
                        <i class="fas fa-clock text-purple-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500">Recent Activities</p>
                        <h3 class="text-2xl font-bold text-gray-900"><?php echo $recent_activities->num_rows; ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Staff Directory -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-gray-900">Staff Directory</h2>
                <a href="add_user.php" class="btn-primary">
                    <i class="fas fa-user-plus"></i>
                    Add New User
                </a>
            </div>

            <div class="mb-6">
                <form method="GET" action="" class="flex gap-4">
                    <div class="flex-1 relative">
                        <input type="text" 
                               name="search" 
                               value="<?php echo htmlspecialchars($search); ?>" 
                               placeholder="Search users..." 
                               class="search-input pl-10">
                        <span class="absolute left-3 top-3 text-gray-400">
                            <i class="fas fa-search"></i>
                        </span>
                    </div>
                    <button type="submit" class="btn-primary">Search</button>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr>
                            <th class="table-header">ID</th>
                            <th class="table-header">Name</th>
                            <th class="table-header">Job Title</th>
                            <th class="table-header">Department</th>
                            <th class="table-header text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php 
                        $counter = ($page - 1) * $per_page + 1;
                        while($row = $users->fetch_assoc()): 
                        ?>
                        <tr class="hover:bg-gray-50">
                            <td class="table-cell font-medium"><?php echo $counter++; ?></td>
                            <td class="table-cell"><?php echo htmlspecialchars($row['full_name']); ?></td>
                            <td class="table-cell"><?php echo htmlspecialchars($row['job_title']); ?></td>
                            <td class="table-cell"><?php echo htmlspecialchars($row['department']); ?></td>
                            <td class="table-cell text-right">
                                <a href="edit_user.php?id=<?php echo $row['id']; ?>" 
                                   class="btn-icon text-blue-600 hover:text-blue-800">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="?delete=<?php echo $row['id']; ?>" 
                                   class="btn-icon text-red-600 hover:text-red-800 ml-3"
                                   onclick="return confirm('Are you sure you want to delete this user?')">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <?php if ($total_pages > 1): ?>
            <div class="mt-6 flex justify-center">
                <div class="flex space-x-1">
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>" 
                           class="pagination-link <?php echo $page === $i ? 'active' : ''; ?>">
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Recent Activities -->
        <div class="mt-8">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Recent Activities</h2>
            <div class="space-y-4">
                <?php while ($activity = $recent_activities->fetch_assoc()): ?>
                <div class="activity-item">
                    <div class="activity-icon">
                        <i class="fas fa-history"></i>
                    </div>
                    <div class="activity-content">
                        <p class="activity-title"><?php echo htmlspecialchars($activity['action']); ?></p>
                        <p class="activity-details"><?php echo htmlspecialchars($activity['details']); ?></p>
                        <p class="activity-time"><?php echo formatDate($activity['created_at']); ?></p>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>