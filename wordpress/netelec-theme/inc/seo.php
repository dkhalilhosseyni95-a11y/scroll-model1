<?php
/**
 * SEO: meta description, Open Graph, structured data, sitemap hints.
 *
 * Works standalone; when Yoast or Rank Math is active their output wins.
 *
 * @package Netelec
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Is an SEO plugin handling meta output?
 *
 * @return bool
 */
function netelec_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' );
}

/**
 * Current page description.
 *
 * @return string
 */
function netelec_meta_description() {
	$description = '';

	if ( function_exists( 'is_product' ) && is_product() ) {
		$product     = wc_get_product( get_queried_object_id() );
		$description = $product ? $product->get_short_description() : '';
		if ( ! $description && $product ) {
			$description = $product->get_description();
		}
	} elseif ( function_exists( 'is_product_taxonomy' ) && is_product_taxonomy() ) {
		$description = term_description();
	} elseif ( function_exists( 'is_shop' ) && is_shop() ) {
		$description = 'بررسی و استعلام تجهیزات اکتیو و پسیو شبکه، فیبر نوری، دوربین مداربسته، امنیت شبکه و ابزار نصب همراه با مشخصات فنی.';
	} elseif ( is_front_page() ) {
        $description = 'خرید و استعلام تجهیزات اکتیو و پسیو شبکه، فیبر نوری، نظارت تصویری، امنیت شبکه و ابزار نصب از نت‌الک شاپ.';
    } elseif ( is_singular() ) {
		$description = get_the_excerpt();
		if ( ! $description ) {
			$description = get_post_field( 'post_content', get_queried_object_id() );
		}
	} else {
		$description = get_bloginfo( 'description' );
	}

	$description = wp_strip_all_tags( (string) $description );
	$description = trim( preg_replace( '/\s+/u', ' ', $description ) );

	if ( mb_strlen( $description ) > 160 ) {
		$description = mb_substr( $description, 0, 157 ) . '…';
	}

	return $description;
}

/**
 * Current page image URL.
 *
 * @return string
 */
function netelec_meta_image() {
	if ( function_exists( 'is_product' ) && is_product() ) {
		$product = wc_get_product( get_queried_object_id() );
		if ( $product && $product->get_image_id() ) {
			$src = wp_get_attachment_image_src( $product->get_image_id(), 'large' );
			if ( $src ) {
				return $src[0];
			}
		}
	}

	if ( is_singular() && has_post_thumbnail() ) {
		$src = wp_get_attachment_image_src( get_post_thumbnail_id(), 'large' );
		if ( $src ) {
			return $src[0];
		}
	}

	$logo = (int) netelec_opt( 'logo_id' );
	if ( $logo ) {
		$src = wp_get_attachment_image_src( $logo, 'full' );
		if ( $src ) {
			return $src[0];
		}
	}

	return '';
}

/**
 * Meta tags in the head.
 */
function netelec_seo_head() {
	if ( netelec_seo_plugin_active() ) {
		return;
	}

	$description = netelec_meta_description();
	$image       = netelec_meta_image();
	$title       = wp_get_document_title();

	echo '<meta name="theme-color" content="' . esc_attr( netelec_opt( 'primary_color' ) ) . '">' . "\n";

	if ( $description ) {
		echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
	}

	echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";
	echo '<meta property="og:type" content="' . ( is_singular() ? 'article' : 'website' ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( home_url( add_query_arg( array() ) ) ) . '">' . "\n";
	if ( $description ) {
		echo '<meta property="og:description" content="' . esc_attr( $description ) . '">' . "\n";
	}
	if ( $image ) {
		echo '<meta property="og:image" content="' . esc_url( $image ) . '">' . "\n";
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	}

	// Canonical for archives that WordPress does not cover.
	if ( ! is_singular() && ! is_search() && ! is_404() ) {
		$canonical = '';
		if ( function_exists( 'is_shop' ) && is_shop() ) {
			$canonical = wc_get_page_permalink( 'shop' );
		} elseif ( function_exists( 'is_product_taxonomy' ) && is_product_taxonomy() ) {
			$link = get_term_link( get_queried_object() );
			$canonical = is_wp_error( $link ) ? '' : $link;
		}
		if ( $canonical ) {
			$page = max( 1, (int) get_query_var( 'paged' ) );
			if ( $page > 1 ) {
				$canonical = trailingslashit( $canonical ) . 'page/' . $page . '/';
			}
			echo '<link rel="canonical" href="' . esc_url( $canonical ) . '">' . "\n";
		}
	}
}
add_action( 'wp_head', 'netelec_seo_head', 1 );

/**
 * Print JSON-LD structured data.
 */
function netelec_structured_data() {
	if ( netelec_seo_plugin_active() ) {
		return;
	}

	$graph = array();

	$organization = array(
		'@type' => 'Organization',
		'@id'   => home_url( '/#organization' ),
		'name'  => get_bloginfo( 'name' ),
		'url'   => home_url( '/' ),
	);
	$logo = (int) netelec_opt( 'logo_id' );
	if ( $logo ) {
		$src = wp_get_attachment_image_src( $logo, 'full' );
		if ( $src ) {
			$organization['logo'] = $src[0];
		}
	}
	$phone = (string) netelec_opt( 'phone' );
	if ( $phone ) {
		$organization['contactPoint'] = array(
			'@type'       => 'ContactPoint',
			'telephone'   => preg_replace( '/[^0-9+]/', '', $phone ),
			'contactType' => 'customer service',
			'areaServed'  => 'IR',
			'availableLanguage' => array( 'fa' ),
		);
	}
	$graph[] = $organization;

	$graph[] = array(
		'@type'       => 'WebSite',
		'@id'         => home_url( '/#website' ),
		'url'         => home_url( '/' ),
		'name'        => get_bloginfo( 'name' ),
		'publisher'   => array( '@id' => home_url( '/#organization' ) ),
		'potentialAction' => array(
			'@type'       => 'SearchAction',
			'target'      => home_url( '/?s={search_term_string}&post_type=product' ),
			'query-input' => 'required name=search_term_string',
		),
	);

	$breadcrumbs = array();
	if ( ! is_front_page() ) {
		$breadcrumbs[] = array(
			'@type'    => 'ListItem',
			'position' => 1,
			'name'     => 'خانه',
			'item'     => home_url( '/' ),
		);

		if ( function_exists( 'is_product' ) && is_product() ) {
			$breadcrumbs[] = array(
				'@type'    => 'ListItem',
				'position' => 2,
				'name'     => 'فروشگاه',
				'item'     => wc_get_page_permalink( 'shop' ),
			);
			$terms = get_the_terms( get_queried_object_id(), 'product_cat' );
			if ( $terms && ! is_wp_error( $terms ) ) {
				$term = $terms[0];
				$link = get_term_link( $term );
				if ( ! is_wp_error( $link ) ) {
					$breadcrumbs[] = array(
						'@type'    => 'ListItem',
						'position' => 3,
						'name'     => $term->name,
						'item'     => $link,
					);
				}
			}
			$breadcrumbs[] = array(
				'@type'    => 'ListItem',
				'position' => 4,
				'name'     => get_the_title(),
				'item'     => get_permalink(),
			);
		} elseif ( function_exists( 'is_product_taxonomy' ) && is_product_taxonomy() ) {
			$breadcrumbs[] = array(
				'@type'    => 'ListItem',
				'position' => 2,
				'name'     => 'فروشگاه',
				'item'     => wc_get_page_permalink( 'shop' ),
			);
			$term = get_queried_object();
			if ( $term instanceof WP_Term ) {
				if ( $term->parent ) {
					$parent = get_term( $term->parent, 'product_cat' );
					if ( $parent && ! is_wp_error( $parent ) ) {
						$link = get_term_link( $parent );
						if ( ! is_wp_error( $link ) ) {
							$breadcrumbs[] = array(
								'@type'    => 'ListItem',
								'position' => 3,
								'name'     => $parent->name,
								'item'     => $link,
							);
						}
					}
				}
				$link = get_term_link( $term );
				if ( ! is_wp_error( $link ) ) {
					$breadcrumbs[] = array(
						'@type'    => 'ListItem',
						'position' => count( $breadcrumbs ) + 1,
						'name'     => $term->name,
						'item'     => $link,
					);
				}
			}
		} elseif ( is_singular() ) {
			$breadcrumbs[] = array(
				'@type'    => 'ListItem',
				'position' => 2,
				'name'     => get_the_title(),
				'item'     => get_permalink(),
			);
		}
	}

	if ( count( $breadcrumbs ) > 1 ) {
		$graph[] = array(
			'@type'           => 'BreadcrumbList',
			'itemListElement' => $breadcrumbs,
		);
	}

	if ( function_exists( 'is_product' ) && is_product() ) {
		$product = wc_get_product( get_queried_object_id() );
		if ( $product ) {
			$images = array();
			$image_id = $product->get_image_id();
			if ( $image_id ) {
				$src = wp_get_attachment_image_src( $image_id, 'full' );
				if ( $src ) {
					$images[] = $src[0];
				}
			}
			foreach ( $product->get_gallery_image_ids() as $gallery_id ) {
				$src = wp_get_attachment_image_src( $gallery_id, 'full' );
				if ( $src ) {
					$images[] = $src[0];
				}
			}

			$item = array(
				'@type'       => 'Product',
				'@id'         => get_permalink() . '#product',
				'name'        => $product->get_name(),
				'sku'         => $product->get_sku(),
				'description' => wp_strip_all_tags( $product->get_short_description() ? $product->get_short_description() : $product->get_description() ),
				'url'         => get_permalink(),
				'brand'       => array(
					'@type' => 'Brand',
					'name'  => netelec_product_brand_name( $product->get_id() ),
				),
				'offers'      => array(
					'@type'         => 'Offer',
					'url'           => get_permalink(),
					'priceCurrency' => get_woocommerce_currency(),
					'price'         => $product->get_price(),
					'availability'  => $product->is_in_stock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
					'itemCondition' => 'https://schema.org/NewCondition',
					'seller'        => array( '@id' => home_url( '/#organization' ) ),
				),
			);

			if ( $images ) {
				$item['image'] = $images;
			}
			$model = netelec_product_model( $product->get_id() );
			if ( $model ) {
				$item['mpn'] = $model;
			}
			if ( $product->get_review_count() > 0 && $product->get_average_rating() > 0 ) {
				$item['aggregateRating'] = array(
					'@type'       => 'AggregateRating',
					'ratingValue' => $product->get_average_rating(),
					'reviewCount' => $product->get_review_count(),
				);
			}

			$graph[] = $item;
		}
	}

	echo '<script type="application/ld+json">' . wp_json_encode(
		array(
			'@context' => 'https://schema.org',
			'@graph'   => $graph,
		),
		JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
	) . '</script>' . "\n";
}
add_action( 'wp_head', 'netelec_structured_data', 2 );

/**
 * Add the sitemap to robots.txt.
 *
 * @param string $output Robots output.
 * @param bool   $public Whether the site is public.
 * @return string
 */
function netelec_robots_txt( $output, $public ) {
	if ( $public ) {
		$output .= "\nSitemap: " . home_url( '/wp-sitemap.xml' ) . "\n";
	}
	return $output;
}
add_filter( 'robots_txt', 'netelec_robots_txt', 10, 2 );

/**
 * Keep internal search results out of the index.
 *
 * @param array $robots Robots directives.
 * @return array
 */
function netelec_robots_meta( $robots ) {
	if ( is_search() ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
	}
	return $robots;
}
add_filter( 'wp_robots', 'netelec_robots_meta' );
