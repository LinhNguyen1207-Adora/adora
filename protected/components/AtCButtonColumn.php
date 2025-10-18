<?php
/**
 * CCheckBoxColumn class file.
 *
 * @author Qiang Xue <hide@address.com>
 * @link http://www.yiiframework.com/
 * @copyright Copyright &copy; 2008-2011 Yii Software LLC
 * @license http://www.yiiframework.com/license/
 */

class AtCButtonColumn extends CButtonColumn
{
	// text header show
	public $header = 'Actions';
	public $headerHtmlOptions = array('style'=>'width:100px;text-align: right;','class'=>'header-action hidden-xs');
	//the template that is used to render the content 
	public $template='{update}{view}{delete}';
	
	//config update
	public $updateButtonImageUrl = '<i class="fa fa-edit"></i>';
	public $updateButtonOptions = array(
										"class"=>"update btn btn-warning btn-xs tip-bottom",
										"rel"=>"tooltip",
										"data-placement"=>"left",
										"data-original-title"=>"Edit"
									);
	
	//config view button
	public $viewButtonImageUrl ='<i class="fa fa-glass"></i>';
	public $viewButtonOptions  = array(
										"class"=>"view btn btn-success btn-xs tip-bottom",
										"rel"=>"tooltip",
										"data-placement"=>"top",
										"data-original-title"=>"View"
									);
	//config delete button
	public $deleteButtonImageUrl ='<i class="fa fa-trash-o"></i>';
	public $deleteButtonOptions  = array(
										"class"=>"delete btn btn-danger btn-xs tip-bottom",
										"rel"=>"tooltip",
										"data-placement"=>"bottom",
										"data-original-title"=>"Delete"
									);

	
	public function init()
	{
		parent::init();
		$this->htmlOptions['class'] =  $this->htmlOptions['class'].' text-center hidden-xs';
	//	$ajax['url'] = Yii::app()->createUrl('');
	//	$ajax['type'] = 'post';
	//	$ajax['data'] = array('pagesize'=>'js:this.value');
	//	$ajax['success'] = 'js:function(html){location.reload();}';
	//	$this->header = CHtml::dropdownList('pagesize',Yii::app()->params['pageSize'],array(5=>5,10=>10,20=>20,30=>30,50=>50,100=>100,200=>200,500=>500,1000=>1000,999999=>At::lang('Show All')),array('class'=>'form-control input-sm','rel'=>'tooltip','title'=>At::lang('Display item on page'),'style'=>'width:60px;'));
		$this->header = '<div class="text-center">Chức năng</div>';
	}

	protected function renderButton($id,$button,$row,$data)
	{
		if (isset($button['visible']) && !$this->evaluateExpression($button['visible'],array('row'=>$row,'data'=>$data)))
			  return;
		$label=isset($button['label']) ? $button['label'] : $id;
		$url=isset($button['url']) ? $this->evaluateExpression($button['url'],array('data'=>$data,'row'=>$row)) : '#';
		$options=isset($button['options']) ? $button['options'] : array();
		if(!isset($options['title']))
			$options['title']=$label;
		if(isset($button['imageUrl']) && is_string($button['imageUrl']))
			echo CHtml::link($button['imageUrl'],$url,$options);
		else
			echo CHtml::link($label,$url,$options);
	}
	
	protected function renderDataCellContent($row,$data)
	{
		$tr=array();
		ob_start();
		foreach($this->buttons as $id=>$button)
		{
			$this->renderButton($id,$button,$row,$data);
			$tr['{'.$id.'}']=ob_get_contents();
			ob_clean();
		}
		ob_end_clean();
		echo '<div class="btn-group">'.strtr($this->template,$tr).'</div>';
	} 
}