<?php
/**
 * Simple .env Loader
 * 
 * This file loads environment variables from a .env file located at the specified
 * root directory and sets them in putenv(), $_ENV, and $_SERVER.
 * 
 * Crucial for avoiding hardcoded database credentials in code.
 */

if (!function_exists('loadEnv')) {
    /**
     * Loads variables from .env file into the environment.
     * 
     * @param string $rootPath The absolute path to the directory containing the .env file.
     * @return bool True if loaded successfully, false otherwise.
     */
    function loadEnv($rootPath) {
        $envPath = rtrim($rootPath, '/\\') . DIRECTORY_SEPARATOR . '.env';
        
        if (!file_exists($envPath)) {
            return false;
        }

        // Read all lines from .env
        $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return false;
        }

        foreach ($lines as $line) {
            $line = trim($line);

            // Skip comments and empty lines
            if (empty($line) || strpos($line, '#') === 0) {
                continue;
            }

            // Must contain '=' to be valid
            if (strpos($line, '=') === false) {
                continue;
            }

            // Split on the first '=' character
            list($key, $value) = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);

            // Strip single or double quotes around the value
            if (preg_match('/^([\'"])(.*)\1$/', $value, $matches)) {
                $value = $matches[2];
            }

            // Set the environment variables
            putenv("{$key}={$value}");
            $_ENV[$key] = $value;
            $_SERVER[$key] = $value;
        }

        return true;
    }
}
