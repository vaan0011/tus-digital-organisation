<?php
/**
 * Plugin Name: TuS Team Manager
 * Description: Zentrale Mannschafts- und Saisonpflege mit öffentlicher Ausgabe für die TuS-Homepage.
 * Version: 0.1.0
 * Author: TuS 1901 Mingolsheim e.V.
 * Text Domain: tus-team-manager
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Small, WordPress-native first increment. No custom tables or imported persons.
 * A team is a permanent identity; a team season holds public, time-bound details.
 */
final class TuS_TM_Plugin {
	const VERSION     = '0.1.0';
	const TEAM        = 'tus_tm_team';
	const TEAM_SEASON = 'tus_tm_team_season';
	const KEY         = '_tus_tm_team_key';
	const ENTRY_KEY   = '_tus_tm_entry_key';

	public static function boot() {
		add_action( 'init', array( __CLASS__, 'register_types' ) );
		add_action( 'admin_menu', array( __CLASS__, 'register_menu' ) );
		add_action( 'add_meta_boxes', array( __CLASS__, 'register_boxes' ) );
		add_action( 'save_post_' . self::TEAM, array( __CLASS__, 'save_team' ), 10, 2 );
		add_action( 'save_post_' . self::TEAM_SEASON, array( __CLASS__, 'save_team_season' ), 10, 2 );
		add_action( 'admin_notices', array( __CLASS__, 'show_validation_notice' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'register_styles' ) );
		add_shortcode( 'tus_tm_teams', array( __CLASS__, 'shortcode_teams' ) );
		add_shortcode( 'tus_tm_team', array( __CLASS__, 'shortcode_team' ) );
	}

	public static function register_types() {
		register_post_type( self::TEAM, array(
			'labels' => array(
				'name'          => 'Mannschaften',
				'singular_name' => 'Mannschaft',
				'add_new_item'  => 'Neue Mannschaft',
				'edit_item'     => 'Mannschaft bearbeiten',
			),
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_ui'             => true,
			'show_in_menu'        => 'tus-team-manager',
			'show_in_rest'        => false,
			'supports'            => array( 'title' ),
			'map_meta_cap'       => true,
			'menu_icon'          => 'dashicons-groups',
		) );

		register_post_type( self::TEAM_SEASON, array(
			'labels' => array(
				'name'          => 'Mannschaftssaisons',
				'singular_name' => 'Mannschaftssaison',
				'add_new_item'  => 'Neue Mannschaftssaison',
				'edit_item'     => 'Mannschaftssaison bearbeiten',
			),
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_ui'             => true,
			'show_in_menu'        => 'tus-team-manager',
			'show_in_rest'        => false,
			'supports'            => array( 'title', 'editor', 'thumbnail', 'revisions' ),
			'map_meta_cap'       => true,
		) );
	}

	public static function register_menu() {
		add_menu_page(
			'TuS Team Manager',
			'TuS Teams',
			'edit_posts',
			'tus-team-manager',
			array( __CLASS__, 'dashboard' ),
			'dashicons-groups',
			27
		);
	}

	public static function dashboard() {
		if ( ! current_user_can( 'edit_posts' ) ) {
			return;
		}
		?>
		<div class="wrap">
			<h1>TuS Team Manager <span class="description">MVP <?php echo esc_html( self::VERSION ); ?></span></h1>
			<p>Eine Mannschaft wird nur einmal angelegt. Ihre saisonbezogenen Angaben werden anschließend unter „Mannschaftssaisons“ gepflegt.</p>
			<p><a class="button button-primary" href="<?php echo esc_url( admin_url( 'post-new.php?post_type=' . self::TEAM ) ); ?>">Mannschaft anlegen</a>
			<a class="button" href="<?php echo esc_url( admin_url( 'post-new.php?post_type=' . self::TEAM_SEASON ) ); ?>">Saison zuordnen</a></p>
			<h2>Auf einer WordPress-Seite anzeigen</h2>
			<p>Übersicht: <code>[tus_tm_teams season="2026/27"]</code></p>
			<p>Einzelne Mannschaft: <code>[tus_tm_team id="herren-1" season="2026/27"]</code></p>
			<p>Nur ausdrücklich bestätigte <strong>und</strong> veröffentlichte Mannschaftssaisons erscheinen öffentlich. Daten werden in der WordPress-Datenbank gespeichert; deaktivieren löscht nichts.</p>
			<p>Aktuell nicht enthalten: Trainerkontakte, Winter-/Außen-Trainingsserien, Platz-Konfliktprüfung und automatische Spielergebnisse.</p>
		</div>
		<?php
	}

	public static function register_boxes() {
		add_meta_box( 'tus_tm_team_meta', 'Mannschaftsidentität', array( __CLASS__, 'team_box' ), self::TEAM, 'normal', 'high' );
		add_meta_box( 'tus_tm_season_meta', 'Saisondaten und Freigabe', array( __CLASS__, 'season_box' ), self::TEAM_SEASON, 'normal', 'high' );
	}

	private static function areas() {
		return array( 'herren' => 'Herren', 'frauen' => 'Frauen', 'junioren' => 'Junioren', 'juniorinnen' => 'Juniorinnen', 'ah' => 'Alte Herren' );
	}

	private static function orgs() {
		return array( 'club_team' => 'TuS-Mannschaft', 'joint_team' => 'Spielgemeinschaft (JSG/SpG)' );
	}

	public static function team_box( $post ) {
		wp_nonce_field( 'tus_tm_team_save', 'tus_tm_team_nonce' );
		$key  = get_post_meta( $post->ID, self::KEY, true );
		$area = get_post_meta( $post->ID, '_tus_tm_area', true );
		?>
		<p><label for="tus_tm_area"><strong>Bereich</strong></label></p>
		<p><select name="tus_tm_area" id="tus_tm_area">
		<?php foreach ( self::areas() as $value => $label ) : ?>
			<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $area, $value ); ?>><?php echo esc_html( $label ); ?></option>
		<?php endforeach; ?>
		</select></p>
		<p><strong>Stabile Mannschafts-ID:</strong> <code><?php echo esc_html( $key ? $key : 'wird beim ersten Speichern aus dem Namen erzeugt' ); ?></code></p>
		<p class="description">Die Mannschafts-ID bleibt bei Namenswechseln und Saisonwechseln erhalten. In diesem MVP wird sie nach dem ersten Speichern nicht mehr verändert.</p>
		<?php
	}

	public static function season_box( $post ) {
		wp_nonce_field( 'tus_tm_season_save', 'tus_tm_season_nonce' );
		$entry_key = get_post_meta( $post->ID, self::ENTRY_KEY, true );
		$team_id   = absint( get_post_meta( $post->ID, '_tus_tm_team_post', true ) );
		$season    = get_post_meta( $post->ID, '_tus_tm_season', true );
		$org       = get_post_meta( $post->ID, '_tus_tm_org', true );
		$years     = get_post_meta( $post->ID, '_tus_tm_years', true );
		$note      = get_post_meta( $post->ID, '_tus_tm_training_note', true );
		$quality   = get_post_meta( $post->ID, '_tus_tm_quality', true );
		$teams     = get_posts( array( 'post_type' => self::TEAM, 'post_status' => array( 'publish', 'draft', 'pending', 'private' ), 'numberposts' => 200, 'orderby' => 'title', 'order' => 'ASC' ) );
		?>
		<table class="form-table"><tbody>
		<tr><th scope="row"><label for="tus_tm_team_post">Mannschaft</label></th><td>
		<?php if ( $entry_key ) : ?>
			<strong><?php echo esc_html( get_the_title( $team_id ) ); ?></strong><p class="description">Zuordnung ist nach dem ersten Speichern gesperrt.</p>
		<?php else : ?>
			<select id="tus_tm_team_post" name="tus_tm_team_post" required><option value="">Bitte auswählen</option>
			<?php foreach ( $teams as $team ) :
				$key = get_post_meta( $team->ID, self::KEY, true );
				if ( ! $key ) { continue; }
				?><option value="<?php echo esc_attr( $team->ID ); ?>" <?php selected( $team_id, $team->ID ); ?>><?php echo esc_html( $team->post_title . ' (' . $key . ')' ); ?></option>
			<?php endforeach; ?></select>
		<?php endif; ?>
		</td></tr>
		<tr><th scope="row"><label for="tus_tm_season">Saison</label></th><td>
		<?php if ( $entry_key ) : ?>
			<strong><?php echo esc_html( $season ); ?></strong><p class="description">Eine neue Saison benötigt einen neuen Datensatz.</p>
		<?php else : ?>
			<input type="text" id="tus_tm_season" name="tus_tm_season" value="<?php echo esc_attr( $season ); ?>" pattern="20[0-9]{2}/[0-9]{2}" placeholder="2026/27" required class="regular-text" />
		<?php endif; ?>
		</td></tr>
		<tr><th scope="row">Saison-ID</th><td><code><?php echo esc_html( $entry_key ? $entry_key : 'wird beim ersten gültigen Speichern erzeugt' ); ?></code></td></tr>
		<tr><th scope="row"><label for="tus_tm_org">Organisationsform</label></th><td><select id="tus_tm_org" name="tus_tm_org">
		<?php foreach ( self::orgs() as $value => $label ) : ?><option value="<?php echo esc_attr( $value ); ?>" <?php selected( $org, $value ); ?>><?php echo esc_html( $label ); ?></option><?php endforeach; ?>
		</select></td></tr>
		<tr><th scope="row"><label for="tus_tm_years">Jahrgänge (optional)</label></th><td><input type="text" id="tus_tm_years" name="tus_tm_years" value="<?php echo esc_attr( $years ); ?>" class="regular-text" placeholder="2010/2011" /></td></tr>
		<tr><th scope="row"><label for="tus_tm_training_note">Öffentlicher Trainingshinweis (optional)</label></th><td><textarea id="tus_tm_training_note" name="tus_tm_training_note" class="large-text" rows="3"><?php echo esc_textarea( $note ); ?></textarea>
		<p class="description">Nur nach fachlicher Prüfung. Keine privaten Trainerkontakte, keine ungeprüften Winterzeiten.</p></td></tr>
		<tr><th scope="row"><label for="tus_tm_quality">Fachlicher Datenstatus</label></th><td><select id="tus_tm_quality" name="tus_tm_quality">
		<option value="needs_review" <?php selected( $quality, 'needs_review' ); ?>>Prüfung offen – nicht öffentlich zeigen</option>
		<option value="confirmed" <?php selected( $quality, 'confirmed' ); ?>>Bestätigt – bei WordPress-Status „Veröffentlicht“ anzeigen</option>
		</select><p class="description">Die WordPress-Veröffentlichung allein reicht nicht aus; der Datensatz muss zusätzlich fachlich bestätigt sein.</p></td></tr>
		</tbody></table>
		<?php
	}

	private static function can_save( $post_id, $post, $nonce_name, $nonce_action ) {
		if ( ! $post || ! current_user_can( 'edit_post', $post_id ) || wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
			return false;
		}
		if ( ! isset( $_POST[ $nonce_name ] ) || ! is_string( $_POST[ $nonce_name ] ) ) {
			return false;
		}
		return wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ $nonce_name ] ) ), $nonce_action );
	}

	private static function input( $field ) {
		if ( ! isset( $_POST[ $field ] ) || ! is_string( $_POST[ $field ] ) ) {
			return '';
		}
		return sanitize_text_field( wp_unslash( $_POST[ $field ] ) );
	}

	private static function unique_key( $post_type, $meta_name, $candidate, $ignore_id ) {
		$base = $candidate;
		for ( $i = 1; $i <= 100; $i++ ) {
			$found = get_posts( array(
				'post_type'      => $post_type,
				'post_status'    => 'any',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'post__not_in'   => array( $ignore_id ),
				'meta_key'       => $meta_name,
				'meta_value'     => $candidate,
			) );
			if ( ! $found ) { return $candidate; }
			$candidate = $base . '-' . ( $i + 1 );
		}
		return '';
	}

	public static function save_team( $post_id, $post ) {
		if ( ! self::can_save( $post_id, $post, 'tus_tm_team_nonce', 'tus_tm_team_save' ) ) { return; }
		$area = self::input( 'tus_tm_area' );
		if ( isset( self::areas()[ $area ] ) ) {
			update_post_meta( $post_id, '_tus_tm_area', $area );
		}
		if ( ! get_post_meta( $post_id, self::KEY, true ) && '' !== trim( $post->post_title ) ) {
			$key = sanitize_title( $post->post_title );
			$key = self::unique_key( self::TEAM, self::KEY, $key ? $key : 'team-' . $post_id, $post_id );
			if ( $key ) { update_post_meta( $post_id, self::KEY, $key ); }
		}
	}

	/** One team can have at most one validated entry in a given season. */
	public static function valid_season( $season ) {
		if ( ! is_string( $season ) || ! preg_match( '/^(20\d{2})\/(\d{2})$/', $season, $match ) ) {
			return false;
		}
		return ( ( (int) $match[1] + 1 ) % 100 ) === (int) $match[2];
	}

	public static function save_team_season( $post_id, $post ) {
		if ( ! self::can_save( $post_id, $post, 'tus_tm_season_nonce', 'tus_tm_season_save' ) ) { return; }
		$entry_key = get_post_meta( $post_id, self::ENTRY_KEY, true );
		if ( ! $entry_key ) {
			$team_id = absint( self::input( 'tus_tm_team_post' ) );
			$season  = self::input( 'tus_tm_season' );
			$team_key = $team_id && self::TEAM === get_post_type( $team_id ) ? get_post_meta( $team_id, self::KEY, true ) : '';
			if ( ! $team_key || ! self::valid_season( $season ) ) {
				update_post_meta( $post_id, '_tus_tm_issue', 'Mannschaft auswählen und gültige Saison (z. B. 2026/27) eingeben.' );
			} else {
				$candidate = $team_key . '--' . str_replace( '/', '-', $season );
				$found = get_posts( array( 'post_type' => self::TEAM_SEASON, 'post_status' => 'any', 'posts_per_page' => 1,
					'fields' => 'ids', 'post__not_in' => array( $post_id ), 'meta_key' => self::ENTRY_KEY, 'meta_value' => $candidate ) );
				if ( $found ) {
					update_post_meta( $post_id, '_tus_tm_issue', 'Diese Mannschaft hat bereits einen Datensatz für diese Saison.' );
				} else {
					update_post_meta( $post_id, '_tus_tm_team_post', $team_id );
					update_post_meta( $post_id, '_tus_tm_season', $season );
					update_post_meta( $post_id, self::ENTRY_KEY, $candidate );
					delete_post_meta( $post_id, '_tus_tm_issue' );
					$entry_key = $candidate;
				}
			}
		}
		$org = self::input( 'tus_tm_org' );
		if ( isset( self::orgs()[ $org ] ) ) { update_post_meta( $post_id, '_tus_tm_org', $org ); }
		update_post_meta( $post_id, '_tus_tm_years', self::input( 'tus_tm_years' ) );
		update_post_meta( $post_id, '_tus_tm_training_note', self::input( 'tus_tm_training_note' ) );
		$quality = self::input( 'tus_tm_quality' );
		update_post_meta( $post_id, '_tus_tm_quality', $entry_key && 'confirmed' === $quality ? 'confirmed' : 'needs_review' );
	}

	public static function show_validation_notice() {
		if ( ! is_admin() || ! isset( $_GET['post'] ) || ! current_user_can( 'edit_post', absint( $_GET['post'] ) ) ) {
			return;
		}
		$issue = get_post_meta( absint( $_GET['post'] ), '_tus_tm_issue', true );
		if ( $issue && self::TEAM_SEASON === get_post_type( absint( $_GET['post'] ) ) ) {
			echo '<div class="notice notice-error"><p>' . esc_html( $issue ) . ' Nicht freigegeben.</p></div>';
		}
	}

	public static function register_styles() {
		wp_register_style( 'tus-tm-front', plugins_url( 'assets/front.css', __FILE__ ), array(), self::VERSION );
		// WordPress normally prints styles before shortcodes render. Detect page shortcodes early.
		global $post;
		if ( $post instanceof WP_Post && ( has_shortcode( $post->post_content, 'tus_tm_teams' ) || has_shortcode( $post->post_content, 'tus_tm_team' ) ) ) {
			wp_enqueue_style( 'tus-tm-front' );
		}
	}

	private static function load_styles() {
		// Enqueue the public stylesheet only on pages actually rendering a team shortcode.
		wp_enqueue_style( 'tus-tm-front' );
	}

	private static function entries( $season ) {
		return get_posts( array(
			'post_type'      => self::TEAM_SEASON,
			'post_status'    => 'publish',
			'posts_per_page' => 100,
			'orderby'        => 'title',
			'order'          => 'ASC',
			'meta_query'     => array(
				'relation' => 'AND',
				array( 'key' => '_tus_tm_season', 'value' => $season ),
				array( 'key' => '_tus_tm_quality', 'value' => 'confirmed' ),
			),
		) );
	}

	private static function render_entry( $entry, $detail = false ) {
		$team_post = absint( get_post_meta( $entry->ID, '_tus_tm_team_post', true ) );
		if ( ! $team_post || self::TEAM !== get_post_type( $team_post ) || 'trash' === get_post_status( $team_post ) || ! get_post_meta( $entry->ID, self::ENTRY_KEY, true ) ) {
			return '';
		}
		$area  = get_post_meta( $team_post, '_tus_tm_area', true );
		$org   = get_post_meta( $entry->ID, '_tus_tm_org', true );
		$years = get_post_meta( $entry->ID, '_tus_tm_years', true );
		$note  = get_post_meta( $entry->ID, '_tus_tm_training_note', true );
		$img   = has_post_thumbnail( $entry->ID ) ? get_the_post_thumbnail( $entry->ID, 'large', array( 'class' => 'tus-tm-photo', 'loading' => 'lazy' ) ) : '';
		ob_start();
		?>
		<article class="tus-tm-card">
			<?php if ( $img ) : ?><div class="tus-tm-photo-wrap"><?php echo wp_kses_post( $img ); ?></div><?php endif; ?>
			<div class="tus-tm-body">
				<div class="tus-tm-kicker"><?php echo esc_html( isset( self::areas()[ $area ] ) ? self::areas()[ $area ] : 'TuS Mingolsheim' ); ?> · <?php echo esc_html( get_post_meta( $entry->ID, '_tus_tm_season', true ) ); ?></div>
				<h3 class="tus-tm-heading"><?php echo esc_html( get_the_title( $entry->ID ) ); ?></h3>
				<?php if ( 'joint_team' === $org ) : ?><p class="tus-tm-chip">Spielgemeinschaft</p><?php endif; ?>
				<?php if ( $years ) : ?><p><strong>Jahrgänge:</strong> <?php echo esc_html( $years ); ?></p><?php endif; ?>
				<?php if ( $note ) : ?><p><strong>Training:</strong> <?php echo esc_html( $note ); ?></p><?php endif; ?>
				<?php if ( $detail && $entry->post_content ) : ?><div class="tus-tm-description"><?php echo wp_kses_post( wpautop( $entry->post_content ) ); ?></div><?php endif; ?>
			</div>
		</article>
		<?php
		return ob_get_clean();
	}

	public static function shortcode_teams( $atts ) {
		$atts = shortcode_atts( array( 'season' => '', 'area' => '' ), is_array( $atts ) ? $atts : array(), 'tus_tm_teams' );
		$season = sanitize_text_field( $atts['season'] );
		$area = sanitize_key( $atts['area'] );
		if ( ! self::valid_season( $season ) ) { return '<p>Bitte eine gültige Saison im Shortcode angeben.</p>'; }
		self::load_styles();
		$out = '';
		foreach ( self::entries( $season ) as $entry ) {
			$team_id = absint( get_post_meta( $entry->ID, '_tus_tm_team_post', true ) );
			if ( $area && $area !== get_post_meta( $team_id, '_tus_tm_area', true ) ) { continue; }
			$out .= self::render_entry( $entry );
		}
		return $out ? '<div class="tus-tm-grid">' . $out . '</div>' : '<p>Für diese Auswahl sind noch keine bestätigten Mannschaften veröffentlicht.</p>';
	}

	public static function shortcode_team( $atts ) {
		$atts = shortcode_atts( array( 'id' => '', 'season' => '' ), is_array( $atts ) ? $atts : array(), 'tus_tm_team' );
		$key = sanitize_title( $atts['id'] );
		$season = sanitize_text_field( $atts['season'] );
		if ( ! $key || ! self::valid_season( $season ) ) { return ''; }
		self::load_styles();
		$expected = $key . '--' . str_replace( '/', '-', $season );
		foreach ( self::entries( $season ) as $entry ) {
			if ( $expected === get_post_meta( $entry->ID, self::ENTRY_KEY, true ) ) {
				return '<div class="tus-tm-detail">' . self::render_entry( $entry, true ) . '</div>';
			}
		}
		return '<p>Für diese Mannschaft sind derzeit keine bestätigten Informationen veröffentlicht.</p>';
	}
}

TuS_TM_Plugin::boot();
