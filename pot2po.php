<?php

/**
 * @package oik-i18n
 * @copyright (C) Copyright Bobbing Wide 2020
 *
 * Syntax:
 *  oikwp pot2po.php component locale
 *
 * where:
 * - component is the plugin/theme to be translated eg fizzie / oik
 * - locale is the target locale eg fr_FR for French in France
 *
 * @TODO How to support WP-CLI? `wp i18n ?`
 *
 * Locale | Processing
 * ------ | ----------
 * en_US | Counts the translatable bytes in the component's .pot file
 * bb_BB | Automatically translates into the obfuscated bbboing language
 * en_GB | Automatically translates into UK English
 * la_CY | Any other should invoke Google's Cloud Translation service.
 *
 * ie Replaces la_CY.php for languages other than en_GB and bb_BB.
 *
 */

if ( PHP_SAPI !== "cli" ) {
	die();
}

require_once 'class-potter.php';
require_once 'libs/class-narrator.php';
require_once 'class-pot-to-po.php';
require_once 'class-translator.php';

add_action( "run_pot2po.php", "pot2po_batch" );

function pot2po_batch() {
	$component=oik_batch_query_value_from_argv( 1, 'fizzie' );
	$locale   =oik_batch_query_value_from_argv( 2, 'en_US' );
	pot_to_po( $component, $locale );
}

function pot_to_po( $component, $locale ) {
	if ( 'bb_BB' === $locale ) {
		require_once 'class-translator-bb_BB.php';
	}

	if ( 'en_GB' === $locale ) {
		require_once 'class-translator-en_GB.php';
	}
	$pot2po=new Pot_To_Po();
	$pot2po->setComponent( $component );
	$pot2po->load_pot();
	$pot2po->count_translatable_bytes();
	if ( $locale !== 'en_US') {
		$pot2po->setLocale( $locale );
		$pot2po->preparePo();
		$pot2po->load_component_locale();
		$pot2po->load_translator();
		$pot2po->control_translation();
		$pot2po->do_msgfmt();
	}
}
