<?php 
class Order extends CFormModel
{
	public $id =0;
	public $product_catid = 0;
	public $title = null;
	public $alias = null;
	public $image = null;
	public $price = 0;
	public $price_market = 0;
	public $currency = 'VND';
	public $qty = null;
	public $color = null;
	public $size = null;
	public $link = null;
	public $link_order = null;
	public $keyitem = '';
	public $affid = 0;
	
	/**
	 * Declares attribute labels.
	 */
	public function attributeLabels()
	{
		return array(
			'id' => 'ID Product',
			'title' => 'Title',
			'alias' => 'Alias',
			'image' => 'Image',
			'price' => 'Price',
			'price_market' => 'Price market',
			'currency' => 'Currency',
			'qty' => 'Qty',
			'color' => 'Color',
			'size' => 'Size',
			'link'=>'Link',
			'link_order'=>'Link Order',
			'affid'=>'Aff ID',
		);
	}
	
	
}
 ?>