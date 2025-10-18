<?php
/**
 * This is the model class for table "{{shop_products}}".
 *
 * The followings are the available columns in table '{{shop_products}}':
 * @property integer $id
 * @property string $page_title
 * @property string $title
 * @property string $alias
 * @property string $code
 * @property integer $price_market
 * @property integer $price
 * @property string $currency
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
 * @property string $image_home
 * @property string $image_slider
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
	public $pricemin = 0;
	public $pricemax = 0;
	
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
			array('page_title, title, alias, code, price_market, price, currency, vote, state, color, amount, warranty, status, introtext, content, ordering, image, image_home, image_slider, youtube, catid, isnew, isseller, issaleof, isorder, isdetail, hits, created, tags, metakey, metadesc, created_by, modified, modified_by', 'required'),
			array('price_market, price, vote, state, featured, amount, status, ordering, catid, isnew, isseller, issaleof, isorder, isdetail, hits, created_by, modified_by', 'numerical', 'integerOnly'=>true),
			array('page_title, title, alias, color, image, image_home, image_slider, youtube, tags', 'length', 'max'=>255),
			array('code', 'length', 'max'=>50),
			array('currency', 'length', 'max'=>10),
			array('warranty', 'length', 'max'=>100),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, page_title, title, alias, code, price_market, price, currency, vote, state, featured, color, amount, warranty, status, introtext, content, ordering, image, image_home, image_slider, youtube, catid, isnew, isseller, issaleof, isorder, isdetail, hits, created, tags, metakey, metadesc, created_by, modified, modified_by', 'safe', 'on'=>'search'),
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
			'images'=>array(self::HAS_MANY,'ShopImage','product_id'),
		);
	}
	/**
	 * @return array customized attribute labels (name=>label)
	 */
	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'page_title' => 'Page Title',
			'title' => 'Tên sản phẩm',
			'alias' => 'Alias',
			'code' => 'Code',
			'price_market' => 'Price Market',
			'price' => 'Giá',
			'currency' => 'Currency',
			'vote' => 'Vote',
			'state' => 'State',
			'featured' => 'Featured',
			'color' => 'Color',
			'amount' => 'Amount',
			'warranty' => 'Warranty',
			'status' => 'Status',
			'introtext' => 'Introtext',
			'content' => 'Content',
			'ordering' => 'Ordering',
			'image' => 'Image',
			'image_home' => 'Image Home',
			'image_slider' => 'Image Slider',
			'youtube' => 'Youtube',
			'catid' => 'Catid',
			'isnew' => 'Isnew',
			'isseller' => 'Isseller',
			'issaleof' => 'Issaleof',
			'isorder' => 'Isorder',
			'isdetail' => 'Isdetail',
			'hits' => 'Hits',
			'created' => 'Created',
			'tags' => 'Tags',
			'metakey' => 'Metakey',
			'metadesc' => 'Metadesc',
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
		$criteria->compare('page_title',$this->page_title,true);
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
		$criteria->compare('image_home',$this->image_home,true);
		$criteria->compare('image_slider',$this->image_slider,true);
		$criteria->compare('youtube',$this->youtube,true);
		$criteria->compare('catid',$this->catid);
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
		$sort->applyOrder($criteria);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
			'sort' => $sort,
			'pagination'=>array(
                    'pageSize'=>Yii::app()->user->getState('pageSize',Yii::app()->params['pageSize']),
             ),
		));
	}
	
	/* get scopes for sitemap */
	public function scopes()
	{
		return array(
			'sitemap'=>array('select'=>'id,alias', 'condition'=>'state = 1', 'order'=>'created DESC'),
		);
	}
	
	public function getIncrementHit()
	{
		$product_id = $this->id;
		$sql = "UPDATE ".$this->tableName()." SET `hits`= `hits` + 1 WHERE `id` = '".$product_id."'";
		$command = Yii::app()->db->createCommand($sql);
		$command->execute();
		
		$date = date('Y-m-d H:i:s');
		$sql = 'INSERT INTO {{shop_product_history}} VALUES (:product_id, :time)';
		$command = Yii::app()->db->createCommand($sql);
		$command->bindParam(':product_id', $product_id, PDO::PARAM_INT);
		$command->bindParam(':time', $date , PDO::PARAM_STR);
		$command->execute();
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
	
	public function getUrl()
	{
		//return Yii::app()->createAbsoluteUrl('shopproduct/view',array('id'=>$this->id,'alias'=>$this->alias));
		return Yii::app()->createAbsoluteUrl('shopproduct/view', array(
			'id'=>$this->id,
			'alias'=>$this->alias
		));
	}
	
	public function getUrl_affiliate()
	{
		//return Yii::app()->createAbsoluteUrl('shopproduct/view',array('id'=>$this->id,'alias'=>$this->alias));
		return Yii::app()->createAbsoluteUrl('shopproduct/view', array(
			'id'=>$this->id,
			'alias'=>$this->alias,
			'affiliate_id'=>Yii::app()->user->id
		));
	}
	
	//get image default
	public function getImage_default()
	{
		if(strpos($this->image,'http')===0)
			return $this->image;
		return ROOT_URL.'/data/images/'.$this->image;
	}
	
	
	public function getPercent_price()
	{
		if($this->featured == 1)
		{
			if(!empty($this->price_market) && !empty($this->price_flashsale) && ($this->price_flashsale < $this->price_market ))
				return ceil((100 - (($this->price_flashsale/$this->price_market)*100)));
		}else{
			
			if(!empty($this->price_market) && !empty($this->price) && ($this->price < $this->price_market ))
				return ceil((100 - (($this->price/$this->price_market)*100)));
		}
		
		return null;
	}
	
	public function getPricelist()
	{
		$prices  = $this->prices;
		$prices_unit = $this->prices_unit;
		$arr = array();
		if(!empty($prices)){
			
			$prices  = CJSON::decode($prices);
			$prices_unit = CJSON::decode($prices_unit);
			foreach($prices as $key=>$price){
				$a['text'] = $price.' '.$this->currency.' / '.(isset($prices_unit[$key])?$prices_unit[$key]:'');
				$a['price'] = Helper::getNumberInString($price);
				$a['unit'] = (isset($prices_unit[$key])?$prices_unit[$key]:'');
				$arr[] = $a;
			}
			
			
		}
		return $arr;
	}
	
	/**
	 * This is invoked when a record is populated with data from a find() call.
	 */
	protected function afterFind()
	{
		parent::afterFind();
		if($this->price == 0)
		{
			$sql_min = " = $this->id";
			
			$this->pricemin = Yii::app()->db->createCommand("SELECT MIN(price) FROM {{shop_variant_list}} WHERE product_id=:id")->queryScalar(array(':id'=>$this->id));
			$this->pricemax = Yii::app()->db->createCommand("SELECT MAX(price) FROM {{shop_variant_list}} WHERE product_id=:id")->queryScalar(array(':id'=>$this->id));

		}
		/* $lang = ShopProductLang::model()->find(array('condition'=>'post_id = '.$this->id." AND language = '".Yii::app()->language."' "));
		if($lang){
			$this->title = $lang->title;
			if(!empty($lang->introtext))
				$this->introtext = $lang->introtext;
			if(!empty($lang->content))
				$this->content = $lang->content;
			if(!empty($lang->promotion))
				$this->promotion = $lang->promotion;
				
				
			if(!empty($lang->metakey))
				$this->metakey = $lang->metakey;
			if(!empty($lang->metadesc))
				$this->metadesc = $lang->metadesc;
		} */
	}
	
	public function getTagLinks()
	{
		$links=array();
		foreach(ShopTag::string2array($this->tags) as $tag)
			$links[]=CHtml::link(CHtml::encode($tag), array('shopproduct/index', 'tag'=>$tag),array('title'=>$tag));
		return $links;
	}

}
