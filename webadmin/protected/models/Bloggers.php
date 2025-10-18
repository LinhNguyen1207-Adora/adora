<?php

/**
 * This is the model class for table "{{bloggers}}".
 *
 * The followings are the available columns in table '{{bloggers}}':
 * @property integer $id
 * @property integer $acc_id
 * @property integer $catid
 * @property string $title
 * @property string $link
 * @property string $email
 * @property integer $state
 * @property string $keyword
 * @property string $backlink
 * @property string $timepost
 */
class Bloggers extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return '{{bloggers}}';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('title, email', 'required'),
			array('acc_id, catid, state', 'numerical', 'integerOnly'=>true),
			array('title, link, backlink', 'length', 'max'=>255),
			array('email', 'length', 'max'=>128),
			array('timepost', 'length', 'max'=>20),
			array('acc_id, catid, title, link, email, state, keyword, backlink, timepost','safe'),
			array('link', 'unique', 'message' => At::lang("This link already exists.",'User')),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, acc_id, catid, title, link, email, state, keyword, backlink, timepost', 'safe', 'on'=>'search'),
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
			'id' => At::lang('ID','Bloggers'),
			'acc_id' => At::lang('Acc','Bloggers'),
			'catid' => At::lang('Catid','Bloggers'),
			'title' => 'Tên Blogger',
			'link' => 'Link Blogger',
			'email' => 'Email đăng tin',
			'state' => 'Trạng thái',
			'keyword' => At::lang('Keyword','Bloggers'),
			'backlink' => At::lang('Backlink','Bloggers'),
			'timepost' => At::lang('Timepost','Bloggers'),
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
		$criteria->compare('acc_id',$this->acc_id);
		$criteria->compare('catid',$this->catid);
		$criteria->compare('title',$this->title,true);
		$criteria->compare('link',$this->link,true);
		$criteria->compare('email',$this->email,true);
		$criteria->compare('state',$this->state);
		$criteria->compare('keyword',$this->keyword,true);
		$criteria->compare('backlink',$this->backlink,true);
		$criteria->compare('timepost',$this->timepost,true);
		$sort = new CSort;
        $sort->defaultOrder = 'state ASC, timepost DESC';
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
	 * @return Bloggers the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}
    
    /**
	 * This is invoked before the record is saved.
	 * @return boolean whether the record should be saved.
	 */
     
	/*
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
    */
    
	public static function categories($code=NULL)

	{

		$ar = array(0=>'Blog vệ tinh',1=>'Đặc khu kinh tế');

		if(isset($code))

		return isset($ar[$code])?$ar[$code]:false;

		else

		return $ar;

	}
	
   
    
    //options
	public static function getOptions()
	{
		
		$criteria=new CDbCriteria;

		$criteria->compare('state',1);
		$criteria->order = 'state ASC, timepost DESC';
		
		$models = Bloggers::model()->findAll($criteria);
		$options = array();
		foreach($models as $model)
		{
        	$options[$model->id] = $model->title.'( '.$model->link.' )';
		}
		
		return $options;
	}
    
   
}
