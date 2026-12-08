<?php
/**
 * Generic page.
 *
 * @package fresh-consultant-theme
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article class="section">
		<div class="container prose">
			<h1><?php the_title(); ?></h1>
			<?php the_content(); ?>
		</div>
	</article>
	<?php
endwhile;

get_footer();
