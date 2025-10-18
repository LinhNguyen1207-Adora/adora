if("undefined"===typeof Trananh)var Trananh={};

/* Trananh.submitform=function(a,b){
	"undefined"===typeof b&&(b=document.getElementById("adminForm"));"undefined"!==typeof a&&""!==a&&(b.action=a);if("function"==typeof b.onsubmit)b.onsubmit();"function"==typeof b.fireEvent&&b.fireEvent("submit");b.submit()

}; */

Trananh.submitform=function(action, form){
	
	if (typeof(form) === 'undefined') {
        form = document.getElementById('adminForm');
    }

    if (typeof(action) !== 'undefined' && action !== "") {
        form.action = action;
    }
	
	 jQuery(form).find('input[type=submit]').click();
	 
    // Submit the form.
    if (typeof form.onsubmit == 'function') {
        form.onsubmit();
    }
    if (typeof form.fireEvent == "function") {
        form.fireEvent('onsubmit');
    }
    if (typeof jQuery == "function") {
        jQuery(form).submit();
    }
    form.submit();
};

Trananh.submitbutton=function(a){
	Trananh.submitform()
};
Trananh.submitaction=function(a){
	Trananh.submitform(a);
};
Trananh.submitconfirm=function(a,c){
	"undefined"===typeof c&&(c="Are you sure?");
	if(confirm(c)){
		Trananh.submitform(a);
	}
};
Trananh.isChecked=function(a,b){"undefined"===typeof b&&(b=document.getElementById("adminForm"));!0==a?b.boxchecked.value++:b.boxchecked.value--};
Trananh.setStateContent=function(elem,state,title){
	if(state==1){
		elem.attr('title',title);
		elem.attr('data-original-title',title);
		elem.addClass('text-success').removeClass('text-danger');
		elem.find('i').addClass('fa-circle').removeClass('fa-circle-o');
	}else{
		elem.attr('title',title);
		elem.attr('data-original-title',title);
		elem.removeClass('text-success').addClass('text-danger');
		elem.find('i').removeClass('fa-circle').addClass('fa-circle-o');
	}
}
Trananh.setOrdering=function(value,$url){
	$.ajax({url:$url,type:"GET",dataType:"json",data:{val:value},success: function(data){ $.gritter.add({title:"Information",text:data.msg});} });
}