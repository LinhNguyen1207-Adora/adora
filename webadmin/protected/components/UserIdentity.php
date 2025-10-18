<?php

/**
 * UserIdentity represents the data needed to identity a user.
 * It contains the authentication method that checks if the provided
 * data can identity the user.
 */
class UserIdentity extends CUserIdentity
{
	private $_id;
	private $_name;
	const ERROR_EMAIL_INVALID=3;
	const ERROR_PHONE_INVALID=6;
	const ERROR_STATUS_NOTACTIV=4;
	const ERROR_STATUS_BAN=5;
	const ERROR_USER_BLOCK=7;

	/**
	 * Authenticates a user.
	 * @return boolean whether authentication succeeds.
	 */
	public function authenticate()
	{
		$user = null;
		if (strpos($this->username,"@")) {
			$user=User::model()->findByAttributes(array('email'=>$this->username,'usertype'=>1));
		}else{
			$user=User::model()->findByAttributes(array('username'=>$this->username,'usertype'=>1));
		}
		if($user===null){
			if (strpos($this->username,"@")) {
				$this->errorCode=self::ERROR_EMAIL_INVALID;
			}else{
				$this->errorCode=self::ERROR_USERNAME_INVALID;
			}
		}else if(!$user->validatePassword($this->password))
			$this->errorCode=self::ERROR_PASSWORD_INVALID;
		else if($user->block==1)
			$this->errorCode=self::ERROR_USER_BLOCK;
		else{
			$this->_id=$user->id;
			$this->_name=$user->name;
			
			$this->errorCode=self::ERROR_NONE;
		}
		return $this->errorCode==self::ERROR_NONE;
	}

	/**
	 * @return integer the ID of the user record
	 */
	public function getId()
	{
		return $this->_id;
	}
	
	//return name of usser
	public function getName()
	{
		return $this->_name;
	}
	
}