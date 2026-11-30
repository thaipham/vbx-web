<?php
/**
 * The main template file.
 *
 * @package VBX_Theme
 */

get_header();
?>

<main id="primary" class="site-main">
	<section class="section">
		<div class="container" style="max-width: 860px;">
			<?php if ( have_posts() ) : ?>

				<?php if ( is_home() && ! is_front_page() ) : ?>
					<header class="page-header" style="margin-bottom: 2rem;">
						<h1 class="page-title"><?php single_post_title(); ?></h1>
					</header>
				<?php endif; ?>

				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/content', get_post_type() );
				endwhile;

				the_posts_navigation();
				?>

			<?php else : ?>

				<?php get_template_part( 'template-parts/content', 'none' ); ?>

			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();
