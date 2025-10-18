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
			array('parent_id, lft, rgt, level, title, alias, title_short, state, ordering, image, image_thumb, introtext, content, metadesc, metakey, created, created_by, modified, modified_by, hits, language, tags', 'required'),
			array('parent_id, lft, rgt, level, state, ordering, created_by, modified_by, hits', 'numerical', 'integerOnly'=>true),
			array('title, alias, title_short, image, image_thumb', 'length', 'max'=>255),
			array('language', 'length', 'max'=>7),
			array('tags', 'length', 'max'=>300),
			array('shopee_cat_id','safe'),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, parent_id, lft, rgt, level, title, alias, title_short, state, ordering, image, image_thumb, introtext, content, metadesc, metakey, created, created_by, modified, modified_by, hits, language, tags', 'safe', 'on'=>'search'),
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
			'parent_id' => 'Parent',
			'lft' => 'Lft',
			'rgt' => 'Rgt',
			'level' => 'Level',
			'title' => 'Title',
			'alias' => 'Alias',
			'title_short' => 'Title Short',
			'state' => 'State',
			'ordering' => 'Ordering',
			'image' => 'Image',
			'image_thumb' => 'Image Thumb',
			'introtext' => 'Introtext',
			'content' => 'Content',
			'metadesc' => 'Metadesc',
			'metakey' => 'Metakey',
			'created' => 'Created',
			'created_by' => 'Created By',
			'modified' => 'Modified',
			'modified_by' => 'Modified By',
			'hits' => 'Hits',
			'language' => 'Language',
			'tags' => 'Tags',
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
		$criteria=new CDbCriteria;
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
		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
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
	
	public function getUrl()
	{
		return Yii::app()->createAbsoluteUrl('shopproduct/categoryalias',array('alias'=>$this->alias,'id'=>$this->id));
	}
	/**
	 * This is invoked when a record is populated with data from a find() call.
	 */
	protected function afterFind()
	{
		parent::afterFind();
		$lang = ShopCategorieLang::model()->find(array('condition'=>'post_id = '.$this->id." AND language = '".Yii::app()->language."' "));
		if($lang){
			$this->title = $lang->title;
			if(!empty($lang->introtext))
				$this->introtext = $lang->introtext;
			if(!empty($lang->content))
				$this->content = $lang->content;
			if(!empty($lang->title_short))
				$this->title_short = $lang->title_short;
			if(!empty($lang->metakey))
				$this->metakey = $lang->metakey;
			if(!empty($lang->metadesc))
				$this->metadesc = $lang->metadesc;
				
			if(!empty($lang->image))
				$this->image = $lang->image;
			if(!empty($lang->image_thumb))
				$this->image_thumb = $lang->image_thumb;
		}
	}
}
