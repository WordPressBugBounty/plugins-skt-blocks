<?php
/**
 * SKT New Blocks — isolated asset loader.
 *
 * Loads the bundle for ALL new SKT blocks (dist/skt-new-blocks.js + its CSS)
 * under separate handles. It never touches the legacy skt-blocks.js bundle,
 * so existing blocks are unaffected even if a new block changes or fails to
 * build. Add new blocks in src/new-blocks.js — this loader stays the same.
 *
 * @package SKT Blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue the new-blocks editor script + editor styles.
 */
function skt_new_blocks_editor_assets() {

	$script_path = SKT_BLOCKS_DIR . 'dist/skt-new-blocks.js';
	$asset_path  = SKT_BLOCKS_DIR . 'dist/skt-new-blocks-asset.php';

	if ( ! file_exists( $script_path ) || ! file_exists( $asset_path ) ) {
		return;
	}

	$asset = require $asset_path;

	wp_enqueue_script(
		'skt-new-blocks-editor-js',
		SKT_BLOCKS_URL . 'dist/skt-new-blocks.js',
		$asset['dependencies'],
		$asset['version'],
		true
	);

	$editor_css = SKT_BLOCKS_DIR . 'dist/skt-new-blocks.css';
	if ( file_exists( $editor_css ) ) {
		wp_enqueue_style(
			'skt-new-blocks-editor-css',
			SKT_BLOCKS_URL . 'dist/skt-new-blocks.css',
			array( 'wp-edit-blocks' ),
			filemtime( $editor_css )
		);
	}
}
add_action( 'enqueue_block_editor_assets', 'skt_new_blocks_editor_assets' );

/**
 * Enqueue the new-blocks frontend + editor styles.
 * enqueue_block_assets fires on both the front end and inside the editor.
 */
function skt_new_blocks_block_assets() {

	$style_css = SKT_BLOCKS_DIR . 'dist/style-skt-new-blocks.css';

	if ( ! file_exists( $style_css ) ) {
		return;
	}

	wp_enqueue_style(
		'skt-new-blocks-style-css',
		SKT_BLOCKS_URL . 'dist/style-skt-new-blocks.css',
		// Depend on 'dashicons' so the icon font loads in BOTH the front end and
		// the WP 6.x editor iframe. The editor canvas is iframed and does not
		// inherit the admin's dashicons, so Flipbox back/front icons were
		// invisible in the editor while fine on the front end. Listing it as a
		// dependency here (enqueue_block_assets runs in both contexts) fixes the
		// editor without touching any save output (no validation errors).
		array( 'dashicons' ),
		filemtime( $style_css )
	);
}
add_action( 'enqueue_block_assets', 'skt_new_blocks_block_assets' );

/**
 * Server-side visibility: hide the SKT Section from logged-in or logged-out users.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 */
function skt_new_blocks_section_login_visibility( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'skt-blocks/skt-section' !== $block['blockName'] ) {
		return $block_content;
	}
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();
	if ( ! empty( $attrs['hideLoggedIn'] ) && is_user_logged_in() ) {
		return '';
	}
	if ( ! empty( $attrs['hideLoggedOut'] ) && ! is_user_logged_in() ) {
		return '';
	}
	return $block_content;
}
add_filter( 'render_block', 'skt_new_blocks_section_login_visibility', 10, 2 );

/**
 * Shape Divider block: logged-in / logged-out visibility. Device hiding is
 * handled by CSS classes (skt-hide-*). Attributes default to false, so
 * existing blocks are unaffected.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 */
function skt_new_blocks_shape_divider_login_visibility( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'skt-blocks/shape-divider' !== $block['blockName'] ) {
		return $block_content;
	}
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();
	if ( ! empty( $attrs['hideLoggedIn'] ) && is_user_logged_in() ) {
		return '';
	}
	if ( ! empty( $attrs['hideLoggedOut'] ) && ! is_user_logged_in() ) {
		return '';
	}
	return $block_content;
}
add_filter( 'render_block', 'skt_new_blocks_shape_divider_login_visibility', 10, 2 );

/**
 * Count Up block: logged-in / logged-out visibility. Device hiding is handled
 * by CSS classes (skt-hide-*). Attributes default to false, so existing
 * blocks are unaffected.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 */
function skt_new_blocks_count_up_login_visibility( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'skt-blocks/count-up' !== $block['blockName'] ) {
		return $block_content;
	}
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();
	if ( ! empty( $attrs['hideLoggedIn'] ) && is_user_logged_in() ) {
		return '';
	}
	if ( ! empty( $attrs['hideLoggedOut'] ) && ! is_user_logged_in() ) {
		return '';
	}
	return $block_content;
}
add_filter( 'render_block', 'skt_new_blocks_count_up_login_visibility', 10, 2 );

/**
 * Masonry block: logged-in / logged-out visibility. Device hiding is handled
 * by CSS classes (skt-hide-*). Attributes default to false, so existing
 * blocks are unaffected.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 */
function skt_new_blocks_gallery_masonry_login_visibility( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'skt-blocks/gallery-masonry' !== $block['blockName'] ) {
		return $block_content;
	}
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();
	if ( ! empty( $attrs['hideLoggedIn'] ) && is_user_logged_in() ) {
		return '';
	}
	if ( ! empty( $attrs['hideLoggedOut'] ) && ! is_user_logged_in() ) {
		return '';
	}
	return $block_content;
}
add_filter( 'render_block', 'skt_new_blocks_gallery_masonry_login_visibility', 10, 2 );

/**
 * Multi Buttons block: logged-in / logged-out visibility. Device hiding is
 * handled by CSS classes (skt-hide-*). Attributes default to false, so
 * existing blocks are unaffected.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 */
function skt_new_blocks_buttons_login_visibility( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'skt-blocks/buttons' !== $block['blockName'] ) {
		return $block_content;
	}
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();
	if ( ! empty( $attrs['hideLoggedIn'] ) && is_user_logged_in() ) {
		return '';
	}
	if ( ! empty( $attrs['hideLoggedOut'] ) && ! is_user_logged_in() ) {
		return '';
	}
	return $block_content;
}
add_filter( 'render_block', 'skt_new_blocks_buttons_login_visibility', 10, 2 );

/**
 * Icons List block: logged-in / logged-out visibility. Device hiding is
 * handled by CSS classes (skt-hide-*). Attributes default to false, so
 * existing blocks are unaffected.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 */
function skt_new_blocks_icons_list_login_visibility( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'skt-blocks/icons-list' !== $block['blockName'] ) {
		return $block_content;
	}
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();
	if ( ! empty( $attrs['hideLoggedIn'] ) && is_user_logged_in() ) {
		return '';
	}
	if ( ! empty( $attrs['hideLoggedOut'] ) && ! is_user_logged_in() ) {
		return '';
	}
	return $block_content;
}
add_filter( 'render_block', 'skt_new_blocks_icons_list_login_visibility', 10, 2 );

/**
 * Testimonial block: logged-in / logged-out visibility. Device hiding is
 * handled by CSS classes (skt-hide-*). Attributes default to false, so
 * existing blocks are unaffected.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 */
function skt_new_blocks_testimonial_login_visibility( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'skt-blocks/testimonial' !== $block['blockName'] ) {
		return $block_content;
	}
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();
	if ( ! empty( $attrs['hideLoggedIn'] ) && is_user_logged_in() ) {
		return '';
	}
	if ( ! empty( $attrs['hideLoggedOut'] ) && ! is_user_logged_in() ) {
		return '';
	}
	return $block_content;
}
add_filter( 'render_block', 'skt_new_blocks_testimonial_login_visibility', 10, 2 );

/**
 * Divider block: logged-in / logged-out visibility. Device hiding is handled
 * by CSS classes (skt-hide-*). Attributes default to false, so existing
 * blocks are unaffected.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 */
function skt_new_blocks_divider_login_visibility( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'skt-blocks/divider' !== $block['blockName'] ) {
		return $block_content;
	}
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();
	if ( ! empty( $attrs['hideLoggedIn'] ) && is_user_logged_in() ) {
		return '';
	}
	if ( ! empty( $attrs['hideLoggedOut'] ) && ! is_user_logged_in() ) {
		return '';
	}
	return $block_content;
}
add_filter( 'render_block', 'skt_new_blocks_divider_login_visibility', 10, 2 );

/**
 * Team block: logged-in / logged-out visibility. Hides the whole Team block on
 * the front end based on the viewer's login state. Device hiding is handled by
 * CSS classes (skt-hide-*). Attributes default to false, so existing blocks are
 * unaffected.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 */
function skt_new_blocks_team_login_visibility( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'skt-blocks/team' !== $block['blockName'] ) {
		return $block_content;
	}
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();
	if ( ! empty( $attrs['hideLoggedIn'] ) && is_user_logged_in() ) {
		return '';
	}
	if ( ! empty( $attrs['hideLoggedOut'] ) && ! is_user_logged_in() ) {
		return '';
	}
	return $block_content;
}
add_filter( 'render_block', 'skt_new_blocks_team_login_visibility', 10, 2 );

/**
 * Team block: responsive (tablet/mobile) spacing. Desktop spacing stays as the
 * inline styles in the saved markup; the tablet/mobile overrides are applied
 * here at render time as a scoped <style> with media queries, so the saved
 * block output is never changed (no validation errors). Breakpoints match the
 * editor: tablet <=1024px, mobile <=767px.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 */
function skt_new_blocks_team_responsive_spacing( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'skt-blocks/team' !== $block['blockName'] ) {
		return $block_content;
	}
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();

	$scope = 'skt-team-resp-' . substr( md5( $block_content . uniqid( '', true ) ), 0, 8 );

	$build = function ( $suffix ) use ( $attrs, $scope ) {
		$sel = '.' . $scope;
		$css = '';
		$num = function ( $k ) use ( $attrs, $suffix ) {
			$key = $k . $suffix;
			return ( isset( $attrs[ $key ] ) && is_numeric( $attrs[ $key ] ) ) ? floatval( $attrs[ $key ] ) : null;
		};
		$ts  = $num( 'titleSpacing' );
		if ( null !== $ts ) {
			$css .= $sel . ' .skt-blocks-team-name{margin-bottom:' . $ts . 'px!important}';
		}
		$ds = $num( 'designationSpacing' );
		if ( null !== $ds ) {
			$css .= $sel . ' .skt-blocks-team-designation{margin-bottom:' . $ds . 'px!important}';
		}
		$dsc = $num( 'descriptionSpacing' );
		if ( null !== $dsc ) {
			$css .= $sel . ' .skt-blocks-team-description{margin-bottom:' . $dsc . 'px!important}';
		}
		$si = $num( 'socialIconSpacing' );
		if ( null !== $si ) {
			$css .= $sel . ' .skt-blocks-team-social-icons li{margin-left:' . $si . 'px!important;margin-right:' . $si . 'px!important}';
		}
		$imt = $num( 'imageMarginTop' );
		$imb = $num( 'imageMarginBottom' );
		$iw  = $num( 'imageWidth' );
		if ( null !== $imt || null !== $imb || null !== $iw ) {
			$css .= $sel . ' .skt-blocks-team-avatar{';
			if ( null !== $imt ) {
				$css .= 'margin-top:' . $imt . 'px!important;';
			}
			if ( null !== $imb ) {
				$css .= 'margin-bottom:' . $imb . 'px!important;';
			}
			if ( null !== $iw ) {
				$css .= 'width:' . $iw . 'px!important;';
			}
			$css .= '}';
		}
		return $css;
	};

	$tablet = $build( 'Tablet' );
	$mobile = $build( 'Mobile' );
	if ( '' === $tablet && '' === $mobile ) {
		return $block_content;
	}

	$css = '';
	if ( '' !== $tablet ) {
		$css .= '@media (max-width:1024px){' . $tablet . '}';
	}
	if ( '' !== $mobile ) {
		$css .= '@media (max-width:767px){' . $mobile . '}';
	}

	$block_content = preg_replace(
		'/class="wp-block-skt-blocks-team-wrapper/',
		'class="wp-block-skt-blocks-team-wrapper ' . $scope,
		$block_content,
		1
	);

	return '<style>' . $css . '</style>' . $block_content;
}
add_filter( 'render_block', 'skt_new_blocks_team_responsive_spacing', 10, 2 );

/**
 * Info Block: logged-in / logged-out visibility. Hides the whole Info Block on
 * the front end based on the viewer's login state. Device hiding is handled by
 * CSS classes (skt-hide-*). Attributes default to false, so existing blocks are
 * unaffected.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 */
function skt_new_blocks_info_login_visibility( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'skt-blocks/info-block' !== $block['blockName'] ) {
		return $block_content;
	}
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();
	if ( ! empty( $attrs['hideLoggedIn'] ) && is_user_logged_in() ) {
		return '';
	}
	if ( ! empty( $attrs['hideLoggedOut'] ) && ! is_user_logged_in() ) {
		return '';
	}
	return $block_content;
}
add_filter( 'render_block', 'skt_new_blocks_info_login_visibility', 10, 2 );

/**
 * Info Block: responsive (tablet/mobile) overrides for Image/Icon Margin,
 * Spacing, Border Width, Border Radius and Separator Width. Desktop values stay
 * inline in the saved markup; tablet/mobile come from this scoped <style> with
 * media queries, so the saved block output is never changed (no validation
 * errors). Scoped by the block's own per-instance class (.skt-blocks-block-<counterId>),
 * which is already present in the saved markup. Breakpoints match the editor:
 * tablet <=1024px, mobile <=767px.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 */
function skt_new_blocks_info_responsive( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'skt-blocks/info-block' !== $block['blockName'] ) {
		return $block_content;
	}
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();
	$cid   = isset( $attrs['counterId'] ) ? $attrs['counterId'] : '';
	if ( '' === $cid ) {
		return $block_content;
	}

	$cid_clean = preg_replace( '/[^A-Za-z0-9_-]/', '', (string) $cid );
	$sel       = '.skt-blocks-block-' . $cid_clean;
	// Outer wrapper is the parent of the scoped content wrap. :has() lets us
	// target it per-instance without changing the saved markup (matches the
	// editor). Used for Content Padding + box Border Width/Radius.
	$outer      = '.skt-blocks-infobox__outer-wrap:has(> ' . $sel . ')';
	$width_type = isset( $attrs['resseparatorWidthType'] ) ? $attrs['resseparatorWidthType'] : '%';

	$build = function ( $suffix ) use ( $attrs, $sel, $outer, $width_type ) {
		$css = '';
		$num = function ( $k ) use ( $attrs, $suffix ) {
			$key = $k . $suffix;
			return ( isset( $attrs[ $key ] ) && is_numeric( $attrs[ $key ] ) ) ? floatval( $attrs[ $key ] ) : null;
		};

		$mt = $num( 'iconTopMargin' );
		$mb = $num( 'iconBottomMargin' );
		$ml = $num( 'iconLeftMargin' );
		$mr = $num( 'iconRightMargin' );
		if ( null !== $mt || null !== $mb || null !== $ml || null !== $mr ) {
			$css .= $sel . ' .skt-blocks-ifb-image-icon-content{';
			if ( null !== $mt ) {
				$css .= 'margin-top:' . $mt . 'px!important;';
			}
			if ( null !== $mb ) {
				$css .= 'margin-bottom:' . $mb . 'px!important;';
			}
			if ( null !== $ml ) {
				$css .= 'margin-left:' . $ml . 'px!important;';
			}
			if ( null !== $mr ) {
				$css .= 'margin-right:' . $mr . 'px!important;';
			}
			$css .= '}';
		}

		$ps = $num( 'resprefixSpace' );
		if ( null !== $ps ) {
			$css .= $sel . ' .skt-blocks-ifb-title-prefix{margin-bottom:' . $ps . 'px!important}';
		}
		$hs = $num( 'resheadSpace' );
		if ( null !== $hs ) {
			$css .= $sel . ' .skt-blocks-ifb-title{margin-bottom:' . $hs . 'px!important}';
		}
		$ss = $num( 'ressubHeadSpace' );
		if ( null !== $ss ) {
			$css .= $sel . ' .skt-blocks-ifb-desc{margin-bottom:' . $ss . 'px!important}';
		}

		$sp = $num( 'sepSpace' );
		$sw = $num( 'resseperatorWidth' );
		if ( null !== $sp || null !== $sw ) {
			$css .= $sel . ' .skt-blocks-ifb-separator{';
			if ( null !== $sp ) {
				$css .= 'margin-bottom:' . $sp . 'px!important;';
			}
			if ( null !== $sw ) {
				$unit = ( '%' === $width_type || 'px' === $width_type ) ? $width_type : '%';
				$css .= 'width:' . $sw . $unit . '!important;';
			}
			$css .= '}';
		}

		$bw = $num( 'resImageBorderWidth' );
		$br = $num( 'resImageBorderRadius' );
		if ( null !== $bw || null !== $br ) {
			$css .= $sel . ' .skt-blocks-ifb-image-content img{';
			if ( null !== $bw ) {
				$css .= 'border-width:' . $bw . 'px!important;';
			}
			if ( null !== $br ) {
				$css .= 'border-radius:' . $br . 'px!important;';
			}
			$css .= '}';
		}

			// Outer wrapper: Content Padding + box Border Width/Radius.
			$cp  = $num( 'contentPadding' );
			$bbw = $num( 'blockBorderWidth' );
			$bbr = $num( 'blockBorderRadius' );
		if ( null !== $cp || null !== $bbw || null !== $bbr ) {
			$css .= $outer . '{';
			if ( null !== $cp ) {
				$css .= 'padding:' . $cp . 'px!important;';
			}
			if ( null !== $bbw ) {
				$css .= 'border-width:' . $bbw . 'px!important;';
			}
			if ( null !== $bbr ) {
				$css .= 'border-radius:' . $bbr . 'px!important;';
			}
			$css .= '}';
		}

		return $css;
	};

	$tablet = $build( 'Tablet' );
	$mobile = $build( 'Mobile' );
	if ( '' === $tablet && '' === $mobile ) {
		return $block_content;
	}

	$css = '';
	if ( '' !== $tablet ) {
		$css .= '@media (max-width:1024px){' . $tablet . '}';
	}
	if ( '' !== $mobile ) {
		$css .= '@media (max-width:767px){' . $mobile . '}';
	}

	return '<style>' . $css . '</style>' . $block_content;
}
add_filter( 'render_block', 'skt_new_blocks_info_responsive', 10, 2 );

/**
 * Icons List: responsive (tablet/mobile) overrides for Gap between Items, Icon
 * Size, Background Size, Border and Border Radius. Desktop values stay in the
 * block's own saved <style>; tablet/mobile come from this scoped <style> with
 * media queries, so the saved markup is never changed (no validation errors).
 * Scoped by the block's own per-instance class (.skt-blocks-icon-wrap-<id>),
 * already present in the saved markup. Breakpoints match the editor: tablet
 * <=976px, mobile <=767px.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 */
function skt_new_blocks_icons_list_responsive( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'skt-blocks/icons-list' !== $block['blockName'] ) {
		return $block_content;
	}
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();
	$cid   = isset( $attrs['maincounterId'] ) ? $attrs['maincounterId'] : '';
	if ( '' === $cid ) {
		return $block_content;
	}

	$scope = '.skt-blocks-icon-wrap-' . preg_replace( '/[^A-Za-z0-9_-]/', '', (string) $cid );
	$unit  = isset( $attrs['fontSizeType'] ) ? $attrs['fontSizeType'] : 'px';
	$unit  = ( 'px' === $unit || 'em' === $unit || '%' === $unit ) ? $unit : 'px';

	$build = function ( $suffix ) use ( $attrs, $scope, $unit ) {
		$css = '';
		$num = function ( $k ) use ( $attrs, $suffix ) {
			$key = $k . $suffix;
			return ( isset( $attrs[ $key ] ) && is_numeric( $attrs[ $key ] ) ) ? floatval( $attrs[ $key ] ) : null;
		};

		$sz = $num( 'size' );
		if ( null !== $sz ) {
			$css .= $scope . ' .skt-blocks-icon-list__source-icon svg{width:' . $sz . $unit . '!important;height:' . $sz . $unit . '!important}';
			$css .= $scope . ' .skt-blocks-icon-list__source-icon{width:' . $sz . $unit . '!important;height:' . $sz . $unit . '!important;font-size:' . $sz . $unit . '!important}';
			$css .= $scope . ' .skt-blocks-icon-list__source-image{width:' . $sz . $unit . '!important;height:' . $sz . $unit . '!important}';
		}

		$bg = $num( 'bgSize' );
		$bd = $num( 'border' );
		$br = $num( 'borderRadius' );
		if ( null !== $bg || null !== $bd || null !== $br ) {
			$css .= $scope . ' .skt-blocks-icon-list__source-wrap{';
			if ( null !== $bg ) {
				$css .= 'padding:' . $bg . 'px!important;';
			}
			if ( null !== $bd ) {
				$css .= 'border-width:' . $bd . 'px!important;';
			}
			if ( null !== $br ) {
				$css .= 'border-radius:' . $br . 'px!important;';
			}
			$css .= '}';
		}

		$g = $num( 'gap' );
		if ( null !== $g ) {
			$css .= '.skt-blocks-icon-list__layout-horizontal ' . $scope . ' .wp-block-skt-blocks-icons-list-child{margin-left:' . ( $g / 2 ) . 'px!important;margin-right:' . ( $g / 2 ) . 'px!important}';
			$css .= '.skt-blocks-icon-list__layout-vertical ' . $scope . ' .skt-blocks-icon-list__content-wrap{margin-bottom:' . $g . 'px!important}';
		}

		return $css;
	};

	$tablet = $build( 'Tablet' );
	$mobile = $build( 'Mobile' );
	if ( '' === $tablet && '' === $mobile ) {
		return $block_content;
	}

	$css = '';
	if ( '' !== $tablet ) {
		$css .= '@media only screen and (max-width:976px){' . $tablet . '}';
	}
	if ( '' !== $mobile ) {
		$css .= '@media only screen and (max-width:767px){' . $mobile . '}';
	}

	return '<style>' . $css . '</style>' . $block_content;
}
add_filter( 'render_block', 'skt_new_blocks_icons_list_responsive', 10, 2 );

/**
 * Flip Box block: logged-in / logged-out visibility. Device hiding is handled
 * by CSS classes (skt-hide-*). Attributes default to false, so existing
 * blocks are unaffected.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 */
function skt_new_blocks_flipbox_login_visibility( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'skt-blocks/flipbox' !== $block['blockName'] ) {
		return $block_content;
	}
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();
	if ( ! empty( $attrs['hideLoggedIn'] ) && is_user_logged_in() ) {
		return '';
	}
	if ( ! empty( $attrs['hideLoggedOut'] ) && ! is_user_logged_in() ) {
		return '';
	}
	return $block_content;
}
add_filter( 'render_block', 'skt_new_blocks_flipbox_login_visibility', 10, 2 );

/**
 * Flipbox: icon sizing on the front end. Dashicons are a font, so they scale by
 * font-size, not by the width/height the block sets on the icon wrapper. This
 * injects font-size (plus width/height) for the front and back icons, scoped by
 * the block's own per-instance class (.block-<blockId>), already present in the
 * saved markup — so save.js is never changed (no validation errors). Desktop +
 * tablet (<=1024px) + mobile (<=767px).
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 */
function skt_new_blocks_flipbox_icon_size( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'skt-blocks/flipbox' !== $block['blockName'] ) {
		return $block_content;
	}
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();
	$bid   = isset( $attrs['blockId'] ) ? $attrs['blockId'] : '';
	if ( '' === $bid ) {
		return $block_content;
	}
	$scope = '.block-' . preg_replace( '/[^A-Za-z0-9_-]/', '', (string) $bid );

	$num      = function ( $k ) use ( $attrs ) {
		return ( isset( $attrs[ $k ] ) && is_numeric( $attrs[ $k ] ) ) ? floatval( $attrs[ $k ] ) : null;
	};
	$icon_css = function ( $side, $size ) use ( $scope ) {
		return $scope . ' .flip-box-' . $side . ' .dashicons{font-size:' . $size . 'px!important;width:' . $size . 'px!important;height:' . $size . 'px!important;line-height:1!important;}';
	};
	$rules    = function ( $fsfx ) use ( $num, $icon_css ) {
		$css = '';
		$fi  = $num( 'iconSize' . $fsfx );
		if ( null !== $fi ) {
			$css .= $icon_css( 'front', $fi );
		}
		$bi = $num( 'backIconSize' . $fsfx );
		if ( null !== $bi ) {
			$css .= $icon_css( 'back', $bi );
		}
		return $css;
	};

	$desktop = $rules( '' );
	$tablet  = $rules( 'Tablet' );
	$mobile  = $rules( 'Mobile' );

	// Icon color. Dashicons are a font, so they take `color`, not `fill`.
	$color_css = '';
	$fc        = isset( $attrs['iconColor'] ) ? trim( (string) $attrs['iconColor'] ) : '';
	if ( '' !== $fc ) {
		$color_css .= $scope . ' .flip-box-front .dashicons{color:' . esc_attr( $fc ) . '!important;fill:' . esc_attr( $fc ) . '!important;}';
	}
	$bc = isset( $attrs['backIconColor'] ) ? trim( (string) $attrs['backIconColor'] ) : '';
	if ( '' !== $bc ) {
		$color_css .= $scope . ' .flip-box-back .dashicons{color:' . esc_attr( $bc ) . '!important;fill:' . esc_attr( $bc ) . '!important;}';
	}

	if ( '' === $desktop && '' === $tablet && '' === $mobile && '' === $color_css ) {
		return $block_content;
	}

	$css = $desktop . $color_css;
	if ( '' !== $tablet ) {
		$css .= '@media (max-width:1024px){' . $tablet . '}';
	}
	if ( '' !== $mobile ) {
		$css .= '@media (max-width:767px){' . $mobile . '}';
	}

	return '<style>' . $css . '</style>' . $block_content;
}
add_filter( 'render_block', 'skt_new_blocks_flipbox_icon_size', 10, 2 );

/**
 * Image Boxes: logged-in / logged-out visibility (hides the whole block on the
 * front end based on login state). Device hiding is handled in the responsive
 * filter below via CSS. Attributes default to false, so existing blocks are
 * unaffected.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 */
function skt_new_blocks_image_boxes_login_visibility( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'skt-blocks/image-boxes-block' !== $block['blockName'] ) {
		return $block_content;
	}
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();
	if ( ! empty( $attrs['hideLoggedIn'] ) && is_user_logged_in() ) {
		return '';
	}
	if ( ! empty( $attrs['hideLoggedOut'] ) && ! is_user_logged_in() ) {
		return '';
	}
	return $block_content;
}
add_filter( 'render_block', 'skt_new_blocks_image_boxes_login_visibility', 10, 2 );

/**
 * Image Boxes: responsive (tablet/mobile) sizing for Height, Border Radius,
 * Box Padding, Title/Description Spacing, Description Font Size and Arrow Size,
 * plus device hiding. Desktop values stay inline / in the block's own saved
 * <style>; tablet/mobile come from this scoped <style> with media queries, so
 * save.js is never changed (no validation errors). Scoped by the block's own
 * per-instance class (.block-id-<counterId>), already present in the saved
 * markup. Breakpoints: tablet <=1024px, mobile <=767px.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 */
function skt_new_blocks_image_boxes_responsive( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'skt-blocks/image-boxes-block' !== $block['blockName'] ) {
		return $block_content;
	}
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();
	$cid   = isset( $attrs['counterId'] ) ? $attrs['counterId'] : '';
	if ( '' === $cid ) {
		return $block_content;
	}
	$box = '.wp-block-skt-blocks-image-boxes-block-item.block-id-' . preg_replace( '/[^A-Za-z0-9_-]/', '', (string) $cid );

	$build = function ( $suffix ) use ( $attrs, $box ) {
		$css = '';
		$num = function ( $k ) use ( $attrs, $suffix ) {
			$key = $k . $suffix;
			return ( isset( $attrs[ $key ] ) && is_numeric( $attrs[ $key ] ) ) ? floatval( $attrs[ $key ] ) : null;
		};
		$h   = $num( 'boxHeight' );
		$pt  = $num( 'boxPaddingTop' );
		$pl  = $num( 'boxPaddingLeft' );
		$pr  = $num( 'boxPaddingRight' );
		$pb  = $num( 'boxPaddingBottom' );
		$r   = $num( 'boxRadius' );
		if ( null !== $h || null !== $pt || null !== $pl || null !== $pr || null !== $pb || null !== $r ) {
			$css .= $box . '{';
			if ( null !== $h ) {
				$css .= 'height:' . $h . 'px!important;';
			}
			if ( null !== $pt ) {
				$css .= 'padding-top:' . $pt . 'px!important;';
			}
			if ( null !== $pl ) {
				$css .= 'padding-left:' . $pl . 'px!important;';
			}
			if ( null !== $pr ) {
				$css .= 'padding-right:' . $pr . 'px!important;';
			}
			if ( null !== $pb ) {
				$css .= 'padding-bottom:' . $pb . 'px!important;';
			}
			if ( null !== $r ) {
				$css .= 'border-radius:' . $r . 'px!important;';
			}
			$css .= '}';
		}
		$ts = $num( 'titleSpacing' );
		if ( null !== $ts ) {
			$css .= $box . ' .wp-block-skt-blocks-image-boxes-block-item__title{margin-top:' . $ts . 'px!important;margin-bottom:' . $ts . 'px!important;}';
		}
		$ds = $num( 'descriptionSpacing' );
		$df = $num( 'descriptionFontSize' );
		if ( null !== $ds || null !== $df ) {
			$css .= $box . ' .wp-block-skt-blocks-image-boxes-block-item__description{';
			if ( null !== $ds ) {
				$css .= 'margin-top:' . $ds . 'px!important;margin-bottom:' . $ds . 'px!important;';
			}
			if ( null !== $df ) {
				$css .= 'font-size:' . $df . 'px!important;';
			}
			$css .= '}';
		}
		$ar = $num( 'arrowSize' );
		if ( null !== $ar ) {
			$css .= $box . ' .imagebox-arrow{font-size:' . $ar . 'px!important;}';
		}
		return $css;
	};

	$tablet = $build( 'Tablet' );
	$mobile = $build( 'Mobile' );

	$css = '';
	if ( '' !== $tablet ) {
		$css .= '@media (max-width:1024px){' . $tablet . '}';
	}
	if ( '' !== $mobile ) {
		$css .= '@media (max-width:767px){' . $mobile . '}';
	}

	// Device hiding (whole block). The per-instance class is on every item.
	if ( ! empty( $attrs['hideDesktop'] ) ) {
		$css .= '@media (min-width:1025px){' . $box . '{display:none!important;}}';
	}
	if ( ! empty( $attrs['hideTablet'] ) ) {
		$css .= '@media (min-width:768px) and (max-width:1024px){' . $box . '{display:none!important;}}';
	}
	if ( ! empty( $attrs['hideMobile'] ) ) {
		$css .= '@media (max-width:767px){' . $box . '{display:none!important;}}';
	}

	if ( '' === $css ) {
		return $block_content;
	}
	return '<style>' . $css . '</style>' . $block_content;
}
add_filter( 'render_block', 'skt_new_blocks_image_boxes_responsive', 10, 2 );

/**
 * Call To Action: logged-in / logged-out visibility. Device hiding is handled in
 * the responsive filter below via CSS. Attributes default to false, so existing
 * blocks are unaffected.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 */
function skt_new_blocks_cta_login_visibility( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'skt-blocks/skt-blocks-cta' !== $block['blockName'] ) {
		return $block_content;
	}
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();
	if ( ! empty( $attrs['hideLoggedIn'] ) && is_user_logged_in() ) {
		return '';
	}
	if ( ! empty( $attrs['hideLoggedOut'] ) && ! is_user_logged_in() ) {
		return '';
	}
	return $block_content;
}
add_filter( 'render_block', 'skt_new_blocks_cta_login_visibility', 10, 2 );

/**
 * Call To Action: responsive (tablet/mobile) sizing for Border Radius, button
 * Vertical/Horizontal Padding, Icon Spacing and the container's Top/Bottom/
 * Left/Right Padding, plus device hiding. Desktop values stay inline / in the
 * block's own saved <style>; tablet/mobile come from this scoped <style> with
 * media queries, so save.js is never changed (no validation errors). Scoped by
 * the block's own per-instance class (.skt-blocks-cta-<counterId>), already
 * present in the saved markup. Breakpoints: tablet <=1024px, mobile <=767px.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 */
function skt_new_blocks_cta_responsive( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'skt-blocks/skt-blocks-cta' !== $block['blockName'] ) {
		return $block_content;
	}
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();
	$cid   = isset( $attrs['counterId'] ) ? $attrs['counterId'] : '';
	if ( '' === $cid ) {
		return $block_content;
	}
	$c = '.skt-blocks-cta-' . preg_replace( '/[^A-Za-z0-9_-]/', '', (string) $cid );

	$build = function ( $suffix ) use ( $attrs, $c ) {
		$css = '';
		$num = function ( $k ) use ( $attrs, $suffix ) {
			$key = $k . $suffix;
			return ( isset( $attrs[ $key ] ) && is_numeric( $attrs[ $key ] ) ) ? floatval( $attrs[ $key ] ) : null;
		};
		$br  = $num( 'borderRadius' );
		$tp  = $num( 'topPadding' );
		$bp  = $num( 'bottomPadding' );
		$lp  = $num( 'leftPadding' );
		$rp  = $num( 'rightPadding' );
		if ( null !== $br || null !== $tp || null !== $bp || null !== $lp || null !== $rp ) {
			$css .= $c . '{';
			if ( null !== $br ) {
				$css .= 'border-radius:' . $br . 'px!important;';
			}
			if ( null !== $tp ) {
				$css .= 'padding-top:' . $tp . 'px!important;';
			}
			if ( null !== $bp ) {
				$css .= 'padding-bottom:' . $bp . 'px!important;';
			}
			if ( null !== $lp ) {
				$css .= 'padding-left:' . $lp . 'px!important;';
			}
			if ( null !== $rp ) {
				$css .= 'padding-right:' . $rp . 'px!important;';
			}
			$css .= '}';
		}
		if ( null !== $br ) {
			$css .= $c . ' .skt-blocks-cta-image{border-radius:' . $br . 'px!important;}';
		}
		$vp = $num( 'buttonvPadding' );
		$hp = $num( 'buttonhPadding' );
		if ( null !== $vp || null !== $hp ) {
			$css .= $c . ' .skt-blocks-cta-button-wrapper{';
			if ( null !== $vp ) {
				$css .= 'padding-top:' . $vp . 'px!important;padding-bottom:' . $vp . 'px!important;';
			}
			if ( null !== $hp ) {
				$css .= 'padding-left:' . $hp . 'px!important;padding-right:' . $hp . 'px!important;';
			}
			$css .= '}';
		}
		$is = $num( 'iconSpace' );
		if ( null !== $is ) {
			$css .= $c . ' .skt-blocks-cta-button__icon-position-before{margin-right:' . $is . 'px!important;}';
			$css .= $c . ' .skt-blocks-cta-button__icon-position-after{margin-left:' . $is . 'px!important;}';
		}
		$ts = $num( 'titleSpace' );
		if ( null !== $ts ) {
			$css .= $c . ' .skt-blocks-cta-title{margin-bottom:' . $ts . 'px!important;}';
		}
		$ss = $num( 'subtitleSpace' );
		if ( null !== $ss ) {
			$css .= $c . ' .skt-blocks-cta-text{margin-bottom:' . $ss . 'px!important;}';
		}
		$bs = $num( 'buttonSpace' );
		if ( null !== $bs ) {
			$css .= $c . ' .skt-blocks-cta-button-wrapper{margin-bottom:' . $bs . 'px!important;}';
		}
		return $css;
	};

	$tablet = $build( 'Tablet' );
	$mobile = $build( 'Mobile' );

	// Icon size: the block's stylesheet is not loaded on the front end, so the
	// icon SVG would otherwise render at its intrinsic (oversized) dimensions.
	// Constrain it to match the surrounding text. Always emitted.
	$css = $c . ' .skt-blocks-cta-button__icon svg{width:1em;height:1em;vertical-align:middle;}';
	// Button shape (border-radius) and size (font-size) also come from the block
	// stylesheet, which is not loaded on the front end, so emit them here too.
	$css .= $c . ' .skt-blocks-cta-button-shape-square{border-radius:0!important;}';
	$css .= $c . ' .skt-blocks-cta-button-shape-rounded{border-radius:4px!important;}';
	$css .= $c . ' .skt-blocks-cta-button-shape-circular{border-radius:100px!important;}';
	$css .= $c . ' .skt-blocks-cta-button-size-small .skt-blocks-cta-button,' . $c . ' .skt-blocks-cta-button-size-small .skt-blocks-cta-button__icon{font-size:14px!important;}';
	$css .= $c . ' .skt-blocks-cta-button-size-medium .skt-blocks-cta-button,' . $c . ' .skt-blocks-cta-button-size-medium .skt-blocks-cta-button__icon{font-size:20px!important;}';
	$css .= $c . ' .skt-blocks-cta-button-size-large .skt-blocks-cta-button,' . $c . ' .skt-blocks-cta-button-size-large .skt-blocks-cta-button__icon{font-size:26px!important;}';
	$css .= $c . ' .skt-blocks-cta-button-size-extralarge .skt-blocks-cta-button,' . $c . ' .skt-blocks-cta-button-size-extralarge .skt-blocks-cta-button__icon{font-size:32px!important;}';
	if ( '' !== $tablet ) {
		$css .= '@media (max-width:1024px){' . $tablet . '}';
	}
	if ( '' !== $mobile ) {
		$css .= '@media (max-width:767px){' . $mobile . '}';
	}

	if ( ! empty( $attrs['hideDesktop'] ) ) {
		$css .= '@media (min-width:1025px){' . $c . '{display:none!important;}}';
	}
	if ( ! empty( $attrs['hideTablet'] ) ) {
		$css .= '@media (min-width:768px) and (max-width:1024px){' . $c . '{display:none!important;}}';
	}
	if ( ! empty( $attrs['hideMobile'] ) ) {
		$css .= '@media (max-width:767px){' . $c . '{display:none!important;}}';
	}

	if ( '' === $css ) {
		return $block_content;
	}
	return '<style>' . $css . '</style>' . $block_content;
}
add_filter( 'render_block', 'skt_new_blocks_cta_responsive', 10, 2 );

/**
 * Expand/Show More block: logged-in / logged-out visibility. Device hiding is
 * handled by CSS classes (skt-hide-*). Attributes default to false, so
 * existing blocks are unaffected.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 */
function skt_new_blocks_expand_login_visibility( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'skt-blocks/expand' !== $block['blockName'] ) {
		return $block_content;
	}
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();
	if ( ! empty( $attrs['hideLoggedIn'] ) && is_user_logged_in() ) {
		return '';
	}
	if ( ! empty( $attrs['hideLoggedOut'] ) && ! is_user_logged_in() ) {
		return '';
	}
	return $block_content;
}
add_filter( 'render_block', 'skt_new_blocks_expand_login_visibility', 10, 2 );

/**
 * Image Slider block: logged-in / logged-out visibility. Device hiding is
 * handled by CSS classes (skt-hide-*). Attributes default to false, so
 * existing blocks are unaffected.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 */
function skt_new_blocks_image_slider_login_visibility( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'skt-blocks/image-slider' !== $block['blockName'] ) {
		return $block_content;
	}
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();
	if ( ! empty( $attrs['hideLoggedIn'] ) && is_user_logged_in() ) {
		return '';
	}
	if ( ! empty( $attrs['hideLoggedOut'] ) && ! is_user_logged_in() ) {
		return '';
	}
	return $block_content;
}
add_filter( 'render_block', 'skt_new_blocks_image_slider_login_visibility', 10, 2 );

/**
 * Advanced Heading block: logged-in / logged-out visibility. Device hiding is
 * handled by CSS classes (skt-hide-*). Attributes default to false, so
 * existing blocks are unaffected.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 */
function skt_new_blocks_advanced_heading_login_visibility( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'skt-blocks/advanced-heading' !== $block['blockName'] ) {
		return $block_content;
	}
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();
	if ( ! empty( $attrs['hideLoggedIn'] ) && is_user_logged_in() ) {
		return '';
	}
	if ( ! empty( $attrs['hideLoggedOut'] ) && ! is_user_logged_in() ) {
		return '';
	}
	return $block_content;
}
add_filter( 'render_block', 'skt_new_blocks_advanced_heading_login_visibility', 10, 2 );

/**
 * Accordion block: logged-in / logged-out visibility. Device hiding is handled
 * by CSS classes (skt-hide-*). Attributes default to false, so existing
 * blocks are unaffected.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 */
function skt_new_blocks_accordion_login_visibility( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'skt-blocks/accordion' !== $block['blockName'] ) {
		return $block_content;
	}
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();
	if ( ! empty( $attrs['hideLoggedIn'] ) && is_user_logged_in() ) {
		return '';
	}
	if ( ! empty( $attrs['hideLoggedOut'] ) && ! is_user_logged_in() ) {
		return '';
	}
	return $block_content;
}
add_filter( 'render_block', 'skt_new_blocks_accordion_login_visibility', 10, 2 );

/**
 * Pricing Table block: logged-in / logged-out visibility. Device hiding is
 * handled by CSS classes (skt-hide-*). Attributes default to false, so
 * existing blocks are unaffected.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 */
function skt_new_blocks_pricing_table_login_visibility( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'skt-blocks/pricing-table' !== $block['blockName'] ) {
		return $block_content;
	}
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();
	if ( ! empty( $attrs['hideLoggedIn'] ) && is_user_logged_in() ) {
		return '';
	}
	if ( ! empty( $attrs['hideLoggedOut'] ) && ! is_user_logged_in() ) {
		return '';
	}
	return $block_content;
}
add_filter( 'render_block', 'skt_new_blocks_pricing_table_login_visibility', 10, 2 );

/**
 * Card block: logged-in / logged-out visibility. Device hiding is handled by
 * CSS classes (skt-hide-*). Attributes default to false, so existing blocks
 * are unaffected.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 */
function skt_new_blocks_card_login_visibility( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'skt-blocks/card' !== $block['blockName'] ) {
		return $block_content;
	}
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();
	if ( ! empty( $attrs['hideLoggedIn'] ) && is_user_logged_in() ) {
		return '';
	}
	if ( ! empty( $attrs['hideLoggedOut'] ) && ! is_user_logged_in() ) {
		return '';
	}
	return $block_content;
}
add_filter( 'render_block', 'skt_new_blocks_card_login_visibility', 10, 2 );

/**
 * Blockquote block: logged-in / logged-out visibility. Device hiding is
 * handled by CSS classes (skt-hide-*). Attributes default to false, so
 * existing blocks are unaffected.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 */
function skt_new_blocks_blockquote_login_visibility( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'skt-blocks/blockquote' !== $block['blockName'] ) {
		return $block_content;
	}
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();
	if ( ! empty( $attrs['hideLoggedIn'] ) && is_user_logged_in() ) {
		return '';
	}
	if ( ! empty( $attrs['hideLoggedOut'] ) && ! is_user_logged_in() ) {
		return '';
	}
	return $block_content;
}
add_filter( 'render_block', 'skt_new_blocks_blockquote_login_visibility', 10, 2 );

/**
 * Dynamic background image: pull the SKT Section background from the current
 * post's featured image or a custom field at render time. Scoped by uniqueId.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 */
function skt_new_blocks_section_dynamic_bg( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'skt-blocks/skt-section' !== $block['blockName'] ) {
		return $block_content;
	}
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();
	$src   = isset( $attrs['dynamicBgSource'] ) ? $attrs['dynamicBgSource'] : 'none';
	if ( 'featured' !== $src ) {
		return $block_content;
	}
	$uid = isset( $attrs['uniqueId'] ) ? $attrs['uniqueId'] : '';
	if ( '' === $uid ) {
		return $block_content;
	}
	$post_id = get_the_ID();
	$url     = get_the_post_thumbnail_url( $post_id, 'full' );
	if ( ! $url ) {
		return $block_content;
	}
	$sel   = '.wp-block-skt-blocks-skt-section.skt-section-' . esc_attr( $uid );
	$style = '<style>' . $sel . '{background-image:url(' . esc_url( $url ) . ') !important;background-size:cover;background-position:center center;background-repeat:no-repeat;}</style>';
	return $style . $block_content;
}
add_filter( 'render_block', 'skt_new_blocks_section_dynamic_bg', 10, 2 );

/**
 * Pricing List: hide for logged-in / logged-out users. Output-only (no saved
 * markup change), so it never causes block validation errors.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 */
function skt_new_blocks_pricing_list_login_visibility( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'skt-blocks/pricing-list' !== $block['blockName'] ) {
		return $block_content;
	}
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();
	if ( ! empty( $attrs['hideLoggedIn'] ) && is_user_logged_in() ) {
		return '';
	}
	if ( ! empty( $attrs['hideLoggedOut'] ) && ! is_user_logged_in() ) {
		return '';
	}
	return $block_content;
}
add_filter( 'render_block', 'skt_new_blocks_pricing_list_login_visibility', 10, 2 );

/**
 * Pricing List: responsive (tablet/mobile) overrides for Image Width, Separator
 * Width and Spacing (row/column gap, title margin, content padding), plus
 * device visibility (hide on desktop/tablet/mobile). Desktop values stay inline
 * in the saved markup; everything here is emitted as a scoped <style> added to
 * the rendered output only, so the saved block output is never changed (no
 * validation errors). A per-render unique class is injected into the outer wrap
 * so each block instance is targeted independently. Breakpoints match the
 * editor: tablet <=1024px, mobile <=767px.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 */
function skt_new_blocks_pricing_list_responsive( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'skt-blocks/pricing-list' !== $block['blockName'] ) {
		return $block_content;
	}
	if ( '' === trim( (string) $block_content ) ) {
		return $block_content;
	}
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();

	$num = function ( $k ) use ( $attrs ) {
		return ( isset( $attrs[ $k ] ) && is_numeric( $attrs[ $k ] ) ) ? floatval( $attrs[ $k ] ) : null;
	};

	static $counter = 0;
	++$counter;
	$uid = 'skt-pl-f-' . $counter;
	$sel = '.' . $uid;

	$build = function ( $suffix ) use ( $num, $sel ) {
		$css = '';
		$iw  = $num( 'imageWidth' . $suffix );
		if ( null !== $iw ) {
			$css .= $sel . ' .skt-blocks-pricing-list-item-image{width:' . $iw . 'px!important;max-width:' . $iw . 'px!important;}';
		}
		$sw = $num( 'seperatorWidth' . $suffix );
		if ( null !== $sw ) {
			$css .= $sel . ' .skt-blocks-pricing-list-item-separator{width:' . $sw . '%!important;}';
		}
		$rg = $num( 'rowGap' . $suffix );
		$cg = $num( 'columnGap' . $suffix );
		if ( null !== $rg || null !== $cg ) {
			$css .= $sel . ' .skt-blocks-pricing-list-item-wrap{';
			if ( null !== $rg ) {
				$css .= 'margin-bottom:' . $rg . 'px!important;';
			}
			if ( null !== $cg ) {
				$css .= 'padding-left:' . ( $cg / 2 ) . 'px!important;padding-right:' . ( $cg / 2 ) . 'px!important;';
			}
			$css .= '}';
		}
		$ts = $num( 'titleSpace' . $suffix );
		if ( null !== $ts ) {
			$css .= $sel . ' .skt-blocks-pricing-list-item-title{margin-bottom:' . $ts . 'px!important;}';
		}
		$tp = $num( 'topPadding' . $suffix );
		$bp = $num( 'bottomPadding' . $suffix );
		$lp = $num( 'leftPadding' . $suffix );
		$rp = $num( 'rightPadding' . $suffix );
		if ( null !== $tp || null !== $bp || null !== $lp || null !== $rp ) {
			$css .= $sel . ' .skt-blocks-pricing-list-item-content{';
			if ( null !== $tp ) {
				$css .= 'padding-top:' . $tp . 'px!important;';
			}
			if ( null !== $bp ) {
				$css .= 'padding-bottom:' . $bp . 'px!important;';
			}
			if ( null !== $lp ) {
				$css .= 'padding-left:' . $lp . 'px!important;';
			}
			if ( null !== $rp ) {
				$css .= 'padding-right:' . $rp . 'px!important;';
			}
			$css .= '}';
		}
		return $css;
	};

	$tablet = $build( 'Tablet' );
	$mobile = $build( 'Mobile' );

	$hide_desktop = ! empty( $attrs['hideDesktop'] );
	$hide_tablet  = ! empty( $attrs['hideTablet'] );
	$hide_mobile  = ! empty( $attrs['hideMobile'] );

	if ( '' === $tablet && '' === $mobile && ! $hide_desktop && ! $hide_tablet && ! $hide_mobile ) {
		return $block_content;
	}

	$css = '';
	if ( '' !== $tablet ) {
		$css .= '@media (max-width:1024px){' . $tablet . '}';
	}
	if ( '' !== $mobile ) {
		$css .= '@media (max-width:767px){' . $mobile . '}';
	}
	if ( $hide_desktop ) {
		$css .= '@media (min-width:1025px){' . $sel . '{display:none!important;}}';
	}
	if ( $hide_tablet ) {
		$css .= '@media (min-width:768px) and (max-width:1024px){' . $sel . '{display:none!important;}}';
	}
	if ( $hide_mobile ) {
		$css .= '@media (max-width:767px){' . $sel . '{display:none!important;}}';
	}

	// Inject the per-instance class into the outer wrapper (output only).
	$block_content = preg_replace(
		'/(class="skt-blocks-pricing-list-outer-wrap)(")/',
		'$1 ' . $uid . '$2',
		$block_content,
		1
	);

	return '<style>' . $css . '</style>' . $block_content;
}
add_filter( 'render_block', 'skt_new_blocks_pricing_list_responsive', 10, 2 );

/**
 * Video Popup: hide for logged-in / logged-out users. Output-only (no saved
 * markup change), so it never causes block validation errors.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 */
function skt_new_blocks_video_popup_login_visibility( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'skt-blocks/video-popup' !== $block['blockName'] ) {
		return $block_content;
	}
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();
	if ( ! empty( $attrs['hideLoggedIn'] ) && is_user_logged_in() ) {
		return '';
	}
	if ( ! empty( $attrs['hideLoggedOut'] ) && ! is_user_logged_in() ) {
		return '';
	}
	return $block_content;
}
add_filter( 'render_block', 'skt_new_blocks_video_popup_login_visibility', 10, 2 );

/**
 * Video Popup: device visibility (hide on desktop / tablet / mobile). Scoped by
 * the block's own per-instance class (.skt-blocks-block-<counterId>), already
 * present in the saved markup. Emitted as a scoped <style> added to the rendered
 * output only, so the saved block output is never changed (no validation
 * errors). Breakpoints match the editor: tablet <=1024px, mobile <=767px.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 */
function skt_new_blocks_video_popup_visibility( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'skt-blocks/video-popup' !== $block['blockName'] ) {
		return $block_content;
	}
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();
	$cid   = isset( $attrs['counterId'] ) ? $attrs['counterId'] : '';
	if ( '' === $cid ) {
		return $block_content;
	}

	$hide_desktop = ! empty( $attrs['hideDesktop'] );
	$hide_tablet  = ! empty( $attrs['hideTablet'] );
	$hide_mobile  = ! empty( $attrs['hideMobile'] );
	if ( ! $hide_desktop && ! $hide_tablet && ! $hide_mobile ) {
		return $block_content;
	}

	$cid_clean = preg_replace( '/[^A-Za-z0-9_-]/', '', (string) $cid );
	$sel       = '.skt-blocks-block-' . $cid_clean;

	$css = '';
	if ( $hide_desktop ) {
		$css .= '@media (min-width:1025px){' . $sel . '{display:none!important;}}';
	}
	if ( $hide_tablet ) {
		$css .= '@media (min-width:768px) and (max-width:1024px){' . $sel . '{display:none!important;}}';
	}
	if ( $hide_mobile ) {
		$css .= '@media (max-width:767px){' . $sel . '{display:none!important;}}';
	}

	return '<style>' . $css . '</style>' . $block_content;
}
add_filter( 'render_block', 'skt_new_blocks_video_popup_visibility', 10, 2 );

/**
 * Testimonial Slider: hide for logged-in / logged-out users. Output-only (no
 * saved markup change), so it never causes block validation errors.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 */
function skt_new_blocks_testimonial_slider_login_visibility( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'skt-blocks/testimonial-slider' !== $block['blockName'] ) {
		return $block_content;
	}
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();
	if ( ! empty( $attrs['hideLoggedIn'] ) && is_user_logged_in() ) {
		return '';
	}
	if ( ! empty( $attrs['hideLoggedOut'] ) && ! is_user_logged_in() ) {
		return '';
	}
	return $block_content;
}
add_filter( 'render_block', 'skt_new_blocks_testimonial_slider_login_visibility', 10, 2 );

/**
 * Content Timeline: hide for logged-in / logged-out users. Output-only.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 */
function skt_new_blocks_content_timeline_login_visibility( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'skt-blocks/content-timeline' !== $block['blockName'] ) {
		return $block_content;
	}
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();
	if ( ! empty( $attrs['hideLoggedIn'] ) && is_user_logged_in() ) {
		return '';
	}
	if ( ! empty( $attrs['hideLoggedOut'] ) && ! is_user_logged_in() ) {
		return '';
	}
	return $block_content;
}
add_filter( 'render_block', 'skt_new_blocks_content_timeline_login_visibility', 10, 2 );

/**
 * Content Timeline: responsive (tablet/mobile) item padding + spacing + device
 * visibility. Scoped by the block's own per-instance class
 * (.wp-block-skt-blocks-content-timeline-<counterId>), already in the saved
 * markup. Output-only, so the saved block markup is never changed (no validation
 * errors). Breakpoints match the editor: tablet <=1024px, mobile <=767px.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 */
function skt_new_blocks_content_timeline_responsive( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'skt-blocks/content-timeline' !== $block['blockName'] ) {
		return $block_content;
	}
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();
	$cid   = isset( $attrs['counterId'] ) ? $attrs['counterId'] : '';
	if ( '' === $cid ) {
		return $block_content;
	}
	$cid_clean = preg_replace( '/[^A-Za-z0-9_-]/', '', (string) $cid );
	$c         = '.wp-block-skt-blocks-content-timeline-' . $cid_clean;

	$num    = function ( $k ) use ( $attrs ) {
		return ( isset( $attrs[ $k ] ) && is_numeric( $attrs[ $k ] ) && '' !== $attrs[ $k ] ) ? floatval( $attrs[ $k ] ) : null;
	};
	$build  = function ( $suffix ) use ( $num, $c ) {
		$css = '';
		$ip  = $num( 'itemPadding' . $suffix );
		if ( null !== $ip ) {
			$css .= $c . ' .responsive-timeline__events-inner-new{padding:' . $ip . 'px!important;}';
		}
		$hs = $num( 'horizontalSpace' . $suffix );
		if ( null !== $hs ) {
			$css .= $c . ' .responsive-timeline__marker,' . $c . ' .responsive-timeline__line{margin-left:' . $hs . 'px!important;margin-right:' . $hs . 'px!important;}';
		}
		$vs = $num( 'verticalSpace' . $suffix );
		if ( null !== $vs ) {
			$css .= $c . ' .responsive-timeline__field{margin-bottom:' . $vs . 'px!important;}';
		}
		$hm = $num( 'headingBottomMargin' . $suffix );
		if ( null !== $hm ) {
			$css .= $c . ' .responsive-timeline__heading{margin-bottom:' . $hm . 'px!important;}';
		}
		return $css;
	};
	$tablet = $build( 'Tablet' );
	$mobile = $build( 'Mobile' );

	$hide_desktop = ! empty( $attrs['hideDesktop'] );
	$hide_tablet  = ! empty( $attrs['hideTablet'] );
	$hide_mobile  = ! empty( $attrs['hideMobile'] );

	if ( '' === $tablet && '' === $mobile && ! $hide_desktop && ! $hide_tablet && ! $hide_mobile ) {
		return $block_content;
	}

	$css = '';
	if ( '' !== $tablet ) {
		$css .= '@media (max-width:1024px){' . $tablet . '}';
	}
	if ( '' !== $mobile ) {
		$css .= '@media (max-width:767px){' . $mobile . '}';
	}
	if ( $hide_desktop ) {
		$css .= '@media (min-width:1025px){' . $c . '{display:none!important;}}';
	}
	if ( $hide_tablet ) {
		$css .= '@media (min-width:768px) and (max-width:1024px){' . $c . '{display:none!important;}}';
	}
	if ( $hide_mobile ) {
		$css .= '@media (max-width:767px){' . $c . '{display:none!important;}}';
	}

	return '<style>' . $css . '</style>' . $block_content;
}
add_filter( 'render_block', 'skt_new_blocks_content_timeline_responsive', 10, 2 );

/**
 * Post Timeline: hide for logged-in / logged-out users. Output-only.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 */
function skt_new_blocks_post_timeline_login_visibility( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'skt-blocks/post-timeline' !== $block['blockName'] ) {
		return $block_content;
	}
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();
	if ( ! empty( $attrs['hideLoggedIn'] ) && is_user_logged_in() ) {
		return '';
	}
	if ( ! empty( $attrs['hideLoggedOut'] ) && ! is_user_logged_in() ) {
		return '';
	}
	return $block_content;
}
add_filter( 'render_block', 'skt_new_blocks_post_timeline_login_visibility', 10, 2 );

/**
 * Section (skt-blocks/section): hide for logged-in / logged-out users. Output-only.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 */
function skt_new_blocks_legacy_section_login_visibility( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'skt-blocks/section' !== $block['blockName'] ) {
		return $block_content;
	}
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();
	if ( ! empty( $attrs['hideLoggedIn'] ) && is_user_logged_in() ) {
		return '';
	}
	if ( ! empty( $attrs['hideLoggedOut'] ) && ! is_user_logged_in() ) {
		return '';
	}
	return $block_content;
}
add_filter( 'render_block', 'skt_new_blocks_legacy_section_login_visibility', 10, 2 );

/**
 * Google Map (skt-blocks/googlemap): hide for logged-in / logged-out users. Output-only.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 */
function skt_new_blocks_googlemap_login_visibility( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'skt-blocks/googlemap' !== $block['blockName'] ) {
		return $block_content;
	}
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();
	if ( ! empty( $attrs['hideLoggedIn'] ) && is_user_logged_in() ) {
		return '';
	}
	if ( ! empty( $attrs['hideLoggedOut'] ) && ! is_user_logged_in() ) {
		return '';
	}
	return $block_content;
}
add_filter( 'render_block', 'skt_new_blocks_googlemap_login_visibility', 10, 2 );

/**
 * Google Map (skt-blocks/googlemap): responsive map height (tablet/mobile) +
 * device visibility. Output-only; save.js is never changed.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 */
function skt_new_blocks_googlemap_responsive( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'skt-blocks/googlemap' !== $block['blockName'] ) {
		return $block_content;
	}
	if ( '' === trim( (string) $block_content ) ) {
		return $block_content;
	}
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();

	$num = function ( $k ) use ( $attrs ) {
		return ( isset( $attrs[ $k ] ) && is_numeric( $attrs[ $k ] ) ) ? floatval( $attrs[ $k ] ) : null;
	};

	static $counter = 0;
	++$counter;
	$uid = 'skt-gm-f-' . $counter;
	$sel = '.' . $uid;

	$ht = $num( 'heightTablet' );
	$hm = $num( 'heightMobile' );

	$hide_desktop = ! empty( $attrs['hideDesktop'] );
	$hide_tablet  = ! empty( $attrs['hideTablet'] );
	$hide_mobile  = ! empty( $attrs['hideMobile'] );

	if ( null === $ht && null === $hm && ! $hide_desktop && ! $hide_tablet && ! $hide_mobile ) {
		return $block_content;
	}

	$css = '';
	if ( null !== $ht ) {
		$css .= '@media (max-width:1024px){' . $sel . ' iframe{min-height:' . $ht . 'px!important;height:' . $ht . 'px!important;}}';
	}
	if ( null !== $hm ) {
		$css .= '@media (max-width:767px){' . $sel . ' iframe{min-height:' . $hm . 'px!important;height:' . $hm . 'px!important;}}';
	}
	if ( $hide_desktop ) {
		$css .= '@media (min-width:1025px){' . $sel . '{display:none!important;}}';
	}
	if ( $hide_tablet ) {
		$css .= '@media (min-width:768px) and (max-width:1024px){' . $sel . '{display:none!important;}}';
	}
	if ( $hide_mobile ) {
		$css .= '@media (max-width:767px){' . $sel . '{display:none!important;}}';
	}

	// Inject the per-instance class into the wrapper (output only).
	$block_content = preg_replace(
		'/(skt-blocks-block-googlemap)/',
		'$1 ' . $uid,
		$block_content,
		1
	);

	return '<style>' . $css . '</style>' . $block_content;
}
add_filter( 'render_block', 'skt_new_blocks_googlemap_responsive', 10, 2 );

/**
 * Advance Columns (skt-blocks/advance-columns): hide for logged-in / logged-out
 * users. Output-only; save.js is never changed.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 */
function skt_new_blocks_advance_columns_login_visibility( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'skt-blocks/advance-columns' !== $block['blockName'] ) {
		return $block_content;
	}
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();
	if ( ! empty( $attrs['hideLoggedIn'] ) && is_user_logged_in() ) {
		return '';
	}
	if ( ! empty( $attrs['hideLoggedOut'] ) && ! is_user_logged_in() ) {
		return '';
	}
	return $block_content;
}
add_filter( 'render_block', 'skt_new_blocks_advance_columns_login_visibility', 10, 2 );

/**
 * Advance Columns (skt-blocks/advance-columns): device visibility (hide on
 * desktop/tablet/mobile). Scoped to the block's existing .block-<blockId>
 * wrapper class via @media; output-only, no markup/save change.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 */
function skt_new_blocks_advance_columns_visibility( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'skt-blocks/advance-columns' !== $block['blockName'] ) {
		return $block_content;
	}
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();
	$bid   = isset( $attrs['blockId'] ) ? $attrs['blockId'] : '';
	if ( '' === $bid ) {
		return $block_content;
	}
	$sel = '.block-' . preg_replace( '/[^a-zA-Z0-9_-]/', '', $bid );

	$css = '';
	if ( ! empty( $attrs['hideDesktop'] ) ) {
		$css .= '@media (min-width:1025px){' . $sel . '{display:none !important;}}';
	}
	if ( ! empty( $attrs['hideTablet'] ) ) {
		$css .= '@media (min-width:768px) and (max-width:1024px){' . $sel . '{display:none !important;}}';
	}
	if ( ! empty( $attrs['hideMobile'] ) ) {
		$css .= '@media (max-width:767px){' . $sel . '{display:none !important;}}';
	}
	if ( '' === $css ) {
		return $block_content;
	}
	return '<style type="text/css">' . $css . '</style>' . $block_content;
}
add_filter( 'render_block', 'skt_new_blocks_advance_columns_visibility', 10, 2 );

/**
 * Grid Block (skt-blocks/grid): hide for logged-in / logged-out users.
 * Output-only; save.js is never changed. (Device hiding is handled by the
 * block's own scoped <style>.)
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 */
function skt_new_blocks_grid_login_visibility( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'skt-blocks/grid' !== $block['blockName'] ) {
		return $block_content;
	}
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();
	if ( ! empty( $attrs['hideLoggedIn'] ) && is_user_logged_in() ) {
		return '';
	}
	if ( ! empty( $attrs['hideLoggedOut'] ) && ! is_user_logged_in() ) {
		return '';
	}
	return $block_content;
}
add_filter( 'render_block', 'skt_new_blocks_grid_login_visibility', 10, 2 );

/**
 * Site Footer Block (skt-blocks/site-footer): hide for logged-in / logged-out
 * users. Output-only; save.js is never changed. (Device hiding is handled by
 * the block's own scoped <style>.)
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 */
function skt_new_blocks_site_footer_login_visibility( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || ! in_array( $block['blockName'], array( 'skt-blocks/site-footer', 'skt-blocks/skt-tabs', 'skt-blocks/text-marquee', 'skt-blocks/before-after-slider', 'skt-blocks/lottie', 'skt-blocks/content-filter', 'skt-blocks/progress-bar', 'skt-blocks/star-rating' ), true ) ) {
		return $block_content;
	}
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();
	if ( ! empty( $attrs['hideLoggedIn'] ) && is_user_logged_in() ) {
		return '';
	}
	if ( ! empty( $attrs['hideLoggedOut'] ) && ! is_user_logged_in() ) {
		return '';
	}
	return $block_content;
}
add_filter( 'render_block', 'skt_new_blocks_site_footer_login_visibility', 10, 2 );

/**
 * Front-end: Site Header sticky behaviour script.
 *
 * Plain JS in assets/js/skt-site-header.js (NOT part of the webpack bundle, so
 * it survives rebuilds). It does nothing unless a header with sticky enabled
 * (data-sticky="sticky") is present, so it is safe to always enqueue.
 */
function skt_site_header_sticky_script() {
	$path = SKT_BLOCKS_DIR . 'assets/js/skt-site-header.js';
	if ( ! file_exists( $path ) ) {
		return;
	}
	wp_enqueue_script(
		'skt-site-header-sticky',
		SKT_BLOCKS_URL . 'assets/js/skt-site-header.js',
		array(),
		filemtime( $path ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'skt_site_header_sticky_script' );

/**
 * Front-end: Tabs block behaviour script (tab switching, keyboard, ARIA).
 *
 * Plain JS in assets/js/skt-tabs.js (NOT part of the webpack bundle). It does
 * nothing unless a .skt-tabs element is present, so it is safe to always enqueue.
 */
function skt_tabs_frontend_script() {
	$path = SKT_BLOCKS_DIR . 'assets/js/skt-tabs.js';
	if ( ! file_exists( $path ) ) {
		return;
	}
	wp_enqueue_script(
		'skt-tabs-frontend',
		SKT_BLOCKS_URL . 'assets/js/skt-tabs.js',
		array(),
		filemtime( $path ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'skt_tabs_frontend_script' );

/**
 * Front-end: Before/After Slider dragging script.
 *
 * Plain JS in assets/js/skt-compare.js (NOT part of the webpack bundle). It does
 * nothing unless a .skt-compare element is present, so it is safe to always enqueue.
 */
function skt_compare_frontend_script() {
	$path = SKT_BLOCKS_DIR . 'assets/js/skt-compare.js';
	if ( ! file_exists( $path ) ) {
		return;
	}
	wp_enqueue_script(
		'skt-compare-frontend',
		SKT_BLOCKS_URL . 'assets/js/skt-compare.js',
		array(),
		filemtime( $path ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'skt_compare_frontend_script' );

/**
 * Front-end: Lottie Animation block.
 *
 * Loads the lottie-web player (assets/js/lottie.min.js, MIT) + the init script
 * (assets/js/skt-lottie.js), and ONLY on pages that actually contain the block
 * (the player is ~300KB, so it must not load everywhere). No animation file is
 * bundled — the block plays the user's own uploaded/linked .json.
 */
function skt_lottie_frontend_script() {
	if ( is_admin() ) {
		return;
	}
	if ( ! function_exists( 'has_block' ) || ! has_block( 'skt-blocks/lottie' ) ) {
		return;
	}
	$lib  = SKT_BLOCKS_DIR . 'assets/js/lottie.min.js';
	$init = SKT_BLOCKS_DIR . 'assets/js/skt-lottie.js';
	if ( ! file_exists( $lib ) || ! file_exists( $init ) ) {
		return;
	}
	wp_enqueue_script(
		'skt-lottie-lib',
		SKT_BLOCKS_URL . 'assets/js/lottie.min.js',
		array(),
		filemtime( $lib ),
		true
	);
	wp_enqueue_script(
		'skt-lottie-init',
		SKT_BLOCKS_URL . 'assets/js/skt-lottie.js',
		array( 'skt-lottie-lib' ),
		filemtime( $init ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'skt_lottie_frontend_script' );

/**
 * Front-end: Content Filter block. Loads the filtering script only on pages
 * that contain the block. Pure JS, no dependencies, no external calls.
 */
function skt_content_filter_frontend_script() {
	if ( is_admin() ) {
		return;
	}
	if ( ! function_exists( 'has_block' ) || ! has_block( 'skt-blocks/content-filter' ) ) {
		return;
	}
	$init = SKT_BLOCKS_DIR . 'assets/js/skt-content-filter.js';
	if ( ! file_exists( $init ) ) {
		return;
	}
	wp_enqueue_script(
		'skt-content-filter',
		SKT_BLOCKS_URL . 'assets/js/skt-content-filter.js',
		array(),
		filemtime( $init ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'skt_content_filter_frontend_script' );

/**
 * Front-end: Progress Bar block. Loads the count-up script only on pages that
 * contain the block. Pure JS, no dependencies.
 */
function skt_progress_bar_frontend_script() {
	if ( is_admin() ) {
		return;
	}
	if ( ! function_exists( 'has_block' ) || ! has_block( 'skt-blocks/progress-bar' ) ) {
		return;
	}
	$init = SKT_BLOCKS_DIR . 'assets/js/skt-progress-bar.js';
	if ( ! file_exists( $init ) ) {
		return;
	}
	wp_enqueue_script(
		'skt-progress-bar',
		SKT_BLOCKS_URL . 'assets/js/skt-progress-bar.js',
		array(),
		filemtime( $init ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'skt_progress_bar_frontend_script' );

/**
 * Star Rating — fill-on-scroll animation script (only when the block is present).
 */
function skt_star_rating_frontend_script() {
	if ( is_admin() ) {
		return;
	}
	if ( ! function_exists( 'has_block' ) || ! has_block( 'skt-blocks/star-rating' ) ) {
		return;
	}
	$init = SKT_BLOCKS_DIR . 'assets/js/skt-star-rating.js';
	if ( ! file_exists( $init ) ) {
		return;
	}
	wp_enqueue_script(
		'skt-star-rating',
		SKT_BLOCKS_URL . 'assets/js/skt-star-rating.js',
		array(),
		filemtime( $init ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'skt_star_rating_frontend_script' );

/**
 * Allow Lottie .json animation files in the Media Library.
 *
 * WordPress does not permit .json uploads by default, and even when the mime is
 * registered its "real MIME" check sniffs JSON as text/plain and rejects it.
 * So we (a) register the json mime and (b) correct the ext/type result. Both are
 * limited to users who can already upload files.
 *
 * @param array $mimes Allowed mime types.
 */
function skt_blocks_allow_json_upload( $mimes ) {
	if ( current_user_can( 'upload_files' ) ) {
		$mimes['json'] = 'application/json';
	}
	return $mimes;
}
add_filter( 'upload_mimes', 'skt_blocks_allow_json_upload' );

/**
 * Treat uploaded .json files as JSON for users who can upload.
 *
 * @param array  $data     File type data.
 * @param string $file     Full path to the file.
 * @param string $filename File name.
 */
function skt_blocks_fix_json_filetype( $data, $file, $filename ) {
	// If WordPress already resolved the type, leave it alone.
	if ( ! empty( $data['ext'] ) && ! empty( $data['type'] ) ) {
		return $data;
	}
	$ext = $filename ? strtolower( pathinfo( $filename, PATHINFO_EXTENSION ) ) : '';
	if ( 'json' === $ext && current_user_can( 'upload_files' ) ) {
		$data['ext']  = 'json';
		$data['type'] = 'application/json';
	}
	return $data;
}
add_filter( 'wp_check_filetype_and_ext', 'skt_blocks_fix_json_filetype', 10, 3 );

/**
 * Default attribute values for the Product Grid (used by the AJAX handler to
 * safely normalise the config posted from the browser).
 */
function skt_pg_defaults() {
	return array(
		'uniqueId'          => '',
		'layout'            => 'grid',
		'columns'           => 3,
		'columnsTablet'     => null,
		'columnsMobile'     => null,
		'productsCount'     => 6,
		'itemGap'           => 24,
		'orderBy'           => 'date',
		'order'             => 'DESC',
		'categories'        => array(),
		'tags'              => array(),
		'offset'            => 0,
		'paginationType'    => 'none',
		'loadMoreText'      => 'Load More',
		'showImage'         => true,
		'showTitle'         => true,
		'showPrice'         => true,
		'showRating'        => false,
		'showCategory'      => false,
		'showExcerpt'       => false,
		'excerptLength'     => 15,
		'showSaleBadge'     => false,
		'saleText'          => 'Sale',
		'saleAlign'         => 'left',
		'showAddToCart'     => false,
		'useCustomCartText' => false,
		'cartTextSimple'    => '',
		'cartTextVariable'  => '',
		'cartTextGrouped'   => '',
		'cartTextExternal'  => '',
		'cartTextDefault'   => '',
		'hideOnDesktop'     => false,
		'hideOnTablet'      => false,
		'hideOnMobile'      => false,
		'hideLoggedIn'      => false,
		'hideLoggedOut'     => false,
	);
}

/**
 * Build WP_Query args for the Product Grid from block attributes + a page number.
 *
 * @param array $a     Block attributes.
 * @param int   $paged Page number.
 */
function skt_pg_query_args( $a, $paged = 1 ) {
	// Security: productsCount becomes posts_per_page. Cap it (and the page) so a crafted
	// public AJAX request cannot pull an unbounded slice of the catalog.
	$count       = max( 1, min( 100, (int) $a['productsCount'] ) );
	$paged       = max( 1, min( 5000, (int) $paged ) );
	$base_offset = max( 0, (int) $a['offset'] );
	$order       = ( 'ASC' === strtoupper( $a['order'] ) ) ? 'ASC' : 'DESC';
	$pagination  = isset( $a['paginationType'] ) ? $a['paginationType'] : 'none';

	$args = array(
		'post_type'           => 'product',
		'post_status'         => 'publish',
		'posts_per_page'      => $count,
		'offset'              => $base_offset + ( max( 1, (int) $paged ) - 1 ) * $count,
		'order'               => $order,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => ( 'none' === $pagination ),
	);

	switch ( $a['orderBy'] ) {
		case 'title':
			$args['orderby'] = 'title';
			break;
		case 'price':
			$args['orderby']  = 'meta_value_num';
			$args['meta_key'] = '_price'; // phpcs:ignore WordPress.DB.SlowDBQuery
			break;
		case 'popularity':
			$args['orderby']  = 'meta_value_num';
			$args['meta_key'] = 'total_sales'; // phpcs:ignore WordPress.DB.SlowDBQuery
			break;
		case 'rating':
			$args['orderby']  = 'meta_value_num';
			$args['meta_key'] = '_wc_average_rating'; // phpcs:ignore WordPress.DB.SlowDBQuery
			break;
		case 'menu_order':
			$args['orderby'] = 'menu_order title';
			break;
		case 'rand':
			$args['orderby'] = 'rand';
			break;
		default:
			$args['orderby'] = 'date';
	}

	$tax_query = array();
	$cats      = array_filter( array_map( 'intval', (array) $a['categories'] ) );
	$tags      = array_filter( array_map( 'intval', (array) $a['tags'] ) );
	if ( $cats ) {
		$tax_query[] = array(
			'taxonomy' => 'product_cat',
			'field'    => 'term_id',
			'terms'    => $cats,
		);
	}
	if ( $tags ) {
		$tax_query[] = array(
			'taxonomy' => 'product_tag',
			'field'    => 'term_id',
			'terms'    => $tags,
		);
	}
	if ( count( $tax_query ) > 1 ) {
		$tax_query['relation'] = 'AND';
	}
	if ( $tax_query ) {
		$args['tax_query'] = $tax_query; // phpcs:ignore WordPress.DB.SlowDBQuery
	}

	return $args;
}

/**
 * Render the product cards (one page) for the Product Grid. Returns the
 * `.skt-pg__item` divs only, so it can be used both for the initial render and
 * for the AJAX Load More / pagination requests.
 *
 * @param array $a     Block attributes.
 * @param array $posts Posts to show.
 */
function skt_pg_render_items( $a, $posts ) {
	if ( empty( $posts ) ) {
		return '';
	}
	$sale_align  = ( 'right' === $a['saleAlign'] ) ? 'right' : 'left';
	$prev_global = isset( $GLOBALS['product'] ) ? $GLOBALS['product'] : null;

	ob_start();
	foreach ( $posts as $the_post ) {
		$product = wc_get_product( $the_post->ID );
		if ( ! $product ) {
			continue;
		}
		$GLOBALS['product'] = $product; // for WooCommerce template functions.
		$link               = get_permalink( $product->get_id() );

		echo '<div class="skt-pg__item">';

		if ( ! empty( $a['showImage'] ) ) {
			echo '<a class="skt-pg__image" href="' . esc_url( $link ) . '">';
			echo wp_kses_post( $product->get_image( 'woocommerce_thumbnail' ) );
			if ( ! empty( $a['showSaleBadge'] ) && $product->is_on_sale() ) {
				echo '<span class="skt-pg__sale skt-pg__sale--' . esc_attr( $sale_align ) . '">' . esc_html( $a['saleText'] ) . '</span>';
			}
			echo '</a>';
		}

		echo '<div class="skt-pg__body">';

		if ( ! empty( $a['showCategory'] ) ) {
			$cats_html = wc_get_product_category_list( $product->get_id(), ', ' );
			if ( $cats_html ) {
				echo '<div class="skt-pg__cat">' . wp_kses_post( $cats_html ) . '</div>';
			}
		}
		if ( ! empty( $a['showTitle'] ) ) {
			echo '<h3 class="skt-pg__title"><a href="' . esc_url( $link ) . '">' . esc_html( $product->get_name() ) . '</a></h3>';
		}
		if ( ! empty( $a['showRating'] ) ) {
			echo '<div class="skt-pg__rating">' . wp_kses_post( wc_get_rating_html( $product->get_average_rating() ) ) . '</div>';
		}
		if ( ! empty( $a['showPrice'] ) ) {
			echo '<div class="skt-pg__price">' . wp_kses_post( $product->get_price_html() ) . '</div>';
		}
		if ( ! empty( $a['showExcerpt'] ) ) {
			$short = $product->get_short_description();
			if ( ! $short ) {
				$short = $the_post->post_excerpt ? $the_post->post_excerpt : $the_post->post_content;
			}
			$short = wp_trim_words( wp_strip_all_tags( $short ), max( 1, (int) $a['excerptLength'] ) );
			if ( $short ) {
				echo '<div class="skt-pg__excerpt">' . esc_html( $short ) . '</div>';
			}
		}
		if ( ! empty( $a['showAddToCart'] ) && function_exists( 'woocommerce_template_loop_add_to_cart' ) ) {
			$custom = '';
			if ( ! empty( $a['useCustomCartText'] ) ) {
				switch ( $product->get_type() ) {
					case 'variable':
						$custom = $a['cartTextVariable'];
						break;
					case 'grouped':
						$custom = $a['cartTextGrouped'];
						break;
					case 'external':
						$custom = $a['cartTextExternal'];
						break;
					case 'simple':
						$custom = $a['cartTextSimple'];
						break;
					default:
						$custom = $a['cartTextDefault'];
				}
			}
			$cart_filter = null;
			if ( '' !== $custom ) {
				$cart_text   = $custom;
				$cart_filter = function () use ( $cart_text ) {
					return $cart_text;
				};
				add_filter( 'woocommerce_product_add_to_cart_text', $cart_filter, 99 );
			}
			echo '<div class="skt-pg__cart">';
			woocommerce_template_loop_add_to_cart();
			echo '</div>';
			if ( $cart_filter ) {
				remove_filter( 'woocommerce_product_add_to_cart_text', $cart_filter, 99 );
			}
		}

		echo '</div>'; // .skt-pg__body
		echo '</div>'; // .skt-pg__item
	}
	$GLOBALS['product'] = $prev_global;

	return ob_get_clean();
}

/**
 * Product Grid — dynamic WooCommerce block, server-side render.
 * Shows live products so the grid stays current as products change.
 *
 * @param array $attributes Block attributes.
 */
function skt_product_grid_render( $attributes ) {
	$a = wp_parse_args(
		(array) $attributes,
		array(
			'uniqueId'                => '',
			'layout'                  => 'grid',
			'columns'                 => 3,
			'columnsTablet'           => null,
			'columnsMobile'           => null,
			'productsCount'           => 6,
			'itemGap'                 => 24,
			'itemGapTablet'           => null,
			'itemGapMobile'           => null,
			'orderBy'                 => 'date',
			'order'                   => 'DESC',
			'categories'              => array(),
			'tags'                    => array(),
			'offset'                  => 0,
			'paginationType'          => 'none',
			'loadMoreText'            => 'Load More',
			'showImage'               => true,
			'showTitle'               => true,
			'showPrice'               => true,
			'showRating'              => false,
			'showCategory'            => false,
			'showExcerpt'             => false,
			'excerptLength'           => 15,
			'showSaleBadge'           => false,
			'saleText'                => 'Sale',
			'saleAlign'               => 'left',
			'showAddToCart'           => false,
			'useCustomCartText'       => false,
			'cartTextSimple'          => '',
			'cartTextVariable'        => '',
			'cartTextGrouped'         => '',
			'cartTextExternal'        => '',
			'cartTextDefault'         => '',
			'contentAlign'            => 'left',
			'titleColor'              => '',
			'titleSize'               => null,
			'titleSizeTablet'         => null,
			'titleSizeMobile'         => null,
			'titleWeight'             => '600',
			'priceColor'              => '',
			'priceSize'               => null,
			'priceSizeTablet'         => null,
			'priceSizeMobile'         => null,
			'imageRatio'              => 'auto',
			'imageHoverZoom'          => false,
			'cardBg'                  => '',
			'cardPadding'             => null,
			'cardPaddingTablet'       => null,
			'cardPaddingMobile'       => null,
			'cardBorderWidth'         => 0,
			'cardBorderWidthTablet'   => null,
			'cardBorderWidthMobile'   => null,
			'cardBorderColor'         => '',
			'cardRadius'              => 0,
			'cardRadiusTablet'        => null,
			'cardRadiusMobile'        => null,
			'cardShadow'              => false,
			'cardHoverLift'           => false,
			'blockBg'                 => '',
			'blockPadding'            => null,
			'blockPaddingTablet'      => null,
			'blockPaddingMobile'      => null,
			'blockMarginTop'          => null,
			'blockMarginTopTablet'    => null,
			'blockMarginTopMobile'    => null,
			'blockMarginBottom'       => null,
			'blockMarginBottomTablet' => null,
			'blockMarginBottomMobile' => null,
			'hideOnDesktop'           => false,
			'hideOnTablet'            => false,
			'hideOnMobile'            => false,
			'hideLoggedIn'            => false,
			'hideLoggedOut'           => false,
		)
	);

	// Editor preview requests come through the REST block-renderer; keep the
	// block visible there (don't apply front-end visibility rules).
	$is_editor = defined( 'REST_REQUEST' ) && REST_REQUEST;

	// Logged-in / logged-out visibility (front end only).
	if ( ! $is_editor ) {
		if ( ! empty( $a['hideLoggedIn'] ) && is_user_logged_in() ) {
			return '';
		}
		if ( ! empty( $a['hideLoggedOut'] ) && ! is_user_logged_in() ) {
			return '';
		}
	}

	// WooCommerce is required.
	if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'wc_get_product' ) ) {
		if ( current_user_can( 'edit_posts' ) ) {
			return '<div class="skt-pg__notice">' . esc_html__( 'WooCommerce is required for the Product Grid block.', 'skt-blocks' ) . '</div>';
		}
		return '';
	}

	$count  = max( 1, min( 100, (int) $a['productsCount'] ) ); // Security: cap posts_per_page.
	$layout = ( 'list' === $a['layout'] ) ? 'list' : 'grid';
	$uid    = $a['uniqueId'] ? preg_replace( '/[^a-zA-Z0-9_-]/', '', $a['uniqueId'] ) : 'x';
	$offset = max( 0, (int) $a['offset'] );
	$order  = ( 'ASC' === strtoupper( $a['order'] ) ) ? 'ASC' : 'DESC';

	// Build + run the query (page 1).
	$query     = new WP_Query( skt_pg_query_args( $a, 1 ) );
	$the_posts = $query->posts;

	if ( empty( $the_posts ) ) {
		if ( current_user_can( 'edit_posts' ) ) {
			return '<div class="skt-pg__notice">' . esc_html__( 'No products found.', 'skt-blocks' ) . '</div>';
		}
		return '';
	}

	// Scoped columns + gap CSS (values are integers, so safe to inline).
	$sel = '.skt-pg-' . $uid;
	$gap = (int) $a['itemGap'];
	$css = $sel . ' .skt-pg__items{gap:' . $gap . 'px;}';
	if ( null !== $a['itemGapTablet'] && '' !== $a['itemGapTablet'] ) {
		$css .= '@media (max-width:1024px){' . $sel . ' .skt-pg__items{gap:' . (int) $a['itemGapTablet'] . 'px;}}';
	}
	if ( null !== $a['itemGapMobile'] && '' !== $a['itemGapMobile'] ) {
		$css .= '@media (max-width:767px){' . $sel . ' .skt-pg__items{gap:' . (int) $a['itemGapMobile'] . 'px;}}';
	}
	if ( 'grid' === $layout ) {
		$cd   = max( 1, (int) $a['columns'] );
		$css .= $sel . ' .skt-pg__items{grid-template-columns:repeat(' . $cd . ',1fr);}';
		if ( null !== $a['columnsTablet'] && '' !== $a['columnsTablet'] ) {
			$ct   = max( 1, (int) $a['columnsTablet'] );
			$css .= '@media (max-width:1024px){' . $sel . ' .skt-pg__items{grid-template-columns:repeat(' . $ct . ',1fr);}}';
		}
		if ( null !== $a['columnsMobile'] && '' !== $a['columnsMobile'] ) {
			$cm   = max( 1, (int) $a['columnsMobile'] );
			$css .= '@media (max-width:767px){' . $sel . ' .skt-pg__items{grid-template-columns:repeat(' . $cm . ',1fr);}}';
		}
	}

	// ---- Styling (Step 4) ----
	$body  = $sel . ' .skt-pg__body';
	$title = $sel . ' .skt-pg__title';
	$price = $sel . ' .skt-pg__price';
	$item  = $sel . ' .skt-pg__item';
	$img   = $sel . ' .skt-pg__image img';

	// Content alignment.
	$align = in_array( $a['contentAlign'], array( 'center', 'right', 'left' ), true ) ? $a['contentAlign'] : 'left';
	$css  .= $body . '{text-align:' . $align . ';}';

	// Title color / weight / size (size responsive).
	if ( $a['titleColor'] ) {
		$css .= $title . ' a,' . $title . '{color:' . sanitize_hex_color( $a['titleColor'] ) . ';}';
	}
	if ( $a['titleWeight'] ) {
		$css .= $title . '{font-weight:' . (int) $a['titleWeight'] . ';}';
	}
	if ( null !== $a['titleSize'] && '' !== $a['titleSize'] ) {
		$css .= $title . '{font-size:' . (float) $a['titleSize'] . 'px;}';
	}
	if ( null !== $a['titleSizeTablet'] && '' !== $a['titleSizeTablet'] ) {
		$css .= '@media (max-width:1024px){' . $title . '{font-size:' . (float) $a['titleSizeTablet'] . 'px;}}';
	}
	if ( null !== $a['titleSizeMobile'] && '' !== $a['titleSizeMobile'] ) {
		$css .= '@media (max-width:767px){' . $title . '{font-size:' . (float) $a['titleSizeMobile'] . 'px;}}';
	}

	// Price color / size.
	if ( $a['priceColor'] ) {
		$css .= $price . '{color:' . sanitize_hex_color( $a['priceColor'] ) . ';}';
	}
	if ( null !== $a['priceSize'] && '' !== $a['priceSize'] ) {
		$css .= $price . '{font-size:' . (float) $a['priceSize'] . 'px;}';
	}
	if ( null !== $a['priceSizeTablet'] && '' !== $a['priceSizeTablet'] ) {
		$css .= '@media (max-width:1024px){' . $price . '{font-size:' . (float) $a['priceSizeTablet'] . 'px;}}';
	}
	if ( null !== $a['priceSizeMobile'] && '' !== $a['priceSizeMobile'] ) {
		$css .= '@media (max-width:767px){' . $price . '{font-size:' . (float) $a['priceSizeMobile'] . 'px;}}';
	}

	// Image aspect ratio + hover zoom.
	$ratios = array(
		'square' => '1/1',
		'43'     => '4/3',
		'169'    => '16/9',
		'34'     => '3/4',
	);
	if ( isset( $ratios[ $a['imageRatio'] ] ) ) {
		$css .= $img . '{aspect-ratio:' . $ratios[ $a['imageRatio'] ] . ';object-fit:cover;}';
	}
	if ( ! empty( $a['imageHoverZoom'] ) ) {
		$css .= $sel . ' .skt-pg__image{overflow:hidden;}';
		$css .= $img . '{transition:transform .45s ease;}';
		$css .= $item . ':hover .skt-pg__image img{transform:scale(1.06);}';
	}

	// Card: background, padding (responsive), border, radius, shadow, hover lift.
	$cardcss = '';
	if ( $a['cardBg'] ) {
		$cardcss .= 'background:' . sanitize_hex_color( $a['cardBg'] ) . ';';
	}
	$bw = (int) $a['cardBorderWidth'];
	if ( $bw > 0 ) {
		$bc       = $a['cardBorderColor'] ? sanitize_hex_color( $a['cardBorderColor'] ) : '#e5e7eb';
		$cardcss .= 'border:' . $bw . 'px solid ' . $bc . ';';
	}
	$crad = (int) $a['cardRadius'];
	if ( $crad > 0 ) {
		$cardcss .= 'border-radius:' . $crad . 'px;overflow:hidden;';
	}
	if ( ! empty( $a['cardShadow'] ) ) {
		$cardcss .= 'box-shadow:0 2px 12px rgba(0,0,0,.08);';
	}
	if ( null !== $a['cardPadding'] && '' !== $a['cardPadding'] ) {
		$cardcss .= 'padding:' . (int) $a['cardPadding'] . 'px;';
	}
	if ( '' !== $cardcss ) {
		$css .= $item . '{' . $cardcss . '}';
	}
	if ( null !== $a['cardPaddingTablet'] && '' !== $a['cardPaddingTablet'] ) {
		$css .= '@media (max-width:1024px){' . $item . '{padding:' . (int) $a['cardPaddingTablet'] . 'px;}}';
	}
	if ( null !== $a['cardPaddingMobile'] && '' !== $a['cardPaddingMobile'] ) {
		$css .= '@media (max-width:767px){' . $item . '{padding:' . (int) $a['cardPaddingMobile'] . 'px;}}';
	}
	// Card border width + radius (responsive).
	foreach ( array(
		'Tablet' => '1024',
		'Mobile' => '767',
	) as $csfx => $cbp ) {
		$cr = '';
		if ( null !== $a[ 'cardBorderWidth' . $csfx ] && '' !== $a[ 'cardBorderWidth' . $csfx ] ) {
			$cbw = (int) $a[ 'cardBorderWidth' . $csfx ];
			if ( $cbw > 0 ) {
				$cbc = $a['cardBorderColor'] ? sanitize_hex_color( $a['cardBorderColor'] ) : '#e5e7eb';
				$cr .= 'border:' . $cbw . 'px solid ' . $cbc . ';';
			} else {
				$cr .= 'border:none;';
			}
		}
		if ( null !== $a[ 'cardRadius' . $csfx ] && '' !== $a[ 'cardRadius' . $csfx ] ) {
			$cr .= 'border-radius:' . (int) $a[ 'cardRadius' . $csfx ] . 'px;overflow:hidden;';
		}
		if ( '' !== $cr ) {
			$css .= '@media (max-width:' . $cbp . 'px){' . $item . '{' . $cr . '}}';
		}
	}
	if ( ! empty( $a['cardHoverLift'] ) ) {
		$css .= $item . '{transition:transform .3s ease,box-shadow .3s ease;}';
		$css .= $item . ':hover{transform:translateY(-5px);box-shadow:0 8px 24px rgba(0,0,0,.12);}';
	}

	// ---- Advanced: block background, padding, margin (responsive) ----
	$wrap = '';
	if ( $a['blockBg'] ) {
		$wrap .= 'background:' . sanitize_hex_color( $a['blockBg'] ) . ';';
	}
	if ( null !== $a['blockPadding'] && '' !== $a['blockPadding'] ) {
		$wrap .= 'padding:' . (int) $a['blockPadding'] . 'px;';
	}
	if ( null !== $a['blockMarginTop'] && '' !== $a['blockMarginTop'] ) {
		$wrap .= 'margin-top:' . (int) $a['blockMarginTop'] . 'px;';
	}
	if ( null !== $a['blockMarginBottom'] && '' !== $a['blockMarginBottom'] ) {
		$wrap .= 'margin-bottom:' . (int) $a['blockMarginBottom'] . 'px;';
	}
	if ( '' !== $wrap ) {
		$css .= $sel . '{' . $wrap . '}';
	}
	// Tablet.
	$wt = '';
	if ( null !== $a['blockPaddingTablet'] && '' !== $a['blockPaddingTablet'] ) {
		$wt .= 'padding:' . (int) $a['blockPaddingTablet'] . 'px;';
	}
	if ( null !== $a['blockMarginTopTablet'] && '' !== $a['blockMarginTopTablet'] ) {
		$wt .= 'margin-top:' . (int) $a['blockMarginTopTablet'] . 'px;';
	}
	if ( null !== $a['blockMarginBottomTablet'] && '' !== $a['blockMarginBottomTablet'] ) {
		$wt .= 'margin-bottom:' . (int) $a['blockMarginBottomTablet'] . 'px;';
	}
	if ( '' !== $wt ) {
		$css .= '@media (max-width:1024px){' . $sel . '{' . $wt . '}}';
	}
	// Mobile.
	$wm = '';
	if ( null !== $a['blockPaddingMobile'] && '' !== $a['blockPaddingMobile'] ) {
		$wm .= 'padding:' . (int) $a['blockPaddingMobile'] . 'px;';
	}
	if ( null !== $a['blockMarginTopMobile'] && '' !== $a['blockMarginTopMobile'] ) {
		$wm .= 'margin-top:' . (int) $a['blockMarginTopMobile'] . 'px;';
	}
	if ( null !== $a['blockMarginBottomMobile'] && '' !== $a['blockMarginBottomMobile'] ) {
		$wm .= 'margin-bottom:' . (int) $a['blockMarginBottomMobile'] . 'px;';
	}
	if ( '' !== $wm ) {
		$css .= '@media (max-width:767px){' . $sel . '{' . $wm . '}}';
	}

	// ---- Device visibility (front end only; editor keeps it visible) ----
	$hide_classes = '';
	if ( ! $is_editor ) {
		if ( ! empty( $a['hideOnDesktop'] ) ) {
			$hide_classes .= ' skt-pg-hide-desktop';
			$css          .= '@media (min-width:1025px){' . $sel . '.skt-pg-hide-desktop{display:none!important;}}';
		}
		if ( ! empty( $a['hideOnTablet'] ) ) {
			$hide_classes .= ' skt-pg-hide-tablet';
			$css          .= '@media (min-width:768px) and (max-width:1024px){' . $sel . '.skt-pg-hide-tablet{display:none!important;}}';
		}
		if ( ! empty( $a['hideOnMobile'] ) ) {
			$hide_classes .= ' skt-pg-hide-mobile';
			$css          .= '@media (max-width:767px){' . $sel . '.skt-pg-hide-mobile{display:none!important;}}';
		}
	}

	$classes = 'skt-pg skt-pg-' . $uid . ' skt-pg--' . $layout . $hide_classes;

	// Pagination type + total pages.
	$pagination = in_array( $a['paginationType'], array( 'loadmore', 'numbers' ), true ) ? $a['paginationType'] : 'none';
	$max_pages  = 1;
	if ( 'none' !== $pagination ) {
		$total     = max( 0, (int) $query->found_posts - $offset );
		$max_pages = $count > 0 ? (int) ceil( $total / $count ) : 1;
	}
	$config = wp_json_encode( $a );

	ob_start();
	echo '<div class="' . esc_attr( $classes ) . '">';
	echo '<style>' . $css . '</style>'; // phpcs:ignore WordPress.Security.EscapeOutput -- scoped selector + integer values only.
	echo '<div class="skt-pg__items">';
	echo skt_pg_render_items( $a, $the_posts ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside helper.
	echo '</div>';

	if ( 'loadmore' === $pagination && $max_pages > 1 ) {
		echo '<div class="skt-pg__nav">';
		echo '<button type="button" class="skt-pg__loadmore" data-page="1" data-max="' . esc_attr( $max_pages ) . '" data-config="' . esc_attr( $config ) . '">' . esc_html( $a['loadMoreText'] ) . '</button>';
		echo '</div>';
	} elseif ( 'numbers' === $pagination && $max_pages > 1 ) {
		echo '<div class="skt-pg__pages" data-max="' . esc_attr( $max_pages ) . '" data-config="' . esc_attr( $config ) . '">';
		for ( $p = 1; $p <= $max_pages; $p++ ) {
			$cls = ( 1 === $p ) ? ' is-active' : '';
			echo '<button type="button" class="skt-pg__page' . esc_attr( $cls ) . '" data-page="' . esc_attr( $p ) . '">' . esc_html( $p ) . '</button>';
		}
		echo '</div>';
	}

	echo '</div>';
	return ob_get_clean();
}

/**
 * AJAX: return the next page of Product Grid items (Load More / numbered pages).
 * Works for logged-in and logged-out visitors.
 */
function skt_pg_ajax() {
	check_ajax_referer( 'skt_pg', 'nonce' );
	if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'wc_get_product' ) ) {
		wp_send_json_error();
	}
	$raw    = isset( $_POST['config'] ) ? json_decode( wp_unslash( $_POST['config'] ), true ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$config = is_array( $raw ) ? $raw : array();
	$paged  = isset( $_POST['page'] ) ? max( 1, (int) $_POST['page'] ) : 1;
	$a      = wp_parse_args( $config, skt_pg_defaults() );
	$query  = new WP_Query( skt_pg_query_args( $a, $paged ) );
	wp_send_json_success(
		array(
			'html' => skt_pg_render_items( $a, $query->posts ),
			'page' => $paged,
		)
	);
}
add_action( 'wp_ajax_skt_pg_load', 'skt_pg_ajax' );
add_action( 'wp_ajax_nopriv_skt_pg_load', 'skt_pg_ajax' );

/**
 * Enqueue the Product Grid Load More / pagination script (only when the block
 * is present) and pass it the AJAX url + nonce.
 */
function skt_product_grid_frontend_script() {
	if ( is_admin() ) {
		return;
	}
	if ( ! function_exists( 'has_block' ) || ! has_block( 'skt-blocks/product-grid' ) ) {
		return;
	}
	$init = SKT_BLOCKS_DIR . 'assets/js/skt-product-grid.js';
	if ( ! file_exists( $init ) ) {
		return;
	}
	wp_enqueue_script( 'skt-product-grid', SKT_BLOCKS_URL . 'assets/js/skt-product-grid.js', array(), filemtime( $init ), true );
	wp_localize_script(
		'skt-product-grid',
		'sktPG',
		array(
			'ajaxurl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'skt_pg' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'skt_product_grid_frontend_script' );

/**
 * Register the dynamic Product Grid block on the server (editor UI is in the JS
 * bundle). Attaching the render callback + attributes here makes it dynamic.
 */
function skt_register_product_grid_block() {
	if ( ! function_exists( 'register_block_type' ) ) {
		return;
	}
	register_block_type(
		'skt-blocks/product-grid',
		array(
			'api_version'     => 3,
			'attributes'      => array(
				'uniqueId'                => array(
					'type'    => 'string',
					'default' => '',
				),
				'layout'                  => array(
					'type'    => 'string',
					'default' => 'grid',
				),
				'columns'                 => array(
					'type'    => 'number',
					'default' => 3,
				),
				'columnsTablet'           => array( 'type' => 'number' ),
				'columnsMobile'           => array( 'type' => 'number' ),
				'productsCount'           => array(
					'type'    => 'number',
					'default' => 6,
				),
				'itemGap'                 => array(
					'type'    => 'number',
					'default' => 24,
				),
				'itemGapTablet'           => array( 'type' => 'number' ),
				'itemGapMobile'           => array( 'type' => 'number' ),
				'orderBy'                 => array(
					'type'    => 'string',
					'default' => 'date',
				),
				'order'                   => array(
					'type'    => 'string',
					'default' => 'DESC',
				),
				'categories'              => array(
					'type'    => 'array',
					'default' => array(),
					'items'   => array( 'type' => 'number' ),
				),
				'tags'                    => array(
					'type'    => 'array',
					'default' => array(),
					'items'   => array( 'type' => 'number' ),
				),
				'offset'                  => array(
					'type'    => 'number',
					'default' => 0,
				),
				'paginationType'          => array(
					'type'    => 'string',
					'default' => 'none',
				),
				'loadMoreText'            => array(
					'type'    => 'string',
					'default' => 'Load More',
				),
				'showImage'               => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'showTitle'               => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'showPrice'               => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'showRating'              => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'showCategory'            => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'showExcerpt'             => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'excerptLength'           => array(
					'type'    => 'number',
					'default' => 15,
				),
				'showSaleBadge'           => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'saleText'                => array(
					'type'    => 'string',
					'default' => 'Sale',
				),
				'saleAlign'               => array(
					'type'    => 'string',
					'default' => 'left',
				),
				'showAddToCart'           => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'useCustomCartText'       => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'cartTextSimple'          => array(
					'type'    => 'string',
					'default' => '',
				),
				'cartTextVariable'        => array(
					'type'    => 'string',
					'default' => '',
				),
				'cartTextGrouped'         => array(
					'type'    => 'string',
					'default' => '',
				),
				'cartTextExternal'        => array(
					'type'    => 'string',
					'default' => '',
				),
				'cartTextDefault'         => array(
					'type'    => 'string',
					'default' => '',
				),
				'contentAlign'            => array(
					'type'    => 'string',
					'default' => 'left',
				),
				'titleColor'              => array( 'type' => 'string' ),
				'titleSize'               => array( 'type' => 'number' ),
				'titleSizeTablet'         => array( 'type' => 'number' ),
				'titleSizeMobile'         => array( 'type' => 'number' ),
				'titleWeight'             => array(
					'type'    => 'string',
					'default' => '600',
				),
				'priceColor'              => array( 'type' => 'string' ),
				'priceSize'               => array( 'type' => 'number' ),
				'priceSizeTablet'         => array( 'type' => 'number' ),
				'priceSizeMobile'         => array( 'type' => 'number' ),
				'imageRatio'              => array(
					'type'    => 'string',
					'default' => 'auto',
				),
				'imageHoverZoom'          => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'cardBg'                  => array( 'type' => 'string' ),
				'cardPadding'             => array( 'type' => 'number' ),
				'cardPaddingTablet'       => array( 'type' => 'number' ),
				'cardPaddingMobile'       => array( 'type' => 'number' ),
				'cardBorderWidth'         => array(
					'type'    => 'number',
					'default' => 0,
				),
				'cardBorderWidthTablet'   => array( 'type' => 'number' ),
				'cardBorderWidthMobile'   => array( 'type' => 'number' ),
				'cardBorderColor'         => array( 'type' => 'string' ),
				'cardRadius'              => array(
					'type'    => 'number',
					'default' => 0,
				),
				'cardRadiusTablet'        => array( 'type' => 'number' ),
				'cardRadiusMobile'        => array( 'type' => 'number' ),
				'cardShadow'              => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'cardHoverLift'           => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'blockBg'                 => array( 'type' => 'string' ),
				'blockPadding'            => array( 'type' => 'number' ),
				'blockPaddingTablet'      => array( 'type' => 'number' ),
				'blockPaddingMobile'      => array( 'type' => 'number' ),
				'blockMarginTop'          => array( 'type' => 'number' ),
				'blockMarginTopTablet'    => array( 'type' => 'number' ),
				'blockMarginTopMobile'    => array( 'type' => 'number' ),
				'blockMarginBottom'       => array( 'type' => 'number' ),
				'blockMarginBottomTablet' => array( 'type' => 'number' ),
				'blockMarginBottomMobile' => array( 'type' => 'number' ),
				'hideOnDesktop'           => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'hideOnTablet'            => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'hideOnMobile'            => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'hideLoggedIn'            => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'hideLoggedOut'           => array(
					'type'    => 'boolean',
					'default' => false,
				),
			),
			'render_callback' => 'skt_product_grid_render',
		)
	);
}
add_action( 'init', 'skt_register_product_grid_block' );

/**
 * Woo Product Details — dynamic single-product block, server-side render.
 * Uses the current product (single product page) or a selected product.
 *
 * @param array $attributes Block attributes.
 */
function skt_product_details_render( $attributes ) {
	$a = wp_parse_args(
		(array) $attributes,
		array(
			'uniqueId'                => '',
			'source'                  => 'current',
			'productId'               => 0,
			'showImage'               => true,
			'imageSize'               => 'woocommerce_single',
			'showGallery'             => false,
			'galleryColumns'          => 4,
			'showTitle'               => true,
			'showPrice'               => true,
			'showRating'              => true,
			'showShortDesc'           => true,
			'showStock'               => false,
			'showAddToCart'           => true,
			'showSku'                 => false,
			'showCategories'          => false,
			'showTags'                => false,
			'showTabs'                => true,
			'tabDescription'          => true,
			'tabAdditional'           => true,
			'tabReviews'              => true,
			'mediaLayout'             => 'left',
			'stackOnMobile'           => true,
			'imageWidth'              => 45,
			'imageWidthTablet'        => null,
			'imageWidthMobile'        => null,
			'columnGap'               => 32,
			'columnGapTablet'         => null,
			'columnGapMobile'         => null,
			'contentAlign'            => 'left',
			'titleColor'              => '',
			'titleSize'               => null,
			'titleSizeTablet'         => null,
			'titleSizeMobile'         => null,
			'priceColor'              => '',
			'priceSize'               => null,
			'priceSizeTablet'         => null,
			'priceSizeMobile'         => null,
			'blockBg'                 => '',
			'blockPadding'            => null,
			'blockPaddingTablet'      => null,
			'blockPaddingMobile'      => null,
			'blockMarginTop'          => null,
			'blockMarginTopTablet'    => null,
			'blockMarginTopMobile'    => null,
			'blockMarginBottom'       => null,
			'blockMarginBottomTablet' => null,
			'blockMarginBottomMobile' => null,
			'hideOnDesktop'           => false,
			'hideOnTablet'            => false,
			'hideOnMobile'            => false,
			'hideLoggedIn'            => false,
			'hideLoggedOut'           => false,
		)
	);

	if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'wc_get_product' ) ) {
		if ( current_user_can( 'edit_posts' ) ) {
			return '<div class="skt-pd__notice">' . esc_html__( 'WooCommerce is required for the Product Details block.', 'skt-blocks' ) . '</div>';
		}
		return '';
	}

	$is_editor = defined( 'REST_REQUEST' ) && REST_REQUEST;

	// Logged-in / logged-out visibility (front end only; editor keeps it visible).
	if ( ! $is_editor ) {
		if ( ! empty( $a['hideLoggedIn'] ) && is_user_logged_in() ) {
			return '';
		}
		if ( ! empty( $a['hideLoggedOut'] ) && ! is_user_logged_in() ) {
			return '';
		}
	}

	// Resolve which product to show.
	$pid = 0;
	if ( 'select' === $a['source'] ) {
		$pid = (int) $a['productId'];
		// Security: a low-privileged user (or the public front end) must not be able to
		// read an arbitrary product by ID. Only render a product that is published, or
		// one the current user is allowed to edit; otherwise refuse to expose its data.
		if ( $pid && 'publish' !== get_post_status( $pid ) && ! current_user_can( 'edit_post', $pid ) ) {
			$pid = 0;
		}
		// A published variation can belong to an unpublished product, so check the parent too.
		if ( $pid && 'product_variation' === get_post_type( $pid ) ) {
			$parent_id = wp_get_post_parent_id( $pid );
			if ( 'publish' !== get_post_status( $parent_id ) && ! current_user_can( 'edit_post', $parent_id ) ) {
				$pid = 0;
			}
		}
	} else {
		$pid = (int) get_the_ID();
		if ( 'product' !== get_post_type( $pid ) ) {
			$pid = 0;
			// In the editor, preview with the latest product so the block isn't empty.
			if ( $is_editor && function_exists( 'wc_get_products' ) ) {
				$latest = wc_get_products(
					array(
						'status'  => 'publish',
						'limit'   => 1,
						'orderby' => 'date',
						'order'   => 'DESC',
					)
				);
				if ( ! empty( $latest ) ) {
					$pid = $latest[0]->get_id();
				}
			}
		}
	}

	$product = $pid ? wc_get_product( $pid ) : false;
	if ( ! $product ) {
		if ( current_user_can( 'edit_posts' ) ) {
			$msg = ( 'current' === $a['source'] )
				? esc_html__( 'Shows the current product — place this on a single product page, or set Source to "Select a product".', 'skt-blocks' )
				: esc_html__( 'Please choose a product in the block settings.', 'skt-blocks' );
			return '<div class="skt-pd__notice">' . $msg . '</div>';
		}
		return '';
	}

	$uid                = $a['uniqueId'] ? preg_replace( '/[^a-zA-Z0-9_-]/', '', $a['uniqueId'] ) : 'x';
	$prev_global        = isset( $GLOBALS['product'] ) ? $GLOBALS['product'] : null;
	$GLOBALS['product'] = $product;

	// ---- Styling (Step 5): scoped <style> with media queries ----
	$sel       = '.skt-pd-' . $uid;
	$top_sel   = $sel . ' .skt-pd__top';
	$img_sel   = $sel . ' .skt-pd__image';
	$sum_sel   = $sel . ' .skt-pd__summary';
	$title_sel = $sel . ' .skt-pd__title';
	$price_sel = $sel . ' .skt-pd__price';
	$layout    = in_array( $a['mediaLayout'], array( 'left', 'right', 'stacked' ), true ) ? $a['mediaLayout'] : 'left';
	$css       = '';

	if ( 'stacked' === $layout ) {
		$gap  = ( null !== $a['columnGap'] && '' !== $a['columnGap'] ) ? (int) $a['columnGap'] : 32;
		$css .= $top_sel . '{display:flex;flex-direction:column;gap:' . $gap . 'px;}';
		if ( null !== $a['columnGapTablet'] && '' !== $a['columnGapTablet'] ) {
			$css .= '@media (max-width:1024px){' . $top_sel . '{gap:' . (int) $a['columnGapTablet'] . 'px;}}';
		}
		if ( null !== $a['columnGapMobile'] && '' !== $a['columnGapMobile'] ) {
			$css .= '@media (max-width:767px){' . $top_sel . '{gap:' . (int) $a['columnGapMobile'] . 'px;}}';
		}
	} else {
		$dir  = ( 'right' === $layout ) ? 'row-reverse' : 'row';
		$gap  = ( null !== $a['columnGap'] && '' !== $a['columnGap'] ) ? (int) $a['columnGap'] : 32;
		$iw   = ( null !== $a['imageWidth'] && '' !== $a['imageWidth'] ) ? (float) $a['imageWidth'] : 45;
		$css .= $top_sel . '{display:flex;flex-direction:' . $dir . ';align-items:flex-start;gap:' . $gap . 'px;}';
		$css .= $img_sel . '{flex:0 0 ' . $iw . '%;max-width:' . $iw . '%;}';
		$css .= $sum_sel . '{flex:1 1 auto;min-width:0;}';

		$tcss = '';
		if ( null !== $a['columnGapTablet'] && '' !== $a['columnGapTablet'] ) {
			$tcss .= $top_sel . '{gap:' . (int) $a['columnGapTablet'] . 'px;}';
		}
		if ( null !== $a['imageWidthTablet'] && '' !== $a['imageWidthTablet'] ) {
			$tcss .= $img_sel . '{flex:0 0 ' . (float) $a['imageWidthTablet'] . '%;max-width:' . (float) $a['imageWidthTablet'] . '%;}';
		}
		if ( '' !== $tcss ) {
			$css .= '@media (max-width:1024px){' . $tcss . '}';
		}

		if ( ! empty( $a['stackOnMobile'] ) ) {
			$css .= '@media (max-width:767px){' . $top_sel . '{flex-direction:column;}' . $img_sel . '{flex:1 1 auto;max-width:100%;}}';
		} else {
			$mcss = '';
			if ( null !== $a['columnGapMobile'] && '' !== $a['columnGapMobile'] ) {
				$mcss .= $top_sel . '{gap:' . (int) $a['columnGapMobile'] . 'px;}';
			}
			if ( null !== $a['imageWidthMobile'] && '' !== $a['imageWidthMobile'] ) {
				$mcss .= $img_sel . '{flex:0 0 ' . (float) $a['imageWidthMobile'] . '%;max-width:' . (float) $a['imageWidthMobile'] . '%;}';
			}
			if ( '' !== $mcss ) {
				$css .= '@media (max-width:767px){' . $mcss . '}';
			}
		}
	}

	$align = in_array( $a['contentAlign'], array( 'left', 'center', 'right' ), true ) ? $a['contentAlign'] : 'left';
	$css  .= $sum_sel . '{text-align:' . $align . ';}';

	if ( $a['titleColor'] && sanitize_hex_color( $a['titleColor'] ) ) {
		$css .= $title_sel . '{color:' . sanitize_hex_color( $a['titleColor'] ) . ';}';
	}
	if ( null !== $a['titleSize'] && '' !== $a['titleSize'] ) {
		$css .= $title_sel . '{font-size:' . (float) $a['titleSize'] . 'px;}';
	}
	if ( null !== $a['titleSizeTablet'] && '' !== $a['titleSizeTablet'] ) {
		$css .= '@media (max-width:1024px){' . $title_sel . '{font-size:' . (float) $a['titleSizeTablet'] . 'px;}}';
	}
	if ( null !== $a['titleSizeMobile'] && '' !== $a['titleSizeMobile'] ) {
		$css .= '@media (max-width:767px){' . $title_sel . '{font-size:' . (float) $a['titleSizeMobile'] . 'px;}}';
	}

	if ( $a['priceColor'] && sanitize_hex_color( $a['priceColor'] ) ) {
		$css .= $price_sel . '{color:' . sanitize_hex_color( $a['priceColor'] ) . ';}';
	}
	if ( null !== $a['priceSize'] && '' !== $a['priceSize'] ) {
		$css .= $price_sel . '{font-size:' . (float) $a['priceSize'] . 'px;}';
	}
	if ( null !== $a['priceSizeTablet'] && '' !== $a['priceSizeTablet'] ) {
		$css .= '@media (max-width:1024px){' . $price_sel . '{font-size:' . (float) $a['priceSizeTablet'] . 'px;}}';
	}
	if ( null !== $a['priceSizeMobile'] && '' !== $a['priceSizeMobile'] ) {
		$css .= '@media (max-width:767px){' . $price_sel . '{font-size:' . (float) $a['priceSizeMobile'] . 'px;}}';
	}

	// ---- Background: block background, padding, margin (responsive) ----
	$wrap = '';
	if ( $a['blockBg'] && sanitize_hex_color( $a['blockBg'] ) ) {
		$wrap .= 'background:' . sanitize_hex_color( $a['blockBg'] ) . ';';
	}
	if ( null !== $a['blockPadding'] && '' !== $a['blockPadding'] ) {
		$wrap .= 'padding:' . (int) $a['blockPadding'] . 'px;';
	}
	if ( null !== $a['blockMarginTop'] && '' !== $a['blockMarginTop'] ) {
		$wrap .= 'margin-top:' . (int) $a['blockMarginTop'] . 'px;';
	}
	if ( null !== $a['blockMarginBottom'] && '' !== $a['blockMarginBottom'] ) {
		$wrap .= 'margin-bottom:' . (int) $a['blockMarginBottom'] . 'px;';
	}
	if ( '' !== $wrap ) {
		$css .= $sel . '{' . $wrap . '}';
	}
	// Tablet.
	$wt = '';
	if ( null !== $a['blockPaddingTablet'] && '' !== $a['blockPaddingTablet'] ) {
		$wt .= 'padding:' . (int) $a['blockPaddingTablet'] . 'px;';
	}
	if ( null !== $a['blockMarginTopTablet'] && '' !== $a['blockMarginTopTablet'] ) {
		$wt .= 'margin-top:' . (int) $a['blockMarginTopTablet'] . 'px;';
	}
	if ( null !== $a['blockMarginBottomTablet'] && '' !== $a['blockMarginBottomTablet'] ) {
		$wt .= 'margin-bottom:' . (int) $a['blockMarginBottomTablet'] . 'px;';
	}
	if ( '' !== $wt ) {
		$css .= '@media (max-width:1024px){' . $sel . '{' . $wt . '}}';
	}
	// Mobile.
	$wm = '';
	if ( null !== $a['blockPaddingMobile'] && '' !== $a['blockPaddingMobile'] ) {
		$wm .= 'padding:' . (int) $a['blockPaddingMobile'] . 'px;';
	}
	if ( null !== $a['blockMarginTopMobile'] && '' !== $a['blockMarginTopMobile'] ) {
		$wm .= 'margin-top:' . (int) $a['blockMarginTopMobile'] . 'px;';
	}
	if ( null !== $a['blockMarginBottomMobile'] && '' !== $a['blockMarginBottomMobile'] ) {
		$wm .= 'margin-bottom:' . (int) $a['blockMarginBottomMobile'] . 'px;';
	}
	if ( '' !== $wm ) {
		$css .= '@media (max-width:767px){' . $sel . '{' . $wm . '}}';
	}

	// ---- Device visibility (front end only; editor keeps the block visible) ----
	$hide_classes = '';
	if ( ! $is_editor ) {
		if ( ! empty( $a['hideOnDesktop'] ) ) {
			$hide_classes .= ' skt-pd-hide-desktop';
			$css          .= '@media (min-width:1025px){' . $sel . '.skt-pd-hide-desktop{display:none!important;}}';
		}
		if ( ! empty( $a['hideOnTablet'] ) ) {
			$hide_classes .= ' skt-pd-hide-tablet';
			$css          .= '@media (min-width:768px) and (max-width:1024px){' . $sel . '.skt-pd-hide-tablet{display:none!important;}}';
		}
		if ( ! empty( $a['hideOnMobile'] ) ) {
			$hide_classes .= ' skt-pd-hide-mobile';
			$css          .= '@media (max-width:767px){' . $sel . '.skt-pd-hide-mobile{display:none!important;}}';
		}
	}

	ob_start();
	echo '<div class="skt-pd skt-pd-' . esc_attr( $uid ) . esc_attr( $hide_classes ) . '">';
	echo '<style>' . $css . '</style>'; // phpcs:ignore WordPress.Security.EscapeOutput -- scoped selector + numeric/sanitized values only.
	echo '<div class="skt-pd__top">';
	if ( ! empty( $a['showImage'] ) ) {
		$allowed_sizes = array( 'woocommerce_single', 'woocommerce_thumbnail', 'medium', 'large', 'full' );
		$img_size      = in_array( $a['imageSize'], $allowed_sizes, true ) ? $a['imageSize'] : 'woocommerce_single';

		echo '<div class="skt-pd__image">';
		echo '<div class="skt-pd__mainimg">' . wp_kses_post( $product->get_image( $img_size ) ) . '</div>';

		if ( ! empty( $a['showGallery'] ) && function_exists( 'wp_get_attachment_image' ) ) {
			$gallery_ids = (array) $product->get_gallery_image_ids();
			$main_id     = $product->get_image_id();
			$thumb_ids   = array();
			if ( $main_id ) {
				$thumb_ids[] = $main_id;
			}
			foreach ( $gallery_ids as $gid ) {
				$thumb_ids[] = $gid;
			}
			$thumb_ids = array_values( array_unique( array_filter( array_map( 'intval', $thumb_ids ) ) ) );

			if ( count( $thumb_ids ) > 1 ) {
				$cols = (int) $a['galleryColumns'];
				if ( $cols < 2 ) {
					$cols = 4;
				}
				if ( $cols > 6 ) {
					$cols = 6;
				}
				echo '<div class="skt-pd__gallery" style="--skt-pd-cols:' . esc_attr( $cols ) . '">';
				$gi = 0;
				foreach ( $thumb_ids as $tid ) {
					$thumb_html = wp_get_attachment_image( $tid, 'woocommerce_gallery_thumbnail' );
					if ( ! $thumb_html ) {
						continue;
					}
					$full   = wp_get_attachment_image_url( $tid, $img_size );
					$srcset = wp_get_attachment_image_srcset( $tid, $img_size );
					printf(
						'<button type="button" class="skt-pd__thumb%1$s" data-full="%2$s" data-srcset="%3$s">%4$s</button>',
						( 0 === $gi ? ' is-active' : '' ), // phpcs:ignore WordPress.Security.EscapeOutput -- literal.
						esc_url( $full ),
						esc_attr( $srcset ? $srcset : '' ),
						wp_kses_post( $thumb_html )
					);
					++$gi;
				}
				echo '</div>';
			}
		}
		echo '</div>'; // .skt-pd__image
	}
	echo '<div class="skt-pd__summary">';
	if ( ! empty( $a['showTitle'] ) ) {
		echo '<h2 class="skt-pd__title">' . esc_html( $product->get_name() ) . '</h2>';
	}
	if ( ! empty( $a['showRating'] ) ) {
		$rating_html = wc_get_rating_html( $product->get_average_rating() );
		$review_cnt  = (int) $product->get_review_count();
		if ( $rating_html || $review_cnt ) {
			echo '<div class="skt-pd__rating">' . wp_kses_post( $rating_html );
			if ( $review_cnt ) {
				echo '<span class="skt-pd__reviews">(' . esc_html( $review_cnt ) . ')</span>';
			}
			echo '</div>';
		}
	}
	if ( ! empty( $a['showPrice'] ) ) {
		echo '<div class="skt-pd__price">' . wp_kses_post( $product->get_price_html() ) . '</div>';
	}
	if ( ! empty( $a['showShortDesc'] ) ) {
		$short = $product->get_short_description();
		if ( $short ) {
			echo '<div class="skt-pd__short">' . wp_kses_post( apply_filters( 'woocommerce_short_description', $short ) ) . '</div>';
		}
	}
	if ( ! empty( $a['showStock'] ) ) {
		$avail = $product->get_availability();
		$atext = isset( $avail['availability'] ) ? $avail['availability'] : '';
		if ( '' === $atext ) {
			$atext = $product->is_in_stock() ? esc_html__( 'In stock', 'skt-blocks' ) : esc_html__( 'Out of stock', 'skt-blocks' );
		}
		$aclass = $product->is_in_stock() ? 'in-stock' : 'out-of-stock';
		echo '<div class="skt-pd__stock skt-pd__stock--' . esc_attr( $aclass ) . '">' . esc_html( $atext ) . '</div>';
	}
	if ( ! empty( $a['showAddToCart'] ) && function_exists( 'woocommerce_template_single_add_to_cart' ) ) {
		echo '<div class="skt-pd__cart">';
		woocommerce_template_single_add_to_cart();
		echo '</div>';
	}

	// Meta: SKU, categories, tags.
	$meta = '';
	if ( ! empty( $a['showSku'] ) ) {
		$sku = $product->get_sku();
		if ( $sku ) {
			$meta .= '<span class="skt-pd__sku">' . esc_html__( 'SKU:', 'skt-blocks' ) . ' ' . esc_html( $sku ) . '</span>';
		}
	}
	if ( ! empty( $a['showCategories'] ) ) {
		$c = wc_get_product_category_list( $product->get_id(), ', ' );
		if ( $c ) {
			$meta .= '<span class="skt-pd__cats">' . esc_html__( 'Categories:', 'skt-blocks' ) . ' ' . wp_kses_post( $c ) . '</span>';
		}
	}
	if ( ! empty( $a['showTags'] ) ) {
		$t = wc_get_product_tag_list( $product->get_id(), ', ' );
		if ( $t ) {
			$meta .= '<span class="skt-pd__tags">' . esc_html__( 'Tags:', 'skt-blocks' ) . ' ' . wp_kses_post( $t ) . '</span>';
		}
	}
	if ( '' !== $meta ) {
		echo '<div class="skt-pd__meta">' . $meta . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- parts escaped above.
	}
	echo '</div>'; // .skt-pd__summary
	echo '</div>'; // .skt-pd__top

	// Product Tabs (Description / Additional information / Reviews).
	if ( ! empty( $a['showTabs'] ) ) {
		$tabs = apply_filters( 'woocommerce_product_tabs', array() );
		if ( empty( $a['tabDescription'] ) ) {
			unset( $tabs['description'] );
		}
		if ( empty( $a['tabAdditional'] ) ) {
			unset( $tabs['additional_information'] );
		}
		if ( empty( $a['tabReviews'] ) ) {
			unset( $tabs['reviews'] );
		}

		if ( ! empty( $tabs ) ) {
			// Several tab callbacks (notably Reviews) rely on the global $post
			// being the product, so set it up and restore it afterwards.
			$prev_post = isset( $GLOBALS['post'] ) ? $GLOBALS['post'] : null;
			$the_post  = get_post( $product->get_id() );
			if ( $the_post ) {
				// phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- WooCommerce templates need the product as the current post; restored below.
				$GLOBALS['post'] = $the_post;
				setup_postdata( $the_post );
			}

			echo '<div class="skt-pd__tabs">';

			echo '<ul class="skt-pd__tabnav" role="tablist">';
			$i = 0;
			foreach ( $tabs as $key => $tab ) {
				$title = isset( $tab['title'] ) ? $tab['title'] : $key;
				printf(
					'<li class="skt-pd__tab%1$s" data-tab="%2$s" role="tab" tabindex="0">%3$s</li>',
					( 0 === $i ? ' is-active' : '' ), // phpcs:ignore WordPress.Security.EscapeOutput -- literal.
					esc_attr( $key ),
					wp_kses_post( $title )
				);
				++$i;
			}
			echo '</ul>';

			$i = 0;
			foreach ( $tabs as $key => $tab ) {
				echo '<div class="skt-pd__panel' . ( 0 === $i ? ' is-active' : '' ) . '" data-panel="' . esc_attr( $key ) . '" role="tabpanel">'; // phpcs:ignore WordPress.Security.EscapeOutput -- class literal + escaped key.
				if ( isset( $tab['callback'] ) && is_callable( $tab['callback'] ) ) {
					call_user_func( $tab['callback'], $key, $tab );
				}
				echo '</div>';
				++$i;
			}

			echo '</div>'; // .skt-pd__tabs

			// Restore previous post context.
			if ( $the_post ) {
				if ( null !== $prev_post ) {
					// phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- WooCommerce templates need the product as the current post; restored below.
					$GLOBALS['post'] = $prev_post;
					setup_postdata( $prev_post );
				} else {
					wp_reset_postdata();
				}
			}
		}
	}

	echo '</div>'; // .skt-pd

	$GLOBALS['product'] = $prev_global;
	return ob_get_clean();
}

/**
 * Register the dynamic Woo Product Details block on the server.
 */
function skt_register_product_details_block() {
	if ( ! function_exists( 'register_block_type' ) ) {
		return;
	}
	register_block_type(
		'skt-blocks/product-details',
		array(
			'api_version'     => 3,
			'attributes'      => array(
				'uniqueId'                => array(
					'type'    => 'string',
					'default' => '',
				),
				'source'                  => array(
					'type'    => 'string',
					'default' => 'current',
				),
				'productId'               => array(
					'type'    => 'number',
					'default' => 0,
				),
				'showImage'               => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'imageSize'               => array(
					'type'    => 'string',
					'default' => 'woocommerce_single',
				),
				'showGallery'             => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'galleryColumns'          => array(
					'type'    => 'number',
					'default' => 4,
				),
				'showTitle'               => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'showPrice'               => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'showRating'              => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'showShortDesc'           => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'showStock'               => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'showAddToCart'           => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'showSku'                 => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'showCategories'          => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'showTags'                => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'showTabs'                => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'tabDescription'          => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'tabAdditional'           => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'tabReviews'              => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'mediaLayout'             => array(
					'type'    => 'string',
					'default' => 'left',
				),
				'stackOnMobile'           => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'imageWidth'              => array(
					'type'    => 'number',
					'default' => 45,
				),
				'imageWidthTablet'        => array( 'type' => 'number' ),
				'imageWidthMobile'        => array( 'type' => 'number' ),
				'columnGap'               => array(
					'type'    => 'number',
					'default' => 32,
				),
				'columnGapTablet'         => array( 'type' => 'number' ),
				'columnGapMobile'         => array( 'type' => 'number' ),
				'contentAlign'            => array(
					'type'    => 'string',
					'default' => 'left',
				),
				'titleColor'              => array(
					'type'    => 'string',
					'default' => '',
				),
				'titleSize'               => array( 'type' => 'number' ),
				'titleSizeTablet'         => array( 'type' => 'number' ),
				'titleSizeMobile'         => array( 'type' => 'number' ),
				'priceColor'              => array(
					'type'    => 'string',
					'default' => '',
				),
				'priceSize'               => array( 'type' => 'number' ),
				'priceSizeTablet'         => array( 'type' => 'number' ),
				'priceSizeMobile'         => array( 'type' => 'number' ),
				'blockBg'                 => array(
					'type'    => 'string',
					'default' => '',
				),
				'blockPadding'            => array( 'type' => 'number' ),
				'blockPaddingTablet'      => array( 'type' => 'number' ),
				'blockPaddingMobile'      => array( 'type' => 'number' ),
				'blockMarginTop'          => array( 'type' => 'number' ),
				'blockMarginTopTablet'    => array( 'type' => 'number' ),
				'blockMarginTopMobile'    => array( 'type' => 'number' ),
				'blockMarginBottom'       => array( 'type' => 'number' ),
				'blockMarginBottomTablet' => array( 'type' => 'number' ),
				'blockMarginBottomMobile' => array( 'type' => 'number' ),
				'hideOnDesktop'           => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'hideOnTablet'            => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'hideOnMobile'            => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'hideLoggedIn'            => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'hideLoggedOut'           => array(
					'type'    => 'boolean',
					'default' => false,
				),
			),
			'render_callback' => 'skt_product_details_render',
		)
	);
}
add_action( 'init', 'skt_register_product_details_block' );

/**
 * Front-end: Product Details tabs switcher. Pure JS (assets/js/skt-product-details.js,
 * NOT part of the webpack bundle). Loaded only on pages that contain the block.
 */
function skt_product_details_frontend_script() {
	if ( is_admin() ) {
		return;
	}
	if ( ! function_exists( 'has_block' ) || ! has_block( 'skt-blocks/product-details' ) ) {
		return;
	}
	$init = SKT_BLOCKS_DIR . 'assets/js/skt-product-details.js';
	if ( ! file_exists( $init ) ) {
		return;
	}
	wp_enqueue_script(
		'skt-product-details',
		SKT_BLOCKS_URL . 'assets/js/skt-product-details.js',
		array(),
		filemtime( $init ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'skt_product_details_frontend_script' );

/**
 * Editor-preview parity for the WooCommerce blocks (Product Details / Product
 * Grid / Add to Cart). These are ServerSideRender blocks: inside the editor they
 * output real WooCommerce markup, but the editor canvas does NOT load the
 * front-end theme + WooCommerce stylesheets, so price/badges/buttons look
 * different from the live page. Here we load those SAME front-end styles into
 * the editor canvas so the preview matches the front end.
 *
 * - enqueue_block_assets fires on the front end AND inside the editor canvas
 *   (incl. the iframed canvas in WP 6.3+). We only act in admin (is_admin),
 *   so the front end is never touched (it already has these styles).
 * - We only load them when the post being edited actually contains one of these
 *   blocks, so every other editor screen is left completely alone.
 */
function skt_woo_blocks_editor_parity_styles() {
	if ( ! is_admin() ) {
		return;
	}
	$post = get_post();
	if ( ! $post || ! function_exists( 'has_blocks' ) || ! has_blocks( $post ) ) {
		return;
	}
	$content = $post->post_content;
	$uses    = (
		false !== strpos( $content, 'skt-blocks/product-details' ) ||
		false !== strpos( $content, 'skt-blocks/product-grid' ) ||
		false !== strpos( $content, 'skt-blocks/product-images' ) ||
		false !== strpos( $content, 'skt-blocks/product-price' ) ||
		false !== strpos( $content, 'skt-blocks/product-rating' ) ||
		false !== strpos( $content, 'skt-blocks/product-carousel' ) ||
		false !== strpos( $content, 'skt-blocks/add-to-cart' )
	);
	if ( ! $uses ) {
		return;
	}

	// Active theme stylesheet(s) -- this is where the theme's own product look
	// (price highlight, button style, etc.) lives. Parent first so the child
	// theme can override it, matching the front-end load order.
	$parent_uri = get_template_directory_uri() . '/style.css';
	$child_uri  = get_stylesheet_directory_uri() . '/style.css';
	if ( $parent_uri !== $child_uri ) {
		wp_enqueue_style( 'skt-ed-theme-parent', $parent_uri, array(), wp_get_theme( get_template() )->get( 'Version' ) );
	}
	wp_enqueue_style( 'skt-ed-theme', $child_uri, array(), wp_get_theme()->get( 'Version' ) );

	// If the theme ships a dedicated WooCommerce stylesheet, load it too.
	$theme_woo = get_stylesheet_directory() . '/woocommerce.css';
	if ( file_exists( $theme_woo ) ) {
		wp_enqueue_style( 'skt-ed-theme-woo', get_stylesheet_directory_uri() . '/woocommerce.css', array( 'skt-ed-theme' ), filemtime( $theme_woo ) );
	}

	// WooCommerce core front-end CSS (its handles aren't registered in admin, so
	// load the files straight from the WooCommerce plugin, if active & present).
	if ( function_exists( 'WC' ) && is_callable( array( WC(), 'plugin_url' ) ) ) {
		$wc_url = WC()->plugin_url();
		$wc_dir = ( defined( 'WC_ABSPATH' ) ? WC_ABSPATH : '' );
		foreach ( array( 'woocommerce-layout', 'woocommerce-smallscreen', 'woocommerce' ) as $file ) {
			$rel = 'assets/css/' . $file . '.css';
			if ( ! $wc_dir || file_exists( $wc_dir . $rel ) ) {
				wp_enqueue_style( 'skt-ed-wc-' . $file, trailingslashit( $wc_url ) . $rel, array(), defined( 'WC_VERSION' ) ? WC_VERSION : SKT_BLOCKS_VER );
			}
		}
	}
}
add_action( 'enqueue_block_assets', 'skt_woo_blocks_editor_parity_styles' );


/*
=====================================================================
 * Woo Product Images (skt-blocks/product-images)
 * Dynamic product gallery: main image + clickable thumbnails. Same safe
 * pattern as Product Details / Product Grid (JS editor + PHP render + SSR).
 * =====================================================================
 */

/**
 * Woo Product Images: server-side render.
 *
 * @param array $attributes Block attributes.
 */
function skt_product_images_render( $attributes ) {
	$a = wp_parse_args(
		(array) $attributes,
		array(
			'uniqueId'                => '',
			'source'                  => 'current',
			'productId'               => 0,
			'showThumbnails'          => true,
			'imageSize'               => 'woocommerce_single',
			'thumbPosition'           => 'bottom',
			'thumbColumns'            => 4,
			'thumbColumnsTablet'      => null,
			'thumbColumnsMobile'      => null,
			'mainGap'                 => 12,
			'mainGapTablet'           => null,
			'mainGapMobile'           => null,
			'thumbGap'                => 8,
			'thumbGapTablet'          => null,
			'thumbGapMobile'          => null,
			'imageHeightMode'         => 'auto',
			'imageHeight'             => 450,
			'imageHeightTablet'       => null,
			'imageHeightMobile'       => null,
			'imageFit'                => 'cover',
			'showSaleBadge'           => false,
			'saleBadgeText'           => 'Sale',
			'mainBorderWidth'         => 0,
			'mainBorderWidthTablet'   => null,
			'mainBorderWidthMobile'   => null,
			'mainBorderColor'         => '',
			'mainBorderRadius'        => 0,
			'mainBorderRadiusTablet'  => null,
			'mainBorderRadiusMobile'  => null,
			'mainShadow'              => false,
			'thumbBorderWidth'        => 2,
			'thumbBorderWidthTablet'  => null,
			'thumbBorderWidthMobile'  => null,
			'thumbBorderRadius'       => 4,
			'thumbBorderRadiusTablet' => null,
			'thumbBorderRadiusMobile' => null,
			'thumbActiveColor'        => '#2271b1',
			'showArrows'              => false,
			'arrowSize'               => 36,
			'arrowSizeTablet'         => null,
			'arrowSizeMobile'         => null,
			'arrowColor'              => '#ffffff',
			'arrowBg'                 => '#000000',
			'blockBg'                 => '',
			'blockPadding'            => null,
			'blockPaddingTablet'      => null,
			'blockPaddingMobile'      => null,
			'blockMarginTop'          => null,
			'blockMarginTopTablet'    => null,
			'blockMarginTopMobile'    => null,
			'blockMarginBottom'       => null,
			'blockMarginBottomTablet' => null,
			'blockMarginBottomMobile' => null,
			'hideOnDesktop'           => false,
			'hideOnTablet'            => false,
			'hideOnMobile'            => false,
			'hideLoggedIn'            => false,
			'hideLoggedOut'           => false,
		)
	);

	if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'wc_get_product' ) ) {
		if ( current_user_can( 'edit_posts' ) ) {
			return '<div class="skt-pi__notice">' . esc_html__( 'WooCommerce is required for the Product Images block.', 'skt-blocks' ) . '</div>';
		}
		return '';
	}

	$is_editor = defined( 'REST_REQUEST' ) && REST_REQUEST;

	// Logged-in / logged-out visibility (front end only; editor keeps it visible).
	if ( ! $is_editor ) {
		if ( ! empty( $a['hideLoggedIn'] ) && is_user_logged_in() ) {
			return '';
		}
		if ( ! empty( $a['hideLoggedOut'] ) && ! is_user_logged_in() ) {
			return '';
		}
	}

	// Resolve which product to show.
	$pid = 0;
	if ( 'select' === $a['source'] ) {
		$pid = (int) $a['productId'];
		// Security: a low-privileged user (or the public front end) must not be able to
		// read an arbitrary product by ID. Only render a product that is published, or
		// one the current user is allowed to edit; otherwise refuse to expose its data.
		if ( $pid && 'publish' !== get_post_status( $pid ) && ! current_user_can( 'edit_post', $pid ) ) {
			$pid = 0;
		}
		// A published variation can belong to an unpublished product, so check the parent too.
		if ( $pid && 'product_variation' === get_post_type( $pid ) ) {
			$parent_id = wp_get_post_parent_id( $pid );
			if ( 'publish' !== get_post_status( $parent_id ) && ! current_user_can( 'edit_post', $parent_id ) ) {
				$pid = 0;
			}
		}
	} else {
		$pid = (int) get_the_ID();
		if ( 'product' !== get_post_type( $pid ) ) {
			$pid = 0;
			if ( $is_editor && function_exists( 'wc_get_products' ) ) {
				$latest = wc_get_products(
					array(
						'status'  => 'publish',
						'limit'   => 1,
						'orderby' => 'date',
						'order'   => 'DESC',
					)
				);
				if ( ! empty( $latest ) ) {
					$pid = $latest[0]->get_id();
				}
			}
		}
	}

	$product = $pid ? wc_get_product( $pid ) : false;
	if ( ! $product ) {
		if ( current_user_can( 'edit_posts' ) ) {
			$msg = ( 'current' === $a['source'] )
				? esc_html__( 'Shows the current product — place this on a single product page, or set Source to "Select a product".', 'skt-blocks' )
				: esc_html__( 'Please choose a product in the block settings.', 'skt-blocks' );
			return '<div class="skt-pi__notice">' . $msg . '</div>';
		}
		return '';
	}

	$uid           = $a['uniqueId'] ? preg_replace( '/[^a-zA-Z0-9_-]/', '', $a['uniqueId'] ) : 'x';
	$allowed_sizes = array( 'woocommerce_single', 'woocommerce_thumbnail', 'medium', 'large', 'full' );
	$img_size      = in_array( $a['imageSize'], $allowed_sizes, true ) ? $a['imageSize'] : 'woocommerce_single';

	// ---- Gallery layout (Step 2): scoped <style> with media queries ----
	$sel        = '.skt-pi-' . $uid;
	$thumbs_sel = $sel . ' .skt-pi__thumbs';
	$position   = in_array( $a['thumbPosition'], array( 'bottom', 'top', 'left', 'right' ), true ) ? $a['thumbPosition'] : 'bottom';
	$dir_map    = array(
		'bottom' => 'column',
		'top'    => 'column-reverse',
		'right'  => 'row',
		'left'   => 'row-reverse',
	);
	$main_gap   = ( null !== $a['mainGap'] && '' !== $a['mainGap'] ) ? (int) $a['mainGap'] : 12;
	$thumb_gap  = ( null !== $a['thumbGap'] && '' !== $a['thumbGap'] ) ? (int) $a['thumbGap'] : 8;
	$cols_d     = max( 1, (int) $a['thumbColumns'] );

	$css = $sel . '{display:flex;flex-direction:' . $dir_map[ $position ] . ';gap:' . $main_gap . 'px;}';
	// Side layouts: main image flexes, thumbnail strip takes only what it needs.
	if ( 'left' === $position || 'right' === $position ) {
		$css .= $sel . ' .skt-pi__main{flex:1 1 auto;min-width:0;}';
		$css .= $thumbs_sel . '{flex:0 0 auto;}';
	}
	$css .= $thumbs_sel . '{display:grid;grid-template-columns:repeat(' . $cols_d . ',1fr);gap:' . $thumb_gap . 'px;margin-top:0;}';

	// Tablet: thumbnail columns + container gap + thumbnail gap.
	$ltab = '';
	if ( null !== $a['thumbColumnsTablet'] && '' !== $a['thumbColumnsTablet'] ) {
		$ltab .= $thumbs_sel . '{grid-template-columns:repeat(' . max( 1, (int) $a['thumbColumnsTablet'] ) . ',1fr);}';
	}
	if ( null !== $a['thumbGapTablet'] && '' !== $a['thumbGapTablet'] ) {
		$ltab .= $thumbs_sel . '{gap:' . max( 0, (int) $a['thumbGapTablet'] ) . 'px;}';
	}
	if ( null !== $a['mainGapTablet'] && '' !== $a['mainGapTablet'] ) {
		$ltab .= $sel . '{gap:' . max( 0, (int) $a['mainGapTablet'] ) . 'px;}';
	}
	if ( '' !== $ltab ) {
		$css .= '@media (max-width:1024px){' . $ltab . '}';
	}
	// Mobile.
	$lmob = '';
	if ( null !== $a['thumbColumnsMobile'] && '' !== $a['thumbColumnsMobile'] ) {
		$lmob .= $thumbs_sel . '{grid-template-columns:repeat(' . max( 1, (int) $a['thumbColumnsMobile'] ) . ',1fr);}';
	}
	if ( null !== $a['thumbGapMobile'] && '' !== $a['thumbGapMobile'] ) {
		$lmob .= $thumbs_sel . '{gap:' . max( 0, (int) $a['thumbGapMobile'] ) . 'px;}';
	}
	if ( null !== $a['mainGapMobile'] && '' !== $a['mainGapMobile'] ) {
		$lmob .= $sel . '{gap:' . max( 0, (int) $a['mainGapMobile'] ) . 'px;}';
	}
	if ( '' !== $lmob ) {
		$css .= '@media (max-width:767px){' . $lmob . '}';
	}

	// ---- Image behaviour (Step 3): fixed height + object-fit (responsive) ----
	$main_img_sel = $sel . ' .skt-pi__main img';
	if ( 'fixed' === $a['imageHeightMode'] ) {
		$fit  = in_array( $a['imageFit'], array( 'cover', 'contain' ), true ) ? $a['imageFit'] : 'cover';
		$h    = ( null !== $a['imageHeight'] && '' !== $a['imageHeight'] ) ? (int) $a['imageHeight'] : 450;
		$css .= $main_img_sel . '{height:' . $h . 'px;width:100%;object-fit:' . $fit . ';}';
		if ( null !== $a['imageHeightTablet'] && '' !== $a['imageHeightTablet'] ) {
			$css .= '@media (max-width:1024px){' . $main_img_sel . '{height:' . (int) $a['imageHeightTablet'] . 'px;}}';
		}
		if ( null !== $a['imageHeightMobile'] && '' !== $a['imageHeightMobile'] ) {
			$css .= '@media (max-width:767px){' . $main_img_sel . '{height:' . (int) $a['imageHeightMobile'] . 'px;}}';
		}
	}

	// ---- Styling (Step 4): main image + thumbnails (border px responsive) ----
	$num = function ( $v ) {
		return ( null !== $v && '' !== $v ) ? (int) $v : null;
	};

	// Main image: border width + radius (per device) + color + shadow.
	$mbw_d  = max( 0, (int) $a['mainBorderWidth'] );
	$mbw_t  = $num( $a['mainBorderWidthTablet'] );
	$mbw_m  = $num( $a['mainBorderWidthMobile'] );
	$mbr_d  = max( 0, (int) $a['mainBorderRadius'] );
	$mbr_t  = $num( $a['mainBorderRadiusTablet'] );
	$mbr_m  = $num( $a['mainBorderRadiusMobile'] );
	$mbc    = ( $a['mainBorderColor'] && sanitize_hex_color( $a['mainBorderColor'] ) ) ? sanitize_hex_color( $a['mainBorderColor'] ) : '#e0e0e0';
	$any_bw = ( $mbw_d > 0 ) || ( null !== $mbw_t && $mbw_t > 0 ) || ( null !== $mbw_m && $mbw_m > 0 );
	$any_br = ( $mbr_d > 0 ) || ( null !== $mbr_t && $mbr_t > 0 ) || ( null !== $mbr_m && $mbr_m > 0 );

	$main_sel = $sel . ' .skt-pi__main';
	$main_box = '';
	if ( $any_bw ) {
		$main_box .= 'border-style:solid;border-color:' . $mbc . ';border-width:' . $mbw_d . 'px;';
	}
	if ( $any_br ) {
		$main_box .= 'border-radius:' . $mbr_d . 'px;overflow:hidden;';
	}
	if ( ! empty( $a['mainShadow'] ) ) {
		$main_box .= 'box-shadow:0 6px 18px rgba(0,0,0,0.12);';
	}
	if ( '' !== $main_box ) {
		$css .= $main_sel . '{' . $main_box . '}';
	}
	$mt = '';
	if ( null !== $mbw_t ) {
		$mt .= 'border-width:' . $mbw_t . 'px;';
	}
	if ( null !== $mbr_t ) {
		$mt .= 'border-radius:' . $mbr_t . 'px;';
	}
	if ( '' !== $mt ) {
		$css .= '@media (max-width:1024px){' . $main_sel . '{' . $mt . '}}';
	}
	$mm = '';
	if ( null !== $mbw_m ) {
		$mm .= 'border-width:' . $mbw_m . 'px;';
	}
	if ( null !== $mbr_m ) {
		$mm .= 'border-radius:' . $mbr_m . 'px;';
	}
	if ( '' !== $mm ) {
		$css .= '@media (max-width:767px){' . $main_sel . '{' . $mm . '}}';
	}

	// Thumbnails: border width + radius (per device) + active color.
	$thumb_sel = $sel . ' .skt-pi__thumb';
	$css      .= $thumb_sel . '{border-width:' . max( 0, (int) $a['thumbBorderWidth'] ) . 'px;border-radius:' . max( 0, (int) $a['thumbBorderRadius'] ) . 'px;}';
	$tbw_t     = $num( $a['thumbBorderWidthTablet'] );
	$tbr_t     = $num( $a['thumbBorderRadiusTablet'] );
	$tt        = '';
	if ( null !== $tbw_t ) {
		$tt .= 'border-width:' . $tbw_t . 'px;';
	}
	if ( null !== $tbr_t ) {
		$tt .= 'border-radius:' . $tbr_t . 'px;';
	}
	if ( '' !== $tt ) {
		$css .= '@media (max-width:1024px){' . $thumb_sel . '{' . $tt . '}}';
	}
	$tbw_m = $num( $a['thumbBorderWidthMobile'] );
	$tbr_m = $num( $a['thumbBorderRadiusMobile'] );
	$tm    = '';
	if ( null !== $tbw_m ) {
		$tm .= 'border-width:' . $tbw_m . 'px;';
	}
	if ( null !== $tbr_m ) {
		$tm .= 'border-radius:' . $tbr_m . 'px;';
	}
	if ( '' !== $tm ) {
		$css .= '@media (max-width:767px){' . $thumb_sel . '{' . $tm . '}}';
	}
	$active_col = ( $a['thumbActiveColor'] && sanitize_hex_color( $a['thumbActiveColor'] ) ) ? sanitize_hex_color( $a['thumbActiveColor'] ) : '#2271b1';
	$css       .= $thumb_sel . '.is-active{border-color:' . $active_col . ';}';

	// ---- Gallery image set (shared by thumbnails + arrows) ----
	$thumb_ids = array();
	if ( function_exists( 'wp_get_attachment_image' ) ) {
		$main_id = $product->get_image_id();
		if ( $main_id ) {
			$thumb_ids[] = $main_id;
		}
		foreach ( (array) $product->get_gallery_image_ids() as $gid ) {
			$thumb_ids[] = $gid;
		}
		$thumb_ids = array_values( array_unique( array_filter( array_map( 'intval', $thumb_ids ) ) ) );
	}
	$has_multi     = count( $thumb_ids ) > 1;
	$show_arrows   = ! empty( $a['showArrows'] ) && $has_multi;
	$render_thumbs = ( ! empty( $a['showThumbnails'] ) || $show_arrows ) && $has_multi;

	// ---- Gallery arrows (Step 5): size + colors ----
	if ( $show_arrows ) {
		$asize   = max( 16, (int) $a['arrowSize'] );
		$acolor  = ( $a['arrowColor'] && sanitize_hex_color( $a['arrowColor'] ) ) ? sanitize_hex_color( $a['arrowColor'] ) : '#ffffff';
		$abg     = ( $a['arrowBg'] && sanitize_hex_color( $a['arrowBg'] ) ) ? sanitize_hex_color( $a['arrowBg'] ) : '#000000';
		$arr_sel = $sel . ' .skt-pi__arrow';
		$css    .= $arr_sel . '{width:' . $asize . 'px;height:' . $asize . 'px;color:' . $acolor . ';background:' . $abg . ';}';
		$css    .= $arr_sel . ' svg{width:' . (int) round( $asize * 0.55 ) . 'px;height:' . (int) round( $asize * 0.55 ) . 'px;}';

		// Arrow size responsive (Tablet / Mobile).
		if ( null !== $a['arrowSizeTablet'] && '' !== $a['arrowSizeTablet'] ) {
			$at   = max( 16, (int) $a['arrowSizeTablet'] );
			$css .= '@media (max-width:1024px){' . $arr_sel . '{width:' . $at . 'px;height:' . $at . 'px;}' . $arr_sel . ' svg{width:' . (int) round( $at * 0.55 ) . 'px;height:' . (int) round( $at * 0.55 ) . 'px;}}';
		}
		if ( null !== $a['arrowSizeMobile'] && '' !== $a['arrowSizeMobile'] ) {
			$am   = max( 16, (int) $a['arrowSizeMobile'] );
			$css .= '@media (max-width:767px){' . $arr_sel . '{width:' . $am . 'px;height:' . $am . 'px;}' . $arr_sel . ' svg{width:' . (int) round( $am * 0.55 ) . 'px;height:' . (int) round( $am * 0.55 ) . 'px;}}';
		}
	}

	// ---- Background: block background, padding, margin (responsive) ----
	$wrap = '';
	if ( $a['blockBg'] && sanitize_hex_color( $a['blockBg'] ) ) {
		$wrap .= 'background:' . sanitize_hex_color( $a['blockBg'] ) . ';';
	}
	if ( null !== $a['blockPadding'] && '' !== $a['blockPadding'] ) {
		$wrap .= 'padding:' . (int) $a['blockPadding'] . 'px;';
	}
	if ( null !== $a['blockMarginTop'] && '' !== $a['blockMarginTop'] ) {
		$wrap .= 'margin-top:' . (int) $a['blockMarginTop'] . 'px;';
	}
	if ( null !== $a['blockMarginBottom'] && '' !== $a['blockMarginBottom'] ) {
		$wrap .= 'margin-bottom:' . (int) $a['blockMarginBottom'] . 'px;';
	}
	if ( '' !== $wrap ) {
		$css .= $sel . '{' . $wrap . '}';
	}
	$bt = '';
	if ( null !== $a['blockPaddingTablet'] && '' !== $a['blockPaddingTablet'] ) {
		$bt .= 'padding:' . (int) $a['blockPaddingTablet'] . 'px;';
	}
	if ( null !== $a['blockMarginTopTablet'] && '' !== $a['blockMarginTopTablet'] ) {
		$bt .= 'margin-top:' . (int) $a['blockMarginTopTablet'] . 'px;';
	}
	if ( null !== $a['blockMarginBottomTablet'] && '' !== $a['blockMarginBottomTablet'] ) {
		$bt .= 'margin-bottom:' . (int) $a['blockMarginBottomTablet'] . 'px;';
	}
	if ( '' !== $bt ) {
		$css .= '@media (max-width:1024px){' . $sel . '{' . $bt . '}}';
	}
	$bm = '';
	if ( null !== $a['blockPaddingMobile'] && '' !== $a['blockPaddingMobile'] ) {
		$bm .= 'padding:' . (int) $a['blockPaddingMobile'] . 'px;';
	}
	if ( null !== $a['blockMarginTopMobile'] && '' !== $a['blockMarginTopMobile'] ) {
		$bm .= 'margin-top:' . (int) $a['blockMarginTopMobile'] . 'px;';
	}
	if ( null !== $a['blockMarginBottomMobile'] && '' !== $a['blockMarginBottomMobile'] ) {
		$bm .= 'margin-bottom:' . (int) $a['blockMarginBottomMobile'] . 'px;';
	}
	if ( '' !== $bm ) {
		$css .= '@media (max-width:767px){' . $sel . '{' . $bm . '}}';
	}

	// ---- Device visibility (front end only; editor keeps the block visible) ----
	$hide_classes = '';
	if ( ! $is_editor ) {
		if ( ! empty( $a['hideOnDesktop'] ) ) {
			$hide_classes .= ' skt-pi-hide-desktop';
			$css          .= '@media (min-width:1025px){' . $sel . '.skt-pi-hide-desktop{display:none!important;}}';
		}
		if ( ! empty( $a['hideOnTablet'] ) ) {
			$hide_classes .= ' skt-pi-hide-tablet';
			$css          .= '@media (min-width:768px) and (max-width:1024px){' . $sel . '.skt-pi-hide-tablet{display:none!important;}}';
		}
		if ( ! empty( $a['hideOnMobile'] ) ) {
			$hide_classes .= ' skt-pi-hide-mobile';
			$css          .= '@media (max-width:767px){' . $sel . '.skt-pi-hide-mobile{display:none!important;}}';
		}
	}

	// Sale badge overlay.
	$show_badge = ! empty( $a['showSaleBadge'] ) && method_exists( $product, 'is_on_sale' ) && $product->is_on_sale();
	$badge_text = $a['saleBadgeText'];
	if ( '' === trim( (string) $badge_text ) ) {
		$badge_text = __( 'Sale', 'skt-blocks' );
	}

	ob_start();
	echo '<div class="skt-pi skt-pi-' . esc_attr( $uid ) . esc_attr( $hide_classes ) . '">';
	echo '<style>' . $css . '</style>'; // phpcs:ignore WordPress.Security.EscapeOutput -- scoped selector + integer values only.
	echo '<div class="skt-pi__main' . ( $show_badge ? ' has-badge' : '' ) . '">'; // phpcs:ignore WordPress.Security.EscapeOutput -- literal.
	if ( $show_badge ) {
		echo '<span class="skt-pi__badge">' . esc_html( $badge_text ) . '</span>';
	}
	echo wp_kses_post( $product->get_image( $img_size ) );
	if ( $show_arrows ) {
		echo '<button type="button" class="skt-pi__arrow skt-pi__arrow--prev" aria-label="' . esc_attr__( 'Previous image', 'skt-blocks' ) . '"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M15 5l-7 7 7 7"/></svg></button>';
		echo '<button type="button" class="skt-pi__arrow skt-pi__arrow--next" aria-label="' . esc_attr__( 'Next image', 'skt-blocks' ) . '"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg></button>';
	}
	echo '</div>';

	if ( $render_thumbs ) {
		$thumbs_class = 'skt-pi__thumbs' . ( empty( $a['showThumbnails'] ) ? ' skt-pi__thumbs--hidden' : '' );
		echo '<div class="' . esc_attr( $thumbs_class ) . '">';
		$gi = 0;
		foreach ( $thumb_ids as $tid ) {
			$thumb_html = wp_get_attachment_image( $tid, 'woocommerce_gallery_thumbnail' );
			if ( ! $thumb_html ) {
				continue;
			}
			$full   = wp_get_attachment_image_url( $tid, $img_size );
			$srcset = wp_get_attachment_image_srcset( $tid, $img_size );
			printf(
				'<button type="button" class="skt-pi__thumb%1$s" data-full="%2$s" data-srcset="%3$s">%4$s</button>',
				( 0 === $gi ? ' is-active' : '' ), // phpcs:ignore WordPress.Security.EscapeOutput -- literal.
				esc_url( $full ),
				esc_attr( $srcset ? $srcset : '' ),
				wp_kses_post( $thumb_html )
			);
			++$gi;
		}
		echo '</div>';
	}

	echo '</div>'; // .skt-pi
	return ob_get_clean();
}

/**
 * Register the dynamic Woo Product Images block on the server.
 */
function skt_register_product_images_block() {
	if ( ! function_exists( 'register_block_type' ) ) {
		return;
	}
	register_block_type(
		'skt-blocks/product-images',
		array(
			'api_version'     => 3,
			'attributes'      => array(
				'uniqueId'                => array(
					'type'    => 'string',
					'default' => '',
				),
				'source'                  => array(
					'type'    => 'string',
					'default' => 'current',
				),
				'productId'               => array(
					'type'    => 'number',
					'default' => 0,
				),
				'showThumbnails'          => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'imageSize'               => array(
					'type'    => 'string',
					'default' => 'woocommerce_single',
				),
				'thumbPosition'           => array(
					'type'    => 'string',
					'default' => 'bottom',
				),
				'thumbColumns'            => array(
					'type'    => 'number',
					'default' => 4,
				),
				'thumbColumnsTablet'      => array( 'type' => 'number' ),
				'thumbColumnsMobile'      => array( 'type' => 'number' ),
				'mainGap'                 => array(
					'type'    => 'number',
					'default' => 12,
				),
				'mainGapTablet'           => array( 'type' => 'number' ),
				'mainGapMobile'           => array( 'type' => 'number' ),
				'thumbGap'                => array(
					'type'    => 'number',
					'default' => 8,
				),
				'thumbGapTablet'          => array( 'type' => 'number' ),
				'thumbGapMobile'          => array( 'type' => 'number' ),
				'imageHeightMode'         => array(
					'type'    => 'string',
					'default' => 'auto',
				),
				'imageHeight'             => array(
					'type'    => 'number',
					'default' => 450,
				),
				'imageHeightTablet'       => array( 'type' => 'number' ),
				'imageHeightMobile'       => array( 'type' => 'number' ),
				'imageFit'                => array(
					'type'    => 'string',
					'default' => 'cover',
				),
				'showSaleBadge'           => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'saleBadgeText'           => array(
					'type'    => 'string',
					'default' => 'Sale',
				),
				'mainBorderWidth'         => array(
					'type'    => 'number',
					'default' => 0,
				),
				'mainBorderWidthTablet'   => array( 'type' => 'number' ),
				'mainBorderWidthMobile'   => array( 'type' => 'number' ),
				'mainBorderColor'         => array(
					'type'    => 'string',
					'default' => '',
				),
				'mainBorderRadius'        => array(
					'type'    => 'number',
					'default' => 0,
				),
				'mainBorderRadiusTablet'  => array( 'type' => 'number' ),
				'mainBorderRadiusMobile'  => array( 'type' => 'number' ),
				'mainShadow'              => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'thumbBorderWidth'        => array(
					'type'    => 'number',
					'default' => 2,
				),
				'thumbBorderWidthTablet'  => array( 'type' => 'number' ),
				'thumbBorderWidthMobile'  => array( 'type' => 'number' ),
				'thumbBorderRadius'       => array(
					'type'    => 'number',
					'default' => 4,
				),
				'thumbBorderRadiusTablet' => array( 'type' => 'number' ),
				'thumbBorderRadiusMobile' => array( 'type' => 'number' ),
				'thumbActiveColor'        => array(
					'type'    => 'string',
					'default' => '#2271b1',
				),
				'showArrows'              => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'arrowSize'               => array(
					'type'    => 'number',
					'default' => 36,
				),
				'arrowSizeTablet'         => array( 'type' => 'number' ),
				'arrowSizeMobile'         => array( 'type' => 'number' ),
				'arrowColor'              => array(
					'type'    => 'string',
					'default' => '#ffffff',
				),
				'arrowBg'                 => array(
					'type'    => 'string',
					'default' => '#000000',
				),
				'blockBg'                 => array(
					'type'    => 'string',
					'default' => '',
				),
				'blockPadding'            => array( 'type' => 'number' ),
				'blockPaddingTablet'      => array( 'type' => 'number' ),
				'blockPaddingMobile'      => array( 'type' => 'number' ),
				'blockMarginTop'          => array( 'type' => 'number' ),
				'blockMarginTopTablet'    => array( 'type' => 'number' ),
				'blockMarginTopMobile'    => array( 'type' => 'number' ),
				'blockMarginBottom'       => array( 'type' => 'number' ),
				'blockMarginBottomTablet' => array( 'type' => 'number' ),
				'blockMarginBottomMobile' => array( 'type' => 'number' ),
				'hideOnDesktop'           => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'hideOnTablet'            => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'hideOnMobile'            => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'hideLoggedIn'            => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'hideLoggedOut'           => array(
					'type'    => 'boolean',
					'default' => false,
				),
			),
			'render_callback' => 'skt_product_images_render',
		)
	);
}
add_action( 'init', 'skt_register_product_images_block' );

/**
 * Front-end: Product Images thumbnail swap. Pure JS
 * (assets/js/skt-product-images.js), loaded only on pages with the block.
 */
function skt_product_images_frontend_script() {
	if ( is_admin() ) {
		return;
	}
	if ( ! function_exists( 'has_block' ) || ! has_block( 'skt-blocks/product-images' ) ) {
		return;
	}
	$init = SKT_BLOCKS_DIR . 'assets/js/skt-product-images.js';
	if ( ! file_exists( $init ) ) {
		return;
	}
	wp_enqueue_script(
		'skt-product-images',
		SKT_BLOCKS_URL . 'assets/js/skt-product-images.js',
		array(),
		filemtime( $init ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'skt_product_images_frontend_script' );


/*
=====================================================================
 * Woo Product Price (skt-blocks/product-price)
 * Dynamic block: regular + sale price via WooCommerce get_price_html().
 * Same safe pattern as the other Woo blocks (JS editor + PHP render + SSR).
 * =====================================================================
 */

/**
 * Woo Product Price: server-side render.
 *
 * @param array $attributes Block attributes.
 */
function skt_product_price_render( $attributes ) {
	$a = wp_parse_args(
		(array) $attributes,
		array(
			'uniqueId'                => '',
			'source'                  => 'current',
			'productId'               => 0,
			'enablePrefix'            => false,
			'prefixText'              => '',
			'enableSuffix'            => false,
			'suffixText'              => '',
			'salePosition'            => 'default',
			'contentAlign'            => 'left',
			'priceColor'              => '',
			'oldPriceColor'           => '',
			'salePriceColor'          => '',
			'prefixColor'             => '',
			'suffixColor'             => '',
			'priceBg'                 => '',
			'priceSize'               => null,
			'priceSizeTablet'         => null,
			'priceSizeMobile'         => null,
			'salePriceSize'           => null,
			'salePriceSizeTablet'     => null,
			'salePriceSizeMobile'     => null,
			'fontWeight'              => '',
			'priceBorderWidth'        => 0,
			'priceBorderWidthTablet'  => null,
			'priceBorderWidthMobile'  => null,
			'priceBorderColor'        => '',
			'priceBorderRadius'       => 0,
			'priceBorderRadiusTablet' => null,
			'priceBorderRadiusMobile' => null,
			'priceShadow'             => false,
			'blockBg'                 => '',
			'blockPadding'            => null,
			'blockPaddingTablet'      => null,
			'blockPaddingMobile'      => null,
			'blockMarginTop'          => null,
			'blockMarginTopTablet'    => null,
			'blockMarginTopMobile'    => null,
			'blockMarginBottom'       => null,
			'blockMarginBottomTablet' => null,
			'blockMarginBottomMobile' => null,
			'hideOnDesktop'           => false,
			'hideOnTablet'            => false,
			'hideOnMobile'            => false,
			'hideLoggedIn'            => false,
			'hideLoggedOut'           => false,
		)
	);

	if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'wc_get_product' ) ) {
		if ( current_user_can( 'edit_posts' ) ) {
			return '<div class="skt-pp__notice">' . esc_html__( 'WooCommerce is required for the Product Price block.', 'skt-blocks' ) . '</div>';
		}
		return '';
	}

	$is_editor = defined( 'REST_REQUEST' ) && REST_REQUEST;

	// Logged-in / logged-out visibility (front end only; editor keeps it visible).
	if ( ! $is_editor ) {
		if ( ! empty( $a['hideLoggedIn'] ) && is_user_logged_in() ) {
			return '';
		}
		if ( ! empty( $a['hideLoggedOut'] ) && ! is_user_logged_in() ) {
			return '';
		}
	}

	// Resolve which product to show.
	$pid = 0;
	if ( 'select' === $a['source'] ) {
		$pid = (int) $a['productId'];
		// Security: a low-privileged user (or the public front end) must not be able to
		// read an arbitrary product by ID. Only render a product that is published, or
		// one the current user is allowed to edit; otherwise refuse to expose its data.
		if ( $pid && 'publish' !== get_post_status( $pid ) && ! current_user_can( 'edit_post', $pid ) ) {
			$pid = 0;
		}
		// A published variation can belong to an unpublished product, so check the parent too.
		if ( $pid && 'product_variation' === get_post_type( $pid ) ) {
			$parent_id = wp_get_post_parent_id( $pid );
			if ( 'publish' !== get_post_status( $parent_id ) && ! current_user_can( 'edit_post', $parent_id ) ) {
				$pid = 0;
			}
		}
	} else {
		$pid = (int) get_the_ID();
		if ( 'product' !== get_post_type( $pid ) ) {
			$pid = 0;
			if ( $is_editor && function_exists( 'wc_get_products' ) ) {
				$latest = wc_get_products(
					array(
						'status'  => 'publish',
						'limit'   => 1,
						'orderby' => 'date',
						'order'   => 'DESC',
					)
				);
				if ( ! empty( $latest ) ) {
					$pid = $latest[0]->get_id();
				}
			}
		}
	}

	$product = $pid ? wc_get_product( $pid ) : false;
	if ( ! $product ) {
		if ( current_user_can( 'edit_posts' ) ) {
			$msg = ( 'current' === $a['source'] )
				? esc_html__( 'Shows the current product — place this on a single product page, or set Source to "Select a product".', 'skt-blocks' )
				: esc_html__( 'Please choose a product in the block settings.', 'skt-blocks' );
			return '<div class="skt-pp__notice">' . $msg . '</div>';
		}
		return '';
	}

	$uid        = $a['uniqueId'] ? preg_replace( '/[^a-zA-Z0-9_-]/', '', $a['uniqueId'] ) : 'x';
	$price_html = $product->get_price_html();
	if ( '' === trim( (string) $price_html ) ) {
		if ( current_user_can( 'edit_posts' ) ) {
			return '<div class="skt-pp__notice">' . esc_html__( 'This product has no price set.', 'skt-blocks' ) . '</div>';
		}
		return '';
	}

	// ---- Styling (Step 2/3): sale position, alignment, colors ----
	$sel = '.skt-pp-' . $uid;
	$pw  = $sel . ' .skt-pp__price';
	$css = '';

	// Sale price position: flip old/sale order via CSS when on sale.
	if ( 'before' === $a['salePosition'] ) {
		$amt  = $sel . ' .skt-pp__amount';
		$css .= $amt . '{display:inline-flex;gap:6px;align-items:baseline;}';
		$css .= $amt . ' ins{order:1;}' . $amt . ' del{order:2;margin:0;}';
	}

	// Alignment (flex container -> justify-content).
	$align_map = array(
		'left'   => 'flex-start',
		'center' => 'center',
		'right'  => 'flex-end',
	);
	$align     = isset( $align_map[ $a['contentAlign'] ] ) ? $align_map[ $a['contentAlign'] ] : 'flex-start';
	$css      .= $sel . '{display:flex;justify-content:' . $align . ';}';

	// Colors.
	if ( $a['priceColor'] && sanitize_hex_color( $a['priceColor'] ) ) {
		$css .= $pw . '{color:' . sanitize_hex_color( $a['priceColor'] ) . ';}';
	}
	if ( $a['oldPriceColor'] && sanitize_hex_color( $a['oldPriceColor'] ) ) {
		$css .= $pw . ' del,' . $pw . ' del .amount{color:' . sanitize_hex_color( $a['oldPriceColor'] ) . ';}';
	}
	if ( $a['salePriceColor'] && sanitize_hex_color( $a['salePriceColor'] ) ) {
		$css .= $pw . ' ins,' . $pw . ' ins .amount{color:' . sanitize_hex_color( $a['salePriceColor'] ) . ';}';
	}
	if ( $a['prefixColor'] && sanitize_hex_color( $a['prefixColor'] ) ) {
		$css .= $sel . ' .skt-pp__prefix{color:' . sanitize_hex_color( $a['prefixColor'] ) . ';}';
	}
	if ( $a['suffixColor'] && sanitize_hex_color( $a['suffixColor'] ) ) {
		$css .= $sel . ' .skt-pp__suffix{color:' . sanitize_hex_color( $a['suffixColor'] ) . ';}';
	}
	if ( $a['priceBg'] && sanitize_hex_color( $a['priceBg'] ) ) {
		$css .= $pw . '{background:' . sanitize_hex_color( $a['priceBg'] ) . ';}';
	}

	// Typography: price size + sale price size (responsive) + font weight.
	$ins_sel = $pw . ' ins,' . $pw . ' ins .amount';
	if ( null !== $a['priceSize'] && '' !== $a['priceSize'] ) {
		$css .= $pw . '{font-size:' . (int) $a['priceSize'] . 'px;}';
	}
	if ( null !== $a['priceSizeTablet'] && '' !== $a['priceSizeTablet'] ) {
		$css .= '@media (max-width:1024px){' . $pw . '{font-size:' . (int) $a['priceSizeTablet'] . 'px;}}';
	}
	if ( null !== $a['priceSizeMobile'] && '' !== $a['priceSizeMobile'] ) {
		$css .= '@media (max-width:767px){' . $pw . '{font-size:' . (int) $a['priceSizeMobile'] . 'px;}}';
	}
	if ( null !== $a['salePriceSize'] && '' !== $a['salePriceSize'] ) {
		$css .= $ins_sel . '{font-size:' . (int) $a['salePriceSize'] . 'px;}';
	}
	if ( null !== $a['salePriceSizeTablet'] && '' !== $a['salePriceSizeTablet'] ) {
		$css .= '@media (max-width:1024px){' . $ins_sel . '{font-size:' . (int) $a['salePriceSizeTablet'] . 'px;}}';
	}
	if ( null !== $a['salePriceSizeMobile'] && '' !== $a['salePriceSizeMobile'] ) {
		$css .= '@media (max-width:767px){' . $ins_sel . '{font-size:' . (int) $a['salePriceSizeMobile'] . 'px;}}';
	}
	if ( in_array( (string) $a['fontWeight'], array( '400', '500', '600', '700', '800' ), true ) ) {
		$css .= $pw . '{font-weight:' . (int) $a['fontWeight'] . ';}';
		$css .= $pw . ' .amount{font-weight:' . (int) $a['fontWeight'] . ';}';
	}

	// ---- Border & shadow (Step 5): on the price box (responsive px) ----
	$num   = function ( $v ) {
		return ( null !== $v && '' !== $v ) ? (int) $v : null;
	};
	$bw_d  = max( 0, (int) $a['priceBorderWidth'] );
	$bw_t  = $num( $a['priceBorderWidthTablet'] );
	$bw_m  = $num( $a['priceBorderWidthMobile'] );
	$br_d  = max( 0, (int) $a['priceBorderRadius'] );
	$br_t  = $num( $a['priceBorderRadiusTablet'] );
	$br_m  = $num( $a['priceBorderRadiusMobile'] );
	$bc    = ( $a['priceBorderColor'] && sanitize_hex_color( $a['priceBorderColor'] ) ) ? sanitize_hex_color( $a['priceBorderColor'] ) : '#e0e0e0';
	$any_w = ( $bw_d > 0 ) || ( null !== $bw_t && $bw_t > 0 ) || ( null !== $bw_m && $bw_m > 0 );
	$any_r = ( $br_d > 0 ) || ( null !== $br_t && $br_t > 0 ) || ( null !== $br_m && $br_m > 0 );

	$box = '';
	if ( $any_w ) {
		$box .= 'border-style:solid;border-color:' . $bc . ';border-width:' . $bw_d . 'px;';
	}
	if ( $any_r ) {
		$box .= 'border-radius:' . $br_d . 'px;';
	}
	// Give the price box inner spacing when it has a border, background or shadow.
	if ( $any_w || ! empty( $a['priceShadow'] ) || ( $a['priceBg'] && sanitize_hex_color( $a['priceBg'] ) ) ) {
		$box .= 'padding:6px 12px;';
	}
	if ( ! empty( $a['priceShadow'] ) ) {
		$box .= 'box-shadow:0 6px 18px rgba(0,0,0,0.12);';
	}
	if ( '' !== $box ) {
		$css .= $pw . '{' . $box . '}';
	}
	$bt = '';
	if ( null !== $bw_t ) {
		$bt .= 'border-width:' . $bw_t . 'px;';
	}
	if ( null !== $br_t ) {
		$bt .= 'border-radius:' . $br_t . 'px;';
	}
	if ( '' !== $bt ) {
		$css .= '@media (max-width:1024px){' . $pw . '{' . $bt . '}}';
	}
	$bm = '';
	if ( null !== $bw_m ) {
		$bm .= 'border-width:' . $bw_m . 'px;';
	}
	if ( null !== $br_m ) {
		$bm .= 'border-radius:' . $br_m . 'px;';
	}
	if ( '' !== $bm ) {
		$css .= '@media (max-width:767px){' . $pw . '{' . $bm . '}}';
	}

	// ---- Background: block background, padding, margin (responsive) ----
	$wrap = '';
	if ( $a['blockBg'] && sanitize_hex_color( $a['blockBg'] ) ) {
		$wrap .= 'background:' . sanitize_hex_color( $a['blockBg'] ) . ';';
	}
	if ( null !== $a['blockPadding'] && '' !== $a['blockPadding'] ) {
		$wrap .= 'padding:' . (int) $a['blockPadding'] . 'px;';
	}
	if ( null !== $a['blockMarginTop'] && '' !== $a['blockMarginTop'] ) {
		$wrap .= 'margin-top:' . (int) $a['blockMarginTop'] . 'px;';
	}
	if ( null !== $a['blockMarginBottom'] && '' !== $a['blockMarginBottom'] ) {
		$wrap .= 'margin-bottom:' . (int) $a['blockMarginBottom'] . 'px;';
	}
	if ( '' !== $wrap ) {
		$css .= $sel . '{' . $wrap . '}';
	}
	$wt = '';
	if ( null !== $a['blockPaddingTablet'] && '' !== $a['blockPaddingTablet'] ) {
		$wt .= 'padding:' . (int) $a['blockPaddingTablet'] . 'px;';
	}
	if ( null !== $a['blockMarginTopTablet'] && '' !== $a['blockMarginTopTablet'] ) {
		$wt .= 'margin-top:' . (int) $a['blockMarginTopTablet'] . 'px;';
	}
	if ( null !== $a['blockMarginBottomTablet'] && '' !== $a['blockMarginBottomTablet'] ) {
		$wt .= 'margin-bottom:' . (int) $a['blockMarginBottomTablet'] . 'px;';
	}
	if ( '' !== $wt ) {
		$css .= '@media (max-width:1024px){' . $sel . '{' . $wt . '}}';
	}
	$wm = '';
	if ( null !== $a['blockPaddingMobile'] && '' !== $a['blockPaddingMobile'] ) {
		$wm .= 'padding:' . (int) $a['blockPaddingMobile'] . 'px;';
	}
	if ( null !== $a['blockMarginTopMobile'] && '' !== $a['blockMarginTopMobile'] ) {
		$wm .= 'margin-top:' . (int) $a['blockMarginTopMobile'] . 'px;';
	}
	if ( null !== $a['blockMarginBottomMobile'] && '' !== $a['blockMarginBottomMobile'] ) {
		$wm .= 'margin-bottom:' . (int) $a['blockMarginBottomMobile'] . 'px;';
	}
	if ( '' !== $wm ) {
		$css .= '@media (max-width:767px){' . $sel . '{' . $wm . '}}';
	}

	// ---- Device visibility (front end only; editor keeps the block visible) ----
	$hide_classes = '';
	if ( ! $is_editor ) {
		if ( ! empty( $a['hideOnDesktop'] ) ) {
			$hide_classes .= ' skt-pp-hide-desktop';
			$css          .= '@media (min-width:1025px){' . $sel . '.skt-pp-hide-desktop{display:none!important;}}';
		}
		if ( ! empty( $a['hideOnTablet'] ) ) {
			$hide_classes .= ' skt-pp-hide-tablet';
			$css          .= '@media (min-width:768px) and (max-width:1024px){' . $sel . '.skt-pp-hide-tablet{display:none!important;}}';
		}
		if ( ! empty( $a['hideOnMobile'] ) ) {
			$hide_classes .= ' skt-pp-hide-mobile';
			$css          .= '@media (max-width:767px){' . $sel . '.skt-pp-hide-mobile{display:none!important;}}';
		}
	}

	ob_start();
	echo '<div class="skt-pp skt-pp-' . esc_attr( $uid ) . esc_attr( $hide_classes ) . '">';
	if ( '' !== $css ) {
		echo '<style>' . $css . '</style>'; // phpcs:ignore WordPress.Security.EscapeOutput -- scoped selector + literals only.
	}
	echo '<div class="skt-pp__price">';
	if ( ! empty( $a['enablePrefix'] ) && '' !== trim( (string) $a['prefixText'] ) ) {
		echo '<span class="skt-pp__prefix">' . esc_html( $a['prefixText'] ) . '</span>';
	}
	echo '<span class="skt-pp__amount">' . wp_kses_post( $price_html ) . '</span>';
	if ( ! empty( $a['enableSuffix'] ) && '' !== trim( (string) $a['suffixText'] ) ) {
		echo '<span class="skt-pp__suffix">' . esc_html( $a['suffixText'] ) . '</span>';
	}
	echo '</div>';
	echo '</div>';
	return ob_get_clean();
}

/**
 * Register the dynamic Woo Product Price block on the server.
 */
function skt_register_product_price_block() {
	if ( ! function_exists( 'register_block_type' ) ) {
		return;
	}
	register_block_type(
		'skt-blocks/product-price',
		array(
			'api_version'     => 3,
			'attributes'      => array(
				'uniqueId'                => array(
					'type'    => 'string',
					'default' => '',
				),
				'source'                  => array(
					'type'    => 'string',
					'default' => 'current',
				),
				'productId'               => array(
					'type'    => 'number',
					'default' => 0,
				),
				'enablePrefix'            => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'prefixText'              => array(
					'type'    => 'string',
					'default' => '',
				),
				'enableSuffix'            => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'suffixText'              => array(
					'type'    => 'string',
					'default' => '',
				),
				'salePosition'            => array(
					'type'    => 'string',
					'default' => 'default',
				),
				'contentAlign'            => array(
					'type'    => 'string',
					'default' => 'left',
				),
				'priceColor'              => array(
					'type'    => 'string',
					'default' => '',
				),
				'oldPriceColor'           => array(
					'type'    => 'string',
					'default' => '',
				),
				'salePriceColor'          => array(
					'type'    => 'string',
					'default' => '',
				),
				'prefixColor'             => array(
					'type'    => 'string',
					'default' => '',
				),
				'suffixColor'             => array(
					'type'    => 'string',
					'default' => '',
				),
				'priceBg'                 => array(
					'type'    => 'string',
					'default' => '',
				),
				'priceSize'               => array( 'type' => 'number' ),
				'priceSizeTablet'         => array( 'type' => 'number' ),
				'priceSizeMobile'         => array( 'type' => 'number' ),
				'salePriceSize'           => array( 'type' => 'number' ),
				'salePriceSizeTablet'     => array( 'type' => 'number' ),
				'salePriceSizeMobile'     => array( 'type' => 'number' ),
				'fontWeight'              => array(
					'type'    => 'string',
					'default' => '',
				),
				'priceBorderWidth'        => array(
					'type'    => 'number',
					'default' => 0,
				),
				'priceBorderWidthTablet'  => array( 'type' => 'number' ),
				'priceBorderWidthMobile'  => array( 'type' => 'number' ),
				'priceBorderColor'        => array(
					'type'    => 'string',
					'default' => '',
				),
				'priceBorderRadius'       => array(
					'type'    => 'number',
					'default' => 0,
				),
				'priceBorderRadiusTablet' => array( 'type' => 'number' ),
				'priceBorderRadiusMobile' => array( 'type' => 'number' ),
				'priceShadow'             => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'blockBg'                 => array(
					'type'    => 'string',
					'default' => '',
				),
				'blockPadding'            => array( 'type' => 'number' ),
				'blockPaddingTablet'      => array( 'type' => 'number' ),
				'blockPaddingMobile'      => array( 'type' => 'number' ),
				'blockMarginTop'          => array( 'type' => 'number' ),
				'blockMarginTopTablet'    => array( 'type' => 'number' ),
				'blockMarginTopMobile'    => array( 'type' => 'number' ),
				'blockMarginBottom'       => array( 'type' => 'number' ),
				'blockMarginBottomTablet' => array( 'type' => 'number' ),
				'blockMarginBottomMobile' => array( 'type' => 'number' ),
				'hideOnDesktop'           => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'hideOnTablet'            => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'hideOnMobile'            => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'hideLoggedIn'            => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'hideLoggedOut'           => array(
					'type'    => 'boolean',
					'default' => false,
				),
			),
			'render_callback' => 'skt_product_price_render',
		)
	);
}
add_action( 'init', 'skt_register_product_price_block' );


/*
=====================================================================
 * Woo Product Rating (skt-blocks/product-rating)
 * Dynamic block: star rating (average) + review count. Stars are rendered
 * with our own SVG overlay (empty row + clipped filled row) so shape, color
 * and size are fully controllable in later steps. Same safe pattern.
 * =====================================================================
 */

/**
 * SVG markup for one star row (5 stars). Shape is fixed to a star in Step 1;
 * later steps swap the path per the chosen shape.
 *
 * @param string $shape Star shape.
 */
function skt_pr_star_row( $shape = 'star' ) {
	$paths = array(
		'star'   => 'M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z',
		'heart'  => 'M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z',
		'thumb'  => 'M1 21h4V9H1v12zm22-11c0-1.1-.9-2-2-2h-6.31l.95-4.57.03-.32c0-.41-.17-.79-.44-1.06L14.17 1 7.59 7.59C7.22 7.95 7 8.45 7 9v10c0 1.1.9 2 2 2h9c.83 0 1.54-.5 1.84-1.22l3.02-7.05c.09-.23.14-.47.14-.73V10z',
		'circle' => 'M12 2a10 10 0 100 20 10 10 0 000-20z',
	);
	$d     = isset( $paths[ $shape ] ) ? $paths[ $shape ] : $paths['star'];
	$svg   = '<svg class="skt-pr__star" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="' . $d . '"/></svg>';
	return str_repeat( $svg, 5 );
}

/**
 * Woo Product Rating: server-side render.
 *
 * @param array $attributes Block attributes.
 */
function skt_product_rating_render( $attributes ) {
	$a = wp_parse_args(
		(array) $attributes,
		array(
			'uniqueId'                 => '',
			'source'                   => 'current',
			'productId'                => 0,
			'editorPreviewRating'      => true,
			'displayType'              => 'stars_count',
			'numberFormat'             => 'plain',
			'countFormat'              => 'paren',
			'reviewLabelSingular'      => 'review',
			'reviewLabelPlural'        => 'reviews',
			'noReviews'                => 'show',
			'noReviewsText'            => 'No reviews yet',
			'enablePrefix'             => false,
			'prefixText'               => '',
			'enableSuffix'             => false,
			'suffixText'               => '',
			'starShape'                => 'star',
			'ratingPrecision'          => 'exact',
			'starFilledColor'          => '',
			'starEmptyColor'           => '',
			'starSize'                 => 18,
			'starSizeTablet'           => null,
			'starSizeMobile'           => null,
			'starSpacing'              => 2,
			'starSpacingTablet'        => null,
			'starSpacingMobile'        => null,
			'contentAlign'             => 'left',
			'orientation'              => 'horizontal',
			'textColor'                => '',
			'textSize'                 => null,
			'textSizeTablet'           => null,
			'textSizeMobile'           => null,
			'itemGap'                  => 8,
			'itemGapTablet'            => null,
			'itemGapMobile'            => null,
			'clickable'                => false,
			'clickUrl'                 => '#reviews',
			'ratingBorderWidth'        => 0,
			'ratingBorderWidthTablet'  => null,
			'ratingBorderWidthMobile'  => null,
			'ratingBorderColor'        => '',
			'ratingBorderRadius'       => 0,
			'ratingBorderRadiusTablet' => null,
			'ratingBorderRadiusMobile' => null,
			'ratingShadow'             => false,
			'blockBg'                  => '',
			'blockPadding'             => null,
			'blockPaddingTablet'       => null,
			'blockPaddingMobile'       => null,
			'blockMarginTop'           => null,
			'blockMarginTopTablet'     => null,
			'blockMarginTopMobile'     => null,
			'blockMarginBottom'        => null,
			'blockMarginBottomTablet'  => null,
			'blockMarginBottomMobile'  => null,
			'hideOnDesktop'            => false,
			'hideOnTablet'             => false,
			'hideOnMobile'             => false,
			'hideLoggedIn'             => false,
			'hideLoggedOut'            => false,
		)
	);

	if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'wc_get_product' ) ) {
		if ( current_user_can( 'edit_posts' ) ) {
			return '<div class="skt-pr__notice">' . esc_html__( 'WooCommerce is required for the Product Rating block.', 'skt-blocks' ) . '</div>';
		}
		return '';
	}

	$is_editor = defined( 'REST_REQUEST' ) && REST_REQUEST;

	// Resolve which product to show.
	$pid = 0;
	if ( 'select' === $a['source'] ) {
		$pid = (int) $a['productId'];
		// Security: a low-privileged user (or the public front end) must not be able to
		// read an arbitrary product by ID. Only render a product that is published, or
		// one the current user is allowed to edit; otherwise refuse to expose its data.
		if ( $pid && 'publish' !== get_post_status( $pid ) && ! current_user_can( 'edit_post', $pid ) ) {
			$pid = 0;
		}
		// A published variation can belong to an unpublished product, so check the parent too.
		if ( $pid && 'product_variation' === get_post_type( $pid ) ) {
			$parent_id = wp_get_post_parent_id( $pid );
			if ( 'publish' !== get_post_status( $parent_id ) && ! current_user_can( 'edit_post', $parent_id ) ) {
				$pid = 0;
			}
		}
	} else {
		$pid = (int) get_the_ID();
		if ( 'product' !== get_post_type( $pid ) ) {
			$pid = 0;
			if ( $is_editor && function_exists( 'wc_get_products' ) ) {
				$latest = wc_get_products(
					array(
						'status'  => 'publish',
						'limit'   => 1,
						'orderby' => 'date',
						'order'   => 'DESC',
					)
				);
				if ( ! empty( $latest ) ) {
					$pid = $latest[0]->get_id();
				}
			}
		}
	}

	$product = $pid ? wc_get_product( $pid ) : false;
	if ( ! $product ) {
		if ( current_user_can( 'edit_posts' ) ) {
			$msg = ( 'current' === $a['source'] )
				? esc_html__( 'Shows the current product — place this on a single product page, or set Source to "Select a product".', 'skt-blocks' )
				: esc_html__( 'Please choose a product in the block settings.', 'skt-blocks' );
			return '<div class="skt-pr__notice">' . $msg . '</div>';
		}
		return '';
	}

	$uid     = $a['uniqueId'] ? preg_replace( '/[^a-zA-Z0-9_-]/', '', $a['uniqueId'] ) : 'x';
	$average = (float) $product->get_average_rating();
	$count   = (int) $product->get_review_count();

	// Editor preview: if the product has no rating yet, show a sample rating so
	// the star color / shape / precision are visible while editing. The front
	// end always uses the product's real rating. Can be turned off so the
	// editor matches the front end exactly.
	if ( $is_editor && $average <= 0 && ! empty( $a['editorPreviewRating'] ) ) {
		$average = 4.3;
	}

	// Rating precision controls how much of the stars are filled.
	$fill_avg = $average;
	if ( 'half' === $a['ratingPrecision'] ) {
		$fill_avg = round( $average * 2 ) / 2;
	} elseif ( 'full' === $a['ratingPrecision'] ) {
		$fill_avg = round( $average );
	}
	$fill = max( 0, min( 100, ( $fill_avg / 5 ) * 100 ) );

	// Logged-in / logged-out visibility (front end only; editor keeps it visible).
	if ( ! $is_editor ) {
		if ( ! empty( $a['hideLoggedIn'] ) && is_user_logged_in() ) {
			return '';
		}
		if ( ! empty( $a['hideLoggedOut'] ) && ! is_user_logged_in() ) {
			return '';
		}
	}

	// No reviews handling.
	if ( 0 === $count && ! $is_editor ) {
		if ( 'hide' === $a['noReviews'] ) {
			return '';
		}
	}
	if ( 0 === $count && 'text' === $a['noReviews'] ) {
		return '<div class="skt-pr skt-pr-' . esc_attr( $uid ) . '"><span class="skt-pr__noreviews">' . esc_html( $a['noReviewsText'] ) . '</span></div>';
	}

	$display     = in_array( $a['displayType'], array( 'stars', 'stars_number', 'stars_count', 'number' ), true ) ? $a['displayType'] : 'stars_count';
	$show_stars  = ( 'number' !== $display );
	$show_number = ( 'stars_number' === $display || 'number' === $display );
	$show_count  = ( 'stars_count' === $display );

	// Rating number text (e.g. 4.5 / 4.5/5 / 4.5 out of 5).
	$num = ( $average > 0 ) ? rtrim( rtrim( number_format( $average, 1, '.', '' ), '0' ), '.' ) : '0';
	if ( 'outof' === $a['numberFormat'] ) {
		$number_text = $num . '/5';
	} elseif ( 'outof_text' === $a['numberFormat'] ) {
		/* translators: %s: rating number out of 5. */
		$number_text = sprintf( esc_html__( '%s out of 5', 'skt-blocks' ), $num );
	} else {
		$number_text = $num;
	}

	// Review count text.
	$label = ( 1 === $count ) ? $a['reviewLabelSingular'] : $a['reviewLabelPlural'];
	if ( 'count_label' === $a['countFormat'] ) {
		$count_text = $count . ' ' . $label;
	} elseif ( 'based' === $a['countFormat'] ) {
		/* translators: 1: review count, 2: review label. */
		$count_text = sprintf( esc_html__( 'Based on %1$d %2$s', 'skt-blocks' ), $count, $label );
	} else {
		$count_text = '(' . $count . ')';
	}

	$shape = in_array( $a['starShape'], array( 'star', 'heart', 'thumb', 'circle' ), true ) ? $a['starShape'] : 'star';
	$row   = skt_pr_star_row( $shape );

	// ---- Star style (Step 3): colors, size, spacing (responsive) ----
	$sel      = '.skt-pr-' . $uid;
	$star_sel = $sel . ' .skt-pr__star';
	$rowsel   = $sel . ' .skt-pr__row';
	$css      = '';
	if ( $a['starFilledColor'] && sanitize_hex_color( $a['starFilledColor'] ) ) {
		$css .= $sel . ' .skt-pr__stars-filled{color:' . sanitize_hex_color( $a['starFilledColor'] ) . ';}';
	}
	if ( $a['starEmptyColor'] && sanitize_hex_color( $a['starEmptyColor'] ) ) {
		$css .= $sel . ' .skt-pr__stars-empty{color:' . sanitize_hex_color( $a['starEmptyColor'] ) . ';}';
	}
	$ssz  = ( null !== $a['starSize'] && '' !== $a['starSize'] ) ? max( 8, (int) $a['starSize'] ) : 18;
	$css .= $star_sel . '{width:' . $ssz . 'px;height:' . $ssz . 'px;}';
	if ( null !== $a['starSizeTablet'] && '' !== $a['starSizeTablet'] ) {
		$st   = max( 8, (int) $a['starSizeTablet'] );
		$css .= '@media (max-width:1024px){' . $star_sel . '{width:' . $st . 'px;height:' . $st . 'px;}}';
	}
	if ( null !== $a['starSizeMobile'] && '' !== $a['starSizeMobile'] ) {
		$sm   = max( 8, (int) $a['starSizeMobile'] );
		$css .= '@media (max-width:767px){' . $star_sel . '{width:' . $sm . 'px;height:' . $sm . 'px;}}';
	}
	$sgap = ( null !== $a['starSpacing'] && '' !== $a['starSpacing'] ) ? max( 0, (int) $a['starSpacing'] ) : 2;
	$css .= $rowsel . '{gap:' . $sgap . 'px;}';
	if ( null !== $a['starSpacingTablet'] && '' !== $a['starSpacingTablet'] ) {
		$css .= '@media (max-width:1024px){' . $rowsel . '{gap:' . max( 0, (int) $a['starSpacingTablet'] ) . 'px;}}';
	}
	if ( null !== $a['starSpacingMobile'] && '' !== $a['starSpacingMobile'] ) {
		$css .= '@media (max-width:767px){' . $rowsel . '{gap:' . max( 0, (int) $a['starSpacingMobile'] ) . 'px;}}';
	}

	// ---- Layout & text (Step 4): alignment, orientation, text color/size, item gap ----
	$rating_sel = $sel . ' .skt-pr__rating';
	$text_sel   = $sel . ' .skt-pr__count,' . $sel . ' .skt-pr__number,' . $sel . ' .skt-pr__prefix,' . $sel . ' .skt-pr__suffix';

	$align_map = array(
		'left'   => 'flex-start',
		'center' => 'center',
		'right'  => 'flex-end',
	);
	$align     = isset( $align_map[ $a['contentAlign'] ] ) ? $align_map[ $a['contentAlign'] ] : 'flex-start';
	$css      .= $sel . '{display:flex;justify-content:' . $align . ';}';

	if ( 'vertical' === $a['orientation'] ) {
		$css .= $rating_sel . '{flex-direction:column;align-items:' . $align . ';}';
	}

	$igap = ( null !== $a['itemGap'] && '' !== $a['itemGap'] ) ? max( 0, (int) $a['itemGap'] ) : 8;
	$css .= $rating_sel . '{gap:' . $igap . 'px;}';
	if ( null !== $a['itemGapTablet'] && '' !== $a['itemGapTablet'] ) {
		$css .= '@media (max-width:1024px){' . $rating_sel . '{gap:' . max( 0, (int) $a['itemGapTablet'] ) . 'px;}}';
	}
	if ( null !== $a['itemGapMobile'] && '' !== $a['itemGapMobile'] ) {
		$css .= '@media (max-width:767px){' . $rating_sel . '{gap:' . max( 0, (int) $a['itemGapMobile'] ) . 'px;}}';
	}

	if ( $a['textColor'] && sanitize_hex_color( $a['textColor'] ) ) {
		$css .= $text_sel . '{color:' . sanitize_hex_color( $a['textColor'] ) . ';}';
	}
	if ( null !== $a['textSize'] && '' !== $a['textSize'] ) {
		$css .= $text_sel . '{font-size:' . (int) $a['textSize'] . 'px;}';
	}
	if ( null !== $a['textSizeTablet'] && '' !== $a['textSizeTablet'] ) {
		$css .= '@media (max-width:1024px){' . $text_sel . '{font-size:' . (int) $a['textSizeTablet'] . 'px;}}';
	}
	if ( null !== $a['textSizeMobile'] && '' !== $a['textSizeMobile'] ) {
		$css .= '@media (max-width:767px){' . $text_sel . '{font-size:' . (int) $a['textSizeMobile'] . 'px;}}';
	}

	// ---- Border & shadow (Step 5): on the rating box (responsive px) ----
	$num   = function ( $v ) {
		return ( null !== $v && '' !== $v ) ? (int) $v : null;
	};
	$bw_d  = max( 0, (int) $a['ratingBorderWidth'] );
	$bw_t  = $num( $a['ratingBorderWidthTablet'] );
	$bw_m  = $num( $a['ratingBorderWidthMobile'] );
	$br_d  = max( 0, (int) $a['ratingBorderRadius'] );
	$br_t  = $num( $a['ratingBorderRadiusTablet'] );
	$br_m  = $num( $a['ratingBorderRadiusMobile'] );
	$bc    = ( $a['ratingBorderColor'] && sanitize_hex_color( $a['ratingBorderColor'] ) ) ? sanitize_hex_color( $a['ratingBorderColor'] ) : '#e0e0e0';
	$any_w = ( $bw_d > 0 ) || ( null !== $bw_t && $bw_t > 0 ) || ( null !== $bw_m && $bw_m > 0 );
	$any_r = ( $br_d > 0 ) || ( null !== $br_t && $br_t > 0 ) || ( null !== $br_m && $br_m > 0 );

	$box = '';
	if ( $any_w ) {
		$box .= 'border-style:solid;border-color:' . $bc . ';border-width:' . $bw_d . 'px;';
	}
	if ( $any_r ) {
		$box .= 'border-radius:' . $br_d . 'px;';
	}
	if ( $any_w || ! empty( $a['ratingShadow'] ) ) {
		$box .= 'padding:6px 12px;';
	}
	if ( ! empty( $a['ratingShadow'] ) ) {
		$box .= 'box-shadow:0 6px 18px rgba(0,0,0,0.12);';
	}
	if ( '' !== $box ) {
		$css .= $rating_sel . '{' . $box . '}';
	}
	$bt = '';
	if ( null !== $bw_t ) {
		$bt .= 'border-width:' . $bw_t . 'px;';
	}
	if ( null !== $br_t ) {
		$bt .= 'border-radius:' . $br_t . 'px;';
	}
	if ( '' !== $bt ) {
		$css .= '@media (max-width:1024px){' . $rating_sel . '{' . $bt . '}}';
	}
	$bm = '';
	if ( null !== $bw_m ) {
		$bm .= 'border-width:' . $bw_m . 'px;';
	}
	if ( null !== $br_m ) {
		$bm .= 'border-radius:' . $br_m . 'px;';
	}
	if ( '' !== $bm ) {
		$css .= '@media (max-width:767px){' . $rating_sel . '{' . $bm . '}}';
	}

	// Clickable rating -> link to reviews.
	$clickable   = ! empty( $a['clickable'] );
	$click_url   = $a['clickUrl'] ? $a['clickUrl'] : '#reviews';
	$rating_tag  = $clickable ? 'a' : 'div';
	$rating_attr = $clickable ? ' href="' . esc_url( $click_url ) . '"' : '';
	$rating_cls  = 'skt-pr__rating' . ( $clickable ? ' skt-pr__rating--link' : '' );

	// ---- Background: block background, padding, margin (responsive) ----
	$wrap = '';
	if ( $a['blockBg'] && sanitize_hex_color( $a['blockBg'] ) ) {
		$wrap .= 'background:' . sanitize_hex_color( $a['blockBg'] ) . ';';
	}
	if ( null !== $a['blockPadding'] && '' !== $a['blockPadding'] ) {
		$wrap .= 'padding:' . (int) $a['blockPadding'] . 'px;';
	}
	if ( null !== $a['blockMarginTop'] && '' !== $a['blockMarginTop'] ) {
		$wrap .= 'margin-top:' . (int) $a['blockMarginTop'] . 'px;';
	}
	if ( null !== $a['blockMarginBottom'] && '' !== $a['blockMarginBottom'] ) {
		$wrap .= 'margin-bottom:' . (int) $a['blockMarginBottom'] . 'px;';
	}
	if ( '' !== $wrap ) {
		$css .= $sel . '{' . $wrap . '}';
	}
	$wt = '';
	if ( null !== $a['blockPaddingTablet'] && '' !== $a['blockPaddingTablet'] ) {
		$wt .= 'padding:' . (int) $a['blockPaddingTablet'] . 'px;';
	}
	if ( null !== $a['blockMarginTopTablet'] && '' !== $a['blockMarginTopTablet'] ) {
		$wt .= 'margin-top:' . (int) $a['blockMarginTopTablet'] . 'px;';
	}
	if ( null !== $a['blockMarginBottomTablet'] && '' !== $a['blockMarginBottomTablet'] ) {
		$wt .= 'margin-bottom:' . (int) $a['blockMarginBottomTablet'] . 'px;';
	}
	if ( '' !== $wt ) {
		$css .= '@media (max-width:1024px){' . $sel . '{' . $wt . '}}';
	}
	$wm = '';
	if ( null !== $a['blockPaddingMobile'] && '' !== $a['blockPaddingMobile'] ) {
		$wm .= 'padding:' . (int) $a['blockPaddingMobile'] . 'px;';
	}
	if ( null !== $a['blockMarginTopMobile'] && '' !== $a['blockMarginTopMobile'] ) {
		$wm .= 'margin-top:' . (int) $a['blockMarginTopMobile'] . 'px;';
	}
	if ( null !== $a['blockMarginBottomMobile'] && '' !== $a['blockMarginBottomMobile'] ) {
		$wm .= 'margin-bottom:' . (int) $a['blockMarginBottomMobile'] . 'px;';
	}
	if ( '' !== $wm ) {
		$css .= '@media (max-width:767px){' . $sel . '{' . $wm . '}}';
	}

	// ---- Device visibility (front end only; editor keeps the block visible) ----
	$hide_classes = '';
	if ( ! $is_editor ) {
		if ( ! empty( $a['hideOnDesktop'] ) ) {
			$hide_classes .= ' skt-pr-hide-desktop';
			$css          .= '@media (min-width:1025px){' . $sel . '.skt-pr-hide-desktop{display:none!important;}}';
		}
		if ( ! empty( $a['hideOnTablet'] ) ) {
			$hide_classes .= ' skt-pr-hide-tablet';
			$css          .= '@media (min-width:768px) and (max-width:1024px){' . $sel . '.skt-pr-hide-tablet{display:none!important;}}';
		}
		if ( ! empty( $a['hideOnMobile'] ) ) {
			$hide_classes .= ' skt-pr-hide-mobile';
			$css          .= '@media (max-width:767px){' . $sel . '.skt-pr-hide-mobile{display:none!important;}}';
		}
	}

	ob_start();
	echo '<div class="skt-pr skt-pr-' . esc_attr( $uid ) . esc_attr( $hide_classes ) . '">';
	if ( '' !== $css ) {
		echo '<style>' . $css . '</style>'; // phpcs:ignore WordPress.Security.EscapeOutput -- scoped selector + integer/sanitized values only.
	}
	echo '<' . $rating_tag . ' class="' . esc_attr( $rating_cls ) . '"' . $rating_attr . '>'; // phpcs:ignore WordPress.Security.EscapeOutput -- tag literal, attr escaped.

	if ( ! empty( $a['enablePrefix'] ) && '' !== trim( (string) $a['prefixText'] ) ) {
		echo '<span class="skt-pr__prefix">' . esc_html( $a['prefixText'] ) . '</span>';
	}
	if ( $show_stars ) {
		echo '<div class="skt-pr__stars" style="--skt-pr-fill:' . esc_attr( $fill ) . '%">';
		echo '<div class="skt-pr__row skt-pr__stars-empty">' . $row . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- literal SVG.
		echo '<div class="skt-pr__row skt-pr__stars-filled">' . $row . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- literal SVG.
		echo '</div>';
	}
	if ( $show_number ) {
		echo '<span class="skt-pr__number">' . esc_html( $number_text ) . '</span>';
	}
	if ( $show_count ) {
		echo '<span class="skt-pr__count">' . esc_html( $count_text ) . '</span>';
	}
	if ( ! empty( $a['enableSuffix'] ) && '' !== trim( (string) $a['suffixText'] ) ) {
		echo '<span class="skt-pr__suffix">' . esc_html( $a['suffixText'] ) . '</span>';
	}

	echo '</' . $rating_tag . '>'; // phpcs:ignore WordPress.Security.EscapeOutput -- tag literal.
	echo '</div>';
	return ob_get_clean();
}

/**
 * Register the dynamic Woo Product Rating block on the server.
 */
function skt_register_product_rating_block() {
	if ( ! function_exists( 'register_block_type' ) ) {
		return;
	}
	register_block_type(
		'skt-blocks/product-rating',
		array(
			'api_version'     => 3,
			'attributes'      => array(
				'uniqueId'                 => array(
					'type'    => 'string',
					'default' => '',
				),
				'source'                   => array(
					'type'    => 'string',
					'default' => 'current',
				),
				'productId'                => array(
					'type'    => 'number',
					'default' => 0,
				),
				'editorPreviewRating'      => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'displayType'              => array(
					'type'    => 'string',
					'default' => 'stars_count',
				),
				'numberFormat'             => array(
					'type'    => 'string',
					'default' => 'plain',
				),
				'countFormat'              => array(
					'type'    => 'string',
					'default' => 'paren',
				),
				'reviewLabelSingular'      => array(
					'type'    => 'string',
					'default' => 'review',
				),
				'reviewLabelPlural'        => array(
					'type'    => 'string',
					'default' => 'reviews',
				),
				'noReviews'                => array(
					'type'    => 'string',
					'default' => 'show',
				),
				'noReviewsText'            => array(
					'type'    => 'string',
					'default' => 'No reviews yet',
				),
				'enablePrefix'             => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'prefixText'               => array(
					'type'    => 'string',
					'default' => '',
				),
				'enableSuffix'             => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'suffixText'               => array(
					'type'    => 'string',
					'default' => '',
				),
				'starShape'                => array(
					'type'    => 'string',
					'default' => 'star',
				),
				'ratingPrecision'          => array(
					'type'    => 'string',
					'default' => 'exact',
				),
				'starFilledColor'          => array(
					'type'    => 'string',
					'default' => '',
				),
				'starEmptyColor'           => array(
					'type'    => 'string',
					'default' => '',
				),
				'starSize'                 => array(
					'type'    => 'number',
					'default' => 18,
				),
				'starSizeTablet'           => array( 'type' => 'number' ),
				'starSizeMobile'           => array( 'type' => 'number' ),
				'starSpacing'              => array(
					'type'    => 'number',
					'default' => 2,
				),
				'starSpacingTablet'        => array( 'type' => 'number' ),
				'starSpacingMobile'        => array( 'type' => 'number' ),
				'contentAlign'             => array(
					'type'    => 'string',
					'default' => 'left',
				),
				'orientation'              => array(
					'type'    => 'string',
					'default' => 'horizontal',
				),
				'textColor'                => array(
					'type'    => 'string',
					'default' => '',
				),
				'textSize'                 => array( 'type' => 'number' ),
				'textSizeTablet'           => array( 'type' => 'number' ),
				'textSizeMobile'           => array( 'type' => 'number' ),
				'itemGap'                  => array(
					'type'    => 'number',
					'default' => 8,
				),
				'itemGapTablet'            => array( 'type' => 'number' ),
				'itemGapMobile'            => array( 'type' => 'number' ),
				'clickable'                => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'clickUrl'                 => array(
					'type'    => 'string',
					'default' => '#reviews',
				),
				'ratingBorderWidth'        => array(
					'type'    => 'number',
					'default' => 0,
				),
				'ratingBorderWidthTablet'  => array( 'type' => 'number' ),
				'ratingBorderWidthMobile'  => array( 'type' => 'number' ),
				'ratingBorderColor'        => array(
					'type'    => 'string',
					'default' => '',
				),
				'ratingBorderRadius'       => array(
					'type'    => 'number',
					'default' => 0,
				),
				'ratingBorderRadiusTablet' => array( 'type' => 'number' ),
				'ratingBorderRadiusMobile' => array( 'type' => 'number' ),
				'ratingShadow'             => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'blockBg'                  => array(
					'type'    => 'string',
					'default' => '',
				),
				'blockPadding'             => array( 'type' => 'number' ),
				'blockPaddingTablet'       => array( 'type' => 'number' ),
				'blockPaddingMobile'       => array( 'type' => 'number' ),
				'blockMarginTop'           => array( 'type' => 'number' ),
				'blockMarginTopTablet'     => array( 'type' => 'number' ),
				'blockMarginTopMobile'     => array( 'type' => 'number' ),
				'blockMarginBottom'        => array( 'type' => 'number' ),
				'blockMarginBottomTablet'  => array( 'type' => 'number' ),
				'blockMarginBottomMobile'  => array( 'type' => 'number' ),
				'hideOnDesktop'            => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'hideOnTablet'             => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'hideOnMobile'             => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'hideLoggedIn'             => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'hideLoggedOut'            => array(
					'type'    => 'boolean',
					'default' => false,
				),
			),
			'render_callback' => 'skt_product_rating_render',
		)
	);
}
add_action( 'init', 'skt_register_product_rating_block' );


/*
=====================================================================
 * Woo Product Carousel (skt-blocks/product-carousel)
 * Dynamic product slider. Step 1: query + cards (image/title/price) in a
 * horizontal track. Carousel controls (arrows/dots/autoplay) come next.
 * =====================================================================
 */

/**
 * Build WP_Query args for the Product Carousel.
 *
 * @param array $a Block attributes.
 */
function skt_pc_query_args( $a ) {
	$count = max( 1, (int) $a['productsCount'] );
	$order = ( 'ASC' === strtoupper( $a['order'] ) ) ? 'ASC' : 'DESC';

	$args = array(
		'post_type'           => 'product',
		'post_status'         => 'publish',
		'posts_per_page'      => $count,
		'offset'              => max( 0, (int) $a['offset'] ),
		'order'               => $order,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);

	switch ( $a['orderBy'] ) {
		case 'title':
			$args['orderby'] = 'title';
			break;
		case 'price':
			$args['orderby']  = 'meta_value_num';
			$args['meta_key'] = '_price'; // phpcs:ignore WordPress.DB.SlowDBQuery
			break;
		case 'popularity':
			$args['orderby']  = 'meta_value_num';
			$args['meta_key'] = 'total_sales'; // phpcs:ignore WordPress.DB.SlowDBQuery
			break;
		case 'rating':
			$args['orderby']  = 'meta_value_num';
			$args['meta_key'] = '_wc_average_rating'; // phpcs:ignore WordPress.DB.SlowDBQuery
			break;
		case 'menu_order':
			$args['orderby'] = 'menu_order title';
			break;
		case 'rand':
			$args['orderby'] = 'rand';
			break;
		default:
			$args['orderby'] = 'date';
	}

	$tax_query = array();
	$cats      = array_filter( array_map( 'intval', (array) $a['categories'] ) );
	$tags      = array_filter( array_map( 'intval', (array) $a['tags'] ) );
	if ( $cats ) {
		$tax_query[] = array(
			'taxonomy' => 'product_cat',
			'field'    => 'term_id',
			'terms'    => $cats,
		);
	}
	if ( $tags ) {
		$tax_query[] = array(
			'taxonomy' => 'product_tag',
			'field'    => 'term_id',
			'terms'    => $tags,
		);
	}
	if ( count( $tax_query ) > 1 ) {
		$tax_query['relation'] = 'AND';
	}
	if ( $tax_query ) {
		$args['tax_query'] = $tax_query; // phpcs:ignore WordPress.DB.SlowDBQuery
	}

	return $args;
}

/**
 * Render the carousel slides (one card per product): image + title + price.
 *
 * @param array $a     Block attributes.
 * @param array $posts Posts to show.
 */
function skt_pc_render_slides( $a, $posts ) {
	if ( empty( $posts ) ) {
		return '';
	}
	$prev_global   = isset( $GLOBALS['product'] ) ? $GLOBALS['product'] : null;
	$allowed_sizes = array( 'woocommerce_thumbnail', 'woocommerce_single', 'medium', 'large', 'full' );
	$img_size      = in_array( $a['imageSize'], $allowed_sizes, true ) ? $a['imageSize'] : 'woocommerce_thumbnail';
	$sale_align    = ( 'right' === $a['saleAlign'] ) ? 'right' : 'left';

	ob_start();
	foreach ( $posts as $the_post ) {
		$product = wc_get_product( $the_post->ID );
		if ( ! $product ) {
			continue;
		}
		$GLOBALS['product'] = $product;
		$link               = get_permalink( $product->get_id() );

		echo '<div class="skt-pc__slide">';

		echo '<a class="skt-pc__image" href="' . esc_url( $link ) . '">';
		echo wp_kses_post( $product->get_image( $img_size ) );
		if ( ! empty( $a['showSaleBadge'] ) && $product->is_on_sale() ) {
			echo '<span class="skt-pc__sale skt-pc__sale--' . esc_attr( $sale_align ) . '">' . esc_html( $a['saleText'] ) . '</span>';
		}
		echo '</a>';

		echo '<div class="skt-pc__body">';

		if ( ! empty( $a['titleLink'] ) ) {
			echo '<h3 class="skt-pc__title"><a href="' . esc_url( $link ) . '">' . esc_html( $product->get_name() ) . '</a></h3>';
		} else {
			echo '<h3 class="skt-pc__title">' . esc_html( $product->get_name() ) . '</h3>';
		}

		if ( ! empty( $a['showRating'] ) && function_exists( 'wc_get_rating_html' ) ) {
			echo '<div class="skt-pc__rating">' . wp_kses_post( wc_get_rating_html( $product->get_average_rating() ) ) . '</div>';
		}

		if ( ! empty( $a['showPrice'] ) ) {
			echo '<div class="skt-pc__price">' . wp_kses_post( $product->get_price_html() ) . '</div>';
		}

		if ( ! empty( $a['showAddToCart'] ) && function_exists( 'woocommerce_template_loop_add_to_cart' ) ) {
			$cart_filter = null;
			if ( '' !== trim( (string) $a['cartText'] ) ) {
				$cart_text   = $a['cartText'];
				$cart_filter = function () use ( $cart_text ) {
					return $cart_text;
				};
				add_filter( 'woocommerce_product_add_to_cart_text', $cart_filter, 99 );
			}
			echo '<div class="skt-pc__cart">';
			woocommerce_template_loop_add_to_cart();
			echo '</div>';
			if ( $cart_filter ) {
				remove_filter( 'woocommerce_product_add_to_cart_text', $cart_filter, 99 );
			}
		}

		echo '</div>'; // .skt-pc__body
		echo '</div>'; // .skt-pc__slide
	}
	$GLOBALS['product'] = $prev_global;
	return ob_get_clean();
}

/**
 * Woo Product Carousel: server-side render.
 *
 * @param array $attributes Block attributes.
 */
function skt_product_carousel_render( $attributes ) {
	$a = wp_parse_args(
		(array) $attributes,
		array(
			'uniqueId'                => '',
			'productsCount'           => 8,
			'offset'                  => 0,
			'orderBy'                 => 'date',
			'order'                   => 'DESC',
			'categories'              => array(),
			'tags'                    => array(),
			'slidesToShow'            => 4,
			'slidesToShowTablet'      => 2,
			'slidesToShowMobile'      => 1,
			'slidesToScroll'          => 1,
			'slidesGap'               => 20,
			'slidesGapTablet'         => null,
			'slidesGapMobile'         => null,
			'showArrows'              => true,
			'showDots'                => true,
			'autoplay'                => false,
			'autoplaySpeed'           => 3000,
			'loop'                    => true,
			'pauseOnHover'            => true,
			'equalHeight'             => true,
			'draggable'               => true,
			'imageSize'               => 'woocommerce_thumbnail',
			'titleLink'               => true,
			'showPrice'               => true,
			'showRating'              => false,
			'showAddToCart'           => true,
			'cartText'                => '',
			'showSaleBadge'           => false,
			'saleText'                => 'Sale',
			'saleAlign'               => 'left',
			'cardBg'                  => '',
			'cardBgHover'             => '',
			'cardBorderWidth'         => 1,
			'cardBorderWidthTablet'   => null,
			'cardBorderWidthMobile'   => null,
			'cardBorderColor'         => '',
			'cardBorderColorHover'    => '',
			'cardBorderRadius'        => 8,
			'cardBorderRadiusTablet'  => null,
			'cardBorderRadiusMobile'  => null,
			'cardShadow'              => false,
			'cardShadowHover'         => false,
			'contentAlign'            => 'left',
			'contentBg'               => '',
			'contentPadding'          => 14,
			'contentPaddingTablet'    => null,
			'contentPaddingMobile'    => null,
			'titleColor'              => '',
			'titleColorHover'         => '',
			'titleSize'               => 16,
			'titleSizeTablet'         => null,
			'titleSizeMobile'         => null,
			'priceColor'              => '',
			'priceSize'               => 15,
			'priceSizeTablet'         => null,
			'priceSizeMobile'         => null,
			'ratingStarColor'         => '',
			'ratingSize'              => 14,
			'ratingSizeTablet'        => null,
			'ratingSizeMobile'        => null,
			'btnTextColor'            => '',
			'btnTextHover'            => '',
			'btnBg'                   => '',
			'btnBgHover'              => '',
			'btnSize'                 => 14,
			'btnSizeTablet'           => null,
			'btnSizeMobile'           => null,
			'btnRadius'               => 4,
			'btnRadiusTablet'         => null,
			'btnRadiusMobile'         => null,
			'btnPadV'                 => 10,
			'btnPadVTablet'           => null,
			'btnPadVMobile'           => null,
			'btnPadH'                 => 16,
			'btnPadHTablet'           => null,
			'btnPadHMobile'           => null,
			'badgeColor'              => '',
			'badgeBg'                 => '',
			'badgeSize'               => 12,
			'badgeSizeTablet'         => null,
			'badgeSizeMobile'         => null,
			'badgeRadius'             => 3,
			'badgeRadiusTablet'       => null,
			'badgeRadiusMobile'       => null,
			'arrowColor'              => '',
			'arrowBg'                 => '',
			'arrowColorHover'         => '',
			'arrowBgHover'            => '',
			'arrowSize'               => 38,
			'arrowSizeTablet'         => null,
			'arrowSizeMobile'         => null,
			'dotColor'                => '',
			'dotActiveColor'          => '',
			'dotSize'                 => 9,
			'dotSizeTablet'           => null,
			'dotSizeMobile'           => null,
			'blockBg'                 => '',
			'blockPadding'            => null,
			'blockPaddingTablet'      => null,
			'blockPaddingMobile'      => null,
			'blockMarginTop'          => null,
			'blockMarginTopTablet'    => null,
			'blockMarginTopMobile'    => null,
			'blockMarginBottom'       => null,
			'blockMarginBottomTablet' => null,
			'blockMarginBottomMobile' => null,
			'hideOnDesktop'           => false,
			'hideOnTablet'            => false,
			'hideOnMobile'            => false,
			'hideLoggedIn'            => false,
			'hideLoggedOut'           => false,
		)
	);

	if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'wc_get_product' ) ) {
		if ( current_user_can( 'edit_posts' ) ) {
			return '<div class="skt-pc__notice">' . esc_html__( 'WooCommerce is required for the Product Carousel block.', 'skt-blocks' ) . '</div>';
		}
		return '';
	}

	$is_editor = defined( 'REST_REQUEST' ) && REST_REQUEST;

	// Logged-in / logged-out visibility (front end only; editor keeps it visible).
	if ( ! $is_editor ) {
		if ( ! empty( $a['hideLoggedIn'] ) && is_user_logged_in() ) {
			return '';
		}
		if ( ! empty( $a['hideLoggedOut'] ) && ! is_user_logged_in() ) {
			return '';
		}
	}

	$uid   = $a['uniqueId'] ? preg_replace( '/[^a-zA-Z0-9_-]/', '', $a['uniqueId'] ) : 'x';
	$query = new WP_Query( skt_pc_query_args( $a ) );

	if ( ! $query->have_posts() ) {
		if ( current_user_can( 'edit_posts' ) ) {
			return '<div class="skt-pc__notice">' . esc_html__( 'No products found for this query.', 'skt-blocks' ) . '</div>';
		}
		return '';
	}

	$slides = skt_pc_render_slides( $a, $query->posts );
	wp_reset_postdata();

	// Carousel config -> data attributes read by the front-end slider JS.
	$data  = ' data-slides="' . (int) max( 1, $a['slidesToShow'] ) . '"';
	$data .= ' data-slides-tablet="' . (int) max( 1, $a['slidesToShowTablet'] ) . '"';
	$data .= ' data-slides-mobile="' . (int) max( 1, $a['slidesToShowMobile'] ) . '"';
	$data .= ' data-scroll="' . (int) max( 1, $a['slidesToScroll'] ) . '"';
	$data .= ' data-gap="' . (int) max( 0, $a['slidesGap'] ) . '"';
	if ( null !== $a['slidesGapTablet'] && '' !== $a['slidesGapTablet'] ) {
		$data .= ' data-gap-tablet="' . (int) max( 0, $a['slidesGapTablet'] ) . '"';
	}
	if ( null !== $a['slidesGapMobile'] && '' !== $a['slidesGapMobile'] ) {
		$data .= ' data-gap-mobile="' . (int) max( 0, $a['slidesGapMobile'] ) . '"';
	}
	$data .= ' data-autoplay="' . ( ! empty( $a['autoplay'] ) ? '1' : '0' ) . '"';
	$data .= ' data-speed="' . (int) max( 1000, $a['autoplaySpeed'] ) . '"';
	$data .= ' data-loop="' . ( ! empty( $a['loop'] ) ? '1' : '0' ) . '"';
	$data .= ' data-pause="' . ( ! empty( $a['pauseOnHover'] ) ? '1' : '0' ) . '"';
	$data .= ' data-drag="' . ( ! empty( $a['draggable'] ) ? '1' : '0' ) . '"';

	$wrap_cls = 'skt-pc skt-pc-' . $uid;
	if ( ! empty( $a['equalHeight'] ) ) {
		$wrap_cls .= ' skt-pc--equal';
	}

	// ---- Card + content styling (Step 4): scoped <style> ----
	$num  = function ( $v ) {
		return ( null !== $v && '' !== $v ) ? (int) $v : null;
	};
	$sel  = '.skt-pc-' . $uid;
	$card = $sel . ' .skt-pc__slide';
	$body = $sel . ' .skt-pc__body';
	$css  = '';

	// Card background + border + radius + shadow.
	$cbw_d = max( 0, (int) $a['cardBorderWidth'] );
	$cbr_d = max( 0, (int) $a['cardBorderRadius'] );
	$cbc   = ( $a['cardBorderColor'] && sanitize_hex_color( $a['cardBorderColor'] ) ) ? sanitize_hex_color( $a['cardBorderColor'] ) : '#eaeaea';
	$box   = 'border-style:solid;border-color:' . $cbc . ';border-width:' . $cbw_d . 'px;border-radius:' . $cbr_d . 'px;';
	if ( $a['cardBg'] && sanitize_hex_color( $a['cardBg'] ) ) {
		$box .= 'background:' . sanitize_hex_color( $a['cardBg'] ) . ';';
	}
	if ( ! empty( $a['cardShadow'] ) ) {
		$box .= 'box-shadow:0 6px 18px rgba(0,0,0,0.10);';
	}
	$box .= 'transition:box-shadow .2s ease,border-color .2s ease,background .2s ease;';
	$css .= $card . '{' . $box . '}';

	// Card border width/radius responsive.
	$ct = '';
	if ( null !== $num( $a['cardBorderWidthTablet'] ) ) {
		$ct .= 'border-width:' . $num( $a['cardBorderWidthTablet'] ) . 'px;';
	}
	if ( null !== $num( $a['cardBorderRadiusTablet'] ) ) {
		$ct .= 'border-radius:' . $num( $a['cardBorderRadiusTablet'] ) . 'px;';
	}
	if ( '' !== $ct ) {
		$css .= '@media (max-width:1024px){' . $card . '{' . $ct . '}}';
	}
	$cm = '';
	if ( null !== $num( $a['cardBorderWidthMobile'] ) ) {
		$cm .= 'border-width:' . $num( $a['cardBorderWidthMobile'] ) . 'px;';
	}
	if ( null !== $num( $a['cardBorderRadiusMobile'] ) ) {
		$cm .= 'border-radius:' . $num( $a['cardBorderRadiusMobile'] ) . 'px;';
	}
	if ( '' !== $cm ) {
		$css .= '@media (max-width:767px){' . $card . '{' . $cm . '}}';
	}

	// Card hover.
	$hover = '';
	if ( $a['cardBgHover'] && sanitize_hex_color( $a['cardBgHover'] ) ) {
		$hover .= 'background:' . sanitize_hex_color( $a['cardBgHover'] ) . ';';
	}
	if ( $a['cardBorderColorHover'] && sanitize_hex_color( $a['cardBorderColorHover'] ) ) {
		$hover .= 'border-color:' . sanitize_hex_color( $a['cardBorderColorHover'] ) . ';';
	}
	if ( ! empty( $a['cardShadowHover'] ) ) {
		$hover .= 'box-shadow:0 12px 30px rgba(0,0,0,0.16);';
	}
	if ( '' !== $hover ) {
		$css .= $card . ':hover{' . $hover . '}';
	}

	// Content: alignment, background, padding (responsive).
	$align = in_array( $a['contentAlign'], array( 'left', 'center', 'right' ), true ) ? $a['contentAlign'] : 'left';
	$bcss  = 'text-align:' . $align . ';';
	if ( $a['contentBg'] && sanitize_hex_color( $a['contentBg'] ) ) {
		$bcss .= 'background:' . sanitize_hex_color( $a['contentBg'] ) . ';';
	}
	$bcss .= 'padding:' . max( 0, (int) $a['contentPadding'] ) . 'px;';
	$css  .= $body . '{' . $bcss . '}';
	if ( null !== $num( $a['contentPaddingTablet'] ) ) {
		$css .= '@media (max-width:1024px){' . $body . '{padding:' . $num( $a['contentPaddingTablet'] ) . 'px;}}';
	}
	if ( null !== $num( $a['contentPaddingMobile'] ) ) {
		$css .= '@media (max-width:767px){' . $body . '{padding:' . $num( $a['contentPaddingMobile'] ) . 'px;}}';
	}

	// ---- Element styling (Step 5): title, price, rating, button, badge, arrows, dots ----
	$hex = function ( $v ) {
		return ( $v && sanitize_hex_color( $v ) ) ? sanitize_hex_color( $v ) : null;
	};
	$fs  = function ( $s, $d, $t, $m ) use ( &$css ) {
		if ( null !== $d ) {
			$css .= $s . '{font-size:' . (int) $d . 'px;}';
		}
		if ( null !== $t ) {
			$css .= '@media (max-width:1024px){' . $s . '{font-size:' . (int) $t . 'px;}}';
		}
		if ( null !== $m ) {
			$css .= '@media (max-width:767px){' . $s . '{font-size:' . (int) $m . 'px;}}';
		}
	};
	$sz  = function ( $s, $d, $t, $m, $svg_ratio = 0 ) use ( &$css ) {
		$emit = function ( $sel2, $val ) use ( $svg_ratio ) {
			$r = $sel2 . '{width:' . $val . 'px;height:' . $val . 'px;}';
			if ( $svg_ratio > 0 ) {
				$sv = (int) round( $val * $svg_ratio );
				$r .= $sel2 . ' svg{width:' . $sv . 'px;height:' . $sv . 'px;}';
			}
			return $r;
		};
		if ( null !== $d ) {
			$css .= $emit( $s, (int) $d );
		}
		if ( null !== $t ) {
			$css .= '@media (max-width:1024px){' . $emit( $s, (int) $t ) . '}';
		}
		if ( null !== $m ) {
			$css .= '@media (max-width:767px){' . $emit( $s, (int) $m ) . '}';
		}
	};

	// Title.
	$title_sel = $sel . ' .skt-pc__title, ' . $sel . ' .skt-pc__title a';
	if ( $hex( $a['titleColor'] ) ) {
		$css .= $title_sel . '{color:' . $hex( $a['titleColor'] ) . ';}';
	}
	if ( $hex( $a['titleColorHover'] ) ) {
		$css .= $sel . ' .skt-pc__title a:hover{color:' . $hex( $a['titleColorHover'] ) . ';}';
	}
	$fs( $sel . ' .skt-pc__title', (int) $a['titleSize'], $num( $a['titleSizeTablet'] ), $num( $a['titleSizeMobile'] ) );

	// Price.
	if ( $hex( $a['priceColor'] ) ) {
		$css .= $sel . ' .skt-pc__price,' . $sel . ' .skt-pc__price .amount{color:' . $hex( $a['priceColor'] ) . ';}';
	}
	$fs( $sel . ' .skt-pc__price', (int) $a['priceSize'], $num( $a['priceSizeTablet'] ), $num( $a['priceSizeMobile'] ) );

	// Rating (WooCommerce font-based stars).
	if ( $hex( $a['ratingStarColor'] ) ) {
		$css .= $sel . ' .skt-pc__rating .star-rating span{color:' . $hex( $a['ratingStarColor'] ) . ';}';
	}
	$fs( $sel . ' .skt-pc__rating .star-rating', (int) $a['ratingSize'], $num( $a['ratingSizeTablet'] ), $num( $a['ratingSizeMobile'] ) );

	// Add to Cart button.
	$btn = $sel . ' .skt-pc__cart .button';
	$bst = '';
	if ( $hex( $a['btnTextColor'] ) ) {
		$bst .= 'color:' . $hex( $a['btnTextColor'] ) . ';';
	}
	if ( $hex( $a['btnBg'] ) ) {
		$bst .= 'background-color:' . $hex( $a['btnBg'] ) . ';';
	}
	$bst .= 'border-radius:' . max( 0, (int) $a['btnRadius'] ) . 'px;';
	$bst .= 'padding:' . max( 0, (int) $a['btnPadV'] ) . 'px ' . max( 0, (int) $a['btnPadH'] ) . 'px;';
	$css .= $btn . '{' . $bst . '}';
	$fs( $btn, (int) $a['btnSize'], $num( $a['btnSizeTablet'] ), $num( $a['btnSizeMobile'] ) );
	// Button radius + padding (responsive).
	foreach ( array(
		'Tablet' => '1024',
		'Mobile' => '767',
	) as $csfx => $cbp ) {
		$bq = '';
		if ( null !== $num( $a[ 'btnRadius' . $csfx ] ) ) {
			$bq .= 'border-radius:' . max( 0, (int) $a[ 'btnRadius' . $csfx ] ) . 'px;';
		}
		if ( null !== $num( $a[ 'btnPadV' . $csfx ] ) ) {
			$pv  = max( 0, (int) $a[ 'btnPadV' . $csfx ] );
			$bq .= 'padding-top:' . $pv . 'px;padding-bottom:' . $pv . 'px;';
		}
		if ( null !== $num( $a[ 'btnPadH' . $csfx ] ) ) {
			$ph  = max( 0, (int) $a[ 'btnPadH' . $csfx ] );
			$bq .= 'padding-left:' . $ph . 'px;padding-right:' . $ph . 'px;';
		}
		if ( '' !== $bq ) {
			$css .= '@media (max-width:' . $cbp . 'px){' . $btn . '{' . $bq . '}}';
		}
	}
	$bh = '';
	if ( $hex( $a['btnTextHover'] ) ) {
		$bh .= 'color:' . $hex( $a['btnTextHover'] ) . ';';
	}
	if ( $hex( $a['btnBgHover'] ) ) {
		$bh .= 'background-color:' . $hex( $a['btnBgHover'] ) . ';';
	}
	if ( '' !== $bh ) {
		$css .= $btn . ':hover{' . $bh . '}';
	}

	// Sale badge.
	$bdg = $sel . ' .skt-pc__sale';
	$bds = '';
	if ( $hex( $a['badgeColor'] ) ) {
		$bds .= 'color:' . $hex( $a['badgeColor'] ) . ';';
	}
	if ( $hex( $a['badgeBg'] ) ) {
		$bds .= 'background:' . $hex( $a['badgeBg'] ) . ';';
	}
	$bds .= 'border-radius:' . max( 0, (int) $a['badgeRadius'] ) . 'px;';
	$css .= $bdg . '{' . $bds . '}';
	$fs( $bdg, (int) $a['badgeSize'], $num( $a['badgeSizeTablet'] ), $num( $a['badgeSizeMobile'] ) );
	// Badge radius (responsive).
	foreach ( array(
		'Tablet' => '1024',
		'Mobile' => '767',
	) as $csfx => $cbp ) {
		if ( null !== $num( $a[ 'badgeRadius' . $csfx ] ) ) {
			$css .= '@media (max-width:' . $cbp . 'px){' . $bdg . '{border-radius:' . max( 0, (int) $a[ 'badgeRadius' . $csfx ] ) . 'px;}}';
		}
	}

	// Arrows.
	$arr = $sel . ' .skt-pc__arrow';
	$ast = '';
	if ( $hex( $a['arrowColor'] ) ) {
		$ast .= 'color:' . $hex( $a['arrowColor'] ) . ';';
	}
	if ( $hex( $a['arrowBg'] ) ) {
		$ast .= 'background:' . $hex( $a['arrowBg'] ) . ';';
	}
	if ( '' !== $ast ) {
		$css .= $arr . '{' . $ast . '}';
	}
	$sz( $arr, (int) $a['arrowSize'], $num( $a['arrowSizeTablet'] ), $num( $a['arrowSizeMobile'] ), 0.52 );
	$ah = '';
	if ( $hex( $a['arrowColorHover'] ) ) {
		$ah .= 'color:' . $hex( $a['arrowColorHover'] ) . ';';
	}
	if ( $hex( $a['arrowBgHover'] ) ) {
		$ah .= 'background:' . $hex( $a['arrowBgHover'] ) . ';';
	}
	if ( '' !== $ah ) {
		$css .= $arr . ':hover{' . $ah . '}';
	}

	// Dots.
	$dot = $sel . ' .skt-pc__dot';
	if ( $hex( $a['dotColor'] ) ) {
		$css .= $dot . '{background:' . $hex( $a['dotColor'] ) . ';}';
	}
	if ( $hex( $a['dotActiveColor'] ) ) {
		$css .= $dot . '.is-active{background:' . $hex( $a['dotActiveColor'] ) . ';}';
	}
	$sz( $dot, (int) $a['dotSize'], $num( $a['dotSizeTablet'] ), $num( $a['dotSizeMobile'] ) );

	// ---- Background: block background, padding, margin (responsive) ----
	$wrapcss = '';
	if ( $hex( $a['blockBg'] ) ) {
		$wrapcss .= 'background:' . $hex( $a['blockBg'] ) . ';';
	}
	if ( null !== $num( $a['blockPadding'] ) ) {
		$wrapcss .= 'padding:' . $num( $a['blockPadding'] ) . 'px;';
	}
	if ( null !== $num( $a['blockMarginTop'] ) ) {
		$wrapcss .= 'margin-top:' . $num( $a['blockMarginTop'] ) . 'px;';
	}
	if ( null !== $num( $a['blockMarginBottom'] ) ) {
		$wrapcss .= 'margin-bottom:' . $num( $a['blockMarginBottom'] ) . 'px;';
	}
	if ( '' !== $wrapcss ) {
		$css .= $sel . '{' . $wrapcss . '}';
	}
	$wtab = '';
	if ( null !== $num( $a['blockPaddingTablet'] ) ) {
		$wtab .= 'padding:' . $num( $a['blockPaddingTablet'] ) . 'px;';
	}
	if ( null !== $num( $a['blockMarginTopTablet'] ) ) {
		$wtab .= 'margin-top:' . $num( $a['blockMarginTopTablet'] ) . 'px;';
	}
	if ( null !== $num( $a['blockMarginBottomTablet'] ) ) {
		$wtab .= 'margin-bottom:' . $num( $a['blockMarginBottomTablet'] ) . 'px;';
	}
	if ( '' !== $wtab ) {
		$css .= '@media (max-width:1024px){' . $sel . '{' . $wtab . '}}';
	}
	$wmob = '';
	if ( null !== $num( $a['blockPaddingMobile'] ) ) {
		$wmob .= 'padding:' . $num( $a['blockPaddingMobile'] ) . 'px;';
	}
	if ( null !== $num( $a['blockMarginTopMobile'] ) ) {
		$wmob .= 'margin-top:' . $num( $a['blockMarginTopMobile'] ) . 'px;';
	}
	if ( null !== $num( $a['blockMarginBottomMobile'] ) ) {
		$wmob .= 'margin-bottom:' . $num( $a['blockMarginBottomMobile'] ) . 'px;';
	}
	if ( '' !== $wmob ) {
		$css .= '@media (max-width:767px){' . $sel . '{' . $wmob . '}}';
	}

	// ---- Device visibility (front end only; editor keeps the block visible) ----
	if ( ! $is_editor ) {
		if ( ! empty( $a['hideOnDesktop'] ) ) {
			$wrap_cls .= ' skt-pc-hide-desktop';
			$css      .= '@media (min-width:1025px){' . $sel . '.skt-pc-hide-desktop{display:none!important;}}';
		}
		if ( ! empty( $a['hideOnTablet'] ) ) {
			$wrap_cls .= ' skt-pc-hide-tablet';
			$css      .= '@media (min-width:768px) and (max-width:1024px){' . $sel . '.skt-pc-hide-tablet{display:none!important;}}';
		}
		if ( ! empty( $a['hideOnMobile'] ) ) {
			$wrap_cls .= ' skt-pc-hide-mobile';
			$css      .= '@media (max-width:767px){' . $sel . '.skt-pc-hide-mobile{display:none!important;}}';
		}
	}

	ob_start();
	echo '<div class="' . esc_attr( $wrap_cls ) . '"' . $data . '>'; // phpcs:ignore WordPress.Security.EscapeOutput -- data attrs are integer/0-1 literals.
	echo '<style>' . $css . '</style>'; // phpcs:ignore WordPress.Security.EscapeOutput -- scoped selector + sanitized/integer values only.
	echo '<div class="skt-pc__viewport"><div class="skt-pc__track">' . $slides . '</div></div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in slide builder.
	if ( ! empty( $a['showArrows'] ) ) {
		echo '<button type="button" class="skt-pc__arrow skt-pc__arrow--prev" aria-label="' . esc_attr__( 'Previous', 'skt-blocks' ) . '"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M15 5l-7 7 7 7"/></svg></button>';
		echo '<button type="button" class="skt-pc__arrow skt-pc__arrow--next" aria-label="' . esc_attr__( 'Next', 'skt-blocks' ) . '"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg></button>';
	}
	if ( ! empty( $a['showDots'] ) ) {
		echo '<div class="skt-pc__dots"></div>';
	}
	echo '</div>';
	return ob_get_clean();
}

/**
 * Front-end: Product Carousel slider. Pure JS (assets/js/skt-product-carousel.js),
 * loaded only on pages that contain the block.
 */
function skt_product_carousel_frontend_script() {
	if ( is_admin() ) {
		return;
	}
	if ( ! function_exists( 'has_block' ) || ! has_block( 'skt-blocks/product-carousel' ) ) {
		return;
	}
	$init = SKT_BLOCKS_DIR . 'assets/js/skt-product-carousel.js';
	if ( ! file_exists( $init ) ) {
		return;
	}
	wp_enqueue_script(
		'skt-product-carousel',
		SKT_BLOCKS_URL . 'assets/js/skt-product-carousel.js',
		array(),
		filemtime( $init ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'skt_product_carousel_frontend_script' );

/**
 * Register the dynamic Woo Product Carousel block on the server.
 */
function skt_register_product_carousel_block() {
	if ( ! function_exists( 'register_block_type' ) ) {
		return;
	}
	register_block_type(
		'skt-blocks/product-carousel',
		array(
			'api_version'     => 3,
			'attributes'      => array(
				'uniqueId'                => array(
					'type'    => 'string',
					'default' => '',
				),
				'productsCount'           => array(
					'type'    => 'number',
					'default' => 8,
				),
				'offset'                  => array(
					'type'    => 'number',
					'default' => 0,
				),
				'orderBy'                 => array(
					'type'    => 'string',
					'default' => 'date',
				),
				'order'                   => array(
					'type'    => 'string',
					'default' => 'DESC',
				),
				'categories'              => array(
					'type'    => 'array',
					'default' => array(),
				),
				'tags'                    => array(
					'type'    => 'array',
					'default' => array(),
				),
				'slidesToShow'            => array(
					'type'    => 'number',
					'default' => 4,
				),
				'slidesToShowTablet'      => array(
					'type'    => 'number',
					'default' => 2,
				),
				'slidesToShowMobile'      => array(
					'type'    => 'number',
					'default' => 1,
				),
				'slidesToScroll'          => array(
					'type'    => 'number',
					'default' => 1,
				),
				'slidesGap'               => array(
					'type'    => 'number',
					'default' => 20,
				),
				'slidesGapTablet'         => array( 'type' => 'number' ),
				'slidesGapMobile'         => array( 'type' => 'number' ),
				'showArrows'              => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'showDots'                => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'autoplay'                => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'autoplaySpeed'           => array(
					'type'    => 'number',
					'default' => 3000,
				),
				'loop'                    => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'pauseOnHover'            => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'equalHeight'             => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'draggable'               => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'imageSize'               => array(
					'type'    => 'string',
					'default' => 'woocommerce_thumbnail',
				),
				'titleLink'               => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'showPrice'               => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'showRating'              => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'showAddToCart'           => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'cartText'                => array(
					'type'    => 'string',
					'default' => '',
				),
				'showSaleBadge'           => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'saleText'                => array(
					'type'    => 'string',
					'default' => 'Sale',
				),
				'saleAlign'               => array(
					'type'    => 'string',
					'default' => 'left',
				),
				'cardBg'                  => array(
					'type'    => 'string',
					'default' => '',
				),
				'cardBgHover'             => array(
					'type'    => 'string',
					'default' => '',
				),
				'cardBorderWidth'         => array(
					'type'    => 'number',
					'default' => 1,
				),
				'cardBorderWidthTablet'   => array( 'type' => 'number' ),
				'cardBorderWidthMobile'   => array( 'type' => 'number' ),
				'cardBorderColor'         => array(
					'type'    => 'string',
					'default' => '',
				),
				'cardBorderColorHover'    => array(
					'type'    => 'string',
					'default' => '',
				),
				'cardBorderRadius'        => array(
					'type'    => 'number',
					'default' => 8,
				),
				'cardBorderRadiusTablet'  => array( 'type' => 'number' ),
				'cardBorderRadiusMobile'  => array( 'type' => 'number' ),
				'cardShadow'              => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'cardShadowHover'         => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'contentAlign'            => array(
					'type'    => 'string',
					'default' => 'left',
				),
				'contentBg'               => array(
					'type'    => 'string',
					'default' => '',
				),
				'contentPadding'          => array(
					'type'    => 'number',
					'default' => 14,
				),
				'contentPaddingTablet'    => array( 'type' => 'number' ),
				'contentPaddingMobile'    => array( 'type' => 'number' ),
				'titleColor'              => array(
					'type'    => 'string',
					'default' => '',
				),
				'titleColorHover'         => array(
					'type'    => 'string',
					'default' => '',
				),
				'titleSize'               => array(
					'type'    => 'number',
					'default' => 16,
				),
				'titleSizeTablet'         => array( 'type' => 'number' ),
				'titleSizeMobile'         => array( 'type' => 'number' ),
				'priceColor'              => array(
					'type'    => 'string',
					'default' => '',
				),
				'priceSize'               => array(
					'type'    => 'number',
					'default' => 15,
				),
				'priceSizeTablet'         => array( 'type' => 'number' ),
				'priceSizeMobile'         => array( 'type' => 'number' ),
				'ratingStarColor'         => array(
					'type'    => 'string',
					'default' => '',
				),
				'ratingSize'              => array(
					'type'    => 'number',
					'default' => 14,
				),
				'ratingSizeTablet'        => array( 'type' => 'number' ),
				'ratingSizeMobile'        => array( 'type' => 'number' ),
				'btnTextColor'            => array(
					'type'    => 'string',
					'default' => '',
				),
				'btnTextHover'            => array(
					'type'    => 'string',
					'default' => '',
				),
				'btnBg'                   => array(
					'type'    => 'string',
					'default' => '',
				),
				'btnBgHover'              => array(
					'type'    => 'string',
					'default' => '',
				),
				'btnSize'                 => array(
					'type'    => 'number',
					'default' => 14,
				),
				'btnSizeTablet'           => array( 'type' => 'number' ),
				'btnSizeMobile'           => array( 'type' => 'number' ),
				'btnRadius'               => array(
					'type'    => 'number',
					'default' => 4,
				),
				'btnRadiusTablet'         => array( 'type' => 'number' ),
				'btnRadiusMobile'         => array( 'type' => 'number' ),
				'btnPadV'                 => array(
					'type'    => 'number',
					'default' => 10,
				),
				'btnPadVTablet'           => array( 'type' => 'number' ),
				'btnPadVMobile'           => array( 'type' => 'number' ),
				'btnPadH'                 => array(
					'type'    => 'number',
					'default' => 16,
				),
				'btnPadHTablet'           => array( 'type' => 'number' ),
				'btnPadHMobile'           => array( 'type' => 'number' ),
				'badgeColor'              => array(
					'type'    => 'string',
					'default' => '',
				),
				'badgeBg'                 => array(
					'type'    => 'string',
					'default' => '',
				),
				'badgeSize'               => array(
					'type'    => 'number',
					'default' => 12,
				),
				'badgeSizeTablet'         => array( 'type' => 'number' ),
				'badgeSizeMobile'         => array( 'type' => 'number' ),
				'badgeRadius'             => array(
					'type'    => 'number',
					'default' => 3,
				),
				'badgeRadiusTablet'       => array( 'type' => 'number' ),
				'badgeRadiusMobile'       => array( 'type' => 'number' ),
				'arrowColor'              => array(
					'type'    => 'string',
					'default' => '',
				),
				'arrowBg'                 => array(
					'type'    => 'string',
					'default' => '',
				),
				'arrowColorHover'         => array(
					'type'    => 'string',
					'default' => '',
				),
				'arrowBgHover'            => array(
					'type'    => 'string',
					'default' => '',
				),
				'arrowSize'               => array(
					'type'    => 'number',
					'default' => 38,
				),
				'arrowSizeTablet'         => array( 'type' => 'number' ),
				'arrowSizeMobile'         => array( 'type' => 'number' ),
				'dotColor'                => array(
					'type'    => 'string',
					'default' => '',
				),
				'dotActiveColor'          => array(
					'type'    => 'string',
					'default' => '',
				),
				'dotSize'                 => array(
					'type'    => 'number',
					'default' => 9,
				),
				'dotSizeTablet'           => array( 'type' => 'number' ),
				'dotSizeMobile'           => array( 'type' => 'number' ),
				'blockBg'                 => array(
					'type'    => 'string',
					'default' => '',
				),
				'blockPadding'            => array( 'type' => 'number' ),
				'blockPaddingTablet'      => array( 'type' => 'number' ),
				'blockPaddingMobile'      => array( 'type' => 'number' ),
				'blockMarginTop'          => array( 'type' => 'number' ),
				'blockMarginTopTablet'    => array( 'type' => 'number' ),
				'blockMarginTopMobile'    => array( 'type' => 'number' ),
				'blockMarginBottom'       => array( 'type' => 'number' ),
				'blockMarginBottomTablet' => array( 'type' => 'number' ),
				'blockMarginBottomMobile' => array( 'type' => 'number' ),
				'hideOnDesktop'           => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'hideOnTablet'            => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'hideOnMobile'            => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'hideLoggedIn'            => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'hideLoggedOut'           => array(
					'type'    => 'boolean',
					'default' => false,
				),
			),
			'render_callback' => 'skt_product_carousel_render',
		)
	);
}
add_action( 'init', 'skt_register_product_carousel_block' );


/*
=====================================================================
 * Woo Add to Cart (skt-blocks/add-to-cart)
 * Product source (current / select) + native WooCommerce add-to-cart form
 * (simple / variable / grouped / external), quantity show/hide + stepper,
 * custom button text per product type, styling, advanced, visibility.
 * Same pattern as the Woo Product Details block (skt_product_details_*).
 * =====================================================================
 */

/**
 * Single source of truth for the block's attributes (used for defaults and
 * for register_block_type()).
 */
function skt_atc_attrs() {
	$s = function ( $d = '' ) {
		return array(
			'type'    => 'string',
			'default' => $d,
		);
	};
	$n = function () {
		return array( 'type' => 'number' );
	};
	$b = function ( $d = false ) {
		return array(
			'type'    => 'boolean',
			'default' => $d,
		);
	};

	return array(
		'uniqueId'                => $s(),
		'source'                  => $s( 'current' ),
		'productId'               => array(
			'type'    => 'number',
			'default' => 0,
		),

		'showQuantity'            => $b( true ),
		'quantityStyle'           => $s( 'default' ),

		'useCustomText'           => $b(),
		'btnTextSimple'           => $s(),
		'btnTextVariable'         => $s(),
		'btnTextGrouped'          => $s(),
		'btnTextExternal'         => $s(),

		'align'                   => $s( 'left' ),
		'fullWidthButton'         => $b(),

		'btnBg'                   => $s(),
		'btnColor'                => $s(),
		'btnHoverBg'              => $s(),
		'btnHoverColor'           => $s(),
		'btnFontSize'             => $n(),
		'btnFontSizeTablet'       => $n(),
		'btnFontSizeMobile'       => $n(),
		'btnFontWeight'           => $s(),
		'btnRadius'               => $n(),
		'btnRadiusTablet'         => $n(),
		'btnRadiusMobile'         => $n(),
		'btnPadV'                 => $n(),
		'btnPadVTablet'           => $n(),
		'btnPadVMobile'           => $n(),
		'btnPadH'                 => $n(),
		'btnPadHTablet'           => $n(),
		'btnPadHMobile'           => $n(),

		'qtyWidth'                => $n(),
		'qtyWidthTablet'          => $n(),
		'qtyWidthMobile'          => $n(),
		'qtyHeight'               => $n(),
		'qtyHeightTablet'         => $n(),
		'qtyHeightMobile'         => $n(),
		'qtyFontSize'             => $n(),
		'qtyFontSizeTablet'       => $n(),
		'qtyFontSizeMobile'       => $n(),
		'qtyBg'                   => $s(),
		'qtyColor'                => $s(),
		'qtyBorderColor'          => $s(),
		'qtyRadius'               => $n(),
		'qtyRadiusTablet'         => $n(),
		'qtyRadiusMobile'         => $n(),

		'labelColor'              => $s(),
		'fieldBorderColor'        => $s(),
		'fieldRadius'             => $n(),
		'fieldRadiusTablet'       => $n(),
		'fieldRadiusMobile'       => $n(),

		'previewType'             => $s( 'auto' ),
		'priceColor'              => $s(),
		'priceSize'               => $n(),
		'priceSizeTablet'         => $n(),
		'priceSizeMobile'         => $n(),
		'stockColor'              => $s(),
		'labelFontSize'           => $n(),
		'labelFontSizeTablet'     => $n(),
		'labelFontSizeMobile'     => $n(),

		'blockBg'                 => $s(),
		'blockPadding'            => $n(),
		'blockPaddingTablet'      => $n(),
		'blockPaddingMobile'      => $n(),
		'blockMarginTop'          => $n(),
		'blockMarginTopTablet'    => $n(),
		'blockMarginTopMobile'    => $n(),
		'blockMarginBottom'       => $n(),
		'blockMarginBottomTablet' => $n(),
		'blockMarginBottomMobile' => $n(),
		'borderWidth'             => $n(),
		'borderWidthTablet'       => $n(),
		'borderWidthMobile'       => $n(),
		'borderColor'             => $s(),
		'borderRadius'            => $n(),
		'borderRadiusTablet'      => $n(),
		'borderRadiusMobile'      => $n(),
		'boxShadow'               => $b(),

		'hideOnDesktop'           => $b(),
		'hideOnTablet'            => $b(),
		'hideOnMobile'            => $b(),
		'hideLoggedIn'            => $b(),
		'hideLoggedOut'           => $b(),
	);
}

/**
 * Default values (null when an attribute has no default).
 */
function skt_atc_defaults() {
	$d = array();
	foreach ( skt_atc_attrs() as $k => $def ) {
		$d[ $k ] = array_key_exists( 'default', $def ) ? $def['default'] : null;
	}
	return $d;
}

/**
 * Safe CSS colour: hex, rgb/rgba/hsl/hsla, or a CSS variable. Anything else
 * is dropped (so no CSS can be injected through an attribute).
 *
 * @param string $c Colour value.
 */
function skt_atc_color( $c ) {
	$c = trim( (string) $c );
	if ( '' === $c ) {
		return '';
	}
	if ( preg_match( '/^#([0-9a-f]{3,4}|[0-9a-f]{6}|[0-9a-f]{8})$/i', $c ) ) {
		return $c;
	}
	if ( preg_match( '/^(rgb|hsl)a?\(\s*[0-9.\s,%\/deg-]+\)$/i', $c ) ) {
		return $c;
	}
	if ( preg_match( '/^var\(--[a-z0-9_-]+\)$/i', $c ) ) {
		return $c;
	}
	return '';
}

/**
 * Numeric attribute or null.
 *
 * @param array  $a Block attributes.
 * @param string $k Attribute name.
 */
function skt_atc_n( $a, $k ) {
	return ( isset( $a[ $k ] ) && '' !== $a[ $k ] && is_numeric( $a[ $k ] ) ) ? (float) $a[ $k ] : null;
}

/**
 * Number -> CSS-safe string (dot decimal, no locale).
 *
 * @param float $n Number.
 */
function skt_atc_num( $n ) {
	return str_replace( ',', '.', (string) ( (float) $n ) );
}

/**
 * Scoped CSS for one Add to Cart block.
 *
 * @param array  $a   Attributes.
 * @param string $sel Scoped selector, e.g. ".skt-atc-abc123".
 */
function skt_atc_css( $a, $sel ) {
	$css     = '';
	$btn     = $sel . ' .single_add_to_cart_button.button';
	$stepper = ( 'stepper' === $a['quantityStyle'] );

	// Alignment (text + flex rows).
	$map  = array(
		'left'   => 'flex-start',
		'center' => 'center',
		'right'  => 'flex-end',
	);
	$al   = isset( $map[ $a['align'] ] ) ? $a['align'] : 'left';
	$css .= $sel . '{text-align:' . $al . ';}';
	$css .= $sel . ' form.cart:not(.variations_form):not(.grouped_form),' . $sel . ' .woocommerce-variation-add-to-cart{justify-content:' . $map[ $al ] . ';}';

	// Button.
	$d = '';
	if ( skt_atc_color( $a['btnBg'] ) ) {
		$d .= 'background-color:' . skt_atc_color( $a['btnBg'] ) . '!important;';
	}
	if ( skt_atc_color( $a['btnColor'] ) ) {
		$d .= 'color:' . skt_atc_color( $a['btnColor'] ) . '!important;';
	}
	if ( null !== skt_atc_n( $a, 'btnFontSize' ) ) {
		$d .= 'font-size:' . skt_atc_num( skt_atc_n( $a, 'btnFontSize' ) ) . 'px;';
	}
	if ( in_array( (string) $a['btnFontWeight'], array( '300', '400', '500', '600', '700', '800' ), true ) ) {
		$d .= 'font-weight:' . $a['btnFontWeight'] . ';';
	}
	if ( null !== skt_atc_n( $a, 'btnRadius' ) ) {
		$d .= 'border-radius:' . skt_atc_num( skt_atc_n( $a, 'btnRadius' ) ) . 'px;';
	}
	if ( null !== skt_atc_n( $a, 'btnPadV' ) ) {
		$v  = skt_atc_num( skt_atc_n( $a, 'btnPadV' ) );
		$d .= 'padding-top:' . $v . 'px;padding-bottom:' . $v . 'px;';
	}
	if ( null !== skt_atc_n( $a, 'btnPadH' ) ) {
		$h  = skt_atc_num( skt_atc_n( $a, 'btnPadH' ) );
		$d .= 'padding-left:' . $h . 'px;padding-right:' . $h . 'px;';
	}
	if ( '' !== $d ) {
		$css .= $btn . '{' . $d . '}';
	}
	$hd = '';
	if ( skt_atc_color( $a['btnHoverBg'] ) ) {
		$hd .= 'background-color:' . skt_atc_color( $a['btnHoverBg'] ) . '!important;';
	}
	if ( skt_atc_color( $a['btnHoverColor'] ) ) {
		$hd .= 'color:' . skt_atc_color( $a['btnHoverColor'] ) . '!important;';
	}
	if ( '' !== $hd ) {
		$css .= $btn . ':hover,' . $btn . ':focus{' . $hd . '}';
	}

	// Quantity input (+ stepper buttons).
	$qty  = $sel . ' .quantity .qty';
	$step = $sel . ' .skt-atc__stepbtn';
	$qd   = '';
	$sd   = '';
	if ( null !== skt_atc_n( $a, 'qtyWidth' ) ) {
		$qd .= 'width:' . skt_atc_num( skt_atc_n( $a, 'qtyWidth' ) ) . 'px;';
	}
	if ( null !== skt_atc_n( $a, 'qtyHeight' ) ) {
		$hh  = skt_atc_num( skt_atc_n( $a, 'qtyHeight' ) );
		$qd .= 'height:' . $hh . 'px;line-height:' . $hh . 'px;box-sizing:border-box;';
		$sd .= 'height:' . $hh . 'px;line-height:' . $hh . 'px;box-sizing:border-box;';
	}
	if ( null !== skt_atc_n( $a, 'qtyFontSize' ) ) {
		$qf = skt_atc_num( skt_atc_n( $a, 'qtyFontSize' ) );
		// Doubled scope + input.qty so it beats theme AND the editor canvas rules.
		$css .= $sel . $sel . ' .quantity input.qty,' . $sel . $sel . ' .skt-atc__stepbtn{font-size:' . $qf . 'px!important;}';
	}
	if ( skt_atc_color( $a['qtyBg'] ) ) {
		$qd .= 'background-color:' . skt_atc_color( $a['qtyBg'] ) . ';';
		$sd .= 'background-color:' . skt_atc_color( $a['qtyBg'] ) . ';';
	}
	if ( skt_atc_color( $a['qtyColor'] ) ) {
		$qd .= 'color:' . skt_atc_color( $a['qtyColor'] ) . ';';
		$sd .= 'color:' . skt_atc_color( $a['qtyColor'] ) . ';';
	}
	if ( skt_atc_color( $a['qtyBorderColor'] ) ) {
		$qd .= 'border:1px solid ' . skt_atc_color( $a['qtyBorderColor'] ) . ';';
		$sd .= 'border:1px solid ' . skt_atc_color( $a['qtyBorderColor'] ) . ';';
	}
	if ( null !== skt_atc_n( $a, 'qtyRadius' ) ) {
		$r = skt_atc_num( skt_atc_n( $a, 'qtyRadius' ) );
		if ( $stepper ) {
			$qd  .= 'border-radius:0;';
			$css .= $sel . ' .skt-atc__stepbtn--minus{border-radius:' . $r . 'px 0 0 ' . $r . 'px;}';
			$css .= $sel . ' .skt-atc__stepbtn--plus{border-radius:0 ' . $r . 'px ' . $r . 'px 0;}';
		} else {
			$qd .= 'border-radius:' . $r . 'px;';
		}
	}
	if ( '' !== $qd ) {
		$css .= $qty . '{' . $qd . '}';
	}
	if ( $stepper && '' !== $sd ) {
		$css .= $step . '{' . $sd . '}';
	}

	// Variations + grouped list.
	$lc = skt_atc_color( $a['labelColor'] );
	if ( $lc ) {
		$css .= $sel . ' table.variations th,' . $sel . ' table.variations label,' . $sel . ' .woocommerce-grouped-product-list-item__label a,' . $sel . ' .woocommerce-grouped-product-list-item__label label{color:' . $lc . ';}';
	}
	if ( null !== skt_atc_n( $a, 'labelFontSize' ) ) {
		$css .= $sel . ' table.variations th,' . $sel . ' table.variations label,' . $sel . ' .woocommerce-grouped-product-list-item__label a,' . $sel . ' .woocommerce-grouped-product-list-item__label label{font-size:' . skt_atc_num( skt_atc_n( $a, 'labelFontSize' ) ) . 'px;}';
	}
	// Variation / grouped price + stock text.
	$pd = '';
	if ( skt_atc_color( $a['priceColor'] ) ) {
		$pd .= 'color:' . skt_atc_color( $a['priceColor'] ) . ';';
	}
	if ( null !== skt_atc_n( $a, 'priceSize' ) ) {
		$pd .= 'font-size:' . skt_atc_num( skt_atc_n( $a, 'priceSize' ) ) . 'px;';
	}
	if ( '' !== $pd ) {
		$css .= $sel . ' .woocommerce-variation-price .price,' . $sel . ' .woocommerce-variation-price .price *,' . $sel . ' .woocommerce-grouped-product-list-item__price,' . $sel . ' .woocommerce-grouped-product-list-item__price *{' . $pd . '}';
	}
	if ( skt_atc_color( $a['stockColor'] ) ) {
		$css .= $sel . ' .stock,' . $sel . ' .woocommerce-variation-availability p{color:' . skt_atc_color( $a['stockColor'] ) . ';}';
	}
	$fd = '';
	if ( skt_atc_color( $a['fieldBorderColor'] ) ) {
		$fd .= 'border:1px solid ' . skt_atc_color( $a['fieldBorderColor'] ) . ';';
	}
	if ( null !== skt_atc_n( $a, 'fieldRadius' ) ) {
		$fd .= 'border-radius:' . skt_atc_num( skt_atc_n( $a, 'fieldRadius' ) ) . 'px;';
	}
	if ( '' !== $fd ) {
		$css .= $sel . ' table.variations select{' . $fd . '}';
	}

	// Block box (background, padding, margin, border, shadow).
	$box = '';
	if ( skt_atc_color( $a['blockBg'] ) ) {
		$box .= 'background-color:' . skt_atc_color( $a['blockBg'] ) . ';';
	}
	if ( null !== skt_atc_n( $a, 'blockPadding' ) ) {
		$box .= 'padding:' . skt_atc_num( skt_atc_n( $a, 'blockPadding' ) ) . 'px;';
	}
	if ( null !== skt_atc_n( $a, 'blockMarginTop' ) ) {
		$box .= 'margin-top:' . skt_atc_num( skt_atc_n( $a, 'blockMarginTop' ) ) . 'px;';
	}
	if ( null !== skt_atc_n( $a, 'blockMarginBottom' ) ) {
		$box .= 'margin-bottom:' . skt_atc_num( skt_atc_n( $a, 'blockMarginBottom' ) ) . 'px;';
	}
	if ( null !== skt_atc_n( $a, 'borderWidth' ) && skt_atc_n( $a, 'borderWidth' ) > 0 ) {
		$bc   = skt_atc_color( $a['borderColor'] );
		$box .= 'border:' . skt_atc_num( skt_atc_n( $a, 'borderWidth' ) ) . 'px solid ' . ( $bc ? $bc : '#e5e7eb' ) . ';';
	}
	if ( null !== skt_atc_n( $a, 'borderRadius' ) ) {
		$box .= 'border-radius:' . skt_atc_num( skt_atc_n( $a, 'borderRadius' ) ) . 'px;';
	}
	if ( ! empty( $a['boxShadow'] ) ) {
		$box .= 'box-shadow:0 2px 12px rgba(0,0,0,.1);';
	}
	if ( '' !== $box ) {
		$css .= $sel . '{' . $box . '}';
	}
	// Responsive overrides (Tablet <=1024px, Mobile <=767px) for every px control.
	foreach ( array(
		'Tablet' => '1024',
		'Mobile' => '767',
	) as $sfx => $bp ) {
		$parts = array();

		// Button: font size, radius, padding.
		$bd = '';
		if ( null !== skt_atc_n( $a, 'btnFontSize' . $sfx ) ) {
			$bd .= 'font-size:' . skt_atc_num( skt_atc_n( $a, 'btnFontSize' . $sfx ) ) . 'px;';
		}
		if ( null !== skt_atc_n( $a, 'btnRadius' . $sfx ) ) {
			$bd .= 'border-radius:' . skt_atc_num( skt_atc_n( $a, 'btnRadius' . $sfx ) ) . 'px;';
		}
		if ( null !== skt_atc_n( $a, 'btnPadV' . $sfx ) ) {
			$v   = skt_atc_num( skt_atc_n( $a, 'btnPadV' . $sfx ) );
			$bd .= 'padding-top:' . $v . 'px;padding-bottom:' . $v . 'px;';
		}
		if ( null !== skt_atc_n( $a, 'btnPadH' . $sfx ) ) {
			$h   = skt_atc_num( skt_atc_n( $a, 'btnPadH' . $sfx ) );
			$bd .= 'padding-left:' . $h . 'px;padding-right:' . $h . 'px;';
		}
		if ( '' !== $bd ) {
			$parts[] = $btn . '{' . $bd . '}';
		}

		// Quantity width + height + font + radius.
		$qr = '';
		$sr = '';
		if ( null !== skt_atc_n( $a, 'qtyWidth' . $sfx ) ) {
			$qr .= 'width:' . skt_atc_num( skt_atc_n( $a, 'qtyWidth' . $sfx ) ) . 'px;';
		}
		if ( null !== skt_atc_n( $a, 'qtyHeight' . $sfx ) ) {
			$hh  = skt_atc_num( skt_atc_n( $a, 'qtyHeight' . $sfx ) );
			$qr .= 'height:' . $hh . 'px;line-height:' . $hh . 'px;box-sizing:border-box;';
			$sr .= 'height:' . $hh . 'px;line-height:' . $hh . 'px;box-sizing:border-box;';
		}
		if ( null !== skt_atc_n( $a, 'qtyFontSize' . $sfx ) ) {
			$qf      = skt_atc_num( skt_atc_n( $a, 'qtyFontSize' . $sfx ) );
			$parts[] = $sel . $sel . ' .quantity input.qty,' . $sel . $sel . ' .skt-atc__stepbtn{font-size:' . $qf . 'px!important;}';
		}
		if ( null !== skt_atc_n( $a, 'qtyRadius' . $sfx ) ) {
			$rv = skt_atc_num( skt_atc_n( $a, 'qtyRadius' . $sfx ) );
			if ( $stepper ) {
				$qr     .= 'border-radius:0;';
				$parts[] = $sel . ' .skt-atc__stepbtn--minus{border-radius:' . $rv . 'px 0 0 ' . $rv . 'px;}';
				$parts[] = $sel . ' .skt-atc__stepbtn--plus{border-radius:0 ' . $rv . 'px ' . $rv . 'px 0;}';
			} else {
				$qr .= 'border-radius:' . $rv . 'px;';
			}
		}
		if ( '' !== $qr ) {
			$parts[] = $qty . '{' . $qr . '}';
		}
		if ( $stepper && '' !== $sr ) {
			$parts[] = $sel . ' .skt-atc__stepbtn{' . $sr . '}';
		}

		// Label font size.
		if ( null !== skt_atc_n( $a, 'labelFontSize' . $sfx ) ) {
			$parts[] = $sel . ' table.variations th,' . $sel . ' table.variations label,' . $sel . ' .woocommerce-grouped-product-list-item__label a,' . $sel . ' .woocommerce-grouped-product-list-item__label label{font-size:' . skt_atc_num( skt_atc_n( $a, 'labelFontSize' . $sfx ) ) . 'px;}';
		}

		// Variation / grouped price font size.
		if ( null !== skt_atc_n( $a, 'priceSize' . $sfx ) ) {
			$parts[] = $sel . ' .woocommerce-variation-price .price,' . $sel . ' .woocommerce-variation-price .price *,' . $sel . ' .woocommerce-grouped-product-list-item__price,' . $sel . ' .woocommerce-grouped-product-list-item__price *{font-size:' . skt_atc_num( skt_atc_n( $a, 'priceSize' . $sfx ) ) . 'px;}';
		}

		// Dropdown radius.
		if ( null !== skt_atc_n( $a, 'fieldRadius' . $sfx ) ) {
			$parts[] = $sel . ' table.variations select{border-radius:' . skt_atc_num( skt_atc_n( $a, 'fieldRadius' . $sfx ) ) . 'px;}';
		}

		// Block box: padding, margins, border width, border radius.
		$bx = '';
		if ( null !== skt_atc_n( $a, 'blockPadding' . $sfx ) ) {
			$bx .= 'padding:' . skt_atc_num( skt_atc_n( $a, 'blockPadding' . $sfx ) ) . 'px;';
		}
		if ( null !== skt_atc_n( $a, 'blockMarginTop' . $sfx ) ) {
			$bx .= 'margin-top:' . skt_atc_num( skt_atc_n( $a, 'blockMarginTop' . $sfx ) ) . 'px;';
		}
		if ( null !== skt_atc_n( $a, 'blockMarginBottom' . $sfx ) ) {
			$bx .= 'margin-bottom:' . skt_atc_num( skt_atc_n( $a, 'blockMarginBottom' . $sfx ) ) . 'px;';
		}
		if ( null !== skt_atc_n( $a, 'borderWidth' . $sfx ) ) {
			$bw = skt_atc_n( $a, 'borderWidth' . $sfx );
			if ( $bw > 0 ) {
				$bc  = skt_atc_color( $a['borderColor'] );
				$bx .= 'border:' . skt_atc_num( $bw ) . 'px solid ' . ( $bc ? $bc : '#e5e7eb' ) . ';';
			} else {
				$bx .= 'border:none;';
			}
		}
		if ( null !== skt_atc_n( $a, 'borderRadius' . $sfx ) ) {
			$bx .= 'border-radius:' . skt_atc_num( skt_atc_n( $a, 'borderRadius' . $sfx ) ) . 'px;';
		}
		if ( '' !== $bx ) {
			$parts[] = $sel . '{' . $bx . '}';
		}

		if ( ! empty( $parts ) ) {
			$css .= '@media (max-width:' . $bp . 'px){' . implode( '', $parts ) . '}';
		}
	}

	return $css;
}

/**
 * Front-end quantity stepper (+ / -). Registered as an inline-only script, so
 * no extra file is needed; enqueued only when a stepper block renders.
 */
function skt_atc_enqueue_stepper() {
	if ( wp_script_is( 'skt-atc-stepper', 'enqueued' ) ) {
		return;
	}
	$js = '(function(){function mk(t,c,l){var b=document.createElement("button");b.type="button";b.className="skt-atc__stepbtn skt-atc__stepbtn--"+c;b.setAttribute("aria-label",l);b.textContent=t;return b;}'
		. 'function step(i,d){var s=parseFloat(i.step)||1,mn=i.min!==""?parseFloat(i.min):0,mx=(i.max!==""&&i.max!=="-1")?parseFloat(i.max):Infinity,v=parseFloat(i.value);if(isNaN(v)){v=mn;}v+=d*s;if(v<mn){v=mn;}if(v>mx){v=mx;}i.value=v;i.dispatchEvent(new Event("change",{bubbles:true}));}'
		. 'function enh(q){if(q.getAttribute("data-skt-step")){return;}var i=q.querySelector("input.qty");if(!i||i.type!=="number"){return;}q.setAttribute("data-skt-step","1");var m=mk("−","minus","Decrease quantity"),p=mk("+","plus","Increase quantity");m.addEventListener("click",function(){step(i,-1);});p.addEventListener("click",function(){step(i,1);});q.insertBefore(m,i);q.appendChild(p);}'
		. 'function init(){var l=document.querySelectorAll(".skt-atc--stepper .quantity");for(var k=0;k<l.length;k++){enh(l[k]);}}'
		. 'if(document.readyState==="loading"){document.addEventListener("DOMContentLoaded",init);}else{init();}})();';
	wp_register_script( 'skt-atc-stepper', false, array(), SKT_BLOCKS_VER, true );
	wp_enqueue_script( 'skt-atc-stepper' );
	wp_add_inline_script( 'skt-atc-stepper', $js );
}

/**
 * Resolve the product to show: the selected product, or the product of the
 * current page / query loop. In the editor (REST) a sample product is used
 * when there is no product context, so the block is never empty.
 *
 * @param array         $a         Attributes.
 * @param WP_Block|null $block     Block instance (for context).
 * @param bool          $is_editor True for editor (REST) renders.
 * @return WC_Product|false
 */
function skt_atc_resolve_product( $a, $block, $is_editor ) {
	$pid = 0;
	// Editor only: preview the block with a product of the chosen type.
	$types = array( 'simple', 'variable', 'grouped', 'external' );
	if ( $is_editor && 'select' !== $a['source'] && in_array( $a['previewType'], $types, true ) && function_exists( 'wc_get_products' ) ) {
		$typed = wc_get_products(
			array(
				'status'  => 'publish',
				'type'    => $a['previewType'],
				'limit'   => 1,
				'orderby' => 'date',
				'order'   => 'DESC',
			)
		);
		return empty( $typed ) ? false : $typed[0];
	}
	if ( 'select' === $a['source'] ) {
		$pid = (int) $a['productId'];
		// Security: only expose a published product, or one the current user can edit,
		// so a low-privileged user or the public cannot read an arbitrary product by ID.
		if ( $pid && 'publish' !== get_post_status( $pid ) && ! current_user_can( 'edit_post', $pid ) ) {
			$pid = 0;
		}
	} else {
		if ( $block instanceof WP_Block && ! empty( $block->context['postId'] ) ) {
			$pid = (int) $block->context['postId'];
		}
		if ( ! $pid ) {
			$pid = (int) get_the_ID();
		}
		if ( 'product' !== get_post_type( $pid ) ) {
			$pid = 0;
			if ( $is_editor && function_exists( 'wc_get_products' ) ) {
				$latest = wc_get_products(
					array(
						'status'  => 'publish',
						'limit'   => 1,
						'orderby' => 'date',
						'order'   => 'DESC',
					)
				);
				if ( ! empty( $latest ) ) {
					$pid = $latest[0]->get_id();
				}
			}
		}
	}

	if ( ! $pid || 'product' !== get_post_type( $pid ) ) {
		return false;
	}
	// Do not expose unpublished products to visitors.
	if ( 'publish' !== get_post_status( $pid ) && ! current_user_can( 'edit_post', $pid ) ) {
		return false;
	}
	$product = wc_get_product( $pid );
	return $product ? $product : false;
}

/**
 * Woo Add to Cart — server-side render.
 *
 * @param array    $attributes Block attributes.
 * @param string   $content    Block content.
 * @param WP_Block $block      Block instance.
 */
function skt_atc_render( $attributes, $content = '', $block = null ) {
	$a         = wp_parse_args( (array) $attributes, skt_atc_defaults() );
	$is_editor = defined( 'REST_REQUEST' ) && REST_REQUEST;

	// Logged-in / logged-out visibility (front end only).
	if ( ! $is_editor ) {
		if ( ! empty( $a['hideLoggedIn'] ) && is_user_logged_in() ) {
			return '';
		}
		if ( ! empty( $a['hideLoggedOut'] ) && ! is_user_logged_in() ) {
			return '';
		}
	}

	// WooCommerce is required.
	if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'wc_get_product' ) || ! function_exists( 'woocommerce_template_single_add_to_cart' ) ) {
		if ( current_user_can( 'edit_posts' ) ) {
			return '<div class="skt-atc__notice">' . esc_html__( 'WooCommerce is required for the Woo Add to Cart block.', 'skt-blocks' ) . '</div>';
		}
		return '';
	}

	$product = skt_atc_resolve_product( $a, $block, $is_editor );
	if ( ! $product ) {
		if ( current_user_can( 'edit_posts' ) ) {
			if ( $is_editor && 'select' !== $a['source'] && in_array( $a['previewType'], array( 'simple', 'variable', 'grouped', 'external' ), true ) ) {
				/* translators: %s: product type (simple, variable, grouped, external). */
				return '<div class="skt-atc__notice">' . esc_html( sprintf( __( 'No published %s product found to preview. Create one, or change "Preview product type".', 'skt-blocks' ), $a['previewType'] ) ) . '</div>';
			}
			return '<div class="skt-atc__notice">' . esc_html__( 'No product found. Place this block in a single product template or choose a product.', 'skt-blocks' ) . '</div>';
		}
		return '';
	}

	// Temporary filters, removed right after the form is rendered.
	$hide_qty = empty( $a['showQuantity'] );
	if ( $hide_qty ) {
		add_filter( 'woocommerce_is_sold_individually', '__return_true', 99 );
	}
	$text_cb = null;
	if ( ! empty( $a['useCustomText'] ) ) {
		$by_type = array(
			'simple'   => $a['btnTextSimple'],
			'variable' => $a['btnTextVariable'],
			'grouped'  => $a['btnTextGrouped'],
			'external' => $a['btnTextExternal'],
		);
		$type    = $product->get_type();
		$custom  = isset( $by_type[ $type ] ) ? trim( (string) $by_type[ $type ] ) : '';
		if ( '' !== $custom ) {
			$text_cb = function () use ( $custom ) {
				return $custom;
			};
			add_filter( 'woocommerce_product_single_add_to_cart_text', $text_cb, 99 );
		}
	}

	// Render the native WooCommerce form for this product.
	$prev_product       = isset( $GLOBALS['product'] ) ? $GLOBALS['product'] : null;
	$GLOBALS['product'] = $product;
	ob_start();
	woocommerce_template_single_add_to_cart();
	$form               = ob_get_clean();
	$GLOBALS['product'] = $prev_product;

	if ( $hide_qty ) {
		remove_filter( 'woocommerce_is_sold_individually', '__return_true', 99 );
	}
	if ( $text_cb ) {
		remove_filter( 'woocommerce_product_single_add_to_cart_text', $text_cb, 99 );
	}

	if ( '' === trim( $form ) ) {
		if ( current_user_can( 'edit_posts' ) ) {
			return '<div class="skt-atc__notice">' . esc_html__( 'This product has no add to cart form (not purchasable or out of stock).', 'skt-blocks' ) . '</div>';
		}
		return '';
	}

	$uid = $a['uniqueId'] ? preg_replace( '/[^a-zA-Z0-9_-]/', '', $a['uniqueId'] ) : '';
	// Two classes in the scope so these rules win over WooCommerce's ".woocommerce button.button.alt".
	$sel = '.skt-atc.skt-atc-' . $uid;

	$classes = 'skt-atc';
	if ( $uid ) {
		$classes .= ' skt-atc-' . $uid;
	}
	$stepper = ! $hide_qty && 'stepper' === $a['quantityStyle'];
	if ( $stepper ) {
		$classes .= ' skt-atc--stepper';
		if ( ! $is_editor ) {
			skt_atc_enqueue_stepper();
		}
	}
	if ( ! empty( $a['fullWidthButton'] ) ) {
		$classes .= ' skt-atc--fullwidth';
	}

	$css = $uid ? skt_atc_css( $a, $sel ) : '';

	// Device visibility (front end only).
	if ( ! $is_editor && $uid ) {
		if ( ! empty( $a['hideOnDesktop'] ) ) {
			$css .= '@media (min-width:1025px){' . $sel . '{display:none!important;}}';
		}
		if ( ! empty( $a['hideOnTablet'] ) ) {
			$css .= '@media (min-width:768px) and (max-width:1024px){' . $sel . '{display:none!important;}}';
		}
		if ( ! empty( $a['hideOnMobile'] ) ) {
			$css .= '@media (max-width:767px){' . $sel . '{display:none!important;}}';
		}
	}

	// get_block_wrapper_attributes() needs WordPress 5.6; older versions get the classes directly.
	if ( function_exists( 'get_block_wrapper_attributes' ) ) {
		$wrapper = get_block_wrapper_attributes( array( 'class' => $classes ) );
	} else {
		$wrapper = 'class="wp-block-skt-blocks-add-to-cart ' . esc_attr( $classes ) . '"';
	}

	return '<div ' . $wrapper . '>' // phpcs:ignore WordPress.Security.EscapeOutput -- escaped by core.
		. ( $css ? '<style>' . $css . '</style>' : '' ) // phpcs:ignore WordPress.Security.EscapeOutput -- values validated in skt_atc_css().
		. $form // phpcs:ignore WordPress.Security.EscapeOutput -- WooCommerce template output.
		. '</div>';
}

/**
 * Register the dynamic Woo Add to Cart block on the server.
 */
function skt_register_add_to_cart_block() {
	if ( ! function_exists( 'register_block_type' ) ) {
		return;
	}
	register_block_type(
		'skt-blocks/add-to-cart',
		array(
			'api_version'     => 3,
			'uses_context'    => array( 'postId', 'postType' ),
			'attributes'      => skt_atc_attrs(),
			'render_callback' => 'skt_atc_render',
		)
	);
}
add_action( 'init', 'skt_register_add_to_cart_block' );
