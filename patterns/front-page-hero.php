<?php
/**
 * Title: Front page welcome
 * Slug: tempo-book-it-theme/front-page-hero
 * Categories: featured
 * Description: Welcome heading with a call to action to the booking page.
 *
 * @package tempo-book-it-theme
 */

?>
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|16"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo esc_html__( 'Welcome to the booking portal', 'tempo-book-it-theme' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php /* translators: %s: tenant word for "classes". */ echo esc_html( sprintf( __( 'Book %s, manage your bookings and keep your details up to date — all in one place.', 'tempo-book-it-theme' ), tempo_vocab( 'classes' ) ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|24"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--24)"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( tempo_book_url() ); ?>"><?php /* translators: %s: tenant word for "classes". */ echo esc_html( sprintf( __( 'Book %s', 'tempo-book-it-theme' ), tempo_vocab( 'classes' ) ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
