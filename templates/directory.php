<?php
/**
 * Directory template.
 *
 * Copy to yourtheme/kaae-institution-directory/directory.php to override.
 *
 * @var array $args { @type WP_Query $query Published institutions. }
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$query = $args['query'];
?>
<div class="kaae-id-directory">
	<?php if ( ! $query->have_posts() ) : ?>
		<p class="kaae-id-empty"><?php esc_html_e( 'No institutions have been published yet.', 'kaae-institution-directory' ); ?></p>
	<?php else : ?>
		<ul class="kaae-id-grid" role="list">
			<?php
			while ( $query->have_posts() ) :
				$query->the_post();
				$post_id = get_the_ID();
				$locked = post_password_required( $post_id );
				$logo    = $locked ? '' : kaae_id_get_logo( $post_id, 'thumbnail' );
				$acronym = $locked ? '' : kaae_id_get_value( 'institution_acronym', $post_id );
				$city    = $locked ? '' : kaae_id_get_value( 'institution_city', $post_id );
				$types   = $locked ? array() : kaae_id_get_types( $post_id );
				$phase   = $locked ? '' : kaae_id_get_value( 'accreditation_phase', $post_id );
				$status  = $locked ? '' : kaae_id_get_value( 'phase_status', $post_id );
				$meta    = array_filter( array_merge( array( $city ), $types ) );
				?>
				<li class="kaae-id-card">
					<?php if ( $logo ) : ?>
						<div class="kaae-id-card__logo"><?php echo $logo; // phpcs:ignore WordPress.Security.EscapeOutput -- built by wp_get_attachment_image(). ?></div>
					<?php endif; ?>

					<div class="kaae-id-card__body">
						<h3 class="kaae-id-card__title" dir="auto">
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h3>

						<?php if ( $locked ) : ?>
							<p class="kaae-id-card__meta"><?php esc_html_e( 'This profile is password protected.', 'kaae-institution-directory' ); ?></p>
						<?php endif; ?>

						<?php if ( $acronym ) : ?>
							<p class="kaae-id-card__acronym" dir="auto"><?php echo esc_html( $acronym ); ?></p>
						<?php endif; ?>

						<?php if ( $meta ) : ?>
							<p class="kaae-id-card__meta" dir="auto"><?php echo esc_html( implode( ' · ', $meta ) ); ?></p>
						<?php endif; ?>

						<?php if ( $phase || $status ) : ?>
							<p class="kaae-id-badges">
								<?php if ( $phase ) : ?>
									<span class="kaae-id-badge">
										<span class="screen-reader-text"><?php esc_html_e( 'Phase:', 'kaae-institution-directory' ); ?></span>
										<?php echo esc_html( $phase ); ?>
									</span>
								<?php endif; ?>
								<?php if ( $status ) : ?>
									<span class="kaae-id-badge kaae-id-badge--status">
										<span class="screen-reader-text"><?php esc_html_e( 'Phase status:', 'kaae-institution-directory' ); ?></span>
										<?php echo esc_html( $status ); ?>
									</span>
								<?php endif; ?>
							</p>
						<?php endif; ?>

						<a class="kaae-id-card__more" href="<?php the_permalink(); ?>">
							<?php esc_html_e( 'View profile', 'kaae-institution-directory' ); ?>
							<span class="screen-reader-text"><?php the_title(); ?></span>
						</a>
					</div>
				</li>
			<?php endwhile; ?>
		</ul>
	<?php endif; ?>
</div>
