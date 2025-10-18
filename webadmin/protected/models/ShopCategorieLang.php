<?php

/**
 * This is the model class for table "{{shop_categorie_lang}}".
 *
 * The followings are the available columns in table '{{shop_categorie_lang}}':
 * @property integer $id
 * @property integer $post_id
 * @property string $title
 * @property string $alias
 * @property string $title_short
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
 * @property string $language
 * @property string $tags
 * @property string $tmpl
 * @property string $url_more
 * @property string $url_rel
 */
class ShopCategorieLang extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return '{{shop_categorie_lang}}';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('post_id, title', 'required'),
			array('post_id, created_by, modified_by', 'numerical', 'integerOnly'=>true),
			array('title, alias, title_short, image, image_thumb, url_more', 'length', 'max'=>255),
			array('language', 'length', 'max'=>7),
			array('tags', 'length', 'max'=>300),
			array('tmpl', 'length', 'max'=>50),
			array('url_rel', 'length', 'max'=>20),
			array('alias, title_short, image, image_thumb, introtext, content, metadesc, metakey, created, created_by, modified, modified_by, language, tags, tmpl, url_more, url_rel','safe'),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, post_id, title, alias, title_short, image, image_thumb, introtext, content, metadesc, metakey, created, created_by, modified, modified_by, language, tags, tmpl, url_more, url_rel', 'safe', 'on'=>'search'),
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
			'id' => At::lang('ID','ShopCategories'),
			'post_id' => At::lang('Post','ShopCategories'),
			'title' => At::lang('Title','ShopCategories'),
			'alias' => At::lang('Alias','ShopCategories'),
			'title_short' => At::lang('Title Short','ShopCategories'),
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
			'language' => At::lang('Language','ShopCategories'),
			'tags' => At::lang('Tags','ShopCategories'),
			'tmpl' => At::lang('Tmpl','ShopCategories'),
			'url_more' => At::lang('Url More','ShopCategories'),
			'url_rel' => At::lang('Url Rel','ShopCategories'),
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
		$criteria->compare('post_id',$this->post_id);
		$criteria->compare('title',$this->title,true);
		$criteria->compare('alias',$this->alias,true);
		$criteria->compare('title_short',$this->title_short,true);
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
		$criteria->compare('language',$this->language,true);
		$criteria->compare('tags',$this->tags,true);
		$criteria->compare('tmpl',$this->tmpl,true);
		$criteria->compare('url_more',$this->url_more,true);
		$criteria->compare('url_rel',$this->url_rel,true);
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
	 * @return ShopCategorieLang the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}
    
    /**
	 * This is invoked before the record is saved.
	 * @return boolean whether the record should be saved.
	 */
     
	/*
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
    */
    
    /* 
    
    //options
	public static function getOptions()
	{

		$models = ShopCategorieLang::model()->findAll();
		$options = array();
		foreach($models as $model)
		{
        	$options[$model->id] = $model->title;
		}
		
		return $options;
	}
    
     */
}
