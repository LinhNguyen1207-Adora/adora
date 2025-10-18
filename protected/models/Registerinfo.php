<?php

/**
 * This is the model class for table "{{registerinfos}}".
 *
 * The followings are the available columns in table '{{registerinfos}}':
 * @property integer $id
 * @property string $name
 * @property string $address
 * @property string $phone
 * @property string $email
 * @property string $content
 * @property string $website
 * @property integer $created
 * @property integer $catid
 * @property integer $state
 */
class Registerinfo extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return '{{registerinfos}}';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('name', 'required'),
			array('created, catid, state', 'numerical', 'integerOnly'=>true),
			array('name, email', 'length', 'max'=>128),
			array('address, website', 'length', 'max'=>255),
			array('phone', 'length', 'max'=>50),
			array('address, phone, email, content, website, created, catid, state','safe'),
			array('catid, address, phone, email, content, website, created','default','value'=>''),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, name, address, phone, email, content, website, created, catid, state', 'safe', 'on'=>'search'),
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
			'id' => At::lang('ID','Registerinfo'),
			'name' => At::lang('Name','Registerinfo'),
			'address' => At::lang('Address','Registerinfo'),
			'phone' => At::lang('Phone','Registerinfo'),
			'email' => At::lang('Email','Registerinfo'),
			'content' => At::lang('Content','Registerinfo'),
			'website' => At::lang('Website','Registerinfo'),
			'created' => At::lang('Created','Registerinfo'),
			'catid' => At::lang('Catid','Registerinfo'),
			'state' => At::lang('State','Registerinfo'),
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
		$criteria->compare('address',$this->address,true);
		$criteria->compare('phone',$this->phone,true);
		$criteria->compare('email',$this->email,true);
		$criteria->compare('content',$this->content,true);
		$criteria->compare('website',$this->website,true);
		$criteria->compare('created',$this->created);
		$criteria->compare('catid',$this->catid);
		$criteria->compare('state',$this->state);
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
	 * @return Registerinfo the static model class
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
				$this->created=date('Y-m-d H:i:s');
				
			}
			else
			{

			}
			return true;
		}
		else
			return false;
	}

    
    /* 
    
    //options
	public static function getOptions()
	{

		$models = Registerinfo::model()->findAll();
		$options = array();
		foreach($models as $model)
		{
        	$options[$model->id] = $model->title;
		}
		
		return $options;
	}
    
     */
}
