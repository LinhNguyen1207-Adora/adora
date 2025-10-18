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
	/**
	 * @return array relational rules.
	 */
	public function relations()
	{
		// NOTE: you may need to adjust the relation name and the related
		// class name for the relations automatically generated below.
		return array(
			'parent'=>array(self::BELONGS_TO,'Categories','parent_id'),
		);
	}

	/**
	 * @return array customized attribute labels (name=>label)
	 */
	public function attributeLabels()
	{
		return array(
			'id' => At::lang('ID','Categories'),
			'parent_id' => At::lang('Parent','Categories'),
			'lft' => At::lang('Lft','Categories'),
			'rgt' => At::lang('Rgt','Categories'),
			'level' => At::lang('Level','Categories'),
			'title' => At::lang('Title','Categories'),
			'alias' => At::lang('Alias','Categories'),
			'description' => At::lang('Description','Categories'),
			'state' => At::lang('State','Categories'),
			'params' => At::lang('Params','Categories'),
			'metadesc' => At::lang('Metadesc','Categories'),
			'metakey' => At::lang('Metakey','Categories'),
			'created_user_id' => At::lang('Created User','Categories'),
			'created_time' => At::lang('Created Time','Categories'),
			'modified_user_id' => At::lang('Modified User','Categories'),
			'modified_time' => At::lang('Modified Time','Categories'),
			'language' => At::lang('Language','Categories'),
			'tags' => At::lang('Tags','Categories'),
			'ordering' => At::lang('Ordering','Categories'),
		);
	}

	/**
	 * Retrieves a list of models based on the current search/filter conditions.
	 * @return CActiveDataProvider the data provider that can return the models based on the search/filter conditions.
	 */
	public function search()
	{
		// Warning: Please modify the following code to remove attributes that
		// should not be searched.

		$criteria=new CDbCriteria;

		$criteria->compare('id',$this->id);
		$criteria->compare('parent_id',$this->parent_id,true);
		$criteria->compare('lft',$this->lft);
		$criteria->compare('rgt',$this->rgt);
		$criteria->compare('level','>1',true);
		$criteria->compare('title',$this->title,true);
		$criteria->compare('alias',$this->alias,true);
		$criteria->compare('description',$this->description,true);
		$criteria->compare('state',$this->state);
		$criteria->compare('params',$this->params,true);
		$criteria->compare('metadesc',$this->metadesc,true);
		$criteria->compare('metakey',$this->metakey,true);
		$criteria->compare('created_user_id',$this->created_user_id,true);
		$criteria->compare('created_time',$this->created_time,true);
		$criteria->compare('modified_user_id',$this->modified_user_id,true);
		$criteria->compare('modified_time',$this->modified_time,true);
		$criteria->compare('language',$this->language,true);
		$criteria->compare('tags',$this->tags,true);
		$sort = new CSort;
        $sort->defaultOrder = 'lft ASC';
		 $sort->attributes = array(
            'id' => 'id',
			'state' => 'state',
            'title' => 'title',
        ); 
		$sort->applyOrder($criteria);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
			'sort' => $sort,
			'pagination'=>array(
                    'pageSize'=>Yii::app()->user->getState('pageSize',Yii::app()->params['pageSize']),
             ),
		));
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
				$this->language = '*';
				$this->created_time=$this->modified_time=date('Y-m-d H:i:s');
				$this->created_user_id=Yii::app()->user->id;
			}
			else
			{
				$this->modified_time=date('Y-m-d H:i:s');
				$this->modified_user_id=Yii::app()->user->id;
			}
			return true;
		}
		else
			return false;
	}
	
	/**
	 * This is invoked when a record is populated with data from a find() call.
	 */
	protected function afterFind()
	{
		parent::afterFind();
	//	$this->_oldTags=$this->tags;
	}

	/**
	 * This is invoked after the record is saved.
	 */
	protected function afterSave()
	{
		parent::afterSave();
	//	Tag::model()->updateFrequency($this->_oldTags, $this->tags);
	}
	
	/**
	 * This is invoked after the record is deleted.
	 */
	protected function afterDelete()
	{
		parent::afterDelete();
	//	Tag::model()->updateFrequency($this->tags, '');
	}
	public function titleParent()
	{
		$model = $this->model()->findByPk($this->parent_id);
		if($model)
			return Yii::t('admin',$model->title);
		else
			return Yii::t('admin','No Parent');
	}
	
	//option category
	public static function getOptions()
	{
		$root = Categories::model()->roots()->find();
		$criteria=new CDbCriteria;
		$criteria->compare('level','>0');
		$criteria->order = 'lft';
		$models = Categories::model()->findAll($criteria);
		$options = array();
		foreach($models as $model)
		{
			if($model->id == $root->id){
				$options[$model->id] = At::lang('-- No Parent --');
			}else{
				$options[$model->id] = str_repeat('|--- ',$model->level-1).''.$model->title;
			}
		}
		
		return $options;
	}
	
	public static function getOptionsDynamic($name,$default,$option){
	$option['id'] = 'loadajaxcategorydynamic';
	
			$ajax['url'] = Yii::app()->createUrl('categories/addnew');
			$ajax['type'] = 'post';
			$ajax['dataType'] = 'json';
			$ajax['data'] = array('category_name'=>'js:newname');
			$ajax['success'] = 'js:function(data){
				if(data.error == 1){
					alert(data.html);
				}else{
					$("#loadajaxcategorydynamic").html(data.html);
				}
			}';	
		
		$categories = Categories::getOptions();
		$html = '';
		$html .=CHtml::dropdownList($name,$default,$categories,$option);
		$html .='<a class="btn btn-warning btn-xs pull-right" onClick="addNewCategoryDynamic();">'.At::lang('Add new category').'</a>';
		$html .='<script>
		function addNewCategoryDynamic(){
			var newname=prompt("'.At::lang('Please. Enter new category').'","'.At::lang('New name').'");
			if (newname!=null)
			{
				'.CHtml::ajax($ajax).'
			}
		}
		</script>';
		
		return $html;
	}
}