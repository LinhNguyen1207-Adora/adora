<?php
class login extends LightModule
{
	protected function renderContent()
	{
		$isguest = Yii::app()->user->isGuest;
		$model=new UserLoginForm;
	    $this->render(trim($this->params->get('layout','frm')),array('model'=>$model,'isguest'=>$isguest));
		
	}
}