<?php



$webbase = require(PATH_CONFIG.DS.'webbase.php');

$positions = require(PATH_CONFIG.DS.'position.php');

$params = require(dirname(__FILE__).'/params.php');

asort($positions);

$params['positions']= $positions;



// This is the main Web application configuration. Any writable

// CWebApplication properties can be configured here.

return array(

	'basePath'=>dirname(__FILE__).DIRECTORY_SEPARATOR.'..',

	'name'=>'Cpanel',

	'theme'=>'trananh', //

	

	'sourceLanguage'=>'vi-VN',

	'language'=>'vi',



	// preloading 'log' component

	'preload'=>array('log'),



	// autoloading model and component classes

	'import'=>array(

		'application.models.*',

		'application.components.*',

		'application.components.dataproviders.*',

		'application.lib.*',

	),

	'modules'=>array(

		'gii'=>array(

			'class'=>'system.gii.GiiModule',

			'password'=>'anhtran',

		),

    ),

	'defaultController'=>'admin/index',



	// application components

	'components'=>array(

		'config' => array(

         	'class' => 'application.extensions.EConfig',

			'strictMode'=>false,

     	),

		'browser' => array(

			'class' => 'application.extensions.browser.CBrowserComponent',

		),

		'user'=>array(

			// enable cookie-based authentication

			'class'=>'AWebUser',

			'allowAutoLogin'=>true,

			'loginUrl'=>array('login/login'),

		),

		'db'=>$webbase['db'],

		'errorHandler'=>array(

			// use 'site/error' action to display errors

            'errorAction'=>'site/error',

        ),

        'urlManager'=>array(

        	'urlFormat'=>'get',

        	'rules'=>array(),

        ),

		'authManager'=>array(

				 'class'=>'ATDbAuthManager',

				 'connectionID'=>'db',

				 'itemTable'=>'tva_authitem',

				 'itemChildTable'=>'tva_authitemchild',

				 'assignmentTable'=>'tva_authassignment',

		//		 'rightsTable'=>'tva_rights',

		 ),

		// UserCounter

        'counter' => array(

            'class' => 'UserCounter',

        ),

		'session' => array(

		 	'sessionName' => 'session',

			'class' => 'CDbHttpSession',

			'autoCreateSessionTable'=> true,

			'connectionID' => 'db',          

			'sessionTableName' => 'tva_session_site',

			'timeout' => 2592000,   

        ),

		'log'=>array(

			'class'=>'CLogRouter',

			'routes'=>array(

				array(

					'class'=>'CFileLogRoute',

					'levels'=>'error, warning',

				),

				// uncomment the following to show log messages on web pages

				/*

				array(

					'class'=>'CWebLogRoute',

				),

				*/

			),

		),

	),



	// application-level parameters that can be accessed

	// using Yii::app()->params['paramName']

	'params'=>$params,

);