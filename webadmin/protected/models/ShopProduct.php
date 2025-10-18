<?php
/**
 * This is the model class for table "{{shop_products}}".
 *
 * The followings are the available columns in table '{{shop_products}}':
 * @property integer $id
 * @property string $title
 * @property string $alias
 * @property string $code
 * @property integer $price_market
 * @property integer $price
 * @property integer $vote
 * @property integer $state
 * @property integer $featured
 * @property string $color
 * @property integer $amount
 * @property string $warranty
 * @property integer $status
 * @property string $introtext
 * @property string $content
 * @property integer $ordering
 * @property string $image
 * @property string $youtube
 * @property integer $catid
 * @property integer $isnew
 * @property integer $isseller
 * @property integer $issaleof
 * @property integer $isorder
 * @property integer $isdetail
 * @property integer $hits
 * @property string $created
 * @property string $tags
 * @property string $metakey
 * @property string $metadesc
 * @property integer $created_by
 * @property string $modified
 * @property integer $modified_by
 */
class ShopProduct extends CActiveRecord
{
	private $_oldTags;
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return '{{shop_products}}';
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
			array('vote, state, featured, amount, status, ordering, catid, isnew, isseller, issaleof, isorder, isdetail, hits, created_by, modified_by, weight', 'numerical', 'integerOnly'=>true),
			array('title, alias, color, image, youtube, tags', 'length', 'max'=>255),
			array('code', 'length', 'max'=>50),
			array('currency', 'length', 'max'=>10),
			array('warranty', 'length', 'max'=>100),
			array('alias','alias'),
		//	array('alias','unique','on'=>'insert'), //
			array('title_short, alias, code, price_market, price, currency, vote, state, featured, color, amount, warranty, status, introtext, content, promotion, ordering, image, youtube, catid, isnew, isseller, issaleof, isorder, isdetail, hits, created, tags, metakey, metadesc, created_by, modified, modified_by, css_style, product_together_intro, product_together, prices, prices_unit, price_origin, weight','safe'),
			array('prices, prices_unit, weight, color, size, warranty, promotion, image, product_together','default','value'=>''),
			array('price_origin, price_flashsale, vote, amount, ordering, isorder, isdetail, hits, modified_by','default','value'=>0),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, title, title_short, alias, code, price_market, price, price_flashsale, currency, vote, state, featured, color, size, amount, warranty, status, introtext, content, ordering, image, youtube, catid, isnew, isseller, issaleof, isorder, isdetail, hits, created, tags, metakey, metadesc, created_by, modified, modified_by, price_origin, weight', 'safe', 'on'=>'search'),
		);
	}
	
	public function behaviors() {
       return array(
           'ERememberFiltersBehavior' => array(
               'class' => 'application.components.ERememberFiltersBehavior',
               'defaults'=>array(),           /* optional line */
               'defaultStickOnClear'=>false   /* optional line */
           ),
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
			'category'    => array(self::BELONGS_TO, 'ShopCategories',    'catid'),
		);
	}
	/**
	 * @return array customized attribute labels (name=>label)
	 */
	public function attributeLabels()
	{
		return array(
			'id' => At::lang('ID','ShopProduct'),
			'title' => At::lang('Title','ShopProduct'),
			'title_short'=>At::lang('Title Short','ShopProduct'),
			'alias' => At::lang('Alias','ShopProduct'),
			'code' => At::lang('Code','ShopProduct'),
			'price_market' => At::lang('Price Market','ShopProduct'),
			'price' => At::lang('Price','ShopProduct'),
			'currency' => At::lang('Currency','ShopProduct'),
			'vote' => At::lang('Vote','ShopProduct'),
			'state' => At::lang('State','ShopProduct'),
			'featured' => 'Flash sale',
			'color' => At::lang('Color','ShopProduct'),
			'amount' => At::lang('Amount','ShopProduct'),
			'warranty' => At::lang('Warranty','ShopProduct'),
			'status' => At::lang('Status','ShopProduct'),
			'introtext' => At::lang('Introtext','ShopProduct'),
			'content' => At::lang('Content','ShopProduct'),
			'promotion'=>At::lang('Promotion','ShopProduct'),
			'ordering' => At::lang('Ordering','ShopProduct'),
			'image' => At::lang('Image','ShopProduct'),
			'youtube' => At::lang('Youtube','ShopProduct'),
			'catid' => At::lang('Catid','ShopProduct'),
			'isnew' => At::lang('Isnew','ShopProduct'),
			'isseller' => At::lang('Isseller','ShopProduct'),
			'issaleof' => 'SP khuyến mãi Sale',
			'isorder' => At::lang('Isorder','ShopProduct'),
			'isdetail' => At::lang('Isdetail','ShopProduct'),
			'hits' => At::lang('Hits','ShopProduct'),
			'created' => At::lang('Created','ShopProduct'),
			'tags' => At::lang('Tags','ShopProduct'),
			'metakey' => At::lang('Metakey','ShopProduct'),
			'metadesc' => At::lang('Metadesc','ShopProduct'),
			'created_by' => At::lang('Created By','ShopProduct'),
			'modified' => At::lang('Modified','ShopProduct'),
			'modified_by' => At::lang('Modified By','ShopProduct'),
			'css_style'=>At::lang('Style CSS','ShopProduct'),
			'product_together_intro'=>At::lang('Mô tả sản phẩm kết hợp','ShopProduct'),
			'product_together'=>At::lang('Sản phẩm kết hợp','ShopProduct'),
			'prices'=>'Giá',
			'prices_unit'=>'Đơn vị giá',
			'price_origin'=>'Giá nhập',
			'weight'=>'KL gam',
			'size'=>'Size/dung tích',
			'price_flashsale'=>'Giá FlashSale',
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
		$criteria->alias = 't';
		$criteria->compare('id',$this->id);
		$criteria->compare('title',$this->title,true);
		$criteria->compare('alias',$this->alias,true);
		$criteria->compare('code',$this->code,true);
		$criteria->compare('price_market',$this->price_market);
		$criteria->compare('price',$this->price);
		$criteria->compare('currency',$this->currency,true);
		$criteria->compare('vote',$this->vote);
		$criteria->compare('state',$this->state);
		$criteria->compare('featured',$this->featured);
		$criteria->compare('color',$this->color,true);
		$criteria->compare('amount',$this->amount);
		$criteria->compare('warranty',$this->warranty,true);
		$criteria->compare('status',$this->status);
		$criteria->compare('introtext',$this->introtext,true);
		$criteria->compare('content',$this->content,true);
		$criteria->compare('ordering',$this->ordering);
		$criteria->compare('image',$this->image,true);
		$criteria->compare('youtube',$this->youtube,true);
		//$criteria->compare('catid',$this->catid);
		
		if(!empty($this->catid))
		{
			$category = ShopCategories::model()->findByPk($this->catid);
			$childrens = $category->descendants(4)->findAll();
			$idchild = CHtml::listData($childrens,'id','id');
			$idchild[$category->id] = $category->id;
			
			$criteria->addInCondition('catid',$idchild);
			
		//	$criteria->join = 'LEFT JOIN {{shop_product_category}} AS t2 ON t2.product_id = t.id ';
		//	$criteria->condition = 't2.category_id = '.$this->catid;
		}
		
		$criteria->compare('isnew',$this->isnew);
		$criteria->compare('isseller',$this->isseller);
		$criteria->compare('issaleof',$this->issaleof);
		$criteria->compare('isorder',$this->isorder);
		$criteria->compare('isdetail',$this->isdetail);
		$criteria->compare('hits',$this->hits);
		$criteria->compare('created',$this->created,true);
		$criteria->compare('tags',$this->tags,true);
		$criteria->compare('metakey',$this->metakey,true);
		$criteria->compare('metadesc',$this->metadesc,true);
		$criteria->compare('created_by',$this->created_by);
		$criteria->compare('modified',$this->modified,true);
		$criteria->compare('modified_by',$this->modified_by);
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
	 * @return ShopProduct the static model class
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
			$this->price_market = Helper::getNumberInString($this->price_market);
			$this->price = Helper::getNumberInString($this->price);
			$this->price_flashsale = Helper::getNumberInString($this->price_flashsale);
			$this->currency = 'đ';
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
		$this->_oldTags=$this->tags;
	}
	/**
	 * This is invoked after the record is saved.
	 */
	protected function afterSave()
	{
		parent::afterSave();
		ShopTag::model()->updateFrequency($this->_oldTags, $this->tags);
	}
	
	/**
	 * This is invoked after the record is deleted.
	 */
	protected function afterDelete()
	{
		parent::afterDelete();
		ShopTag::model()->updateFrequency($this->tags, '');
	}
    
    /* 
    
    //options
	public static function getOptions()
	{
		$models = ShopProduct::model()->findAll();
		$options = array();
		foreach($models as $model)
		{
        	$options[$model->id] = $model->title;
		}
		
		return $options;
	}
    
     */
	 
	 
	 public static function getListcolor()
	{
		$datas = array();
		$ac = Yii::app()->config->get('pcolors');
		
		$colors       = array_filter(explode("\r\n",$ac),'trim');
		foreach($colors as $cl){
			$datas[$cl] = $cl;
		}
		
		return $datas;
	}
	
	
}
