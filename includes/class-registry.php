<?php
/**
 * Central animation registry.
 *
 * @package ElementorAnimationLibrary
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class EAL_Registry {
	/**
	 * Get all registered animation definitions.
	 *
	 * @return array<string,array<string,string>>
	 */
	public static function get_animations() {
		return array(
			'fade-up-soft'                 => array(
				'id'          => 'fade-up-soft',
				'name'        => 'Fade Up Soft',
				'class'       => 'eal-fade-up-soft',
				'category'    => 'text',
				'speed'       => 'Medium',
				'intensity'   => 'Soft',
				'description' => 'Subtle upward fade for headings and short text.',
				'preview'     => 'text',
				'css'         => '.eal-fade-up-soft{animation:ealFadeUpSoft .72s cubic-bezier(.22,1,.36,1) both}@keyframes ealFadeUpSoft{from{opacity:0;transform:translate3d(0,18px,0)}to{opacity:1;transform:translate3d(0,0,0)}}',
			),
			'reveal-blur'                  => array(
				'id'          => 'reveal-blur',
				'name'        => 'Reveal Blur',
				'class'       => 'eal-reveal-blur',
				'category'    => 'text',
				'speed'       => 'Medium',
				'intensity'   => 'Soft',
				'description' => 'Text resolves from a small blur into crisp focus.',
				'preview'     => 'text',
				'css'         => '.eal-reveal-blur{animation:ealRevealBlur .82s ease both}@keyframes ealRevealBlur{from{opacity:0;filter:blur(12px);transform:translateY(8px)}to{opacity:1;filter:blur(0);transform:translateY(0)}}',
			),
			'letter-rise'                  => array(
				'id'          => 'letter-rise',
				'name'        => 'Letter Rise',
				'class'       => 'eal-letter-rise',
				'category'    => 'text',
				'speed'       => 'Fast',
				'intensity'   => 'Medium',
				'description' => 'A crisp title entrance with lifted spacing and opacity.',
				'preview'     => 'text',
				'css'         => '.eal-letter-rise{animation:ealLetterRise .66s cubic-bezier(.16,1,.3,1) both}@keyframes ealLetterRise{from{opacity:0;letter-spacing:.08em;transform:translateY(14px)}to{opacity:1;letter-spacing:inherit;transform:translateY(0)}}',
			),
			'slide-in-left'                => array(
				'id'          => 'slide-in-left',
				'name'        => 'Slide In Left',
				'class'       => 'eal-slide-in-left',
				'category'    => 'text',
				'speed'       => 'Medium',
				'intensity'   => 'Medium',
				'description' => 'Clean lateral entrance for labels, headings, and cards.',
				'preview'     => 'text',
				'css'         => '.eal-slide-in-left{animation:ealSlideInLeft .7s cubic-bezier(.22,1,.36,1) both}@keyframes ealSlideInLeft{from{opacity:0;transform:translateX(-28px)}to{opacity:1;transform:translateX(0)}}',
			),
			'soft-scale-in'                => array(
				'id'          => 'soft-scale-in',
				'name'        => 'Soft Scale In',
				'class'       => 'eal-soft-scale-in',
				'category'    => 'text',
				'speed'       => 'Fast',
				'intensity'   => 'Soft',
				'description' => 'Gentle scale and fade for compact text blocks.',
				'preview'     => 'text',
				'css'         => '.eal-soft-scale-in{animation:ealSoftScaleIn .58s cubic-bezier(.2,.8,.2,1) both}@keyframes ealSoftScaleIn{from{opacity:0;transform:scale(.96)}to{opacity:1;transform:scale(1)}}',
			),
			'image-float-slow'             => array(
				'id'          => 'image-float-slow',
				'name'        => 'Float Slow',
				'class'       => 'eal-image-float-slow',
				'category'    => 'image',
				'speed'       => 'Slow',
				'intensity'   => 'Soft',
				'description' => 'Slow ambient vertical float for image modules.',
				'preview'     => 'image',
				'css'         => '.eal-image-float-slow{animation:ealImageFloatSlow 5.5s ease-in-out infinite;will-change:transform}@keyframes ealImageFloatSlow{0%,100%{transform:translateY(0)}50%{transform:translateY(-10px)}}',
			),
			'image-zoom-settle'            => array(
				'id'          => 'image-zoom-settle',
				'name'        => 'Zoom Settle',
				'class'       => 'eal-image-zoom-settle',
				'category'    => 'image',
				'speed'       => 'Medium',
				'intensity'   => 'Soft',
				'description' => 'Image eases from a slight zoom into place.',
				'preview'     => 'image',
				'css'         => '.eal-image-zoom-settle{animation:ealImageZoomSettle .9s cubic-bezier(.22,1,.36,1) both}@keyframes ealImageZoomSettle{from{opacity:0;transform:scale(1.06)}to{opacity:1;transform:scale(1)}}',
			),
			'image-tilt-hover'             => array(
				'id'          => 'image-tilt-hover',
				'name'        => 'Tilt Hover',
				'class'       => 'eal-image-tilt-hover',
				'category'    => 'image',
				'speed'       => 'Fast',
				'intensity'   => 'Medium',
				'description' => 'Responsive image tilt on hover.',
				'preview'     => 'image',
				'css'         => '.eal-image-tilt-hover{transition:transform .28s ease,box-shadow .28s ease;transform-origin:center}.eal-image-tilt-hover:hover{transform:perspective(700px) rotateX(2deg) rotateY(-4deg) translateY(-3px);box-shadow:0 18px 38px rgba(17,24,39,.16)}',
			),
			'image-reveal-mask'            => array(
				'id'          => 'image-reveal-mask',
				'name'        => 'Reveal Mask',
				'class'       => 'eal-image-reveal-mask',
				'category'    => 'image',
				'speed'       => 'Medium',
				'intensity'   => 'Medium',
				'description' => 'Image reveals through a polished clipping mask.',
				'preview'     => 'image',
				'css'         => '.eal-image-reveal-mask{animation:ealImageRevealMask .86s cubic-bezier(.22,1,.36,1) both}@keyframes ealImageRevealMask{from{opacity:.2;clip-path:inset(0 100% 0 0)}to{opacity:1;clip-path:inset(0 0 0 0)}}',
			),
			'image-grayscale-color-hover'  => array(
				'id'          => 'image-grayscale-color-hover',
				'name'        => 'Grayscale To Color Hover',
				'class'       => 'eal-image-grayscale-color-hover',
				'category'    => 'image',
				'speed'       => 'Medium',
				'intensity'   => 'Soft',
				'description' => 'Desaturated image shifts into full color on hover.',
				'preview'     => 'image',
				'css'         => '.eal-image-grayscale-color-hover{filter:grayscale(1) saturate(.75);transition:filter .35s ease,transform .35s ease}.eal-image-grayscale-color-hover:hover{filter:grayscale(0) saturate(1.04);transform:scale(1.015)}',
			),
			'button-hover-lift'            => array(
				'id'          => 'button-hover-lift',
				'name'        => 'Hover Lift',
				'class'       => 'eal-button-hover-lift',
				'category'    => 'button',
				'speed'       => 'Fast',
				'intensity'   => 'Soft',
				'description' => 'Button rises with a restrained shadow on hover.',
				'preview'     => 'button',
				'css'         => '.eal-button-hover-lift{transition:transform .2s ease,box-shadow .2s ease}.eal-button-hover-lift:hover{transform:translateY(-3px);box-shadow:0 12px 24px rgba(17,24,39,.18)}',
			),
			'button-pulse-glow'            => array(
				'id'          => 'button-pulse-glow',
				'name'        => 'Pulse Glow',
				'class'       => 'eal-button-pulse-glow',
				'category'    => 'button',
				'speed'       => 'Slow',
				'intensity'   => 'Medium',
				'description' => 'Subtle repeating glow for primary calls to action.',
				'preview'     => 'button',
				'css'         => '.eal-button-pulse-glow{animation:ealButtonPulseGlow 2.4s ease-in-out infinite}@keyframes ealButtonPulseGlow{0%,100%{box-shadow:0 0 0 rgba(59,130,246,0)}50%{box-shadow:0 0 0 8px rgba(59,130,246,.14)}}',
			),
			'button-magnetic-nudge'        => array(
				'id'          => 'button-magnetic-nudge',
				'name'        => 'Magnetic Nudge',
				'class'       => 'eal-button-magnetic-nudge',
				'category'    => 'button',
				'speed'       => 'Fast',
				'intensity'   => 'Medium',
				'description' => 'Button nudges forward with a tactile hover motion.',
				'preview'     => 'button',
				'css'         => '.eal-button-magnetic-nudge{transition:transform .22s cubic-bezier(.2,.8,.2,1)}.eal-button-magnetic-nudge:hover{transform:translateX(5px) scale(1.015)}',
			),
			'button-border-sweep'          => array(
				'id'          => 'button-border-sweep',
				'name'        => 'Border Sweep',
				'class'       => 'eal-button-border-sweep',
				'category'    => 'button',
				'speed'       => 'Medium',
				'intensity'   => 'Medium',
				'description' => 'Animated border sweep for outline and ghost buttons.',
				'preview'     => 'button',
				'css'         => '.eal-button-border-sweep{position:relative;overflow:hidden;isolation:isolate}.eal-button-border-sweep:after{content:"";position:absolute;inset:0;border:2px solid currentColor;transform:translateX(-105%);transition:transform .32s ease;pointer-events:none}.eal-button-border-sweep:hover:after{transform:translateX(0)}',
			),
			'button-press-bounce'          => array(
				'id'          => 'button-press-bounce',
				'name'        => 'Press Bounce',
				'class'       => 'eal-button-press-bounce',
				'category'    => 'button',
				'speed'       => 'Fast',
				'intensity'   => 'Soft',
				'description' => 'Short press feedback for tappable buttons.',
				'preview'     => 'button',
				'css'         => '.eal-button-press-bounce{transition:transform .12s ease}.eal-button-press-bounce:active{transform:scale(.96)}',
			),
			'container-fade-stack'         => array(
				'id'          => 'container-fade-stack',
				'name'        => 'Fade Stack',
				'class'       => 'eal-container-fade-stack',
				'category'    => 'container',
				'speed'       => 'Medium',
				'intensity'   => 'Soft',
				'description' => 'Stacked content fades in with a light upward movement.',
				'preview'     => 'container',
				'css'         => '.eal-container-fade-stack{animation:ealContainerFadeStack .72s ease both}@keyframes ealContainerFadeStack{from{opacity:0;transform:translateY(16px)}to{opacity:1;transform:translateY(0)}}',
			),
			'container-card-lift-hover'    => array(
				'id'          => 'container-card-lift-hover',
				'name'        => 'Card Lift Hover',
				'class'       => 'eal-container-card-lift-hover',
				'category'    => 'container',
				'speed'       => 'Fast',
				'intensity'   => 'Medium',
				'description' => 'Card container lifts and sharpens shadow on hover.',
				'preview'     => 'container',
				'css'         => '.eal-container-card-lift-hover{transition:transform .25s ease,box-shadow .25s ease}.eal-container-card-lift-hover:hover{transform:translateY(-6px);box-shadow:0 18px 42px rgba(15,23,42,.15)}',
			),
			'container-soft-entrance'      => array(
				'id'          => 'container-soft-entrance',
				'name'        => 'Soft Entrance',
				'class'       => 'eal-container-soft-entrance',
				'category'    => 'container',
				'speed'       => 'Medium',
				'intensity'   => 'Soft',
				'description' => 'Balanced fade, scale, and lift for page sections.',
				'preview'     => 'container',
				'css'         => '.eal-container-soft-entrance{animation:ealContainerSoftEntrance .78s cubic-bezier(.22,1,.36,1) both}@keyframes ealContainerSoftEntrance{from{opacity:0;transform:translateY(20px) scale(.985)}to{opacity:1;transform:translateY(0) scale(1)}}',
			),
			'container-depth-hover'        => array(
				'id'          => 'container-depth-hover',
				'name'        => 'Depth Hover',
				'class'       => 'eal-container-depth-hover',
				'category'    => 'container',
				'speed'       => 'Medium',
				'intensity'   => 'Medium',
				'description' => 'Depth and scale response for feature panels.',
				'preview'     => 'container',
				'css'         => '.eal-container-depth-hover{transition:transform .28s ease,filter .28s ease}.eal-container-depth-hover:hover{transform:perspective(900px) translateZ(18px) scale(1.012);filter:drop-shadow(0 16px 28px rgba(15,23,42,.16))}',
			),
			'container-slide-reveal'       => array(
				'id'          => 'container-slide-reveal',
				'name'        => 'Slide Reveal',
				'class'       => 'eal-container-slide-reveal',
				'category'    => 'container',
				'speed'       => 'Medium',
				'intensity'   => 'Medium',
				'description' => 'Section reveals from below with a slightly stronger motion.',
				'preview'     => 'container',
				'css'         => '.eal-container-slide-reveal{animation:ealContainerSlideReveal .82s cubic-bezier(.16,1,.3,1) both}@keyframes ealContainerSlideReveal{from{opacity:0;transform:translateY(34px)}to{opacity:1;transform:translateY(0)}}',
			),
		);
	}

	/**
	 * Get valid animation IDs.
	 *
	 * @return string[]
	 */
	public static function get_ids() {
		return array_keys( self::get_animations() );
	}

	/**
	 * Sanitize active IDs from settings requests.
	 *
	 * @param mixed $value Raw option value.
	 * @return string[]
	 */
	public static function sanitize_active_ids( $value ) {
		if ( ! is_array( $value ) ) {
			return array();
		}

		$allowed = array_flip( self::get_ids() );
		$clean   = array();

		foreach ( $value as $id ) {
			if ( ! is_scalar( $id ) ) {
				continue;
			}

			$id = sanitize_key( wp_unslash( $id ) );
			if ( isset( $allowed[ $id ] ) ) {
				$clean[] = $id;
			}
		}

		return array_values( array_unique( $clean ) );
	}

	/**
	 * Read active animation IDs.
	 *
	 * @return string[]
	 */
	public static function get_active_ids() {
		$value = get_option( EAL_OPTION_ACTIVE_ANIMATIONS, array() );

		return self::sanitize_active_ids( is_array( $value ) ? $value : array() );
	}

	/**
	 * Generate CSS for a set of animation IDs.
	 *
	 * @param string[] $ids Animation IDs.
	 * @param bool     $include_reduced_motion Include reduced-motion guard.
	 * @return string
	 */
	public static function get_css_for_ids( $ids, $include_reduced_motion = true ) {
		$animations = self::get_animations();
		$css        = array();

		foreach ( $ids as $id ) {
			if ( isset( $animations[ $id ]['css'] ) ) {
				$css[] = $animations[ $id ]['css'];
			}
		}

		if ( $include_reduced_motion ) {
			$css[] = '@media (prefers-reduced-motion:reduce){[class*="eal-"]{animation:none!important;transition:none!important;scroll-behavior:auto!important}}';
		}

		return implode( "\n", $css );
	}
}
