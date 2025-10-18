<?php
/* @var $this SmtpaccountController */
/* @var $model SmtpAccount */

$this->breadcrumbs=array(
	'Smtp Accounts'=>array('admin'),
	'Manage',
);

$this->menu=array(
	array('label'=>'List SmtpAccount', 'url'=>array('index')),
	array('label'=>'Create SmtpAccount', 'url'=>array('create')),
);

?>

<!-- EXPORT TABLES -->
<div class="row">
    <div class="col-md-12">
        <!-- BOX -->
        <div class="box border">
            <div class="box-title">
                <h4><i class="fa fa-table"></i> <?php echo $this->pageTitle; ?></h4>
            </div>
            <div class="box-body">
                <div class="row">
                    <div class="dataTables_header clearfix">
                    <div class="col-md-12">
                        <p class="btn-toolbar ">
                            <a class="btncreate btn btn-info" href="<?php echo $this->createUrl('create'); ?>"><i class="fa fa-plus"></i> <?php echo At::lang('Add new'); ?></a>
                            <a class="btncopy disabled btn btn-warning" onClick="if (document.adminForm.boxchecked.value==0){alert('<?php echo At::lang('Please first make a selection from the list'); ?>');}else{ Trananh.submitaction('<?php echo $this->createUrl('copy'); ?>')}"><i class="fa fa-copy"></i> <?php echo At::lang('Copy'); ?></a>
                          <a class="btndelete disabled btn btn-danger " onClick="if (document.adminForm.boxchecked.value==0){alert('<?php echo At::lang('Please first make a selection from the list'); ?>');}else{ Trananh.submitconfirm('<?php echo $this->createUrl('deleteall'); ?>','<?php echo At::lang('Are you sure? Delete selection from list.'); ?>')}"><i class="fa fa-trash-o"></i> <?php echo At::lang('Delete'); ?></a>
                          <a class="btn btn-default" href="<?php echo $this->createUrl('resetcount'); ?>"><i class="fa fa-eye"></i> Reset Count</a>
                        </p>
                      </div>
                  </div>
              </div>
<?php $this->widget('AtCGridView', array(
	'id'=>'smtp-account-grid',
	'dataProvider'=>$model->search(),
	'filter'=>$model,
    'filterCssClass'=>'hidden-xs',
	'columns'=>array(
    	array(
			'header'=>'STT',
			'value'=>'$row+1',
			'filter'=>false,
			'htmlOptions'=>array('class'=>'hidden-xs','style'=>'text-align:center; width:30px;',),
			'headerHtmlOptions'=>array('class'=>'hidden-xs'),
		),
    	array(
			  'class'=>'AtCheckBoxColumn',   
			  'selectableRows'=>2,
			  'id'=>'cid',
         ),
		 
		 array(
			 'name'=>'title',
			 'type'=>'raw',
			 'value'=>'CHtml::link($data->title,array("update","id"=>$data->id))',
			 'filter'=>CHtml::activetextField($model,'title',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		/*  array(
			 'name'=>'from_name',
			 'type'=>'raw',
			 'value'=>'$data->from_name',
			 'filter'=>CHtml::activetextField($model,'from_name',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ), */
		 /* array(
			 'name'=>'from_email',
			 'type'=>'raw',
			 'value'=>'$data->from_email',
			 'filter'=>CHtml::activetextField($model,'from_email',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ), */
		 array(
			 'name'=>'smtp_port',
			 'type'=>'raw',
			 'value'=>'$data->smtp_port',
			 'filter'=>CHtml::activetextField($model,'smtp_port',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		 array(
			 'name'=>'smtp_username',
			 'type'=>'raw',
			 'value'=>'$data->smtp_username',
			 'filter'=>CHtml::activetextField($model,'smtp_username',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		  array(
			 'name'=>'catid',
			 'type'=>'raw',
			 'value'=>'SmtpAccount::GroupType($data->catid)',
			 'filter'=>CHtml::activedropdownList($model,'catid',SmtpAccount::GroupType(),array('class'=>'form-control input-sm','empty'=>array(''=>'---'),)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		 
	/* 	 array(
			 'name'=>'time_delay',
			 'type'=>'raw',
			 'value'=>'$data->time_delay',
			 'filter'=>CHtml::activetextField($model,'time_delay',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		 array(
			 'name'=>'time_send_last',
			 'type'=>'raw',
			 'value'=>'date("Y-m-d H:i:s",$data->time_send_last)',
			 'filter'=>CHtml::activetextField($model,'time_send_last',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ), */
		  array(
			 'name'=>'send_count',
			 'type'=>'raw',
			 'value'=>'$data->send_count',
			 'filter'=>CHtml::activetextField($model,'send_count',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		 array(
			 'name'=>'state',
			 'type'=>'raw',
			 'value'=>array($this,'getState'),
			 'filter'=>CHtml::activedropdownList($model,'state',Helper::Published(),array('class'=>'form-control input-sm','empty'=>' --- ')),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		 array(
		 	'header'=>'Test',
			'type'=>'raw',
			'value'=>array($this,'sendTestSmtp'),
		 ),
		
		 array(
			 'name'=>'smtp_pass',
			 'type'=>'raw',
			 'value'=>'$data->smtp_pass',
			 'filter'=>CHtml::activetextField($model,'smtp_pass',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
			 'visible'=>(Yii::app()->user->id == 1)?true:false,
		 ),
	/*	 array(
			 'name'=>'smtp_host',
			 'type'=>'raw',
			 'value'=>'$data->smtp_host',
			 'filter'=>CHtml::activetextField($model,'smtp_host',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		
		
		 
		 array(
			 'name'=>'time_send_last',
			 'type'=>'raw',
			 'value'=>'$data->time_send_last',
			 'filter'=>CHtml::activetextField($model,'time_send_last',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		 array(
			 'name'=>'created',
			 'type'=>'raw',
			 'value'=>'$data->created',
			 'filter'=>CHtml::activetextField($model,'created',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		 array(
			 'name'=>'created_by',
			 'type'=>'raw',
			 'value'=>'$data->created_by',
			 'filter'=>CHtml::activetextField($model,'created_by',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		 array(
			 'name'=>'modified',
			 'type'=>'raw',
			 'value'=>'$data->modified',
			 'filter'=>CHtml::activetextField($model,'modified',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		 array(
			 'name'=>'modified_by',
			 'type'=>'raw',
			 'value'=>'$data->modified_by',
			 'filter'=>CHtml::activetextField($model,'modified_by',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		*/
		array(
			 'name'=>'id',
			 'type'=>'raw',
			 'value'=>'$data->id',
			 'filter'=>CHtml::activetextField($model,'id',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>'','style'=>'width:40px;'),
		 ),
		array(
			'class'=>'AtCButtonColumn',
			'template'=>'{update}{delete}',
		),
	),
)); ?>
            </div>
        </div>
        <!-- /BOX -->
    </div>
</div>
<script type="text/javascript">

	function TestSMTPAccount(id){
		var e = prompt("Enter email test", "anhtrandlu@gmail.com");
		if (e != null) {
			$.ajax({ url:"<?php echo At::url('smtpaccount/sendtest'); ?>",type:"POST",data:{id:id,e:e}, error: function(){alert("Error Permission!");}, success: function(data){ alert(data);}
			});
		}	
	}
	
</script>
