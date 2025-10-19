<?php
/**
 * Copyright (c) Since 2025 CodeNish Technology Pvt Ltd - All Rights Reserved
 *
 * @link https://www.codenish.com
 * @author CodeNish Technology <info@codenish.com>
 * @license https://opensource.org/licenses/OSL-3.0 Open Software License (OSL 3.0)
 */

namespace InnoShop\Install\Libraries\Database;

use PDO;
use PDOException;

/**
 * SQLiteDatabase class
 *
 * Handles SQLite database connection and configuration
 */
class SQLiteDatabase
{
    public function checkConnection(array $data): array
{
    $result = ['db_success' => false];
    $dbPath = $data['db_path'] ?? database_path('database.sqlite');

    try {
// Make sure the database directory exists
        $dbDir = dirname($dbPath);
        if (! is_dir($dbDir)) {
// Try to create the directory
            if (! @mkdir($dbDir, 0755, true)) {
// If creation fails, check for permissions issues
                if (! is_writable(dirname($dbDir))) {
                    $result['db_path'] = trans('install/common.dir_permission_denied');

                    return $result;
                }
                $result['db_path'] = trans('install/common.dir_create_failed');

                return $result;
            }
        }

// Check if the directory is writable
        if (! is_writable($dbDir)) {
            $result['db_path'] = trans('install/common.dir_not_writable');

            return $result;
        }

// Create or check the database file
        if (! file_exists($dbPath)) {
            if (!@touch($dbPath)) {
                $result['db_path'] = trans('install/common.file_create_failed');

                return $result;
            }
        }

// Check if the file is writable
        if (!is_writable($dbPath)) {
            $result['db_path'] = trans('install/common.file_not_writable');

            return $result;
        }

// Set correct permissions
        if (!@chmod($dbPath, 0666)) {
            $result['db_path'] = trans('install/common.file_permission_failed');

            return $result;
        }

// Test the connection
        $pdo = new PDO(
            "sqlite:{$dbPath}",
            null,
            null,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );

        $result['db_success'] = true;
    } catch (PDOException $e) {
        $result['db_error'] = $e->getMessage();
    }

    return $result;
}

    public function getConfig(array $data): array
{
    $dbPath = $data['db_path'] ?? database_path('database.sqlite');

    return [
        'DB_CONNECTION' => 'sqlite',
        'DB_DATABASE' => $dbPath,
    ];
}
}
