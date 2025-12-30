<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
if (!class_exists('WaicDbUpdater')) {
	class WaicDbUpdater {
		private static $versionOption = 'waic_pro_db_version'; 
		public static function update( $path ) {
			global $wpdb;
			$wpPrefix = $wpdb->prefix;
			if ( ! function_exists( 'get_plugin_data' ) ) {
				require_once ABSPATH . 'wp-admin/includes/plugin.php';
			}
			$plugin_data = get_file_data( $path, array('Version' => 'Version') );
			$currentVersion = $plugin_data['Version'];
			$saveVersion = get_option($wpPrefix . self::$versionOption, 0);
			if (!$saveVersion || version_compare($currentVersion, $saveVersion, '>')) {
				self::runUpdate();
				update_option($wpPrefix . self::$versionOption, $currentVersion);
			}
		}
		public static function runUpdate() {
			if (!class_exists('WaicDb')) {
				return;
			}
			require_once ABSPATH . 'wp-admin/includes/upgrade.php';
			
			if (!WaicDb::exist('@__datasets')) {
				dbDelta(WaicDb::prepareQuery("CREATE TABLE IF NOT EXISTS `@__datasets` (
					`id` bigint NOT NULL AUTO_INCREMENT,
					`author` INT NOT NULL DEFAULT 0,
					`title` VARCHAR(250) DEFAULT '',
					`source` TINYINT(1) NOT NULL DEFAULT 0,
					`format` TINYINT(1) NOT NULL DEFAULT 0,
					`status` TINYINT(1) NOT NULL DEFAULT 0,
					`tokens` INT(11) NOT NULL DEFAULT 0,
					`params` MEDIUMTEXT NOT NULL,
					`created` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
					`updated` TIMESTAMP NULL,
					PRIMARY KEY (`id`)
				) DEFAULT CHARSET=utf8mb4;"));
			}
			if (!WaicDb::exist('@__ds_data')) {
				dbDelta(WaicDb::prepareQuery("CREATE TABLE IF NOT EXISTS `@__ds_data` (
					`id` bigint NOT NULL AUTO_INCREMENT,
					`ds_id` INT(11) NOT NULL DEFAULT 0,
					`prompt` MEDIUMTEXT NOT NULL,
					`completion` MEDIUMTEXT NOT NULL DEFAULT '',
					`obj_id` INT(11) NOT NULL DEFAULT 0,
					PRIMARY KEY (`id`),
					INDEX `ds_obj` (`ds_id`, `obj_id`)
				) DEFAULT CHARSET=utf8mb4;"));
			}
			if (!WaicDb::exist('@__training')) {
				dbDelta(WaicDb::prepareQuery("CREATE TABLE IF NOT EXISTS `@__training` (
					`id` bigint NOT NULL AUTO_INCREMENT,
					`author` INT NOT NULL DEFAULT 0,
					`obj_type` TINYINT(1) NOT NULL DEFAULT 0,
					`title` VARCHAR(250) DEFAULT '',
					`obj_key` VARCHAR(100) NULL,
					`engine` VARCHAR(20) DEFAULT '',
					`model` VARCHAR(30) DEFAULT '',
					`vector` VARCHAR(30) DEFAULT '',
					`cnt` INT NOT NULL DEFAULT 0,
					`status` TINYINT(1) NOT NULL DEFAULT 0,
					`params` MEDIUMTEXT NOT NULL,
					`file_id` VARCHAR(100) NULL,
					`job_id` VARCHAR(100) NULL,
					`message` VARCHAR(250) NULL,
					`created` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
					`updated` TIMESTAMP NULL,
					PRIMARY KEY (`id`),
					INDEX `obj_type` (`obj_type`)
				) DEFAULT CHARSET=utf8mb4;"));
			}
			if ( ! WaicDb::existsTableColumn( '@__training', 'vector' ) ) {
				WaicDb::query( "ALTER TABLE `@__training` ADD COLUMN `vector` VARCHAR(30) DEFAULT '' AFTER `model`" );
			}
			if (!WaicDb::exist('@__relations')) {
				dbDelta(WaicDb::prepareQuery("CREATE TABLE IF NOT EXISTS `@__relations` (
					`id` bigint NOT NULL AUTO_INCREMENT,
					`ds_id` INT(11) NOT NULL,
					`obj_id` INT(11) NOT NULL,
					PRIMARY KEY (`id`),
					INDEX `ds_id` (`ds_id`),
					INDEX `obj_id` (`obj_id`)
				) DEFAULT CHARSET=utf8mb4;"));
			}
		}
	}
}
