<?php



class PublicController extends Controller

{

	public $layout='//layouts/component';

	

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

				'actions'=>array('index','sendmail'),

				'users'=>array('@'),

			),

			array('deny',  // deny all users

				'users'=>array('*'),

			),

		);

	}

	

	public function actionSendmail()

	{

		 $model=new FormSendEmail;

		 

		if(isset($_POST['FormSendEmail']))

		{

			$model->attributes=$_POST['FormSendEmail'];

			if($model->validate())

			{

				

				 Yii::import('ext.phpmailer.JPhpMailer');

				  $mail=new JPhpMailer;
				 /* $mail->IsSMTP();
$mail->SMTPAuth = true;

		$mail->CharSet = "UTF-8";
		$mail->SMTPSecure = 'ssl'; //TLS
		$mail->Host     = "smtp.gmail.com";
		$mail->Port = 465;
		$mail->SMTPDebug = 3;
		
		$mail->Username = "bepbanh.com@gmail.com"; //"trananhqn@yahoo.com.vn"; 
		$mail->Password = "thuyduong88"; //"anh2015@light"; */

				  $mail->Subject=$model->subject;

				  $mail->MsgHTML($model->content);

				  $mail->AddAddress($model->toemail);

				  if($mail->Send())

						  Yii::app()->user->setFlash('sendemail',At::lang('Send email success to :').$model->toemail);

					 else

						  Yii::app()->user->setFlash('sendemail_error',At::lang('Send email Erorr to :').$model->toemail);

				

			//	$this->refresh();

			}

			

		}

		$this->render('sendemail',array('model'=>$model));

	}

	

}