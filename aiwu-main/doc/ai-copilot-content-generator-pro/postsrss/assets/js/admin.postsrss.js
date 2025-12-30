(function ($, app) {
"use strict";
	var PostsCreatePage = app.waicPostsCreatePage;
		
	PostsCreatePage.constructor.prototype.initAddons = function () {
		var _this = this.$obj;
			
		_this.content.find('#waicAddSocial').on('click', function(e) {
			e.preventDefault();
			var field = $('#waicSocialsForAdd').val(),
				$section = _this.fieldsList.find('.wbw-section[data-field="'+field+'"]');
			if ($section.length) {
				$section.removeClass('wbw-hidden');
				if ($section.find('.wbw-section-options').hasClass('wbw-hidden')) {
					$section.find('.wbw-section-toggle').click();
				}
			}
			$(this).blur();
		});
		_this.content.find('#waicOnlySave').on('change', function(e) {
			if ($(this).is(':checked')) {
				_this.mainButton.attr('data-default', _this.mainButton.text());
				_this.mainButton.text(_this.mainButton.attr('data-save'));
				_this.mainButton.attr('data-typ', 'save');
			} else {
				_this.mainButton.text(_this.mainButton.attr('data-default'));
				_this.mainButton.attr('data-typ', 'start');
			}
			
		});
		_this.content.find('#waicCheckRssUrl').on('click', function(e) {
			e.preventDefault();
			var url = _this.content.find('#waicRssUrl').val();
			if (url)
				_this.content.find('#waicCheckRssUrlLink').attr('href', 'https://validator.w3.org/feed/check.cgi?url=' + url)[0].click();
			$(this).blur();
			return false;
		});
	}

}(window.jQuery, window));