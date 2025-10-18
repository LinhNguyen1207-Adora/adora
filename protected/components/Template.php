<?php
class Template
{
	
	/*  function load module */
	public static function loadModule($position,$showtitle = true)
	{
		//set position
		$result = null;
		$itemId = (int)Yii::app()->request->getParam('itemId');
		
		
		//view single position
		if(isset($_GET['atpl']) && $_GET['atpl']==1){
			echo '<div style="border: 1px dotted red;text-align: center;z-index: 9999;background: rgba(255, 0, 0, 0.07);">'.((isset(Yii::app()->params->positions[$position]))?Yii::app()->params->positions[$position]:'Not found config: '.$position).'</div>';
			return;
		}
		//begin view position
		if(isset($_GET['atpl']) && $_GET['atpl']==2){
			echo '<div style="border: 1px dotted red;z-index: 9999;">';
			echo '<div style="border: 1px dotted red;text-align: center;z-index: 9999;background: rgba(255, 0, 0, 0.07);">'.((isset(Yii::app()->params->positions[$position]))?Yii::app()->params->positions[$position]:'Not found config: '.$position).'</div>';
		}
		
		$modules = Yii::app()->db->createCommand()
				->select('*')
				->from('{{modules}} m')
				->leftJoin('{{modules_menu}} mm','mm.moduleid = m.id ')
				->where(" m.published = 1 AND m.position = '$position' AND mm.menuid in (0,$itemId)")
				->order('m.ordering asc')
				->queryAll();
		
		foreach($modules as $module){
			$module = (object)$module;
			$registry = new LRegistry();
			$registry->loadJson($module->params);
			$optoins = array('moduleid'=>$module->id,'title'=>$module->title,'content'=>$module->content,'ordering'=>$module->ordering,'position'=>$module->position,'published'=>$module->published,'module'=>$module->module,'showtitle'=>($showtitle)?$module->showtitle:$showtitle,'params'=>$registry,'language'=>$module->language);
			$result .=Yii::app()->controller->widget('application.widgets.'.$module->module.'.'.$module->module,$optoins,true);
		}  

		echo $result;
		
		//begin view position
		if(isset($_GET['atpl']) && $_GET['atpl']==2){
			echo '<div>';
		}
	}
	
	/*  function return count module in position */
	public static function countModule($condition)
	{
		if(isset($_GET['atpl'])){
			if($_GET['atpl']==2 || $_GET['atpl']==1)
				return 1;
		}
		
		$operators = '(\+|\-|\*|\/|==|\!=|\<\>|\<|\>|\<=|\>=|and|or|xor)';
		$words = preg_split('# ' . $operators . ' #', $condition, null, PREG_SPLIT_DELIM_CAPTURE);
		
		$itemId = (int)Yii::app()->request->getParam('itemId');
		for ($i = 0, $n = count($words); $i < $n; $i += 2)
		{
			$position = strtolower($words[$i]);
			$counts = Yii::app()->db->createCommand()
				->select('count(*)')
				->from('{{modules}} m')
				->leftJoin('{{modules_menu}} mm','mm.moduleid = m.id ')
				->where(" m.published = 1 AND m.position = '$position' AND mm.menuid in (0,$itemId)")
				->queryScalar();
			$words[$i] = $counts;
		}
		$str = 'return ' . implode(' ', $words) . ';';
		return eval($str);
	}
}