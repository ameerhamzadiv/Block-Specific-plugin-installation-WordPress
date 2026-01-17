<?php
/**
 * Create mu-plugins name Folder in /wp-content/ Example: /wp-content/mu-plugins/ and create any file name.php 
 * MU-Plugin: Block Backup Plugins & Notify Admin (Using plugin_info)
 */

add_action('upgrader_process_complete', function ($upgrader_object, $options) {

    // Only care about plugin installs
    if ($options['action'] !== 'install' || $options['type'] !== 'plugin') return;

    // Get user info
    $user = wp_get_current_user();
    $user_name = $user ? $user->user_login : 'unknown user';
    $user_email = $user ? $user->user_email : '';

    $admin_email = 'any_email';

    // Get installed plugin path
    $plugin_path = method_exists($upgrader_object, 'plugin_info') ? $upgrader_object->plugin_info() : '';

    if (!$plugin_path) {
        $plugin_path = 'unknown-plugin';
    }

    // Backup/Migration plugin block plugin list
    $blocked_plugins = [
        'all-in-one-wp-migration/all-in-one-wp-migration.php',
        'duplicator/duplicator.php',
        'wp-staging/wp-staging.php',
        'updraftplus/updraftplus.php',
        'wpvivid-backuprestore/wpvivid-backuprestore.php',
        'backup-backup/backup-backup.php',
        'migrate-guru/migrateguru.php',
        'wp-migrate-db/wp-migrate-db.php',
        'fastdup/fastdup.php',
        'wp-migration-duplicator/wp-migration-duplicator.php',
        'dreamhost-automated-migration/dreamhost.php',
        'wpsynchro/wpsynchro.php',
        'backwpup/backwpup.php',
        'backuply/backuply.php',
        'wp-database-backup/wp-database-backup.php',
        'wp-health/wp-health.php',
        'backup/backup.php',
        'jetpack-backup/jetpack-backup.php',
        'blogvault-real-time-backup/blogvault.php',
        'boldgrid-backup/boldgrid-backup.php',
        'prime-mover/prime-mover.php',
        'wpvivid-backup-mainwp/wpvivid-backup-mainwp.php',
        'backup-bolt/backup-bolt.php',
        'wp-time-capsule/wp-time-capsule.php',
        'modular-connector/init.php',
        'xcloner-backup-and-restore/xcloner.php',
        'everest-backup/everest-backup.php',
        'worker/init.php',
    ];

    // Compare installed plugin path with block plugins
    if (in_array($plugin_path, $blocked_plugins)) {

        // Delete plugin immediately
        if (is_dir(WP_PLUGIN_DIR . '/' . dirname($plugin_path))) {
            require_once ABSPATH . 'wp-admin/includes/file.php';
            require_once ABSPATH . 'wp-admin/includes/plugin.php';
            @delete_plugins([$plugin_path]);
        }

        // Notify admin
        $subject = "Blocked Plugin Attempted by $user_name";
        $message = "User: $user_name ($user_email) attempted to install a blocked plugin.\n";
        $message .= "Plugin: $plugin_path\n";
        $message .= "Time: " . date('Y-m-d H:i:s') . "\n";
        $message .= "Site: " . get_site_url();

        wp_mail($admin_email, $subject, $message);

        // Stop plugin to install
        wp_die("Installation blocked: The plugin '$plugin_path' is not allowed.");

    } else {
        // Optional: notify about allowed plugin install
        $subject = "New Plugin Installed by $user_name";
        $message = "User: $user_name ($user_email) installed plugin: $plugin_path\n";
        $message .= "Time: " . date('Y-m-d H:i:s') . "\n";
        $message .= "Site: " . get_site_url();

        wp_mail($admin_email, $subject, $message);
    }

}, 10, 2);
