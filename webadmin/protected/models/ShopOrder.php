<?php
/**
 * This is the model class for table "{{shop_order}}".
 *
 * The followings are the available columns in table '{{shop_order}}':
 * @property integer $id
 * @property string $title
 * @property string $fullname
 * @property string $email
 * @property string $phone
 * @property integer $province
 * @property integer $district
 * @property integer $ward
 * @property string $address
 * @property string $addresstype
 * @property integer $state
 * @property integer $status
 * @property string $content
 * @property string $note
 * @property integer $user_id
 * @property integer $method_id
 * @property string $delivery
 * @property string $received
 * @property integer $shipping_id
 * @property integer $shipping_price
 * @property integer $total_qty
 * @property integer $total_price
 * @property string $currency
 * @property string $created
 * @property integer $created_by
 * @property string $modified
 * @property integer $modified_by
 */
class ShopOrder extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return '{{shop_order}}';
	}
	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('title', 'required'),
			array('province, district, ward, state, status, user_id, method_id, shipping_id, shipping_price, total_qty, total_price, created_by, modified_by', 'numerical', 'integerOnly'=>true),
			array('title', 'length', 'max'=>255),
			array('fullname, email, addresstype', 'length', 'max'=>100),
			array('phone, currency', 'length', 'max'=>50),
			array('address', 'length', 'max'=>300),
			array('address_num','safe'),
			array('fullname, email, phone, province, district, ward, address, addresstype, state, status, content, note, user_id, method_id, shipping_id, shipping_price, total_qty, total_price, created, created_by, modified, modified_by, delivery, received', 'safe'),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, title, fullname, email, phone, province, district, ward, address, addresstype, state, status, content, note, user_id, method_id, delivery, received, shipping_id, shipping_price, total_qty, total_price, currency, created, created_by, modified, modified_by', 'safe', 'on'=>'search'),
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
	public function behaviors() {
       return array(
           'ERememberFiltersBehavior' => array(
               'class' => 'application.components.ERememberFiltersBehavior',
               'defaults'=>array(),           /* optional line */
               'defaultStickOnClear'=>false   /* optional line */
           ),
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
			'title' => 'Đơn hàng',
			'fullname' => 'Họ tên',
			'email' => 'Email',
			'phone' => 'Điện thoại',
			'province' => 'Tỉnh / Thành phố',
			'district' => 'Quận / Huyện',
			'ward' => 'Phường / Xã',
			'address_num'=>'Số nhà',
			'address' => 'Tên đường',
			'addresstype' => 'Thuộc địa chỉ',
			'state' => 'Trạng thái',
			'status' => 'Tình trạng',
			'content' => 'Nội dung',
			'note' => 'Ghi chú',
			'user_id' => 'User',
			'method_id' => 'Thanh toán',
			'delivery' => 'Delivery',
			'received' => 'Received',
			'shipping_id' => 'Shipping',
			'shipping_price' => 'Phí vận chuyển',
			'total_qty' => 'Tổng sản phẩm',
			'total_price' => 'Tổng giá + phí vận chuyển',
			'currency' => 'Currency',
			'created' => 'Ngày',
			'created_by' => 'Created By',
			'modified' => 'Modified',
			'modified_by' => 'Duyệt bởi',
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
		$criteria->compare('fullname',$this->fullname,true);
		$criteria->compare('email',$this->email,true);
		$criteria->compare('phone',$this->phone,true);
		$criteria->compare('province',$this->province);
		$criteria->compare('district',$this->district);
		$criteria->compare('ward',$this->ward);
		$criteria->compare('address',$this->address,true);
		$criteria->compare('addresstype',$this->addresstype,true);
		$criteria->compare('state',$this->state);
		$criteria->compare('status',$this->status);
		$criteria->compare('content',$this->content,true);
		$criteria->compare('note',$this->note,true);
		$criteria->compare('user_id',$this->user_id);
		$criteria->compare('method_id',$this->method_id);
		$criteria->compare('delivery',$this->delivery,true);
		$criteria->compare('received',$this->received,true);
		$criteria->compare('shipping_id',$this->shipping_id);
		$criteria->compare('shipping_price',$this->shipping_price);
		$criteria->compare('total_qty',$this->total_qty);
		$criteria->compare('total_price',$this->total_price);
		$criteria->compare('currency',$this->currency,true);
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
	 * @return ShopOrder the static model class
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
			if(empty($this->shipping_price))
				$this->shipping_price = 0;
			else
				$this->shipping_price = Helper::getNumberInString($this->shipping_price);
			return true;
		}
		else
			return false;
	}
    
    
    /* 
    
    //options
	public static function getOptions()
	{
		$models = ShopOrder::model()->findAll();
		$options = array();
		foreach($models as $model)
		{
        	$options[$model->id] = $model->title;
		}
		
		return $options;
	}
    
     */
}
