<?php  $msg = At::cf()->get('offlinemsg');?>
 <div class="wrapper">
        <h1><?php  echo $msg; ?></h1>
        <h4>Website sẽ được hoạt động trở lại sau:</h4>
        <div class="clock">
            <!-- Days -->
            <div class="clock_days">
                <div class="bgLayer">
                    <div class="topLayer"></div>
                    <canvas id="canvas_days" width="188" height="188">
                    </canvas>
                    <div class="text">
                        <p class="val">0</p>
                        <p class="type_days">Ngày</p>
                    </div>
                </div>
            </div>
            <!-- Days -->
            <!-- Hours -->
            <div class="clock_hours">
                <div class="bgLayer">
                    <div class="topLayer"></div>
                    <canvas id="canvas_hours" width="188" height="188">
                    </canvas>
                    <div class="text">
                        <p class="val">0</p>
                        <p class="type_hours">Giờ</p>
                    </div>
                </div>
            </div>
            <!-- Hours -->
            <!-- Minutes -->
            <div class="clock_minutes">
                <div class="bgLayer">
                    <div class="topLayer"></div>
                    <canvas id="canvas_minutes" width="188" height="188">
                    </canvas>
                    <div class="text">
                        <p class="val">0</p>
                        <p class="type_minutes">Phút</p>
                    </div>
                </div>
            </div>
            <!-- Minutes -->
            <!-- Seconds -->
            <div class="clock_seconds">
                <div class="bgLayer">
                    <div class="topLayer"></div>
                    <canvas id="canvas_seconds" width="188" height="188">
                    </canvas>
                    <div class="text">
                        <p class="val">0</p>
                        <p class="type_seconds">Giây</p>
                    </div>
                </div>
            </div>
            <!-- Seconds -->
        </div>
<style>
.formoffline{text-align: center;padding: 20px;clear: both;}
.inputkey{background: #494949;outline: none;border: none;padding: 8px;width: 258px;border-radius: 50px;}
.btnaccept{padding: 8px;background: #888;border: none;width: 100px;border-radius: 50px;cursor: pointer;}
</style>      
        <div class="formoffline">
            <?php echo CHtml::beginForm(Yii::app()->homeUrl); ?>
            	<input type="text" name="key" placeholder="Nhập mã bảo mật" class="inputkey" />
            	<input type="hidden" name="adcview" value="1" />
                <input type="submit" value="Truy cập" class="btnaccept" />
            <?php echo CHtml::endForm(); ?>
        </div>
</div><!--/wrapper-->