<?php

defined('DS') or define('DS',DIRECTORY_SEPARATOR);
$tmpPath = dirname(dirname(__FILE__)).DS.'tmp';
putenv("TMPDIR=$tmpPath"); 

define('PATH_CONFIG',dirname(dirname(__FILE__)).DS.'protected'.DS.'config');


// change the following paths if necessary

$yii=dirname(__FILE__).'/../framework/yii.php';

$config=dirname(__FILE__).'/protected/config/main.php';



// remove the following line when in production mode

defined('YII_DEBUG') or define('YII_DEBUG',true);



require_once($yii);

$app = Yii::createWebApplication($config);



define('BASE_URL', Yii::app()->getBaseUrl(true));

define('BASE_PATH', dirname(__FILE__));

define('ROOT_URL',rtrim(BASE_URL,'webadmin'));

define('ROOT_PATH',dirname(BASE_PATH));

define('PROTECTED_PATH',Yii::app()->getBasePath(true));



if(isset($_POST['pagesize'])){

	Yii::app()->params->add('pageSize',$_POST['pagesize']);

	Yii::app()->user->setState('pageSize', $_POST['pagesize']);

}

if(isset($_GET['pagesize'])){

	Yii::app()->params->add('pageSize',$_GET['pagesize']);

	Yii::app()->user->setState('pageSize', $_GET['pagesize']);

}



if(Yii::app()->user->getState('pageSize')){

	Yii::app()->params->add('pageSize',Yii::app()->user->getState('pageSize'));

}



//Run application

$app->run();