<?php

/**
 * This is the model class for table "{{categories}}".
 *
 * The followings are the available columns in table '{{categories}}':
 * @property integer $id
 * @property string $parent_id
 * @property integer $lft
 * @property integer $rgt
 * @property string $level
 * @property string $title
 * @property string $alias
 * @property string $description
 * @property integer $state
 * @property string $params
 * @property string $metadesc
 * @property string $metakey
 * @property string $created_user_id
 * @property string $created_time
 * @property string $modified_user_id
 * @property string $modified_time
 * @property string $language
 * @property string $tags
 */
class Categories extends CActiveRecord
{
	/**
	 * Returns the static model of the specified AR class.
	 * @param string $className active record class name.
	 * @return Categories the static model class
	 */
	private $_oldTags;
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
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
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return '{{categories}}';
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
			array('lft, rgt, state', 'numerical', 'integerOnly'=>true),
			array('parent_id, level, created_user_id, modified_user_id', 'length', 'max'=>10),
			array('title, alias', 'length', 'max'=>255),
			array('alias','alias'),
			array('metadesc, metakey', 'length', 'max'=>1024),
			array('language', 'length', 'max'=>7),
			array('tags', 'length', 'max'=>128),
			array('ordering, created_time, modified_time, description, params, metadesc, metakey, language, tags', 'safe'),
			// The following rule is used by search().
			// Please remove those attributes that should not be searched.
			array('id, parent_id, lft, rgt, level, title, alias, description, state, ordering, params, metadesc, metakey, created_user_id, created_time, modified_user_id, modified_time, language, tags', 'safe', 'on'=>'search'),
		);
	}
	/**
	 * built alias.
	 */
	public function alias($attribute,$params)
	{
		if($this->alias == null)
		$this->alias=Helper::alias($this->title);
		else
		$this->alias=Helper::alias($this->alias);
	}
	
	//get article category
	public function getArticles($limit=5){
		
		$orthers = Yii::app()->db->createCommand("SELECT content_id  FROM {{content_category}} WHERE category_id = ".$this->id)->queryAll();
		$options = array();
		foreach($orthers as $item){
			$options[] = $item['content_id'];
		}
		
		$criteria=new CDbCriteria;
		$criteria->compare('catid',$this->id,true);
		$criteria->compare('state',1);
		$criteria->order = 'id desc';
		$criteria->limit = $limit;
		
		if(count($options)){
			$criteria->addInCondition('id',$options,'OR');
		}
		
		$models = Content::model()->cache(1000)->findAll($criteria);
		return $models;
	}


}