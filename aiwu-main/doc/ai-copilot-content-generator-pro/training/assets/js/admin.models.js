(function($, app) {
	"use strict";
	function ModelPage() {
		this.$obj = this;
		return this.$obj;
	}
	
	ModelPage.prototype.init = function () {
		var _this = this.$obj;
		_this.content = $('.waic-model-content');

		_this.ftId = $('#waicFTId').val();
		_this.isEdit = _this.ftId > 0;
		_this.ftNameWrapper = $('#waicTaskNameWrapper');
		_this.langSettings = waicParseJSON($('#waicLangSettingsJson').val());

		_this.eventsModelPage();
	}
	
	ModelPage.prototype.eventsModelPage = function () {
		var _this = this.$obj;
		
		if (_this.ftNameWrapper.length) {
			_this.nameEditBtn = $('<i class="fa fa-fw fa-pencil waic-name-edit-btn">');
			_this.ftNameWrapper.parent().append(_this.nameEditBtn);
			_this.nameEditBtn.on('click', function() {
				_this.showEditNameDialog();
			});
		}
		
		_this.content.find('#waicSaveModel').on('click', function(e){
			e.preventDefault();
			
			var $btn = $(this),
				$form = $('#waicModelForm');
			
			$.sendFormWaic({
				elem: $btn,
				data: {
					mod: 'training',
					action: 'createModel',
					ft_id: _this.ftId,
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
	}
	
	ModelPage.prototype.showEditNameDialog = function () {
		var _this = this.$obj;
		_this.ftTitleInput = _this.content.find('#waicFtTitle');
	
		if (!_this.ftEditNameDialog) {
			_this.ftEditNameDialog = $('#waicEditNameDialog').removeClass('wbw-hidden').dialog({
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
							var newName = _this.ftEditNameDialog.find('#waicNewName').val();
							if (_this.isEdit) {
								$.sendFormWaic({
									icon: _this.nameEditBtn,
									data: {
										mod: 'training',
										action: 'editModelName',
										ft_id: _this.ftId,
										new_name: newName
									},
									onSuccess: function(res) {
										if (!res.error && res.data && res.data.title) {
											_this.ftTitleInput.val(res.data.title);
											_this.ftNameWrapper.text(res.data.title);
										}
									},
								});
							} else {
								_this.ftTitleInput.val(newName);
								_this.ftNameWrapper.text(newName);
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
					_this.ftEditNameDialog.find('#waicNewName').val(_this.ftTitleInput.val());
				},
			});
		}
		_this.ftEditNameDialog.dialog('open');
	}
	
	app.waicModelPage = new ModelPage();

	$(document).ready(function () {
		app.waicModelPage.init();
	});

}(window.jQuery, window));
