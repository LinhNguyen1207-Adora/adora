function openPopup($url,$wname,$width,$height){
var openWin;
				var screenX     = window.screenX !== undefined ? window.screenX : window.screenLeft,
					screenY     = window.screenY !== undefined ? window.screenY : window.screenTop,
					outerWidth  = window.outerWidth !== undefined ? window.outerWidth : document.body.clientWidth,
					outerHeight = window.outerHeight !== undefined ? window.outerHeight : (document.body.clientHeight - 22),
					width       = $width,
					height      = $height,
					left        = parseInt(screenX + ((outerWidth - width) / 2), 10),
					top         = parseInt(screenY + ((outerHeight - height) / 2.5), 10),
					options    = (
					'width=' + width +
					',height=' + height +
					',left=' + left +
					',top=' + top
					);
		 
				openWin=window.open($url,$wname,options);
				if (window.focus) {openWin.focus()}
				return false;
}
/* =================================
   LOADER                     
=================================== */
// makes sure the whole site is loaded
jQuery(window).load(function() {
        // will first fade out the loading animation
  jQuery(".status").fadeOut();
        // will fade out the whole DIV that covers the website.
  jQuery(".preloader").delay(1000).fadeOut("slow");
  jQuery('.carousel').carousel('pause');
})
function validateQty(qty) {
    if((parseFloat(qty) == parseInt(qty)) && !isNaN(qty)) {
      // We have a valid number!
    } else {
      // Not a number. Default to 1.
      qty = 1;
    }
    return qty;
  };
$(document).ready(function(e) {
	
	//home countdown
	var _date = $('#countdown').attr('data-date');
    function makeTimer() {
        //   var mm  = moment();
        //  //var countDownDate = moment(time).unix() * 1000;
        //  var endTime = new moment(_date).unix();
        //  //endTime = (Date.parse(endTime) / 1000);
        // // console.log(endTime);
        //  var now = new Date();
        //  now = (Date.parse(now) / 1000);
        var endTime = new Date(_date);
        //alert(endTime);
        endTime = (Date.parse(endTime) / 1000);
        var now = new Date();
        now = (Date.parse(now) / 1000);
        var timeLeft = endTime - now;
        var days = Math.floor(timeLeft / 86400);
        var hours = Math.floor((timeLeft - (days * 86400)) / 3600);
        var minutes = Math.floor((timeLeft - (days * 86400) - (hours * 3600)) / 60);
        var seconds = Math.floor((timeLeft - (days * 86400) - (hours * 3600) - (minutes * 60)));
        if (hours < "10") { hours = "0" + hours; }
        if (minutes < "10") { minutes = "0" + minutes; }
        if (seconds < "10") { seconds = "0" + seconds; }
        $("#day").html(days);
        $("#hours").html(hours);
        $("#minutes").html(minutes);
        $("#seconds").html(seconds);
    }
    setInterval(function() { makeTimer(); }, 1000);
	
	
    $('[data-toggle="tooltip"]').tooltip();
	
	 $(document).on('click', '.parent_menu  .arrow', function() {
		 $(this).parent().find('.sub_menu').slideToggle('fast');
		 
	 });
	
	$('.js-qty__adjust').on('click', function() {
        var $el = $(this),
            id = $el.data('id'),
            $qtySelector = $el.siblings('.js-qty__num'),
            qty = parseInt($qtySelector.val().replace(/\D/g, ''));
        var qty = validateQty(qty);
        // Add or subtract from the current quantity
        if ($el.hasClass('js-qty__adjust--plus')) {
          qty += 1;
          console.log(qty);
      //    updatePricingQty(qty);
        } else {
          qty -= 1;
          if (qty <= 1) qty = 1;
      //    updatePricingQty(qty);
        }
        // Update the input's number
        $qtySelector.val(qty);
      });
	
	//search sugggest
	 var load = true;
    $(".input-keyword").keyup(function() {
        var keyword = $(this).val();
        var len = keyword.length;
        if (len < 2) {
            return false;
        }
        if (load) {
            load = false;
            $.ajax({
                type: "GET", 
				dataType:"json",
                url: '/shopproduct/suggest.html?q=' + $(this).val(),
                success: function(data) {
                    load = true;
                    if (data.html) {
                        $('.most-keywords, .wrap-keyword').fadeIn(100);
                        $('.wrap-keyword .keyword').html(data.html);
                    }else {
                        $('.wrap-keyword').hide();
                    }
                }
            });
        }
    });
	
	function search(){
          $('.js-search-destop').on('click', function() {
            $('.js-box-search').addClass('active');
            $('.bg_search_box').addClass('active');
            $('body').addClass('activedestop');
          });
          $('.js-drawer-close').on('click', function() {
            $('.js-box-search').removeClass('active');
            $('.bg_search_box').removeClass('active');
            $('body').removeClass('activedestop');
          });
          $('.bg_search_box').on('click', function() {
            $('.js-box-search').removeClass('active');
            $('.bg_search_box').removeClass('active');
            $('body').removeClass('activedestop');
          });
        }
		
		search();
		
		//search sugggest mobile
	 var load_mb = true;
    $(".input-keyword-mb").keyup(function() {
        var keyword = $(this).val();
        var len = keyword.length;
        if (len < 2) {
            return false;
        }
        if (load_mb) {
            load_mb = false;
            $.ajax({
                type: "GET", 
				dataType:"json",
                url: '/shopproduct/suggest.html?q=' + $(this).val(),
                success: function(data) {
                    load_mb = true;
                    if (data.html) {
                        $('.most-keywords-mb, .wrap-keyword-mb').fadeIn(100);
                        $('.wrap-keyword-mb .keyword-mb').html(data.html);
                    }else {
                        $('.wrap-keyword-mb').hide();
                    }
                }
            });
        }
    });
});
$(function() {
	// init zeynepjs
	var zeynep = $('.zeynep').zeynep({
		onClosed: function () {
			// enable main wrapper element clicks on any its children element
			$("body main").attr("style", "");
			//console.log('the side menu is closed.');
		},
		onOpened: function () {
			// disable main wrapper element clicks on any its children element
			$("body main").attr("style", "pointer-events: none;");
			//console.log('the side menu is opened.');
		}
	});
	// handle zeynep overlay click
	$(".zeynep-overlay").click(function () {
		zeynep.close();
	});
	// open side menu if the button is clicked
	$(".btn-open-menu").click(function () {
		if ($("html").hasClass("zeynep-opened")) {
			zeynep.close();
		} else {
			zeynep.open();
		}
	});
});