<?php
defined('DS') or define('DS',DIRECTORY_SEPARATOR);
$yii=dirname(__FILE__).'/framework/yii.php';
$config=dirname(__FILE__).'/protected/config/main.php';
require_once($yii);
$app = Yii::createWebApplication($config);
define('BASE_URL', Yii::app()->getBaseUrl(true));
define('BASE_PATH', Yii::app()->basePath);
define('ROOT_URL', BASE_URL);
define('ROOT_PATH',dirname(__FILE__));
//Run application
$app->run();
