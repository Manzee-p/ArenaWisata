<?php
/** Shared site footer. */
?>
<footer class="site-footer">
	<div class="site-footer__inner">
		<div class="footer-company">
			<a class="footer-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/fresh-logo-white.png' ); ?>" alt="Fresh Consultant">
			</a>
			<h2><?php echo esc_html( get_theme_mod( 'arena_company_name', 'PT FRESH GALANG MANDIRI' ) ); ?></h2>
			<p class="footer-company__address"><?php echo esc_html( get_theme_mod( 'arena_company_address', 'No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162' ) ); ?></p>
			<div class="footer-certifications">
				<div><span><?php esc_html_e( 'Terdaftar di', 'arena-wisata' ); ?></span><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/certification-alpk3.png' ); ?>" alt="ALPK3 Indonesia" loading="lazy"></div>
				<div><span><?php esc_html_e( 'Tersertifikasi', 'arena-wisata' ); ?></span><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/certification-iso.png' ); ?>" alt="ISO 9001:2015 dan ISO 45001:2018" loading="lazy"></div>
			</div>
		</div>
		<div class="footer-navigation">
			<h2><?php esc_html_e( 'Navigasi', 'arena-wisata' ); ?></h2>
			<?php
			if ( has_nav_menu( 'footer' ) ) {
				wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'menu_class' => 'footer-nav__list', 'depth' => 1 ) );
			} else {
				?>
				<ul class="footer-nav__list">
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Beranda', 'arena-wisata' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/tentang-kami/' ) ); ?>"><?php esc_html_e( 'Tentang Kami', 'arena-wisata' ); ?></a></li>
					<li><a href="<?php echo esc_url( get_permalink( get_page_by_path( 'kontak' ) ) ?: home_url( '/kontak/' ) ); ?>"><?php esc_html_e( 'Kontak', 'arena-wisata' ); ?></a></li>
					<li><a href="<?php echo esc_url( get_permalink( get_page_by_path( 'artikel' ) ) ?: home_url( '/artikel/' ) ); ?>"><?php esc_html_e( 'Artikel', 'arena-wisata' ); ?></a></li>
					<li><a href="<?php echo esc_url( get_permalink( get_page_by_path( 'aktivitas' ) ) ?: home_url( '/aktivitas/' ) ); ?>"><?php esc_html_e( 'Aktivitas', 'arena-wisata' ); ?></a></li>
				</ul>
				<?php
			}
			?>
		</div>
		<div class="footer-contact">
			<h2><?php esc_html_e( 'Butuh bantuan?', 'arena-wisata' ); ?></h2>
			<a class="footer-contact__item" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', get_theme_mod( 'arena_phone', '(0274) 422-1986' ) ) ); ?>"><span class="footer-contact__icon" aria-hidden="true">☎</span><span><span><?php esc_html_e( 'Kontak', 'arena-wisata' ); ?></span><span><?php echo esc_html( get_theme_mod( 'arena_phone', '(0274) 422-1986' ) ); ?></span></span></a>
			<a class="footer-contact__item" href="mailto:<?php echo esc_attr( sanitize_email( get_theme_mod( 'arena_email', 'fresh_consultant@yahoo.com' ) ) ); ?>"><span class="footer-contact__icon" aria-hidden="true">✉</span><span><span><?php esc_html_e( 'Email', 'arena-wisata' ); ?></span><span><?php echo esc_html( get_theme_mod( 'arena_email', 'fresh_consultant@yahoo.com' ) ); ?></span></span></a>
		</div>
	</div>
	<div class="site-footer__bottom">
		<p><?php echo esc_html( sprintf( __( 'Copyright %1$s. %2$s', 'arena-wisata' ), gmdate( 'Y' ), get_theme_mod( 'arena_company_name', 'PT FRESH GALANG MANDIRI' ) ) ); ?></p>
		<div class="footer-social" aria-label="<?php esc_attr_e( 'Media sosial', 'arena-wisata' ); ?>">
			<?php
			$socials = array( 'LinkedIn' => 'linkedin', 'Instagram' => 'instagram', 'Facebook' => 'facebook', 'YouTube' => 'youtube', 'TikTok' => 'tiktok' );
			foreach ( $socials as $label => $setting ) :
				$url = get_theme_mod( 'arena_social_' . $setting, '' );
				if ( $url ) :
					?>
					<a href="<?php echo esc_url( $url ); ?>" aria-label="<?php echo esc_attr( $label ); ?>" target="_blank" rel="noopener noreferrer"><span aria-hidden="true"><?php echo esc_html( strtoupper( substr( $label, 0, 1 ) ) ); ?></span></a>
					<?php
				endif;
			endforeach;
			?>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
