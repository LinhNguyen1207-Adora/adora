<?php



/**

 * This is the model class for table "{{shop_images}}".

 *

 * The followings are the available columns in table '{{shop_images}}':

 * @property integer $id

 * @property integer $product_id

 * @property string $image

 * @property integer $state

 * @property string $created

 * @property string $name

 * @property integer $ordering

 */

class ShopImage extends CActiveRecord

{

	/**

	 * @return string the associated database table name

	 */

	public function tableName()

	{

		return '{{shop_images}}';

	}



	/**

	 * @return array validation rules for model attributes.

	 */

	public function rules()

	{

		// NOTE: you should only define rules for those attributes that

		// will receive user inputs.

		return array(

			array('image', 'required'),

			array('product_id, state, ordering', 'numerical', 'integerOnly'=>true),

			array('image, name', 'length', 'max'=>128),

			array('product_id, image, state, created, name, ordering','safe'),

			// The following rule is used by search().

			// @todo Please remove those attributes that should not be searched.

			array('id, product_id, image, state, created, name, ordering', 'safe', 'on'=>'search'),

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

			'id' => At::lang('ID','ShopImage'),

			'product_id' => At::lang('Product','ShopImage'),

			'image' => At::lang('Image','ShopImage'),

			'state' => At::lang('State','ShopImage'),

			'created' => At::lang('Created','ShopImage'),

			'name' => At::lang('Name','ShopImage'),

			'ordering' => At::lang('Ordering','ShopImage'),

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

		$criteria->compare('product_id',$this->product_id);

		$criteria->compare('image',$this->image,true);

		$criteria->compare('state',$this->state);

		$criteria->compare('created',$this->created,true);

		$criteria->compare('name',$this->name,true);

		$criteria->compare('ordering',$this->ordering);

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

	 * @return ShopImage the static model class

	 */

	public static function model($className=__CLASS__)

	{

		return parent::model($className);

	}

	//get image wate mark
	public function getimagemark()
	{
		$path = ROOT_PATH.DS.'data'.DS.'images'.DS;
		$img = $this->image;
		
		if(empty($img))
			return '';
		$file_path = $path.$img;
		
				
		if(file_exists(str_replace('/',DS,$file_path)))
			return $img;
		else{
			
			$product_watermark = At::cf()->get('product_watermark');
			$watermark_image = At::cf()->get('watermark_image');
			Yii::import('application.vendors.*');
			include_once "class.upload.php";
			$arr = explode('/',$img);
			$folder = $arr[0];
			$filename = $arr[1];
			$origin_file = ROOT_PATH.DS.'data'.DS.'origin'.DS.'images'.DS.$img;
			
			
			
			if(file_exists(str_replace('/',DS,$origin_file))){
				$path_mark = ROOT_PATH.DS.'data'.DS.'images'.DS.$folder;
				$img_mark = new Upload($origin_file);
				
				if ($img_mark->uploaded) {
					$img_mark->image_resize          = true;
					$img_mark->image_ratio_fill      = true;
					$img_mark->image_x               = 520;
					$img_mark->image_y               = 520;
					if($product_watermark && file_exists(str_replace('/',DS,ROOT_PATH.DS.$watermark_image))){
						$img_mark->image_watermark       = str_replace('/',DS,ROOT_PATH.DS.$watermark_image);
						$img_mark->image_watermark_position = 'TR';
					}
					
					
					$img_mark->Process($path_mark);
				}
				
			
			}
			
			
		}
		
		return $img;
	}
    

}

