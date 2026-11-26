<?php
/**
 * Template Name: Immensive – Blog
 *
 * Blog index built from the approved prototype (blog.html): intro, the most
 * read post as the featured article, then the grid of the other posts with
 * category filters. "Most read" = highest `immensive_views` post meta, counted
 * on every single-post view (see immensive_count_post_views() in
 * functions.php); posts that were never opened fall back to newest first.
 * With no posts the page shows an empty state. Styles: assets/css/blog.css
 * (scoped under .svz); script: assets/js/blog.js.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$immensive_posts = get_posts(
	array(
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'posts_per_page' => 60,
		'no_found_rows'  => true,
	)
);

// Most read first; ties (and never-opened posts) newest first.
usort(
	$immensive_posts,
	static function ( $a, $b ) {
		$va = (int) get_post_meta( $a->ID, 'immensive_views', true );
		$vb = (int) get_post_meta( $b->ID, 'immensive_views', true );
		if ( $va !== $vb ) {
			return $vb <=> $va;
		}
		return strcmp( $b->post_date, $a->post_date );
	}
);

$immensive_featured = $immensive_posts ? array_shift( $immensive_posts ) : null;

/** First category name of a post, "Articoli" when it has none. */
$immensive_cat = static function ( $post_id ) {
	$cats = get_the_category( $post_id );
	return $cats ? $cats[0]->name : __( 'Articoli', 'immensive' );
};

$immensive_filters = array();
foreach ( $immensive_posts as $immensive_p ) {
	$immensive_filters[ $immensive_cat( $immensive_p->ID ) ] = true;
}

get_header();
?>

<div class="ih">

	<?php get_template_part( 'template-parts/site-header', null, array( 'service' => 'Servizi Digitali e Innovazione' ) ); ?>

	<main class="svz" id="contenuto">

	<section class="blog-opening">
		<div class="shell">
			<div class="blog-intro">
				<span class="eyebrow"><?php esc_html_e( 'Blog / Immensive', 'immensive' ); ?></span>
				<h1><?php esc_html_e( 'Idee, notizie.', 'immensive' ); ?><br><em><?php esc_html_e( 'Nuove prospettive.', 'immensive' ); ?></em></h1>
				<p><?php esc_html_e( 'Progetti, ricerca e cultura digitale.', 'immensive' ); ?><br><?php esc_html_e( 'Uno spazio per condividere quello che ci muove.', 'immensive' ); ?></p>
			</div>

			<?php if ( $immensive_featured ) : ?>
				<?php $immensive_fid = $immensive_featured->ID; ?>
				<article class="blog-featured" style="margin-top:40px">
					<div class="blog-featured-image<?php echo has_post_thumbnail( $immensive_fid ) ? '' : ' is-placeholder'; ?>">
						<?php if ( has_post_thumbnail( $immensive_fid ) ) : ?>
							<?php echo get_the_post_thumbnail( $immensive_fid, 'large', array( 'alt' => '', 'fetchpriority' => 'high' ) ); ?>
						<?php endif; ?>
						<span class="blog-featured-label"><?php esc_html_e( 'Più letto', 'immensive' ); ?></span>
					</div>
					<div class="blog-featured-copy">
						<div class="blog-meta"><span><?php echo esc_html( $immensive_cat( $immensive_fid ) ); ?></span><span><?php echo esc_html( get_the_date( '', $immensive_fid ) ); ?></span></div>
						<h2><?php echo esc_html( get_the_title( $immensive_fid ) ); ?></h2>
						<p><?php echo esc_html( wp_trim_words( get_the_excerpt( $immensive_fid ), 28 ) ); ?></p>
						<a class="blog-read" href="<?php echo esc_url( get_permalink( $immensive_fid ) ); ?>"><?php esc_html_e( 'Leggi l’articolo', 'immensive' ); ?> <span aria-hidden="true">↗</span></a>
					</div>
				</article>
			<?php endif; ?>
		</div>
	</section>

	<section class="blog-archive">
		<div class="shell">
			<div class="blog-archive-head">
				<div>
					<span class="eyebrow"><?php esc_html_e( 'Da leggere', 'immensive' ); ?></span>
					<h2><?php esc_html_e( 'Altre prospettive.', 'immensive' ); ?></h2>
				</div>
				<p><?php esc_html_e( 'Notizie e approfondimenti', 'immensive' ); ?><br><?php esc_html_e( 'dal mondo Immensive.', 'immensive' ); ?></p>
			</div>

			<?php if ( $immensive_posts ) : ?>
				<div class="blog-filters" role="group" aria-label="<?php esc_attr_e( 'Filtra gli articoli per argomento', 'immensive' ); ?>">
					<button type="button" data-filter="Tutti" aria-pressed="true"><?php esc_html_e( 'Tutti', 'immensive' ); ?></button>
					<?php foreach ( array_keys( $immensive_filters ) as $immensive_f ) : ?>
						<button type="button" data-filter="<?php echo esc_attr( $immensive_f ); ?>" aria-pressed="false"><?php echo esc_html( $immensive_f ); ?></button>
					<?php endforeach; ?>
				</div>
				<p class="blog-filter-status" role="status" aria-live="polite"></p>
			<?php endif; ?>

			<div class="blog-grid">
				<?php if ( $immensive_posts ) : ?>
					<?php foreach ( $immensive_posts as $immensive_p ) : ?>
						<?php $immensive_pid = $immensive_p->ID; ?>
						<article class="blog-card" data-category="<?php echo esc_attr( $immensive_cat( $immensive_pid ) ); ?>">
							<div class="blog-card-image<?php echo has_post_thumbnail( $immensive_pid ) ? '' : ' is-placeholder'; ?>">
								<?php if ( has_post_thumbnail( $immensive_pid ) ) : ?>
									<?php echo get_the_post_thumbnail( $immensive_pid, 'medium_large', array( 'alt' => '', 'loading' => 'lazy' ) ); ?>
								<?php endif; ?>
							</div>
							<div class="blog-card-copy">
								<div class="blog-meta"><span><?php echo esc_html( $immensive_cat( $immensive_pid ) ); ?></span><span><?php echo esc_html( get_the_date( '', $immensive_pid ) ); ?></span></div>
								<h3><?php echo esc_html( get_the_title( $immensive_pid ) ); ?></h3>
								<p><?php echo esc_html( wp_trim_words( get_the_excerpt( $immensive_pid ), 20 ) ); ?></p>
								<a class="blog-read" href="<?php echo esc_url( get_permalink( $immensive_pid ) ); ?>"><?php esc_html_e( 'Leggi l’articolo', 'immensive' ); ?> <span aria-hidden="true">↗</span></a>
							</div>
						</article>
					<?php endforeach; ?>
				<?php else : ?>
					<div class="blog-empty">
						<strong><?php esc_html_e( 'Articoli in arrivo.', 'immensive' ); ?></strong>
						<?php esc_html_e( 'Stiamo preparando i primi contenuti: torna a trovarci presto.', 'immensive' ); ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<?php
	get_template_part(
		'template-parts/contact-cta',
		null,
		array(
			'eyebrow' => __( 'Hai un progetto in mente ?', 'immensive' ),
			'heading' => __( 'Iniziamo', 'immensive' ),
			'label'   => __( 'Contattaci', 'immensive' ),
			'href'    => home_url( '/contatti/' ),
		)
	);
	?>

	</main>

	<?php get_template_part( 'template-parts/site-footer' ); ?>

	<?php get_template_part( 'template-parts/demo-modal', null, array( 'product' => 'Servizi Digitali e Innovazione', 'variant' => 'service' ) ); ?>

</div>

<?php
get_footer();
