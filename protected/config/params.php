<?php



return array(

	// this is displayed in the header section

	'title'=>'Thiết kế website và dịch vụ Hosting - Domain',

	// this is used in error pages

	'adminEmail'=>'anhtranit@gmail.com',

	// number of posts displayed per page

	'pageSize'=>20,

	// maximum number of comments that can be displayed in recent comments portlet

	'recentCommentCount'=>10,

	// maximum number of tags that can be displayed in tag cloud portlet

	'tagCloudCount'=>20,

	// whether post comments need to be approved before published

	'commentNeedApproval'=>true,

	//global position

	'positions'=>array(),

	//itemId 

	'itemId'=>0,

	'salt'=>'fkdsljaoewn23432dsfd@#$%#fdsafdsfds',

	'keyaccept'=>'$2a$13$a860acpjABtLLJEMgy9Vc.Qcy1zqyWNf6EP5f9Y8nQBTPtBzT4bO2',

	'atauth'=>array(

			'google_oauth' => array(

					// register your app here: https://code.google.com/apis/console/

					'opend'=>true,

                    'client_id' => '985490011517-4dpuicjkj5qj1gufofidi6si3nv7k9lm.apps.googleusercontent.com',

                    'client_secret' => '18P8OgJoDN0xefr_gsvWeO3P',

					'api_key'=>'AIzaSyAh6dA78TaOSHD19J0J1O_mFKv6_62boKg',

                    'title' => 'Google (OAuth)',

               ),

			 'facebook' => array(

			 		// register your app here: https://developers.facebook.com/apps/

                    'opend' => true,

                    'client_id' => '1711190975768708',

                    'client_secret' => '39b7090036da215d79b63d77bb5fa35b',

					'title' => 'Facebook Auth',

              ),

			  'linkedin' => array(

                    // register your app here: https://www.linkedin.com/secure/developer

                    'opend' => false,

                    'key' => '...',

                    'secret' => '...',

              ),

			'twitter' => array(

                    // register your app here: https://dev.twitter.com/apps/new

                    'opend' => false,

                    'key' => '...',

                    'secret' => '...',

                ),

		),

	// the copyright information displayed in the footer section

	'copyrightInfo'=>'Copyright &copy; 2013 by <a href="http://trananhit.com" target="_blank">Trần Ánh</a>.',

);

