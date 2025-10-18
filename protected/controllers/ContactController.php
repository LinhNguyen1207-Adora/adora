<?php
class ContactController extends Controller
{
	public function actions()
	{
		 return array(
			// captcha action renders the CAPTCHA image displayed on the contact page
			'captcha'=>array(
				'class'=>'CCaptchaAction',
				'backColor'=>0xFFFFFF,
				'transparent'=>true,
				'maxLength'=>3,
			//	'minLength'=>3,
			//	'width'=>60,
			),
			
		);  
	}
	public function actionIndex()
	{
		$menuParams = $this->menuParams;
		if($menuParams->get('pagetitle')){
			$this->pageTitle = CHtml::encode($menuParams->get('pagetitle'));
		}
		
	
		$model=new ContactForm;
		if(isset($_POST['ContactForm']))
		{
			$model->attributes=$_POST['ContactForm'];
			if($model->validate())
			{
				
				$add = new Registerinfo;
				$add->name = $model->name;
				//$add->address = $model->address;
				$add->phone = $model->phone;
				$add->email = $model->email;
				$add->content = "<p><strong>LIÊN HỆ</strong> </p><p>".$model->body."</p>";
				$add->catid = 2;
				$add->state = 0;
				$add->save();
				$inputMessage = "Liên Hệ: ".$model->name.", Email: ".$model->email.", ";
				$inputMessage .= $model->body;
				$inputMessage .= " , Web: ".BASE_URL;
				
				Helper::sendTelegram($inputMessage);
				
				
				$body = '<div style="border-left:10px solid #F00; padding:20px;"><div style="padding:10px; 5px;">Bạn nhận được email liên hệ từ: '.BASE_URL.'</div><div>';
					
				$body .='<strong>Họ tên: </strong> '.$model->name.' <br>';
				if(!empty($model->phone))
					$body .='<strong>Điện thoại: </strong> '.$model->phone.' <br>';
				if(!empty($model->email))
					$body .='<strong>Email: </strong> '.$model->email.' <br>';
				$body .='<strong>Nội dung liên hệ: </strong> '.$model->body.' <br>';
							
							
				$body .='</div>';
				$body .='</div>';
					$subject = 'Liên hệ từ: '.At::cf()->get('sitename').' | '.BASE_URL;
				  Yii::import('ext.phpmailer.JPhpMailer');
				  $mail=new JPhpMailer;
				  $mail->Subject=$subject;
				  $mail->SetFrom($model->email,$model->name);
				  $mail->MsgHTML($body);
				  $mail->AddAddress($menuParams->get('email_to','anhtranit@gmail.com'));
				   if($mail->Send())
				   {
						  Yii::app()->user->setFlash('success',At::lang("Send contact success",'contact'));
						  Yii::app()->user->setFlash('contact','Gửi liên hệ thành công. Cảm ơn bạn đã sử dụng dịch vụ.');
				   }
					  else
						  Yii::app()->user->setFlash('error',At::lang("Error send mail.",'contact'));
				
				
				
				$this->refresh();
			}
		}
		$idarticle = $menuParams->get('idarticle',0);
		$content_contact = Content::model()->findByPk($idarticle);
		
		$img_share = ROOT_URL.'/'.Yii::app()->config->get('imgdefaultshare');;
		$curent_url = Yii::app()->request->url;
    	//FACEBOOK
		Yii::app()->clientScript->registerMetaTag('900', null, null, array('property'=>"og:image:width"));
		Yii::app()->clientScript->registerMetaTag('900', null, null, array('property'=>"og:image:height"));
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
		
		
		$this->render('index',array('model'=>$model,'content_contact'=>$content_contact,'params'=>$menuParams, 'showpagetitle'=>$menuParams->get('showpagetitle',0),
			'pageheading'=>$menuParams->get('pageheading',$this->pageTitle),
			'pageclass'=>$menuParams->get('pageclass','content-blog'),));
	}
	
	
	//Google maps
	public function actionGmap()
	{
		$menuParams = $this->menuParams;
		
		if($menuParams->get('pagetitle')){
			$this->pageTitle = CHtml::encode($menuParams->get('pagetitle'));
		}
		$pscontent = $menuParams->get('pscontent','none');
		$id = (int)$menuParams->get('id',0);
		
		$this->render('gmap',array(
			'showpagetitle'=>$menuParams->get('showpagetitle',0),
			'pageheading'=>$menuParams->get('pageheading',$this->pageTitle),
			'pageclass'=>$menuParams->get('pageclass','content-blog'),
			'position'=>$pscontent,
			'articleid'=>$id,
			'params'=>$menuParams,
		));
		
	}
	
	public function actionSendcontact()
	{
			$this->pageTitle = 'Send contact';
		$arr['error'] = 1;
		$arr['msg'] = 'Gửi email không thành công vui lòng thực hiện lại. Xin cảm ơn!.';
		
		if(Yii::app()->request->isAjaxRequest){
			$fullname = Yii::app()->request->getPost('fullname');
			$address = Yii::app()->request->getPost('address');
			$phone = Yii::app()->request->getPost('phone');
			$email = Yii::app()->request->getPost('email');
			$message = Yii::app()->request->getPost('message');
			$message .= ' '.Yii::app()->request->getPost('products');
			$link = Yii::app()->request->getPost('link');
			$arr['error'] = 0;
			
			$body = '<div style="border-left:10px solid #F00; padding:20px;">
				<div style="padding:10px; 5px;">Bạn nhận được email liên hệ từ: '.BASE_URL.'</div>
				<div>
					<strong>Họ tên: </strong> '.$fullname.' <br>
					<strong>Email: </strong> '.$email.' <br>
					<strong>Điện thoại: </strong> '.$phone.' <br>
					<strong>Địa chỉ: </strong> '.$address.' <br>
					<strong>Nội dung liên hệ: </strong> <p>'.$message.' </p><br>
				</div>
			</div>';
			
			$add = new Registerinfo;
			$add->name = $fullname;
			$add->address = $address;
			$add->phone = $phone;
			$add->email = $email;
			$add->content = $message;
			$add->catid = 1;
			$add->state = 0;
			$add->website = $link;
			$add->save();
			
			$inputMessage = "Quy Nhơn: ".$add->name.", ĐT: ".$phone.", ";
			//$inputMessage .= Helper::takeShortText($message,30)." ";
			$inputMessage .= Helper::takeShortText($message,20)." ";
			$inputMessage .= ", Web: ".$add->website;
			
			Helper::sendTelegram($inputMessage);
			
			Yii::import('ext.phpmailer.*');
			Yii::import('ext.phpmailer.JPhpMailer');
						
			$mail=new JPhpMailer;
			$mail->Subject='['.ROOT_URL.'] Liên hệ đăng ký - '.date('d-m-y H:i:s');
			if(!empty($email)){
				$mail->SetFrom($email,$fullname);
			}
			$mail->MsgHTML($body);
			$mail->AddAddress(Yii::app()->config->get('receivedreslnews'));
			if(!empty($add->email)){
				$mail->addReplyTo($add->email);
			}
			 if($mail->Send()){
				 $arr['msg'] = nl2br(Yii::app()->config->get('registernewsuccess'));
			 }else{
				 $arr['msg'] = 'Gửi email không thành công. <br />Xin vui lòng thực hiện lại.';
			 }
			
		}else{
			$this->redirect(Yii::app()->homeUrl);
		}
		echo CJSON::encode($arr);
		Yii::app()->end();
	}
	
}