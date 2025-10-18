<?php

/**
 * This is the model class for table "{{shop_product_lang}}".
 *
 * The followings are the available columns in table '{{shop_product_lang}}':
 * @property integer $id
 * @property integer $post_id
 * @property string $page_title
 * @property string $title
 * @property string $title_short
 * @property integer $price_market
 * @property integer $price
 * @property string $currency
 * @property string $color
 * @property string $introtext
 * @property string $content
 * @property string $promotion
 * @property string $youtube
 * @property string $created
 * @property string $tags
 * @property string $metakey
 * @property string $metadesc
 * @property integer $created_by
 * @property string $modified
 * @property integer $modified_by
 * @property string $product_together_intro
 * @property string $product_together
 * @property string $language
 */
class ShopProductLang extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return '{{shop_product_lang}}';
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
			array('post_id, price_market, price, created_by, modified_by', 'numerical', 'integerOnly'=>true),
			array('page_title, title, title_short, color, youtube, tags, product_together', 'length', 'max'=>255),
			array('currency', 'length', 'max'=>10),
			array('language', 'length', 'max'=>7),
			array('page_title, title, title_short, price_market, price, currency, color, introtext, content, promotion, youtube, created, tags, metakey, metadesc, created_by, modified, modified_by, product_together_intro, product_together, language','safe'),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, post_id, page_title, title, title_short, price_market, price, currency, color, introtext, content, promotion, youtube, created, tags, metakey, metadesc, created_by, modified, modified_by, product_together_intro, product_together, language', 'safe', 'on'=>'search'),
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
			'id' => At::lang('ID','ShopProduct'),
			'post_id' => At::lang('Post','ShopProduct'),
			'page_title' => At::lang('Page Title','ShopProduct'),
			'title' => At::lang('Title','ShopProduct'),
			'title_short' => At::lang('Title Short','ShopProduct'),
			'price_market' => At::lang('Price Market','ShopProduct'),
			'price' => At::lang('Price','ShopProduct'),
			'currency' => At::lang('Currency','ShopProduct'),
			'color' => At::lang('Color','ShopProduct'),
			'introtext' => At::lang('Introtext','ShopProduct'),
			'content' => At::lang('Content','ShopProduct'),
			'promotion' => At::lang('Promotion','ShopProduct'),
			'youtube' => At::lang('Youtube','ShopProduct'),
			'created' => At::lang('Created','ShopProduct'),
			'tags' => At::lang('Tags','ShopProduct'),
			'metakey' => At::lang('Metakey','ShopProduct'),
			'metadesc' => At::lang('Metadesc','ShopProduct'),
			'created_by' => At::lang('Created By','ShopProduct'),
			'modified' => At::lang('Modified','ShopProduct'),
			'modified_by' => At::lang('Modified By','ShopProduct'),
			'product_together_intro' => At::lang('Product Together Intro','ShopProduct'),
			'product_together' => At::lang('Product Together','ShopProduct'),
			'language' => At::lang('Language','ShopProduct'),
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
		$criteria->compare('page_title',$this->page_title,true);
		$criteria->compare('title',$this->title,true);
		$criteria->compare('title_short',$this->title_short,true);
		$criteria->compare('price_market',$this->price_market);
		$criteria->compare('price',$this->price);
		$criteria->compare('currency',$this->currency,true);
		$criteria->compare('color',$this->color,true);
		$criteria->compare('introtext',$this->introtext,true);
		$criteria->compare('content',$this->content,true);
		$criteria->compare('promotion',$this->promotion,true);
		$criteria->compare('youtube',$this->youtube,true);
		$criteria->compare('created',$this->created,true);
		$criteria->compare('tags',$this->tags,true);
		$criteria->compare('metakey',$this->metakey,true);
		$criteria->compare('metadesc',$this->metadesc,true);
		$criteria->compare('created_by',$this->created_by);
		$criteria->compare('modified',$this->modified,true);
		$criteria->compare('modified_by',$this->modified_by);
		$criteria->compare('product_together_intro',$this->product_together_intro,true);
		$criteria->compare('product_together',$this->product_together,true);
		$criteria->compare('language',$this->language,true);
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
	 * @return ShopProductLang the static model class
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
    
    
    /* 
    
    //options
	public static function getOptions()
	{

		$models = ShopProductLang::model()->findAll();
		$options = array();
		foreach($models as $model)
		{
        	$options[$model->id] = $model->title;
		}
		
		return $options;
	}
    
     */
}
