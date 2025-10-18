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
 */
class Content extends CActiveRecord
{
	private $_oldTags;
	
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
			array('alias','alias'),
			array('alias', 'unique', 'message' => At::lang("This alias name already exists.")),
			array('catid, created_by, modified_by, checked_out, version, access, hits', 'length', 'max'=>10),
			array('attribs', 'length', 'max'=>5120),
			array('language', 'length', 'max'=>7),
			array('xreference', 'length', 'max'=>50),
			array('tags', 'length', 'max'=>200),
			array('introtext, fulltext, created, modified, checked_out_time, publish_up, publish_down, images, urls, attribs, metakey, metadesc, metadata, language, xreference, params', 'safe'),
			array('fulltext, urls, attribs, metadata, language, xreference, params, images, metakey, metadesc, tags','default','value'=>''),
			array('created, modified, checked_out_time, publish_up, publish_down','default','value'=>date('Y-m-d H:i:s')),
			// The following rule is used by search().
			// Please remove those attributes that should not be searched.
			array('id, title, alias, introtext, fulltext, state, catid, created, created_by, created_by_alias, modified, modified_by, checked_out, checked_out_time, publish_up, publish_down, images, urls, attribs, version, ordering, metakey, metadesc, access, hits, metadata, featured, language, xreference', 'safe', 'on'=>'search'),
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
			'category'=>array(self::BELONGS_TO,'Categories','catid'),
		);
	}
	/**
	 * @return array customized attribute labels (name=>label)
	 */
	public function attributeLabels()
	{
		return array(
			'id' => At::lang('ID','Content'),
			'title' => At::lang('Title','Content'),
			'alias' => At::lang('Alias','Content'),
			'introtext' => At::lang('Introtext','Content'),
			'fulltext' => At::lang('Fulltext','Content'),
			'state' => At::lang('State','Content'),
			'catid' => At::lang('Catid','Content'),
			'created' => At::lang('Created','Content'),
			'created_by' => At::lang('Created By','Content'),
			'created_by_alias' => At::lang('Created By Alias','Content'),
			'modified' => At::lang('Modified','Content'),
			'modified_by' => At::lang('Modified By','Content'),
			'checked_out' => At::lang('Checked Out','Content'),
			'checked_out_time' => At::lang('Checked Out Time','Content'),
			'publish_up' => At::lang('Publish Up','Content'),
			'publish_down' => At::lang('Publish Down','Content'),
			'images' => At::lang('Images','Content'),
			'urls' => At::lang('Urls','Content'),
			'attribs' => At::lang('Attribs','Content'),
			'version' => At::lang('Version','Content'),
			'ordering' => At::lang('Ordering','Content'),
			'metakey' => At::lang('Metakey','Content'),
			'metadesc' => At::lang('Metadesc','Content'),
			'access' => At::lang('Access','Content'),
			'hits' => At::lang('Hits','Content'),
			'metadata' => At::lang('Metadata','Content'),
			'featured' => At::lang('Featured','Content'),
			'language' => At::lang('Language','Content'),
			'xreference' => At::lang('Xreference','Content'),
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
		At::user()->setState('category_current',$this->catid);
		$criteria=new CDbCriteria;
		$criteria->compare('id',$this->id,true);
		$criteria->compare('title',$this->title,true);
		$criteria->compare('alias',$this->alias,true);
		$criteria->compare('introtext',$this->introtext,true);
		$criteria->compare('fulltext',$this->fulltext,true);
		$criteria->compare('state',$this->state);
		$criteria->compare('catid',$this->catid,true);
		$criteria->compare('created',$this->created,true);
		$criteria->compare('created_by',$this->created_by,true);
		$criteria->compare('created_by_alias',$this->created_by_alias,true);
		$criteria->compare('modified',$this->modified,true);
		$criteria->compare('modified_by',$this->modified_by,true);
		$criteria->compare('checked_out',$this->checked_out,true);
		$criteria->compare('checked_out_time',$this->checked_out_time,true);
		$criteria->compare('publish_up',$this->publish_up,true);
		$criteria->compare('publish_down',$this->publish_down,true);
		$criteria->compare('images',$this->images,true);
		$criteria->compare('urls',$this->urls,true);
		$criteria->compare('attribs',$this->attribs,true);
		$criteria->compare('version',$this->version,true);
		$criteria->compare('ordering',$this->ordering);
		$criteria->compare('metakey',$this->metakey,true);
		$criteria->compare('metadesc',$this->metadesc,true);
		$criteria->compare('access',$this->access,true);
		$criteria->compare('hits',$this->hits,true);
		$criteria->compare('metadata',$this->metadata,true);
		$criteria->compare('featured',$this->featured);
		$criteria->compare('language',$this->language,true);
		$criteria->compare('xreference',$this->xreference,true);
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
		
				$this->created=$this->checked_out_time = $this->publish_up = $this->publish_down= $this->modified=date('Y-m-d H:i:s');
				$this->created_by=Yii::app()->user->id;
				$this->created_by_alias=Yii::app()->user->name;
			}
			else
			{
				
			/* 	$old = Content::model()->findByPk($this->id);
				$c_old = $old->introtext.'<hr class="clear" />'.$old->fulltext;
				$c_new = $this->introtext.'<hr class="clear" />'.$this->fulltext;
				$diff = CJSON::encode(array_diff($this->attributes,$old->attributes));
				ContentLogs::model()->addData(array('contentid'=>$this->id,'content_old'=>$c_old,'content_new'=>$c_new,'content_diff'=>$diff)); */
				$this->checked_out_time = $this->publish_up = $this->publish_down= $this->modified=date('Y-m-d H:i:s');
				$this->modified=date('Y-m-d H:i:s');
				$this->modified_by=Yii::app()->user->id;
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
		$this->_oldTags=$this->tags;
	}
	/**
	 * This is invoked after the record is saved.
	 */
	protected function afterSave()
	{
		parent::afterSave();
		TagContent::model()->updateFrequency($this->_oldTags, $this->tags);
	}
	
	/**
	 * This is invoked after the record is deleted.
	 */
	protected function afterDelete()
	{
		parent::afterDelete();
		TagContent::model()->updateFrequency($this->tags, '');
	}
	
	public static function loadMenuContent($name,$default,$option){
		$article_id = (int)$default;
		$title = '';
		$model = Content::model()->findByPk($article_id);
		if($model)
			$title = $model->title;
		
		$ajax['url'] = Yii::app()->createUrl('content/addnew');
			$ajax['type'] = 'post';
			$ajax['dataType'] = 'json';
			$ajax['data'] = array('title'=>'js:newname');
			$ajax['success'] = 'js:function(data){
				if(data.error == 1){
					alert(data.html);
				}else{
					$("#articletitle").val(data.title);
					$("#articleid").val(data.id);
				}
			}';	
			
		echo '<div class="row">';
		echo '<div class="col-md-8" style="padding-right: 0px;">';
		echo '<input type="text" id="articletitle" readonly class="form-control" name="params[title]" value="'.$title.'">';
		echo '<input type="hidden" id="articleid"  name="'.$name.'" value="'.$article_id.'" >';
		echo '</div>';
		echo '<div class="col-md-4">';
		echo '<a id="loadselectarticle" href="'.At::url('content/selectarticlemenu').'" class="btn btn-info">Chọn</a> ';
		echo '</div>';
		echo '<div class="col-md-12">';
		echo ' <a class="btn btn-warning btn-xs" onClick="addNewArticle();">'.At::lang('Add new article').'</a>';
		echo '</div>';
		echo '</div>';
		echo '<script>
		function insertSelectArticle(id,title){
			parent.jQuery.magnificPopup.close();
			$("#articletitle").val(title);
			$("#articleid").val(id);
			
		}
		function addNewArticle(){
			var newname=prompt("'.At::lang('Please. Enter article title').'","'.At::lang('New name').'");
			if (newname!=null)
			{
				'.CHtml::ajax($ajax).'
			}
		}
		</script>';
	}
	
	public function getCategories(){
		if($this->isNewRecord)
			return array();
		
		$orthers = Yii::app()->db->createCommand("SELECT category_id  FROM {{content_category}} WHERE content_id = ".$this->id)->queryAll();
		$options = array();
		foreach($orthers as $item){
			$options[] = $item['category_id'];
		}
		return $options;
		
	}
	
}