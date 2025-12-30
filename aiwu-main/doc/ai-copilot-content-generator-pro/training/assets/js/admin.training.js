(function($, app) {
	"use strict";
	function TrainingPage() {
		this.$obj = this;
		return this.$obj;
	}
	
	TrainingPage.prototype.init = function () {
		var _this = this.$obj;
		_this.actionIds = false;
		_this.content = $('.wbw-tabs-content');
		_this.activeButton = false;
		_this.langSettings = waicParseJSON($('#waicLangSettingsJson').val());
		_this.datasetsTable = $('#waicDatasetsList');
		_this.modelsTable = $('#waicModelsList');
		_this.embedsTable = $('#waicEmbedsList');
		
		_this.eventsTrainingPage();
	}
	TrainingPage.prototype.initTabs = function (tab) {
		var _this = this.$obj;
		if (tab == 'content-tab-datasets') {
			if (!_this.datasetsTableObj) _this.initDatasetsTable();
			else _this.datasetsTableObj.ajax.reload();
		} else if (tab == 'content-tab-models') {
			if (!_this.modelsTableObj) _this.initModelsTable();
			else _this.modelsTableObj.ajax.reload();
		} else if (tab == 'content-tab-embeds') {
			if (!_this.embedsTableObj) _this.initEmbedsTable();
			else _this.embedsTableObj.ajax.reload();
		}
	}
	TrainingPage.prototype.eventsTrainingPage = function () {
		var _this = this.$obj;
		_this.content.find('.wbw-tab-content').on('waic-tab-change', function() {
			_this.initTabs($(this).attr('id'));
		});
		var $activeTab = _this.content.find('.wbw-tab-content.active');
		if ($activeTab.length == 1) {
			_this.initTabs($activeTab.attr('id'));
		}
	}
	TrainingPage.prototype.initDatasetsTable = function () {
		var _this = this.$obj,
			url = typeof(ajaxurl) == 'undefined' || typeof(ajaxurl) !== 'string' ? WAIC_DATA.ajaxurl : ajaxurl,
			strPerPage = ' ' + waicCheckSettings(_this.langSettings, 'lengthMenu');
		$.fn.dataTable.ext.classes.sPageButton = 'button button-small wbw-paginate';
		
		_this.datasetsTableObj = _this.datasetsTable.DataTable({
			serverSide: true,
			processing: true,
			ajax: {
				'url': url + '?mod=training&action=getDatasetsList&pl=waic&reqType=ajax&waicNonce=' + WAIC_DATA.waicNonce,
				'type': 'POST',
			},
			search: true,
			lengthChange: true,
			lengthMenu: [ [10, 100, -1], [10 + strPerPage, 100 + strPerPage, "All"] ],
			paging: true,
			dom: 'Brt<"waic-table-pages"pl>',
			responsive: {details: {display: $.fn.dataTable.Responsive.display.childRowImmediate, type: ''}},
			autoWidth: false,
			columnDefs: [
				{width: "40px", targets: [0,1]},
				{className: "dt-left", targets: [2,3,4]},
				{className: "dt-right", targets: [5]},
				{"orderable": false, targets: [0,7]}
			],
			order: [[ 1, 'desc' ]],
			buttons: [
				{
					text: waicCheckSettings(_this.langSettings, 'btn-create'),
					className: 'wbw-button wbw-button-hero wbw-button-main wbw-button-form waic-create-button',
					action: function (e, dt, node, config) {
						_this.content.find('#waicDatasetCreate')[0].click();
					}
				},
				{
					text: waicCheckSettings(_this.langSettings, 'btn-delete'),
					className: 'wbw-button wbw-button-small disabled waic-delete-button waic-group-button',
					action: function (e, dt, node, config) {
						_this.setActionIds(_this.datasetsTable);
						if (_this.actionIds) {
							_this.activeButton = node;
							_this.currentTableObj = _this.datasetsTableObj;
							waicShowConfirm(waicCheckSettings(_this.langSettings, 'confirm-delete-ds'), 'waicTrainingPage', 'doAction', 'deleteDatasets');
						}
					}
				},
				{
					text: waicCheckSettings(_this.langSettings, 'btn-ft'),
					className: 'wbw-button wbw-button-small disabled waic-model-button waic-group-button',
					action: function (e, dt, node, config) {
						_this.setActionIds(_this.datasetsTable, 1);
						
						if (_this.actionIds) {
							_this.activeButton = node
							var $link = _this.content.find('#waicModelCreate');
							if ($link) {
								$link.attr('href', $link.attr('href') + '&dsids=' + _this.actionIds.join(','))[0].click();
							}
						} else {
							waicShowAlert(waicCheckSettings(_this.langSettings, 'alert-create-ft'))
						}
					}
				},
				{
					text: waicCheckSettings(_this.langSettings, 'btn-embed'),
					className: 'wbw-button wbw-button-small disabled waic-embed-button waic-group-button',
					action: function (e, dt, node, config) {
						_this.setActionIds(_this.datasetsTable, 0);
						if (_this.actionIds) {
							_this.activeButton = node
							var $link = _this.content.find('#waicEmbedCreate');
							if ($link) {
								$link.attr('href', $link.attr('href') + '&dsids=' + _this.actionIds.join(','))[0].click();
							}
						} else {
							waicShowAlert(waicCheckSettings(_this.langSettings, 'alert-create-ft'))
						}
					}
				},
			],
			language: {
				emptyTable: waicCheckSettings(_this.langSettings, 'emptyTableDS'),
				loadingRecords: '<div class="waic-leer-mini"></div>',
				paginate: {
					next: waicCheckSettings(_this.langSettings, 'pageNext'),
					previous: waicCheckSettings(_this.langSettings, 'pagePrev'),
					last: '<i class="fa fa-fw fa-angle-right">',
					first: '<i class="fa fa-fw fa-angle-left">'  
				},
				lengthMenu: ' _MENU_',
				search: '_INPUT_',
				processing: '<div class="waic-loader"><div class="waic-loader-bar bar1"></div><div class="waic-loader-bar bar2"></div></div>',
			},
			preDrawCallback: function (settings, json) {
				$('#waicDatasetsList_wrapper .dt-buttons button').removeClass('dt-button');
				$('#waicDatasetsList_wrapper .dt-processing').css('top', '72px');
				$('#waicDatasetsList_wrapper .dt-processing > div:not(.waic-loader)').css('display', 'none');
			},
			drawCallback: function() {
				setTimeout(function () {
					$('#waicDatasetsList_wrapper .dt-paging')[0].style.display = $('#waicDatasetsList_wrapper .dt-paging button').length > 5 ? 'block' : 'none';
				}, 50);
				_this.datasetsTable.find('.waicCheckAll').prop('checked', false);
				_this.datasetsGroupButtons.addClass('disabled');
			}
		});
		waicInitCheckAll(_this.datasetsTable);
		_this.datasetsGroupButtons = _this.datasetsTable.parent().find('.waic-group-button');
		_this.datasetsTable.on('change', '.waicCheckAll, .waicCheckOne', function(e) {
			if (_this.datasetsTable.find('.waicCheckOne:checked').length) {
				_this.datasetsGroupButtons.removeClass('disabled');
			} else {
				_this.datasetsGroupButtons.addClass('disabled');
			}
		});
	}
	TrainingPage.prototype.initModelsTable = function () {
		var _this = this.$obj,
			url = typeof(ajaxurl) == 'undefined' || typeof(ajaxurl) !== 'string' ? WAIC_DATA.ajaxurl : ajaxurl,
			strPerPage = ' ' + waicCheckSettings(_this.langSettings, 'lengthMenu');
		$.fn.dataTable.ext.classes.sPageButton = 'button button-small wbw-paginate';
		
		_this.modelsTableObj = _this.modelsTable.DataTable({
			serverSide: true,
			processing: true,
			ajax: {
				'url': url + '?mod=training&action=getModelsList&pl=waic&reqType=ajax&waicNonce=' + WAIC_DATA.waicNonce,
				'type': 'POST',
			},
			search: true,
			lengthChange: true,
			lengthMenu: [ [10, 100, -1], [10 + strPerPage, 100 + strPerPage, "All"] ],
			paging: true,
			dom: 'Brt<"waic-table-pages"pl>',
			responsive: {details: {display: $.fn.dataTable.Responsive.display.childRowImmediate, type: ''}},
			autoWidth: false,
			columnDefs: [
				{width: "40px", targets: [0,1]},
				{className: "dt-left", targets: [2,3,4]},
				{className: "dt-right", targets: [5]},
				{"orderable": false, targets: [0,4]}
			],
			order: [[ 1, 'desc' ]],
			buttons: [
				{
					text: waicCheckSettings(_this.langSettings, 'btn-create'),
					className: 'wbw-button wbw-button-hero wbw-button-main wbw-button-form waic-create-button',
					action: function (e, dt, node, config) {
						_this.content.find('#waicModelCreate')[0].click();
					}
				},
				{
					text: waicCheckSettings(_this.langSettings, 'btn-delete'),
					className: 'wbw-button wbw-button-small disabled waic-delete-button waic-group-button',
					action: function (e, dt, node, config) {
						_this.setActionIds(_this.modelsTable);
						if (_this.actionIds) {
							_this.activeButton = node;
							_this.currentTableObj = _this.modelsTableObj;
							waicShowConfirm(waicCheckSettings(_this.langSettings, 'confirm-delete-ft'), 'waicTrainingPage', 'doAction', 'deleteModels');
						}
					}
				},
			],
			language: {
				emptyTable: waicCheckSettings(_this.langSettings, 'emptyTableFT'),
				loadingRecords: '<div class="waic-leer-mini"></div>',
				paginate: {
					next: waicCheckSettings(_this.langSettings, 'pageNext'),
					previous: waicCheckSettings(_this.langSettings, 'pagePrev'),
					last: '<i class="fa fa-fw fa-angle-right">',
					first: '<i class="fa fa-fw fa-angle-left">'  
				},
				lengthMenu: ' _MENU_',
				search: '_INPUT_',
				processing: '<div class="waic-loader"><div class="waic-loader-bar bar1"></div><div class="waic-loader-bar bar2"></div></div>',
			},
			preDrawCallback: function (settings, json) {
				$('#waicModelsList_wrapper .dt-buttons button').removeClass('dt-button');
				$('#waicModelsList_wrapper .dt-processing').css('top', '72px');
				$('#waicModelsList_wrapper .dt-processing > div:not(.waic-loader)').css('display', 'none');
			},
			drawCallback: function() {
				setTimeout(function () {
					$('#waicModelsList_wrapper .dt-paging')[0].style.display = $('#waicModelsList_wrapper .dt-paging button').length > 5 ? 'block' : 'none';
				}, 50);
				_this.modelsTable.find('.waicCheckAll').prop('checked', false);
				_this.modelsGroupButtons.addClass('disabled');
				waicInitTooltips('#waicModelsList');
			}
		});
		waicInitCheckAll(_this.modelsTable);
		_this.modelsGroupButtons = _this.modelsTable.parent().find('.waic-group-button');
		_this.modelsTable.on('change', '.waicCheckAll, .waicCheckOne', function(e) {
			if (_this.modelsTable.find('.waicCheckOne:checked').length) {
				_this.modelsGroupButtons.removeClass('disabled');
			} else {
				_this.modelsGroupButtons.addClass('disabled');
			}
		});

	}
	TrainingPage.prototype.initEmbedsTable = function () {
		var _this = this.$obj,
			url = typeof(ajaxurl) == 'undefined' || typeof(ajaxurl) !== 'string' ? WAIC_DATA.ajaxurl : ajaxurl,
			strPerPage = ' ' + waicCheckSettings(_this.langSettings, 'lengthMenu');
		$.fn.dataTable.ext.classes.sPageButton = 'button button-small wbw-paginate';
		
		_this.embedsTableObj = _this.embedsTable.DataTable({
			serverSide: true,
			processing: true,
			ajax: {
				'url': url + '?mod=training&action=getEmbedsList&pl=waic&reqType=ajax&waicNonce=' + WAIC_DATA.waicNonce,
				'type': 'POST',
			},
			search: true,
			lengthChange: true,
			lengthMenu: [ [10, 100, -1], [10 + strPerPage, 100 + strPerPage, "All"] ],
			paging: true,
			dom: 'Brt<"waic-table-pages"pl>',
			responsive: {details: {display: $.fn.dataTable.Responsive.display.childRowImmediate, type: ''}},
			autoWidth: false,
			columnDefs: [
				{width: "40px", targets: [0,1]},
				{className: "dt-left", targets: [2,3,4]},
				{className: "dt-right", targets: [5]},
				{"orderable": false, targets: [0,4]}
			],
			order: [[ 1, 'desc' ]],
			buttons: [
				{
					text: waicCheckSettings(_this.langSettings, 'btn-create'),
					className: 'wbw-button wbw-button-hero wbw-button-main wbw-button-form waic-create-button',
					action: function (e, dt, node, config) {
						_this.content.find('#waicEmbedCreate')[0].click();
					}
				},
				{
					text: waicCheckSettings(_this.langSettings, 'btn-delete'),
					className: 'wbw-button wbw-button-small disabled waic-delete-button waic-group-button',
					action: function (e, dt, node, config) {
						_this.setActionIds(_this.embedsTable);
						if (_this.actionIds) {
							_this.activeButton = node;
							_this.currentTableObj = _this.embedsTableObj;
							waicShowConfirm(waicCheckSettings(_this.langSettings, 'confirm-delete-em'), 'waicTrainingPage', 'doAction', 'deleteModels');
						}
					}
				},
			],
			language: {
				emptyTable: waicCheckSettings(_this.langSettings, 'emptyTableEm'),
				loadingRecords: '<div class="waic-leer-mini"></div>',
				paginate: {
					next: waicCheckSettings(_this.langSettings, 'pageNext'),
					previous: waicCheckSettings(_this.langSettings, 'pagePrev'),
					last: '<i class="fa fa-fw fa-angle-right">',
					first: '<i class="fa fa-fw fa-angle-left">'  
				},
				lengthMenu: ' _MENU_',
				search: '_INPUT_',
				processing: '<div class="waic-loader"><div class="waic-loader-bar bar1"></div><div class="waic-loader-bar bar2"></div></div>',
			},
			preDrawCallback: function (settings, json) {
				$('#waicEmbedsList_wrapper .dt-buttons button').removeClass('dt-button');
				$('#waicEmbedsList_wrapper .dt-processing').css('top', '72px');
				$('#waicEmbedsList_wrapper .dt-processing > div:not(.waic-loader)').css('display', 'none');
			},
			drawCallback: function() {
				setTimeout(function () {
					$('#waicEmbedsList_wrapper .dt-paging')[0].style.display = $('#waicEmbedsList_wrapper .dt-paging button').length > 5 ? 'block' : 'none';
				}, 50);
				_this.embedsTable.find('.waicCheckAll').prop('checked', false);
				_this.embedsGroupButtons.addClass('disabled');
				waicInitTooltips('#waiEmbedsList');
			}
		});
		waicInitCheckAll(_this.embedsTable);
		_this.embedsGroupButtons = _this.embedsTable.parent().find('.waic-group-button');
		_this.embedsTable.on('change', '.waicCheckAll, .waicCheckOne', function(e) {
			if (_this.embedsTable.find('.waicCheckOne:checked').length) {
				_this.embedsGroupButtons.removeClass('disabled');
			} else {
				_this.embedsGroupButtons.addClass('disabled');
			}
		});

	}
	TrainingPage.prototype.setActionIds = function ($table, typ ) {
		var _this = this.$obj,
			ids = [],
			error = false,
			isType = typeof(typ) != 'undefined';
		$table.find('.waicCheckOne:checked').each(function () {
			var $checkbox = $(this);
			if (isType) {
				if ($checkbox.attr('data-type') == typ) ids.push($checkbox.attr('data-id'));
				else error = true;
			} else ids.push($checkbox.attr('data-id'));
		});
		_this.actionIds = ids.length && !error ? ids : false;
	}
	TrainingPage.prototype.doAction = function ($action) {
		var _this = this.$obj;

		if ($('.waic-group-button.wbw-waiting').length == 0) {
			$.sendFormWaic({
				elem: _this.activeButton,
				data: {
					mod: 'training', 
					action: $action, 
					ids: _this.actionIds,
				},
				onSuccess: function(res) {
					if (!res.error) {
						_this.currentTableObj.ajax.reload();
					}
				}
			});
		}
	}

	app.waicTrainingPage = new TrainingPage();

	$(document).ready(function () {
		app.waicTrainingPage.init();
	});

}(window.jQuery, window));
