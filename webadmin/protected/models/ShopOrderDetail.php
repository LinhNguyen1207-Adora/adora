<?php

/**
 * This is the model class for table "{{shop_order_detail}}".
 *
 * The followings are the available columns in table '{{shop_order_detail}}':
 * @property integer $id
 * @property integer $order_id
 * @property integer $product_id
 * @property string $title
 * @property string $link
 * @property integer $price
 * @property integer $price_market
 * @property integer $qty
 * @property integer $total_price
 * @property string $currency
 * @property string $size
 * @property string $color
 * @property string $image
 * @property string $note
 */
class ShopOrderDetail extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return '{{shop_order_detail}}';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('order_id', 'required'),
			array('order_id, product_id, price, price_market, qty, total_price', 'numerical', 'integerOnly'=>true),
			array('title, link, image', 'length', 'max'=>255),
			array('currency', 'length', 'max'=>10),
			array('product_id, title, link, price, price_market, qty, total_price, currency, size, color, image, note','safe'),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, order_id, product_id, title, link, price, price_market, qty, total_price, currency, size, color, image, note', 'safe', 'on'=>'search'),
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
			'id' => At::lang('ID','ShopOrderDetail'),
			'order_id' => At::lang('Order','ShopOrderDetail'),
			'product_id' => At::lang('Product','ShopOrderDetail'),
			'title' => At::lang('Title','ShopOrderDetail'),
			'link' => At::lang('Link','ShopOrderDetail'),
			'price' => At::lang('Price','ShopOrderDetail'),
			'price_market' => At::lang('Price Market','ShopOrderDetail'),
			'qty' => At::lang('Qty','ShopOrderDetail'),
			'total_price' => At::lang('Total Price','ShopOrderDetail'),
			'currency' => At::lang('Currency','ShopOrderDetail'),
			'size' => At::lang('Size','ShopOrderDetail'),
			'color' => At::lang('Color','ShopOrderDetail'),
			'image' => At::lang('Image','ShopOrderDetail'),
			'note' => At::lang('Note','ShopOrderDetail'),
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
		$criteria->compare('order_id',$this->order_id);
		$criteria->compare('product_id',$this->product_id);
		$criteria->compare('title',$this->title,true);
		$criteria->compare('link',$this->link,true);
		$criteria->compare('price',$this->price);
		$criteria->compare('price_market',$this->price_market);
		$criteria->compare('qty',$this->qty);
		$criteria->compare('total_price',$this->total_price);
		$criteria->compare('currency',$this->currency,true);
		$criteria->compare('size',$this->size,true);
		$criteria->compare('color',$this->color,true);
		$criteria->compare('image',$this->image,true);
		$criteria->compare('note',$this->note,true);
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
	 * @return ShopOrderDetail the static model class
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

		$models = ShopOrderDetail::model()->findAll();
		$options = array();
		foreach($models as $model)
		{
        	$options[$model->id] = $model->title;
		}
		
		return $options;
	}
    
     */
}
