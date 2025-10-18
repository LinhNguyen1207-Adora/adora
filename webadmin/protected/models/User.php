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
	/**
	 * @return string the associated database table name
	 */
	const ERROR_EMAIL_INVALID=3;
	const ERROR_PHONE_INVALID=6;
	const ERROR_STATUS_NOTACTIV=4;
	const ERROR_STATUS_BAN=5;
	const ERROR_USER_BLOCK=7;
	
	const GOOGLE_AUTH='google';
	const FACEBOOK_AUTH='facebook';
	const TWITTER_AUTH='twitter';
	const LINKEDIN_AUTH='linkedin';
	const YAHOO_AUTH='yahoo';
	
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
			array('name, username, email, password', 'required'),
			array('block, sendemail, resetcount, provinceid, districtid, wardid', 'numerical', 'integerOnly'=>true),
			array('name, avatar, address', 'length', 'max'=>255),
			array('username', 'length', 'max'=>150),
			array('email, password', 'length', 'max'=>100),
			array('phone, addresstype', 'length', 'max'=>50),
			array('activation', 'length', 'max'=>128),
			array('username','match','pattern'=>'/^[A-Za-z0-9_]+$/u','message'=>At::lang("Username incorrect symbol (A-z0-9)",'User')),
			array('username', 'unique', 'message' => At::lang("This username already exists.",'User')),
			array('password', 'PasswordValidator',
			'minLen' => 6,
			'maxLen' => 128,
			'minLowerCase' => 0,
			'minUpperCase'=>0,
			'minDigits' => 2,
			'maxRepetition' => 3,),
			array('phone, params, avatar, provinceid, districtid, wardid, address, addresstype, registerdate, lastvisitdate, lastresettime, gender, usertype, latlng, location_name, locale, provider, provider_link, provider_id, timezone', 'safe'),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, name, username, email, phone, password, block, sendemail, registerdate, lastvisitdate, activation, params, lastresettime, resetcount, avatar, provinceid, districtid, wardid, address, addresstype', 'safe', 'on'=>'search'),
		);
	}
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
			'id' => 'ID',
			'name' => At::lang('Name','User'),
			'username' => At::lang('Username','User'),
			'email' => At::lang('Email','User'),
			'phone' => At::lang('Phone','User'),
			'gender'=>At::lang('Gender','User'),
			'password' => At::lang('Password','User'),
			'block' => At::lang('Block','User'),
			'usertype' => At::lang('Admin Account','User'),
			'sendemail' => At::lang('Sendemail','User'),
			'registerdate' => At::lang('Registerdate','User'),
			'lastvisitdate' => At::lang('Lastvisitdate','User'),
			'activation' => At::lang('Activation','User'),
			'params' => At::lang('Params','User'),
			'lastresettime' => At::lang('Lastresettime','User'),
			'resetcount' => At::lang('Resetcount','User'),
			'avatar' => At::lang('Avatar','User'),
			'provinceid' => At::lang('Province','User'),
			'districtid' => At::lang('District','User'),
			'wardid' => At::lang('Ward','User'),
			'address' => At::lang('Address','User'),
			'addresstype' => At::lang('Addresstype','User'),
			'provider'=>'Provider',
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
		$criteria->addNotInCondition('username',array('admin'));
		$sort = new CSort;
        $sort->defaultOrder = 'id DESC';
		 $sort->attributes = array(
            'id' => 'id',
			'name' => 'name',
            'email' => 'email',
			'registerdate'=>'registerdate',
        );
		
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
	 * Checks if the given password is correct.
	 * @param string the password to be validated
	 * @return boolean whether the password is valid
	 */
	public function validatePassword($password)
	{
		return CPasswordHelper::verifyPassword($password,$this->password);
	}
	/**
	 * Generates the password hash.
	 * @param string password
	 * @return string hash
	 */
	public function hashPassword($password)
	{
		return CPasswordHelper::hashPassword($password);
	}
	
	/**
	 * Generates the MD5
	 * @param string
	 * @return md5md5
	*/
	public function hashMd5($string)
	{
		return md5(md5($string));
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
				$this->password = $this->hashPassword($this->password);
				$this->registerdate=date('Y-m-d H:i:s');
				$this->activation=$this->hashMd5($this->username);
			}
			else
			{
				if(empty($this->activation)){
					$this->activation=$this->hashMd5($this->username);
				}
			}
			return true;
		}
		else
			return false;
	}
	
	
	//user address type
	public static function getAddressType($code=NULL){
		
		$ar =  array('dynamic_address'=>At::lang('Dynamic address','User'),'home_address'=>At::lang('Home address','User'),'company_address'=>At::lang('Company address','User'));
		if(isset($code))
		return isset($ar[$code])?$ar[$code]:false;
		else
		return $ar;
	}
	
}
