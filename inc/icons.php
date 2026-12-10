<?php
/**
 * Ikon SVG inline.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Mengembalikan markup SVG untuk ikon tertentu.
 *
 * @param string $name Nama ikon.
 * @param int    $size Ukuran dalam piksel.
 * @return string
 */
function fc_icon( $name, $size = 20 ) {
	static $stroke = array(
		'calendar'      => '<rect x="3.5" y="5" width="17" height="15" rx="2"/><path d="M3.5 10h17M8 3v4M16 3v4"/>',
		'book'          => '<path d="M5 4.5h11a3 3 0 0 1 3 3V20H8a3 3 0 0 1-3-3z"/><path d="M5 17a3 3 0 0 1 3-3h11"/>',
		'pin'           => '<path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
		'check'         => '<path d="M21 12a9 9 0 1 1-4.5-7.8"/><path d="m8 12 3 3 9-9"/>',
		'search'        => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
		'chevron-down'  => '<path d="m6 9 6 6 6-6"/>',
		'chevron-up'    => '<path d="m6 15 6-6 6 6"/>',
		'chevron-right' => '<path d="m9 6 6 6-6 6"/>',
		'chevron-left'  => '<path d="m15 6-6 6 6 6"/>',
		'phone'         => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/><path d="M15 4a5 5 0 0 1 5 5M15 7.5A1.5 1.5 0 0 1 16.5 9"/>',
		'mail'          => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
		'instagram'     => '<rect x="4" y="4" width="16" height="16" rx="4.5"/><circle cx="12" cy="12" r="3.6"/><circle cx="17" cy="7" r=".8" fill="currentColor"/>',
		'menu'          => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'close'         => '<path d="M6 6l12 12M18 6 6 18"/>',
		'alert'         => '<circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16.5v.1"/>',
	);
	static $fill = array(
		'linkedin' => '<path d="M6.9 8.6H3.6V20h3.3zM5.2 3.5a1.9 1.9 0 1 0 0 3.8 1.9 1.9 0 0 0 0-3.8zM20.4 13.3c0-3-1.6-5-4.2-5-1.4 0-2.4.7-2.9 1.5V8.6h-3.2V20h3.3v-6c0-1.6.8-2.6 2-2.6 1.3 0 1.9.9 1.9 2.6V20h3.1z"/>',
		'facebook' => '<path d="M13.5 21v-8h2.7l.5-3.2h-3.2V7.8c0-.9.4-1.7 1.8-1.7h1.5V3.3S15.9 3 14.7 3c-2.6 0-4.2 1.5-4.2 4.4v2.4H7.8V13h2.7v8z"/>',
		'youtube'  => '<path d="M21.6 7.2a2.5 2.5 0 0 0-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4A2.5 2.5 0 0 0 2.4 7.2C2 8.8 2 12 2 12s0 3.2.4 4.8a2.5 2.5 0 0 0 1.8 1.8C5.8 19 12 19 12 19s6.2 0 7.8-.4a2.5 2.5 0 0 0 1.8-1.8C22 15.2 22 12 22 12s0-3.2-.4-4.8zM10 15V9l5.2 3z"/>',
		'tiktok'   => '<path d="M16.6 3h-3v11.6a2.6 2.6 0 1 1-2.6-2.6c.3 0 .5 0 .8.1V9a5.7 5.7 0 1 0 4.8 5.6V8.8a6.6 6.6 0 0 0 3.8 1.2V7a3.8 3.8 0 0 1-3.8-4z"/>',
	);

	$size = (int) $size;
	if ( isset( $stroke[ $name ] ) ) {
		return sprintf(
			'<svg class="icon icon-%1$s" width="%2$d" height="%2$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%3$s</svg>',
			esc_attr( $name ),
			$size,
			$stroke[ $name ] // phpcs:ignore WordPress.Security.EscapeOutput -- konstanta internal.
		);
	}
	if ( isset( $fill[ $name ] ) ) {
		return sprintf(
			'<svg class="icon icon-%1$s" width="%2$d" height="%2$d" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false">%3$s</svg>',
			esc_attr( $name ),
			$size,
			$fill[ $name ] // phpcs:ignore WordPress.Security.EscapeOutput -- konstanta internal.
		);
	}
	return '';
}
