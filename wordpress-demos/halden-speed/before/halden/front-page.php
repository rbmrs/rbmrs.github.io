<?php get_header(); ?>
<main>
	<h1 class="intro">Buildings that settle into the place they stand.</h1>
	<section class="slides" aria-label="Featured projects">
		<?php foreach ( halden_slides() as $p ) : ?>
			<div class="slide">
				<img src="<?php echo esc_url( get_the_post_thumbnail_url( $p, 'full' ) ); ?>" alt="<?php echo esc_attr( $p->post_excerpt ); ?>">
				<p class="slide__name"><?php echo esc_html( $p->post_title ); ?></p>
			</div>
		<?php endforeach; ?>
	</section>
	<section class="projects" id="projects">
		<h2>Projects</h2>
		<div class="grid">
			<?php foreach ( halden_projects() as $p ) : ?>
				<article class="project wow">
					<img src="<?php echo esc_url( get_the_post_thumbnail_url( $p, 'full' ) ); ?>" alt="<?php echo esc_attr( $p->post_excerpt ); ?>">
					<h3><?php echo esc_html( $p->post_title ); ?></h3>
					<p><?php echo esc_html( get_post_meta( $p->ID, 'place', true ) ); ?> · <?php echo (int) halden_article_count( $p->ID ); ?> journal entries</p>
				</article>
			<?php endforeach; ?>
		</div>
	</section>
	<section class="practice" id="practice">
		<h2>Practice</h2>
		<ul>
			<li><i class="fa-solid fa-compass-drafting" aria-hidden="true"></i><h3>Drawing</h3><p>Every scheme starts on paper, on site, in bad weather.</p></li>
			<li><i class="fa-solid fa-tree" aria-hidden="true"></i><h3>Material</h3><p>Timber first. Concrete where the ground asks for it.</p></li>
			<li><i class="fa-solid fa-helmet-safety" aria-hidden="true"></i><h3>Building</h3><p>One architect stays with the job until the keys are handed over.</p></li>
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
