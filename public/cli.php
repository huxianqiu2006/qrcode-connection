<?php
namespace think;
define('ROOT_PATH', __DIR__. DIRECTORY_SEPARATOR. '..'. DIRECTORY_SEPARATOR);
define('APP_PATH', ROOT_PATH. 'application'. DIRECTORY_SEPARATOR);
require ROOT_PATH. '/thinkphp/base.php';
Container::get('app')->path(ROOT_PATH. 'application/')->initialize();