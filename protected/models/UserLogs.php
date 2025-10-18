<?php

/**
 * This is the model class for table "{{user_logs}}".
 *
 * The followings are the available columns in table '{{user_logs}}':
 * @property integer $id
 * @property integer $userid
 * @property string $ip
 * @property string $browser
 * @property string $platform
 * @property integer $client_id
 * @property string $provider
 * @property string $act
 * @property string $create_time
 * @property string $content
 */
class UserLogs extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return '{{user_logs}}';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('userid', 'required'),
			array('userid, client_id', 'numerical', 'integerOnly'=>true),
			array('ip', 'length', 'max'=>46),
			array('browser, platform', 'length', 'max'=>255),
			array('provider, act', 'length', 'max'=>20),
			array('ip, browser, platform, client_id, provider, act, create_time, content','safe'),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, userid, ip, browser, platform, client_id, provider, act, create_time, content', 'safe', 'on'=>'search'),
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
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return UserLogs the static model class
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
				$this->create_time=date('Y-m-d H:i:s');
			}
			
			return true;
		}
		else
			return false;
	}
	
	//add data 
	public function addData($data = array())
	{
		if(count($data) == 0 || !isset($data['userid']))
			return 0;
		if(!isset($data['ip'])){
			$data['ip'] = Yii::app()->request->userHostAddress;
		}
		if(!isset($data['browser'])){
			$data['browser'] = Yii::app()->request->userAgent;
		}
		if(!isset($data['platform'])){
			$data['platform'] = Yii::app()->browser->getPlatform();
		}
		$data['client_id'] = 0;
		
		$log = new UserLogs;
		
		
		foreach($data as $key=>$value)
		{
			$log->$key = $value;
		}
		
		return $log->save();
	}
    
}
