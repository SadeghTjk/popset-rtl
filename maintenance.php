<?php
/**
 * POPSET RTL — Cute Maintenance Mode Template
 *
 * @package POPSET_RTL
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$opts  = function_exists( 'popset_get_options' ) ? popset_get_options() : array();
$mopts = function_exists( 'popset_get_maintenance_options' ) ? popset_get_maintenance_options() : array();

$primary   = $opts['primary_color'] ?? '#4f46e5';
$secondary = $opts['secondary_color'] ?? '#8b5cf6';
$surface   = $opts['surface_color'] ?? '#eef2ff';

$title     = $mopts['title'] ?? 'داریم ست‌های جدید رو اتو می‌کنیم! ✨';
$message   = $mopts['message'] ?? 'فروشگاه برای یه آپدیت کوچولو و اضافه کردن کلی طرح فانتزی جدید موقتاً در حال به‌روزرسانی است. خیلی زود برمی‌گردیم!';
$eta       = $mopts['eta'] ?? 'زمان تقریبی بازگشت: کمتر از ۱ ساعت';
$instagram = $opts['instagram_url'] ?? '';
$telegram  = $opts['telegram_url'] ?? '';
$whatsapp  = $opts['whatsapp_url'] ?? '';
$phone     = $opts['support_phone'] ?? '';
?><!doctype html>
<html dir="rtl" lang="fa-IR">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
	<meta name="robots" content="noindex, nofollow">
	<title><?php bloginfo( 'name' ); ?> — در حال به‌روزرسانی</title>
	<link rel="preload" href="<?php echo esc_url( get_template_directory_uri() . '/assets/fonts/YekanBakhNoEn-VF.woff2' ); ?>" as="font" type="font/woff2" crossorigin>
	<style>
		@font-face { font-family: "YekanBakh"; src: url("<?php echo esc_url( get_template_directory_uri() . '/assets/fonts/YekanBakhNoEn-VF.woff2' ); ?>") format("woff2"); font-weight: 100 1000; font-display: swap; }
		:root {
			--p: <?php echo esc_attr( $primary ); ?>;
			--s: <?php echo esc_attr( $secondary ); ?>;
			--surf: <?php echo esc_attr( $surface ); ?>;
			--mint: #10b981;
			--amber: #f59e0b;
			--ink: #0f172a;
			--muted: #64748b;
		}
		*, *::before, *::after { box-sizing: border-box; }
		html, body {
			margin: 0;
			min-height: 100dvh;
			font-family: "YekanBakh", system-ui, -apple-system, sans-serif;
			background: radial-gradient(circle at 15% 15%, var(--surf) 0%, #f8fafc 45%, #fff 100%);
			color: var(--ink);
			display: grid;
			place-items: center;
			padding: 20px;
			overflow-x: hidden;
		}

		/* Floating ambient blobs */
		.blob {
			position: fixed;
			border-radius: 50%;
			filter: blur(55px);
			opacity: 0.35;
			z-index: 0;
			pointer-events: none;
			animation: drift 10s ease-in-out infinite alternate;
		}
		.blob-1 { width: 260px; height: 260px; background: var(--p); top: -60px; right: -60px; }
		.blob-2 { width: 220px; height: 220px; background: var(--s); bottom: -50px; left: -50px; animation-delay: -4s; }
		.blob-3 { width: 140px; height: 140px; background: var(--mint); bottom: 20%; right: 10%; animation-delay: -2s; }

		@keyframes drift {
			from { transform: translate(0, 0) scale(1); }
			to   { transform: translate(24px, -20px) scale(1.1); }
		}

		.card {
			position: relative;
			z-index: 2;
			width: 100%;
			max-width: 470px;
			background: rgba(255, 255, 255, 0.88);
			backdrop-filter: blur(18px);
			-webkit-backdrop-filter: blur(18px);
			border: 1.5px solid rgba(226, 232, 240, 0.9);
			border-radius: 30px;
			padding: 32px 24px 26px;
			text-align: center;
		}

		.brand-pill {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			padding: 5px 14px;
			border-radius: 999px;
			background: var(--surf);
			color: var(--p);
			font-size: 0.8rem;
			font-weight: 800;
			margin-bottom: 18px;
		}
		.brand-dot {
			width: 9px;
			height: 9px;
			border-radius: 50%;
			background: var(--p);
			animation: pulse 1.6s ease-in-out infinite;
		}
		@keyframes pulse {
			0%, 100% { transform: scale(1); opacity: 1; }
			50% { transform: scale(1.4); opacity: 0.55; }
		}

		/* Cute animated wardrobe illustration */
		.scene {
			position: relative;
			width: 190px;
			height: 165px;
			margin: 0 auto 14px;
		}
		.tee-swing {
			transform-origin: 95px 24px;
			animation: swing 3.4s ease-in-out infinite;
		}
		@keyframes swing {
			0%, 100% { transform: rotate(-4deg); }
			50% { transform: rotate(4deg); }
		}

		.sticker {
			position: absolute;
			width: 38px;
			height: 38px;
			border-radius: 14px;
			background: #fff;
			border: 1px solid #e2e8f0;
			display: grid;
			place-items: center;
			font-size: 1.15rem;
			animation: floatY 3.2s ease-in-out infinite;
		}
		.s-1 { top: 8px; right: 0; animation-delay: 0s; }
		.s-2 { top: 18px; left: 0; animation-delay: -1.1s; }
		.s-3 { bottom: 10px; right: 12px; animation-delay: -2s; }
		.s-4 { bottom: 14px; left: 10px; animation-delay: -0.6s; }

		@keyframes floatY {
			0%, 100% { transform: translateY(0) rotate(-4deg); }
			50% { transform: translateY(-9px) rotate(5deg); }
		}

		h1 {
			margin: 0 0 10px;
			font-size: 1.38rem;
			font-weight: 900;
			line-height: 1.45;
		}
		.desc {
			margin: 0 0 20px;
			font-size: 0.9rem;
			color: var(--muted);
			line-height: 1.8;
		}

		/* Cute animated progress pill */
		.eta-box {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 12px 14px;
			margin-bottom: 20px;
		}
		.eta-text {
			font-size: 0.8rem;
			font-weight: 800;
			color: var(--ink);
			margin: 0 0 8px;
		}
		.bar-track {
			height: 8px;
			border-radius: 99px;
			background: #e2e8f0;
			overflow: hidden;
		}
		.bar-fill {
			width: 45%;
			height: 100%;
			border-radius: 99px;
			background: linear-gradient(90deg, var(--p), var(--s), var(--mint));
			animation: shimmer 2.2s ease-in-out infinite;
		}
		@keyframes shimmer {
			0%   { transform: translateX(120%); }
			100% { transform: translateX(-220%); }
		}

		.socials {
			display: flex;
			flex-wrap: wrap;
			justify-content: center;
			gap: 8px;
			margin-bottom: 18px;
		}
		.btn-social {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			padding: 10px 16px;
			border-radius: 14px;
			font-size: 0.82rem;
			font-weight: 800;
			text-decoration: none;
			color: #fff;
			background: linear-gradient(135deg, var(--p), var(--s));
			transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
		}
		.btn-social:hover { transform: translateY(-2px) scale(1.03); }
		.btn-social.is-outline {
			background: #fff;
			color: var(--ink);
			border: 1.5px solid #e2e8f0;
		}

		.footer-meta {
			font-size: 0.75rem;
			color: var(--muted);
			display: flex;
			justify-content: center;
			align-items: center;
			gap: 12px;
		}
		.footer-meta a {
			color: var(--muted);
			text-decoration: underline;
			text-underline-offset: 3px;
		}
	</style>
</head>
<body>
	<div class="blob blob-1" aria-hidden="true"></div>
	<div class="blob blob-2" aria-hidden="true"></div>
	<div class="blob blob-3" aria-hidden="true"></div>

	<main class="card">
		<div class="brand-pill">
			<span class="brand-dot" aria-hidden="true"></span>
			<span><?php bloginfo( 'name' ); ?> • در حال آماده‌سازی</span>
		</div>

		<div class="scene" aria-hidden="true">
			<span class="sticker s-1">🕷️</span>
			<span class="sticker s-2">🎀</span>
			<span class="sticker s-3">🧽</span>
			<span class="sticker s-4">✨</span>

			<svg viewBox="0 0 190 165" width="190" height="165" fill="none">
				<!-- Hanger Hook -->
				<path d="M95 10 C95 4, 104 4, 104 11 C104 16, 95 17, 95 23" stroke="#334155" stroke-width="3.5" stroke-linecap="round"/>
				<g class="tee-swing">
					<!-- Hanger Bar -->
					<path d="M95 23 L52 46 C49 48, 50 52, 54 52 L136 52 C140 52, 141 48, 138 46 Z" stroke="#334155" stroke-width="3.5" stroke-linejoin="round" fill="#f1f5f9"/>
					<!-- Cute T-Shirt Body -->
					<path d="M62 48 L36 66 L50 88 L64 78 L64 142 C64 148, 69 152, 75 152 L115 152 C121 152, 126 148, 126 142 L126 78 L140 88 L154 66 L128 48 C119 57, 108 61, 95 61 C82 61, 71 57, 62 48 Z" fill="url(#teeGrad)" stroke="#0f172a" stroke-width="3" stroke-linejoin="round"/>
					<!-- Kawaii Smiling Face on Shirt -->
					<circle cx="83" cy="98" r="3.8" fill="#ffffff"/>
					<circle cx="107" cy="98" r="3.8" fill="#ffffff"/>
					<ellipse cx="75" cy="105" rx="4.5" ry="2.5" fill="#fda4af" opacity="0.85"/>
					<ellipse cx="115" cy="105" rx="4.5" ry="2.5" fill="#fda4af" opacity="0.85"/>
					<path d="M89 105 Q95 112 101 105" stroke="#ffffff" stroke-width="3" stroke-linecap="round"/>
				</g>
				<defs>
					<linearGradient id="teeGrad" x1="36" y1="48" x2="154" y2="152" gradientUnits="userSpaceOnUse">
						<stop stop-color="<?php echo esc_attr( $primary ); ?>"/>
						<stop offset="1" stop-color="<?php echo esc_attr( $secondary ); ?>"/>
					</linearGradient>
				</defs>
			</svg>
		</div>

		<h1><?php echo esc_html( $title ); ?></h1>
		<p class="desc"><?php echo esc_html( $message ); ?></p>

		<?php if ( ! empty( $eta ) ) : ?>
			<div class="eta-box">
				<p class="eta-text"><?php echo esc_html( $eta ); ?></p>
				<div class="bar-track"><div class="bar-fill"></div></div>
			</div>
		<?php endif; ?>

		<?php if ( $instagram || $telegram || $whatsapp ) : ?>
			<div class="socials">
				<?php if ( $instagram ) : ?>
					<a class="btn-social" href="<?php echo esc_url( $instagram ); ?>" target="_blank" rel="noopener">اینستاگرام ما</a>
				<?php endif; ?>
				<?php if ( $telegram ) : ?>
					<a class="btn-social is-outline" href="<?php echo esc_url( $telegram ); ?>" target="_blank" rel="noopener">تلگرام</a>
				<?php endif; ?>
				<?php if ( $whatsapp ) : ?>
					<a class="btn-social is-outline" href="<?php echo esc_url( $whatsapp ); ?>" target="_blank" rel="noopener">واتساپ</a>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<div class="footer-meta">
			<?php if ( $phone ) : ?>
				<span>پشتیبانی: <?php echo esc_html( function_exists( 'popset_to_persian_digits' ) ? popset_to_persian_digits( $phone ) : $phone ); ?></span>
				<span>•</span>
			<?php endif; ?>
			<a href="<?php echo esc_url( wp_login_url() ); ?>">ورود مدیر</a>
		</div>
	</main>
</body>
</html>