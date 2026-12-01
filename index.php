<?php
/**
 * The main template file.
 *
 * This is the most generic template file in the theme and the one WordPress
 * requires for every classic theme. It is used to display the blog posts
 * index (including a "latest posts" front page) and is the final fallback
 * for any request no more specific template matches.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Advisers_Multipurpose
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="site-main">

	<?php
	/*
	 * On a "latest posts" front page the site title in the header is the
	 * page's H1 (see header.php), so no extra heading is printed here.
	 */
	if ( is_home() && ! is_front_page() ) :
		?>
		<header class="page-header">
			<?php advisers_multipurpose_entry_title( 'h1' ); ?>
		</header>
	<?php elseif ( is_archive() || is_search() ) : ?>
		<header class="page-header">
			<?php
			advisers_multipurpose_entry_title( 'h1' );
			the_archive_description( '<div class="archive-description">', '</div>' );
			?>
		</header>
	<?php endif; ?>

	<?php if ( have_posts() ) : ?>

		<div class="post-list">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/content', get_post_type() );
			endwhile;
			?>
		</div>

		<?php the_posts_pagination( array( 'mid_size' => 2 ) ); ?>

	<?php else : ?>

		<?php get_template_part( 'template-parts/content', 'none' ); ?>

	<?php endif; ?>

</main><!-- #primary -->

<?php
if ( advisers_multipurpose_show_sidebar() ) {
	get_sidebar();
}

get_footer();
