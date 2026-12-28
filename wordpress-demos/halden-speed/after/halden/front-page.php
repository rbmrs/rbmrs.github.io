<?php
get_header();
$counts = halden_article_counts();
?>
<main>
	<h1 class="intro">Buildings that settle into the place they stand.</h1>
	<section class="slides" aria-label="Featured projects">
		<div class="slides__track" tabindex="0">
			<?php foreach ( halden_slides() as $i => $p ) : ?>
				<div class="slide" id="slide-<?php echo (int) $i; ?>">
					<?php
					echo get_the_post_thumbnail(
						$p,
						'halden-wide',
						array(
							'alt'           => $p->post_excerpt,
							'sizes'         => '100vw',
							// The first photo is what people wait for. The rest can come later.
							'loading'       => 0 === $i ? 'eager' : 'lazy',
							'fetchpriority' => 0 === $i ? 'high' : 'auto',
						)
					);
					?>
					<p class="slide__name"><?php echo esc_html( $p->post_title ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
		<div class="slides__nav">
			<button type="button" data-step="-1" aria-label="Previous project">←</button>
			<button type="button" data-step="1" aria-label="Next project">→</button>
		</div>
	</section>
	<section class="projects" id="projects">
		<h2>Projects</h2>
		<div class="grid">
			<?php foreach ( halden_projects() as $p ) : ?>
				<article class="project">
					<?php echo get_the_post_thumbnail( $p, 'halden-card', array( 'alt' => $p->post_excerpt, 'sizes' => '(max-width: 800px) 90vw, 30vw', 'loading' => 'lazy' ) ); ?>
					<h3><?php echo esc_html( $p->post_title ); ?></h3>
					<p><?php echo esc_html( get_post_meta( $p->ID, 'place', true ) ); ?> · <?php echo (int) ( $counts[ $p->ID ] ?? 0 ); ?> journal entries</p>
				</article>
			<?php endforeach; ?>
		</div>
	</section>
	<section class="practice" id="practice">
		<h2>Practice</h2>
		<ul>
			<li><?php echo halden_icon( 'drawing' ); ?><h3>Drawing</h3><p>Every scheme starts on paper, on site, in bad weather.</p></li>
			<li><?php echo halden_icon( 'material' ); ?><h3>Material</h3><p>Timber first. Concrete where the ground asks for it.</p></li>
			<li><?php echo halden_icon( 'building' ); ?><h3>Building</h3><p>One architect stays with the job until the keys are handed over.</p></li>
		</ul>
	</section>
	<section class="journal" id="journal">
		<h2>Most read in the journal</h2>
		<ol>
			<?php foreach ( halden_most_read() as $a ) : ?>
				<li><a href="<?php echo esc_url( get_permalink( $a ) ); ?>"><?php echo esc_html( $a->post_title ); ?></a></li>
			<?php endforeach; ?>
		</ol>
	</section>
</main>
<?php get_footer(); ?>
