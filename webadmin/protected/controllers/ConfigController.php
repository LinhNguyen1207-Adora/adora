<?php

class ConfigController extends Controller
{
	/**
	 * @return array action filters
	 */
	public function filters()
	{
		return array(
			'accessControl',
			'rights',
		);
	}

	/**
	 * Specifies the access control rules.
	 * This method is used by the 'accessControl' filter.
	 * @return array access control rules
	 */
/* 	public function accessRules()
	{
		return array(
			array('allow', 
				'actions'=>array('site','system'),
				'users'=>array('@'),
			),
			array('deny',  // deny all users
				'users'=>array('*'),
			),
		);
	} */
	
	public function actionSite()
	{
		$this->pageTitle = At::lang('Configuration site');
		if(isset($_POST['Configs']))
		{
			$configs = Yii::app()->request->getPost('Configs');
			foreach($configs as $key=>$value){
				Yii::app()->config->set($key,$value);
			}
			Yii::app()->config->set('dateupdate',date('Y-m-d H:i:s'));
			Yii::app()->user->setFlash('success',At::lang('Update configuration success.'));
		}
		$this->render('site');
	}
	
	public function actionSystem()
	{
		$this->pageTitle = At::lang('Configuration system');
		if(isset($_POST['Configs']))
		{
			$configs = Yii::app()->request->getPost('Configs');
			foreach($configs as $key=>$value){
				Yii::app()->config->set($key,$value);
			}
			Yii::app()->user->setFlash('success',At::lang('Update configuration success.'));
		}
		$this->render('system');
	}
	
	public function actionEmailmsg()
	{
		$this->pageTitle = 'Cấu hình email và thông báo';
		if(isset($_POST['Configs']))
		{
			$configs = Yii::app()->request->getPost('Configs');
			foreach($configs as $key=>$value){
				Yii::app()->config->set($key,$value);
			}
			Yii::app()->user->setFlash('success','Đã cấu hình thành công');
		}
		$this->render('emailmsg');
	}
	
	
	public function actionCompliance()
	{
		$this->pageTitle = At::lang('Configuration Website Compliance');
		
		if(isset($_POST['Configs']))
		{
			$configs = Yii::app()->request->getPost('Configs');
			foreach($configs as $key=>$value){
				Yii::app()->config->set($key,$value);
			}
			Yii::app()->user->setFlash('success',At::lang('Update configuration success.'));
		}
		
		if(isset($_FILES['favicon']))
		{
			
			Yii::import('application.vendors.*');
			include  "class.upload.php";
			include  "class-php-ico.php";
			$file = $_FILES['favicon'];
			$img = new Upload($file);
			
			$source_file = ROOT_PATH.DS.'media'.DS.'favicon';
			$img = new Upload($file);
			if ($img->uploaded) {	
				
				
				//apple-touch-icon.png
				$img->file_new_name_body = 'apple-touch-icon';
				$img->image_convert = 'png';
				$img->image_resize 		= true;
				$img->file_overwrite 	= true;
				$img->image_x			= 57;
				$img->image_y 			= 57;
				$img->Process($source_file);
				
				//apple-touch-icon.png
				$img->file_new_name_body = 'apple-touch-icon';
				$img->image_convert = 'png';
				$img->image_resize 		= true;
				$img->file_overwrite 	= true;
				$img->image_x			= 57;
				$img->image_y 			= 57;
				$img->Process(ROOT_PATH);
				
				//apple-touch-icon-57x57.png
				$img->file_new_name_body = 'apple-touch-icon-57x57';
				$img->image_convert = 'png';
				$img->image_resize 		= true;
				$img->file_overwrite 	= true;
				$img->image_x			= 57;
				$img->image_y 			= 57;
				$img->Process($source_file);
				
				//apple-touch-icon-57x57-precomposed.png
				$img->file_new_name_body = 'apple-touch-icon-57x57-precomposed';
				$img->image_convert = 'png';
				$img->image_resize 		= true;
				$img->file_overwrite 	= true;
				$img->image_x			= 57;
				$img->image_y 			= 57;
				$img->Process($source_file);
				
				//apple-touch-icon-precomposed.png
				$img->file_new_name_body = 'apple-touch-icon-precomposed';
				$img->image_convert = 'png';
				$img->image_resize 		= true;
				$img->file_overwrite 	= true;
				$img->image_x			= 57;
				$img->image_y 			= 57;
				$img->Process($source_file);
				
				//apple-touch-icon-72x72-precomposed.png
				$img->file_new_name_body = 'apple-touch-icon-72x72-precomposed';
				$img->image_convert = 'png';
				$img->image_resize 		= true;
				$img->file_overwrite 	= true;
				$img->image_x			= 72;
				$img->image_y 			= 72;
				$img->Process($source_file);
				
				//apple-touch-icon-76x76-precomposed.png
				$img->file_new_name_body = 'apple-touch-icon-76x76-precomposed';
				$img->image_convert = 'png';
				$img->image_resize 		= true;
				$img->file_overwrite 	= true;
				$img->image_x			= 76;
				$img->image_y 			= 76;
				$img->Process($source_file);
				
				//apple-touch-icon-114x114-precomposed.png
				$img->file_new_name_body = 'apple-touch-icon-114x114-precomposed';
				$img->image_convert = 'png';
				$img->image_resize 		= true;
				$img->file_overwrite 	= true;
				$img->image_x			= 114;
				$img->image_y 			= 114;
				$img->Process($source_file);
				
				//apple-touch-icon-120x120-precomposed.png
				$img->file_new_name_body = 'apple-touch-icon-120x120-precomposed';
				$img->image_convert = 'png';
				$img->image_resize 		= true;
				$img->file_overwrite 	= true;
				$img->image_x			= 120;
				$img->image_y 			= 120;
				$img->Process($source_file);
				
				//apple-touch-icon-144x144-precomposed.png
				$img->file_new_name_body = 'apple-touch-icon-144x144-precomposed';
				$img->image_convert = 'png';
				$img->image_resize 		= true;
				$img->file_overwrite 	= true;
				$img->image_x			= 144;
				$img->image_y 			= 144;
				$img->Process($source_file);
				
				//apple-touch-icon-152x152-precomposed.png
				$img->file_new_name_body = 'apple-touch-icon-152x152-precomposed';
				$img->image_convert = 'png';
				$img->image_resize 		= true;
				$img->file_overwrite 	= true;
				$img->image_x			= 152;
				$img->image_y 			= 152;
				$img->Process($source_file);
				
				//create favico file
				//favicon.ico
				$favicon_source = $source_file.DS.$img->file_dst_name;
				$favicon_des = $source_file.DS.'favicon.ico';
				$ico_lib = new PHP_ICO( $favicon_source, array( array( 32, 32 ) ) );
				$ico_lib->save_ico( $favicon_des );
				
				$ico_lib = new PHP_ICO( $favicon_source, array( array( 32, 32 ) ) );
				$ico_lib->save_ico( ROOT_PATH.DS.'favicon.ico' );
				
				
				
				Yii::app()->user->setFlash('success','Đã tải ảnh favico thành công');
			}
		
			
			
		}
		
		
		$this->render('compliance');
	}
	
	//conifg article
	public function actionMainsite()
	{
		$this->pageTitle = 'Cấu hình logo và màu sắc';
		
		if(isset($_POST['Configs']))
		{
			$configs = Yii::app()->request->getPost('Configs');
			foreach($configs as $key=>$value){
				Yii::app()->config->set($key,$value);
			}
			Yii::app()->user->setFlash('success','Đã cập nhật thành công');
		}
		if(isset($_FILES['imglogo']))
		{
			$file = CUploadedFile::getInstanceByName('imglogo');
			if($file){
				$old_logo = Yii::app()->config->get('mainlogo');
				if(!empty($old_logo))
				{
					$old_logo = ROOT_PATH.DS.$old_logo;
					$path_logo = str_replace('/',DS,$old_logo);
					if(file_exists($path_logo))
						unlink($path_logo);
				}
				
				$filename = strtolower('logo-'.time(). '.' . $file->getExtensionName());
				$path = ROOT_PATH.DS.'media'.DS.$filename;
				$file->saveAs($path);
				Yii::app()->config->set('mainlogo','media/'.$filename);
			
				
			}
	
		}
		$this->render('mainsite');
	}

	//Chat Box
	public function actionChatbox()
	{
		$this->pageTitle = 'Chatbox hỗ trợ trực tuyến';
		if(isset($_POST['Configs']))
		{
			$configs = Yii::app()->request->getPost('Configs');
			foreach($configs as $key=>$value){
				Yii::app()->config->set($key,$value);
			}
			Yii::app()->user->setFlash('success','Lưu cầu hính Chatbox hỗ trợ trực tuyến thành công.');
		}
		$this->render('chatbox');
	}
	public function actionFontgoogle()
	{
		$this->pageTitle = 'Sử dụng Google Fonts';
		if(isset($_POST['Configs']))
		{
			$configs = Yii::app()->request->getPost('Configs');
			foreach($configs as $key=>$value){
				Yii::app()->config->set($key,$value);
			}
			Yii::app()->user->setFlash('success','Lưu cầu hình Google Fonts thành công.');
		}
		$this->render('fontgoogle');
	}
	
	public function actionSocialdefault()
	{
		$this->pageTitle = 'Cấu hình thông tin chia sẻ';
		if(isset($_POST['Configs']))
		{
			$configs = Yii::app()->request->getPost('Configs');
			foreach($configs as $key=>$value){
				Yii::app()->config->set($key,$value);
			}
			Yii::app()->user->setFlash('success','Đã cập nhật thành công');
		}
		if(isset($_FILES['imglogo']))
		{
			Yii::import('application.vendors.*');
			include  "class.upload.php";
			$file = $_FILES['imglogo'];
			$img = new Upload($file);
			
			$source_file = ROOT_PATH.DS.'media';
			$img = new Upload($file);
			if ($img->uploaded) {
				$file_src_name_body = $img->file_src_name_body;
				$filename = substr(Helper::alias($file_src_name_body,'-'),0,50).'-'.time();
				
				$img->file_new_name_body = $filename;
				$img->image_convert = 'png';
				$img->file_overwrite 	= true;
				$img->Process($source_file);
				Yii::app()->config->set('imgdefaultshare','media/'.$img->file_dst_name);
			}
			
		}
		$this->render('socialdefault');
	}
	
}