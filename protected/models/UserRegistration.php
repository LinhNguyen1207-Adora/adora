<?php
/**
 * UserRegistration class.
 * UserRegistration is the data structure for keeping
 * user registration form data. It is used by the 'register' action of 'UserController'.
 */
class UserRegistration extends User {
	public $verifyPassword;
	public $verifyCode;
	
	public function rules() {
		$rules = array(
			array('name, phone, password', 'required'),
			array('name','length','max' => 20,'min' => 4),
			array('password', 'length', 'max'=>128, 'min' => 4,'message' => Yii::t("user","Incorrect password (minimal length 4 symbols).")),
		//	array('username', 'match', 'pattern' => '/^[A-Za-z0-9_]+$/u','message'=>At::lang('Username can contain only alphanumeric and characters a-z or _','User')),
		//	array('username', 'unique', 'message' => Yii::t("user","This user's username already exists.")),
			array('email', 'email'),
			array('email', 'unique', 'message' => Yii::t("user","This user's email address already exists.")),
			
			array('phone','numerical'),
			array('phone','length','min'=>10,'max'=>11),
			array('phone', 'unique', 'message' => Yii::t("user","This is phone already exists.")),
			
		//	array('verifyPassword', 'compare', 'compareAttribute'=>'password', 'message' => At::lang("Retype Password is incorrect.",'User')),
			array('phone, gender, params, avatar, provinceid, districtid, wardid, address, addresstype, registerdate, lastvisitdate, lastresettime, usertype', 'safe'),
			
		);
		
		if (isset($_POST['ajax']) && $_POST['ajax']==='user-registration-form') 
			return $rules;
		else 
			array_push($rules,array('verifyCode', 'captcha', 'allowEmpty'=>false));
		return $rules;
	}
	public function attributeLabels()
	{
		return array(
			'id' => At::lang('ID','User'),
			'name' => At::lang('Name','User'),
			'username' => At::lang('Username','User'),
			'email' => At::lang('Email','User'),
			'phone' => At::lang('Phone','User'),
			'gender' => At::lang('Gender','User'),
			'password' => At::lang('Password','User'),
			'registerdate' => At::lang('Registerdate','User'),
			'lastvisitdate' => At::lang('Lastvisitdate','User'),
			'lastresettime' => At::lang('Lastresettime','User'),
			'resetcount' => At::lang('Resetcount','User'),
			'avatar' => At::lang('Avatar','User'),
			'provinceid' => At::lang('Provinceid','User'),
			'districtid' => At::lang('Districtid','User'),
			'wardid' => At::lang('Wardid','User'),
			'address' => At::lang('Address','User'),
			'addresstype' => At::lang('Addresstype','User'),
			'verifyPassword'=>At::lang('VerifyPassword','User'),
			'verifyCode'=>At::lang('VerifyCode','User'),
		);
	}
	
}