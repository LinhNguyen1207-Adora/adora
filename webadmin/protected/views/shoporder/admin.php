<?php

/* @var $this ShoporderController */

/* @var $model ShopOrder */



$this->breadcrumbs=array(

	'Shop Orders'=>array('admin'),

	'Manage',

);



$this->menu=array(

	array('label'=>'List ShopOrder', 'url'=>array('index')),

	array('label'=>'Create ShopOrder', 'url'=>array('create')),

);



?>

<style>
	.clsostatus{width: 100px; font-size: 12px; padding: 0px;}
	select.clsostatus option[value="0"] {
  background: rgba(100, 100, 100, 0.3);
}
select.clsostatus option{}
select.clsostatus option[value="1"] {background: #468847;  color: #fff;}
	select.clsostatus[state="1"]{background: #468847;  color: #fff;}
select option[value="3"] {background:#FFA600;}
	select.clsostatus[state="3"]{background:#FFA600;}
select.clsostatus option[value="7"] { background:#000; color: #fff;}
	select.clsostatus[state="7"]{background:#000;color: #fff;}
</style>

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

                          <a class="btndelete disabled btn btn-danger " onClick="if (document.adminForm.boxchecked.value==0){alert('<?php echo At::lang('Please first make a selection from the list'); ?>');}else{ Trananh.submitconfirm('<?php echo $this->createUrl('deleteall'); ?>','<?php echo At::lang('Are you sure? Delete selection from list.'); ?>')}"><i class="fa fa-trash-o"></i> <?php echo At::lang('Delete'); ?></a>                            <a class="btn btn-inverse" href="<?php echo $this->createUrl('exportcustomer'); ?>"><i class="fa fa-download"></i> Xuất Danh Sách Khách Hàng</a>
                        </p>

                      </div>

                  </div>

              </div>

<?php $this->widget('AtCGridView', array(

	'id'=>'shop-order-grid',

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

		/*  array(

			 'name'=>'id',

			 'type'=>'raw',

			 'value'=>'$data->id',

			 'filter'=>CHtml::activetextField($model,'id',array('class'=>'form-control input-sm','placeholder'=>'---',)),

			 'htmlOptions'=>array('class'=>''),

			 'headerHtmlOptions'=>array('class'=>''),

		 ), 

		
*/
		 
		 array(

		 	'header'=>'Khách hàng',
			'name'=>'id',
			'type'=>'raw',

			'value'=>array($this,'customerOrder'),

			'filter'=>CHtml::activetextField($model,'id',array('class'=>'form-control input-sm','placeholder'=>'Mã ĐH',)),

			'htmlOptions'=>array('class'=>'','style'=>'width:100px;'),

			'headerHtmlOptions'=>array('class'=>''),

		 ),
		array(

			 'name'=>'phone',

			 'type'=>'raw',

			 'value'=>'$data->phone',

			 'filter'=>CHtml::activetextField($model,'phone',array('class'=>'form-control input-sm','placeholder'=>'---',)),

			 'htmlOptions'=>array('class'=>'','style'=>'width:120px;'),

			 'headerHtmlOptions'=>array('class'=>''),

		 ),
		/*
		 array(

			 'name'=>'total_qty',

			 'type'=>'raw',

			 'value'=>'$data->total_qty',

			 'filter'=>CHtml::activetextField($model,'total_qty',array('class'=>'form-control input-sm','placeholder'=>'---',)),

			 'htmlOptions'=>array('class'=>''),

			 'headerHtmlOptions'=>array('class'=>''),

		 ),

		 array(

			 'name'=>'total_price',

			 'type'=>'raw',

			 'value'=>'Helper::onFormatPrice($data->total_price+$data->shipping_price,"");',

			 'filter'=>CHtml::activetextField($model,'total_price',array('class'=>'form-control input-sm','placeholder'=>'---',)),

			 'htmlOptions'=>array('class'=>''),

			 'headerHtmlOptions'=>array('class'=>''),

		 ),
		 */

 	array(

			 'name'=>'address_num',

			 'type'=>'raw',

			// 'value'=>'$data->address_num',
			 'value'=>array($this,'loadAddressNumber'),

			 'filter'=>CHtml::activetextField($model,'address_num',array('class'=>'form-control input-sm','placeholder'=>'---',)),

			 'htmlOptions'=>array('class'=>''),

			 'headerHtmlOptions'=>array('class'=>''),

		 ),
		 array(

		 	'header'=>'Địa chỉ',

			'type'=>'raw',

			'value'=>array($this,'customerAddress'),

			'filter'=>false,

			'htmlOptions'=>array('class'=>'','style'=>'width:200px;'),

			'headerHtmlOptions'=>array('class'=>''),

		 ),

		  array(

			 'name'=>'note',

			 'type'=>'raw',

			 'value'=>'$data->note',

			 'filter'=>CHtml::activetextField($model,'note',array('class'=>'form-control input-sm','placeholder'=>'---',)),

			 'htmlOptions'=>array('class'=>'','style'=>'width:110px;'),

			 'headerHtmlOptions'=>array('class'=>''),

		 ),
		array(

			 'name'=>'province',

			 'type'=>'raw',

		//	 'value'=>'$data->province',
		//	 'filter'=>CHtml::activetextField($model,'province',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			'value'=>array($this,'getProvinceName'),
			 'filter'=>CHtml::activedropdownList($model,'province',Address::provinces(),array('class'=>'form-control input-sm','empty'=>array(''=>'-- Chọn Tỉnh --'),)),

			 'htmlOptions'=>array('class'=>''),

			 'headerHtmlOptions'=>array('class'=>''),

		 ),
		array(

			 'name'=>'district',

			 'type'=>'raw',

			'value'=>'$data->district',
			'value'=>array($this,'getDistrictName'),
			'filter'=> CHtml::activedropdownList($model,'district',Address::getChildrens($model->province),array('class'=>'form-control input-sm','placeholder'=>'---',)),

			 'htmlOptions'=>array('class'=>''),

			 'headerHtmlOptions'=>array('class'=>''),

		 ),
		
		 /*array(

			 'name'=>'state',

			 'type'=>'raw',

			 'value'=>array($this,'getState'),

			 'filter'=>CHtml::activedropdownList($model,'state',Helper::Published(),array('class'=>'form-control input-sm','empty'=>' --- ')),

			 'htmlOptions'=>array('class'=>''),

			 'headerHtmlOptions'=>array('class'=>''),

		 ),
		*/
		array(

			 'name'=>'state',
			 'type'=>'raw',
			 'value'=>array($this,'orderStatsus'),
			  'filter'=>CHtml::activedropdownList($model,'state',Helper::orderStatus(),array('class'=>'form-control input-sm','empty'=>' --- ')),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		

		  array(

			 'name'=>'created',

			 'type'=>'raw',

			 'value'=>'$data->created',

			 'filter'=>CHtml::activetextField($model,'created',array('class'=>'form-control input-sm','placeholder'=>'---',)),

			 'htmlOptions'=>array('class'=>'','style'=>'width:90px;',),

			 'headerHtmlOptions'=>array('class'=>''),

		 ),
		 array(

			 'name'=>'modified_by',

			 'type'=>'raw',

			 'value'=>array($this,'modifiedUser'),

			 'filter'=>CHtml::activetextField($model,'modified_by',array('class'=>'form-control input-sm','placeholder'=>'---',)),

			 'htmlOptions'=>array('class'=>''),

			 'headerHtmlOptions'=>array('class'=>''),

		 ),


		 array(

		 	'header'=>'Chi tiết',

			'type'=>'raw',

			'value'=>array($this,'orderDetail'),

			'filter'=>false,

			'htmlOptions'=>array('class'=>'','style'=>'width:80px;'),

			'headerHtmlOptions'=>array('class'=>''),

		 ),

		 /* array(

			 'name'=>'fullname',

			 'type'=>'raw',

			 'value'=>'$data->fullname',

			 'filter'=>CHtml::activetextField($model,'fullname',array('class'=>'form-control input-sm','placeholder'=>'---',)),

			 'htmlOptions'=>array('class'=>''),

			 'headerHtmlOptions'=>array('class'=>''),

		 ),

		 array(

			 'name'=>'email',

			 'type'=>'raw',

			 'value'=>'$data->email',

			 'filter'=>CHtml::activetextField($model,'email',array('class'=>'form-control input-sm','placeholder'=>'---',)),

			 'htmlOptions'=>array('class'=>''),

			 'headerHtmlOptions'=>array('class'=>''),

		 ),

		 array(

			 'name'=>'phone',

			 'type'=>'raw',

			 'value'=>'$data->phone',

			 'filter'=>CHtml::activetextField($model,'phone',array('class'=>'form-control input-sm','placeholder'=>'---',)),

			 'htmlOptions'=>array('class'=>''),

			 'headerHtmlOptions'=>array('class'=>''),

		 ), 

		 */

		/*

		 

		 array(

			 'name'=>'ward',

			 'type'=>'raw',

			 'value'=>'$data->ward',

			 'filter'=>CHtml::activetextField($model,'ward',array('class'=>'form-control input-sm','placeholder'=>'---',)),

			 'htmlOptions'=>array('class'=>''),

			 'headerHtmlOptions'=>array('class'=>''),

		 ),

		 array(

			 'name'=>'address',

			 'type'=>'raw',

			 'value'=>'$data->address',

			 'filter'=>CHtml::activetextField($model,'address',array('class'=>'form-control input-sm','placeholder'=>'---',)),

			 'htmlOptions'=>array('class'=>''),

			 'headerHtmlOptions'=>array('class'=>''),

		 ),

		 array(

			 'name'=>'addresstype',

			 'type'=>'raw',

			 'value'=>'$data->addresstype',

			 'filter'=>CHtml::activetextField($model,'addresstype',array('class'=>'form-control input-sm','placeholder'=>'---',)),

			 'htmlOptions'=>array('class'=>''),

			 'headerHtmlOptions'=>array('class'=>''),

		 ),

		 

		 array(

			 'name'=>'status',

			 'type'=>'raw',

			 'value'=>'$data->status',

			 'filter'=>CHtml::activetextField($model,'status',array('class'=>'form-control input-sm','placeholder'=>'---',)),

			 'htmlOptions'=>array('class'=>''),

			 'headerHtmlOptions'=>array('class'=>''),

		 ),

		 array(

			 'name'=>'content',

			 'type'=>'raw',

			 'value'=>'$data->content',

			 'filter'=>CHtml::activetextField($model,'content',array('class'=>'form-control input-sm','placeholder'=>'---',)),

			 'htmlOptions'=>array('class'=>''),

			 'headerHtmlOptions'=>array('class'=>''),

		 ),

		

		 array(

			 'name'=>'user_id',

			 'type'=>'raw',

			 'value'=>'$data->user_id',

			 'filter'=>CHtml::activetextField($model,'user_id',array('class'=>'form-control input-sm','placeholder'=>'---',)),

			 'htmlOptions'=>array('class'=>''),

			 'headerHtmlOptions'=>array('class'=>''),

		 ),

		 array(

			 'name'=>'method_id',

			 'type'=>'raw',

			 'value'=>'$data->method_id',

			 'filter'=>CHtml::activetextField($model,'method_id',array('class'=>'form-control input-sm','placeholder'=>'---',)),

			 'htmlOptions'=>array('class'=>''),

			 'headerHtmlOptions'=>array('class'=>''),

		 ),

		 array(

			 'name'=>'delivery',

			 'type'=>'raw',

			 'value'=>'$data->delivery',

			 'filter'=>CHtml::activetextField($model,'delivery',array('class'=>'form-control input-sm','placeholder'=>'---',)),

			 'htmlOptions'=>array('class'=>''),

			 'headerHtmlOptions'=>array('class'=>''),

		 ),

		 array(

			 'name'=>'received',

			 'type'=>'raw',

			 'value'=>'$data->received',

			 'filter'=>CHtml::activetextField($model,'received',array('class'=>'form-control input-sm','placeholder'=>'---',)),

			 'htmlOptions'=>array('class'=>''),

			 'headerHtmlOptions'=>array('class'=>''),

		 ),

		 array(

			 'name'=>'shipping_id',

			 'type'=>'raw',

			 'value'=>'$data->shipping_id',

			 'filter'=>CHtml::activetextField($model,'shipping_id',array('class'=>'form-control input-sm','placeholder'=>'---',)),

			 'htmlOptions'=>array('class'=>''),

			 'headerHtmlOptions'=>array('class'=>''),

		 ),

		 array(

			 'name'=>'shipping_price',

			 'type'=>'raw',

			 'value'=>'$data->shipping_price',

			 'filter'=>CHtml::activetextField($model,'shipping_price',array('class'=>'form-control input-sm','placeholder'=>'---',)),

			 'htmlOptions'=>array('class'=>''),

			 'headerHtmlOptions'=>array('class'=>''),

		 ),

		 

		 array(

			 'name'=>'currency',

			 'type'=>'raw',

			 'value'=>'$data->currency',

			 'filter'=>CHtml::activetextField($model,'currency',array('class'=>'form-control input-sm','placeholder'=>'---',)),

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

			'class'=>'AtCButtonColumn',

			'template'=>'{delete}',

		),

	),

)); ?>

            </div>

        </div>

        <!-- /BOX -->

    </div>

</div>

<!-- /EXPORT TABLES -->
<script type="text/javascript">
	// 0 => chưa duyet
	// 1 => đã duyệt
	// 3 => tạm hoãn
	// 7 => Hủy Đơn
	function setChangeOStatus(order_id,num)
	{ 
		var n = parseInt(num);
		if(n==0){
			$.ajax({
				url:'<?php echo At::url('shoporder/changestatus'); ?>', 
				dataType:'json',
				data: { id : order_id,num:n },
				success: function(e){
					if(e.error == 0)
						{
							$('#oidstate_'+order_id).attr('state',n);
							alert(e.msg);
						}else{
							alert(e.msg);
						}
				}
			});
			
			
		}else if(n==1){
			$.ajax({
				url:'<?php echo At::url('shoporder/changestatus'); ?>', 
				dataType:'json',
				data: { id : order_id,num:n },
				success: function(e){
					if(e.error == 0)
						{
							$('#oidstate_'+order_id).attr('state',n);
							alert(e.msg);
						}else{
							alert(e.msg);
						}
				}
			});
			
		}else if(n==3){
			$.ajax({
				url:'<?php echo At::url('shoporder/changestatus'); ?>', 
				dataType:'json',
				data: { id : order_id,num:n },
				success: function(e){
					if(e.error == 0)
						{
							$('#oidstate_'+order_id).attr('state',n);
							alert(e.msg);
						}else{
							alert(e.msg);
						}
				}
			});
			
		}else if(n==7){
			$.ajax({
				url:'<?php echo At::url('shoporder/changestatus'); ?>', 
				dataType:'json',
				data: { id : order_id,num:n },
				success: function(e){
					if(e.error == 0)
						{
							$('#oidstate_'+order_id).attr('state',n);
							alert(e.msg);
						}else{
							alert(e.msg);
						}
				}
			});
			
		}
	}
</script>
