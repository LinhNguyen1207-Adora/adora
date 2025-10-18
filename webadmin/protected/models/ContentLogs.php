<?php

/**
 * This is the model class for table "{{content_logs}}".
 *
 * The followings are the available columns in table '{{content_logs}}':
 * @property integer $id
 * @property integer $contentid
 * @property string $content_old
 * @property string $content_new
 * @property string $create_time
 * @property integer $modified_by
 * @property string $ip
 * @property string $browser
 */
class ContentLogs extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return '{{content_logs}}';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('contentid', 'required'),
			array('contentid, modified_by', 'numerical', 'integerOnly'=>true),
			array('ip', 'length', 'max'=>46),
			array('browser', 'length', 'max'=>255),
			array('content_old, content_new, create_time, modified_by, ip, browser,content_diff','safe'),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, contentid, content_old, content_new, create_time, modified_by, ip, browser', 'safe', 'on'=>'search'),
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
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return ContentLogs the static model class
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
				$this->modified_by = Yii::app()->user->id;
			}
			return true;
		}
		else
			return false;
	}
	
	//add data 
	public function addData($data = array())
	{
		if(count($data) == 0 || !isset($data['contentid']))
			return 0;
		if(!isset($data['ip'])){
			$data['ip'] = Yii::app()->request->userHostAddress;
		}
		if(!isset($data['browser'])){
			$data['browser'] = Yii::app()->request->userAgent;
		}
		
		$log = new ContentLogs;
		
		
		foreach($data as $key=>$value)
		{
			$log->$key = $value;
		}
		
		return $log->save();
	}
   
}
