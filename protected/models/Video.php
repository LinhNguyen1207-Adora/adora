<?php

/**
 * This is the model class for table "{{videos}}".
 *
 * The followings are the available columns in table '{{videos}}':
 * @property integer $id
 * @property string $title
 * @property string $alias
 * @property integer $catid
 * @property integer $state
 * @property string $filename
 * @property string $file_ext
 * @property string $file_type
 * @property string $source_file
 * @property string $source_url
 * @property string $image
 * @property string $content
 * @property string $params
 */
class Video extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return '{{videos}}';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('title, alias, catid, state, filename, file_ext, file_type, source_file, source_url, image, content, params', 'required'),
			array('catid, state', 'numerical', 'integerOnly'=>true),
			array('title, alias', 'length', 'max'=>255),
			array('filename, file_type, source_file, source_url, image', 'length', 'max'=>128),
			array('file_ext', 'length', 'max'=>10),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, title, alias, catid, state, filename, file_ext, file_type, source_file, source_url, image, content, params', 'safe', 'on'=>'search'),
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
			'title' => 'Title',
			'alias' => 'Alias',
			'catid' => 'Catid',
			'state' => 'State',
			'filename' => 'Filename',
			'file_ext' => 'File Ext',
			'file_type' => 'File Type',
			'source_file' => 'Source File',
			'source_url' => 'Source Url',
			'image' => 'Image',
			'content' => 'Content',
			'params' => 'Params',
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
		$criteria->compare('title',$this->title,true);
		$criteria->compare('alias',$this->alias,true);
		$criteria->compare('catid',$this->catid);
		$criteria->compare('state',$this->state);
		$criteria->compare('filename',$this->filename,true);
		$criteria->compare('file_ext',$this->file_ext,true);
		$criteria->compare('file_type',$this->file_type,true);
		$criteria->compare('source_file',$this->source_file,true);
		$criteria->compare('source_url',$this->source_url,true);
		$criteria->compare('image',$this->image,true);
		$criteria->compare('content',$this->content,true);
		$criteria->compare('params',$this->params,true);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return Video the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}
}
