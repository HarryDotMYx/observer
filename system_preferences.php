<?php
session_start();
require_once '../assets/db_config.php';
require_once 'includes/functions.php';

validateAdminSession();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $language = $_POST['language'];
    $timezone = $_POST['timezone'];
    $email_notifications = isset($_POST['email_notifications']) ? 1 : 0;
    
    // Update admin settings
    $admin_id = $_SESSION['admin_id'];
    $stmt = $conn->prepare("INSERT INTO admin_settings (admin_id, language, timezone, email_notifications) 
                           VALUES (?, ?, ?, ?) 
                           ON DUPLICATE KEY UPDATE 
                           language = VALUES(language), 
                           timezone = VALUES(timezone), 
                           email_notifications = VALUES(email_notifications)");
    $stmt->bind_param("issi", $admin_id, $language, $timezone, $email_notifications);
    
    if ($stmt->execute()) {
        logAuditTrail('Settings Update', 'System preferences updated');
        $success_message = "System preferences updated successfully!";
    } else {
        $error = "Error updating preferences";
    }
}

// Get current settings
$admin_id = $_SESSION['admin_id'];
$stmt = $conn->prepare("SELECT * FROM admin_settings WHERE admin_id = ?");
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$settings = $stmt->get_result()->fetch_assoc();

include 'includes/header.php';
?>

<div class="flex">
    <?php include 'sidebar.php'; ?>

    <div class="ml-64 p-8 w-full">
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900">System Preferences</h1>
            <p class="text-gray-600">Configure system-wide settings and preferences</p>
        </div>

        <?php if (isset($success_message)): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <?php echo $success_message; ?>
            </div>
        <?php endif; ?>

        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <form method="POST" action="">
                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Default Language</label>
                            <select name="language" class="form-input">
                                <option value="en" <?php echo ($settings['language'] ?? 'en') === 'en' ? 'selected' : ''; ?>>English</option>
                                <option value="ms" <?php echo ($settings['language'] ?? '') === 'ms' ? 'selected' : ''; ?>>Bahasa Malaysia</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Time Zone</label>
                            <select name="timezone" class="form-input">
                                <option value="Asia/Kuala_Lumpur" <?php echo ($settings['timezone'] ?? 'Asia/Kuala_Lumpur') === 'Asia/Kuala_Lumpur' ? 'selected' : ''; ?>>Asia/Kuala_Lumpur</option>
                                <option value="UTC" <?php echo ($settings['timezone'] ?? '') === 'UTC' ? 'selected' : ''; ?>>UTC</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Email Settings</label>
                            <div class="mt-2">
                                <label class="inline-flex items-center">
                                    <input type="checkbox" 
                                           name="email_notifications" 
                                           class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                           <?php echo ($settings['email_notifications'] ?? true) ? 'checked' : ''; ?>>
                                    <span class="ml-2">Enable email notifications</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-6">
                        <button type="submit" class="btn-primary">
                            Save Preferences
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>