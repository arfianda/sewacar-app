<?php

/**
 * Utility Functions untuk Sewacar App
 * 
 * File ini berisi helper functions yang bisa digunakan di seluruh aplikasi
 */

// ===== String Functions =====

/**
 * Sanitize input untuk mencegah XSS
 * 
 * @param string $string
 * @return string
 */
function sanitize($string)
{
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Truncate string dengan ellipsis
 * 
 * @param string $string
 * @param int $length
 * @return string
 */
function truncate($string, $length = 50)
{
    if (strlen($string) > $length) {
        return substr($string, 0, $length) . '...';
    }
    return $string;
}

/**
 * Format currency ke Rupiah
 * 
 * @param int|float $number
 * @return string
 */
function formatCurrency($number)
{
    return 'Rp ' . number_format($number, 0, ',', '.');
}

/**
 * Format date ke format Indonesia
 * 
 * @param string $date Format: YYYY-MM-DD HH:MM:SS
 * @return string
 */
function formatDate($date)
{
    $months = [
        1 => 'Jan',
        2 => 'Feb',
        3 => 'Mar',
        4 => 'Apr',
        5 => 'Mei',
        6 => 'Jun',
        7 => 'Jul',
        8 => 'Agu',
        9 => 'Sep',
        10 => 'Okt',
        11 => 'Nov',
        12 => 'Des'
    ];

    $datetime = new DateTime($date);
    $day = $datetime->format('d');
    $month = $months[(int)$datetime->format('m')];
    $year = $datetime->format('Y');

    return "$day $month $year";
}

// ===== Array Functions =====

/**
 * Array map with key preservation
 * 
 * @param callable $callback
 * @param array $array
 * @return array
 */
function arrayMap($callback, $array)
{
    return array_map($callback, $array);
}

/**
 * Array filter dengan nilai default
 * 
 * @param array $array
 * @param string $key
 * @param mixed $default
 * @return mixed
 */
function arrayGet($array, $key, $default = null)
{
    return isset($array[$key]) ? $array[$key] : $default;
}

// ===== Validation Functions =====

/**
 * Validate email format
 * 
 * @param string $email
 * @return bool
 */
function isValidEmail($email)
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate password strength
 * 
 * @param string $password
 * @return bool
 */
function isStrongPassword($password)
{
    // Minimal 8 karakter, 1 huruf besar, 1 angka, 1 simbol
    return preg_match('/^(?=.*[A-Z])(?=.*[0-9])(?=.*[!@#$%^&*])(.{8,})$/', $password);
}

/**
 * Validate phone number (Indonesia)
 * 
 * @param string $phone
 * @return bool
 */
function isValidPhone($phone)
{
    // Format: 08xx-xxxx-xxxx atau +628xx-xxxx-xxxx
    return preg_match('/^(\+62|0)[0-9]{9,12}$/', str_replace('-', '', $phone));
}

// ===== HTTP Functions =====

/**
 * Redirect ke URL tertentu
 * 
 * @param string $url
 * @param int $code
 * @return void
 */
function redirect($url, $code = 302)
{
    header("Location: $url", true, $code);
    exit();
}

/**
 * Get request method
 * 
 * @return string
 */
function getMethod()
{
    return $_SERVER['REQUEST_METHOD'];
}

/**
 * Check jika request adalah POST
 * 
 * @return bool
 */
function isPost()
{
    return getMethod() === 'POST';
}

/**
 * Check jika request adalah GET
 * 
 * @return bool
 */
function isGet()
{
    return getMethod() === 'GET';
}

/**
 * Get query parameter
 * 
 * @param string $key
 * @param mixed $default
 * @return mixed
 */
function getQuery($key, $default = null)
{
    return isset($_GET[$key]) ? $_GET[$key] : $default;
}

/**
 * Get POST parameter
 * 
 * @param string $key
 * @param mixed $default
 * @return mixed
 */
function getPost($key, $default = null)
{
    return isset($_POST[$key]) ? $_POST[$key] : $default;
}

// ===== Session Functions =====

/**
 * Set session value
 * 
 * @param string $key
 * @param mixed $value
 * @return void
 */
function setSession($key, $value)
{
    $_SESSION[$key] = $value;
}

/**
 * Get session value
 * 
 * @param string $key
 * @param mixed $default
 * @return mixed
 */
function getSession($key, $default = null)
{
    return isset($_SESSION[$key]) ? $_SESSION[$key] : $default;
}

/**
 * Check jika session key ada
 * 
 * @param string $key
 * @return bool
 */
function hasSession($key)
{
    return isset($_SESSION[$key]);
}

/**
 * Delete session value
 * 
 * @param string $key
 * @return void
 */
function deleteSession($key)
{
    unset($_SESSION[$key]);
}

/**
 * Flash message (untuk display sekali saja)
 * 
 * @param string $type success|error|warning|info
 * @param string $message
 * @return void
 */
function flashMessage($type, $message)
{
    $_SESSION['flash_' . $type] = $message;
}

/**
 * Get dan hapus flash message
 * 
 * @param string $type
 * @return string|null
 */
function getFlashMessage($type)
{
    if (isset($_SESSION['flash_' . $type])) {
        $message = $_SESSION['flash_' . $type];
        unset($_SESSION['flash_' . $type]);
        return $message;
    }
    return null;
}

// ===== File Functions =====

/**
 * Check jika file ada
 * 
 * @param string $path
 * @return bool
 */
function fileExists($path)
{
    return file_exists($path);
}

/**
 * Get file extension
 * 
 * @param string $filename
 * @return string
 */
function getFileExtension($filename)
{
    return pathinfo($filename, PATHINFO_EXTENSION);
}

/**
 * Check jika file is image
 * 
 * @param string $filename
 * @return bool
 */
function isImage($filename)
{
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    return in_array(strtolower(getFileExtension($filename)), $allowed);
}

// ===== Pagination Helper =====

/**
 * Calculate pagination data
 * 
 * @param int $currentPage
 * @param int $totalItems
 * @param int $perPage
 * @return array
 */
function calculatePagination($currentPage, $totalItems, $perPage = 10)
{
    $totalPages = ceil($totalItems / $perPage);
    $offset = ($currentPage - 1) * $perPage;

    return [
        'currentPage' => $currentPage,
        'totalPages' => $totalPages,
        'perPage' => $perPage,
        'offset' => $offset,
        'totalItems' => $totalItems,
        'hasPrev' => $currentPage > 1,
        'hasNext' => $currentPage < $totalPages
    ];
}

// ===== Debug Functions =====

/**
 * Dump variable (pretty print)
 * 
 * @param mixed $var
 * @param bool $die
 * @return void
 */
function dd($var, $die = true)
{
    echo '<pre>';
    var_dump($var);
    echo '</pre>';

    if ($die) {
        exit();
    }
}

/**
 * Log message ke file
 * 
 * @param string $message
 * @param string $type info|error|warning
 * @return bool
 */
function logMessage($message, $type = 'info')
{
    $logDir = dirname(__DIR__) . '/storage/logs';
    $logFile = $logDir . '/' . date('Y-m-d') . '.log';

    if (!is_dir($logDir)) {
        mkdir($logDir, 0755, true);
    }

    $timestamp = date('Y-m-d H:i:s');
    $logLine = "[$timestamp] [$type] $message\n";

    return file_put_contents($logFile, $logLine, FILE_APPEND);
}
