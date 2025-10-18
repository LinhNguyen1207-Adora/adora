<?php
/**
 * This is the model class for table "{{shop_categories}}".
 *
 * The followings are the available columns in table '{{shop_categories}}':
 * @property integer $id
 * @property integer $parent_id
 * @property integer $lft
 * @property integer $rgt
 * @property integer $level
 * @property string $title
 * @property string $alias
 * @property string $title_short
 * @property integer $state
 * @property integer $ordering
 * @property string $image
 * @property string $image_thumb
 * @property string $introtext
 * @property string $content
 * @property string $metadesc
 * @property string $metakey
 * @property string $created
 * @property integer $created_by
 * @property string $modified
 * @property integer $modified_by
 * @property integer $hits
 * @property string $language
 * @property string $tags
 */
class ShopCategories extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return '{{shop_categories}}';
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
			'ERememberFiltersBehavior' => array(
               'class' => 'application.components.ERememberFiltersBehavior',
               'defaults'=>array(),           /* optional line */
               'defaultStickOnClear'=>false   /* optional line */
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
			array('parent_id, title, ', 'required'),
			array('parent_id, lft, rgt, level, state, ordering, created_by, modified_by, hits, commission_rate', 'numerical', 'integerOnly'=>true),
			array('title, alias, title_short, image, image_thumb', 'length', 'max'=>255),
			array('language', 'length', 'max'=>7),
			array('tags', 'length', 'max'=>300),
			array('alias','alias'),
			array('lft, rgt, level, alias, title_short, state, ordering, image, image_thumb, introtext, content, metadesc, metakey, created, created_by, modified, modified_by, hits, language, tags, tmpl, url_more, url_rel, commission_rate, shopee_cat_id','safe'),
			array('state, created_by, modified_by, hits, ordering, commission_rate, shopee_cat_id','default','value'=>0),
			array('alias, title_short, image, image_thumb, introtext, content, metadesc, metakey, language, tags, tmpl, url_more, url_rel','default','value'=>''),
			array('created, modified','default','value'=>date('Y-m-d H:i:s')),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, parent_id, lft, rgt, level, title, alias, title_short, state, ordering, image, image_thumb, introtext, content, metadesc, metakey, created, created_by, modified, modified_by, hits, language, tags, url_more', 'safe', 'on'=>'search'),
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
			'parent'    => array(self::BELONGS_TO, 'ShopCategories',    'parent_id'),
		);
	}
	/**
	 * @return array customized attribute labels (name=>label)
	 */
	public function attributeLabels()
	{
		return array(
			'id' => At::lang('ID','ShopCategories'),
			'parent_id' => At::lang('Parent','ShopCategories'),
			'lft' => At::lang('Lft','ShopCategories'),
			'rgt' => At::lang('Rgt','ShopCategories'),
			'level' => At::lang('Level','ShopCategories'),
			'title' => At::lang('Title','ShopCategories'),
			'alias' => At::lang('Alias','ShopCategories'),
			'title_short' => At::lang('Title Short','ShopCategories'),
			'state' => At::lang('State','ShopCategories'),
			'ordering' => At::lang('Ordering','ShopCategories'),
			'image' => At::lang('Image','ShopCategories'),
			'image_thumb' => At::lang('Image Thumb','ShopCategories'),
			'introtext' => At::lang('Introtext','ShopCategories'),
			'content' => At::lang('Content','ShopCategories'),
			'metadesc' => At::lang('Metadesc','ShopCategories'),
			'metakey' => At::lang('Metakey','ShopCategories'),
			'created' => At::lang('Created','ShopCategories'),
			'created_by' => At::lang('Created By','ShopCategories'),
			'modified' => At::lang('Modified','ShopCategories'),
			'modified_by' => At::lang('Modified By','ShopCategories'),
			'hits' => At::lang('Hits','ShopCategories'),
			'language' => At::lang('Language','ShopCategories'),
			'tags' => At::lang('Tags','ShopCategories'),
			'tmpl'=>'Giao diện hiển thị',
			'url_more'=>At::lang('Url More','ShopCategories'),
			'url_rel'=>At::lang('Url rel','ShopCategories'),
			'commission_rate'=>'Commission(%)',
			'shopee_cat_id'=>'Shopee Category ID',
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
		$root = ShopCategories::model()->roots()->find();
		
		
		$criteria=new CDbCriteria;
		
		$criteria->addNotInCondition('id',array($root->id));
		
		$criteria->compare('id',$this->id);
		$criteria->compare('parent_id',$this->parent_id);
		$criteria->compare('lft',$this->lft);
		$criteria->compare('rgt',$this->rgt);
		$criteria->compare('level',$this->level);
		$criteria->compare('title',$this->title,true);
		$criteria->compare('alias',$this->alias,true);
		$criteria->compare('title_short',$this->title_short,true);
		$criteria->compare('state',$this->state);
		$criteria->compare('ordering',$this->ordering);
		$criteria->compare('image',$this->image,true);
		$criteria->compare('image_thumb',$this->image_thumb,true);
		$criteria->compare('introtext',$this->introtext,true);
		$criteria->compare('content',$this->content,true);
		$criteria->compare('metadesc',$this->metadesc,true);
		$criteria->compare('metakey',$this->metakey,true);
		$criteria->compare('created',$this->created,true);
		$criteria->compare('created_by',$this->created_by);
		$criteria->compare('modified',$this->modified,true);
		$criteria->compare('modified_by',$this->modified_by);
		$criteria->compare('hits',$this->hits);
		$criteria->compare('language',$this->language,true);
		$criteria->compare('tags',$this->tags,true);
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
	 * @return ShopCategories the static model class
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
			return true;
		}
		else
			return false;
	}
   
    
    
    
   public static function getOptions()
	{
		$root = ShopCategories::model()->roots()->find();
		
		$criteria=new CDbCriteria;
		$criteria->order = 'lft';
		$options = ShopCategories::model()->findAll($criteria);
		 foreach($options as $key=>$op){
			if($op->id == $root->id)
				$options[$key]->title = At::lang('-- No Parent --');
			else
				$options[$key]->title = str_repeat('|--- ',$op->level -2).''.$op->title;
		} 
		
		return CHtml::listData($options,'id','title');
	}
	
	public static function getAllCategories()
	{
		$root = ShopCategories::model()->roots()->find();
		$criteria=new CDbCriteria;
		$criteria->order = 'lft';
		$criteria->addNotInCondition('id',array($root->id));
		$options = ShopCategories::model()->findAll($criteria);
		 foreach($options as $key=>$op){
				$options[$key]->title = str_repeat('|--- ',$op->level -2).''.$op->title;
		} 
		
		return CHtml::listData($options,'id','title');
	}
    
	
	public static function getAnotherCategory($pid)
	{
		$arr = array();
		if(empty($pid) || $pid<=0)
			return $arr;
			
		$allcategory = Yii::app()->db->createCommand()
    ->select('category_id')
    ->from('{{shop_product_category}}')
    ->where('product_id=:id', array(':id'=>$pid))
    ->queryAll();
		foreach($allcategory as $item){
			$arr[$item['category_id']] = $item['category_id'];
		}
		
		return $arr;
	}
     
}
