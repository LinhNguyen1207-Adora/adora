<?php

/**
 * This is the model class for table "{{content}}".
 *
 * The followings are the available columns in table '{{content}}':
 * @property string $id
 * @property string $title
 * @property string $alias
 * @property string $introtext
 * @property string $fulltext
 * @property integer $state
 * @property string $catid
 * @property string $created
 * @property string $created_by
 * @property string $created_by_alias
 * @property string $modified
 * @property string $modified_by
 * @property string $checked_out
 * @property string $checked_out_time
 * @property string $publish_up
 * @property string $publish_down
 * @property string $images
 * @property string $urls
 * @property string $attribs
 * @property string $version
 * @property integer $ordering
 * @property string $metakey
 * @property string $metadesc
 * @property string $access
 * @property string $hits
 * @property string $metadata
 * @property integer $featured
 * @property string $language
 * @property string $xreference
 * @property string $tags
 */
class Content extends CActiveRecord
{
	/**
	 * Returns the static model of the specified AR class.
	 * @param string $className active record class name.
	 * @return Content the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}

	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return '{{content}}';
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
			array('state, ordering, featured', 'numerical', 'integerOnly'=>true),
			array('title, alias, created_by_alias', 'length', 'max'=>255),
			array('catid, created_by, modified_by, checked_out, version, access, hits', 'length', 'max'=>10),
			array('attribs', 'length', 'max'=>5120),
			array('language', 'length', 'max'=>7),
			array('xreference', 'length', 'max'=>50),
			array('tags', 'length', 'max'=>250),
			array('introtext, fulltext, images, urls, attribs, metakey, metadesc, metadata, language, xreference, tags, created, modified, checked_out_time, publish_up, publish_down,params', 'safe'),
			// The following rule is used by search().
			// Please remove those attributes that should not be searched.
			array('id, title, alias, introtext, fulltext, state, catid, created, created_by, created_by_alias, modified, modified_by, checked_out, checked_out_time, publish_up, publish_down, images, urls, attribs, version, ordering, metakey, metadesc, access, hits, metadata, featured, language, xreference, tags', 'safe', 'on'=>'search'),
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

	
	/* get scopes for sitemap */
	public function scopes()
	{
		return array(
			'sitemap'=>array('select'=>'id,alias', 'condition'=>'state = 1', 'order'=>'created DESC'),
		);
	}
	
	/**
	 * @return string the URL that shows the detail of the post
	 */
	public function getUrl()
	{
		return Yii::app()->createAbsoluteUrl('content/view', array(
			'id'=>$this->id,
			'alias'=>$this->alias,
		));
	}
	
	/**
	 * @return array a list of links that point to the post list filtered by every tag of this post
	 */
	public function getTagLinks()
	{
		$links=array();
		foreach(Tag::string2array($this->tags) as $tag)
			$links[]=CHtml::link(CHtml::encode($tag), array('content/index', 'tag'=>$tag));
		return $links;
	}
	
	/*
	* increment hits
	*/
	public function getIncrementHit()
	{
		$this->hits = $this->hits + 1;
		$this->save();
	}
	//get new article
	public function getNewarticles(){
		$models = Content::model()->findAll(array('condition'=>' state = 1 AND id <> '.$this->id,'order'=>'id desc','limit'=>5));
		return $models;
	}
	//get more article
	public function getMores(){
		
		$criteria=new CDbCriteria;

		$criteria->addNotInCondition('id',array($this->id));
		$criteria->compare('state',1);
		$criteria->compare('catid',$this->catid,true);
		$criteria->order = 'id desc';
		$criteria->limit = 10;
		$models = Content::model()->findAll($criteria);
		return $models;
	}
}