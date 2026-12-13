<?php

declare(strict_types=1);

namespace NestScore\Tests\Unit;

use PHPUnit\Framework\TestCase;
use NestScore\Ai\AiController;
use NestScore\Ai\DisabledAiProvider;
use NestScore\Ai\ListingPromptBuilder;
use NestScore\Ai\ListingWriter;
use NestScore\Blocks\PropertyMapBlock;
use NestScore\Support\PluginContext;
use NestScore\Support\Settings;
use NestScore\Support\View;
use NestScore\Tests\Fakes\InMemoryPropertyRepository;
use NestScore\Tests\Fakes\PropertyFactory;

/**
 * WordPress.org review: nothing reaches a third party before the site owner opts in,
 * and AI alt text never changes an image the user may not edit.
 */
final class PrivacyTest extends TestCase {

	protected function tearDown(): void {
		unset( $GLOBALS['nestscore_test_caps'], $GLOBALS['nestscore_test_thumbnails'] );
	}

	private function map( bool $consent ): PropertyMapBlock {
		$repository = ( new InMemoryPropertyRepository() )->add( PropertyFactory::make( id: 1 ) );
		$view       = new View( new PluginContext( dirname( __DIR__, 2 ) . '/mkweb-location-score.php', '1.0.0' ) );

		return new PropertyMapBlock( $repository, Settings::from_array( array( 'external_services' => $consent ) ), $view );
	}

	public function test_no_map_and_no_tile_server_until_location_services_are_on(): void {
		$this->assertSame( '', $this->map( false )->render_for( 1 ), 'Visitors get nothing.' );

		$GLOBALS['nestscore_test_caps']['manage_options'] = true;
		$notice = $this->map( false )->render_for( 1 );

		$this->assertStringContainsString( 'location services are off', $notice );
		$this->assertStringNotContainsString( 'tile.openstreetmap.org', $notice );
	}

	public function test_alt_text_needs_permission_to_edit_the_featured_image_too(): void {
		$controller = new AiController( new InMemoryPropertyRepository(), new ListingWriter( new DisabledAiProvider(), new ListingPromptBuilder() ) );
		$request    = new \WP_REST_Request( array( 'id' => 12 ) );

		$GLOBALS['nestscore_test_thumbnails'][12]      = 99;
		$GLOBALS['nestscore_test_caps']['edit_post'] = array( 12 => true, 99 => false );
		$this->assertFalse( $controller->can_edit_image( $request ), 'Someone else\'s image stays untouched.' );

		$GLOBALS['nestscore_test_caps']['edit_post'][99] = true;
		$this->assertTrue( $controller->can_edit_image( $request ) );

		$GLOBALS['nestscore_test_caps']['edit_post'][12] = false;
		$this->assertFalse( $controller->can_edit_image( $request ) );
	}
}
