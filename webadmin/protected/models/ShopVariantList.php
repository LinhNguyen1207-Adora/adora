<?php

/**
 * This is the model class for table "{{shop_variant_list}}".
 *
 * The followings are the available columns in table '{{shop_variant_list}}':
 * @property integer $id
 * @property integer $product_id
 * @property string $name
 * @property string $name_sub
 * @property string $image
 * @property string $price
 * @property integer $stock
 * @property string $sku
 * @property integer $ordering
 */
class ShopVariantList extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return '{{shop_variant_list}}';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('product_id, name, name_sub, image, price, stock, sku, ordering', 'required'),
			array('product_id, stock, ordering', 'numerical', 'integerOnly'=>true),
			array('name, name_sub, price', 'length', 'max'=>20),
			array('image', 'length', 'max'=>128),
			array('sku', 'length', 'max'=>255),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, product_id, name, name_sub, image, price, stock, sku, ordering', 'safe', 'on'=>'search'),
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
			'id' => At::lang('ID','ShopVariantList'),
			'product_id' => At::lang('Product','ShopVariantList'),
			'name' => At::lang('Name','ShopVariantList'),
			'name_sub' => At::lang('Name Sub','ShopVariantList'),
			'image' => At::lang('Image','ShopVariantList'),
			'price' => At::lang('Price','ShopVariantList'),
			'stock' => At::lang('Stock','ShopVariantList'),
			'sku' => At::lang('Sku','ShopVariantList'),
			'ordering' => At::lang('Ordering','ShopVariantList'),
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
		$criteria->compare('name',$this->name,true);
		$criteria->compare('name_sub',$this->name_sub,true);
		$criteria->compare('image',$this->image,true);
		$criteria->compare('price',$this->price,true);
		$criteria->compare('stock',$this->stock);
		$criteria->compare('sku',$this->sku,true);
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
	 * @return ShopVariantList the static model class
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

		$model_list= ShopVariantList::model()->findAll(array('condition'=>'product_id = '.$id,'order'=>'ordering ASC'));
		$variants = array();
		
		foreach($model_list as $l)
		{
			$a = array(
				'id'=>$l->id,
				'name'=>$l->name,
				'name_sub'=>$l->name_sub,
				'image'=>$l->image,
				'price'=>$l->price,
				'stock'=>$l->stock,
				'sku'=>$l->sku,
				'ordering'=>$l->ordering
			);
			$variants[] = $a;
		}
		
		
		return $variants;
	}
    
   
}
