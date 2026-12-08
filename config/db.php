<?php
// XAMPP defaults. Change these values if your local MySQL settings differ.
// The local setup page also uses this single connection file.
$dbHost = getenv('DB_HOST') ?: 'localhost';
$dbUser = getenv('DB_USER') ?: 'root';
$dbPass = getenv('DB_PASS') ?: '';
$dbName = getenv('DB_NAME') ?: 'barangay_complaints';
$dbPort = (int)(getenv('DB_PORT') ?: 3306);
function local_setup_allowed(): bool {
    return in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1', '::ffff:127.0.0.1'], true);
}
function database_problem(string $message, int $code=503): never {
    http_response_code($code);
    header('Content-Type: text/html; charset=UTF-8');
    echo '<!doctype html><html lang="en"><meta charset="utf-8"><title>Database setup required</title><h1>Database setup required</h1><p>'.htmlspecialchars($message, ENT_QUOTES, 'UTF-8').'</p>';
    if (local_setup_allowed()) echo '<p><a href="setup.php">Open local database setup</a></p>';
    echo '<p>Or import database.sql through phpMyAdmin. Check config/db.php for the database connection settings.</p></html>';
    exit;
}
// Check columns as well as table names to detect incomplete or incompatible imports.
function required_database_columns(): array {
    return [
        'temporary_credentials'=>['user_id'],
        'resident_archives'=>explode(' ','inhabitant_id archived_by archived_at'),
        'resident_accounts'=>explode(' ','inhabitant_id user_id created_at'),
        'users'=>explode(' ','id username password_hash full_name registered_address contact_number role created_at'),
        'complaints'=>explode(' ','id resident_id title description category severity address latitude longitude photos status verification_note updated_by created_at updated_at'),
        'complaint_actions'=>explode(' ','id complaint_id admin_id previous_status status note first_response occurred_at'),
        'complaint_feedback'=>explode(' ','complaint_id rating service_rating comment created_at'),
        'announcements'=>explode(' ','id title body type published created_at'),
        'inhabitants'=>explode(' ','id first_name middle_name last_name name_extension birth_date place_of_birth sex civil_status citizenship occupation phone address property_type occupancy_type street_name zone_name household_no family_no registered_voter labor_force unemployed out_of_school_child out_of_school_youth pwd ofw solo_parent indigenous_people notes created_at updated_at'),
        'businesses'=>explode(' ','id business_name owner_name business_type address contact permit_no renewal_date cctv_status cctv_count notes created_at updated_at'),
        'map_places'=>explode(' ','id name kind hazard_type description latitude longitude review_status photo_name created_at updated_at'),
    ];
}
function database_schema_state($db, string $name): array {
    $stmt = mysqli_prepare($db, 'SELECT TABLE_NAME AS table_name,COLUMN_NAME AS column_name FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=?');
    mysqli_stmt_bind_param($stmt, 's', $name);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $actual=[];
    while ($row=mysqli_fetch_assoc($result)) $actual[$row['table_name']][]=$row['column_name'];
    mysqli_stmt_close($stmt);
    $missing=[]; $incompatible=[];
    foreach (required_database_columns() as $table=>$columns) {
        if (!isset($actual[$table])) $missing[]=$table;
        elseif ($diff=array_diff($columns,$actual[$table])) $incompatible[]=$table.': '.implode(', ',$diff);
    }
    return ['missing'=>$missing,'incompatible'=>$incompatible];
}
if (!preg_match('/^[A-Za-z0-9_]+$/D', $dbName)) database_problem('Invalid configured database name.');
if (!extension_loaded('mysqli')) database_problem('Enable the mysqli extension in XAMPP PHP, then restart Apache.');
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$db = null;
$dbConnectionError = '';
try {
    $db = mysqli_connect($dbHost, $dbUser, $dbPass, null, $dbPort);
    mysqli_set_charset($db, 'utf8mb4');
    mysqli_query($db, "SET time_zone = '+08:00'");
    if (!defined('BARANGAY_SETUP')) {
        mysqli_select_db($db,$dbName);
        $state=database_schema_state($db,$dbName);
        if ($state['missing'] || $state['incompatible']) database_problem('The database schema is incomplete or incompatible. Complete the local setup before signing in.');
    }
} catch (mysqli_sql_exception $exception) {
    error_log($exception->getMessage());
    if (!defined('BARANGAY_SETUP')) database_problem('Cannot open the configured database. Start MySQL and complete database setup.');
    $dbConnectionError = $exception->getMessage();
    $db = null;
}
