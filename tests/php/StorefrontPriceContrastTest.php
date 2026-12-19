<?php
/**
 * Tests that the sale price styles keep the original price readable.
 *
 * @package storefront
 */

use PHPUnit\Framework\TestCase;

class StorefrontPriceContrastTest extends TestCase {

	/**
	 * Opacity on `.price del` lowers the text contrast below WCAG 1.4.3.
	 */
	public function test_price_del_has_no_opacity() {
		$scss = file_get_contents( dirname( __DIR__, 2 ) . '/assets/css/woocommerce/woocommerce.scss' );

		$this->assertSame( 1, preg_match( '/\\.price\\s*\\{\\s*del\\s*\\{([^{}]*)/', $scss, $matches ), 'The .price del rule was not found.' );
		$this->assertStringNotContainsString( 'opacity', $matches[1], '.price del must not use opacity, it lowers text contrast below 4.5:1.' );
		$this->assertStringContainsString( 'font-weight', $matches[1], 'The .price del rule was not found.' );
	}
}
