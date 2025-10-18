<?php

/**
 * This is the model class for table "{{shop_tier_variation}}".
 *
 * The followings are the available columns in table '{{shop_tier_variation}}':
 * @property integer $id
 * @property integer $product_id
 * @property integer $gtype
 * @property string $title
 * @property string $name
 * @property string $image
 * @property integer $ordering
 */
class ShopTierVariation extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return '{{shop_tier_variation}}';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('product_id, gtype, title, name, image, ordering', 'required'),
			array('product_id, gtype, ordering', 'numerical', 'integerOnly'=>true),
			array('title', 'length', 'max'=>14),
			array('name', 'length', 'max'=>20),
			array('image', 'length', 'max'=>128),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, product_id, gtype, title, name, image, ordering', 'safe', 'on'=>'search'),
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
			'id' => At::lang('ID','ShopTierVariation'),
			'product_id' => At::lang('Product','ShopTierVariation'),
			'gtype' => At::lang('Gtype','ShopTierVariation'),
			'title' => At::lang('Title','ShopTierVariation'),
			'name' => At::lang('Name','ShopTierVariation'),
			'image' => At::lang('Image','ShopTierVariation'),
			'ordering' => At::lang('Ordering','ShopTierVariation'),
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
		$criteria->compare('product_id',$this->product_id);
		$criteria->compare('gtype',$this->gtype);
		$criteria->compare('title',$this->title,true);
		$criteria->compare('name',$this->name,true);
		$criteria->compare('image',$this->image,true);
		$criteria->compare('ordering',$this->ordering);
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
	 * @return ShopTierVariation the static model class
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
    
   
    
    //options
	public static function getOptions($id)
	{

		$tiers = ShopTierVariation::model()->findAll(array('condition'=>'product_id = '.$id,'order'=>'ordering ASC'));
		$tier_variation = array();
		foreach($tiers as $t)
		{
			$tier_variation[$t->gtype]['name'] = $t->title;
			$tier_variation[$t->gtype]['option'][$t->name] = $t->name;
			$tier_variation[$t->gtype]['images'][$t->name] = $t->image;
		}
		
		return $tier_variation;
	}
    
    
}
