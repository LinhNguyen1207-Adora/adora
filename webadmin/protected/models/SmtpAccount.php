<?php

/**
 * This is the model class for table "{{smtp_account}}".
 *
 * The followings are the available columns in table '{{smtp_account}}':
 * @property integer $id
 * @property string $title
 * @property string $from_name
 * @property string $from_email
 * @property string $smtp_port
 * @property string $smtp_username
 * @property string $smtp_pass
 * @property string $smtp_host
 * @property integer $catid
 * @property integer $state
 * @property integer $send_count
 * @property string $time_delay
 * @property string $time_send_last
 * @property string $created
 * @property integer $created_by
 * @property string $modified
 * @property integer $modified_by
 */
class SmtpAccount extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return '{{smtp_account}}';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('title, from_name, from_email, smtp_port, smtp_username, smtp_pass, smtp_host', 'required'),
			array('catid, state, send_count, created_by, modified_by', 'numerical', 'integerOnly'=>true),
			array('title, from_name, from_email, smtp_username, smtp_pass, smtp_host', 'length', 'max'=>255),
			array('smtp_port', 'length', 'max'=>128),
			array('time_delay, time_send_last', 'length', 'max'=>20),
			array('replyto','email'),
			array('replyto, replyto_name, smtp_secure, state, send_count, time_delay, time_send_last, created, created_by, modified, modified_by','safe'),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, title, from_name, from_email, smtp_port, smtp_username, smtp_pass, smtp_host, catid, state, send_count, time_delay, time_send_last, created, created_by, modified, modified_by', 'safe', 'on'=>'search'),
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
			'id' => At::lang('ID','SmtpAccount'),
			'title' => At::lang('Title','SmtpAccount'),
			'from_name' => At::lang('From Name','SmtpAccount'),
			'from_email' => At::lang('From Email','SmtpAccount'),
			'smtp_port' => At::lang('Smtp Port','SmtpAccount'),
			'smtp_username' => At::lang('Smtp Username','SmtpAccount'),
			'smtp_pass' => At::lang('Smtp Pass','SmtpAccount'),
			'smtp_host' => At::lang('Smtp Host','SmtpAccount'),
			'catid' => 'Loại TK',
			'state' => At::lang('State','SmtpAccount'),
			'send_count' => At::lang('Send Count','SmtpAccount'),
			'time_delay' => At::lang('Time Delay','SmtpAccount'),
			'time_send_last' => At::lang('Time Send Last','SmtpAccount'),
			'created' => At::lang('Created','SmtpAccount'),
			'created_by' => At::lang('Created By','SmtpAccount'),
			'modified' => At::lang('Modified','SmtpAccount'),
			'modified_by' => At::lang('Modified By','SmtpAccount'),
			'smtp_secure'=>'Smtp Secure',
			'replyto'=>'Reply To',
			'replyto_name'=>'Reply Name',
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
		$criteria->compare('title',$this->title,true);
		$criteria->compare('from_name',$this->from_name,true);
		$criteria->compare('from_email',$this->from_email,true);
		$criteria->compare('smtp_port',$this->smtp_port,true);
		$criteria->compare('smtp_username',$this->smtp_username,true);
		$criteria->compare('smtp_pass',$this->smtp_pass,true);
		$criteria->compare('smtp_host',$this->smtp_host,true);
		$criteria->compare('catid',$this->catid);
		$criteria->compare('state',$this->state);
		$criteria->compare('send_count',$this->send_count);
		$criteria->compare('time_delay',$this->time_delay,true);
		$criteria->compare('time_send_last',$this->time_send_last,true);
		$criteria->compare('created',$this->created,true);
		$criteria->compare('created_by',$this->created_by);
		$criteria->compare('modified',$this->modified,true);
		$criteria->compare('modified_by',$this->modified_by);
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
	 * @return SmtpAccount the static model class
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
				$this->created=$this->modified=date('Y-m-d H:i:s');
				$this->created_by=Yii::app()->user->id;
			}
			else
			{
				$this->modified=date('Y-m-d H:i:s');
				$this->modified_by=Yii::app()->user->id;
			}
			return true;
		}
		else
			return false;
	}
   
    /* grup user */

	public static function GroupType($code=null)
	{

		$ar = array(1=>'Mặc định',2=>'Marketing',3=>'Đăng Tin',4=>'Đặt Mua',0=>'Không xác định');

		if(isset($code))

		return isset($ar[$code])?$ar[$code]:false;

		else

		return $ar;

	}


	public static function getAccount()
	{

		$current_time = $time = time();
		$smtp = SmtpAccount::model()->find(array('condition'=>' state = 1 AND catid = 3 AND time_send_last <= '.$time,'order'=>'time_send_last ASC'));
		return $smtp;
	}
    
    
}
