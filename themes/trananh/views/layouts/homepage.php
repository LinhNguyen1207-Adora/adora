<?php $this->beginContent('/layouts/main'); ?>

<div class="home_slider">

	<div class="container">

		<div class="row">

			<div class="col-xs-12 col-sm-9 col-md-9">

				<?php  Template::loadModule('homeslider',false); ?>

			</div>

			<div id="homeadvmod" class="col-xs-12 col-sm-3 col-md-3">

				<?php  Template::loadModule('homeadv',false); ?>

			</div>

		</div>

	

	</div>

	

</div>

<?php if(Template::countModule('flashsale')): ?>

 <div class="section_flashsale">

	 <div class="container">

 	<?php Template::loadModule('flashsale'); ?>

		 </div>

</div>

<?php endif; ?>



<div class="homepage_main">

	<div class="container">

	<?php echo $content; ?>

	</div>

</div>

<div class="homehews">

	<div class="container">

		<?php  Template::loadModule('homehews'); ?>

	</div>

</div>

<?php $this->endContent(); ?>