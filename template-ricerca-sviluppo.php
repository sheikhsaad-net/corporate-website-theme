<?php
/**
 * Template Name: Immensive – Progetti di Ricerca & Sviluppo
 *
 * Rebuilt from the approved concept (ricerca-e-sviluppo.html): network hero,
 * funded-projects archive (expandable cards), "Con chi collaboriamo" and the
 * project tiles. Shared site header/footer, contact band and theme buttons are
 * kept. Styles: assets/css/ricerca.css (scoped under .svz); scripts:
 * assets/js/ricerca.js — both enqueued only here (immensive_ricerca_assets()
 * in functions.php).
 *
 * The project tiles still list the projects placed on this page from the
 * "Mostra nelle pagine" box on each project (see inc/portfolio.php).
 *
 * @package Immensive
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$immensive_contatti     = get_page_by_path( 'contatti' );
$immensive_contatti_url = $immensive_contatti ? get_permalink( $immensive_contatti ) : 'mailto:info@immensive.it';

$immensive_img = get_template_directory_uri() . '/assets/images/';

// "Esplora il portfolio": the Portfolio page, else the projects archive.
$immensive_portfolio_page = get_page_by_path( 'portfolio' );
$immensive_portfolio_href = $immensive_portfolio_page ? get_permalink( $immensive_portfolio_page ) : get_post_type_archive_link( IMMENSIVE_PORTFOLIO_POST_TYPE );

/*
 * Funded projects archive (expandable cards). Text from the approved concept
 * (immensive-ricerca-e-sviluppo-completo.html); entries marked 'missing' are still
 * to be completed from the official funding documents. 'logos' = groups of
 * official funding marks (files in assets/images/ricerca/); a group may carry a
 * label (e.g. "Committente"). 'slug' = the matching project in the portfolio
 * (adds the "Approfondisci il progetto" link). Add a project by appending an array.
 */
$immensive_rs_funded = array(
	array(
		'id'       => 'ricerca-xr4safety',
		'slug'     => '',
		'kicker'   => '2026–2028 · in corso · Soggetto proponente',
		'title'    => 'XR4SAFETY',
		'subtitle' => 'From Immersive Training to Active Safety',
		'program'  => array( 'PR Campania FESR 2021–2027 · STEP II edizione', 'CUP B77H26001460004' ),
		'copy'     => array(
			array( 'Il progetto', 'Progetto di ricerca e sviluppo e innovazione industriale per una piattaforma immersiva dedicata alla formazione e alla sicurezza nei contesti industriali ad alto rischio.' ),
			array( 'Obiettivi', 'Integrare XR, dispositivi fisici di interazione e algoritmi di Intelligenza Artificiale per simulare guida di carrelli elevatori, saldatura e movimentazione di gru, analizzare i comportamenti e supportare percorsi di addestramento personalizzati.' ),
			array( 'Sviluppo del progetto', 'Il progetto prevede una piattaforma XR/AI e un laboratorio interno per la prototipazione, l’assemblaggio, l’integrazione e il collaudo hardware. Avviato il 15 ottobre 2026, comprende una prima fase di adeguamento della sede produttiva e predisposizione degli spazi e delle infrastrutture.' ),
		),
		'meta'      => array(
			array( 'label' => 'Periodo', 'value' => '2026–2028 · in corso' ),
			array( 'label' => 'Ruolo di Immensive', 'value' => 'Soggetto proponente' ),
			array( 'label' => 'Programma / Avviso', 'value' => 'PR Campania FESR 2021–2027 · STEP II edizione' ),
			array( 'label' => 'Asse / Obiettivo / Azione', 'value' => 'Asse prioritario 1 BIS · Obiettivo specifico 1.6 · Azione 1.6.1' ),
			array( 'label' => 'CUP', 'value' => 'B77H26001460004' ),
		),
		'logos'     => array(
			array( 'label' => '', 'caption' => '', 'items' => array( array( 'logo-xr4safety-coesione-campania.webp', 'Coesione Italia 21–27 · Campania; Unione europea · Cofinanziato dall’Unione europea; Repubblica Italiana; Regione Campania' ) ) ),
		),
		'link_href' => 'progetto-xr4safety.html',
	),
	array(
		'id'       => 'ricerca-socrate',
		'slug'     => 'socrate',
		'kicker'   => '2026 · Fornitore della soluzione',
		'title'    => 'SOCRATE',
		'subtitle' => 'Self-Criticism On Chair · Training Auto-Critica',
		'program'  => array( 'PRIN 2022 · MUR · PNRR NextGenerationEU' ),
		'copy'     => array(
			array( 'Il progetto', 'Fornitura di una soluzione nell’ambito di SOCRATE – Training Auto-Critica, riferito al programma PRIN 2022, MUR – PNRR NextGenerationEU.' ),
			array( 'Obiettivi', 'Permettere all’utente di creare un avatar personalizzato e confrontarsi con un avatar critico che pronuncia frasi tratte da un database strutturato. L’utente sceglie una risposta di ristrutturazione cognitiva, la registra con la propria voce e la riascolta attraverso il proprio avatar. Un modulo ludico di approccio ed evitamento propone un lavoro sui valori personali.' ),
			array( 'Attività', 'Sviluppo di un’applicazione Android in versione MVP per test interni, distribuita tramite file APK. L’app raccoglie scelte, risposte e valutazioni soggettive a supporto del monitoraggio e della ricerca.' ),
		),
		'meta'      => array(
			array( 'label' => 'Periodo', 'value' => '2026' ),
			array( 'label' => 'Ruolo di Immensive', 'value' => 'Fornitore della soluzione' ),
			array( 'label' => 'Programma / Avviso', 'value' => 'PRIN 2022 · MUR · PNRR NextGenerationEU' ),
			array( 'label' => 'Partner e soggetti coinvolti', 'value' => 'Università degli Studi della Campania “Luigi Vanvitelli”' ),
		),
		'logos'     => array(
			array( 'label' => '', 'caption' => '', 'items' => array( array( 'logo-mur.webp', 'Ministero dell’Università e della Ricerca' ), array( 'logo-italia-domani.webp', 'Italia Domani – Piano Nazionale di Ripresa e Resilienza' ), array( 'logo-nextgenerationeu.webp', 'Finanziato dall’Unione europea – NextGenerationEU' ) ) ),
			array( 'label' => 'Committente', 'caption' => '', 'items' => array( array( 'logo-vanvitelli.webp', 'Università degli Studi della Campania Luigi Vanvitelli – Committente' ) ) ),
		),
		'link_href' => 'https://immensive.eu/beta/progetti/socrate/',
	),
	array(
		'id'       => 'ricerca-ai4hot',
		'slug'     => 'ai4hot',
		'kicker'   => '2025–2028 · in corso · Soggetto proponente',
		'title'    => 'AI4HOT',
		'subtitle' => 'Artificial Intelligence For Home Oncological Therapy',
		'program'  => array( 'PN RIC 2021–2027 · Scoperta imprenditoriale' ),
		'copy'     => array(
			array( 'Il progetto', 'AI4HOT – Artificial Intelligence For Home Oncological Therapy è un progetto per l’assistenza oncologica domiciliare che integra un dispenser automatico tascabile, una piattaforma cloud e strumenti di Intelligenza Artificiale e Internet of Things.' ),
			array( 'Obiettivi', 'Supportare l’auto-somministrazione delle terapie orali e il monitoraggio dell’aderenza terapeutica. La soluzione descritta collega pazienti e medici attraverso una piattaforma cloud e prevede algoritmi predittivi e un assistente virtuale con elaborazione del linguaggio naturale, realtà aumentata e gamification.' ),
			array( 'Attività', 'Il progetto è in corso e prevede lo sviluppo di dispenser, piattaforma cloud e assistente virtuale per supportare la gestione della terapia oncologica domiciliare.' ),
		),
		'meta'      => array(
			array( 'label' => 'Periodo', 'value' => '2025–2028 · in corso' ),
			array( 'label' => 'Ruolo di Immensive', 'value' => 'Soggetto proponente' ),
			array( 'label' => 'Programma / Avviso', 'value' => 'PN RIC 2021–2027 · Scoperta imprenditoriale' ),
			array( 'label' => 'Asse / Obiettivo / Azione', 'value' => 'Programma Nazionale Ricerca, Innovazione e Competitività per la transizione verde e digitale 2021–2027' ),
			array( 'label' => 'Partner e soggetti coinvolti', 'value' => 'Kiranet S.r.l.' ),
		),
		'logos'     => array(
			array( 'label' => '', 'caption' => '', 'items' => array( array( 'logo-ai4hot-coesione-pnric.webp', 'Coesione Italia 21–27 · PN Ricerca, Innovazione e Competitività; Unione europea · Cofinanziato dall’Unione europea; Repubblica Italiana / MIMIT · firma istituzionale del kit' ) ) ),
		),
		'link_href' => 'https://immensive.eu/beta/progetti/ai4hot/',
	),
	array(
		'id'       => 'ricerca-points-of-you',
		'slug'     => 'points-of-you',
		'kicker'   => '2025 · Soggetto realizzatore',
		'title'    => 'Points of You',
		'subtitle' => 'POY · Turismo culturale slow e narrazione territoriale',
		'program'  => array( 'CHANGES · CREST / 01 / Mezzogiorno · PNRR' ),
		'copy'     => array(
			array( 'Il progetto', 'Points of You (POY) unisce ricerca storico-artistica ed etnoantropologica e sviluppo digitale per raccontare le comunità di Muro Lucano e Mirabella Eclano. L’app-gioco è pensata per una fruizione sul territorio e a distanza, tramite smartphone e visori VR/AR.' ),
			array( 'Obiettivi', 'Costruire itinerari di turismo culturale slow attraverso punti di interesse geolocalizzati, enigmi in modalità City Escape, contenuti in realtà aumentata, ricostruzioni 3D e narrazioni multilingua. Laboratori territoriali e una redazione di comunità sono previsti per raccogliere le testimonianze e aggiornare i contenuti.' ),
			array( 'Attività', 'Il percorso progettuale prevede ricerca, laboratori territoriali, sviluppo dell’applicazione e condivisione con la comunità.' ),
		),
		'meta'      => array(
			array( 'label' => 'Periodo', 'value' => '2025' ),
			array( 'label' => 'Ruolo di Immensive', 'value' => 'Soggetto realizzatore' ),
			array( 'label' => 'Programma / Avviso', 'value' => 'CHANGES · CREST / 01 / Mezzogiorno · PNRR' ),
			array( 'label' => 'Asse / Obiettivo / Azione', 'value' => 'Missione 4 · Componente 2 · Investimento 1.3 · Spoke 9 – Università Ca’ Foscari Venezia · Tipologia A' ),
			array( 'label' => 'Riferimento CHANGES', 'value' => 'CHANGES · PE00000020 · CUP del progetto CHANGES: H53C22000850006' ),
			array( 'label' => 'Durata prevista', 'value' => '12 mesi' ),
			array( 'label' => 'Territori', 'value' => 'Muro Lucano (PZ) e Mirabella Eclano (AV).' ),
			array( 'label' => 'Partner e soggetti coinvolti', 'value' => 'Comuni di Muro Lucano e Mirabella Eclano' ),
		),
		'logos'     => array(
			array( 'label' => '', 'caption' => '', 'items' => array( array( 'logo-changes.svg', 'CHANGES' ), array( 'logo-mur.webp', 'Ministero dell’Università e della Ricerca' ), array( 'logo-italia-domani.webp', 'Italia Domani – Piano Nazionale di Ripresa e Resilienza' ), array( 'logo-nextgenerationeu.webp', 'Finanziato dall’Unione europea – NextGenerationEU' ) ) ),
		),
		'link_href' => 'https://immensive.eu/beta/progetti/points-of-you/',
	),
	array(
		'id'       => 'ricerca-smart-start',
		'slug'     => '',
		'kicker'   => '2021–2023 · Soggetto beneficiario',
		'title'    => 'SMART&START',
		'subtitle' => 'Algoritmo proprietario per scenari complessi VR/AR',
		'program'  => array( 'SMART&START ITALIA · PON Imprese e Competitività 2014–2020' ),
		'copy'     => array(
			array( 'Il progetto', 'Progetto avente ad oggetto l’implementazione di un algoritmo proprietario per lo sviluppo di scenari complessi di realtà virtuale e realtà aumentata.' ),
		),
		'meta'      => array(
			array( 'label' => 'Periodo', 'value' => '2021–2023' ),
			array( 'label' => 'Ruolo di Immensive', 'value' => 'Soggetto beneficiario' ),
			array( 'label' => 'Programma / Avviso', 'value' => 'SMART&START ITALIA · PON Imprese e Competitività 2014–2020' ),
			array( 'label' => 'Asse / Obiettivo / Azione', 'value' => 'Asse 3 · Azione 3.5.1 · Interventi di supporto alla nascita di nuove imprese' ),
		),
		'logos'     => array(
			array( 'label' => '', 'caption' => '', 'items' => array( array( 'logo-ue-fesr.svg', 'Unione europea – Fondo europeo di sviluppo regionale' ), array( 'logo-pon-imprese-competitivita.svg', 'PON Imprese e Competitività 2014–2020' ), array( 'logo-mimit.svg', 'Ministero delle Imprese e del Made in Italy' ) ) ),
		),
		'link_href' => '',
	),
	array(
		'id'       => '',
		'slug'     => 'smav',
		'kicker'   => '2022–2023 · Soggetto realizzatore',
		'title'    => 'SMAV',
		'subtitle' => 'Supporto alla Manutenzione Aumentata e Virtuale',
		'program'  => array( 'POR Campania FESR 2014–2020', 'CUP B78I19000400007', 'Unione Europea · Stato Italiano · Regione Campania' ),
		'copy'     => array(
			array( 'Il progetto', 'Un prototipo hardware e software che combina training immersivo in realtà virtuale e manutenzione assistita in realtà aumentata in un dispositivo indossabile.' ),
			array( 'Obiettivo e soluzione', 'Supportare le attività operative e manutentive in ambito aerospaziale e industriale. La soluzione integra uno Smart Glass che permette di passare tra modalità VR e AR.' ),
		),
		'cofunding' => 'Unione Europea, Stato Italiano e Regione Campania, nell\'ambito del POR Campania FESR 2014–2020.',
		'meta'      => array(
			array( 'label' => 'Programma', 'value' => 'POR Campania FESR 2014–2020' ),
			array( 'label' => 'Asse / Obiettivo specifico', 'value' => array( 'Asse 1 · Ricerca e Innovazione', 'OS 1.1 · Innovazione delle imprese' ) ),
			array( 'label' => 'Azione', 'value' => '1.1.3 · Valorizzazione economica dell\'innovazione' ),
			array( 'label' => 'CUP', 'value' => 'B78I19000400007' ),
			array( 'label' => 'Risultati e documentazione', 'value' => 'Descrizione e risultati sul sito ufficiale ↗', 'href' => 'https://www.immensive.it/portfolio-item/smav/' ),
		),
		'logos'     => array(
			array( 'label' => '', 'caption' => '', 'items' => array( array( 'logo-por-campania-fesr-2014-2020.svg', 'POR Campania FESR 2014–2020' ), array( 'logo-unione-europea.svg', 'Unione europea' ), array( 'logo-repubblica-italiana.svg', 'Repubblica Italiana' ), array( 'logo-regione-campania.svg', 'Regione Campania' ) ) ),
		),
		'link_href' => 'https://www.immensive.it/portfolio-item/smav/',
	),
	array(
		'id'       => 'ricerca-cosyma',
		'slug'     => 'kiranet',
		'kicker'   => '2022–2023 · Consulente specialistico',
		'title'    => 'COSYMA',
		'subtitle' => 'COmplex SYstems MAintenance',
		'program'  => array( 'PON FESR Imprese e Competitività · MIMIT' ),
		'copy'     => array(
			array( 'Il progetto', 'Consulenza specialistica in un progetto di ricerca industriale e sviluppo sperimentale dedicato alla manutenzione di apparecchi elettromedicali.' ),
			array( 'Obiettivi', 'Integrare supporto remoto in realtà aumentata e addestramento in realtà virtuale, simulando differenti tipologie di intervento manutentivo.' ),
		),
		'meta'      => array(
			array( 'label' => 'Periodo', 'value' => '2022–2023' ),
			array( 'label' => 'Ruolo di Immensive', 'value' => 'Consulente specialistico' ),
			array( 'label' => 'Programma / Avviso', 'value' => 'PON FESR Imprese e Competitività · MIMIT' ),
			array( 'label' => 'Partner e soggetti coinvolti', 'value' => 'Kiranet S.r.l.; Università degli Studi della Campania “Luigi Vanvitelli”' ),
		),
		'logos'     => array(
			array( 'label' => '', 'caption' => '', 'items' => array( array( 'logo-pon-imprese-competitivita.svg', 'PON Imprese e Competitività 2014–2020' ) ) ),
		),
		'link_href' => '',
	),
	array(
		'id'       => 'ricerca-bravi',
		'slug'     => '',
		'kicker'   => '2021–2023 · Consulente specialistico',
		'title'    => 'BraVI',
		'subtitle' => 'Brain Virtual Interactivity Platform',
		'program'  => array( 'Programma Nazionale della Ricerca 2015–2020' ),
		'copy'     => array(
			array( 'Il progetto', 'Consulenza specialistica per lo sviluppo di una piattaforma intelligente destinata al design degli ambienti di vita in funzione dello stato emotivo e mentale dell’utente, secondo il paradigma human-centered design.' ),
		),
		'meta'      => array(
			array( 'label' => 'Periodo', 'value' => '2021–2023' ),
			array( 'label' => 'Ruolo di Immensive', 'value' => 'Consulente specialistico' ),
			array( 'label' => 'Programma / Avviso', 'value' => 'Programma Nazionale della Ricerca 2015–2020' ),
			array( 'label' => 'Partner e soggetti coinvolti', 'value' => 'Assing S.p.A.; ETT S.p.A.; Sapienza Università di Roma; Fondazione Santa Lucia; Università della Campania “Luigi Vanvitelli”; Università della Calabria' ),
		),
		'logos'     => array(
			array( 'label' => '', 'caption' => '', 'items' => array( array( 'logo-mur.webp', 'Ministero dell’Università e della Ricerca' ), array( 'logo-pon-ricerca-innovazione.svg', 'PON Ricerca e Innovazione 2014–2020' ) ) ),
		),
		'link_href' => '',
	),
	array(
		'id'       => 'ricerca-time-processing',
		'slug'     => '',
		'kicker'   => '2019 · Consulente specialistico',
		'title'    => 'Time processing',
		'subtitle' => 'Time processing in brain-damaged patients: a neuropsychological test battery for assessment and an innovative rehabilitation approach',
		'program'  => array( 'Ricerca Finalizzata Ministeriale 2016 · Sezione PE Theory Enhancing' ),
		'copy'     => array(
			array( 'Il progetto', 'Consulenza specialistica in un progetto volto a studiare l’impatto dei deficit temporali nella vita quotidiana di pazienti con lesioni focali frontali o parietali.' ),
			array( 'Obiettivi', 'Esplorare un approccio riabilitativo che combini adattamento prismatico e training in realtà virtuale.' ),
		),
		'meta'      => array(
			array( 'label' => 'Periodo', 'value' => '2019' ),
			array( 'label' => 'Ruolo di Immensive', 'value' => 'Consulente specialistico' ),
			array( 'label' => 'Programma / Avviso', 'value' => 'Ricerca Finalizzata Ministeriale 2016 · Sezione PE Theory Enhancing' ),
			array( 'label' => 'Partner e soggetti coinvolti', 'value' => 'Fondazione Salvatore Maugeri; Goldsmiths College University of London' ),
		),
		'logos'     => array(
			array( 'label' => '', 'caption' => 'Ministero della Salute', 'items' => array( array( 'logo-ministero-salute.webp', 'Ministero della Salute' ) ) ),
		),
		'link_href' => '',
	),
);

/* Who we collaborate with. Inline SVGs — no extra image requests. */
$immensive_rs_who = array(
	array(
		'label' => 'Aziende',
		'icon'  => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M3 21V3h11v5h7v13H3Zm2-2h7V5H5v14Zm9 0h5v-9h-5v9ZM6.5 7h4v2h-4V7Zm0 4h4v2h-4v-2Zm0 4h4v2h-4v-2Zm9-1h2v2h-2v-2Z"/></svg>',
	),
	array(
		'label' => 'Enti di<br>ricerca',
		'icon'  => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M9 2h6v2h-1v5.2l5.4 9.3A2 2 0 0 1 17.7 22H6.3a2 2 0 0 1-1.7-3.5L10 9.2V4H9V2Zm3 9.6-3.1 5.4h6.2L12 11.6Z"/></svg>',
	),
	array(
		'label' => 'Università',
		'icon'  => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 5.5C10 4 7 3.5 3 4v14c4-.5 7 0 9 1.5 2-1.5 5-2 9-1.5V4c-4-.5-7 0-9 1.5Zm0 2.2c1.7-1 4-1.4 7-1.2v10c-3-.2-5.3.2-7 1.1V7.7Z"/></svg>',
	),
	array(
		'label' => 'Capofila di<br>progetto',
		'icon'  => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 3a2.6 2.6 0 1 1 0 5.2A2.6 2.6 0 0 1 12 3ZM5 7a2.2 2.2 0 1 1 0 4.4A2.2 2.2 0 0 1 5 7Zm14 0a2.2 2.2 0 1 1 0 4.4A2.2 2.2 0 0 1 19 7ZM12 9.8c2.4 0 4.3 1.5 4.3 3.4V17H7.7v-3.8c0-1.9 1.9-3.4 4.3-3.4ZM5 12.4c.7 0 1.4.1 1.9.4-.7.8-1.1 1.7-1.1 2.7V18H1.5v-2.6c0-1.7 1.6-3 3.5-3Zm14 0c1.9 0 3.5 1.3 3.5 3V18h-4.3v-2.5c0-1-.4-1.9-1.1-2.7.5-.3 1.2-.4 1.9-.4Z"/></svg>',
	),
);

get_header();
?>

<div class="ih">

	<?php get_template_part( 'template-parts/site-header', null, array( 'service' => 'Ricerca e Sviluppo' ) ); ?>

	<main class="svz" id="contenuto">

		<section class="immersive-hero" id="inizio" data-page="ricerca" aria-label="<?php esc_attr_e( 'Ricerca e Sviluppo', 'immensive' ); ?>">
			<div class="research-stage" aria-hidden="true">
				<img src="<?php echo esc_url( $immensive_img . 'ricerca/ricerca-connessioni.webp' ); ?>" alt="" width="1200" height="900" fetchpriority="high" decoding="async">
				<canvas></canvas>
			</div>
			<div class="shell">
				<p class="ih-new-top"><?php esc_html_e( 'Immensive / Ricerca e Sviluppo', 'immensive' ); ?></p>
				<h1><?php esc_html_e( 'Ricerca.', 'immensive' ); ?><br><?php esc_html_e( 'Sviluppo.', 'immensive' ); ?><br><span class="hero-green"><?php esc_html_e( 'Possibilità.', 'immensive' ); ?></span></h1>
				<p class="ih-new-copy"><?php esc_html_e( 'Uno spazio dedicato alla ricerca applicata e alla visibilità istituzionale dei progetti finanziati. Obiettivi, programmi, finanziatori e documentazione in schede consultabili.', 'immensive' ); ?></p>
				<div class="ih-new-actions">
					<a class="ih-btn ih-btn--solid" href="#archivio-ricerca"><?php esc_html_e( 'Esplora la ricerca', 'immensive' ); ?></a>
					<a class="ih-btn ih-btn--outline" href="<?php echo esc_url( $immensive_contatti_url ); ?>"><?php esc_html_e( 'Parliamo del tuo progetto', 'immensive' ); ?></a>
				</div>
				<div class="ih-hero-base">
					<a class="scroll-cue" href="#archivio-ricerca"><?php esc_html_e( 'Scorri per esplorare', 'immensive' ); ?> <span aria-hidden="true"></span>↓</a>
					<p><?php esc_html_e( 'Dalla sperimentazione', 'immensive' ); ?><br><?php esc_html_e( 'alle applicazioni reali.', 'immensive' ); ?></p>
				</div>
			</div>
		</section>

		<section class="funding-archive" id="archivio-ricerca">
			<div class="shell">
				<div class="section-head">
					<div>
						<div class="eyebrow"><?php esc_html_e( 'Visibilità istituzionale', 'immensive' ); ?></div>
						<h2><?php esc_html_e( 'Progetti di ricerca.', 'immensive' ); ?><br><?php esc_html_e( 'Informazioni accessibili.', 'immensive' ); ?></h2>
					</div>
					<p><?php esc_html_e( 'Programmi di sostegno, attività e ruolo di Immensive nei progetti di ricerca.', 'immensive' ); ?></p>
				</div>
				<div class="funding-grid">
					<?php foreach ( $immensive_rs_funded as $immensive_fund ) : ?>
						<?php
						$immensive_fund_url = '';
						if ( ! empty( $immensive_fund['slug'] ) ) {
							$immensive_fund_post = get_page_by_path( $immensive_fund['slug'], OBJECT, IMMENSIVE_PORTFOLIO_POST_TYPE );
							$immensive_fund_url  = $immensive_fund_post ? get_permalink( $immensive_fund_post ) : '';
						}
						?>
						<details class="funding-card"<?php echo $immensive_fund['id'] ? ' id="' . esc_attr( $immensive_fund['id'] ) . '"' : ''; ?>>
							<summary>
								<div>
									<span class="funding-kicker"><?php echo esc_html( $immensive_fund['kicker'] ); ?></span>
									<h3><?php echo esc_html( $immensive_fund['title'] ); ?></h3>
									<p><?php echo esc_html( $immensive_fund['subtitle'] ); ?></p>
									<div class="funding-program"><?php echo wp_kses( implode( '<br>', array_map( 'esc_html', $immensive_fund['program'] ) ), array( 'br' => array() ) ); ?></div>
									<span class="funding-open"><?php esc_html_e( 'Scheda e riferimenti', 'immensive' ); ?> <i aria-hidden="true">+</i></span>
								</div>
							</summary>
							<div class="funding-body">
								<div class="project-copy">
									<?php foreach ( $immensive_fund['copy'] as $immensive_copy ) : ?>
										<div>
											<h4><?php echo esc_html( $immensive_copy[0] ); ?></h4>
											<p><?php echo esc_html( $immensive_copy[1] ); ?></p>
										</div>
									<?php endforeach; ?>
								</div>
								<?php if ( ! empty( $immensive_fund['cofunding'] ) ) : ?>
									<div class="funding">
										<p><strong><?php esc_html_e( 'Cofinanziamento', 'immensive' ); ?></strong><br><?php echo esc_html( $immensive_fund['cofunding'] ); ?></p>
									</div>
								<?php endif; ?>
								<dl class="project-meta">
									<?php foreach ( $immensive_fund['meta'] as $immensive_meta ) : ?>
										<div>
											<dt><?php echo esc_html( $immensive_meta['label'] ); ?></dt>
											<?php if ( ! empty( $immensive_meta['href'] ) ) : ?>
												<dd><a href="<?php echo esc_url( $immensive_meta['href'] ); ?>"><?php echo esc_html( $immensive_meta['value'] ); ?></a></dd>
											<?php elseif ( ! empty( $immensive_meta['missing'] ) ) : ?>
												<dd class="missing"><?php echo esc_html( $immensive_meta['value'] ); ?></dd>
											<?php else : ?>
												<dd><?php echo wp_kses( implode( '<br>', array_map( 'esc_html', (array) $immensive_meta['value'] ) ), array( 'br' => array() ) ); ?></dd>
											<?php endif; ?>
										</div>
									<?php endforeach; ?>
								</dl>
								<?php if ( ! empty( $immensive_fund['logos'] ) ) : ?>
									<div class="funding-logos" aria-label="<?php esc_attr_e( 'Loghi del finanziamento', 'immensive' ); ?>">
										<?php foreach ( $immensive_fund['logos'] as $immensive_group ) : ?>
											<?php if ( ! empty( $immensive_group['label'] ) ) : ?>
												<p class="funding-logos__label"><?php echo esc_html( $immensive_group['label'] ); ?></p>
											<?php endif; ?>
											<div class="funding-logos__row<?php echo ( 1 === count( $immensive_group['items'] ) && false !== strpos( $immensive_group['items'][0][0], 'coesione' ) ) ? ' is-banner' : ''; ?>">
												<?php foreach ( $immensive_group['items'] as $immensive_logo ) : ?>
													<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/ricerca/' . $immensive_logo[0] ); ?>" alt="<?php echo esc_attr( $immensive_logo[1] ); ?>" loading="lazy" decoding="async">
												<?php endforeach; ?>
											</div>
											<?php if ( ! empty( $immensive_group['caption'] ) ) : ?>
												<p class="funding-logos__caption"><?php echo esc_html( $immensive_group['caption'] ); ?></p>
											<?php endif; ?>
										<?php endforeach; ?>
									</div>
								<?php endif; ?>
								<?php if ( $immensive_fund_url ) : ?>
									<p class="svz-cta svz-cta--left"><a class="ih-btn ih-btn--outline" href="<?php echo esc_url( $immensive_fund_url ); ?>"><?php esc_html_e( 'Approfondisci il progetto', 'immensive' ); ?></a></p>
								<?php endif; ?>
							</div>
						</details>
					<?php endforeach; ?>
				</div>
				<p class="funding-note"><?php esc_html_e( 'Le schede distinguono il ruolo di Immensive come proponente, beneficiario, realizzatore, fornitore o consulente. La partecipazione a un progetto finanziato non indica, da sola, l’attribuzione di un contributo diretto a Immensive. I periodi riportati descrivono le attività documentate.', 'immensive' ); ?></p>
			</div>
		</section>

		<section class="ih-sccwho research-collaborators" id="ih-con-chi-collaboriamo">
			<div class="ih-container">
				<h2 class="ih-sccwho__heading"><?php esc_html_e( 'Con chi', 'immensive' ); ?><br><?php esc_html_e( 'collaboriamo', 'immensive' ); ?></h2>
				<p class="ih-sccwho__sub"><?php esc_html_e( "Collaboriamo con aziende, enti di ricerca e università su progetti finanziati e non, come partner tecnologico o come capofila, portando competenze di realtà estesa, simulazione e intelligenza artificiale dall'idea al prototipo funzionante.", 'immensive' ); ?></p>
				<ul class="ih-sccwho__grid ih-sccwho__grid--four">
					<?php foreach ( $immensive_rs_who as $immensive_aud ) : ?>
						<li class="ih-sccaud">
							<span class="ih-sccaud__icon" aria-hidden="true"><?php echo $immensive_aud['icon']; // phpcs:ignore WordPress.Security.EscapeOutput -- static inline SVG. ?></span>
							<span class="ih-sccaud__label"><?php echo wp_kses( $immensive_aud['label'], array( 'br' => array() ) ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>

		<section class="project-gallery home-selection" id="progetti-ricerca">
			<div class="shell">
				<div class="eyebrow"><?php esc_html_e( 'Progetti realizzati', 'immensive' ); ?></div>
				<h2><?php esc_html_e( 'I progetti che', 'immensive' ); ?><br><?php esc_html_e( 'abbiamo reso realtà.', 'immensive' ); ?></h2>
				<p class="gallery-intro"><?php esc_html_e( 'Dalle esigenze dei nostri clienti a soluzioni reali.', 'immensive' ); ?></p>
				<?php get_template_part( 'template-parts/projects-grid', null, array( 'tiles' => true ) ); ?>
				<p class="svz-cta"><a class="ih-btn ih-btn--outline" href="<?php echo esc_url( $immensive_portfolio_href ); ?>"><?php esc_html_e( 'Esplora il portfolio', 'immensive' ); ?></a></p>
			</div>
		</section>

	</main>

	<?php
	get_template_part(
		'template-parts/contact-cta',
		null,
		array(
			'eyebrow' => __( 'Hai un progetto in mente ?', 'immensive' ),
			'heading' => __( 'Iniziamo', 'immensive' ),
			'label'   => __( 'Contattaci', 'immensive' ),
			'href'    => $immensive_contatti_url,
		)
	);
	?>

	<?php get_template_part( 'template-parts/site-footer' ); ?>

	<?php get_template_part( 'template-parts/demo-modal', null, array( 'product' => 'Ricerca e Sviluppo', 'variant' => 'service' ) ); ?>

</div>

<?php
get_footer();
