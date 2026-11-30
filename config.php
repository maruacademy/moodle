<?php  // Moodle configuration file

unset($CFG);
global $CFG;
$CFG = new stdClass();

$CFG->dbtype    = 'auroramysql';
$CFG->dblibrary = 'native';
$CFG->dbhost    = getenv('MOODLE_DB_HOST');
$CFG->dbname    = getenv('MOODLE_DB_NAME') ?: 'moodle';
$CFG->dbuser    = getenv('MOODLE_DB_USER');
$CFG->dbpass    = getenv('MOODLE_DB_PASS');
$CFG->prefix    = 'mdl_';
$CFG->dboptions = array (
  'dbpersist' => 0,
  'dbport' => '',
  'dbsocket' => '',
  'dbcollation' => 'utf8mb4_unicode_ci',
);

$CFG->wwwroot       = getenv('MOODLE_WWWROOT') ?: 'https://learn.maruacademy.com.au';
$CFG->sslproxy      = true;
$CFG->dataroot      = '/mnt/moodledata';
$CFG->admin         = 'admin';
$CFG->routerconfigured = true;
$CFG->directorypermissions = 02775;
$CFG->filepermissions      = 00644;

$CFG->noemailever = false;
$CFG->localcachedir = '/tmp/moodle-localcache';
$CFG->preventexecpath = true;

// REDIS SESSION HANDLING (ElastiCache TLS)
$CFG->session_handler_class = '\core\session\redis';
$CFG->session_redis_host = getenv('MOODLE_REDIS_HOST');
$CFG->session_redis_port = 6379;
$CFG->session_redis_encrypt = [
    'ssl' => [
        'verify_peer'      => false,
        'verify_peer_name' => false,
    ]
];

$CFG->session_redis_auth = getenv('MOODLE_REDIS_AUTH') ?: '';
$CFG->session_redis_prefix = 'mdl_sess_';
$CFG->session_redis_acquire_lock_timeout = 120;
$CFG->session_redis_lock_expire = 7200;

$pentest_ips = [
    '159.196.89.190',
    '13.59.171.92',
    '18.220.171.27',
    '3.131.87.64',
    '3.137.71.91',
    '3.18.165.130',
    '3.21.131.137',
    '3.21.217.89',
    '3.22.165.38',
    '3.106.155.115',
    '203.132.68.110',
];

// Adjust header selection to match your trusted reverse-proxy setup
$client_ip = $_SERVER['HTTP_CF_CONNECTING_IP']
    ?? trim(explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'] ?? '')[0])
    ?: ($_SERVER['REMOTE_ADDR'] ?? '');

if (in_array($client_ip, $pentest_ips, true)) {
    $CFG->recaptchapublickey = '';
    $CFG->recaptchaprivatekey = '';
} else {
    $CFG->recaptchapublickey = '6Lefmi0uAAAAAKHLZ2AnbAR6kXIguMK_4H3_Vbku';
    $CFG->recaptchaprivatekey = '6Lefmi0uAAAAAGUweSQNYCuL8naJBkOn_a7NZgZ0';
}

require_once(__DIR__ . '/lib/setup.php');
