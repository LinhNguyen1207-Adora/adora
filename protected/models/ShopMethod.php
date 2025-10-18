<?php

/**
 * This is the model class for table "{{shop_method}}".
 *
 * The followings are the available columns in table '{{shop_method}}':
 * @property integer $id
 * @property string $title
 * @property integer $state
 * @property string $content
 * @property integer $method_price
 * @property string $currency
 * @property integer $ordering
 * @property string $created
 * @property integer $created_by
 * @property string $modified
 * @property integer $modified_by
 */
class ShopMethod extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return '{{shop_method}}';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('title, state, content, method_price, currency, ordering, created, created_by, modified, modified_by', 'required'),
			array('state, method_price, ordering, created_by, modified_by', 'numerical', 'integerOnly'=>true),
			array('title', 'length', 'max'=>255),
			array('currency', 'length', 'max'=>50),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, title, state, content, method_price, currency, ordering, created, created_by, modified, modified_by', 'safe', 'on'=>'search'),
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
			'title' => 'Title',
			'state' => 'State',
			'content' => 'Content',
			'method_price' => 'Method Price',
			'currency' => 'Currency',
			'ordering' => 'Ordering',
			'created' => 'Created',
			'created_by' => 'Created By',
			'modified' => 'Modified',
			'modified_by' => 'Modified By',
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
		$criteria->compare('state',$this->state);
		$criteria->compare('content',$this->content,true);
		$criteria->compare('method_price',$this->method_price);
		$criteria->compare('currency',$this->currency,true);
		$criteria->compare('ordering',$this->ordering);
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
	 * @return ShopMethod the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}
	
	/**
	 * This is invoked when a record is populated with data from a find() call.
	 */
	protected function afterFind()
	{
		parent::afterFind();
		$lang = ShopMethodLang::model()->find(array('condition'=>'post_id = '.$this->id." AND language = '".Yii::app()->language."' "));
		if($lang){
			$this->title = $lang->title;
			if(!empty($lang->content))
				$this->content = $lang->content;
		}
	}
}
