(function($, app) {
	"use strict";
	function DatasetPage() {
		this.$obj = this;
		return this.$obj;
	}
	
	DatasetPage.prototype.init = function () {
		var _this = this.$obj;
		//_this.actionTaskIds = false;
		_this.content = $('.waic-dataset-content');
		_this.activeButton = false;
		_this.dsId = $('#waicDSId').val();
		_this.isEdit = _this.dsId > 0;
		_this.dsNameWrapper = $('#waicTaskNameWrapper');
		_this.langSettings = waicParseJSON($('#waicLangSettingsJson').val());
		_this.dataList = _this.content.find('#waicDataList');
		_this.dataListWrapper = _this.dataList.closest('.waic-table-data');
		_this.dataSource = _this.content.find('select[name="source"]');
		_this.uploadForm = $('#waicUploadForm');
		_this.uploadInput = _this.uploadForm.find('input');
		_this.fileTemp = '';
		_this.dataFileList = _this.content.find('#waicDataFileList');
		_this.dataFileListWrapper = _this.dataFileList.closest('.waic-table-data');
		
		_this.postsListTable = _this.content.find('#waicPostsList');
		_this.postsListTableWrapper = _this.postsListTable.closest('.waic-table-data');
		_this.postsSelectTable = _this.content.find('#waicPostsSelect');
		_this.postsSelectTableWrapper = _this.postsSelectTable.closest('.waic-table-list');
		_this.productsSelectTable = _this.content.find('#waicProductsSelect');
		_this.productsSelectTableWrapper = _this.productsSelectTable.closest('.waic-table-list');
		_this.pagesSelectTable = _this.content.find('#waicPagesSelect');
		_this.pagesSelectTableWrapper = _this.pagesSelectTable.closest('.waic-table-list');
		
		_this.initDataListTable();
		_this.initDataFileTable();
		_this.initPostsListTable();
		
		_this.eventsDatasetPage();
	}
	
	DatasetPage.prototype.eventsDatasetPage = function () {
		var _this = this.$obj,
			$format = _this.content.find('#waicFormatData');
		if (_this.dsNameWrapper.length) {
			_this.nameEditBtn = $('<i class="fa fa-fw fa-pencil waic-name-edit-btn">');
			_this.dsNameWrapper.parent().append(_this.nameEditBtn);
			_this.nameEditBtn.on('click', function() {
				_this.showEditNameDialog();
			});
		}
		
		_this.content.find('#waicAddData').on('click', function(e) {
			e.preventDefault();
			_this.activeBodySection = $(this);
			_this.showDataListDialog();
			$(this).blur();
			return false;
		});
		_this.content.find('#waicDeleteData').on('click', function(e) {
			e.preventDefault();
			var removed = false,
				ids = _this.isEdit ? waicParseJSON(_this.content.find('input#waicDataDeleteIds').val(), true) : [];
			_this.dataListWrapper.find('.waicCheckOne:checked').each(function() {
				var $check = $(this),
					id = $check.attr('data-id') || 0;
				if (_this.isEdit && id) ids.push(id);
				_this.dataListObj.row($check.parents('tr')).remove().draw();
				removed = true;
			});
			if (removed) {
				_this.dataListObj.draw();
				if (_this.isEdit) _this.content.find('input#waicDataDeleteIds').val(JSON.stringify(ids));
			}
			$(this).blur();
			return false;
		});
	
		$format.on('change', function() {
			if ($(this).val() == 1) {
				setTimeout(function () {
					_this.dataListObj.draw();
					//if (_this.dataFileListObj) _this.dataFileListObj.draw();
				}, 50);
			}
		});
		$(window).on('resize', function() {
			if ($format.val() == 1) {
				setTimeout(function () {
					_this.dataListObj.draw();
					//if (_this.dataFileListObj) _this.dataFileListObj.draw();
				}, 100);
			}
		});
		_this.dataSource.on('change', function() {
			if ($(this).val() == 2) {
				setTimeout(function () {
					_this.postsTableObj.draw();
				}, 50);
			}
		});
		_this.content.find('#waicUploadFile').off('click').on('click', function(e) {
			e.preventDefault();
			_this.uploadInput.click();
			return false;
		});
		_this.uploadInput.off('change').on('change', function(e) {
			e.preventDefault();
			_this.uploadForm.submit();
			return false;
		});
		_this.uploadForm.off('submit').on('submit', function(e) {
			e.preventDefault();
			var $form = $(this),
				form = new FormData;
			form.append('trainingfile', $form.find('input').prop('files')[0]);
			_this.uploadInput.val('');
			
			_this.uploadFileAndParse(form, 'uploadFile');

			return false;
		});
		_this.content.find('.waic-reset-preview').on('click', function(e) {
			e.preventDefault();
			var $form = $(this),
				form = new FormData;
			_this.uploadFileAndParse(form, 'parseFile');

			return false;
		});
		_this.content.find('#waicAddPosts').on('click', function(e) {
			e.preventDefault();
			_this.activeContentType = _this.content.find('#waicContentType').val();
			switch (_this.activeContentType) {
				case 'post': _this.showPostsDialog(); break;
				case 'page': _this.showPagesDialog(); break;
				case 'product': _this.showProductsDialog(); break;
			}
			$(this).blur();
		});
		_this.content.find('#waicDeletePosts').on('click', function(e){
			e.preventDefault();
			var removed = false;
			_this.postsListTableWrapper.find('.waicCheckOne:checked').each(function() {
				_this.postsTableObj.row($(this).parents('tr')).remove().draw();
				removed = true;
			});
			if (removed) _this.postsTableObj.draw();
			$(this).blur();
			return false;
		});
		_this.content.find('#waicSaveDataset').on('click', function(e) {
			e.preventDefault();
			_this.beforeSave();
			
			var $btn = $(this),
				$form = $('#waicDatasetForm');
				
			_this.content.find('.wbw-section-options').each(function() {
				var $section = $(this);
				if ($section.hasClass('wbw-hidden')) $section.find(':input').addClass('wbw-nosave');
			});
			
			
			$.sendFormWaic({
				elem: $btn,
				data: {
					mod: 'training',
					action: 'saveDataset',
					ds_id: _this.dsId,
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
	DatasetPage.prototype.beforeSave = function () {
		var _this = this.$obj,
		source = _this.dataSource.val();
		if (_this.isEdit || source == 0) {
			var list = [],
				rows = _this.dataListObj.rows().data(),
				cnt = rows.length;
			for (var i = 0; i < cnt; i++) {
				var data = rows[i];
				if (data.length > 2) {
					if (!$(data[0]).attr('data-id')) list.push([data[1],data[2]]);
				}
			}
			_this.content.find('input#waicDataInput').val(JSON.stringify(list));
		} else if (source == 1) {
			var list = [],
				rows = _this.dataFileListObj.rows().data(),
				cnt = rows.length;
			for (var i = 0; i < cnt; i++) {
				var data = rows[i];
				if (data.length > 1) {
					list.push([data[0],data[1]]);
				}
			}
			_this.content.find('input#waicDataFileInput').val(JSON.stringify(list));
		} else if (source == 2) {
			var list = [],
				rows = _this.postsTableObj.rows().nodes(0),
				cnt = rows.length;
			for (var i = 0; i < cnt; i++) {
				var $row = $(rows[i]);
				list.push([$row.find('input.waicCheckOne').attr('data-id'), $row.find('input.waic-post-topic').val()]);
			}
			_this.content.find('input#waicPostsTopics').val(JSON.stringify(list));
		}
	}
	DatasetPage.prototype.uploadFileAndParse = function (form, action) {
		var _this = this.$obj,
			isUpload = action == 'uploadFile',
			$mPrompt = _this.content.find('[name="source1[mapping_prompt]"]'),
			$mCompletion = _this.content.find('[name="source1[mapping_completion]"]'),
			mPrompt = $mPrompt.val(),
			mCompletion = $mCompletion.val();
		
		$.sendFormWaic({
			form: form,
			btn: _this.content.find('#waicUploadFile'),
			appendData: {
				mod: 'training',
				action: action,
				ds_id: this.dsId,
				tmp: _this.fileTemp,
				ext: _this.content.find('[name="source1[ext]"]').val(),
				format: _this.content.find('[name="source1[format]"]').val(),
				separator: _this.content.find('[name="source1[separator]"]').val(),
				mapping_prompt: mPrompt,
				mapping_completion: mCompletion,
			},
			ajax: {
				processData: false,
				contentType: false,
			},
			onSuccess: function(res) {
				if (!res.error && res.data) {
					var format = res.data.format;
					_this.content.find('[name="source1[data_prompt]"]').val('');
					_this.dataFileListObj.rows().remove().draw();
					if (isUpload) {
						var ext = res.data.ext;
						_this.content.find('#waicFileMark').attr('checked', 'checked').trigger('waic-change');
						_this.content.find('.waic-uploaded-name').html(res.data.name);
						_this.content.find('[name="source1[ext]"]').val(ext);
						_this.content.find('[name="source1[format]"]').val(format).trigger('waic-change');
						_this.fileTemp = res.data.tmp;
						if (ext == 'csv') _this.content.find('.for-csv').removeClass('waic-training-hidden');
						else _this.content.find('.for-csv').addClass('waic-training-hidden');
					}
					if (res.data.mapping) {
						$mPrompt.html(res.data.mapping).val(mPrompt);
						$mCompletion.html(res.data.mapping).val(mCompletion);
					}
					if (format == 0) {
						_this.content.find('[name="source1[data_prompt]"]').val(res.data.data_prompt ? res.data.data_prompt : '');
					} else {
						if (res.data.rows) _this.addDataRows(res.data.rows, _this.dataFileListObj, false);
					}
				}
			}
		});
	}
	
	DatasetPage.prototype.initDataListTable = function () {
		var _this = this.$obj,
			strPerPage = ' ' + waicCheckSettings(_this.langSettings, 'lengthMenu');
	
		_this.dataListObj = _this.dataList.DataTable({
			lengthChange: true,
			lengthMenu: [ [10, 100, -1], [10 + strPerPage, 100 + strPerPage, waicCheckSettings(_this.langSettings, 'pageAll')] ],
			paging: true,
			dom: 't<"waic-table-pages"pl>',
			responsive: {details: {display: $.fn.dataTable.Responsive.display.childRowImmediate, type: ''}},
			autoWidth: false,
			columnDefs: [
				{width: "20px", targets: 0},
				{className: "dt-left", targets: [1,2]},
				{"orderable": false, targets: [0, 1, 2]}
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
			preDrawCallback: function (settings, json) {
				$('select[name="waicDataList_length"]').addClass('wbw-nosave');
			},
			fnDrawCallback : function() {
				setTimeout(function () {
					$('#waicDataList_wrapper .dt-paging')[0].style.display = $('#waicDataList_wrapper .dt-paging button').length > 5 ? 'block' : 'none';
				}, 50);
				_this.dataListWrapper.find('.waicCheckAll').prop('checked', false);
				$('select[name="waicDataList_length"]').addClass('wbw-nosave');
				waicInitCheckAll(_this.dataListWrapper);
			}
		});
	}
		
	DatasetPage.prototype.showDataListDialog = function () {
		var _this = this.$obj;
		
		if (!_this.dataListDialog) {
			_this.dataListDialog = $('#waicDataListDialog').removeClass('wbw-hidden').dialog({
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
							_this.content.find('#waicAddData').blur();
							var value = _this.dataListDialog.find('textarea').val();
							_this.addDataRows(value, _this.dataListObj, true);
						},
					},
					{
						text: waicCheckSettings(_this.langSettings, 'cancel-btn'),
						class: 'wbw-button wbw-button-form wbw-button-minor',
						click: function() {
							jQuery(this).dialog('close');
							_this.content.find('#waicAddData').blur();
						}
					}
				],
				open: function() {
					_this.dataListDialog.find('textarea').val('');
					jQuery(this).parent().find('.ui-dialog-buttonset button').removeClass('ui-button ui-corner-all ui-widget');
				}
			});
		}
		_this.dataListDialog.dialog('open');
	}
	DatasetPage.prototype.addDataRows = function( data, $tableObj, withCheck ) {
		var _this = this.$obj,
			isStr = typeof(data) == 'string',
			rows = isStr ? data.split(/\r?\n/) : data,
			cnt = rows ? rows.length : 0,
			paars = [],
			cells = [],
			l = 0;
		for (var i = 0; i < cnt; i++) {
			cells = isStr ? rows[i].split(':') : rows[i];
			l = cells.length;
			if (l > 0 && cells[0].length) {
				if (withCheck) paars.push(['<input type="checkbox" class="waicCheckOne">', cells[0].trim(), l > 1 ? cells[1].trim() : '']);
				else paars.push([cells[0].trim(), l > 1 ? cells[1].trim() : '']);
			}
		}
		if (paars.length) {
			$tableObj.rows.add(paars).draw();
		}
	}
	DatasetPage.prototype.initDataFileTable = function (data) {
		var _this = this.$obj,
			strPerPage = ' ' + waicCheckSettings(_this.langSettings, 'lengthMenu');
		_this.dataFileListObj = _this.dataFileList.DataTable({
			lengthChange: true,
			lengthMenu: [ [10, 100, -1], [10 + strPerPage, 100 + strPerPage, waicCheckSettings(_this.langSettings, 'pageAll')] ],
			paging: true,
			dom: 't<"waic-table-pages"pl>',
			responsive: {details: {display: $.fn.dataTable.Responsive.display.childRowImmediate, type: ''}},
			autoWidth: false,
			columnDefs: [
				{className: "dt-left", targets: [0,1]},
				{"orderable": false, targets: [0, 1]}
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
			preDrawCallback: function (settings, json) {
				$('select[name="waicDataFileList_length"]').addClass('wbw-nosave');
			},
			fnDrawCallback : function() {
					setTimeout(function () {
					$('#waicDataFileList_wrapper .dt-paging')[0].style.display = $('#waicDataFileList_wrapper .dt-paging button').length > 5 ? 'block' : 'none';
				}, 50);
			}
		});
	}
	
	DatasetPage.prototype.showEditNameDialog = function () {
		var _this = this.$obj;
		_this.dsTitleInput = _this.content.find('#waicDsTitle');
	
		if (!_this.dsEditNameDialog) {
			_this.dsEditNameDialog = $('#waicEditNameDialog').removeClass('wbw-hidden').dialog({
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
							var newName = _this.dsEditNameDialog.find('#waicNewName').val();
							if (_this.isEdit) {
								$.sendFormWaic({
									icon: _this.nameEditBtn,
									data: {
										mod: 'training',
										action: 'editDatasetName',
										ds_id: _this.dsId,
										new_name: newName
									},
									onSuccess: function(res) {
										if (!res.error && res.data && res.data.title) {
											_this.dsTitleInput.val(res.data.title);
											_this.dsNameWrapper.text(res.data.title);
										}
									},
								});
							} else {
								_this.dsTitleInput.val(newName);
								_this.dsNameWrapper.text(newName);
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
					_this.dsEditNameDialog.find('#waicNewName').val(_this.dsTitleInput.val());
				},
			});
		}
		_this.dsEditNameDialog.dialog('open');
	}
	
	DatasetPage.prototype.initPostsListTable = function () {
		var _this = this.$obj,
			strPerPage = ' ' + waicCheckSettings(_this.langSettings, 'lengthMenu');
	
		//$.fn.dataTable.ext.classes.sPageButton = 'button button-small wbw-paginate';
		_this.postsTableObj = _this.postsListTable.DataTable({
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
					targets: [1,2,3]
				},
				{
					"orderable": false,
					targets: [0,1,2,3]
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
				setTimeout(function () {
					$('#waicPostsList_wrapper .dt-paging')[0].style.display = $('#waicPostsList_wrapper .dt-paging button').length > 5 ? 'block' : 'none';
				}, 50);
				_this.postsListTableWrapper.find('.waicCheckAll').prop('checked', false);
				waicInitCheckAll(_this.postsListTableWrapper);
			}
		});
	}

	DatasetPage.prototype.showPostsDialog = function () {
		var _this = this.$obj;
		
		if (!_this.postsListDialog) {
			_this.postsListDialog = $('#waicPostsListDialog').removeClass('wbw-hidden').dialog({
				modal: true,
				autoOpen: false,
				position: {my: 'center', at: 'center', of: window},
				width: '90%',
				minHeight: 550,
				dialogClass: "wbw-plugin",
				buttons: [
					{
						text: waicCheckSettings(_this.langSettings, 'add-btn'),
						class: 'wbw-button wbw-button-form wbw-button-main',
						click: function() {
							jQuery(this).dialog('close');
							_this.content.find('#waicAddPosts').blur();
							var list = {};
							_this.postsSelectTableWrapper.find('.waicCheckOne:checked').each(function() {
								var $this = $(this);
								list[$this.attr('data-id')] = $this.closest('tr').find('.waic-post-link').text();
							});
							//console.log(list);
							//var value = _this.postsListDialog.find('#waicTopicList').val();
							_this.addPostsListRows(list);
						},
					},
					{
						text: waicCheckSettings(_this.langSettings, 'cancel-btn'),
						class: 'wbw-button wbw-button-form wbw-button-minor',
						click: function() {
							jQuery(this).dialog('close');
							_this.content.find('#waicAddPosts').blur();
						}
					}
				],
				open: function() {
					//_this.postsListDialog.find('#waicTopicList').val('');
					if (_this.postsSelectTableObj) _this.postsSelectTableObj.draw();
					else _this.initPostsSelectTable();
					jQuery(this).parent().find('.ui-dialog-buttonset button').removeClass('ui-button ui-corner-all ui-widget');
				}
			});
			$('#waicPostsListDialog #waicFilterPosts').on('click', function() {
				if (_this.postsSelectTableObj) _this.postsSelectTableObj.draw();
				$(this).blur();
			});
			
		}
		_this.postsListDialog.dialog('open');
	}
	DatasetPage.prototype.initPostsSelectTable = function () {
		var _this = this.$obj,
			strPerPage = ' ' + waicCheckSettings(_this.langSettings, 'lengthMenu'),
			url = typeof(ajaxurl) == 'undefined' || typeof(ajaxurl) !== 'string' ? WAIC_DATA.ajaxurl : ajaxurl;
	
		_this.postsSelectTableObj = _this.postsSelectTable.DataTable({
			lengthChange: true,
			lengthMenu: [ [10, 100, -1], [10 + strPerPage, 100 + strPerPage, waicCheckSettings(_this.langSettings, 'pageAll')] ],
			paging: true,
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
					targets: [1,2,3]
				},
				{
					"orderable": false,
					targets: [0,2,3]
				}
			],
			orderable: false,
			order: false,
			scrollCollapse: true,
			scrollY: '260px',
			scrollX: false,
			language: {
				loadingRecords: '<div class="waic-leer"></div>',
				paginate: {
					next: waicCheckSettings(_this.langSettings, 'pageNext'),
					previous: waicCheckSettings(_this.langSettings, 'pagePrev'),
					last: '<i class="fa fa-fw fa-angle-right">',
					first: '<i class="fa fa-fw fa-angle-left">'
				},
				lengthMenu: ' _MENU_',
				processing: '<div class="waic-loader"><div class="waic-loader-bar bar1"></div><div class="waic-loader-bar bar2"></div></div>',
			},
			serverSide: true,
			processing: true,
			deferLoading: 1,
			ajax: {
				'url': url + '?mod=training&action=searchPostsList&pl=waic&reqType=ajax&waicNonce=' + WAIC_DATA.waicNonce,
				"type": "POST",
				data: function (d) {
					var filters = $('#waicSearchPostsFilters');
					d.filter_title = filters.find('input[name="post_title"]').val();
					d.filter_categories = filters.find('select[name="post_categories[]"]').val();
					d.filter_tags = filters.find('select[name="post_tags[]"]').val();
					d.post_type = 'post';
				},
				beforeSend: function() {
					_this.selectTableRefreshing = true;
					//$('#wtbpCreateTable').DataTable().column(4).visible($('#wtbpCreateTable_wrapper .dt-buttons input[name="show_variations"]').is(':checked'));
				}
			},
			preDrawCallback: function (settings, json) {
				$('#waicPostsSelect_wrapper .dt-processing').css('top', '35px');
				$('#waicPostsSelect_wrapper .dt-processing > div:not(.waic-loader)').css('display', 'none');
			},
			fnDrawCallback : function() {
				setTimeout(function () {
					$('#waicPostsSelect_wrapper .dt-paging')[0].style.display = $('#waicPostsSelect_wrapper .dt-paging button').length > 5 ? 'block' : 'none';
				}, 50);
				_this.postsSelectTableWrapper.find('.waicCheckAll').prop('checked', false);
				waicInitCheckAll(_this.postsSelectTableWrapper);
				_this.selectTableRefreshing = false;
			}
		});
	}
		
	DatasetPage.prototype.showProductsDialog = function () {
		var _this = this.$obj;
		
		if (!_this.productsListDialog) {
			_this.productsListDialog = $('#waicProductsListDialog').removeClass('wbw-hidden').dialog({
				modal: true,
				autoOpen: false,
				position: {my: 'center', at: 'center', of: window},
				width: '90%',
				minHeight: 550,
				dialogClass: "wbw-plugin",
				buttons: [
					{
						text: waicCheckSettings(_this.langSettings, 'add-btn'),
						class: 'wbw-button wbw-button-form wbw-button-main',
						click: function() {
							jQuery(this).dialog('close');
							_this.content.find('#waicAddPosts').blur();
							var list = {};
							_this.productsSelectTableWrapper.find('.waicCheckOne:checked').each(function() {
								var $this = $(this);
								list[$this.attr('data-id')] = $this.closest('tr').find('.waic-post-link').text();
							});
							_this.addPostsListRows(list);
						},
					},
					{
						text: waicCheckSettings(_this.langSettings, 'cancel-btn'),
						class: 'wbw-button wbw-button-form wbw-button-minor',
						click: function() {
							jQuery(this).dialog('close');
							_this.content.find('#waicAddPosts').blur();
						}
					}
				],
				open: function() {
					//_this.postsListDialog.find('#waicTopicList').val('');
					if (_this.productsSelectTableObj) _this.productsSelectTableObj.draw();
					else _this.initProductsSelectTable();
					jQuery(this).parent().find('.ui-dialog-buttonset button').removeClass('ui-button ui-corner-all ui-widget');
				}
			});
			$('#waicProductsListDialog #waicFilterProducts').on('click', function() {
				if (_this.productsSelectTableObj) _this.productsSelectTableObj.draw();
				$(this).blur();
			});
			
		}
		_this.productsListDialog.dialog('open');
	}
	DatasetPage.prototype.initProductsSelectTable = function () {
		var _this = this.$obj,
			strPerPage = ' ' + waicCheckSettings(_this.langSettings, 'lengthMenu'),
			url = typeof(ajaxurl) == 'undefined' || typeof(ajaxurl) !== 'string' ? WAIC_DATA.ajaxurl : ajaxurl;
	
		_this.productsSelectTableObj = _this.productsSelectTable.DataTable({
			lengthChange: true,
			lengthMenu: [ [10, 100, -1], [10 + strPerPage, 100 + strPerPage, waicCheckSettings(_this.langSettings, 'pageAll')] ],
			paging: true,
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
					targets: [1,2,3]
				},
				{
					"orderable": false,
					targets: [0,2,3]
				}
			],
			orderable: false,
			order: false,
			scrollCollapse: true,
			scrollY: '260px',
			scrollX: false,
			language: {
				loadingRecords: '<div class="waic-leer"></div>',
				paginate: {
					next: waicCheckSettings(_this.langSettings, 'pageNext'),
					previous: waicCheckSettings(_this.langSettings, 'pagePrev'),
					last: '<i class="fa fa-fw fa-angle-right">',
					first: '<i class="fa fa-fw fa-angle-left">'
				},
				lengthMenu: ' _MENU_',
				processing: '<div class="waic-loader"><div class="waic-loader-bar bar1"></div><div class="waic-loader-bar bar2"></div></div>',
			},
			serverSide: true,
			processing: true,
			deferLoading: 1,
			ajax: {
				'url': url + '?mod=training&action=searchPostsList&pl=waic&reqType=ajax&waicNonce=' + WAIC_DATA.waicNonce,
				"type": "POST",
				data: function (d) {
					var filters = $('#waicSearchProductsFilters');
					d.filter_title = filters.find('input[name="post_title"]').val();
					d.filter_categories = filters.find('select[name="post_categories[]"]').val();
					d.filter_tags = filters.find('select[name="post_tags[]"]').val();
					d.post_type = 'product';
				},
				beforeSend: function() {
					_this.selectTableRefreshing = true;
					//$('#wtbpCreateTable').DataTable().column(4).visible($('#wtbpCreateTable_wrapper .dt-buttons input[name="show_variations"]').is(':checked'));
				}
			},
			preDrawCallback: function (settings, json) {
				$('#waicProductsSelect_wrapper .dt-processing').css('top', '35px');
				$('#waicProductsSelect_wrapper .dt-processing > div:not(.waic-loader)').css('display', 'none');
			},
			fnDrawCallback : function() {
				setTimeout(function () {
					$('#waicProductsSelect_wrapper .dt-paging')[0].style.display = $('#waicProductsSelect_wrapper .dt-paging button').length > 5 ? 'block' : 'none';
				}, 50);
				_this.productsSelectTableWrapper.find('.waicCheckAll').prop('checked', false);
				waicInitCheckAll(_this.productsSelectTableWrapper);
				_this.selectTableRefreshing = false;
			}
		});
	}
	DatasetPage.prototype.addPostsListRows = function ( posts ) {
		var _this = this.$obj,
			nodes = _this.postsTableObj.rows().nodes(0),
			cnt = nodes.length,
			ids = [],
			rows = [],
			postType = _this.content.find('#waicContentType option[value='+_this.activeContentType+']').text();

		for (var i = 0; i < cnt; i++) {
			ids.push($(nodes[i]).find('input.waicCheckOne').attr('data-id'));
		}
			
		for (var id in posts) {
			if (ids.indexOf(id) == -1) {
				rows.push(['<input type="checkbox" class="waicCheckOne" data-id="' + id + '">', posts[id], postType, '<input type="text" class="waic-post-topic">']);
			}
		}
		if (rows.length) {
			_this.postsTableObj.rows.add(rows).draw();
		}
	}
	
	DatasetPage.prototype.showPagesDialog = function () {
		var _this = this.$obj;
		
		if (!_this.pagesListDialog) {
			_this.pagesListDialog = $('#waicPagesListDialog').removeClass('wbw-hidden').dialog({
				modal: true,
				autoOpen: false,
				position: {my: 'center', at: 'center', of: window},
				width: '90%',
				minHeight: 550,
				dialogClass: "wbw-plugin",
				buttons: [
					{
						text: waicCheckSettings(_this.langSettings, 'add-btn'),
						class: 'wbw-button wbw-button-form wbw-button-main',
						click: function() {
							jQuery(this).dialog('close');
							_this.content.find('#waicAddPosts').blur();
							var list = {};
							_this.pagesSelectTableWrapper.find('.waicCheckOne:checked').each(function() {
								var $this = $(this);
								list[$this.attr('data-id')] = $this.closest('tr').find('.waic-post-link').text();
							});
							_this.addPostsListRows(list);
						},
					},
					{
						text: waicCheckSettings(_this.langSettings, 'cancel-btn'),
						class: 'wbw-button wbw-button-form wbw-button-minor',
						click: function() {
							jQuery(this).dialog('close');
							_this.content.find('#waicAddPosts').blur();
						}
					}
				],
				open: function() {
					if (_this.pagesSelectTableObj) _this.pagesSelectTableObj.draw();
					else _this.initPagesSelectTable();
					jQuery(this).parent().find('.ui-dialog-buttonset button').removeClass('ui-button ui-corner-all ui-widget');
				}
			});
			$('#waicPagesListDialog #waicFilterPages').on('click', function() {
				if (_this.pagesSelectTableObj) _this.pagesSelectTableObj.draw();
				$(this).blur();
			});
			
		}
		_this.pagesListDialog.dialog('open');
	}
	DatasetPage.prototype.initPagesSelectTable = function () {
		var _this = this.$obj,
			strPerPage = ' ' + waicCheckSettings(_this.langSettings, 'lengthMenu'),
			url = typeof(ajaxurl) == 'undefined' || typeof(ajaxurl) !== 'string' ? WAIC_DATA.ajaxurl : ajaxurl;
	
		_this.pagesSelectTableObj = _this.pagesSelectTable.DataTable({
			lengthChange: true,
			lengthMenu: [ [10, 100, -1], [10 + strPerPage, 100 + strPerPage, waicCheckSettings(_this.langSettings, 'pageAll')] ],
			paging: true,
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
					targets: [1]
				},
				{
					"orderable": false,
					targets: [0]
				}
			],
			orderable: false,
			order: false,
			scrollCollapse: true,
			scrollY: '260px',
			scrollX: false,
			language: {
				loadingRecords: '<div class="waic-leer"></div>',
				paginate: {
					next: waicCheckSettings(_this.langSettings, 'pageNext'),
					previous: waicCheckSettings(_this.langSettings, 'pagePrev'),
					last: '<i class="fa fa-fw fa-angle-right">',
					first: '<i class="fa fa-fw fa-angle-left">'
				},
				lengthMenu: ' _MENU_',
				processing: '<div class="waic-loader"><div class="waic-loader-bar bar1"></div><div class="waic-loader-bar bar2"></div></div>',
			},
			serverSide: true,
			processing: true,
			deferLoading: 1,
			ajax: {
				'url': url + '?mod=training&action=searchPostsList&pl=waic&reqType=ajax&waicNonce=' + WAIC_DATA.waicNonce,
				"type": "POST",
				data: function (d) {
					var filters = $('#waicSearchPagesFilters');
					d.filter_title = filters.find('input[name="post_title"]').val();
					d.post_type = 'page';
				},
				beforeSend: function() {
					_this.selectTableRefreshing = true;
					//$('#wtbpCreateTable').DataTable().column(4).visible($('#wtbpCreateTable_wrapper .dt-buttons input[name="show_variations"]').is(':checked'));
				}
			},
			preDrawCallback: function (settings, json) {
				$('#waicPagesSelect_wrapper .dt-processing').css('top', '35px');
				$('#waicPagesSelect_wrapper .dt-processing > div:not(.waic-loader)').css('display', 'none');
			},
			fnDrawCallback : function() {
				setTimeout(function () {
					$('#waicPagesSelect_wrapper .dt-paging')[0].style.display = $('#waicPagesSelect_wrapper .dt-paging button').length > 5 ? 'block' : 'none';
				}, 50);
				_this.pagesSelectTableWrapper.find('.waicCheckAll').prop('checked', false);
				waicInitCheckAll(_this.pagesSelectTableWrapper);
				_this.selectTableRefreshing = false;
			}
		});
	}
	
	app.waicDatasetPage = new DatasetPage();

	$(document).ready(function () {
		app.waicDatasetPage.init();
	});

}(window.jQuery, window));
