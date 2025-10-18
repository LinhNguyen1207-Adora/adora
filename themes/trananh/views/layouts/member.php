<?php $this->beginContent('/layouts/main'); ?>
<div class="container">
    <div class="main-column-2">
    	<div class="row">
        	<div class="col-md-3">
                <div class="widget-mblft">
                	<div class="module">
                    	<div class="module-title">
                        	<h3><span><i class="fa fa-user"></i> Tài khoản</span></h3>
                        </div>
                        <div class="module-content">
                        	<ul class="mbactmn">
                            	<li><a href="<?php echo At::url('member/profile'); ?>">Tài khoản</a></li>
                                <li><a href="<?php echo At::url('member/conversion'); ?>">Lợi nhuận</a></li>
                                <li><a  href="<?php echo At::url('member/bankinfo'); ?>">Thông tin thanh toán</a></li>
                                <li><a href="<?php echo At::url('user/logout'); ?>">Đăng xuất</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="module">
                    	<div class="module-title">
                        	<h3><span><i class="fa fa-shopping-cart"></i> Sản phẩm</span></h3>
                        </div>
                        <div class="module-content">
                        	<ul class="mbactmn">
                            	<li><a>Sản phẩm đang bán</a></li>
                            	<li><a href="<?php echo At::url('member/products'); ?>">Kho hàng</a></li>
                            </ul>
                        </div>
                    </div>
                    <?php  Template::loadModule('memberleft'); ?>
                </div>
            </div>
            <div class="col-md-9">
                <div class="main-component">
                      <div class="main-container-inner">
                        <?php echo $content; ?>
                       </div>
                       <div class="clearfix"></div>
                </div>
            </div>
        
        </div>
       <div class="clearfix"></div>
    </div>
</div>
<?php $this->endContent(); ?>