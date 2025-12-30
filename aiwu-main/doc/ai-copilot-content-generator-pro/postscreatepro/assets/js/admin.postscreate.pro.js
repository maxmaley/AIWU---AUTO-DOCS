(function ($, app) {
"use strict";
	var PostsCreatePage = app.waicPostsCreatePage;

	PostsCreatePage.constructor.prototype.initPro = function () {
		var _this = this.$obj;

		_this.topicKeywordsTable = _this.content.find('#waicTopicKeywordsList');
		_this.topicKeywordsWrapper = _this.topicKeywordsTable.closest('.waic-table-data');
		_this.initTopicKeywordsTable();
		_this.eventsPostsCreatePagePro();
		
	}
	
	PostsCreatePage.constructor.prototype.eventsPostsCreatePagePro = function () {
		var _this = this.$obj;
		_this.content.find('#waicAddTopics').on('click', function(e){
			e.preventDefault();
			_this.activeBodySection = $(this);
			_this.showTopicListDialog();
			$(this).blur();
			return false;
		});
		_this.content.find('#waicDeleteTopics').on('click', function(e){
			e.preventDefault();
			var removed = false;
			_this.topicKeywordsWrapper.find('.waicCheckOne:checked').each(function() {
				_this.topicKeywordsObj.row($(this).parents('tr')).remove().draw();
				removed = true;
			});
			if (removed) _this.topicKeywordsObj.draw();
			$(this).blur();
			return false;
		});
						
		_this.taskMode.on('change', function() {
			if (_this.taskMode.val() == 'bulk') {
				setTimeout(function () {
					_this.topicKeywordsObj.draw();
				}, 50);
			}
		});
		$(window).on('resize', function() {
			if (_this.taskMode.val() == 'bulk') {
				setTimeout(function () {
					_this.topicKeywordsObj.draw();
				}, 100);
			}
		});
	
	}
	PostsCreatePage.constructor.prototype.initTopicKeywordsTable = function () {
		var _this = this.$obj,
			strPerPage = ' ' + waicCheckSettings(_this.langSettings, 'lengthMenu');
	
		//$.fn.dataTable.ext.classes.sPageButton = 'button button-small wbw-paginate';
		_this.topicKeywordsObj = _this.topicKeywordsTable.DataTable({
			lengthChange: true,
			lengthMenu: [ [10, 100, -1], [10 + strPerPage, 100 + strPerPage, waicCheckSettings(_this.langSettings, 'pageAll')] ],
			paging: true,
			//dom: '<"pull-right"l>rtip',
			dom: 't<"waic-table-pages"pl>',
			responsive: {details: {display: $.fn.dataTable.Responsive.display.childRowImmediate, type: ''}},
			autoWidth: false,
			columnDefs: [
				{
					width: "20px",
					targets: 0
				},
				{
					className: "dt-left",
					targets: [1,2]
				},
				{
					"orderable": false,
					targets: [0, 1, 2]
				}
			],
			orderable: false,
			order: false,
			scrollCollapse: true,
			scrollY: '260px',
			scrollX: false,
			language: {
				emptyTable: waicCheckSettings(_this.langSettings, 'emptyTable'),
				loadingRecords: '*',
				paginate: {
					next: waicCheckSettings(_this.langSettings, 'pageNext'),
					previous: waicCheckSettings(_this.langSettings, 'pagePrev'),
					last: '<i class="fa fa-fw fa-angle-right">',
					first: '<i class="fa fa-fw fa-angle-left">'
				},
				lengthMenu: ' _MENU_',
			},
			fnDrawCallback : function() {
				/*$('#waicTopicKeywordsList_wrapper .dt-paging')[0].style.display = $('#waicTopicKeywordsList_wrapper .dt-paging  span .wbw-paginate').length > 1 ? 'block' : 'none';
				if (_this.topicKeywordsTable.height() > 250) {
					_this.topicKeywordsTable.closest('.dataTables_scroll').removeClass('waic-bordered-wrapper');
				} else {
					_this.topicKeywordsTable.closest('.dataTables_scroll').addClass('waic-bordered-wrapper');
				}*/
				setTimeout(function () {
					$('#waicTopicKeywordsList_wrapper .dt-paging')[0].style.display = $('#waicTopicKeywordsList_wrapper .dt-paging button').length > 5 ? 'block' : 'none';
				}, 50);
				_this.topicKeywordsWrapper.find('.waicCheckAll').prop('checked', false);
				waicInitCheckAll(_this.topicKeywordsWrapper);
			}
		});
	}
		
	PostsCreatePage.constructor.prototype.showTopicListDialog = function () {
		var _this = this.$obj;
		
		if (!_this.topicListDialog) {
			_this.topicListDialog = $('#waicTopicListDialog').removeClass('wbw-hidden').dialog({
				modal: true,
				autoOpen: false,
				position: {my: 'center', at: 'center', of: window},
				width: '700px',
				dialogClass: "wbw-plugin",
				buttons: [
					{
						text: waicCheckSettings(_this.langSettings, 'add-btn'),
						class: 'wbw-button wbw-button-form wbw-button-main',
						click: function() {
							jQuery(this).dialog('close');
							_this.content.find('#waicAddTopics').blur();
							var value = _this.topicListDialog.find('#waicTopicList').val();
							_this.addTopicKeywordsRows(value);
						},
					},
					{
						text: waicCheckSettings(_this.langSettings, 'cancel-btn'),
						class: 'wbw-button wbw-button-form wbw-button-minor',
						click: function() {
							jQuery(this).dialog('close');
							_this.content.find('#waicAddTopics').blur();
						}
					}
				],
				open: function() {
					_this.topicListDialog.find('#waicTopicList').val('');
					jQuery(this).parent().find('.ui-dialog-buttonset button').removeClass('ui-button ui-corner-all ui-widget');
				}
			});
		}
		_this.topicListDialog.dialog('open');
	}
	PostsCreatePage.constructor.prototype.addTopicKeywordsRows = function ( data ) {
		var _this = this.$obj,
			rows = data.split(/\r?\n/),
			cnt = rows ? rows.length : 0,
			topics = [],
			cells = [],
			l = 0;
		for(var i = 0; i < cnt; i++) {
			cells = rows[i].split(':');
			l = cells.length;
			if (l > 0 && cells[0].length) {
				topics.push(['<input type="checkbox" class="waicCheckOne">', cells[0].trim(), l > 1 ? cells[1].trim() : '']);
			}
		}
		if (topics.length) {
			_this.topicKeywordsObj.rows.add(topics).draw();
		}
	}
	PostsCreatePage.constructor.prototype.beforeSavePro = function () {
		var _this = this.$obj,
			topics = [],
			rows = _this.topicKeywordsObj.rows().data(),
			cnt = rows.length;
		for (var i = 0; i < cnt; i++) {
			var data = rows[i];
			if (data.length > 2) topics.push([data[1],data[2]]);
		}
		
		_this.content.find('#waicBulkTopics').val(JSON.stringify(topics));
	}

	
}(window.jQuery, window));
