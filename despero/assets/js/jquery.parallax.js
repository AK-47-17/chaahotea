!function(n){var t=n(window),e=t.height();t.resize(function(){e=t.height()}),n.fn.despero_parallax=function(o,i,r){function u(){var r=t.scrollTop();l.each(function(){var t=n(this),u=t.offset().top,s=c(t);r>u+s||u>r+e||l.css("backgroundPosition",o+" "+Math.round((h-r)*i)+"px")})}var c,h,l=n(this);l.each(function(){h=l.offset().top}),c=r?function(n){return n.outerHeight(!0)}:function(n){return n.height()},(arguments.length<1||null===o)&&(o="50%"),(arguments.length<2||null===i)&&(i=.1),(arguments.length<3||null===r)&&(r=!0),t.bind("scroll",u).resize(u),u()}}(jQuery);

function despero_parallax() {
	"use strict";
	
	if( jQuery('.despero_parallax').length && jQuery(window).width() > 1025 ) {
		jQuery('.despero_parallax').each(function(){
			jQuery(this).despero_parallax("50%", -0.25);
		});
	}
}

jQuery(window).load(function(){
	"use strict";
	
	despero_parallax();
});

jQuery(window).resize(function(){
	"use strict";
	
	despero_parallax();
});