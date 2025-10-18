function formatCurrency(number) {
  var str = number.toString().split("").reverse().join("");
  var result = str.split("").reduce(function (prev, next, index) {
    return ((index % 3) ? next : (next + ".")) + prev;
  });
  return result + " đ";
}
function loadCartInfo()
{
	$.ajax({
		type: "GET", 
		dataType:"json",
		url: '/shoporder/cartinfo.html',
		beforeSend: function(e){}, 
		success: function(response) {
			$('.hiscart #numberqty').text(response.qty);
			$('.hiscart .sumorder').text(response.price_string);
		},
		error: function (error) {

		}
	});
}
$(document).ready(function(e){
	loadCartInfo();
	$('.updown>.down').click(function(d){
		var ed = $(this), p = parseInt(ed.parent().find('input.number').val());
		if(p<1){
			alert("Số lượng đặt mua không hợp lệ.");
			ed.parent().find('input.number').val(1);
		}else{
			var k = p-1; if(k==0){k=1;}
			ed.parent().find('input.number').val(k);
		}
		
	});
	$('.updown>.up').click(function(d){
		var ed = $(this), p = parseInt(ed.parent().find('input.number').val());
		ed.parent().find('input.number').val(p+1);
	});
	$('.product-variation').click(function(e){
		var n = $(this).attr("aria-label");
		$(this).parent().find('button').removeClass('selected');
		$(this).addClass('selected');
		$(this).parent().find('.tier_name').val(n);
		
		if($('.variant_name_sub').length)
		{
			var nsub = $('.variant_name_sub').val();
			var n = $('.variant_name').val();
			if(n != "" && nsub != ""){
				$.each(model_list,function(i,item){
					if(item.name == n && item.name_sub == nsub)
						{
							$('.inprice').val(item.price);
							$('.price_items').html('<div class="cprice">'+formatCurrency(item.price)+'</div>');
						}
				});
			}
		}else{
			var n = $('.variant_name').val();
			if(n != "" ){
				$.each(model_list,function(i,item){
					if(item.name == n)
						{
							$('.inprice').val(item.price);
							$('.price_items').html('<div class="cprice">'+formatCurrency(item.price)+'</div>');
						}
				});
			}
		}
		
		//load image to slider
		if ($(this).attr("data-image") !== undefined) {
			var img = $(this).data('image');
			if(img !=""){
				var slideIndex = $('#stickimagegallery .slick-slide').size();

				if($('#stickimagegallery .imgvariant').length)
				{
						$('#stickimagegallery').slick('slickRemove',slideIndex - 1);

				}

				if($('.slider-nav .imgvariant').length)
				{
						$('.slider-nav').slick('slickRemove',slideIndex - 1);

				}

				var itemSlider = '<div class="item imgvariant"><a class="bxgallery" href="/data/images/'+img+'"><img src="/data/images/'+img+'" ></a></div>';

				$('#stickimagegallery').slick('slickAdd',itemSlider);
				$('#stickimagegallery').slick('slickGoTo', slideIndex);

				var itemSlider = '<div class="item imgvariant"><a><img src="/data/thumb/'+img+'" ></a></div>';
				$('.slider-nav').slick('slickAdd',itemSlider);

				$('a.bxgallery, a.videolink').magnificPopup({
					type: 'image',
					gallery: {
					  enabled:true
					},
					callbacks: {
					  elementParse: function(item) {
						 if(item.el.context.className == 'videolink') {
						   item.type = 'iframe';
						 } else {
						   item.type = 'image';
						 }
					  }
					}
				});
			}
			
		}
		
	});
	/*click order by*/
	$('.btnorderbuy').click(function(e){
		var el = $(this), pid = el.data('id');
		if($('.variant_name').length)
			{
				if($('.variant_name').val()=="")
				{
					alert("Bạn chưa chọn phân loại sản phẩm");
					$('.dt_variants').addClass('changed').stop().delay(500).queue(function(){
											  $(this).removeClass('changed');
					});
					return false;
				}
			}
		if($('.variant_name_sub').length)
			{
				if($('.variant_name_sub').val()=="")
					{
						alert("Bạn chưa chọn phân loại sản phẩm");
						$('.dt_variants').addClass('changed').stop().delay(500).queue(function(){
												  $(this).removeClass('changed');
												});
						return false;
					}
				
			}
		
		var price = $('.inprice').val(), g1_name = "", variant_name = "", g2_name_sub = "", variant_name_sub = "", qty = $('.detailbuy .number').val();
		if($('.variant_name').length){
			variant_name = $('.variant_name').val();
			g1_name = $('.g1_name').val();
		}
		if($('.variant_name_sub').length){
			variant_name_sub = $('.variant_name_sub').val();
			g2_name_sub = $('.g2_name_sub').val();
		}
		
		
		
		$.ajax({
                type: "POST", 
				dataType:"json",
                url: '/orderadd.html',
				data: {id:pid, price:price, qty:qty, g1_name:g1_name, variant_name:variant_name, g2_name_sub:g2_name_sub, variant_name_sub:variant_name_sub },
				beforeSend: function(e){ 
				//	el.attr('disabled','disabled'); 
					Loading.show();
				}, 
                success: function(response) {
                   
					window.location.href = "/gio-hang.html";
                },
				error: function (error) {
				
				}
            });
		
	});
});