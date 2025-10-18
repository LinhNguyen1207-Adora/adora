<?php

class AuthItemController extends Controller
{
	/**
	* @property Authorizer
	*/
	private $_authorizer;
	/**
	* @property CAuthItem the currently loaded data model instance.
	*/
	private $_model;

	/**
	* Initializes the controller.
	*/
	 public function init()
	{
		$this->_authorizer = Yii::app()->getAuthManager();
	}
	
	public function actionIndex()
	{
		$this->render('index');
	}

	/**
	* Displays the generator page.
	*/
	public function actionGenerate()
	{
		Yii::app()->user->returnUrl = $this->createUrl('authItem/generate');
		$generator = new ATrabcgenerator;
		
		// Createh the form model
		$model = new GenerateForm();
		
		// Form has been submitted
		if( isset($_POST['GenerateForm'])===true )
		{
			$model->attributes = $_POST['GenerateForm'];
			if( $model->validate()===true )
			{
				$items = array(
					'tasks'=>array(),
					'operations'=>array(),
				);

				// Get the chosen items
				foreach( $model->items as $itemname=>$value )
				{
					if( (bool)$value===true )
					{
						if( strpos($itemname, '*')!==false )
							$items['tasks'][] = $itemname;
						else
							$items['operations'][] = $itemname;
					}
				}

				// Add the items to the generator as tasks and operations and run the generator.
				$generator->addItems($items['tasks'], CAuthItem::TYPE_TASK);
				$generator->addItems($items['operations'], CAuthItem::TYPE_OPERATION);
				if( ($generatedItems = $generator->run())!==false && $generatedItems!==array() )
				{
					Yii::app()->user->setFlash('success','Authorization items created.');
					$this->redirect(array('authItem/generate'));
				}
			}
		} 
		// Get all items that are available to be generated
		$items = $generator->getControllerActions();
		
		// We need the existing operations for comparason
		$authItems = $this->_authorizer->getAuthItems(CAuthItem::TYPE_TASK);
		$authItems = CMap::mergeArray($authItems,$this->_authorizer->getAuthItems(CAuthItem::TYPE_OPERATION));
		
		$existingItems = array();
		foreach( $authItems as $itemName=>$item )
			$existingItems[ $itemName ] = $itemName;
			
		// Render the view
		$this->render('generate', array(
			'model'=>$model,
			'items'=>$items,
			'existingItems'=>$existingItems,
		));
	}
	
	/**
	* Displays the role management page.
	*/
	public function actionRoles()
	{
		 Yii::app()->user->returnUrl = $this->createUrl('authItem/roles');
		
		$dataProvider = new AuthItemDataProvider('roles', array(
			'type'=>CAuthItem::TYPE_ROLE,
		));

		// Render the view
		$this->render('roles', array(
			'dataProvider'=>$dataProvider,
		));
	}
	
	/**
	* Displays the operation management page.
	*/
	public function actionOperations()
	{
		//	Yii::app()->user->rightsReturnUrl = ;
		Yii::app()->user->returnUrl = $this->createUrl('authItem/operations');
		
		$dataProvider = new AuthItemDataProvider('operations', array(
			'type'=>CAuthItem::TYPE_OPERATION,
		));

		// Render the view
		$this->render('operations', array(
			'dataProvider'=>$dataProvider,
			
		));
	}
	/**
	* Returns the markup for the delete operation link.
	* @return string the markup.
	*/
	public function getDeleteOperationLink($data,$row)
	{
		return CHtml::linkButton(At::lang('Delete'), array(
			'submit'=>array('authItem/delete', 'name'=>urlencode($data->name)),
			'confirm'=>At::lang('Are you sure you want to delete this operation?'),
			'class'=>'delete-link',
			'csrf'=>Yii::app()->request->enableCsrfValidation,
		));
	}
	
	/**
	* Returns the markup for the delete task link.
	* @return string the markup.
	*/
	public function getDeleteTaskLink($data,$row)
	{
		return CHtml::linkButton(At::lang('Delete'), array(
			'submit'=>array('authItem/delete', 'name'=>urlencode($data->name)),
			'confirm'=>At::lang('Are you sure you want to delete this task?'),
			'class'=>'delete-link',
			'csrf'=>Yii::app()->request->enableCsrfValidation,
		));
	}

	/**
	* Returns the markup for the delete role link.
	* @return string the markup.
	*/
	public function getDeleteRoleLink($data,$row)
	{
		// We do not want to show the delete link for the superuser role.
		if( $data->name!=='Admin')
		{
			return CHtml::linkButton(At::lang('Delete'), array(
				'submit'=>array('authItem/delete', 'name'=>urlencode($data->name)),
				'confirm'=>At::lang('Are you sure you want to delete this role?','permission'),
				'class'=>'delete-link',
				'csrf'=>Yii::app()->request->enableCsrfValidation,
			));
		}
	}
	
	//link for update
	public function getGridNameLink($data,$row){
		$link =  CHtml::link($data->name,array('authItem/update', 'name'=>urlencode($data->name)));
		$childs =  $data->getChildren();
		if($count = count($childs)){
			$link .=' ['.$count.']';
		}
		return $link;
	}
	
	/**
	* Returns the link to update the item.
	* @return string the markup.
	*/
	public function getNameLink($data,$row)
	{
		return CHtml::link($data->name, array(
			'authItem/update',
			'name'=>urlencode($data->name),
		));
	}
	
	/**
	* Returns the markup for the remove child link.
	* @return string the markup.
	*/
	public function getRemoveChildLink($data,$row)
	{
		$parent_name = $this->getItemName();
		return CHtml::linkButton(At::lang('Remove','permission'), array(
			'submit'=>array('authItem/removeChild', 'name'=>urlencode($parent_name), 'child'=>urlencode($data->name)),
			'class'=>'remove-link',
			'csrf'=>Yii::app()->request->enableCsrfValidation,
		));
	}

	/**
	* Displays the Tasks management page.
	*/
	public function actionTasks()
	{
			Yii::app()->user->returnUrl = $this->createUrl('authItem/tasks');
		
		$dataProvider = new AuthItemDataProvider('tasks', array(
			'type'=>CAuthItem::TYPE_TASK,
		));

		// Render the view
		$this->render('tasks', array(
			'dataProvider'=>$dataProvider,
		));
	}
	
	/**
	 * Deletes an operation.
	 */
	public function actionDelete()
	{
		// We only allow deletion via POST request
		if( Yii::app()->request->isPostRequest===true )
		{
			$itemName = $this->getItemName();
			
			$authManager = Yii::app()->getAuthManager(); 
			// Load the item and save the name for later use
			$item = $authManager->getAuthItem($itemName);
		//	$item = $this->_authorizer->attachAuthItemBehavior($item);

			// Delete the item
			$authManager->removeAuthItem($itemName);

			// Set a flash message for deleting the item
			Yii::app()->user->setFlash('success',At::lang(':name deleted.','webadmin', array(':name'=>$item->name)));

			// If AJAX request, we should not redirect the browser
			if( isset($_POST['ajax'])===false )
				$this->redirect(Yii::app()->user->returnUrl); //array('authItem/permissions')
		}
		else
		{
			throw new CHttpException(400, At::lang('Invalid request. Please do not repeat this request again.'));
		}
	}
	/**
	* Removes a child from an authorization item.
	*/
	public function actionRemoveChild()
	{
		$authManager = Yii::app()->getAuthManager();
		
		// We only allow deletion via POST request
		if( Yii::app()->request->isPostRequest===true )
		{
			$itemName = $this->getItemName();
			$childName = $this->getChildName();
			
			// Remove the child and load it
			$authManager->removeItemChild($itemName, $childName);
			$child = $authManager->getAuthItem($childName);
		//	$child = $this->_authorizer->attachAuthItemBehavior($child);

			// Set a flash message for removing the child
			Yii::app()->user->setFlash('success',At::lang('Child :name removed.','permission', array(':name'=>$child->name)));

			// If AJAX request, we should not redirect the browser
			if( isset($_POST['ajax'])===false )
				$this->redirect(array('authItem/update', 'name'=>urlencode($itemName)));
		}
		else
		{
			throw new CHttpException(400, At::lang('Invalid request. Please do not repeat this request again.','permission'));
		}
	}
	
	/**
	* Creates an authorization item.
	* @todo add type validation.
	*/
	public function actionCreate()
	{
		$type = $this->getType();
		
		// Create the authorization item form
		$formModel = new AuthItemForm('create');

		if( isset($_POST['AuthItemForm'])===true )
		{
			$formModel->attributes = $_POST['AuthItemForm'];
			if( $formModel->validate()===true )
			{
				$authManager = Yii::app()->getAuthManager(); 
				if(empty($formModel->data))
					$formModel->data = NULL;
				if(empty($formModel->bizRule))
					$formModel->bizRule = NULL;
				// Create the item
				$item = $authManager->createAuthItem($formModel->name, $type, $formModel->description, $formModel->bizRule, $formModel->data);
				
			// 	$item = $this->_authorizer->attachAuthItemBehavior($item);

				// Set a flash message for creating the item
				Yii::app()->user->setFlash('success',At::lang(':name created.','permission', array(':name'=>$item->name)));

				// Redirect to the correct destination
				$this->redirect(Yii::app()->user->returnUrl);
			}
		}

		// Render the view
		$this->render('create', array(
			'formModel'=>$formModel,
		));
	}

	/**
	* Updates an authorization item.
	*/
	public function actionUpdate()
	{
		$authManager = Yii::app()->getAuthManager();
		// Get the authorization item
		$model = $this->loadModel();
		$itemName = $model->getName();
		
		// Create the authorization item form
		$formModel = new AuthItemForm('update');

		if( isset($_POST['AuthItemForm'])===true )
		{
			$formModel->attributes = $_POST['AuthItemForm'];
			if( $formModel->validate()===true )
			{
				// Update the item and load it
				$this->updateAuthItem($itemName, $formModel->name, $formModel->description, $formModel->bizRule, $formModel->data);
				$item = $this->_authorizer->getAuthItem($formModel->name);
//				$item = $this->_authorizer->attachAuthItemBehavior($item);

				// Set a flash message for updating the item
				Yii::app()->user->setFlash('success',At::lang(':name updated.','permission',array(':name'=>$item->name)));

				// Redirect to the correct destination
				$this->redirect(Yii::app()->user->returnUrl);
			}
		}
	
		$type = Permission::getValidChildTypes($model->type);
		$childSelectOptions = Permission::getParentAuthItemSelectOptions($model, $type);
		
 			
		if( $childSelectOptions!==array() )
		{
			$childFormModel = new AuthChildForm();
		
			// Child form is submitted and data is valid
			if( isset($_POST['AuthChildForm'])===true )
			{
				$childFormModel->attributes = $_POST['AuthChildForm'];
				if( $childFormModel->validate()===true )
				{
					// Add the child and load it
					$authManager->addItemChild($itemName, $childFormModel->itemname);
					$child = $authManager->getAuthItem($childFormModel->itemname);
			/*			$child = $this->_authorizer->attachAuthItemBehavior($child);
 */	
					// Set a flash message for adding the child
					Yii::app()->user->setFlash('success',At::lang('Child :name added.','permission', array(':name'=>$child->name))
					);

					// Reidrect to the same page
					$this->redirect(array('authItem/update', 'name'=>urlencode($itemName)));
				}
				
			}
		}
		else
		{
			$childFormModel = null;
		}
		
	

		// Set the values for the form fields
 		$formModel->name = $model->name;
		$formModel->description = $model->description;
		$formModel->type = $model->type;
		$formModel->bizRule = $model->bizRule!=='NULL' ? $model->bizRule : '';
		$formModel->data = $model->data!==null ? serialize($model->data) : '';
		
		

		$parentDataProvider = new AuthItemParentDataProvider($model);
		$childDataProvider = new AuthItemChildDataProvider($model);
		
		// Render the view
		$this->render('update', array(
			'model'=>$model,
			'formModel'=>$formModel,
			'childFormModel'=>$childFormModel,
			'childSelectOptions'=>$childSelectOptions,
			'parentDataProvider'=>$parentDataProvider,
			'childDataProvider'=>$childDataProvider,
		));
	}

	/**
	* Updates an authorization item.
	* @param string $oldName the item name. This must be a unique identifier.
	* @param integer $name the item type (0: operation, 1: task, 2: role).
	* @param string $description the description for the item.
	* @param string $bizRule business rule associated with the item. This is a piece of
	* PHP code that will be executed when {@link checkAccess} is called for the item.
	* @param mixed $data additional data associated with the item.
	*/
	public function updateAuthItem($oldName, $name, $description='', $bizRule=null, $data=null)
	{
		$authItem = $this->_authorizer->getAuthItem($oldName);
		$authItem->name = $name;
		$authItem->description = $description!=='' ? $description : null;
		$authItem->bizRule = $bizRule!=='' ? $bizRule : null;

		// Make sure that data is not already serialized.
		if( @unserialize($data)===false )
			$authItem->data = $data!=='' ? $this->sanitizeExpression($data.';') : null;

		$this->_authorizer->saveAuthItem($authItem, $oldName);
	}
	
	/**
	* Tries to sanitize code to make it safe for execution.
	* @param string $code the code to be execute.
	* @return mixed the return value of eval() or null if the code was unsafe to execute.
	*/
	protected function sanitizeExpression($code)
	{
		// Language consturcts.
		$languageConstructs = array(
			'echo',
			'empty',
			'isset',
			'unset',
			'exit',
			'die',
			'include',
			'include_once',
			'require',
			'require_once',
		);

		// Loop through the language constructs.
		foreach( $languageConstructs as $lc )
			if( preg_match('/'.$lc.'\ *\(?\ *[\"\']+/', $code)>0 )
				return null; // Language construct found, not safe for eval.

		// Get a list of all defined functions
		$definedFunctions = get_defined_functions();
		$functions = array_merge($definedFunctions['internal'], $definedFunctions['user']);

		// Loop through the functions and check the code for function calls.
		// Append a '(' to the functions to avoid confusion between e.g. array() and array_merge().
		foreach( $functions as $f )
			if( preg_match('/'.$f.'\ *\({1}/', $code)>0 )
				return null; // Function call found, not safe for eval.

		// Evaluate the safer code
		$result = @eval($code);

		// Return the evaluated code or null if the result was false.
		return $result!==false ? $result : null;
	}
	
	
	/**
	* @return string the item name or null if not set.
	*/
	public function getItemName()
	{
		return isset($_GET['name'])===true ? urldecode($_GET['name']) : null;
	}
	
	/**
	* @return string the child name or null if not set.
	*/
	public function getChildName()
	{
		return isset($_GET['child'])===true ? urldecode($_GET['child']) : null;
	}
	
	/**
	 * Returns the authorization item type after validation.
	 * @return int the type.
	 */
	public function getType()
	{
		$type = $_GET['type'];
		$validTypes = array(CAuthItem::TYPE_OPERATION, CAuthItem::TYPE_TASK, CAuthItem::TYPE_ROLE);
		if( in_array($type, $validTypes)===true )
			return $type;
		else
			throw new CException(At::lang('Invalid authorization item type.'));
	}
	
	
	/**
	* Returns the data model based on the primary key given in the GET variable.
	* If the data model is not found, an HTTP exception will be raised.
	*/
	public function loadModel()
	{
		if( $this->_model===null )
		{
			$itemName = $this->getItemName();
			
			if( $itemName!==null )
			{
				$authManager = Yii::app()->getAuthManager(); 
				$this->_model = $authManager->getAuthItem($itemName);
			//	$this->_model = $this->_authorizer->attachAuthItemBehavior($this->_model);
			}

			if( $this->_model===null )
				throw new CHttpException(404,At::lang('The requested page does not exist.','permission'));
		}

		return $this->_model;
	}
	
	
}