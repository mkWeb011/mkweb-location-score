<?php

declare(strict_types=1);

namespace NestScore\Domain;

defined( 'ABSPATH' ) || exit;

enum PropertyType: string {

	case Apartment = 'apartment';
	case House     = 'house';
	case Office    = 'office';
	case Retail    = 'retail';
	case Land      = 'land';

	public function label(): string {
		return match ( $this ) {
			self::Apartment => __( 'Apartment', 'mkweb-location-score' ),
			self::House     => __( 'House', 'mkweb-location-score' ),
			self::Office    => __( 'Office', 'mkweb-location-score' ),
			self::Retail    => __( 'Retail space', 'mkweb-location-score' ),
			self::Land      => __( 'Land', 'mkweb-location-score' ),
		};
	}

	/** @return list<string> */
	public static function values(): array {
		return array_column( self::cases(), 'value' );
	}

	/** @return array<string, string> value => label, for <select> options. */
	public static function options(): array {
		$options = array();

		foreach ( self::cases() as $case ) {
			$options[ $case->value ] = $case->label();
		}

		return $options;
	}
}
