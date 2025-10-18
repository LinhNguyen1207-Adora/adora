<?php
Yii::setPathOfAlias('libraries',dirname(dirname(dirname(__FILE__))).DS.'webadmin'.DS.'protected');
$webbase = require(dirname(__FILE__).DS.'webbase.php');
$positions = require(dirname(__FILE__).DS.'position.php');
$params = require(dirname(__FILE__).'/params.php');
asort($positions);
$params['positions'] = $positions;
return array(
	'basePath'=>dirname(__FILE__).DIRECTORY_SEPARATOR.'..',
	'name'=>'ĐỒ DÙNG DU LỊCH',
	'theme'=>'trananh', //
	
	'sourceLanguage'=>'vi-VN',
	'language'=>'vi',
	// preloading 'log' component
	'preload'=>array('log','userCounter'),
	// autoloading model and component classes
	'import'=>array(
		'application.models.*',
		'application.components.*',
		'libraries.lib.*',
	),
	'defaultController'=>'site',
	// application components
	'components'=>array(
		'userCounter' => array(
            // Use this when you copied the file to components folder
            'class' => 'application.components.UserCounter',
        ),
		'config' => array(
         	'class' => 'application.extensions.EConfig',
			'strictMode'=>false,
     	),
		'browser' => array(
			'class' => 'application.extensions.browser.CBrowserComponent',
		),
		'user'=>array(
			// enable cookie-based authentication
			'allowAutoLogin'=>true,
			'loginUrl'=>array('user/login'),
		),
		
		'contentCompactor' => array(
			'class' => 'ext.contentCompactor.ContentCompactor',
			'options' => array(
				'compress_css' => true, // Compress CSS
				'strip_comments' => true, // Remove comments
				'keep_conditional_comments' => true, // Remove conditional comments
				'compress_horizontal' => true, // Compress horizontally
				'compress_vertical' => true, // Compress vertically
				'compress_scripts' => false, // Compress inline scripts using basic algorithm
				'line_break' => PHP_EOL, // The type of rowbreak you use in your document
				'preserved_tags' => array('textarea', 'pre', 'script', 'style', 'code'),
				'preserved_boundry' => '@@PRESERVEDTAG@@',
				'conditional_boundries' => array('@@IECOND-OPEN@@', '@@IECOND-CLOSE@@'),
				'script_compression_callback' => false,
				'script_compression_callback_args' => array(),
			),
		),
		'db'=>$webbase['db']
		,
		'errorHandler'=>array(
			// use 'site/error' action to display errors
			'errorAction'=>'site/error',
		),
		'urlManager'=>array(
			'class' => 'application.components.AtUrlManager',
        	'urlFormat'=>'path',
			'showScriptName'=>false,
			'urlSuffix'=>'.html',
		//	 'caseSensitive' => false,
			'rules'=>array(
				'online'=>array('offline/index','urlSuffix'=>'.off'),
				'sitemap.xml'=>array('site/sitemapxml','urlSuffix'=>''),
				'sitemap_index.xml'=>array('site/sitemapxml','urlSuffix'=>''),
				'sitemap.html'=>array('site/sitemaphtml','urlSuffix'=>''),
				'ajax/all-district'=>array('address/loaddistrict','urlSuffix'=>''),
				'ajax/all-ward'=>array('address/loadward','urlSuffix'=>''),
				'account-activation-code'=>array('user/activation','urlSuffix'=>''),
				'sign-out'=>array('user/logout','urlSuffix'=>''),
				'sign-in'=>array('user/login','urlSuffix'=>''),
				'sign-up'=>array('user/register','urlSuffix'=>''),
				'ajaxcomment'=>array('content/comment','urlSuffix'=>''),
				'tim-kiem-noi-dung'=>array('content/search','urlSuffix'=>''),
				'news'=>array('content/news','urlSuffix'=>''),
				'trang-thanh-vien'=>array('member/index','urlSuffix'=>'.html'),
				'kiem-tra-don-hang'=>array('shoporder/myorder','urlSuffix'=>'.html'),
				
				
				'gplusoneauth'=>array('user/googlelogin','urlSuffix'=>''),
				'facebookauth'=>array('user/facebooklogin','urlSuffix'=>''),
				'recoveryuserpass'=>array('user/recoverypass','urlSuffix'=>'.acc'),
				'forgotpassword'=>array('user/forgotpassword','urlSuffix'=>'.acc'),
				'myprofile'=>array('user/profile','urlSuffix'=>'.acc'),
				'changepassword'=>array('user/changepassword','urlSuffix'=>'.acc'),
				'dathangnhanh/<id:\d+>'=>'shoporder/orderfast',
				
				'gio-hang'=>array('shoporder/carts','urlSuffix'=>'.html'),
				
				'orderadd'=>array('shoporder/order','urlSuffix'=>'.html'),
				
				'go/<id:\d+>'=>array('shopproduct/shortlink','urlSuffix'=>'.htm'),
				'tin-tuc/<alias:.*?>-<id:\d+>'=>'content/view',
				'chuyen-muc/<alias:.*?>-<id:\d+>'=>'content/articlecategory',
				
				'tag/<tag:.*?>'=>'content/index',
				'xuatdanhsachlink'=>array('shopproduct/mylink','urlSuffix'=>''),
				
				'san-pham/<alias:.*?>-<id:\d+>'=>'shopproduct/categoryalias',
				'tim-san-pham'=>array('shopproduct/search','urlSuffix'=>''),
				'<alias:.*?>-<id:\d+>'=>'shopproduct/view',
			),
		),
		'session' => array(
		 	'sessionName' => 'sessionsite',
			'class' => 'HttpSession',
		/*	'autoCreateSessionTable'=> true,
			'connectionID' => 'db',          
			'sessionTableName' => 'tva_session_site', */
			'timeout' => 2592000,   
        ),
		'request'=>array(
		//	'class' => 'application.components.HttpRequest',
			'enableCsrfValidation'=>false,
			'csrfTokenName'=>'attoken',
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