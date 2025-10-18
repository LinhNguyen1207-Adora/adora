<?php

/**

 * CGridView class file.

 *

 * @author Tran Anh <anhtranit@gmail.com>

 * @link http://www.trananhit.com/

 * @copyright Copyright &copy; 2013 me

 * @license http://www.trananhit.com/

 */

Yii::import('zii.widgets.grid.CGridView');



class AtCGridView extends CGridView

{

	//the CSS class name for the container of all data item display

	public $itemsCssClass = 'table table-bordered table-striped table-hover with-check';

	

	// No load file css display for gridview

	public $cssFile = '';

	

	// disable ajax update gridview

	public $ajaxUpdate  = true;

	

	//pagination

	public $pagerCssClass = 'row-fluid  control-group mt15';

	public $pager = array(

				'class'=>'AtLinkListPager',

		  );

	public function init()

	{

		parent::init();

		Yii::app()->clientScript->registerCoreScript('jquery.ui');

		Yii::app()->clientScript->registerScript('AtCGridView', "

			

				

		");

		Yii::app()->clientScript->registerCss('AtCGridView', "

			table.attable thead tr th a{ color:white;}

				

		");

	}

	

	public function renderTableHeader()

	{

		if(!$this->hideHeader)

		{

			echo "<thead>\n";

	

			if($this->filterPosition===self::FILTER_POS_HEADER)

				$this->renderFilter();

	

			echo "<tr>\n";

			foreach($this->columns as $column)

				$column->renderHeaderCell();

			echo "</tr>\n";

	

			if($this->filterPosition===self::FILTER_POS_BODY)

				$this->renderFilter();

	

			echo "</thead>\n";

		}

		else if($this->filter!==null && ($this->filterPosition===self::FILTER_POS_HEADER || $this->filterPosition===self::FILTER_POS_BODY))

		{

			echo "<thead>\n";

			$this->renderFilter();

			echo "</thead>\n";

		}

	} 



	public function renderItems()

	{

		echo CHtml::beginForm($action='',$method='post',$htmlOptions=array('name'=>'adminForm','id'=>'adminForm'));

		if($this->dataProvider->getItemCount()>0 || $this->showTableOnEmpty)

		{

			echo "<table class=\"{$this->itemsCssClass}\">\n";

			$this->renderTableHeader();

			ob_start();

			$this->renderTableBody();

			$body=ob_get_clean();

			$this->renderTableFooter();

			echo $body; // TFOOT must appear before TBODY according to the standard.

			echo "</table>";

		}

		else

			$this->renderEmptyText();

		echo '<input type="hidden" name="boxchecked" value="0">';

		echo CHtml::endForm();

	} 

	  public function renderTableRow($row)

	  {

		  $data=$this->dataProvider->data[$row];

		  

	 		 if($this->rowCssClassExpression!==null)

					  echo '<tr class="'.$this->evaluateExpression($this->rowCssClassExpression,array('row'=>$row)).'" id="sort_'.$data->id.'">';

			  else if(is_array($this->rowCssClass) && ($n=count($this->rowCssClass))>0)

					  echo '<tr class="'.$this->rowCssClass[$row%$n].'" id="sort_'.$data->id.'">';

			  else

					  echo '<tr id="sort_'.$data->id.'">';

			  foreach($this->columns as $column)

					  $column->renderDataCell($row);

			  echo "</tr>\n";

			  

	  }



	



} 

