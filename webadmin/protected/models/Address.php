<?php

/**
 * This is the model class for table "{{address}}".
 *
 * The followings are the available columns in table '{{address}}':
 * @property integer $id
 * @property integer $code
 * @property string $name
 * @property string $alias
 * @property integer $parent_id
 * @property integer $level
 * @property integer $lft
 * @property integer $rgt
 * @property integer $state
 * @property integer $region
 * @property string $ip
 * @property string $map_latlng
 * @property integer $ordering
 * @property string $image
 */
class Address extends CActiveRecord
{
	protected $parent_name = '';
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return '{{address}}';
	}
	/* 
	* default tree load
	*/
	public function behaviors()
	{
		return array(
			'nestedSetBehavior'=>array(
				'class'=>'application.commands.behaviors.NestedSetBehavior',
				'leftAttribute'=>'lft',
				'rightAttribute'=>'rgt',
				'levelAttribute'=>'level',
			),
		);
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('code, name, parent_id', 'required'),
			array('code, parent_id, level, lft, rgt, state, region, ordering', 'numerical', 'integerOnly'=>true),
			array('name, alias, map_latlng', 'length', 'max'=>100),
			array('ip, image', 'length', 'max'=>255),
			array('alias, parent_id, level, lft, rgt, state, region, ip, map_latlng, ordering, image, old_id','safe'),
			array('alias','alias'),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, code, name, alias, parent_id, level, lft, rgt, state, region, ip, map_latlng, ordering, image', 'safe', 'on'=>'search'),
		);
	}
	/**
	 * built alias.
	 */
	
    public function alias($attribute,$params)
	{
		if($this->alias == null)
		$this->alias=Helper::alias($this->name);
		else
		$this->alias=Helper::alias($this->alias);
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
			'code' => 'Mã',
			'name' => 'Tên địa chỉ',
			'alias' => 'Alias',
			'parent_id' => 'Trực thuộc',
			'level' => 'Level',
			'lft' => 'Lft',
			'rgt' => 'Rgt',
			'state' => 'Trạng thái',
			'region' => 'Vùng',
			'ip' => 'Ip',
			'map_latlng' => 'Tọa độ',
			'ordering' => 'Sắp xếp',
			'image' => 'Ảnh',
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

        $criteria->compare('t.id',$this->id);
        $criteria->compare('t.code',$this->code);
        $criteria->compare('t.name',$this->name,true);
        $criteria->compare('t.alias',$this->alias,true);
        $criteria->compare('t.parent_id',$this->parent_id);
        $criteria->compare('t.level','>1');
        $criteria->compare('t.lft',$this->lft);
        $criteria->compare('t.rgt',$this->rgt);
        $criteria->compare('t.state',$this->state);
        $criteria->compare('t.region',$this->region);
        $criteria->compare('t.ip',$this->ip,true);
        $criteria->compare('t.map_latlng',$this->map_latlng,true);
        $criteria->compare('t.ordering',$this->ordering);
        $criteria->compare('t.image',$this->image,true);
        $criteria->compare('t.old_id',$this->old_id);
		$criteria->select = 't.*, p.name as parent_name';
		$criteria->join  = 'LEFT JOIN {{address}} as p ON p.id = t.parent_id';
		
        $sort = new CSort; 
        $sort->defaultOrder = 'lft ASC'; 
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
	 * @return Address the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}
    
	//option category
	public static function getOptions()
	{
		$root = Address::model()->roots()->find();
		$criteria=new CDbCriteria;
		$criteria->addInCondition('level',array(1,2,3));
		$criteria->order = 'lft';
		$models = Address::model()->findAll($criteria);
		$options = array();
		foreach($models as $model)
		{
			/* if($model->id == $root->id){
				$options[$model->id] = At::lang('-- No Parent --');
			}else{ */
				$options[$model->id] = str_repeat('|--- ',$model->level-1).''.$model->name;
			//}
		}
		
		return $options;
	}
	 
	 public static function locationname($code=NULL)
	 {
		 $ar = array(1=>'Quốc gia',2=>'Tỉnh / Thành phố',3=>'Quận / Huyện', 4=>'Phường / Xã',5=>' đường / địa chỉ nhà');
		if(isset($code))
		return isset($ar[$code])?$ar[$code]:false;
		else
		return $ar;
	 }
	 
	 //get all provinces
	 public static function provinces(){
		 $model = Address::model()->findAll(array('condition'=>'state = 1 AND level = 2'));
		 $provinces =  CHtml::listData($model,'id','name');
		 return CMap::mergeArray(array(0=>At::lang('[-- Select Province --]')),$provinces);
	 }
	 
	 //get all district
	 public static function getDistricts($parent_id){
		 $id = (int)$parent_id;
		 if(empty($id) || $id<=0)
		 	return array();
		 $parent = Address::model()->findByPk($id);
		 if(!$parent)
		 	return array();
		 $childs = $parent->children()->findAll(array('condition'=>'state = 1','order'=>' name ASC'));
		 return CHtml::listData($childs,'id','name');
	 }
	 
	 //get all child node parent
	 public static function getChildrens($parent_id){
		  $id = (int)$parent_id;
		 if(empty($id) || $id<=0)
		 	return array();
		 $parent = Address::model()->findByPk($id);
		 if(!$parent)
		 	return array();
		 $childs = $parent->children()->findAll(array('condition'=>'state = 1','order'=>' name ASC'));
		$op = CHtml::listData($childs,'id','name');
		 return CMap::mergeArray(array(''=>At::lang('[-- Chọn --]')),$op);
	 }
}
