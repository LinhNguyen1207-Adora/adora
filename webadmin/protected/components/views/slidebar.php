<?php 

$menuType = Menu::model()->findAll(array('condition'=>'level = 2','order'=>'lft ASC'));

$menutypeoptions = array();

foreach($menuType as $mn){

	$menutypeoptions[] = array('label' =>$mn->title, 'url' => array('menu/admin','menutype'=>$mn->menutype),'linkOptions'=>array('classWrapper'=>'sub-menu-text'));

}

$this->widget('application.components.SlideBaMenu', array(

   'activateItemsOuter'=>false,

    'linkLabelWrapper' => 'span',

	'activateParents'=>true,

    'activateItems' => true,

    'id' => 'menuslidebar_admin',

	'submenuHtmlOptions'=>array('class'=>'sub'),

    'items' => array(

       array('label' =>At::lang('Dashboard'), 'url' => array('admin/index'),'itemOptions'=>array(),'linkOptions'=>array('icon'=>'fa fa-tachometer fa-fw','classWrapper'=>'menu-text')),

      	//end menu dashboard

		

	   array('label' =>At::lang('Contents'), 'url' =>'javascript:;','itemOptions'=>array('class'=>'has-sub'),'linkOptions'=>array('icon'=>'fa fa-edit fa-fw','classWrapper'=>'menu-text'),

	   		'items'=>array(

				array('label' => At::lang('Add New Article'), 'url' => array('content/create'),'linkOptions'=>array('classWrapper'=>'sub-menu-text'),'visible'=>(Yii::app()->user->checkAccess('Content.*') || Yii::app()->user->checkAccess('Content.Create'))),

				array('label' => At::lang('Article Manager'), 'url' => array('content/admin'),'linkOptions'=>array('classWrapper'=>'sub-menu-text'),'visible'=>(Yii::app()->user->checkAccess('Content.*') || Yii::app()->user->checkAccess('Content.Admin'))),

				array('label' => At::lang('Category'), 'url' => array('categories/admin'),'linkOptions'=>array('classWrapper'=>'sub-menu-text'),'visible'=>(Yii::app()->user->checkAccess('Categories.*') || Yii::app()->user->checkAccess('Categories.Admin'))),

				

			),

			'visible'=>(Yii::app()->user->checkAccess('Content.*') || Yii::app()->user->checkAccess('Content.Create') || Yii::app()->user->checkAccess('Content.Admin') || Yii::app()->user->checkAccess('Content.Update') || Yii::app()->user->checkAccess('Content.Delete') || Yii::app()->user->checkAccess('Categories.Admin')),

	   ),

	   //end menu content

	   array('label' =>'QL Đơn Hàng', 'url' =>'javascript:;','itemOptions'=>array('class'=>'has-sub'),'linkOptions'=>array('icon'=>'fa fa-shopping-cart fa-fw','classWrapper'=>'menu-text'),

	   		'items'=>array(

				array('label' => 'Quản lý đơn hàng', 'url' => array('shoporder/admin'),'linkOptions'=>array('classWrapper'=>'sub-menu-text')),

			//	array('label' => 'Danh sách sản phẩm', 'url' => array('shopproduct/admin'),'linkOptions'=>array('classWrapper'=>'sub-menu-text')),

			//	array('label' => At::lang('Category','Product'), 'url' => array('shopcategories/admin'),'linkOptions'=>array('classWrapper'=>'sub-menu-text')),

			//	array('label' => 'Phương thức thanh toán', 'url' => array('shopmethod/admin'),'linkOptions'=>array('classWrapper'=>'sub-menu-text')),

			//	array('label' => 'Cấu hình', 'url' => array('shopproduct/config'),'linkOptions'=>array('classWrapper'=>'sub-menu-text')),

			),

			 'visible'=>Yii::app()->user->checkAccess('Shoporder.Admin'),

	   ), 

	   

 array('label' =>At::lang('Products','Product'), 'url' =>'javascript:;','itemOptions'=>array('class'=>'has-sub'),'linkOptions'=>array('icon'=>'fa fa-gift fa-fw','classWrapper'=>'menu-text'),

	   		'items'=>array(

				array('label' => '+ Thêm sản phẩm', 'url' => array('shopproduct/create'),'linkOptions'=>array('classWrapper'=>'sub-menu-text')),
				array('label' => 'Danh sách sản phẩm', 'url' => array('shopproduct/admin'),'linkOptions'=>array('classWrapper'=>'sub-menu-text')),

				array('label' => At::lang('Category','Product'), 'url' => array('shopcategories/admin'),'linkOptions'=>array('classWrapper'=>'sub-menu-text')),

				array('label' => 'Phương thức thanh toán', 'url' => array('shopmethod/admin'),'linkOptions'=>array('classWrapper'=>'sub-menu-text')),

				array('label' => 'Cấu hình', 'url' => array('shopproduct/config'),'linkOptions'=>array('classWrapper'=>'sub-menu-text')),

			//	array('label' => 'Tải ảnh lên thư mục', 'url' => array('shopproduct/folderimage'),'linkOptions'=>array('classWrapper'=>'sub-menu-text')),

			),

	   		'visible'=>Yii::app()->user->checkAccess('Shopproduct.Admin'),

	   ), 

	   //end menu product

	    array('label' =>'Quản Lý Banner QC', 'url' =>'javascript:;','itemOptions'=>array('class'=>'has-sub'),'linkOptions'=>array('icon'=>'fa fa-bug fa-fw','classWrapper'=>'menu-text'),

	   		'items'=>array(

				array('label' => 'Nhóm Banner - Hình ảnh', 'url' => array('banners/admin'),'linkOptions'=>array('classWrapper'=>'sub-menu-text')),

				array('label' => 'Danh sách Banner - Hình ảnh', 'url' => array('bannerdetail/admin'),'linkOptions'=>array('classWrapper'=>'sub-menu-text')),

				array('label' => 'Thêm banner - hình ảnh', 'url' => array('bannerdetail/create'),'linkOptions'=>array('classWrapper'=>'sub-menu-text')),

			),

			  'visible'=>Yii::app()->user->checkAccess('Banners.Admin'),

	   ),

	  array('label' =>'Youtube ', 'url' => array('youtube/admin'),'itemOptions'=>array(),'linkOptions'=>array('icon'=>'fa fa-comment-o fa-youtube','classWrapper'=>'menu-text') ),

		

	 array('label' =>'Hỏi đáp - Liên hệ', 'url' => array('registerinfo/admin'),'itemOptions'=>array(),'linkOptions'=>array('icon'=>'fa fa-comment-o fa-fw','classWrapper'=>'menu-text'), 'visible'=>Yii::app()->user->checkAccess('Comment.Admin') ),

		

	   array('label' =>'Email Queue & Smtp', 'url' =>'javascript:;','itemOptions'=>array('class'=>'has-sub'),'linkOptions'=>array('icon'=>'fa fa-money  fa-fw','classWrapper'=>'menu-text'),

	   		'items'=>array(

				

				

				array('label' =>'SMTP Account', 'url' => array('smtpaccount/admin'),'linkOptions'=>array('classWrapper'=>'sub-menu-text')),

				

				array('label' =>'Email Queue', 'url' => array('emailqueue/admin'),'linkOptions'=>array('classWrapper'=>'sub-menu-text')),

				

				

			),

			'visible'=>Yii::app()->user->checkAccess('Bloggers.Admin')

			

	   ), 

	   

	   array('label' =>At::lang('Menus'), 'url' =>'javascript:;','itemOptions'=>array('class'=>'has-sub'),'linkOptions'=>array('icon'=>'fa fa-sitemap fa-fw','classWrapper'=>'menu-text'),

	   		'items'=>CMap::mergeArray(array(

			//	array('label' => At::lang('Add new menu'), 'url' => array('menu/addmenutype'),'linkOptions'=>array('classWrapper'=>'sub-menu-text')),

				array('label' => At::lang('Menu Manager'), 'url' => array('menu/menutype'),'linkOptions'=>array('classWrapper'=>'sub-menu-text'),'visible'=>(Yii::app()->user->checkAccess('Menu.*') || Yii::app()->user->checkAccess('Menu.Menutype'))),		

			),$menutypeoptions),

			'visible'=>(Yii::app()->user->checkAccess('Menu.*') || Yii::app()->user->checkAccess('Menu.Menutype') || Yii::app()->user->checkAccess('Menu.Admin')),

	   ),

	   //end menu Menu

	   

	    array('label' =>At::lang('Users'), 'url' =>'javascript:;','itemOptions'=>array('class'=>'has-sub'),'linkOptions'=>array('icon'=>'fa fa-users fa-fw','classWrapper'=>'menu-text'),

	   		'items'=>array(

				array('label' => At::lang('Add new user'), 'url' => array('user/create'),'linkOptions'=>array('classWrapper'=>'sub-menu-text'),'visible'=>(Yii::app()->user->checkAccess('User.*') || Yii::app()->user->checkAccess('User.Create'))),

				array('label' =>At::lang('User Manager'), 'url' => array('user/admin'),'linkOptions'=>array('classWrapper'=>'sub-menu-text'),'visible'=>(Yii::app()->user->checkAccess('User.*') || Yii::app()->user->checkAccess('User.Admin'))),

			),

			'visible'=>(Yii::app()->user->checkAccess('User.*') || Yii::app()->user->checkAccess('User.Create') || Yii::app()->user->checkAccess('User.Admin') || Yii::app()->user->checkAccess('User.Update')),

	   ),

	   //end menu user

	  array('label' =>At::lang('Modules'), 'url' => array('module/admin'),'itemOptions'=>array(),'linkOptions'=>array('icon'=>'fa fa-th-large fa-fw','classWrapper'=>'menu-text'), 'visible'=>(Yii::app()->user->checkAccess('Module.Create') || Yii::app()->user->checkAccess('Module.Admin') || Yii::app()->user->checkAccess('Module.Update'))),

	   //end menu module

	   

	   array('label' =>At::lang('File Manager'), 'url' => array('filemanager/index'),'itemOptions'=>array(),'linkOptions'=>array('icon'=>'fa fa-picture-o fa-fw','classWrapper'=>'menu-text'),'visible'=>(Yii::app()->user->checkAccess('Filemanager.*') || Yii::app()->user->checkAccess('Filemanager.Index'))),

	   //end menu file manager

	  

	  array('label' =>At::lang('Configurations'), 'url' =>'javascript:;','itemOptions'=>array('class'=>'has-sub'),'linkOptions'=>array('icon'=>'fa fa-cogs fa-fw','classWrapper'=>'menu-text'),

	   		'items'=>array(

				array('label' => At::lang('Site'), 'url' => array('config/site'),'linkOptions'=>array('classWrapper'=>'sub-menu-text'),'visible'=>(Yii::app()->user->checkAccess('Config.*') || Yii::app()->user->checkAccess('Config.Site'))),

				array('label' => At::lang('System'), 'url' => array('config/system'),'linkOptions'=>array('classWrapper'=>'sub-menu-text'),'visible'=>(Yii::app()->user->checkAccess('Config.*') || Yii::app()->user->checkAccess('Config.System'))),

				array('label' => 'Email - Thông báo', 'url' => array('config/emailmsg'),'linkOptions'=>array('classWrapper'=>'sub-menu-text'),'visible'=>Yii::app()->user->checkAccess('Config.*')),

				array('label' => 'Logo - Màu sắc - CSS', 'url' => array('config/mainsite'),'linkOptions'=>array('classWrapper'=>'sub-menu-text'),'visible'=>Yii::app()->user->checkAccess('Config.*')),

				array('label' => 'ChatBox Online', 'url' => array('config/chatbox'),'linkOptions'=>array('classWrapper'=>'sub-menu-text'),'visible'=>Yii::app()->user->checkAccess('Config.*')),

				array('label' => 'Font chữ hiển thị', 'url' => array('config/fontgoogle'),'linkOptions'=>array('classWrapper'=>'sub-menu-text'),'visible'=>Yii::app()->user->checkAccess('Config.*')),

				array('label' => 'Mạng xã hội', 'url' => array('config/socialdefault'),'linkOptions'=>array('classWrapper'=>'sub-menu-text'),'visible'=>Yii::app()->user->checkAccess('Config.*')),

				array('label' => 'SEO - Favicon - Analytics', 'url' => array('config/compliance'),'linkOptions'=>array('classWrapper'=>'sub-menu-text'),'visible'=>(Yii::app()->user->checkAccess('Config.*') ||  Yii::app()->user->checkAccess('Config.Compliance'))),

	

			),

			'visible'=>(Yii::app()->user->checkAccess('Config.*') || Yii::app()->user->checkAccess('Config.Site') || Yii::app()->user->checkAccess('Config.System') || Yii::app()->user->checkAccess('Config.Compliance'))

	   ),

	   //end menu config

	   

	   array('label' =>At::lang('Statistics'), 'url' =>'javascript:;','itemOptions'=>array('class'=>'has-sub'),'linkOptions'=>array('icon'=>'fa fa-bar-chart-o fa-fw','classWrapper'=>'menu-text'),

	   		'items'=>array(

				array('label' => At::lang('Overview'), 'url' => array('statistics/overview'),'linkOptions'=>array('classWrapper'=>'sub-menu-text'),'visible'=>(Yii::app()->user->checkAccess('Statistics.*') || Yii::app()->user->checkAccess('Statistics.Overview'))),

				array('label' => At::lang('Audience stats'), 'url' => array('statistics/audiencestats'),'linkOptions'=>array('classWrapper'=>'sub-menu-text'),'visible'=>(Yii::app()->user->checkAccess('Statistics.*') || Yii::app()->user->checkAccess('Statistics.Audiencestats'))),

				array('label' => 'Nguồn truy cập trong tuần', 'url' => array('statistics/alltrafficsource'),'linkOptions'=>array('classWrapper'=>'sub-menu-text'),'visible'=>(Yii::app()->user->checkAccess('Statistics.*') || Yii::app()->user->checkAccess('Statistics.Alltrafficsource'))),

				array('label' => 'Tất cả nguồn truy cập', 'url' => array('statistics/alltrafficsourceadmin'),'linkOptions'=>array('classWrapper'=>'sub-menu-text'),'visible'=>(Yii::app()->user->checkAccess('Statistics.*') || Yii::app()->user->checkAccess('Statistics.Alltrafficsourceadmin'))),

				array('label' => 'Từ khóa tìm kiếm', 'url' => array('statistics/keywordsearchs'),'linkOptions'=>array('classWrapper'=>'sub-menu-text'),'visible'=>(Yii::app()->user->checkAccess('Statistics.*') || Yii::app()->user->checkAccess('Statistics.Keywordsearchs'))),

				

			),

			'visible'=>(Yii::app()->user->checkAccess('Statistics.*') ||  Yii::app()->user->checkAccess('Statistics.Overview') || Yii::app()->user->checkAccess('Statistics.Audiencestats'))

	   ),

	   //end menu statistics

	   

	   array('label' =>At::lang('Permission'), 'url' => array('assignment/index'),'itemOptions'=>array(),'linkOptions'=>array('icon'=>'fa fa-shield fa-fw','classWrapper'=>'menu-text'),'visible'=>(Yii::app()->user->checkAccess('Assignment.*') || Yii::app()->user->checkAccess('Assignment.Index'))),

	   //end menu permission

	   

	    array('label' =>At::lang('Address'), 'url' => array('address/admin'),'itemOptions'=>array(),'linkOptions'=>array('icon'=>'fa fa-map-marker fa-fw','classWrapper'=>'menu-text'), 'visible'=>(Yii::app()->user->checkAccess('Address.Create') || Yii::app()->user->checkAccess('Address.Admin') || Yii::app()->user->checkAccess('Address.Update'))),

	   //end address manager

	   

	    array('label' =>At::lang('Helps'), 'url' =>'javascript:;','itemOptions'=>array('class'=>'has-sub'),'linkOptions'=>array('icon'=>'fa fa-question-circle fa-fw','classWrapper'=>'menu-text'),

	   		'items'=>array(

				array('label' => At::lang('Documentation'), 'url' => array('admin/guide'),'linkOptions'=>array('classWrapper'=>'sub-menu-text')),

				array('label' => At::lang('Support Online'), 'url' => array('admin/support'),'linkOptions'=>array('classWrapper'=>'sub-menu-text')),

	

			),

			  'visible'=>Yii::app()->user->checkAccess('Support.Admin'),

	   ),

	   //end menu help

	   

	   

	   //end menuitem

    ),

));

?>