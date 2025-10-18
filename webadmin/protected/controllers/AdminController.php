<?php
class AdminController extends Controller
{
	/**
	 * @return array action filters
	 */
	public function filters()
	{
		return array(
			'accessControl',
		);
	}
	/**
	 * Specifies the access control rules.
	 * This method is used by the 'accessControl' filter.
	 * @return array access control rules
	 */
	public function accessRules()
	{
		return array(
			array('allow', 
				'actions'=>array('index','guide','support'),
				'users'=>array('@'),
			),
			array('deny',  // deny all users
				'users'=>array('*'),
			),
		);
	}
	
	public function actionIndex()
	{
		//Yii::app()->counter->refresh();	
		
	//	$sql = "ALTER TABLE `tva_shop_products` ADD `price_flashsale` INT(11) NOT NULL AFTER `price`";
	//	$command = Yii::app()->db->createCommand($sql);
	//	$command->execute();
		
		$sql = 'DELETE FROM {{shop_product_history}} WHERE DATE(time) < DATE(NOW() - INTERVAL 15 DAY)';
		$command = Yii::app()->db->createCommand($sql);
		$command->query();
		
		$this->render('index');
	}
	//site guider
	public function actionGuide()
	{
		Yii::app()->counter->refresh();	
		$this->pageTitle = At::lang('Documentation Wiki');
		$this->render('guider');
	}
	
	//public funtion support
	public function actionSupport()
	{
		Yii::app()->counter->refresh();	
		$this->pageTitle = At::lang('Support Online');
		
		 $model=new FormSendEmail;
		 
		if(isset($_POST['FormSendEmail']))
		{
			$model->attributes=$_POST['FormSendEmail'];
			$model->toemail = 'anhtranit@gmail.com';
			if($model->validate())
			{
				$user = User::model()->findByPk(Yii::app()->user->id);
				 Yii::import('ext.phpmailer.JPhpMailer');
				 $message = $model->content;
				 $message .='<br />'.BASE_URL;
				 
				  $mail=new JPhpMailer;
				  $mail->Subject=$model->subject;
				  $mail->MsgHTML($message);
				  $mail->AddAddress($model->toemail);
				  $mail->AddReplyTo($user->email,$user->name);
				  if($mail->Send())
						  Yii::app()->user->setFlash('sendemail',At::lang('Send email support success.'));
					 else
						  Yii::app()->user->setFlash('sendemail_error',At::lang('Send email support error.'));
			
				$this->refresh();	
			}
			
		}
		$this->render('support',array('model'=>$model));
		
	//	$this->render('support');
	}
}