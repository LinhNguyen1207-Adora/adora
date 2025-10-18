<?php
 
Yii::import('zii.widgets.CMenu');
class LightMenu extends CMenu {
 
 
    public $activateItemsOuter = true;
 
    //need to include this for our function to run
    public function run()
	{
		   $this->renderMenu($this->items);
	} 
 
    protected function renderMenuRecursive($items)
	{
		$count=0;
		$n=count($items);
		foreach($items as $item)
		{
			$count++;
			$options=isset($item['itemOptions']) ? $item['itemOptions'] : array();
			$class=array();
			if($item['active'] && $this->activeCssClass!='')
				$class[]=$this->activeCssClass;
			if($count===1 && $this->firstItemCssClass!='')
				$class[]=$this->firstItemCssClass;
			if($count===$n && $this->lastItemCssClass!='')
				$class[]=$this->lastItemCssClass;
			if($class!==array())
			{
				if(empty($options['class']))
					$options['class']=implode(' ',$class);
				else
					$options['class'].=' '.implode(' ',$class);
			}
	
			echo CHtml::openTag('li', $options);
	
			$menu=$this->renderMenuItem($item);
			if(isset($this->itemTemplate) || isset($item['template']))
			{
				$template=isset($item['template']) ? $item['template'] : $this->itemTemplate;
				echo strtr($template,array('{menu}'=>$menu));
			}
			else
				echo $menu;
	
			if(isset($item['items']) && count($item['items']))
			{
				echo "\n".CHtml::openTag('ul',isset($item['submenuOptions']) ? $item['submenuOptions'] : $this->submenuHtmlOptions)."\n";
				$this->renderMenuRecursive($item['items']);
				echo CHtml::closeTag('ul')."\n";
			}
	
			echo CHtml::closeTag('li')."\n";
		}
	}
	
	protected function renderMenuItem($item)
	{
		if(isset($item['url']))
		{
		//	$label=$this->linkLabelWrapper===null ? $item['label'] : '<'.$this->linkLabelWrapper.'>'.$item['label'].'</'.$this->linkLabelWrapper.'>';
			$label = $item['label'] ;
			$i_class = null;
			$span_class = null;
			if(isset($item['linkOptions'])){
				if(isset($item['linkOptions']['icon'])){
					$i_class = $item['linkOptions']['icon'];
					unset($item['linkOptions']['icon']);
				}
				
				if(isset($item['linkOptions']['classWrapper'])){
					$span_class = $item['linkOptions']['classWrapper'];
					unset($item['linkOptions']['classWrapper']);
				}
				
			}
			$label = '<span class="'.$span_class.'">'.$label.'</span>';
			if($i_class)
				$label = '<i class="fa '.$i_class.'"></i>'.$label;
				
			$arrow = '';
			if(isset($item['items']) && count($item['items']))
			{
				$arrow .='<span class="arrow"></span>';	
			}
			
			return CHtml::link($label,$item['url'],isset($item['linkOptions']) ? $item['linkOptions'] : array()).$arrow;
		}
		else
			return CHtml::tag('span',isset($item['linkOptions']) ? $item['linkOptions'] : array(), $item['label']);
	} 
 
}
 
 
?>