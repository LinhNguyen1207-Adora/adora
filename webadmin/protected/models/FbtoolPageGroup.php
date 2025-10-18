<?php

/**
 * This is the model class for table "{{fbtool_page_group}}".
 *
 * The followings are the available columns in table '{{fbtool_page_group}}':
 * @property integer $id
 * @property integer $acc_id
 * @property integer $catid
 * @property string $title
 * @property string $link
 * @property string $page_id
 * @property integer $state
 * @property string $keyword
 * @property string $access_token
 * @property string $timepost
 */
class FbtoolPageGroup extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return '{{fbtool_page_group}}';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('acc_id, title, page_id', 'required'),
			array('acc_id, catid, state', 'numerical', 'integerOnly'=>true),
			array('title, link', 'length', 'max'=>255),
			array('page_id', 'length', 'max'=>128),
			array('timepost', 'length', 'max'=>20),
			array('catid, title, link, page_id, state, keyword, access_token, timepost','safe'),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, acc_id, catid, title, link, page_id, state, keyword, access_token, timepost', 'safe', 'on'=>'search'),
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
			'id' => At::lang('ID','FbtoolPageGroup'),
			'acc_id' => At::lang('Acc','FbtoolPageGroup'),
			'catid' => At::lang('Catid','FbtoolPageGroup'),
			'title' => At::lang('Title','FbtoolPageGroup'),
			'link' => At::lang('Link','FbtoolPageGroup'),
			'page_id' => At::lang('Page','FbtoolPageGroup'),
			'state' => At::lang('State','FbtoolPageGroup'),
			'keyword' => At::lang('Keyword','FbtoolPageGroup'),
			'access_token' => At::lang('Access Token','FbtoolPageGroup'),
			'timepost' => At::lang('Timepost','FbtoolPageGroup'),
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
		$criteria->compare('page_id',$this->page_id,true);
		$criteria->compare('state',$this->state);
		$criteria->compare('keyword',$this->keyword,true);
		$criteria->compare('access_token',$this->access_token,true);
		$criteria->compare('timepost',$this->timepost,true);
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
	 * @return FbtoolPageGroup the static model class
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
    
    /* 
    
    //options
	public static function getOptions()
	{

		$models = FbtoolPageGroup::model()->findAll();
		$options = array();
		foreach($models as $model)
		{
        	$options[$model->id] = $model->title;
		}
		
		return $options;
	}
    
     */
	 
	 public static function Category($code=NULL)

	{

		$ar =  array(0=>'Trang Fanpage',1=>'Nhóm Group');

		if(isset($code))

		return isset($ar[$code])?$ar[$code]:false;

		else

		return $ar;

	}

}
