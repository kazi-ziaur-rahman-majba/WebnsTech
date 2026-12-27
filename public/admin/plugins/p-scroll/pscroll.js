(function($) {
	"use strict";

	document.querySelectorAll('.app-sidebar, .message-menu, .notifications-menu, .cart-menu').forEach(element => {
		new PerfectScrollbar(element, {
			useBothWheelAxes: true,
			suppressScrollX: true,
		});
	});

})(jQuery);
