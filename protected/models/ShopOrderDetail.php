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
 * @property string $link_order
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
	public $order_status = 0;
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
			array('order_id, product_id', 'required'),
			array('order_id, product_id, price, price_market, qty, total_price', 'numerical', 'integerOnly'=>true),
			array('title, link, image', 'length', 'max'=>255),
			array('currency', 'length', 'max'=>10),
			array('product_catid, title, link, price, price_market, qty, total_price, currency, size, color, image, note, affid, commission_price, created','safe'),
			array('size, color, image, note','default','value'=>''),
			array('affid, commission_price','default','value'=>0),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, order_id, product_id, title, link, price, price_market, qty, total_price, currency, size, color, image, note', 'safe', 'on'=>'search'),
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
	 * @return array customized attribute labels (name=>label)
	 */
	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'order_id' => 'Order',
			'product_id' => 'Product',
			'title' => 'Title',
			'link' => 'Link',
			'price' => 'Price',
			'price_market' => 'Price Market',
			'qty' => 'Qty',
			'total_price' => 'Total Price',
			'currency' => 'Currency',
			'size' => 'Size',
			'color' => 'Color',
			'image' => 'Image',
			'note' => 'Note',
			'affid'=>'Aff ID',
			'commission_price'=>'Commission Price',
			'created'=>'Created',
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
		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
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
	 * This is invoked after the record is saved.
	 */
	protected function afterSave()
	{
		parent::afterSave();
		//update amount for product
		/* $product = ShopProduct::model()->findByPk($this->product_id);
		if($product && $product->amount > 0){
			$sql = "UPDATE {{shop_products}} SET amount=amount - $this->qty WHERE amount > 0 AND id = $this->product_id ";
			Yii::app()->db->createCommand($sql)->execute();
		} */
		
	}
	
	protected function beforeSave()
	{
		if(parent::beforeSave())
		{
			if($this->isNewRecord)
			{
				$this->created=date('Y-m-d H:i:s');
			//	$this->created_by=Yii::app()->user->id;
			}
			
			return true;
		}
		else
			return false;
	}
   
}
