(function($, app) {
	"use strict";
	function EmbedingPage() {
		this.$obj = this;
		return this.$obj;
	}
	
	EmbedingPage.prototype.init = function () {
		var _this = this.$obj;
		_this.content = $('.waic-embed-content');

		_this.emId = $('#waicEmId').val();
		_this.isEdit = _this.emId > 0;
		_this.emNameWrapper = $('#waicTaskNameWrapper');
		_this.langSettings = waicParseJSON($('#waicLangSettingsJson').val());

		_this.eventsEmbedPage();
	}
	
	EmbedingPage.prototype.eventsEmbedPage = function () {
		var _this = this.$obj;
		
		if (_this.emNameWrapper.length) {
			_this.nameEditBtn = $('<i class="fa fa-fw fa-pencil waic-name-edit-btn">');
			_this.emNameWrapper.parent().append(_this.nameEditBtn);
			_this.nameEditBtn.on('click', function() {
				_this.showEditNameDialog();
			});
		}
		
		_this.content.find('#waicTestConnection').on('click', function(e){
			e.preventDefault();
			
			var $btn = $(this),
				$form = $('#waicEmbedForm');
			
			$.sendFormWaic({
				elem: $btn,
				data: {
					mod: 'training',
					action: 'testEmbedConnection',
					params: jsonInputsWaic($form, true),
				},
				onSuccess: function(res) {
					/*if (!res.error && res.data && res.data.redirect) {
						jQuery(location).attr('href', res.data.redirect);
					}*/
				}
			});
			return false;
		});
		
		_this.content.find('#waicSaveEmbed').on('click', function(e){
			e.preventDefault();
			
			var $btn = $(this),
				$form = $('#waicEmbedForm');
			
			$.sendFormWaic({
				elem: $btn,
				data: {
					mod: 'training',
					action: 'createEmbed',
					em_id: _this.emId,
					params: jsonInputsWaic($form, true),
				},
				onSuccess: function(res) {
					if (!res.error && res.data && res.data.redirect) {
						jQuery(location).attr('href', res.data.redirect);
					}
				}
			});
			return false;
		});
		_this.content.find('.wbw-button-back').click(function(e){
			e.preventDefault();
			$('#waicBackLink').get(0).click();
			return false;
		});
		_this.content.find('#waicViewEmbed').click(function(e){
			e.preventDefault();
			$('#waicViewLink').get(0).click();
			return false;
		});
	}
	
	EmbedingPage.prototype.showEditNameDialog = function () {
		var _this = this.$obj;
		_this.emTitleInput = _this.content.find('#waicEmTitle');
	
		if (!_this.emEditNameDialog) {
			_this.emEditNameDialog = $('#waicEditNameDialog').removeClass('wbw-hidden').dialog({
				modal: true,
				autoOpen: false,
				position: {my: 'center', at: 'center', of: window},
				width: '500px',
				dialogClass: "wbw-plugin",
				buttons: [
					{
						text: waicCheckSettings(_this.langSettings, 'add-btn'),
						class: 'wbw-button wbw-button-form wbw-button-main',
						click: function(e) {
							var newName = _this.emEditNameDialog.find('#waicNewName').val();
							if (_this.isEdit) {
								$.sendFormWaic({
									icon: _this.nameEditBtn,
									data: {
										mod: 'training',
										action: 'editEmbedName',
										em_id: _this.emId,
										new_name: newName
									},
									onSuccess: function(res) {
										if (!res.error && res.data && res.data.title) {
											_this.emTitleInput.val(res.data.title);
											_this.emNameWrapper.text(res.data.title);
										}
									},
								});
							} else {
								_this.emTitleInput.val(newName);
								_this.emNameWrapper.text(newName);
							}
							jQuery(this).dialog('close');
						}
					},
					{
						text: waicCheckSettings(_this.langSettings, 'cancel-btn'),
						class: 'wbw-button wbw-button-form wbw-button-minor',
						click: function() {
							jQuery(this).dialog('close');
						}
					}
				],
				open: function() {
					_this.emEditNameDialog.find('#waicNewName').val(_this.emTitleInput.val());
				},
			});
		}
		_this.emEditNameDialog.dialog('open');
	}
	
	app.waicEmbedingPage = new EmbedingPage();

	$(document).ready(function () {
		app.waicEmbedingPage.init();
	});

}(window.jQuery, window));
