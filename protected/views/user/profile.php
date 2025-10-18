<div class="page-item">
	<div class="page-heading">
    	<h2><i class="fa fa-user"></i> <?php echo At::lang('My profile','User'); ?></h2>
    </div>
    <div class="page-content">
    	<table class="table table-hover">
        	<tbody>
            	<tr>
                	<td><?php echo At::lang('Name','User'); ?></td>
                    <td><?php echo $model->name; ?></td>
                </tr>
                <tr>
                	<td><?php echo At::lang('Username','User'); ?></td>
                    <td><?php echo $model->username; ?></td>
                </tr>
                <tr>
                	<td><?php echo At::lang('Email','User'); ?></td>
                    <td><?php echo $model->email; ?></td>
                </tr>
                <tr>
                	<td><?php echo At::lang('Phone','User'); ?></td>
                    <td><?php echo $model->phone; ?></td>
                </tr>
                <tr>
                	<td><?php echo At::lang('Gender','User'); ?></td>
                    <td><?php
                    if(empty($model->gender)){
						echo At::lang('Not update','User');	
					}else{
						echo Helper::getGender(strtolower($model->gender));
					}
					?></td>
                </tr>
                 <tr>
                	<td><?php echo At::lang('Birthday','User'); ?></td>
                    <td><?php 
					if($model->birthday=='0000-00-00'){
						echo At::lang('Not update','User');	
					}else{
						echo $model->birthday;
					}
					?></td>
                </tr>
                <tr>
                	<td><?php echo At::lang('Last visit date','User'); ?></td>
                    <td><?php echo $model->lastvisitdate; ?></td>
                </tr>
                <tr>
                	<td><?php echo At::lang('Password','User'); ?></td>
                    <td><a href="<?php echo At::url('user/changepassword'); ?>"><?php echo At::lang('Change password','User'); ?></a></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
