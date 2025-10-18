<?php
/**
 * This is the template for generating a controller class file.
 * The following variables are available in this template:
 * - $this: the ControllerCode object
 */
?>
<?php echo "<?php\n"; ?>

class <?php echo $this->controllerClass; ?> extends <?php echo $this->baseClass."\n"; ?>
{
	public function init()
	{
		parent::init();
		Yii::app()->user->setReturnUrl(Yii::app()->request->requestUri);
	}
	
<?php foreach($this->getActionIDs() as $action): ?>
	public function action<?php echo ucfirst($action); ?>()
	{
    	$menuParams = $this->menuParams;
        if($menuParams->get('pagetitle')){
			$this->pageTitle = CHtml::encode($menuParams->get('pagetitle'));
		}
    
		$this->render('<?php echo $action; ?>',array(
        	'showpagetitle'=>$menuParams->get('showpagetitle',1),
			'pageheading'=>$menuParams->get('pageheading',$this->pageTitle),
			'pageclass'=>$menuParams->get('pageclass','<?php echo str_replace('Controller','',$this->controllerClass).'-page-'. $action; ?>'),
			'num_columns'=>$menuParams->get('num_columns',1),
			'num_words'=>$menuParams->get('num_words',50),
        ));
	}

<?php endforeach; ?>

}