<?php
/**
 * Portada d'obranovaandorra.com: vídeo de fons, selector de promocions i galeria.
 * Mateix estil que la portada de pisonuevosabadell.com.
 * Rutes: / (català), /es/, /fr/, /en/.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'ONA_PORTAL_VER', '1.5.0' );

/* Promocions que surten a la portada. 'soon' => true = targeta «Pròximament» (sense enllaç). */
function ona_portal_promos() {
	return array(
		array(
			'slug'  => 'aixovall-residencial',
			'name'  => 'Aixovall Residencial',
			'city'  => array( 'ca' => 'Aixovall · Sant Julià de Lòria', 'es' => 'Aixovall · Sant Julià de Lòria', 'fr' => 'Aixovall · Sant Julià de Lòria', 'en' => 'Aixovall · Sant Julià de Lòria' ),
			'desc'  => array(
				'ca' => '15 habitatges d’obra nova d’1, 2 i 3 dormitoris, amb pàrquing i trasters.',
				'es' => '15 viviendas de obra nueva de 1, 2 y 3 dormitorios, con parking y trasteros.',
				'fr' => '15 logements neufs de 1, 2 et 3 chambres, avec parking et caves.',
				'en' => '15 new-build homes with 1, 2 and 3 bedrooms, with parking and storage rooms.',
			),
			'img'   => 'assets/portal/aixovall-card.webp',
			'soon'  => defined( 'ONA_AIXOVALL_PAUSAT' ) && ONA_AIXOVALL_PAUSAT,
		),
	);
}

function ona_portal_langs() { return array( 'ca', 'es', 'fr', 'en' ); }

function ona_portal_url( $lang ) { return home_url( 'ca' === $lang ? '/' : '/' . $lang . '/' ); }

function ona_portal_t( $lang ) {
	$t = array(
		'ca' => array(
			'title' => 'Obra nova a Andorra · Obra Nova Andorra',
			'desc'  => 'Promocions d’habitatges d’obra nova a Andorra amb showroom virtual, plànols i configurador d’acabats.',
			'k'     => 'Obra nova · Andorra',
			'h'     => 'Habitatges d’obra nova a Andorra',
			'p'     => 'Promocions d’obra nova que podràs recórrer, comparar i personalitzar des de casa.',
			's'     => 'Pròximament',
			'sp'    => 'Molt aviat, tota la informació de la promoció.',
			'more'  => 'Veure imatges',
			'gal'   => 'Aixovall Residencial, en imatges',
			'galp'  => 'Un edifici de línies netes i fusta, entre muntanyes, a Aixovall (Sant Julià de Lòria).',
			'g'     => array( 'Façana al capvespre', 'Façana al matí', 'Façana de nit', 'Vista des del carrer', 'Sala d’estar', 'Terrassa', 'Dormitori', 'Sala-menjador' ),
			'ill'   => 'Imatges i vídeo de caràcter il·lustratiu, no contractual.',
			'con'   => 'Contacte',
			'close' => 'Tancar',
		),
		'es' => array(
			'title' => 'Obra nueva en Andorra · Obra Nova Andorra',
			'desc'  => 'Promociones de viviendas de obra nueva en Andorra con showroom virtual, planos y configurador de acabados.',
			'k'     => 'Obra nueva · Andorra',
			'h'     => 'Viviendas de obra nueva en Andorra',
			'p'     => 'Promociones de obra nueva que podrás recorrer, comparar y personalizar desde casa.',
			's'     => 'Próximamente',
			'sp'    => 'Muy pronto, toda la información de la promoción.',
			'more'  => 'Ver imágenes',
			'gal'   => 'Aixovall Residencial, en imágenes',
			'galp'  => 'Un edificio de líneas limpias y madera, entre montañas, en Aixovall (Sant Julià de Lòria).',
			'g'     => array( 'Fachada al atardecer', 'Fachada por la mañana', 'Fachada de noche', 'Vista desde la calle', 'Sala de estar', 'Terraza', 'Dormitorio', 'Salón-comedor' ),
			'ill'   => 'Imágenes y vídeo de carácter ilustrativo, no contractual.',
			'con'   => 'Contacto',
			'close' => 'Cerrar',
		),
		'fr' => array(
			'title' => 'Immobilier neuf en Andorre · Obra Nova Andorra',
			'desc'  => 'Programmes de logements neufs en Andorre avec showroom virtuel, plans et configurateur de finitions.',
			'k'     => 'Immobilier neuf · Andorre',
			'h'     => 'Logements neufs en Andorre',
			'p'     => 'Des programmes neufs à visiter, comparer et personnaliser depuis chez vous.',
			's'     => 'Bientôt',
			'sp'    => 'Très bientôt, toutes les informations du programme.',
			'more'  => 'Voir les images',
			'gal'   => 'Aixovall Residencial en images',
			'galp'  => 'Un immeuble aux lignes épurées et en bois, entre les montagnes, à Aixovall (Sant Julià de Lòria).',
			'g'     => array( 'Façade au coucher du soleil', 'Façade le matin', 'Façade de nuit', 'Vue depuis la rue', 'Séjour', 'Terrasse', 'Chambre', 'Salon-salle à manger' ),
			'ill'   => 'Images et vidéo à caractère illustratif, non contractuelles.',
			'con'   => 'Contact',
			'close' => 'Fermer',
		),
		'en' => array(
			'title' => 'New-build homes in Andorra · Obra Nova Andorra',
			'desc'  => 'New-build housing developments in Andorra with a virtual showroom, floor plans and a finishes configurator.',
			'k'     => 'New build · Andorra',
			'h'     => 'New-build homes in Andorra',
			'p'     => 'New developments you can explore, compare and personalise from home.',
			's'     => 'Coming soon',
			'sp'    => 'All the details of the development, very soon.',
			'more'  => 'See images',
			'gal'   => 'Aixovall Residencial in pictures',
			'galp'  => 'A building of clean lines and timber, surrounded by mountains, in Aixovall (Sant Julià de Lòria).',
			'g'     => array( 'Façade at sunset', 'Façade in the morning', 'Façade at night', 'Street view', 'Living room', 'Terrace', 'Bedroom', 'Living-dining room' ),
			'ill'   => 'Illustrative images and video, not contractual.',
			'con'   => 'Contact',
			'close' => 'Close',
		),
	);
	return $t[ $lang ];
}

/* ---------- rutes ---------- */
add_action( 'init', function () {
	add_rewrite_rule( '^(es|fr|en)/?$', 'index.php?ona_portal=$matches[1]', 'top' );
	if ( get_option( 'ona_portal_rules_ver' ) !== ONA_PORTAL_VER ) {
		flush_rewrite_rules( true );
		update_option( 'ona_portal_rules_ver', ONA_PORTAL_VER, false );
		do_action( 'litespeed_purge_all' ); // perquè ningú vegi pàgines velles d'Aixovall des de la memòria cau
	}
} );
add_filter( 'query_vars', function ( $v ) { $v[] = 'ona_portal'; return $v; } );

add_action( 'template_redirect', function () {
	if ( is_admin() ) { return; }
	$q = get_query_var( 'ona_portal' );
	if ( ! $q && ! ( is_front_page() || is_home() ) ) { return; }
	$lang = in_array( $q, ona_portal_langs(), true ) ? $q : 'ca';
	ona_portal_render( $lang );
	exit;
}, 1 );

function ona_portal_render( $lang ) {
	$t    = ona_portal_t( $lang );
	$base = plugin_dir_url( __FILE__ );
	$sr   = $base . 'promocions/aixovall-residencial/assets/sr/';
	$p    = $base . 'assets/portal/';
	$videos = array( $sr . 'video/intro.mp4' );
	$gal  = array( 'g-capvespre', 'g-mati', 'g-nit', 'g-carrer', 'g-sala', 'g-terrassa', 'g-dormitori', 'g-menjador' );
	$canon = ona_portal_url( $lang );
	$wa   = 'https://wa.me/376822345';

	status_header( 200 );
	header( 'Content-Type: text/html; charset=utf-8' );
	header( 'Content-Language: ' . $lang );
	?><!DOCTYPE html><html lang="<?php echo esc_attr( $lang ); ?>"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title><?php echo esc_html( $t['title'] ); ?></title><meta name="description" content="<?php echo esc_attr( $t['desc'] ); ?>">
<meta name="robots" content="index,follow,max-image-preview:large"><meta name="theme-color" content="#121a15">
<link rel="canonical" href="<?php echo esc_url( $canon ); ?>">
<?php foreach ( ona_portal_langs() as $l ) { echo '<link rel="alternate" hreflang="' . esc_attr( $l ) . '" href="' . esc_url( ona_portal_url( $l ) ) . '">'; } ?>
<link rel="alternate" hreflang="x-default" href="<?php echo esc_url( ona_portal_url( 'ca' ) ); ?>">
<meta property="og:type" content="website"><meta property="og:site_name" content="Obra Nova Andorra"><meta property="og:title" content="<?php echo esc_attr( $t['title'] ); ?>"><meta property="og:description" content="<?php echo esc_attr( $t['desc'] ); ?>"><meta property="og:url" content="<?php echo esc_url( $canon ); ?>"><meta property="og:image" content="<?php echo esc_url( $p . 'g-capvespre.webp' ); ?>"><meta name="twitter:card" content="summary_large_image">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box}html{scroll-behavior:smooth}
body{margin:0;font:16px/1.5 'Plus Jakarta Sans',system-ui,sans-serif;color:#fff;background:#121a15;-webkit-font-smoothing:antialiased}
a{color:inherit;text-decoration:none}
.top{position:relative;min-height:100vh;min-height:100svh}
.bg{position:absolute;inset:0;overflow:hidden;background:#121a15 center/cover no-repeat}
.bg video{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:0;transition:opacity 1.6s ease;transform:scale(1.04)}
.bg video.on{opacity:1}
.bg::after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(10,18,13,.62) 0,rgba(10,18,13,.12) 30%,rgba(10,18,13,.2) 52%,rgba(10,18,13,.9) 100%)}
.wrap{position:relative;z-index:1;min-height:100vh;min-height:100svh;display:flex;flex-direction:column;padding:max(22px,env(safe-area-inset-top)) clamp(18px,4vw,56px) max(18px,env(safe-area-inset-bottom))}
header{display:flex;align-items:center;justify-content:space-between;gap:12px}
.brand{font-family:Outfit,sans-serif;font-weight:500;font-size:19px;letter-spacing:.01em}.brand b{font-weight:500;opacity:.7}
.lang{display:flex;gap:3px;padding:3px;border-radius:999px;background:rgba(0,0,0,.35);backdrop-filter:blur(8px)}
.lang a{padding:6px 11px;border-radius:999px;font-size:12.5px;font-weight:700}.lang a.on{background:#fff;color:#16201a}
.hero{margin-top:auto;padding-top:14vh;max-width:760px}
.hero small{display:block;font-size:12px;font-weight:700;letter-spacing:.18em;text-transform:uppercase;color:#f0c9a8}
.hero h1{font-family:Outfit,sans-serif;font-weight:500;font-size:clamp(34px,6vw,68px);line-height:1.04;margin:10px 0 12px}
.hero p{margin:0;font-size:clamp(15px,1.5vw,18px);max-width:560px;opacity:.92}
.promos{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(380px,100%),1fr));gap:14px;margin:clamp(22px,4vh,40px) 0 16px;max-width:760px}
.pc{position:relative;display:grid;grid-template-columns:112px 1fr;gap:16px;align-items:center;padding:12px;border-radius:22px;background:rgba(255,252,246,.94);color:#1b211d;box-shadow:0 18px 50px rgba(0,0,0,.35);transition:transform .35s cubic-bezier(.2,.8,.2,1),box-shadow .35s;opacity:0;animation:up .8s cubic-bezier(.2,.8,.2,1) forwards;animation-delay:.35s}
a.pc:hover,a.pc:focus-visible{transform:translateY(-6px);box-shadow:0 26px 60px rgba(0,0,0,.45);outline:none}
.ph{position:relative;width:112px;height:112px;border-radius:14px;background:#2a3a30 center/cover no-repeat;overflow:hidden}
.pc h2{font-family:Outfit,sans-serif;font-weight:500;font-size:23px;line-height:1.1;margin:0}
.pc .city{font-size:11.5px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:#b8613a}
.pc p{margin:5px 0 8px;font-size:13.5px;line-height:1.4;color:#4a524c}
.pc.soon{background:rgba(22,32,26,.62);color:#fff;backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);border:1px solid rgba(255,255,255,.22);box-shadow:none}
.pc.soon p{color:rgba(255,255,255,.8)}.pc.soon .city{color:#f0c9a8}
.pc.soon .ph{border:1px solid rgba(255,255,255,.3)}.pc.soon .ph::after{content:"";position:absolute;inset:0;background:rgba(18,26,21,.35)}
.tag{display:inline-block;padding:6px 12px;border-radius:999px;background:#f38735;color:#fff;font-size:11px;font-weight:700;letter-spacing:.1em;text-transform:uppercase}
.more{display:inline-block;margin:0 0 14px;font-size:13px;font-weight:600;opacity:.85}
.top footer{display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;font-size:12px;opacity:.75}
.gal{background:#faf8f4;color:#1d211e}.gal .in{max-width:1180px;margin:0 auto;padding:64px clamp(18px,4vw,40px) 40px}
.gal small{display:block;font-size:12px;font-weight:700;letter-spacing:.18em;text-transform:uppercase;color:#b8613a}
.gal h2{font-family:Outfit,sans-serif;font-weight:500;font-size:clamp(26px,3.4vw,38px);line-height:1.1;margin:8px 0 8px}
.gal .lead{margin:0 0 28px;color:#4a524c;max-width:640px}
.grid{display:grid;grid-template-columns:repeat(4,1fr);grid-auto-rows:200px;gap:10px}
.grid button{all:unset;cursor:zoom-in;position:relative;border-radius:14px;overflow:hidden;background:#e7e2d8}
.grid button:focus-visible{outline:3px solid #f38735;outline-offset:2px}
.grid img{width:100%;height:100%;object-fit:cover;display:block;transition:transform .8s cubic-bezier(.2,.8,.2,1)}
.grid button:hover img{transform:scale(1.05)}
.grid span{position:absolute;left:10px;bottom:10px;padding:5px 10px;border-radius:999px;background:rgba(18,26,21,.6);color:#fff;font-size:11.5px;font-weight:600;backdrop-filter:blur(6px);opacity:0;transition:opacity .3s}
.grid button:hover span,.grid button:focus-visible span{opacity:1}
.grid .w2{grid-column:span 2}.grid .h2{grid-row:span 2}
.vid{margin-top:10px;border-radius:14px;overflow:hidden;position:relative;aspect-ratio:16/9;background:#000}
.vid video{width:100%;height:100%;object-fit:cover;display:block}
.gal .note{font-size:12.5px;opacity:.65;margin:18px 0 0}
.foot{background:#121a15;color:rgba(255,255,255,.75);font-size:12.5px}.foot .in{max-width:1180px;margin:0 auto;padding:22px clamp(18px,4vw,40px);display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap}
.foot a{text-decoration:underline;text-underline-offset:3px}
.lb{position:fixed;inset:0;z-index:20;background:rgba(10,14,12,.94);display:none;align-items:center;justify-content:center;padding:4vh 4vw}
.lb.on{display:flex}.lb img{max-width:100%;max-height:86vh;border-radius:10px;box-shadow:0 20px 60px rgba(0,0,0,.5)}
.lb p{position:absolute;left:0;right:0;bottom:3vh;text-align:center;margin:0;font-size:13px;opacity:.8}
.lb button{position:absolute;background:rgba(255,255,255,.12);border:0;color:#fff;width:46px;height:46px;border-radius:50%;font-size:22px;cursor:pointer}
.lb .x{top:18px;right:18px}.lb .pv{left:16px;top:50%;transform:translateY(-50%)}.lb .nx{right:16px;top:50%;transform:translateY(-50%)}
@keyframes up{from{opacity:0;transform:translateY(26px)}to{opacity:1;transform:none}}
.hero>*{opacity:0;animation:up .9s cubic-bezier(.2,.8,.2,1) forwards}.hero h1{animation-delay:.1s}.hero p{animation-delay:.2s}
@media(max-width:820px){.grid{grid-template-columns:repeat(2,1fr);grid-auto-rows:150px}.grid .h2{grid-row:span 1}}
@media(max-width:520px){.pc{grid-template-columns:84px 1fr;gap:12px}.ph{width:84px;height:84px}.pc h2{font-size:20px}.hero{padding-top:8vh}.lang a{padding:6px 8px}}
@media(prefers-reduced-motion:reduce){.pc,.hero>*{animation:none;opacity:1}.bg video{transition:none}}
</style></head><body>
<div class="top">
<div class="bg" id="bg" style="background-image:url(<?php echo esc_url( $p . 'intro-poster.webp' ); ?>)"></div>
<div class="wrap">
  <header><div class="brand">Obra Nova <b>Andorra</b></div><nav class="lang" aria-label="Idioma"><?php foreach ( ona_portal_langs() as $l ) { echo '<a href="' . esc_url( ona_portal_url( $l ) ) . '" hreflang="' . esc_attr( $l ) . '"' . ( $l === $lang ? ' class="on"' : '' ) . '>' . esc_html( strtoupper( $l ) ) . '</a>'; } ?></nav></header>
  <section class="hero"><small><?php echo esc_html( $t['k'] ); ?></small><h1><?php echo esc_html( $t['h'] ); ?></h1><p><?php echo esc_html( $t['p'] ); ?></p></section>
  <div class="promos" id="promocions"><?php foreach ( ona_portal_promos() as $pr ) :
	$img = $pr['img'] ? ' style="background-image:url(' . esc_url( $base . $pr['img'] ) . ')"' : '';
	if ( $pr['soon'] ) : ?>
    <div class="pc soon" id="<?php echo esc_attr( $pr['slug'] ); ?>" aria-label="<?php echo esc_attr( $pr['name'] . ' · ' . $t['s'] ); ?>"><div class="ph"<?php echo $img; ?>></div>
      <div><span class="city"><?php echo esc_html( $pr['city'][ $lang ] ); ?></span><h2><?php echo esc_html( $pr['name'] ); ?></h2><p><?php echo esc_html( $pr['desc'][ $lang ] . ' ' . $t['sp'] ); ?></p><span class="tag"><?php echo esc_html( $t['s'] ); ?></span></div></div>
	<?php else : ?>
    <a class="pc" id="<?php echo esc_attr( $pr['slug'] ); ?>" href="<?php echo esc_url( home_url( '/' . $pr['slug'] . '/' . ( 'ca' === $lang ? '' : $lang . '/' ) ) ); ?>"><div class="ph"<?php echo $img; ?>></div>
      <div><span class="city"><?php echo esc_html( $pr['city'][ $lang ] ); ?></span><h2><?php echo esc_html( $pr['name'] ); ?></h2><p><?php echo esc_html( $pr['desc'][ $lang ] ); ?></p></div></a>
	<?php endif; endforeach; ?></div>
  <a class="more" href="#imatges"><?php echo esc_html( $t['more'] ); ?> ↓</a>
  <footer><span>obranovaandorra.com · <?php echo esc_html( $t['ill'] ); ?></span><span>iShowi by BoomBizz</span></footer>
</div>
</div>
<section class="gal" id="imatges"><div class="in">
  <small>Aixovall · Sant Julià de Lòria</small><h2><?php echo esc_html( $t['gal'] ); ?></h2><p class="lead"><?php echo esc_html( $t['galp'] ); ?></p>
  <div class="grid"><?php
	$cls = array( 'w2 h2', '', '', 'w2', '', '', '', '' );
	foreach ( $gal as $i => $g ) {
		echo '<button type="button" class="' . esc_attr( $cls[ $i ] ) . '" data-i="' . (int) $i . '" data-src="' . esc_url( $p . $g . '.webp' ) . '" aria-label="' . esc_attr( $t['g'][ $i ] ) . '"><img src="' . esc_url( $p . $g . '-800.webp' ) . '" alt="' . esc_attr( 'Aixovall Residencial · ' . $t['g'][ $i ] ) . '" loading="lazy" decoding="async"><span>' . esc_html( $t['g'][ $i ] ) . '</span></button>';
	}
  ?></div>
  <div class="vid"><video src="<?php echo esc_url( $sr . 'video/intro.mp4' ); ?>" poster="<?php echo esc_url( $p . 'intro-poster.webp' ); ?>" controls muted playsinline preload="none"></video></div>
  <p class="note"><?php echo esc_html( $t['ill'] ); ?></p>
</div></section>
<div class="foot"><div class="in"><span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> Obra Nova Andorra · BoomBizz Solucions Comercials</span><span><?php echo esc_html( $t['con'] ); ?>: <a href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener">WhatsApp +376 822 345</a></span></div></div>
<div class="lb" id="lb" role="dialog" aria-modal="true"><img alt=""><p></p><button class="x" type="button" aria-label="<?php echo esc_attr( $t['close'] ); ?>">×</button><button class="pv" type="button" aria-label="‹">‹</button><button class="nx" type="button" aria-label="›">›</button></div>
<script>
(function(){var srcs=<?php echo wp_json_encode( $videos ); ?>,bg=document.getElementById('bg');
if(srcs.length&&!matchMedia('(prefers-reduced-motion: reduce)').matches){
var v=document.createElement('video');v.muted=true;v.playsInline=true;v.loop=true;v.setAttribute('playsinline','');v.setAttribute('muted','');v.preload='auto';v.src=srcs[0];bg.appendChild(v);
v.addEventListener('canplay',function f(){v.removeEventListener('canplay',f);var p=v.play();if(p&&p.catch)p.catch(function(){});v.classList.add('on')});
v.addEventListener('error',function(){v.remove()});}
var lb=document.getElementById('lb'),im=lb.querySelector('img'),cap=lb.querySelector('p'),bs=[].slice.call(document.querySelectorAll('.grid button')),cur=0;
function open(i){cur=(i+bs.length)%bs.length;var b=bs[cur];im.src=b.dataset.src;im.alt=b.getAttribute('aria-label');cap.textContent=b.getAttribute('aria-label');lb.classList.add('on')}
function close(){lb.classList.remove('on')}
bs.forEach(function(b,i){b.addEventListener('click',function(){open(i)})});
lb.querySelector('.x').onclick=close;lb.querySelector('.pv').onclick=function(){open(cur-1)};lb.querySelector('.nx').onclick=function(){open(cur+1)};
lb.addEventListener('click',function(e){if(e.target===lb)close()});
document.addEventListener('keydown',function(e){if(!lb.classList.contains('on'))return;if(e.key==='Escape')close();if(e.key==='ArrowLeft')open(cur-1);if(e.key==='ArrowRight')open(cur+1)});
})();
</script>
</body></html><?php
}
