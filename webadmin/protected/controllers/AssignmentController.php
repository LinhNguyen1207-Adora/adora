<?php

class AssignmentController extends Controller
{
	/**
	* @property RAuthorizer
	*/
	private $_authorizer;
	
	/**
	* Initializes the controller.
	*/
	public function init()
	{
		$this->_authorizer = Yii::app()->getAuthManager();
	}
	
	public function actionIndex()
	{
		$this->pageTitle = At::lang('Assignments');
		// Create a data provider for listing the users
		$dataProvider = new AssignmentDataProvider('User',array(
			'criteria'=>array(
				'condition'=>'username <> "admin" AND usertype=1 AND block = 0',
			),
			'pagination'=>array(
				'pageSize'=>50,
			),
		));

		// Render the view
		$this->render('index', array(
			'dataProvider'=>$dataProvider,
		));
		
		//$this->render('index');
	}
	/**
	* Returns a link labeled with the username pointing to the users assignments.
	* @return string the link markup.
	*/
	public function getAssignmentNameLink($data,$row)
	{
		return CHtml::link($data->name, array('assignment/user', 'id'=>$data->id));
	}
	/**
	* Displays the authorization assignments for an user.
	*/
	public function actionUser()
	{
		// Create the user model and attach the required behavior
		$userClass = 'User';
		$model = CActiveRecord::model($userClass)->findByPk($_GET['id']);
//		$this->_authorizer->attachUserBehavior($model);

		$assignedItems = $this->_authorizer->getAuthItems(null, $model->id);
		$assignments = array_keys($assignedItems);
		
	 	// Make sure we have items to be selected
		$assignSelectOptions = Permission::getAuthItemSelectOptions(null, $assignments);
	//	$assignSelectOptions = Permission::excludeInvalidAuthItems($assignSelectOptions,null,$assignments);
		
		if( $assignSelectOptions!==array() )
		{
			$formModel = new AssignmentForm();

		    // Form is submitted and data is valid, redirect the user
		    if( isset($_POST['AssignmentForm'])===true )
			{
				$formModel->attributes = $_POST['AssignmentForm'];
				if( $formModel->validate()===true )
				{
					// Update and redirect
					$this->_authorizer->assign($formModel->itemname, $model->id);
					$item = $this->_authorizer->getAuthItem($formModel->itemname);
				//	$item = $this->_authorizer->attachAuthItemBehavior($item);

					Yii::app()->user->setFlash('success',
						At::lang('Permission :name assigned.','permission', array(':name'=>$item->getName()))
					);

					$this->redirect(array('assignment/user', 'id'=>$model->id));
				}
			}
		}
		// No items available
		else
		{
		 	$formModel = null;
		}
		 

		// Create a data provider for listing the assignments
		$dataProvider = new AuthItemDataProvider('assignments', array(
			'userId'=>$model->id,
		));

		// Render the view
		$this->render('user', array(
			'model'=>$model,
			'dataProvider'=>$dataProvider,
			'formModel'=>$formModel,
			'assignSelectOptions'=>$assignSelectOptions,
		));
	}
	
	/**
	* Returns the markup for the revoke assignment link.
	* @return string the markup.
	*/
	public function getRevokeAssignmentLink($data,$row)
	{
		return CHtml::linkButton(At::lang('Revoke','permission'), array(
			'submit'=>array('assignment/revoke', 'id'=>$_GET['id'], 'name'=>urlencode($data->name)),
			'class'=>'revoke-link',
			'csrf'=>Yii::app()->request->enableCsrfValidation,
		));
	}
	
	/**
	* Revokes an assignment from an user.
	*/
	public function actionRevoke()
	{
		// We only allow deletion via POST request
		if( Yii::app()->request->isPostRequest===true )
		{
			$itemName = $this->getItemName();
			
			// Revoke the item from the user and load it
			$this->_authorizer->revoke($itemName, $_GET['id']);
			$item = $this->_authorizer->getAuthItem($itemName);
		//	$item = $this->_authorizer->attachAuthItemBehavior($item);

			// Set flash message for revoking the item
			Yii::app()->user->setFlash('success',
				At::lang('Permission :name revoked.','permission', array(':name'=>$item->name))
			);

			// if AJAX request, we should not redirect the browser
			if( isset($_POST['ajax'])===false )
				$this->redirect(array('assignment/user', 'id'=>$_GET['id']));
		}
		else
		{
			throw new CHttpException(400, At::lang('Invalid request. Please do not repeat this request again.','permission'));
		}
	}
	
	/**
	* @return string the item name or null if not set.
	*/
	public function getItemName()
	{
		return isset($_GET['name'])===true ? urldecode($_GET['name']) : null;
	}
	
	// Uncomment the following methods and override them if needed
	/*
	public function filters()
	{
		// return the filter configuration for this controller, e.g.:
		return array(
			'inlineFilterName',
			array(
				'class'=>'path.to.FilterClass',
				'propertyName'=>'propertyValue',
			),
		);
	}

	public function actions()
	{
		// return external action classes, e.g.:
		return array(
			'action1'=>'path.to.ActionClass',
			'action2'=>array(
				'class'=>'path.to.AnotherActionClass',
				'propertyName'=>'propertyValue',
			),
		);
	}
	*/
}