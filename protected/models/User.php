<?php

/**
 * This is the model class for table "{{users}}".
 *
 * The followings are the available columns in table '{{users}}':
 * @property integer $id
 * @property string $name
 * @property string $username
 * @property string $email
 * @property string $phone
 * @property string $gender
 * @property string $password
 * @property integer $block
 * @property integer $sendemail
 * @property string $registerdate
 * @property string $lastvisitdate
 * @property string $activation
 * @property string $params
 * @property string $lastresettime
 * @property integer $resetcount
 * @property string $avatar
 * @property integer $provinceid
 * @property integer $districtid
 * @property integer $wardid
 * @property string $address
 * @property string $addresstype
 */
class User extends CActiveRecord
{
	const GOOGLE_AUTH='google';
	const FACEBOOK_AUTH='facebook';
	const TWITTER_AUTH='twitter';
	const LINKEDIN_AUTH='linkedin';
	const YAHOO_AUTH='yahoo';
	
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return '{{users}}';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('name, phone, password', 'required'),
			array('block, usertype, sendemail, resetcount, provinceid', 'numerical', 'integerOnly'=>true),
			array('name, avatar, address', 'length', 'max'=>255),
			array('username', 'length', 'max'=>150),
			array('email, password', 'length', 'max'=>100),
			array('phone, addresstype', 'length', 'max'=>50),
			array('gender', 'length', 'max'=>20),
			array('email','email'),
			array('activation', 'length', 'max'=>128),
			array('username, email, gender, first_name, last_name, givename, birthday, params, avatar, provinceid, districtid, wardid, address, addresstype, registerdate, lastvisitdate, lastresettime, currentvisitdate, usertype, latlng, location_name, locale, provider, provider_link, provider_id, timezone', 'safe'),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, name, username, email, phone, gender, password, block, sendemail, registerdate, lastvisitdate, activation, params, lastresettime, resetcount, avatar, provinceid, districtid, wardid, address, addresstype', 'safe', 'on'=>'search'),
		);
	}
    /**
	 * built alias.
	 */
     
	/* public function alias($attribute,$params)
	{
		if($this->alias == null)
		$this->alias=Helper::alias($this->title);
		else
		$this->alias=Helper::alias($this->alias);
	} */

	/**
	 * @return array relational rules.
	 */
	public function relations()
	{
		// NOTE: you may need to adjust the relation name and the related
		// class name for the relations automatically generated below.
		return array(
		);
	}

	/**
	 * @return array customized attribute labels (name=>label)
	 */
	public function attributeLabels()
	{
		return array(
			'id' => At::lang('ID','User'),
			'name' => At::lang('Name','User'),
			'username' => At::lang('Username','User'),
			'email' => At::lang('Email','User'),
			'phone' => At::lang('Phone','User'),
			'gender' => At::lang('Gender','User'),
			'first_name' => At::lang('First name','User'),
			'last_name' => At::lang('Last name','User'),
			'birthday' => At::lang('Birthday','User'),
			'password' => At::lang('Password','User'),
			'block' => At::lang('Block','User'),
			'sendemail' => At::lang('Sendemail','User'),
			'registerdate' => At::lang('Registerdate','User'),
			'lastvisitdate' => At::lang('Lastvisitdate','User'),
			'currentvisitdate' => At::lang('Current Visit','User'),
			'activation' => At::lang('Activation','User'),
			'params' => At::lang('Params','User'),
			'lastresettime' => At::lang('Lastresettime','User'),
			'resetcount' => At::lang('Resetcount','User'),
			'avatar' => At::lang('Avatar','User'),
			'provinceid' => At::lang('Provinceid','User'),
			'districtid' => At::lang('Districtid','User'),
			'wardid' => At::lang('Wardid','User'),
			'address' => At::lang('Address','User'),
			'addresstype' => At::lang('Addresstype','User'),
		);
	}

	/**
	 * Retrieves a list of models based on the current search/filter conditions.
	 *
	 * Typical usecase:
	 * - Initialize the model fields with values from filter form.
	 * - Execute this method to get CActiveDataProvider instance which will filter
	 * models according to data in model fields.
	 * - Pass data provider to CGridView, CListView or any similar widget.
	 *
	 * @return CActiveDataProvider the data provider that can return the models
	 * based on the search/filter conditions.
	 */
	public function search()
	{
		// @todo Please modify the following code to remove attributes that should not be searched.

		$criteria=new CDbCriteria;

		$criteria->compare('id',$this->id);
		$criteria->compare('name',$this->name,true);
		$criteria->compare('username',$this->username,true);
		$criteria->compare('email',$this->email,true);
		$criteria->compare('phone',$this->phone,true);
		$criteria->compare('gender',$this->gender,true);
		$criteria->compare('password',$this->password,true);
		$criteria->compare('block',$this->block);
		$criteria->compare('sendemail',$this->sendemail);
		$criteria->compare('registerdate',$this->registerdate,true);
		$criteria->compare('lastvisitdate',$this->lastvisitdate,true);
		$criteria->compare('activation',$this->activation,true);
		$criteria->compare('params',$this->params,true);
		$criteria->compare('lastresettime',$this->lastresettime,true);
		$criteria->compare('resetcount',$this->resetcount);
		$criteria->compare('avatar',$this->avatar,true);
		$criteria->compare('provinceid',$this->provinceid);
		$criteria->compare('districtid',$this->districtid);
		$criteria->compare('wardid',$this->wardid);
		$criteria->compare('address',$this->address,true);
		$criteria->compare('addresstype',$this->addresstype,true);
		$sort = new CSort;
        $sort->defaultOrder = 'id DESC';
        /* $sort->attributes = array(
            'id' => 'id',
			'state' => 'state',
            'title' => 'title',
        ); */
        

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
            'sort' => $sort,
			'pagination'=>array(
                    'pageSize'=>Yii::app()->user->getState('pageSize',Yii::app()->params['pageSize']),
             ),
		));
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return User the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}
    
    /**
	 * This is invoked before the record is saved.
	 * @return boolean whether the record should be saved.
	 */
     
	
    protected function beforeSave()
	{
		if(parent::beforeSave())
		{
			if($this->isNewRecord)
			{
				$this->registerdate=date('Y-m-d H:i:s');
				//$this->created_by=Yii::app()->user->id;
				$this->activation = User::hashMd5($this->password);
				$this->password = User::hashPassword($this->password);
				$this->usertype = 0;
			}
			else
			{
				//$this->modified=date('Y-m-d H:i:s');
				//$this->modified_by=Yii::app()->user->id;
			}
			return true;
		}
		else
			return false;
	}
    
	/**
	 * Checks if the given password is correct.
	 * @param string the password to be validated
	 * @return boolean whether the password is valid
	 */
	public function validatePassword($password)
	{
		//,UserAuth::GOOGLE_AUTH
		/* $login = Yii::app()->session->get('current_login');
		if(!empty($login)){
			$find=User::model()->find('LOWER(email)=:email AND provider =:provider',array(':email'=>$this->email,':provider'=>$login));
			 Yii::app()->session->add('current_login',null);
			if($find)
				return true;
			else
				return false;
		} */
		
		return CPasswordHelper::verifyPassword($password,$this->password);
	}

	/**
	 * Generates the password hash.
	 * @param string password
	 * @return string hash
	 */
	public static function hashPassword($password)
	{
		return CPasswordHelper::hashPassword($password);
	}
	
	/**
	 * Generates the MD5
	 * @param string
	 * @return md5md5
	*/
	public static function hashMd5($string)
	{
		return md5(md5($string));
	}
	/**
     * Create random username
     * @param type $lenght
     * @return type 
     */
    public static function createRandomUsername($lenght = 10)
    {
        $chars   = "QWERTZUIOPASDFGHJKLYXCVBNMasdfghjklqwertzuiopyxcvbnm1234567890";
        $shuffle = str_split($chars);
        shuffle($shuffle);
        $string  = implode("", $shuffle);
        return substr($string, 0, $lenght);
    }
	
	/**
	* Check username exist & create username if exist
	* @param username
	* @return username
	*/
	public static function checkUsername($username){
		$username = preg_replace("/[^a-zA-Z0-9]/", "", $username);
		$usernames[$username] = $username;
		for($i=1;$i<=99;$i++){
			$t = $username.$i;
			$usernames[$t] = $t;
		}
		$criteria=new CDbCriteria;
		$criteria->addInCondition('username',$usernames);
		$users = User::model()->findAll($criteria);
		foreach($users as $key=>$u){
			unset($usernames[$u->username]);
		}
		return array_shift($usernames);
	}
	
	/**
	 * Logs in the user using the given username and password in the model.
	 * @return boolean whether login is successful
	 */
	public function login($username,$password)
	{
		$identity=new UserIdentity($username,$password);
		$identity->authenticate();
		
		if($identity->errorCode===UserIdentity::ERROR_NONE)
		{
			$duration= 3600*24*30; // 30 days
			Yii::app()->user->login($identity,$duration);
			return true;
		}
		else
			return false;
	}
}
