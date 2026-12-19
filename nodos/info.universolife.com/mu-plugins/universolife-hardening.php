<?php
/**
 * Plugin Name: Universo Life · Blindaje y Estilos Hub Central
 * Description: Protege privacidad de usuarios/correos en REST y archivos de autor, y provee estilos responsivos e interactividad al Hub Central de AVA.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// 1. Bloquear enumeracion publica de usuarios/correos en REST API para visitantes no autenticados.
add_filter( 'rest_endpoints', function( $endpoints ) {
	if ( ! is_user_logged_in() ) {
		unset( $endpoints['/wp/v2/users'] );
		unset( $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
	}
	return $endpoints;
} );

// 2. Redirigir archivos ?author= y /author/... si no hay sesion iniciada.
add_action( 'template_redirect', function() {
	if ( ( is_author() || isset( $_GET['author'] ) ) && ! is_user_logged_in() ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
} );

// 3. Ocultar cabecera/pie genericos en la portada Hub y cargar estilos responsivos del Hub Central.
add_action( 'wp_head', function() {
	if ( ! is_front_page() ) {
		return;
	}
	?>
	<style id="universolife-hub-styles">
		:root {
			--ul-bg: #050814;
			--ul-surface: rgba(13, 21, 43, 0.82);
			--ul-surface-hover: rgba(20, 32, 64, 0.96);
			--ul-border: rgba(56, 189, 248, 0.24);
			--ul-cyan: #00e5ff;
			--ul-violet: #8b5cf6;
			--ul-emerald: #10b981;
			--ul-gold: #f59e0b;
			--ul-text: #f1f5f9;
			--ul-muted: #94a3b8;
		}
		body.home,
		body.home .wp-site-blocks {
			background: radial-gradient(circle at 50% 0%, #10193a 0%, #050814 55%, #03050c 100%) !important;
			color: var(--ul-text) !important;
		}
		body.home header.wp-block-template-part,
		body.home footer.wp-block-template-part {
			display: none !important;
		}
		body.home .wp-block-post-content,
		body.home main {
			padding-top: 0 !important;
			padding-bottom: 0 !important;
			margin-top: 0 !important;
			max-width: 100% !important;
		}
		.ul-hub-root {
			font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
			max-width: 1240px;
			margin: 0 auto;
			padding: 20px 18px 64px;
			color: var(--ul-text);
			line-height: 1.6;
		}
		.ul-topbar {
			display: flex;
			flex-wrap: wrap;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			padding: 14px 22px;
			margin-bottom: 24px;
			border-radius: 18px;
			background: rgba(9, 14, 30, 0.85);
			border: 1px solid rgba(148, 163, 184, 0.18);
			backdrop-filter: blur(12px);
		}
		.ul-brand {
			display: flex;
			align-items: center;
			gap: 12px;
			text-decoration: none;
			color: #fff;
			font-weight: 800;
			letter-spacing: 0.04em;
			font-size: 16px;
		}
		.ul-brand img {
			width: 40px;
			height: 40px;
			border-radius: 10px;
			object-fit: cover;
			border: 1px solid rgba(0, 229, 255, 0.45);
		}
		.ul-nav {
			display: flex;
			flex-wrap: wrap;
			gap: 10px;
			align-items: center;
		}
		.ul-nav a {
			color: #cbd5e1;
			text-decoration: none;
			font-size: 13.5px;
			font-weight: 600;
			padding: 7px 13px;
			border-radius: 999px;
			transition: all 0.2s ease;
		}
		.ul-nav a:hover {
			background: rgba(0, 229, 255, 0.14);
			color: #fff;
		}
		.ul-nav a.ul-nav-cta {
			background: linear-gradient(90deg, #00e5ff, #8b5cf6);
			color: #050814;
			font-weight: 800;
		}
		.ul-hero {
			position: relative;
			overflow: hidden;
			border-radius: 28px;
			border: 1px solid rgba(0, 229, 255, 0.28);
			padding: 46px 28px;
			margin-bottom: 34px;
			background-color: #080f24;
			background-size: cover;
			background-position: center;
			box-shadow: 0 30px 90px rgba(0, 0, 0, 0.55);
			text-align: center;
		}
		.ul-hero::before {
			content: "";
			position: absolute;
			inset: 0;
			background: radial-gradient(circle at 50% 35%, rgba(11, 20, 48, 0.72), rgba(5, 8, 20, 0.93) 75%);
			z-index: 0;
		}
		.ul-hero-inner {
			position: relative;
			z-index: 1;
			max-width: 960px;
			margin: 0 auto;
		}
		.ul-pill {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			padding: 6px 16px;
			border-radius: 999px;
			background: rgba(0, 229, 255, 0.12);
			border: 1px solid rgba(0, 229, 255, 0.42);
			color: #67e8f9;
			font-size: 12px;
			font-weight: 800;
			letter-spacing: 0.14em;
			text-transform: uppercase;
			margin-bottom: 18px;
		}
		.ul-ava-stage {
			display: grid;
			grid-template-columns: minmax(210px, 1fr) minmax(240px, 300px) minmax(210px, 1fr);
			gap: 22px;
			align-items: center;
			margin: 22px 0 28px;
		}
		@media (max-width: 860px) {
			.ul-ava-stage {
				grid-template-columns: 1fr;
			}
		}
		.ul-orbit-col {
			display: flex;
			flex-direction: column;
			gap: 12px;
			text-align: left;
		}
		.ul-orbit-card {
			background: rgba(13, 21, 46, 0.85);
			border: 1px solid rgba(139, 92, 246, 0.3);
			border-radius: 16px;
			padding: 14px 16px;
			backdrop-filter: blur(8px);
		}
		.ul-orbit-card strong {
			display: block;
			color: #fff;
			font-size: 14px;
			margin-bottom: 3px;
		}
		.ul-orbit-card span {
			display: block;
			color: #cbd5e1;
			font-size: 12.5px;
		}
		.ul-ava-center {
			position: relative;
			padding: 18px;
			border-radius: 26px;
			background: linear-gradient(165deg, rgba(0, 229, 255, 0.14), rgba(139, 92, 246, 0.18));
			border: 1.5px solid rgba(0, 229, 255, 0.55);
			box-shadow: 0 0 50px rgba(0, 229, 255, 0.22);
		}
		.ul-ava-portrait {
			width: 196px;
			height: 196px;
			border-radius: 50%;
			object-fit: cover;
			margin: 0 auto 12px;
			display: block;
			border: 3px solid #00e5ff;
			box-shadow: 0 0 28px rgba(0, 229, 255, 0.45);
		}
		.ul-ava-status {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			font-size: 11.5px;
			font-weight: 700;
			color: #34d399;
			background: rgba(16, 185, 129, 0.14);
			border: 1px solid rgba(16, 185, 129, 0.4);
			padding: 4px 10px;
			border-radius: 999px;
			margin-bottom: 8px;
		}
		.ul-hero h1 {
			margin: 0 0 12px;
			font-size: clamp(28px, 4.2vw, 44px);
			line-height: 1.12;
			font-weight: 900;
			color: #fff;
			letter-spacing: -0.02em;
		}
		.ul-hero p.ul-lead {
			max-width: 780px;
			margin: 0 auto 22px;
			font-size: 16.5px;
			color: #e2e8f0;
		}
		.ul-cta-row {
			display: flex;
			flex-wrap: wrap;
			justify-content: center;
			gap: 12px;
		}
		.ul-btn {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			padding: 13px 22px;
			border-radius: 14px;
			font-weight: 800;
			font-size: 14.5px;
			text-decoration: none;
			transition: transform 0.18s ease, box-shadow 0.18s ease;
		}
		.ul-btn:hover {
			transform: translateY(-2px);
		}
		.ul-btn-primary {
			background: linear-gradient(90deg, #00e5ff, #38bdf8, #8b5cf6);
			color: #050814 !important;
			box-shadow: 0 10px 30px rgba(0, 229, 255, 0.28);
		}
		.ul-btn-secondary {
			background: rgba(255, 255, 255, 0.08);
			border: 1px solid rgba(139, 92, 246, 0.55);
			color: #f8fafc !important;
		}
		.ul-btn-gold {
			background: rgba(245, 158, 11, 0.16);
			border: 1px solid rgba(245, 158, 11, 0.55);
			color: #fde68a !important;
		}
		.ul-section {
			margin-bottom: 42px;
		}
		.ul-sec-head {
			display: flex;
			flex-wrap: wrap;
			align-items: flex-end;
			justify-content: space-between;
			gap: 14px;
			margin-bottom: 20px;
		}
		.ul-sec-kicker {
			font-size: 12px;
			font-weight: 800;
			letter-spacing: 0.14em;
			text-transform: uppercase;
			color: var(--ul-cyan);
			margin-bottom: 5px;
		}
		.ul-sec-title {
			margin: 0;
			font-size: clamp(22px, 3vw, 30px);
			font-weight: 800;
			color: #fff;
		}
		.ul-filters {
			display: flex;
			flex-wrap: wrap;
			gap: 8px;
			margin-bottom: 20px;
		}
		.ul-filter-btn {
			cursor: pointer;
			border: 1px solid rgba(148, 163, 184, 0.28);
			background: rgba(15, 23, 42, 0.78);
			color: #cbd5e1;
			padding: 8px 15px;
			border-radius: 999px;
			font-size: 13px;
			font-weight: 700;
			transition: all 0.2s ease;
		}
		.ul-filter-btn.is-active,
		.ul-filter-btn:hover {
			background: linear-gradient(90deg, #00e5ff, #8b5cf6);
			color: #050814;
			border-color: transparent;
		}
		.ul-bot-grid {
			display: grid;
			grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
			gap: 16px;
		}
		.ul-bot-card {
			display: flex;
			flex-direction: column;
			justify-content: space-between;
			background: var(--ul-surface);
			border: 1px solid var(--ul-border);
			border-radius: 18px;
			padding: 20px;
			transition: transform 0.2s ease, border-color 0.2s ease;
		}
		.ul-bot-card:hover {
			transform: translateY(-3px);
			border-color: rgba(0, 229, 255, 0.65);
			background: var(--ul-surface-hover);
		}
		.ul-bot-tag {
			display: inline-block;
			font-size: 11px;
			font-weight: 800;
			letter-spacing: 0.08em;
			text-transform: uppercase;
			padding: 4px 10px;
			border-radius: 999px;
			background: rgba(139, 92, 246, 0.2);
			color: #c4b5fd;
			margin-bottom: 10px;
		}
		.ul-bot-card h3 {
			margin: 0 0 6px;
			font-size: 18px;
			color: #fff;
		}
		.ul-bot-handle {
			font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
			font-size: 12.5px;
			color: #38bdf8;
			margin-bottom: 10px;
		}
		.ul-bot-card p {
			margin: 0 0 16px;
			font-size: 13.8px;
			color: #cbd5e1;
		}
		.ul-bot-link {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			padding: 10px 14px;
			border-radius: 11px;
			background: rgba(0, 229, 255, 0.14);
			border: 1px solid rgba(0, 229, 255, 0.42);
			color: #67e8f9 !important;
			font-weight: 700;
			font-size: 13.5px;
			text-decoration: none;
		}
		.ul-bot-link:hover {
			background: #00e5ff;
			color: #050814 !important;
		}
		.ul-grid-3 {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(270px, 1fr));
			gap: 18px;
		}
		.ul-card {
			background: var(--ul-surface);
			border: 1px solid rgba(148, 163, 184, 0.22);
			border-radius: 20px;
			padding: 24px;
		}
		.ul-token-feature {
			display: flex;
			flex-wrap: wrap;
			align-items: center;
			gap: 24px;
			background: linear-gradient(135deg, rgba(16, 26, 56, 0.92), rgba(24, 16, 48, 0.92));
			border: 1px solid rgba(245, 158, 11, 0.38);
			border-radius: 24px;
			padding: 28px;
			margin-bottom: 20px;
		}
		.ul-token-feature img {
			width: 110px;
			height: 110px;
			border-radius: 20px;
			object-fit: cover;
			border: 1px solid rgba(245, 158, 11, 0.45);
		}
		.ul-portal-grid {
			display: grid;
			grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
			gap: 14px;
		}
		.ul-portal-card {
			display: block;
			text-decoration: none;
			background: rgba(15, 23, 42, 0.85);
			border: 1px solid rgba(56, 189, 248, 0.22);
			border-radius: 16px;
			padding: 18px;
			color: #f8fafc !important;
			transition: border-color 0.2s ease, transform 0.2s ease;
		}
		.ul-portal-card:hover {
			border-color: #00e5ff;
			transform: translateY(-2px);
		}
		.ul-portal-card small {
			display: block;
			color: #38bdf8;
			font-weight: 700;
			font-size: 11px;
			text-transform: uppercase;
			letter-spacing: 0.08em;
			margin-bottom: 5px;
		}
		.ul-portal-card strong {
			display: block;
			font-size: 16px;
			margin-bottom: 5px;
		}
		.ul-portal-card span {
			display: block;
			font-size: 13px;
			color: #94a3b8;
		}
		.ul-footer {
			margin-top: 40px;
			padding: 24px;
			border-radius: 18px;
			background: rgba(9, 14, 30, 0.9);
			border: 1px solid rgba(148, 163, 184, 0.2);
			display: flex;
			flex-wrap: wrap;
			justify-content: space-between;
			gap: 12px;
			font-size: 13.5px;
			color: #94a3b8;
		}
	</style>
	<?php
} );

add_action( 'wp_footer', function() {
	if ( ! is_front_page() ) {
		return;
	}
	?>
	<script id="universolife-hub-script">
	document.addEventListener('DOMContentLoaded', function() {
		var btns = document.querySelectorAll('.ul-filter-btn');
		var cards = document.querySelectorAll('.ul-bot-card');
		btns.forEach(function(btn) {
			btn.addEventListener('click', function() {
				var cat = btn.getAttribute('data-cat');
				btns.forEach(function(b) { b.classList.remove('is-active'); });
				btn.classList.add('is-active');
				cards.forEach(function(card) {
					var cardCat = card.getAttribute('data-cat') || '';
					if (cat === 'all' || cardCat.indexOf(cat) !== -1) {
						card.style.display = 'flex';
					} else {
						card.style.display = 'none';
					}
				});
			});
		});
	});
	</script>
	<?php
} );
