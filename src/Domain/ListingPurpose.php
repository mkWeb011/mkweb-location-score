<?php

declare(strict_types=1);

namespace NestScore\Domain;

defined( 'ABSPATH' ) || exit;

enum ListingPurpose: string {

	case Sale = 'sale';
	case Rent = 'rent';

	public function label(): string {
		return match ( $this ) {
			self::Sale => __( 'For sale', 'mkweb-location-score' ),
			self::Rent => __( 'For rent', 'mkweb-location-score' ),
		};
	}

	/** @return list<string> */
	public static function values(): array {
		return array_column( self::cases(), 'value' );
	}

	/** @return array<string, string> */
	public static function options(): array {
		$options = array();

		foreach ( self::cases() as $case ) {
			$options[ $case->value ] = $case->label();
		}

		return $options;
	}
}
