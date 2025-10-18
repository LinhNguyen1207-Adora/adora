<?php

class JobController extends Controller
{
	
	public function actionIndex()
	{
    	$menuParams = $this->menuParams;
        if($menuParams->get('pagetitle')){
			$this->pageTitle = CHtml::encode($menuParams->get('pagetitle'));
		}
    	
		$model = new JobForm;
	
		if(isset($_POST['JobForm']))
		{

			$model->attributes=$_POST['JobForm'];

			if($model->validate())
			{
				$html = '';
				
				if(!empty($model->name))
					$html .='<p><strong>Họ Tên:</strong> '.$model->name.'</p>';
				if(!empty($model->email))
					$html .='<p><strong>Email:</strong> '.$model->email.'</p>';
				if(!empty($model->phone))
					$html .='<p><strong>Điện thoại:</strong> '.$model->phone.'</p>';
				if(!empty($model->dob))
					$html .='<p><strong>Ngày sinh:</strong> '.$model->dob.'</p>';
				if(!empty($model->gender))
					$html .='<p><strong>Giới tính:</strong> '.Helper::getGender($model->gender).'</p>';
				if(!empty($model->permanent_addess))
					$html .='<p><strong>Địa chỉ thường trú:</strong> '.$model->permanent_addess.'</p>';
				if(!empty($model->education))
					$html .='<p><strong>Trình độ:</strong> '.$model->education.'</p>';
				if(!empty($model->current_addess))
					$html .='<p><strong>Chỗ ở hiện tại:</strong> '.$model->current_addess.'</p>';
				if(!empty($model->shop_address))
					$html .='<p><strong>Địa chỉ cửa hàng mong muốn làm :</strong> '.$model->shop_address.'</p>';
				if(!empty($model->sourcefind))
					$html .='<p><strong>Nguồn tuyển dụng:</strong> '.$model->sourcefind.'</p>';
				if(!empty($model->positionapp))
					$html .='<p><strong>Vị trí ứng tuyển:</strong> '.$model->positionapp.'</p>';
				
				
				
				
				
				  
				
				$add = new Registerinfo;
				$add->name = $model->name;
				$add->address = $model->current_addess;
				$add->phone = $model->phone;
				$add->email = $model->email;
				$add->content = $html;
				$add->catid = 2;
				$add->state = 0;
				if($add->save())
					Yii::app()->user->setFlash('success','Đăng ký ứng tuyển thành công');
				else
					Yii::app()->user->setFlash('error','Gửi đăng ký ứng tuyển KHÔNG THÀNH CÔNG.<br>Vui lòng thực hiện lại.');

				$this->refresh();
				
				
			}
		}
				
				
		
		
		if(empty($this->metadesc))
		{
			$this->metadesc  = $this->pageTitle;
		}
		
		$img_share = ROOT_URL.'/'.Yii::app()->config->get('imgdefaultshare');
		$curent_url = Yii::app()->request->url;
		
		
		Yii::app()->clientScript->registerLinkTag('canonical', null, $curent_url);
		
		//FACEBOOK
		Yii::app()->clientScript->registerMetaTag('vi-VN', null, null, array('property'=>"og:locale"));
		Yii::app()->clientScript->registerMetaTag('article', null, null, array('property'=>"og:type"));
		Yii::app()->clientScript->registerMetaTag($this->pageTitle, null, null, array('property'=>"og:title"));
		Yii::app()->clientScript->registerMetaTag($this->metadesc, null, null, array('property'=>"og:description"));
		Yii::app()->clientScript->registerMetaTag($curent_url, null, null, array('property'=>"og:url"));
		Yii::app()->clientScript->registerMetaTag(At::cf()->get('sitename'), null, null, array('property'=>"og:site_name"));
		Yii::app()->clientScript->registerMetaTag($curent_url, null, null, array('property'=>"og:see_also"));
		Yii::app()->clientScript->registerMetaTag($img_share, null, null, array('property'=>"og:image", 'itemprop'=>"thumbnailUrl"));
		Yii::app()->clientScript->registerMetaTag($img_share, null, null, array('property'=>"og:image"));
		
		//TWITTER
		Yii::app()->clientScript->registerMetaTag('summary', null, null, array('property'=>"twitter:card"));
		Yii::app()->clientScript->registerMetaTag(At::cf()->get('sitename'), null, null, array('property'=>"twitter:site"));
		Yii::app()->clientScript->registerMetaTag($this->pageTitle, null, null, array('property'=>"twitter:title"));
		Yii::app()->clientScript->registerMetaTag($this->metadesc, null, null, array('property'=>"twitter:description"));		
		Yii::app()->clientScript->registerMetaTag($img_share, null, null, array('property'=>"twitter:image:src"));
		Yii::app()->clientScript->registerMetaTag($curent_url, null, null, array('property'=>"twitter:domain"));
		Yii::app()->clientScript->registerMetaTag(strtoupper(Yii::app()->request->serverName), null, null, array('property'=>"twitter:creator"));
		
		//GOOGLE PLUS
		Yii::app()->clientScript->registerMetaTag($this->pageTitle, null, null, array('itemprop'=>"name"));
		Yii::app()->clientScript->registerMetaTag($this->metadesc, null, null, array('itemprop'=>"description"));
		Yii::app()->clientScript->registerMetaTag($img_share, null, null, array('itemprop'=>"thumbnailUrl"));
		Yii::app()->clientScript->registerMetaTag($img_share, null, null, array('itemprop'=>"image"));
		
		$shopaddress = $menuParams->get('shopaddress','Bình Tân');
		
		$shopaddress       = array_filter(explode("\r\n",$shopaddress),'trim');
		$shopadd = array();
		foreach($shopaddress as $ad)
			$shopadd[$ad] = $ad;
		
		$idarticle = $menuParams->get('idarticle',0);
		$content_contact = Content::model()->findByPk($idarticle);
		
		$this->render('index',array(
        	'showpagetitle'=>$menuParams->get('showpagetitle',1),
			'pageheading'=>$menuParams->get('pageheading',$this->pageTitle),
			'pageclass'=>$menuParams->get('pageclass','Job-page-index'),
			'model'=>$model,
			'shopadd'=>$shopadd,
			'content_contact'=>$content_contact
        ));
	}


}