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
			array('fullname, phone, ', 'required'),
			array('province, district, ward, state, status, user_id, method_id, shipping_id, shipping_price, total_qty, total_price, created_by, modified_by', 'numerical', 'integerOnly'=>true),
			array('title', 'length', 'max'=>255),
			array('fullname, email, addresstype', 'length', 'max'=>100),
			array('phone, currency', 'length', 'max'=>50),
			array('phone','length','min'=>10,'max'=>10),
			array('address', 'length', 'max'=>300),
			array('email','email'),
			array('title, email, province, district, ward, address_num, address, addresstype, state, status, content, note, user_id, method_id, shipping_id, shipping_price, total_qty, total_price, created, created_by, modified, modified_by, delivery, received, affid', 'safe'),
			array('delivery','default','value'=>date('Y-m-d', strtotime(' + 2 days'))),
			array('received, email','default','value'=>''),
			array('user_id, shipping_id, shipping_price, total_qty, total_price, created_by, modified_by, affid','default','value'=>0),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, title, fullname, email, phone, province, district, ward, address, addresstype, state, status, content, note, user_id, method_id, delivery, received, shipping_id, shipping_price, total_qty, total_price, currency, created, created_by, modified, modified_by', 'safe', 'on'=>'search'),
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
			'fullname' => At::lang('Full name','ShopOrder'),
			'email' => 'Email',
			'phone' => At::lang('Tel','ShopOrder'),
			'province' => At::lang('City/ Province','ShopOrder'),
			'district' => At::lang('District','ShopOrder'),
			'ward' => At::lang('Ward','ShopOrder'),
			'address_num'=>'Số nhà',
			'address' => 'Tên đường',
			'addresstype' => At::lang('Address Type','ShopOrder'),
			'state' => 'Trạng thái',
			'status' => 'Status',
			'content' => At::lang('Content','ShopOrder'),
			'note' => At::lang('Note','ShopOrder'),
			'user_id' => 'User',
			'method_id' => 'Method',
			'delivery' => 'Delivery',
			'received' => 'Received',
			'shipping_id' => 'Shipping',
			'shipping_price' => 'Shipping Price',
			'total_qty' => 'Total Qty',
			'total_price' => 'Total Price',
			'currency' => 'Currency',
			'created' => 'Created',
			'created_by' => 'Created By',
			'modified' => 'Modified',
			'modified_by' => 'Modified By',
			'affid'=>'Aff ID',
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
		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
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
	
	protected function beforeSave()
	{
		if(parent::beforeSave())
		{
			if($this->isNewRecord)
			{
				$this->created=$this->modified=date('Y-m-d H:i:s');
			//	$this->created_by=$this->user_id = Yii::app()->user->id;
				
			}
			
			return true;
		}
		else
			return false;
	}
	
	/**
	 * This is invoked after the record is saved.
	 */
	protected function afterSave()
	{
		parent::afterSave();
		$find=User::model()->findByAttributes(array('phone'=>$this->phone));
		if(!$find)
		{
			$user = new User;
			$user->name = $this->fullname;
			$user->email = $this->email;
			$user->phone = $user->password = $this->phone;
			$user->username = time();
			$user->provinceid = $this->province;
			$user->districtid = $this->district;
			$user->wardid = $this->ward;
			$user->address = $this->address;
			$user->addresstype = $this->addresstype;
			$user->save();
			
		}else{
			$this->user_id = $this->created_by =$find->id;
			
		}
	}
   
}
