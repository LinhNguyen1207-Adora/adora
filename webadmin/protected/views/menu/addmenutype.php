<div class="separator"></div>
<!-- EXPORT TABLES -->
<div class="row">
    <div class="col-md-12">
        <!-- BOX -->
        <div class="box border blue">
            <div class="box-title">
                <h4><i class="fa fa-bars"></i> <?php echo $this->pageTitle; ?></h4>
            </div>
            <div class="box-body">
              <div class="content">
              <?php $this->renderPartial('_form_menutype', array('model'=>$model)); ?>
              </div>
            </div>
        </div>
        <!-- /BOX -->
    </div>
</div>
<!-- /EXPORT TABLES -->
