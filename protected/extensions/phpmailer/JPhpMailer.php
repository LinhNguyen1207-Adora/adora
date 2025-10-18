<?php

/**
 * JPhpMailer class file.
 *
 * @version alpha 2 (2010-6-3 16:42)
 * @author jerry2801 <jerry2801@gmail.com>
 * @required PHPMailer v5.1
 *
 * A typical usage of JPhpMailer is as follows:
 * <pre>
 * Yii::import('ext.phpmailer.JPhpMailer');
 * $mail=new JPhpMailer;
 * $mail->IsSMTP();
 * $mail->Host='smpt.163.com';
 * $mail->SMTPAuth=true;
 * $mail->Username='yourname@yourdomain';
 * $mail->Password='yourpassword';
 * $mail->SetFrom('name@yourdomain.com','First Last');
 * $mail->Subject='PHPMailer Test Subject via smtp, basic with authentication';
 * $mail->AltBody='To view the message, please use an HTML compatible email viewer!';
 * $mail->MsgHTML('<h1>JUST A TEST!</h1>');
 * $mail->AddAddress('whoto@otherdomain.com','John Doe');
 * $mail->Send();
 * </pre>
 */
require_once dirname(__FILE__).DIRECTORY_SEPARATOR.'PHPMailerAutoload.php';
require_once dirname(__FILE__).DIRECTORY_SEPARATOR.'class.phpmailer.php';

class JPhpMailer extends PHPMailer
{
	public function __construct()
	{
		$this->CharSet = Yii::app()->config->get('email_charset');
		$this->ContentType = Yii::app()->config->get('email_mailtype');
		$this->From = Yii::app()->config->get('fromemail');
		$this->FromName = Yii::app()->config->get('fromname');
		$this->WordWrap = Yii::app()->config->get('email_wordwrap');
		$this->Sendmail = Yii::app()->config->get('emailpath');
		$this->Mailer = Yii::app()->config->get('mailer');
		$this->Host = Yii::app()->config->get('smtp_host');
		$this->Port = Yii::app()->config->get('smtp_port');
		$this->Username = Yii::app()->config->get('smtp_user');
		$this->Password = Yii::app()->config->get('smtp_pass');
		$this->Timeout = Yii::app()->config->get('smtp_timeout');
		$this->SMTPAuth = Yii::app()->config->get('smtpauth');
		$this->SMTPSecure = Yii::app()->config->get('smtpsecure');
	}
}