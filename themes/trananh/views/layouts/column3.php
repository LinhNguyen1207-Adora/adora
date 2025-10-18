<?php $this->beginContent('/layouts/main'); ?>

<div class="container">

    <div class="main-column-3">

    	<div class="row">

        	<div class="col-md-3">

                <div class="widget-left">

                    <?php  Template::loadModule('left'); ?>

                </div>

            </div>

            <div class="col-md-6">

		        <div class="main-component">

        	 <?php if(Template::countModule('mainslideshow')): ?>

             <div class="main-slideshow-com">

                 <?php Template::loadModule('mainslideshow'); ?>

             </div>

            <div class="clearfix"></div>

              <?php endif; ?>

              <div class="main-container-inner">

              	<?php echo $content; ?> 

               </div>
               <div class="clearfix"></div>
        </div>

        	</div>

            <div class="col-md-3">

                <div class="widget-right">

                    <?php  Template::loadModule('right'); ?>

                </div>

        	</div>

        <div class="clearfix"></div>

    </div>

</div>

<?php $this->endContent(); ?>