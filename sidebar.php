<?php
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: index.php");
    exit();
}

$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="w-64 bg-white shadow-xl h-screen fixed">
    <div class="p-6 border-b">
        <img src="../img/logosedco.svg" alt="SEDCO Logo" class="h-12 mx-auto mb-4">
        <div class="text-center">
            <p class="text-gray-900 font-semibold">Welcome, Admin</p>
            <p class="text-sm text-gray-600"><?php echo date('l, j F Y'); ?></p>
        </div>
    </div>
    <nav class="mt-6 px-4">
        <a href="dashboard.php" class="sidebar-link <?php echo $current_page === 'dashboard.php' ? 'bg-blue-50 text-blue-600' : ''; ?>">
            <i class="fas fa-chart-line mr-2"></i> Dashboard
        </a>
        <div class="mt-4">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2 px-4">Users</p>
            <a href="dashboard.php" class="sidebar-sublink <?php echo $current_page === 'dashboard.php' ? 'text-blue-600' : ''; ?>">
                <i class="fas fa-users mr-2"></i> View All Users
            </a>
            <a href="add_user.php" class="sidebar-sublink <?php echo $current_page === 'add_user.php' ? 'text-blue-600' : ''; ?>">
                <i class="fas fa-user-plus mr-2"></i> Add New User
            </a>
        </div>
        <div class="mt-4">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2 px-4">Access Control</p>
            <a href="role_management.php" class="sidebar-sublink <?php echo $current_page === 'role_management.php' ? 'text-blue-600' : ''; ?>">
                <i class="fas fa-user-shield mr-2"></i> Role Management
            </a>
            <a href="audit_logs.php" class="sidebar-sublink <?php echo $current_page === 'audit_logs.php' ? 'text-blue-600' : ''; ?>">
                <i class="fas fa-history mr-2"></i> Audit Logs
            </a>
        </div>
        <div class="mt-4">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2 px-4">Settings</p>
            <a href="profile_settings.php" class="sidebar-sublink <?php echo $current_page === 'profile_settings.php' ? 'text-blue-600' : ''; ?>">
                <i class="fas fa-user-cog mr-2"></i> Profile Settings
            </a>
            <a href="system_preferences.php" class="sidebar-sublink <?php echo $current_page === 'system_preferences.php' ? 'text-blue-600' : ''; ?>">
                <i class="fas fa-cogs mr-2"></i> System Preferences
            </a>
        </div>
        <div class="absolute bottom-0 left-0 right-0 p-4">
            <a href="logout.php" class="btn-danger w-full text-center">
                <i class="fas fa-sign-out-alt mr-2"></i> Logout
            </a>
        </div>
    </nav>
</div>