<?php
/**
 * Front page template.
 *
 * @package VBX_Theme
 */

get_header();
?>

<main id="primary" class="site-main">
	<?php get_template_part( 'template-parts/home/hero' ); ?>
	<?php get_template_part( 'template-parts/home/solutions' ); ?>
	<?php get_template_part( 'template-parts/home/products' ); ?>
	<?php get_template_part( 'template-parts/home/partners' ); ?>
	<?php get_template_part( 'template-parts/home/projects' ); ?>
	<?php get_template_part( 'template-parts/home/why' ); ?>
</main>

<?php
get_footer();
