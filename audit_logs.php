<?php
session_start();
require_once '../assets/db_config.php';
require_once 'includes/functions.php';

validateAdminSession();

// Get audit logs with pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 10;
$offset = ($page - 1) * $per_page;

$search = isset($_GET['search']) ? $_GET['search'] : '';
$where = '';
$params = [];
$types = '';

if ($search) {
    $where = "WHERE username LIKE ? OR action LIKE ? OR details LIKE ?";
    $search_param = "%$search%";
    $params = [$search_param, $search_param, $search_param];
    $types = "sss";
}

// Get total records for pagination
$count_sql = "SELECT COUNT(*) as total FROM audit_logs $where";
if ($params) {
    $stmt = $conn->prepare($count_sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $total = $stmt->get_result()->fetch_assoc()['total'];
} else {
    $total = $conn->query($count_sql)->fetch_assoc()['total'];
}

// Get logs
$sql = "SELECT * FROM audit_logs $where ORDER BY created_at DESC LIMIT ? OFFSET ?";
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
$logs = $stmt->get_result();

$total_pages = ceil($total / $per_page);

include 'includes/header.php';
?>

<div class="flex">
    <?php include 'sidebar.php'; ?>

    <div class="ml-64 p-8 w-full">
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900">Audit Logs</h1>
            <p class="text-gray-600">System activity and change history</p>
        </div>

        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <div class="mb-4">
                    <form method="GET" action="" class="flex gap-4">
                        <input type="text" 
                               name="search" 
                               value="<?php echo htmlspecialchars($search); ?>" 
                               placeholder="Search logs..." 
                               class="flex-1 form-input">
                        <button type="submit" class="btn-primary">
                            Search
                        </button>
                    </form>
                </div>

                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th class="table-header">Timestamp</th>
                            <th class="table-header">User</th>
                            <th class="table-header">Action</th>
                            <th class="table-header">Details</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php while ($log = $logs->fetch_assoc()): ?>
                        <tr>
                            <td class="table-cell"><?php echo formatDate($log['created_at']); ?></td>
                            <td class="table-cell"><?php echo htmlspecialchars($log['username']); ?></td>
                            <td class="table-cell"><?php echo htmlspecialchars($log['action']); ?></td>
                            <td class="table-cell"><?php echo htmlspecialchars($log['details']); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>

                <?php if ($total_pages > 1): ?>
                <div class="mt-4 flex justify-center">
                    <div class="flex space-x-2">
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>" 
                               class="px-3 py-1 border rounded <?php echo $page === $i ? 'bg-blue-500 text-white' : 'text-gray-600'; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>