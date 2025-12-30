"use strict";
jQuery(document).ready(function(){
	jQuery('#waicActivateLicense').on('click', function(e) {
		e.preventDefault();
		var $btn = jQuery(this),
			$container = jQuery('.wbw-body-license');
		
		jQuery.sendFormWaic({
			elem: $btn,
			data: {
				mod: 'license',
				action: 'activate',
				email: $container.find('#waicLicenseEmail').val(),
				key: $container.find('#waicLicenseKey').val()
			},
			onSuccess: function(res) {
				if (!res.error) {
					location.reload();
				}
			}
		});
		return false;
	});
});
