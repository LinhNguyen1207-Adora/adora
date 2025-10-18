<?php
/**
 * UserIdentity represents the data needed to identity a user.
 * It contains the authentication method that checks if the provided
 * data can identity the user.
 */
class UserIdentity extends CUserIdentity
{
	private $_id;
	/**
	 * Authenticates a user.
	 * @return boolean whether authentication succeeds.
	 */
	public function authenticate()
	{
		if (strpos($this->username,"@")) {
			$user=User::model()->find('LOWER(email)=?',array(strtolower($this->username)));
		}else{
			$user=User::model()->find('LOWER(phone)=?',array(strtolower($this->username)));
		}
		if($user===null)
			$this->errorCode=self::ERROR_USERNAME_INVALID;
		else if(!$user->validatePassword($this->password)){
			$this->errorCode=self::ERROR_PASSWORD_INVALID;
		}
		else
		{
			$now = date('Y-m-d H:i:s');
			$this->_id=$user->id;
			$this->username=$user->name;
			if($user->currentvisitdate == '0000-00-00 00:00:00'){
				$user->currentvisitdate = $user->lastvisitdate = $now;
			}else{
				$user->lastvisitdate = $user->currentvisitdate;
				$user->currentvisitdate = $now;
			}
			$user->save();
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
}