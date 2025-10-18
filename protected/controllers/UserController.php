<?php
use Facebook\FacebookSession;
use Facebook\FacebookRedirectLoginHelper;
use Facebook\FacebookRequest;
use Facebook\FacebookResponse;
use Facebook\FacebookSDKException;
use Facebook\FacebookRequestException;
use Facebook\FacebookAuthorizationException;
use Facebook\GraphObject;
use Facebook\Entities\AccessToken;
use Facebook\HttpClients\FacebookCurlHttpClient;
use Facebook\HttpClients\FacebookHttpable;
class UserController extends Controller
{
//	public $layout = 'user';
	public function actions()
	{
		 return array(
			// captcha action renders the CAPTCHA image displayed on the contact page
			'captcha'=>array(
				'class'=>'CCaptchaAction',
				'backColor'=>0xFFFFFF,
				'foreColor'=>0xFF00000,
				'transparent'=>true,
				'maxLength'=>6,
				'minLength'=>2,
			//	'width'=>60,
			),
			
		);  
	}
	
	public function actionIndex()
	{
		$this->render('index');
	}
	// Uncomment the following methods and override them if needed
	/*
	public function filters()
	{
		// return the filter configuration for this controller, e.g.:
		return array(
			'inlineFilterName',
			array(
				'class'=>'path.to.FilterClass',
				'propertyName'=>'propertyValue',
			),
		);
	}
	public function actions()
	{
		// return external action classes, e.g.:
		return array(
			'action1'=>'path.to.ActionClass',
			'action2'=>array(
				'class'=>'path.to.AnotherActionClass',
				'propertyName'=>'propertyValue',
			),
		);
	}
	*/
	
	//register user
	public function actionRegister()
	{
		$model = new UserRegistration;
		$heading_title = At::lang('Register','User');
		$this->pageTitle = $heading_title;
		
		if(!Yii::app()->user->isGuest){
			$this->redirect(Yii::app()->homeUrl);
		}
		
		if(isset($_POST['ajax']) && $_POST['ajax']==='user-registration-form')
		{
			echo CActiveForm::validate($model);
			Yii::app()->end();
		}
		
		
		if(isset($_POST['UserRegistration']))
		{
			$model->attributes=$_POST['UserRegistration'];
			if($model->validate())
			{
				$soucePassword = $model->password;
			//	$username = strtolower($model->username);
				$model->email = strtolower($model->email);
				$model->username = time();
				if($model->save()){
					
//UserLogs::model()->addData(array('userid'=>$model->id,'provider'=>'none','act'=>'register','content'=>'Register new user'));
	
					Yii::app()->user->setFlash('success',At::lang('Successful registration. Thank you for your membership registration, please check your email to activate your account!','User'));
					
				if(!empty($model->email)){
					$activation_url = $this->createAbsoluteUrl('user/activation',array("activkey" => $model->activation, "email" => $model->email));
		
					$subject = At::lang('Welcome to {site_name} – Confirm Email Address','User',array(
						'{site_name}'=>Yii::app()->name,
					));
					
					$content = At::lang('<div style="border-left:10px solid #36F; padding:10px;">Hi {name},<br /><strong>Congratulations!</strong> Your Account has been successfully created.<br />To complete the process, please click on the link and verify your email address. On the resulting screen enter your new login to continue setting up your account. <br />Link: <a href="{activation_url}">{activation_url}</a><br /><strong>Email:</strong> {email}<br /><strong>Password:</strong> {password}<h4>{sitename}</h4><em>Please do not reply to this message. This email address is not monitored so we are unable to respond to any messages sent to this address.</em><br />Web Site for information <a href="{site_link}">{site_link}</a></div>','User',array(
						'{name}'=>$model->name,
						'{activation_url}'=>$activation_url,
						'{username}'=>$model->username,
						'{email}'=>$model->email,
						'{password}'=>$soucePassword,
						'{sitename}'=>Yii::app()->name,
						'{site_link}'=>Yii::app()->getBaseUrl(true)
					));
					
				 Yii::import('ext.phpmailer.JPhpMailer');
				  $mail=new JPhpMailer;
				  $mail->Subject=$subject;
				  $mail->MsgHTML($content);
				  $mail->AddAddress($model->email,$model->username);
				  if($mail->Send()){
					  Yii::app()->user->setFlash('success',At::lang('Successful send email to user','User'));
				  }else{
					  Yii::app()->user->setFlash('error',At::lang('Error send email register','User'));
				  }
				  
				}
					
					$this->redirect(Yii::app()->homeUrl);
					
				}else{
					Yii::app()->user->setFlash('error',At::lang('Registration failed, please try again.','User'));
				}
			}
		}
		
		$this->render('register',array(
			'model'=>$model,
			'heading_title'=>$heading_title,
		));
	}
	/**
	* Activation user account
	*/
	public function actionActivation()
	{
		$email = Yii::app()->request->getQuery('email');
		$activkey = Yii::app()->request->getQuery('activkey');
		if(!Yii::app()->user->isGuest || empty($email) || empty($activkey) ){
			$this->redirect(Yii::app()->homeUrl);
		}
		
		$find = User::model()->find(array('condition'=>" email='".strtolower(trim($email))."' AND activation = '".trim($activkey)."' "));
		if($find){
			$find->block = 0;
			$find->activation = $find->hashMd5($find->name.time());
			if($find->save()){
				Yii::app()->user->setFlash('success',At::lang('Successful activation to user','User'));
				UserLogs::model()->addData(array('userid'=>$find->id,'provider'=>'none','act'=>'activation','content'=>'Activation for user success'));
			}else{
				Yii::app()->user->setFlash('error',At::lang('Error!,  code activation.','User'));
				UserLogs::model()->addData(array('userid'=>$find->id,'provider'=>'none','act'=>'activation','content'=>'Activation for user error'));
			}
			
		}else{
			
			Yii::app()->user->setFlash('error',At::lang('Error!,  code activation.','User'));
		}
		
		$this->redirect(Yii::app()->homeUrl);
		
	}
	
	/**
	 * Displays the login page
	 */
	public function actionLogin()
	{
		if (!defined('CRYPT_BLOWFISH')||!CRYPT_BLOWFISH)
			throw new CHttpException(500,"This application requires that PHP was compiled with Blowfish support for crypt().");
		$heading_title = At::lang('Login','User');
		
		$this->pageTitle = $heading_title;
		
		$model=new UserLoginForm;
		
		// if it is ajax validation request
		if(isset($_POST['ajax']) && $_POST['ajax']==='login-form')
		{
			echo CActiveForm::validate($model);
			Yii::app()->end();
		}
		// collect user input data
		if(isset($_POST['UserLoginForm']))
		{
			$model->attributes=$_POST['UserLoginForm'];
			// validate user input and redirect to the previous page if valid
			
			if($model->validate() && $model->login()){
				UserLogs::model()->addData(array('userid'=>Yii::app()->user->id,'provider'=>'none','act'=>'login','content'=>'User login success'));
	$returnurl =  Yii::app()->user->returnUrl;	
				$this->redirect($returnurl);
			}
			
		}
		if(Yii::app()->user->isGuest){
			// display the login form
			$this->render('login',array(
			'model'=>$model,
			'heading_title'=>$heading_title,
			));
		}else{
			//display logout
			$this->render('logout');
		}
		
	}
	
	/**
	 * Logs out the current user and redirect to homepage.
	 */
	public function actionLogout()
	{
		//UserLogs::model()->addData(array('userid'=>Yii::app()->user->id,'provider'=>'none','act'=>'logout','content'=>'User logout success'));
		Yii::app()->user->logout(false);
		Yii::app()->session->add('current_login',null);
		$this->redirect(Yii::app()->homeUrl);
	}
	/**
	* Login with google auth 2.0
	*/	
	public function actionGooglelogin()
	{
		Yii::import('application.libthird.plus.*');
		require_once 'Google/Client.php';
		require_once 'Google/Service.php';
		require_once 'Google/Service/Plus.php';
		require_once 'Google/Service/Oauth2.php';
		$redirect = Yii::app()->homeUrl;
		$arr = array('error'=>1,'redirect'=>$redirect,'message'=>'');
		if( !Yii::app()->request->isAjaxRequest )
        {
			$arr['message'] = 'This is not Ajax request';
        }else{
			$session = Yii::app()->request->getQuery('session');
			if( $session == Yii::app()->session->sessionID )
            {
				$code =  Yii::app()->request->getQuery('code');
				if(empty($code)){
					$arr['message'] = At::lang('Code for authenticate error or not provider');
				}else{
				$params = At::param();
				$atauth_provider = $params['atauth'];
				$client = new Google_Client();
				$client->setApplicationName("My Google Auth Plus");
				$client->setClientId($atauth_provider['google_oauth']['client_id']);
				$client->setClientSecret($atauth_provider['google_oauth']['client_secret']);
				//	$client->setRedirectUri(GOOGLE_REDIRECT_URI);
				//	$client->setDeveloperKey(GOOGLE_DEVELOPER_KEY);
				$client->setAccessType = 'offline';
				$client->setRedirectUri('postmessage');
				
				try {
					$client->authenticate( $code );
					$access_token = $client->getAccessToken();
					Yii::app()->session->add('access_token',$access_token);
					$token = json_decode($access_token);
					
					$attributes = $client->verifyIdToken($token->id_token, $atauth_provider['google_oauth']['client_id'])->getAttributes();
		
					// After $client is authenticated get the profile data
					$plus = new Google_Service_Plus($client);
					$me = $plus->people->get('me');
	
					$user_profile = array(
							'first_name' => $me['name']['givenName'],
							'last_name' => $me['name']['familyName'],
							'gender' => $me->gender,
							'email' => $attributes['payload']['email'],
							'displayName'=>$me->displayName,
							'plus_id'=>$me->id,
							'url'=>$me->url,
							'image'=> $me['image']['url'],
							'birthday'=>$me->birthday,
							'access_token'=>$token->access_token,
							'id_token'=>$token->id_token,
							'kind'=>$me->kind,
							'code'=>$code
					);
					if(empty($user_profile['email'])){
						$arr['message'] = At::lang('Error you not provider accept email');
					}else{
						//find user
						$find = UserAuth::model()->find(array('condition'=>" provider='".UserAuth::GOOGLE_AUTH."' AND LOWER(email)='".strtolower($user_profile['email'])."' "));
						if($find){
							//find old login
							$user=User::model()->findByPk($find->userid);
							if($user){
								Yii::app()->session->add('current_login',UserAuth::GOOGLE_AUTH);
								if($user->login($user->email,$user->password)){
									//login success
									UserLogs::model()->addData(array('userid'=>Yii::app()->user->id,'provider'=>UserAuth::GOOGLE_AUTH,'act'=>'login','content'=>'User login success: '.UserAuth::GOOGLE_AUTH));
									Yii::app()->session->add('current_login',null);
									$arr['message'] = At::lang('Login success');
									$arr['error'] = 0;
								}else{
									$arr['message'] = At::lang('Error login user from '.UserAuth::GOOGLE_AUTH);
								}
							}else{
								//delete userauth if not found user model
								$find->delete();
								$arr['message'] = At::lang('Error!, please login again.');
							}
						}else{
							$email = strtolower($user_profile['email']);
							//not found begin create user auth login
							$user=User::model()->find('LOWER(email)=?',array($email));
							if($user){
								//find old user exist
								$userauth = new UserAuth;
								$userauth->userid = $user->id;
								$userauth->email = $user->email;
								$userauth->provider = UserAuth::GOOGLE_AUTH;
								$userauth->providerid = $user_profile['plus_id'];
								$userauth->access_token = $user_profile['access_token'];
								$userauth->link = $user_profile['url'];
								$userauth->params = CJSON::encode(array('id_token'=>$user_profile['id_token'],'kind'=>$user_profile['kind'],'code'=>$user_profile['code']));
								if($userauth->save()){
									
									Yii::app()->session->add('current_login',UserAuth::GOOGLE_AUTH);
									
									if($user->login($user->email,$user->password)){
										//login success
										UserLogs::model()->addData(array('userid'=>Yii::app()->user->id,'provider'=>UserAuth::GOOGLE_AUTH,'act'=>'login','content'=>'User login success: '.UserAuth::GOOGLE_AUTH));
										Yii::app()->session->add('current_login',null);
										$arr['message'] = At::lang('Login success');
										$arr['error'] = 0;
									}else{
										$arr['message'] = At::lang('Error login user from '.UserAuth::GOOGLE_AUTH);
									}
									
								}else{
									$arr['message'] = At::lang('Error create user auth for user from '.UserAuth::GOOGLE_AUTH);
								}
								
							}else{
								//not found user exist, begin create new user
								$password = User::createRandomUsername(6);
								$email_profiles = explode('@',$email);
								$username = User::checkUsername($email_profiles[0]);
								
								$model = new User;
								$model->name = $user_profile['displayName'];
								$model->username = $username;
								$model->email = $email;								
								$model->gender = strtolower($user_profile['gender']);
								$model->password = $password;
								$model->block = 0;
								$model->usertype = 0;
								$model->avatar = $user_profile['image'];							
								$model->first_name = $user_profile['first_name'];
								$model->last_name = $user_profile['last_name'];
								if($model->save()){
									$userauth = new UserAuth;
									$userauth->userid = $model->id;
									$userauth->email = $email;
									$userauth->provider = UserAuth::GOOGLE_AUTH;
									$userauth->providerid = $user_profile['plus_id'];
									$userauth->access_token = $user_profile['access_token'];
									$userauth->link = $user_profile['url'];
									$userauth->params = CJSON::encode(array('id_token'=>$user_profile['id_token'],'kind'=>$user_profile['kind'],'code'=>$user_profile['code']));
									if($userauth->save()){
										
										Yii::app()->session->add('current_login',UserAuth::GOOGLE_AUTH);
										
										if($model->login($email,$password)){
											//login success
											UserLogs::model()->addData(array('userid'=>Yii::app()->user->id,'provider'=>UserAuth::GOOGLE_AUTH,'act'=>'login','content'=>'User login success: '.UserAuth::GOOGLE_AUTH));
											Yii::app()->session->add('current_login',null);
											$arr['message'] = At::lang('Login success');
											$arr['error'] = 0;
										}
										
									}
									//send email for user login after create
$subject = At::lang('Welcome to {site_name} – Login account','User',array(
						'{site_name}'=>Yii::app()->name,
					));
$content = At::lang('<div style="border-left:10px solid #FFAD33; padding:10px;">Dear {name},<br /><strong>Congratulations!</strong> Your Account has been successfully created.<br />You have to use login authentication services via {service} account.<br />You can login to your account information below.<br /><strong>Username / Email:</strong> {username} / {email}<br /><strong>Password:</strong> {password}<br /><strong>Login: </strong><a href="{login}">{login}</a><h4>{sitename}</h4><br />Web Site for information <a href="{site_link}">{site_link}</a></div>','User',array(
						'{name}'=>$model->name,
						'{service}'=>UserAuth::GOOGLE_AUTH,
						'{username}'=>$username,
						'{email}'=>$email,
						'{password}'=>$password,
						'{login}'=>Yii::app()->createAbsoluteUrl('user/login'),
						'{sitename}'=>Yii::app()->name,
						'{site_link}'=>Yii::app()->getBaseUrl(true)
					));
Yii::import('ext.phpmailer.JPhpMailer');
$mail=new JPhpMailer;
$mail->Subject=$subject;
$mail->MsgHTML($content);
$mail->AddAddress($model->email,$model->name);
if($mail->Send()){
	Yii::app()->user->setFlash('success',At::lang('Successful send email to user','User'));
}else{
	Yii::app()->user->setFlash('error',At::lang('Error send email register','User'));
}	
									//end send
								}
								
								
								//end 
							}
						}
						
						
					}
		
					} catch (CException $e) {
						$arr['message'] = $e->getMessage();
					}
				}
			}else{
				$arr['message'] = "Lỗi phiên làm việc không trùng khớp.\n\r Vui lòng thực hiện lại quá trình đăng nhập.";
			}//end check session id
			
		}
		
		echo CJSON::encode($arr);
		Yii::app()->end();
	}
	
	//facebook auth
	public function actionFacebooklogin()
	{
		$redirect = Yii::app()->homeUrl;
		$arr = array('error'=>1,'redirect'=>$redirect,'message'=>'');
		if( !Yii::app()->request->isAjaxRequest )
        {
			$arr['message'] = 'This is not Ajax request';
        }else{
			$session = Yii::app()->request->getPost('session');
			$name = Yii::app()->request->getPost('name');
			$first_name = Yii::app()->request->getPost('first_name');
			$last_name = Yii::app()->request->getPost('last_name');
			$username = Yii::app()->request->getPost('username');
			$social_id = Yii::app()->request->getPost('id');
			$email = Yii::app()->request->getPost('email');
			$link = Yii::app()->request->getPost('link');
			$gender = Yii::app()->request->getPost('gender');
			$locale = Yii::app()->request->getPost('locale');
			$access_token = Yii::app()->request->getPost('access_token');
			if( $session == Yii::app()->session->sessionID )
            {
				if( empty($email) )
				{
					$arr['message'] = At::lang('Your email address has not been provided. \n\r Please follow back.','User');
				}else{
					$find = UserAuth::model()->find(array('condition'=>" provider='".UserAuth::FACEBOOK_AUTH."' AND LOWER(email)='".$email."' "));
					if($find){
						//find old login
						$user=User::model()->findByPk($find->userid);
						if($user){
							Yii::app()->session->add('current_login',UserAuth::FACEBOOK_AUTH);
							if($user->login($user->email,$user->password)){
								//login success
								UserLogs::model()->addData(array('userid'=>Yii::app()->user->id,'provider'=>UserAuth::FACEBOOK_AUTH,'act'=>'login','content'=>'User login success: '.UserAuth::FACEBOOK_AUTH));
								Yii::app()->session->add('current_login',null);
								$arr['message'] = At::lang('Login success');
								$arr['error'] = 0;
							}else{
								$arr['message'] = At::lang('Error login user from '.UserAuth::FACEBOOK_AUTH);
							}
						}else{
							//delete userauth if not found user model
							$find->delete();
							$arr['message'] = At::lang('Error!, please login again.');
						}
						
						
					}else{
						//not found old user login
						$user=User::model()->find('LOWER(email)=?',array($email));
						if($user){
							//find old user exist
							  $userauth = new UserAuth;
							  $userauth->userid = $user->id;
							  $userauth->email = $user->email;
							  $userauth->provider = UserAuth::FACEBOOK_AUTH;
							  $userauth->providerid = $social_id;
							  $userauth->access_token = $access_token;
							  $userauth->link = $link;
							  $userauth->params = CJSON::encode(array('locale'=>$locale));
							  if($userauth->save()){
								  
								  Yii::app()->session->add('current_login',UserAuth::FACEBOOK_AUTH);
								  
								  if($user->login($user->email,$user->password)){
									  //login success
									  UserLogs::model()->addData(array('userid'=>Yii::app()->user->id,'provider'=>UserAuth::FACEBOOK_AUTH,'act'=>'login','content'=>'User login success: '.UserAuth::FACEBOOK_AUTH));
									  Yii::app()->session->add('current_login',null);
									  $arr['message'] = At::lang('Login success');
									  $arr['error'] = 0;
								  }else{
									  $arr['message'] = At::lang('Error login user from '.UserAuth::FACEBOOK_AUTH);
								  }
								  
							  }else{
								  $arr['message'] = At::lang('Error create user auth for user from '.UserAuth::FACEBOOK_AUTH);
							  }
							
						}else{
							//not found user exist, begin create new user
								$password = User::createRandomUsername(6);
							//	$email_profiles = explode('@',$email);
								$username = User::checkUsername($username);
								
								$model = new User;
								$model->name = $name;
								$model->username = $username;
								$model->email = $email;								
								$model->gender = strtolower($gender);
								$model->password = $password;
								$model->block = 0;
								$model->usertype = 0;
								$model->avatar = '';							
								$model->first_name = $first_name;
								$model->last_name = $last_name;
								if($model->save()){
									
									$userauth = new UserAuth;
									$userauth->userid = $model->id;
									$userauth->email = $email;
									$userauth->provider = UserAuth::FACEBOOK_AUTH;
									$userauth->providerid = $social_id;
									$userauth->access_token = $access_token;
									$userauth->link = $link;
									$userauth->params = CJSON::encode(array('locale'=>$locale));
									if($userauth->save()){
										
										Yii::app()->session->add('current_login',UserAuth::FACEBOOK_AUTH);
										
										if($model->login($email,$password)){
											//login success
											UserLogs::model()->addData(array('userid'=>Yii::app()->user->id,'provider'=>UserAuth::FACEBOOK_AUTH,'act'=>'login','content'=>'User login success: '.UserAuth::FACEBOOK_AUTH));
											Yii::app()->session->add('current_login',null);
											$arr['message'] = At::lang('Login success');
											$arr['error'] = 0;
										}
										
									}
									//begin send email for user auto create account
$subject = At::lang('Welcome to {site_name} – Login account','User',array(
						'{site_name}'=>Yii::app()->name,
					));
$content = At::lang('<div style="border-left:10px solid #FFAD33; padding:10px;">Dear {name},<br /><strong>Congratulations!</strong> Your Account has been successfully created.<br />You have to use login authentication services via {service} account.<br />You can login to your account information below.<br /><strong>Username / Email:</strong> {username} / {email}<br /><strong>Password:</strong> {password}<br /><strong>Login: </strong><a href="{login}">{login}</a><h4>{sitename}</h4><br />Web Site for information <a href="{site_link}">{site_link}</a></div>','User',array(
						'{name}'=>$model->name,
						'{service}'=>UserAuth::FACEBOOK_AUTH,
						'{username}'=>$username,
						'{email}'=>$email,
						'{password}'=>$password,
						'{login}'=>Yii::app()->createAbsoluteUrl('user/login'),
						'{sitename}'=>Yii::app()->name,
						'{site_link}'=>Yii::app()->getBaseUrl(true)
					));
Yii::import('ext.phpmailer.JPhpMailer');
$mail=new JPhpMailer;
$mail->Subject=$subject;
$mail->MsgHTML($content);
$mail->AddAddress($model->email,$model->name);
if($mail->Send()){
	Yii::app()->user->setFlash('success',At::lang('Successful send email to user','User'));
}else{
	Yii::app()->user->setFlash('error',At::lang('Error send email register','User'));
}
									//end send email
								}
							//end create user and userauth
						}
						
					}
					
				}
			}else{
				//error session id
				$arr['message'] = "Lỗi phiên làm việc không trùng khớp.\n\r Vui lòng thực hiện lại quá trình đăng nhập.";
			}
		
		}
		
		echo CJSON::encode($arr);
		Yii::app()->end();
	}
	
	//send user for got password
	public function actionForgotpassword()
	{
		$this->pageTitle= At::lang('Recover password','User');
		
		if (Yii::app()->user->id) {
			  $this->redirect(Yii::app()->homeUrl);
		  } else {
			  $form = new UserRecoveryForm;
			  if(isset($_POST['UserRecoveryForm'])) {
					$form->attributes=$_POST['UserRecoveryForm'];
					if($form->validate()) {
						$user = User::model()->findbyPk($form->id);
						if(empty($user->activation)){
							$user->activation = User::hashMd5($user->username.time());
							$user->save();
						}
UserLogs::model()->addData(array('userid'=>$user->id,'provider'=>'none','act'=>'Forgotpassword','content'=>'Required for reset password, send to email.'));
					$recovery_url = $this->createAbsoluteUrl('user/recoverypass',array("k" => $user->activation, "ecode" => base64_encode($user->email),'t'=>time()));
$subject = At::lang('Forgot password','User').' - '.Yii::app()->name;
$content = At::lang('<div style="border-left:10px solid #039957;background: #FAFAFA;padding:10px;">Dear {name},<br />You’ve requested a new password. Please click the link below to get a new password:<br /><strong>Email:</strong>{email}<br /><strong>Link: </strong><a href="{link}">{link}</a><h4>{sitename}</h4><br />Web Site for information <a href="{site_link}">{site_link}</a></div>','User',array(
						'{name}'=>$user->name,
						'{email}'=>$user->email,
						'{link}'=>$recovery_url,
						'{sitename}'=>Yii::app()->name,
						'{site_link}'=>Yii::app()->getBaseUrl(true)
));
Yii::import('ext.phpmailer.JPhpMailer');
$mail=new JPhpMailer;
$mail->Subject=$subject;
$mail->MsgHTML($content);
$mail->AddAddress($user->email,$user->name);
if($mail->Send()){
	Yii::app()->user->setFlash('success',At::lang('Successful send email to user','User'));
	Yii::app()->user->setFlash('recoveryMessage',At::lang("Please check your email. An instructions was sent to your email address.",'User'));
}else{
	Yii::app()->user->setFlash('error',At::lang('Error send email reset password','User'));
	Yii::app()->user->setFlash('recoveryMessage',At::lang('Error send mail.'));
}
					}
			  }
			  
			  
			  $this->render('recovery',array('form'=>$form));
		  }
	}
	
	//set new pass for user
	public function actionRecoverypass()
	{
		$this->pageTitle= At::lang('Change Password','User');
		
		if (Yii::app()->user->id) {
			  $this->redirect(Yii::app()->homeUrl);
		  } else {
			  
				$active_key = Yii::app()->request->getQuery('k');
				$e = Yii::app()->request->getQuery('ecode');
				$t_send = Yii::app()->request->getQuery('t');
				if(empty($active_key) || empty($e)){
					Yii::app()->user->setFlash('error',At::lang('Incorrect recovery link.','User'));
					$this->redirect(Yii::app()->homeUrl);
				}else{
					$email = base64_decode($e);
					$find = User::model()->findByAttributes(array('email'=>$email));
					if($find && $find->activation == $active_key){
						$form2 = new UserChangePassword;
						if(isset($_POST['UserChangePassword'])) {
							$form2->attributes=$_POST['UserChangePassword'];
							if($form2->validate()) {
								$find->password = User::hashPassword($form2->password);
								$find->activation = User::hashMd5($form2->password);
								$find->lastresettime = date('Y-m-d H:i:s');
								$find->resetcount = $find->resetcount + 1;
								if($find->save()){
UserLogs::model()->addData(array('userid'=>$find->id,'provider'=>'none','act'=>'changepassword','content'=>'Change password with link activation ok.'));									
									Yii::app()->user->setFlash('success',At::lang('New password is saved.','User'));
								}else{
									Yii::app()->user->setFlash('error',At::lang('Error!. Update new password. Please try again.','User'));
								}
								
								$this->redirect(Yii::app()->homeUrl);
							}
						}
						$this->render('changepassword',array('form'=>$form2));
					} else {
		    			Yii::app()->user->setFlash('error',At::lang('Incorrect recovery link.','User'));
						$this->redirect(Yii::app()->homeUrl);
		    		}
				}
		  }
	//	  
	}
	
	//My profile
	public function actionProfile()
	{
		$this->pageTitle= At::lang('My Profile','User');
		
		if (Yii::app()->user->isGuest) {
			  $this->redirect(Yii::app()->homeUrl);
		 }
		$model = User::model()->findByPk(Yii::app()->user->id);
		if(!$model)
			$this->redirect(Yii::app()->homeUrl);
			 
		 $this->render('profile',array('model'=>$model));
	}
	
	//user change password
	public function actionChangepassword()
	{
		$this->pageTitle= At::lang('Change new password','User');
		
		if (Yii::app()->user->isGuest) {
			  $this->redirect(Yii::app()->homeUrl);
		 }
		 
		$model = User::model()->findByPk(Yii::app()->user->id);
		$form2 = new UserChangePassword;
		if(isset($_POST['UserChangePassword'])) {
			$form2->attributes=$_POST['UserChangePassword'];
			if($form2->validate()) {
				$model->password = User::hashPassword($form2->password);
				$model->activation = User::hashMd5($form2->password);
				$model->lastresettime = date('Y-m-d H:i:s');
				$model->resetcount = $model->resetcount + 1;
				if($model->save()){
UserLogs::model()->addData(array('userid'=>$model->id,'provider'=>'none','act'=>'changepassword','content'=>'Change password ok.'));
					Yii::app()->user->setFlash('success',At::lang('New password is saved.','User'));
				}else{
					Yii::app()->user->setFlash('error',At::lang('Error!. Update new password. Please try again.','User'));
				}
				
				$this->redirect(array('user/profile'));
			}
		}
		$this->render('changepassword',array('form'=>$form2));
	}
	
	//login from facebook
	public function actionFacebookauth()
	{
		$this->layout = 'component';
		$this->pageTitle = 'Facebook Auth';
		$arr = array();
		$arr['error'] = 1;
		$arr['returnurl'] = Yii::app()->user->returnUrl;
		$arr['message'] = At::lang('Login Facebook','User');
		
		$params = At::param();
		$atauth_provider = $params['atauth'];
		Yii::import('application.libthird.auth.facebook.*');
		require 'autoload.php';
		
		FacebookSession::setDefaultApplication($atauth_provider['facebook']['client_id'],$atauth_provider['facebook']['client_secret']);
	 	$helper = new FacebookRedirectLoginHelper(At::url('user/facebookauth') );
		
		try {
		  $session = $helper->getSessionFromRedirect();
		} catch( FacebookRequestException $ex ) {
			
		  // When Facebook returns an error
		} catch( Exception $ex ) {
			
		  // When validation fails or other local issues
		}
		
		// see if we have a session
		if ( isset( $session ) ) {
		  // graph api request for user data
		  $request = new FacebookRequest( $session, 'GET', '/me?fields=id,name,email,first_name,last_name,gender,link,locale' );
		  $response = $request->execute();
		  $graphObject = $response->getGraphObject();
		  
 
		  $fbid = $graphObject->getProperty('id');              // To Get Facebook ID
		//  $fdob = $graphObject->getProperty('birthday');              // To Get Facebook birthday
		  $fbfullname = $graphObject->getProperty('name'); // To Get Facebook full name
		  $username =  Helper::alias($fbfullname);
		  $first_name = $graphObject->getProperty('first_name'); // To Get Facebook first name
		  $last_name = $graphObject->getProperty('last_name'); // To Get Facebook last name
		  $gender = $graphObject->getProperty('gender'); // To Get Facebook Gender
		  $link = $graphObject->getProperty('link');
		  $location = ''; //$graphObject->getProperty('location');
		  $location_id = ''; //$location->getProperty('id');
		  $location_name = ''; //$location->getProperty('name');
		  $locale = $graphObject->getProperty('locale'); 
		  $email = $graphObject->getProperty('email');    // To Get Facebook email ID
		  $url_logout = $helper->getLogoutUrl($session,At::root());
		  if(empty($email)){
			  //error provider email
			   $arr['message'] = At::lang('You must provider email to login.','User');
			  
		  }else{
			  $email = strtolower($email);
			  //not found old user login
			 // $user=User::model()->find('LOWER(email)=? AND ',array($email));
			 	 $user=User::model()->find('LOWER(email)=:email AND provider =:provider',array(':email'=>$email,':provider'=>User::FACEBOOK_AUTH));
				 if($user){
					 //find user
					  Yii::app()->session->add('current_login',User::FACEBOOK_AUTH);
					  if($user->login($email,$fbid)){
						   $arr['error'] = 0;
						   $arr['message'] = At::lang('Login Success!.','User');
					   }
					 
				 }else{
					 //not found user
					 //not found user exist, begin create new user
						  $password = User::createRandomUsername(6);
					  //	$email_profiles = explode('@',$email);
						  $username = User::checkUsername($username);
						  
						  $model = new User;
						  $model->name = $fbfullname;
						  $model->username = $username;
						  $model->email = $email;								
						  $model->gender = strtolower($gender);
						  $model->password = $password;
						  $model->block = 0;
						  $model->usertype = 0;
						  $model->avatar = 'https://graph.facebook.com/'.$fbid.'/picture?type=normal';							
						  $model->first_name = $first_name;
						  $model->last_name = $last_name;
						  $model->provider = User::FACEBOOK_AUTH;
						  $model->provider_link = $link;
						  $model->provider_id = $fbid;
						  $model->locale = $locale;
						  if($model->save()){
							   Yii::app()->session->add('current_login',User::FACEBOOK_AUTH);
							   if($model->login($email,$password)){
								   $arr['error'] = 0;
								   $arr['message'] = At::lang('Login Success!.','User');
							   }
						  }else{
							 $arr['message'] = At::lang('Error add User.','User'); 
						  }
					 
					 
				 }
				 //end create user
			  
		  }
		  
		  $js ='<script>';
		  if($arr['error']==1){
		  	$js .='alert('.$arr['message'].');';
		  }else{
			  $js .='window.opener.location="'.$arr['returnurl'].'";';
		  }
		  $js .='window.close();';
		  $js .='</script>';
		  
		  echo $js;
		  
		}else{
			
			//	$scope = array('email,public_profile,user_location,user_birthday');
			
			$loginUrl = $helper->getLoginUrl(array('scope' => 'email,public_profile'));
		//	header("Location: ".$loginUrl);
			$this->redirect($loginUrl.'&display=popup');
		}
		
	}
	
	//google login
	public function actionGoogleauth()
	{
		$this->layout = 'component';
		$this->pageTitle = 'Google Plus Auth';
		$arr = array();
		$arr['error'] = 1;
		$arr['returnurl'] = Yii::app()->user->returnUrl;
		$arr['message'] = At::lang('Login Google Plus','User');
		
		$params = At::param();
		$atauth_provider = $params['atauth'];
		
		// Store values in variables from project created in Google Developer Console
		$client_id = $atauth_provider['google_oauth']['client_id'];
		$client_secret = $atauth_provider['google_oauth']['client_secret'];
		$simple_api_key = $atauth_provider['google_oauth']['api_key'];
		$redirect_uri = At::url('user/googleauth');
		
		$libPath =  Yii::app()->getBasePath(true);
spl_autoload_unregister(array('YiiBase','autoload'));
require_once $libPath.'/libthird/auth/google-api-php-client/src/Google/autoload.php';
spl_autoload_register(array('YiiBase','autoload'));
		// Create Client Request to access Google API
		$client = new Google_Client();
		$client->setApplicationName("Google Plus Login");
		$client->setAccessType('offline');
		//$client->setApprovalPrompt('auto');
		//$client->setRequestVisibleActions('http://schema.org/AddAction');
		//$client->setIncludeGrantedScopes(true);
		
		$client->setClientId($client_id);
		$client->setClientSecret($client_secret);
		$client->setRedirectUri($redirect_uri);
		$client->setDeveloperKey($simple_api_key);
		
		$client->addScope("https://www.googleapis.com/auth/plus.login");
		$client->addScope("https://www.googleapis.com/auth/userinfo.email");
		// Send Client Request
		$objOAuthService = new Google_Service_Oauth2($client);
				
				// Add Access Token to Session
		if (isset($_GET['code'])) {
			$client->authenticate($_GET['code']);
			$_SESSION['access_token'] = $client->getAccessToken();
			header('Location: ' . filter_var($redirect_uri, FILTER_SANITIZE_URL));
		}
		
		// Set Access Token to make Request
		if (isset($_SESSION['access_token']) && $_SESSION['access_token']) {
			$client->setAccessToken($_SESSION['access_token']);
		}
		
		// Get User Data from Google and store them in $data
		if ($client->getAccessToken()) {
			$userData = $objOAuthService->userinfo->get();
		//	$data['userData'] = $userData;
			$_SESSION['access_token']  = $client->getAccessToken();
			
			$email = $userData['email'];
			$name = $userData['name'];
			$familyName = $userData['familyName'];
			$givenName = $userData['givenName'];
			$gender = $userData['gender'];
			$plus_id = $userData['id'];
			$link = $userData['link'];
			$locale = $userData['locale'];
			$picture = $userData['picture'];
			$access_token  = $plus_id ;
			
			if(empty($email)){
				 $arr['message'] = At::lang('You must provider email to login.','User');
			}else{
				 $email = strtolower($email);
			  //not found old user login
			 	 $user=User::model()->find('LOWER(email)=:email AND provider =:provider',array(':email'=>$email,':provider'=>User::GOOGLE_AUTH));
				 if($user){
					 //find user
					  Yii::app()->session->add('current_login',User::GOOGLE_AUTH);
					  if($user->login($email,$plus_id)){
						   $arr['error'] = 0;
						   $arr['message'] = At::lang('Login Success!.','User');
					   }
					 
				 }else{
					 //not found user
					 //not found user exist, begin create new user
						  $password = User::createRandomUsername(6);
					  	$email_profiles = explode('@',$email);
						  $username = User::checkUsername($email_profiles[0]);
						  
						  $model = new User;
						  $model->name = $name;
						  $model->username = $username;
						  $model->email = $email;								
						  $model->gender = strtolower($gender);
						  $model->password = $password;
						  $model->block = 0;
						  $model->usertype = 0;
						  $model->avatar = $picture;							
						  $model->first_name = $givenName;
						  $model->last_name = $familyName;
						  $model->provider = User::GOOGLE_AUTH;
						  $model->provider_link = $link;
						  $model->provider_id = $plus_id;
						  $model->locale = $locale;
						  if($model->save()){
							   Yii::app()->session->add('current_login',User::GOOGLE_AUTH);
							   if($model->login($email,$password)){
								   $arr['error'] = 0;
								   $arr['message'] = At::lang('Login Success!.','User');
							   }
						  }else{
							 $arr['message'] = At::lang('Error add User.','User'); 
						  }
					 
					 
				 }
				 //end create user
			}
			
			  $js ='<script>';
		  if($arr['error']==1){
		  	$js .='alert('.$arr['message'].');';
		  }else{
			  $js .='window.opener.location="'.$arr['returnurl'].'";';
		  }
		  $js .='window.close();';
		  $js .='</script>';
		  
		  echo $js;
			
		} else {
			$authUrl = $client->createAuthUrl();
		//	$data['authUrl'] = $authUrl;
			//header("Location: ".$authUrl);
			$this->redirect($authUrl);
		}
		
	}
}