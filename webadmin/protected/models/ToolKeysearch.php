<?php

/**
 * This is the model class for table "{{tool_keysearch}}".
 *
 * The followings are the available columns in table '{{tool_keysearch}}':
 * @property integer $id
 * @property string $keyword
 * @property integer $mobile
 * @property integer $tablet
 * @property string $browser
 * @property string $ip
 * @property string $created
 */
class ToolKeysearch extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return '{{tool_keysearch}}';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('keyword, mobile, tablet, browser, ip, created', 'required'),
			array('mobile, tablet', 'numerical', 'integerOnly'=>true),
			array('keyword', 'length', 'max'=>255),
			array('browser, ip', 'length', 'max'=>128),
			array('created', 'length', 'max'=>20),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, keyword, mobile, tablet, browser, ip, created', 'safe', 'on'=>'search'),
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
			'id' => At::lang('ID','ToolKeysearch'),
			'keyword' => At::lang('Keyword','ToolKeysearch'),
			'mobile' => At::lang('Mobile','ToolKeysearch'),
			'tablet' => At::lang('Tablet','ToolKeysearch'),
			'browser' => At::lang('Browser','ToolKeysearch'),
			'ip' => At::lang('Ip','ToolKeysearch'),
			'created' => At::lang('Created','ToolKeysearch'),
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
		$criteria->compare('keyword',$this->keyword,true);
		$criteria->compare('mobile',$this->mobile);
		$criteria->compare('tablet',$this->tablet);
		$criteria->compare('browser',$this->browser,true);
		$criteria->compare('ip',$this->ip,true);
		$criteria->compare('created',$this->created,true);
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
	 * @return ToolKeysearch the static model class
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

		$models = ToolKeysearch::model()->findAll();
		$options = array();
		foreach($models as $model)
		{
        	$options[$model->id] = $model->title;
		}
		
		return $options;
	}
    
     */
}
