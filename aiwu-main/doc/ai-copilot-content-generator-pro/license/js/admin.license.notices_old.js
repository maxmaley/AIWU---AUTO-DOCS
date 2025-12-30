"use strict";
jQuery(document).ready(function(){
	jQuery(document).on('click', '.wupsales-pro-notice.waic-notification .notice-dismiss', function(){
		jQuery.sendFormWaic({
			msgElID: 'noMessages'
		,	data: {mod: 'license', action: 'dismissNotice'}
		});
	});
});
