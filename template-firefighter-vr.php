<?php
/**
 * Template Name: Immensive – Firefighter VR
 *
 * Single-product page, structured the same way as template-weld-vr.php
 * (same section classes/markup, single-accent color trick — see the
 * body.page-template-template-firefighter-vr rule in homepage.css).
 *
 * Content is adapted from https://www.immensive.it/firefighter-vr/ and the
 * archived Elementor pages (IDs 27524 and 27525). The product uses Versione
 * Vive / Versione Meta tabs, with the matching kit details and options shown
 * under each version. It has no Confronta i Modelli table or Soluzioni di
 * Acquisto pricing section.
 *
 * No hero/section photography exists on the source page (its images are all
 * small icons/logos), so the two banner sections below use a color gradient
 * instead of a pinned photo — the one deliberate visual departure from the
 * Weld VR template, forced by what source material actually exists.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$immensive_img = get_template_directory_uri() . '/assets/images/';

get_header();
?>

<div class="ih">

	<?php get_template_part( 'template-parts/site-header' ); ?>

	<main id="contenuto">
	<section class="ih-pprod-hero" id="ih-hero" style="background-image: url( '<?php echo esc_url( $immensive_img . 'hero-firefighter-vr.webp' ); ?>' );">
		<div class="ih-pprod-hero__scrim" aria-hidden="true"></div>
		<div class="ih-pprod-hero__inner">
			<h1 class="ih-pprod-hero__logo">
				<img src="<?php echo esc_url( $immensive_img . 'firefighter-vr-logo.webp' ); ?>" alt="Firefighter VR Simulator" width="768" height="192">
			</h1>
			<p class="ih-pprod-hero__sub"><?php esc_html_e( 'Simulatore Antincendio in Realtà Virtuale Immersiva', 'immensive' ); ?></p>
			<div class="ih-pprod-hero__actions">
				<button type="button" class="ih-btn ih-btn--outline" data-demo-modal-open><?php esc_html_e( 'Richiedi una Demo', 'immensive' ); ?></button>
				<a class="ih-btn ih-btn--outline" href="<?php echo esc_url( home_url( '/piani/' ) ); ?>"><?php esc_html_e( 'Scopri i Piani', 'immensive' ); ?></a>
				<a class="ih-btn ih-btn--outline" href="<?php echo esc_url( home_url( '/rivenditori/' ) ); ?>"><?php esc_html_e( 'Diventa Rivenditore', 'immensive' ); ?></a>
			</div>
		</div>
	</section>

	<nav class="ih-pnav ih-pnav--side" id="ih-pnav" aria-label="<?php esc_attr_e( 'Sezioni del prodotto', 'immensive' ); ?>">
			<ul class="ih-pnav__links">
				<li><a href="#ih-sistema" aria-label="Il sistema"><span class="ih-pnav__label"><?php esc_html_e( 'Il sistema', 'immensive' ); ?></span></a></li>
				<li><a href="#ih-come-funziona" aria-label="Come Funziona"><span class="ih-pnav__label"><?php esc_html_e( 'Come Funziona', 'immensive' ); ?></span></a></li>
				<li><a href="#ih-caratteristiche" aria-label="Caratteristiche"><span class="ih-pnav__label"><?php esc_html_e( 'Caratteristiche', 'immensive' ); ?></span></a></li>
				<li><a href="#ih-dotazione" aria-label="Dotazione"><span class="ih-pnav__label"><?php esc_html_e( 'Dotazione', 'immensive' ); ?></span></a></li>
				<li><a href="#ih-soluzioni" aria-label="Piani"><span class="ih-pnav__label"><?php esc_html_e( 'Piani', 'immensive' ); ?></span></a></li>
				<li><a href="#ih-benefici" aria-label="Benefici"><span class="ih-pnav__label"><?php esc_html_e( 'Benefici', 'immensive' ); ?></span></a></li>
				<li><a href="#ih-contact" aria-label="Contattaci"><span class="ih-pnav__label"><?php esc_html_e( 'Contattaci', 'immensive' ); ?></span></a></li>
			</ul>
		</nav>

	<div class="ih-flow">

	<section class="ih-psys" id="ih-sistema">
		<div class="ih-psys__grid">
			<div class="ih-psys__text ih-reveal">
				<h2 class="ih-psys__title">FIREFIGHTER VR<br>SIMULATOR</h2>
				<p class="ih-psys__desc"><?php esc_html_e( 'Il sistema Firefighter VR Simulator rappresenta un innovativo strumento di formazione, che consente di effettuare pratiche di estinzione del fuoco in Realtà Virtuale Immersiva, riproducendo in maniera realistica la fase di spegnimento di un incendio mediante estintore.', 'immensive' ); ?></p>
				<a class="ih-btn ih-btn--cyan" href="#ih-come-funziona"><?php esc_html_e( 'Come Funziona', 'immensive' ); ?></a>
			</div>
			<div class="ih-psys__media ih-reveal">
				<img src="<?php echo esc_url( $immensive_img . 'firefighter-vr-product.webp' ); ?>" alt="Kit Firefighter VR Simulator" loading="lazy" width="1596" height="898">
			</div>
		</div>
	</section>

	<section class="ih-pteach ih-pteach--flow" style="--pc: #e8503a; background-image: linear-gradient(160deg, #2b0f0e 0%, #7a2c2a 60%, #973735 100%);">
		<div class="ih-pteach__scrim" aria-hidden="true"></div>
		<div class="ih-container ih-pteach__inner ih-reveal">
			<h2 class="ih-pteach__title"><?php esc_html_e( 'Innova il tuo modo di svolgere i corsi antincendio', 'immensive' ); ?></h2>
			<p class="ih-pteach__sub"><?php esc_html_e( 'Introduci il sistema Firefighter VR Simulator nei tuoi corsi antincendio ed offri ai partecipanti un\'esperienza coinvolgente, efficace e sicura.', 'immensive' ); ?></p>
		</div>
	</section>

	<section class="ih-pfunziona" id="ih-come-funziona">
		<div class="ih-pfunziona__sticky">
			<div class="ih-pfunziona__head">
				<h2 class="ih-pfunziona__heading"><?php esc_html_e( 'Come Funziona', 'immensive' ); ?></h2>
				<p class="ih-pfunziona__desc"><?php esc_html_e( 'Grazie ai tracciatori montati su un vero estintore, l\'utente può esercitarsi all\'interno dell\'ambiente virtuale ma maneggiando uno strumento reale. Il simulatore ricrea in maniera estremamente fedele l\'attività di spegnimento del fuoco, monitorando con precisione parametri fondamentali per la valutazione come distanza estintore/fuoco, tempo totale di estinzione, tempo di startup.', 'immensive' ); ?></p>
			</div>
		</div>

		<div class="ih-container ih-pfunziona__media-wrap">
			<div class="ih-pfunziona__media ih-reveal">
				<img src="<?php echo esc_url( $immensive_img . 'firefighter-vr-video-poster.webp' ); ?>" alt="Firefighter VR Simulator — guarda il video dimostrativo" loading="lazy" width="1672" height="941">
				<button type="button" class="ih-pfunziona__video" data-video-src="https://youtu.be/QcfsWtZk5KM" aria-label="<?php esc_attr_e( 'Riproduci il video Firefighter VR', 'immensive' ); ?>"><span class="ih-pfunziona__play-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M9 6v12l9-6z" fill="currentColor"/></svg></span></button>
			</div>
			<?php get_template_part( 'template-parts/product-brochure', null, array( 'product' => 'firefighter' ) ); ?>
		</div>
	</section>

	<section class="ih-pfeat" id="ih-caratteristiche">
		<div class="ih-container">
			<h2 class="ih-pfeat__heading"><?php esc_html_e( 'Caratteristiche Principali', 'immensive' ); ?></h2>

			<?php
			$immensive_features = array(
				array(
					'img'  => 'firefighter-vr-feat-ambienti.webp',
					'desc' => 'Simulazioni in ambienti interni ed esterni con opzioni settabili per ogni task.',
				),
				array(
					'img'  => 'firefighter-vr-feat-estintore.webp',
					'desc' => 'Dotazione di estintore reale e Vive tracker per restituire la maggior fedeltà possibile.',
				),
				array(
					'img'  => 'firefighter-vr-feat-incendi.webp',
					'desc' => 'Tipologie diverse di incendi e contenitori, sia per interni che per esterni.',
				),
				array(
					'img'  => 'firefighter-vr-feat-parametri.webp',
					'desc' => 'Monitoraggio parametri: Tempo di Estinzione, Distanza di Intervento, Allineamento con il vento.',
				),
				array(
					'img'  => 'firefighter-vr-feat-report.webp',
					'desc' => 'Report istantaneo dell\'esercizio con salvataggio dei risultati.',
				),
				array(
					'img'  => 'firefighter-vr-feat-utenti.webp',
					'desc' => 'Gestione utenti per un corretto monitoraggio dei progressi dell\'aula.',
				),
			);
			?>
			<div class="ih-pfeat__grid ih-pfeat__grid--3col">
				<?php foreach ( $immensive_features as $immensive_feat ) : ?>
					<div class="ih-pfeat__item ih-reveal">
						<span class="ih-pfeat__icon"><?php if ( ! empty( $immensive_feat['img'] ) ) : ?><img src="<?php echo esc_url( $immensive_img . $immensive_feat['img'] ); ?>" alt="" width="40" height="40" loading="lazy" decoding="async"><?php else : echo $immensive_feat['icon']; // phpcs:ignore WordPress.Security.EscapeOutput -- static inline SVG, not user input. ?><?php endif; ?></span>
						<p class="ih-pfeat__desc"><?php echo esc_html( $immensive_feat['desc'] ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="ih-pdota" id="ih-dotazione">
		<div class="ih-container">
			<h2 class="ih-pdota__heading"><?php esc_html_e( 'Scopri le Versioni', 'immensive' ); ?></h2>

			<div class="ih-pdota__switch" role="tablist" aria-label="<?php esc_attr_e( 'Versione del sistema', 'immensive' ); ?>">
				<span class="ih-pdota__switch-thumb" aria-hidden="true"></span>
				<button type="button" class="ih-pdota__switch-opt is-active" data-version="pro" role="tab" aria-selected="true"><?php esc_html_e( 'Vive', 'immensive' ); ?></button>
				<button type="button" class="ih-pdota__switch-opt" data-version="lite" role="tab" aria-selected="false"><?php esc_html_e( 'Meta', 'immensive' ); ?></button>
			</div>

			<?php
			// The old Elementor page (ID 27524) contains the Vive kit; its
			// February 2026 revision (ID 27525) contains the Meta Quest kit.
			$immensive_ff_workstation = array(
				'title' => 'Workstation',
				'image' => 'weld-vr-workstation.webp',
				'desc'  => 'PC VR Ready ad elevate prestazioni grafiche necessario per offrire un\'esperienza fluida e di qualità.',
				'items' => array( '1 Notebook' ),
			);
			// Requisiti = workstation + the headset kit of the chosen version;
			// Opzioni = instructor workstation + trolley (same as Electro VR).
			$immensive_ff_common_options = array(
				array(
					'title' => 'Workstation Docente',
					'image' => 'firefighter-vr-workstation-docente.webp',
					'desc'  => 'Permette al docente di monitorare le postazioni del laboratorio Firefighter VR durante le esercitazioni di estinzione incendio.',
					'items' => array( '1 Notebook' ),
				),
				array(
					'title' => 'Trolley',
					'image' => 'weld-vr-trolley.webp',
					'desc'  => 'Comodo borsone con ruote e manico per l\'alloggiamento e il trasporto del kit Firefighter VR.',
					'items' => array( '1 Borsone con ruote' ),
				),
			);
			$immensive_kit_versions = array(
				'pro'  => array(
					'image' => 'firefighter-vr-kit-case.webp',
					'width' => 1024,
					'height' => 768,
					'alt'   => 'Kit Firefighter VR Simulator versione Vive',
					'title' => 'Kit Versione Vive',
					'desc'  => 'La versione di Firefighter VR base include un estintore professionale dotato di supporti compatibili con il sistema di tracciamento HTC Vive, per simulare lo spegnimento del fuoco con pesi e ingombri reali in ambienti virtuali. Il kit include un protector travel case per alloggiare e trasportare l\'estintore.',
					'items' => array(
						'1 Travel case',
						'1 Estintore con adattatori per HTC Vive Tracker',
					),
					'requisiti' => array(
						$immensive_ff_workstation,
						array(
							'title' => 'Kit HTC Vive Pro Room-Scale VR',
							'image' => 'vive-pro-2-full-kit-buy.webp',
							'desc'  => 'Vive Pro – Full Kit è il sistema progettato da HTC per un\'esperienza di realtà virtuale professionale. Si compone di:',
							'items' => array( 'Visore HTC Vive Pro', '2 Stazioni di Base', '2 Supporti per camere', '2 Tracker Vive' ),
						),
					),
					'opzioni' => $immensive_ff_common_options,
				),
				'lite' => array(
					'image' => 'firefighter-vr-meta-kit.webp',
					'width' => 1024,
					'height' => 768,
					'alt'   => 'Kit Firefighter VR Simulator versione Meta Quest',
					'title' => 'Kit Versione Meta',
					'desc'  => 'La versione Meta Quest di Firefighter VR include un estintore professionale con supporti compatibili con i controller Meta, per simulare lo spegnimento del fuoco con pesi e ingombri reali in ambienti virtuali. Il kit include un protector travel case per alloggiare e trasportare l\'estintore.',
					'items' => array(
						'1 Travel case',
						'1 Estintore con adattatori per controller Meta Quest 3',
					),
					'requisiti' => array(
						$immensive_ff_workstation,
						array(
							'title' => 'Kit Meta Quest',
							'image' => 'metaQ2.webp',
							'desc'  => 'Meta Quest 3 / 3S – Full Kit è un visore standalone di nuova generazione per un\'esperienza avanzata di realtà mista e virtuale. Si compone di:',
							'items' => array( 'Visore Meta Quest 3 / 3S', '2 Controller Touch Plus' ),
						),
					),
					'opzioni' => $immensive_ff_common_options,
				),
			);
			?>

			<?php foreach ( $immensive_kit_versions as $immensive_kit_key => $immensive_kit ) : ?>
				<div class="ih-pdota__panel" data-version-panel="<?php echo esc_attr( $immensive_kit_key ); ?>" <?php echo 'pro' === $immensive_kit_key ? '' : 'hidden'; ?>>

					<div class="ih-pdota__row">
						<div class="ih-pdota__media ih-reveal">
							<img src="<?php echo esc_url( $immensive_img . $immensive_kit['image'] ); ?>" alt="<?php echo esc_attr( $immensive_kit['alt'] ); ?>" loading="lazy" width="<?php echo esc_attr( $immensive_kit['width'] ); ?>" height="<?php echo esc_attr( $immensive_kit['height'] ); ?>">
						</div>
						<div class="ih-pdota__content ih-reveal">
							<h3 class="ih-pdota__title"><?php echo esc_html( $immensive_kit['title'] ); ?></h3>
							<p class="ih-pdota__desc"><?php echo esc_html( $immensive_kit['desc'] ); ?></p>
							<div class="ih-pdota__list">
								<?php foreach ( $immensive_kit['items'] as $immensive_kit_item ) : ?>
									<div class="ih-pdota__item">
										<span class="ih-pdota__check" aria-hidden="true">
											<svg viewBox="0 0 24 24" fill="none"><path d="M5 13l4.5 4.5L19 7.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
										</span>
										<span><?php echo esc_html( $immensive_kit_item ); ?></span>
									</div>
								<?php endforeach; ?>
							</div>
						</div>
					</div>

					<div class="ih-pdota__reqopt">
						<?php
						$immensive_blocks  = array(
							array( 'heading' => __( 'Requisiti', 'immensive' ), 'cards' => $immensive_kit['requisiti'], 'class' => 'ih-pdota__cards--req' ),
							array( 'heading' => __( 'Opzioni Disponibili', 'immensive' ), 'cards' => $immensive_kit['opzioni'], 'class' => 'ih-pdota__cards--opz' ),
						);
						$immensive_contain = array( 'vive-pro-2-full-kit-buy.webp', 'metaQ2.webp' );
						?>
						<?php foreach ( $immensive_blocks as $immensive_block ) : ?>
							<div class="ih-pdota__block">
								<h3 class="ih-pdota__section-heading"><?php echo esc_html( $immensive_block['heading'] ); ?></h3>
								<div class="ih-pdota__cards <?php echo esc_attr( $immensive_block['class'] ); ?>">
									<?php foreach ( $immensive_block['cards'] as $immensive_card ) : ?>
										<article class="ih-pdota__card ih-reveal">
											<div class="ih-pdota__card-media<?php echo in_array( $immensive_card['image'], $immensive_contain, true ) ? ' ih-pdota__card-media--contain' : ''; ?>" aria-hidden="true" style="background-image:url('<?php echo esc_url( $immensive_img . $immensive_card['image'] ); ?>')"></div>
											<div class="ih-pdota__card-body">
												<h4 class="ih-pdota__card-title"><?php echo esc_html( $immensive_card['title'] ); ?></h4>
												<p class="ih-pdota__card-desc"><?php echo esc_html( $immensive_card['desc'] ); ?></p>
												<div class="ih-pdota__card-list">
													<?php foreach ( $immensive_card['items'] as $immensive_card_item ) : ?>
														<div class="ih-pdota__card-item">
															<svg class="ih-pdota__card-check" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 13l4.5 4.5L19 7.5" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
															<span><?php echo esc_html( $immensive_card_item ); ?></span>
														</div>
													<?php endforeach; ?>
												</div>
											</div>
										</article>
									<?php endforeach; ?>
								</div>
							</div>
						<?php endforeach; ?>
					</div>

				</div>
			<?php endforeach; ?>
		</div>
	</section>

	<section class="ih-psol" id="ih-soluzioni" style="--pcr: 232, 80, 58; --pct: #ffffff;">
		<div class="ih-container">
			<p class="ih-psol__eyebrow"><?php esc_html_e( 'Scegli come comprare Firefighter VR.', 'immensive' ); ?></p>

			<h2 class="ih-psol__heading">
				<?php esc_html_e( 'Soluzioni di', 'immensive' ); ?><br>
				<span class="ih-psol__heading-line">
					<?php esc_html_e( 'Acquisto', 'immensive' ); ?>
					<span class="ih-psol__price">
						<span class="ih-psol__price-label"><?php esc_html_e( 'A partire da', 'immensive' ); ?></span>
						<span class="ih-psol__price-value">&euro;99,00<span class="ih-psol__price-unit">/mese</span></span>
					</span>
				</span>
			</h2>

			<?php
			$immensive_soluzioni = array(
				array(
					'title'    => 'Lifetime',
					'sub'      => 'Paghi una volta, usi per sempre',
					'featured' => false,
					'items'    => array(
						'Pagamento una tantum',
						'Nessun canone ricorrente',
						'Solo aggiornamenti critici',
						'Supporto base a ticket',
					),
				),
				array(
					'title'    => 'Lifetime + Manutenzione',
					'sub'      => 'Proprietà a vita con assistenza continua',
					'featured' => false,
					'items'    => array(
						'Pagamento una tantum + canone',
						'Aggiornamenti software inclusi',
						'Supporto prioritario',
						'Sostituzione kit consumabili inclusa',
					),
				),
				array(
					'title'    => 'Abbonamento Annuale',
					'sub'      => 'Il massimo servizio con flessibilità media',
					'featured' => true,
					'badge'    => 'Più scelto',
					'items'    => array(
						'Canone annuale',
						'Aggiornamenti software inclusi',
						'Supporto prioritario + onboarding',
						'Sostituzione kit consumabili inclusa',
					),
				),
				array(
					'title'    => 'Abbonamento Mensile',
					'sub'      => 'Massima flessibilità, zero vincoli',
					'featured' => false,
					'items'    => array(
						'Canone mensile',
						'Aggiornamenti software inclusi',
						'Supporto standard',
						'Sostituzione kit consumabili inclusa',
					),
				),
			);
			?>

			<div class="ih-psol__grid">
				<?php foreach ( $immensive_soluzioni as $immensive_sol ) : ?>
					<article class="ih-psol__card<?php echo $immensive_sol['featured'] ? ' is-featured' : ''; ?> ih-reveal">
						<span class="ih-psol__glare" aria-hidden="true"></span>
						<div class="ih-psol__card-head">
							<h3 class="ih-psol__card-title"><?php echo esc_html( $immensive_sol['title'] ); ?></h3>
							<?php if ( ! empty( $immensive_sol['badge'] ) ) : ?>
								<span class="ih-psol__card-badge"><?php echo esc_html( $immensive_sol['badge'] ); ?></span>
							<?php endif; ?>
						</div>
						<div class="ih-psol__card-body">
							<p class="ih-psol__card-sub"><?php echo esc_html( $immensive_sol['sub'] ); ?></p>
							<ul class="ih-psol__list">
								<?php foreach ( $immensive_sol['items'] as $immensive_sol_item ) : ?>
									<li>
										<span class="ih-psol__check" aria-hidden="true">
											<svg viewBox="0 0 24 24" fill="none"><path d="M5 13l4.5 4.5L19 7.5" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
										</span>
										<span><?php echo esc_html( $immensive_sol_item ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					</article>
				<?php endforeach; ?>
			</div>

		</div>
	</section>

	<section class="ih-pbenefici" id="ih-benefici">
		<div class="ih-container">
			<h2 class="ih-pbenefici__heading"><?php esc_html_e( 'Perché fare formazione con Firefighter VR Simulator', 'immensive' ); ?></h2>
			<p class="ih-pbenefici__sub"><?php esc_html_e( 'I principali benefici per gli Enti Formativi che scelgono di erogare corsi di formazione antincendio integrando il sistema Firefighter VR Simulator sono:', 'immensive' ); ?></p>

			<?php
			$immensive_benefici = array(
				array(
					'tone'  => 'dark',
					'icon'  => 'firefighter-vr-icon-sicuro.webp',
					'title' => 'Sicuro ed ecosostenibile',
					'desc'  => 'Riduce sensibilmente il rischio per chi svolge l\'esercizio e per chi gli è intorno. Zero emissioni di CO2 e spreco di composito.',
				),
				array(
					'tone'     => 'light',
					'icon_svg' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.6"/><path d="M9.5 9.2c0-1.3 1.1-2.2 2.6-2.2s2.6.9 2.6 2.1c0 1.7-2.6 1.7-2.6 3.4M12 16.2h.01" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>',
					'title'    => 'Riduzione dei costi',
					'desc'     => 'Abbatte in maniera importante i costi di materiale per le esercitazioni (estintori e vaschette antincendio).',
				),
				array(
					'tone'  => 'muted',
					'icon'  => 'firefighter-vr-icon-apprendimento.webp',
					'title' => 'Apprendimento completo ed efficace',
					'desc'  => 'Permette di sperimentare in maniera più completa ed efficace la situazione di emergenza e crea maggiore coinvolgimento nei partecipanti.',
				),
				array(
					'tone'  => 'dark',
					'icon'  => 'firefighter-vr-icon-grado.webp',
					'title' => 'Maggiore grado di esercitazione',
					'desc'  => 'Elimina i tempi di setup tra gli esercizi, massimizzando il tempo a disposizione che ogni utente può dedicare ai task. Permette di svolgere l\'esercitazione in spazi ridotti (3 mq).',
				),
				array(
					'tone'  => 'light',
					'icon'  => 'firefighter-vr-icon-simulazioni.webp',
					'title' => 'Simulazione di ambienti e situazioni particolari',
					'desc'  => 'Simulazione di condizioni particolari difficilmente riproducibili, es. estinzione incendio in luoghi chiusi o con presenza di vento.',
				),
				array(
					'tone'  => 'muted',
					'icon'  => 'firefighter-vr-icon-gap.webp',
					'title' => 'Colma il gap tra la fase di teoria e pratica',
					'desc'  => 'Permette all\'utente di comprendere velocemente le modalità di estinzione di un incendio e di eseguire più volte i task prima di passare all\'esercitazione reale.',
				),
			);
			?>
			<div class="ih-pbenefici__grid">
				<?php foreach ( $immensive_benefici as $immensive_ben ) : ?>
					<article class="ih-pbenefici__card ih-pbenefici__card--<?php echo esc_attr( $immensive_ben['tone'] ); ?> ih-reveal">
						<span class="ih-pbenefici__icon">
							<?php if ( ! empty( $immensive_ben['icon_svg'] ) ) : ?>
								<?php echo $immensive_ben['icon_svg']; // phpcs:ignore WordPress.Security.EscapeOutput -- static inline SVG. ?>
							<?php else : ?>
								<img src="<?php echo esc_url( $immensive_img . $immensive_ben['icon'] ); ?>" alt="" width="64" height="64" loading="lazy" decoding="async">
							<?php endif; ?>
						</span>
						<h3 class="ih-pbenefici__title"><?php echo esc_html( $immensive_ben['title'] ); ?></h3>
						<p class="ih-pbenefici__desc"><?php echo esc_html( $immensive_ben['desc'] ); ?></p>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="ih-casi" id="ih-casi">
		<div class="ih-container">
			<h2 class="ih-casi__heading"><?php esc_html_e( 'Casi', 'immensive' ); ?><br><?php esc_html_e( 'Reali', 'immensive' ); ?></h2>
		</div>

		<?php
		$immensive_casi = array(
			array( 'file' => 'casi-reali/firefighter-vr/firefighter-vr-caso-sicura-01.webp', 'alt' => 'Allievo alle prese con il Firefighter VR Simulator alla fiera Sicura' ),
			array( 'file' => 'casi-reali/firefighter-vr/firefighter-vr-caso-sicura-02.webp', 'alt' => 'Postazione Firefighter VR Simulator allestita alla fiera Sicura' ),
			array( 'file' => 'casi-reali/firefighter-vr/firefighter-vr-caso-sicura-03.webp', 'alt' => 'Partecipante con visore HTC Vive durante la prova antincendio in VR alla fiera Sicura' ),
			array( 'file' => 'casi-reali/firefighter-vr/firefighter-vr-caso-sicura-04.webp', 'alt' => 'Dimostrazione del Firefighter VR Simulator alla fiera Sicura' ),
			array( 'file' => 'casi-reali/firefighter-vr/firefighter-vr-caso-sicura-05.webp', 'alt' => 'Formatore assiste un allievo sul Firefighter VR Simulator alla fiera Sicura' ),
			array( 'file' => 'casi-reali/firefighter-vr/firefighter-vr-caso-sicura-06.webp', 'alt' => 'Visitatori in coda per provare il Firefighter VR Simulator alla fiera Sicura' ),
			array( 'file' => 'casi-reali/firefighter-vr/firefighter-vr-caso-sicura-07.webp', 'alt' => 'Prova con estintore virtuale sul Firefighter VR Simulator alla fiera Sicura' ),
		);
		?>
		<div class="ih-casi__viewport" id="ih-casi-viewport">
			<ul class="ih-casi__track">
				<?php foreach ( $immensive_casi as $immensive_caso ) : ?>
					<li class="ih-casi__card">
						<img src="<?php echo esc_url( $immensive_img . $immensive_caso['file'] ); ?>" alt="<?php echo esc_attr( $immensive_caso['alt'] ); ?>" loading="lazy">
					</li>
				<?php endforeach; ?>
			</ul>
		</div>

		<div class="ih-casi__controls">
			<button type="button" class="ih-casi__nav" data-dir="-1" aria-label="<?php esc_attr_e( 'Caso precedente', 'immensive' ); ?>">
				<svg width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M15 5l-7 7 7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
			</button>
			<div class="ih-casi__progress"><span class="ih-casi__progress-bar" id="ih-casi-bar"></span></div>
			<button type="button" class="ih-casi__nav" data-dir="1" aria-label="<?php esc_attr_e( 'Caso successivo', 'immensive' ); ?>">
				<svg width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M9 5l7 7-7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
			</button>
		</div>
	</section>

	<section class="ih-pdual" id="ih-contact">
		<div class="ih-container ih-pdual__inner">
			<div class="ih-pdual__col ih-reveal">
				<p class="ih-pdual__label"><?php esc_html_e( 'Voglio una demo', 'immensive' ); ?></p>
				<button type="button" class="ih-btn ih-btn--cyan" data-demo-modal-open><?php esc_html_e( 'Richiedi Demo', 'immensive' ); ?></button>
			</div>
			<div class="ih-pdual__col ih-reveal">
				<p class="ih-pdual__label"><?php esc_html_e( 'Sono un rivenditore', 'immensive' ); ?></p>
				<a class="ih-btn ih-btn--pc" style="--pc:#e8503a" href="<?php echo esc_url( home_url( '/rivenditori/' ) ); ?>"><?php esc_html_e( 'Maggiori informazioni', 'immensive' ); ?></a>
			</div>
		</div>
	</section>

	</div><!-- .ih-flow -->
	</main>

	<?php get_template_part( 'template-parts/site-footer' ); ?>

	<?php get_template_part( 'template-parts/demo-modal', null, array( 'product' => 'Firefighter VR Simulator' ) ); ?>
	<div class="ih-video-modal" id="ih-video-modal" aria-hidden="true" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Video Firefighter VR', 'immensive' ); ?>">
		<div class="ih-video-modal__overlay" data-video-modal-close></div>
		<button type="button" class="ih-video-modal__close" data-video-modal-close aria-label="<?php esc_attr_e( 'Chiudi il video', 'immensive' ); ?>"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></button>
		<div class="ih-video-modal__box"><video controls playsinline></video><iframe hidden title="<?php esc_attr_e( 'Video Firefighter VR su YouTube', 'immensive' ); ?>" src="" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe></div>
	</div>

</div>

<?php get_template_part( 'template-parts/popup-8108' ); ?>

<?php
get_footer();
