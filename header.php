<?php
/** Shared site header. */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#2454a6">
	<script>document.documentElement.classList.add('js');</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main-content"><?php esc_html_e( 'Lewati ke konten', 'arena-wisata' ); ?></a>
<header class="site-header" data-site-header>
	<div class="site-header__inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
			<img class="brand__logo" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/fresh-logo-blue.png' ); ?>" alt="Fresh Consultant" width="154" height="78">
		</a>
		<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation" data-menu-toggle>
			<span class="menu-toggle__icon" aria-hidden="true"><span></span><span></span><span></span></span>
			<span data-menu-label><?php esc_html_e( 'Menu', 'arena-wisata' ); ?></span>
		</button>
		<nav class="primary-nav" id="primary-navigation" aria-label="<?php esc_attr_e( 'Navigasi utama', 'arena-wisata' ); ?>" data-primary-nav>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'primary-nav__list',
					'fallback_cb'    => false,
					'depth'          => 2,
				)
			);
			?>
			<?php if ( ! has_nav_menu( 'primary' ) ) : ?>
				<ul class="primary-nav__list">
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Beranda', 'arena-wisata' ); ?></a></li>
					<li><a href="<?php echo esc_url( get_post_type_archive_link( 'training' ) ); ?>"><?php esc_html_e( 'Pelatihan', 'arena-wisata' ); ?></a></li>
					<li><a href="<?php echo esc_url( get_permalink( get_page_by_path( 'artikel' ) ) ?: home_url( '/artikel/' ) ); ?>"><?php esc_html_e( 'Artikel', 'arena-wisata' ); ?></a></li>
					<li><a href="<?php echo esc_url( get_permalink( get_page_by_path( 'aktivitas' ) ) ?: home_url( '/aktivitas/' ) ); ?>"><?php esc_html_e( 'Aktivitas', 'arena-wisata' ); ?></a></li>
					<li><a href="<?php echo esc_url( get_permalink( get_page_by_path( 'kontak' ) ) ?: home_url( '/kontak/' ) ); ?>"><?php esc_html_e( 'Kontak', 'arena-wisata' ); ?></a></li>
				</ul>
			<?php endif; ?>
			<?php /* Tombol CTA khusus mobile (tombol header disembunyikan di layar kecil) */ ?>
			<a class="button button--mobile" href="<?php echo esc_url( get_permalink( get_page_by_path( 'kontak' ) ) ?: home_url( '/kontak/' ) ); ?>"><?php esc_html_e( 'Hubungi Kami', 'arena-wisata' ); ?></a>
		</nav>
		<div class="site-header__actions">
			<button class="search-toggle" type="button" aria-expanded="false" aria-controls="header-search" aria-label="<?php esc_attr_e( 'Buka pencarian', 'arena-wisata' ); ?>" data-search-toggle>
				<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.7"></circle><path d="m16 16 4.2 4.2"></path></svg>
			</button>
			<a class="button button--header" href="<?php echo esc_url( get_permalink( get_page_by_path( 'kontak' ) ) ?: home_url( '/kontak/' ) ); ?>"><?php esc_html_e( 'Hubungi Kami', 'arena-wisata' ); ?></a>
		</div>
	</div>
	<div class="header-search" id="header-search" hidden data-header-search>
		<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="screen-reader-text" for="header-search-input"><?php esc_html_e( 'Cari pelatihan', 'arena-wisata' ); ?></label>
			<input id="header-search-input" type="search" name="s" autocomplete="off" enterkeyhint="search" placeholder="<?php esc_attr_e( 'Cari pelatihan atau kompetensi...', 'arena-wisata' ); ?>">
			<input type="hidden" name="post_type" value="training">
			<button class="button" type="submit"><?php esc_html_e( 'Cari', 'arena-wisata' ); ?></button>
		</form>
	</div>
</header>
