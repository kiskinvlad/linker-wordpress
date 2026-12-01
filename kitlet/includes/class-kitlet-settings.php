<?php
/**
 * Settings → Kitlet: where the site owner pastes their widgets.
 *
 * @package Kitlet
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The settings page.
 */
final class Kitlet_Settings {

	/** Page slug. */
	const PAGE = 'kitlet';

	/** Settings group. */
	const GROUP = 'kitlet';

	/**
	 * Hooks into the admin.
	 */
	public static function register() {
		add_action( 'admin_menu', array( __CLASS__, 'add_page' ) );
		add_action( 'admin_init', array( __CLASS__, 'register_setting' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( KITLET_FILE ), array( __CLASS__, 'action_links' ) );
	}

	/**
	 * Adds Settings → Kitlet.
	 */
	public static function add_page() {
		add_options_page(
			__( 'Kitlet', 'kitlet' ),
			__( 'Kitlet', 'kitlet' ),
			'manage_options',
			self::PAGE,
			array( __CLASS__, 'render' )
		);
	}

	/**
	 * Registers the option and its sanitiser.
	 */
	public static function register_setting() {
		register_setting(
			self::GROUP,
			Kitlet_Keys::OPTION,
			array(
				'type'              => 'array',
				'default'           => array(),
				'sanitize_callback' => array( __CLASS__, 'sanitize' ),
				'show_in_rest'      => false,
			)
		);
	}

	/**
	 * Keeps only well-formed keys, and tells the owner when something was dropped.
	 *
	 * @param mixed $value The submitted textarea, or an array when saved by code.
	 * @return string[]
	 */
	public static function sanitize( $value ) {
		if ( is_array( $value ) ) {
			$value = implode( "\n", array_filter( $value, 'is_string' ) );
		}
		$raw  = trim( (string) $value );
		$keys = Kitlet_Keys::parse( $raw );

		if ( '' !== $raw && empty( $keys ) ) {
			add_settings_error(
				Kitlet_Keys::OPTION,
				'kitlet-no-keys',
				__( 'No widget found in what you pasted. Copy the install code from the Publish dialog in the Kitlet editor and paste it here.', 'kitlet' )
			);
		}

		return $keys;
	}

	/**
	 * Adds a Settings link on the Plugins screen.
	 *
	 * @param string[] $links Existing links.
	 * @return string[]
	 */
	public static function action_links( $links ) {
		$url = admin_url( 'options-general.php?page=' . self::PAGE );
		array_unshift( $links, sprintf( '<a href="%s">%s</a>', esc_url( $url ), esc_html__( 'Settings', 'kitlet' ) ) );
		return $links;
	}

	/**
	 * Renders the page.
	 */
	public static function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$keys   = Kitlet_Keys::saved();
		$origin = Kitlet_Keys::origin();
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Kitlet', 'kitlet' ); ?></h1>

			<p>
				<?php esc_html_e( 'Build a banner, countdown, FAQ or form in Kitlet, publish it, and paste its install code below. It then shows on every page of this site. Changes you publish in Kitlet appear here by themselves.', 'kitlet' ); ?>
			</p>
			<p>
				<a class="button" href="<?php echo esc_url( $origin . '/editor/' ); ?>" target="_blank" rel="noopener noreferrer">
					<?php esc_html_e( 'Open the Kitlet editor', 'kitlet' ); ?>
				</a>
				<?php if ( empty( $keys ) ) : ?>
					<a href="<?php echo esc_url( $origin . '/register' ); ?>" target="_blank" rel="noopener noreferrer">
						<?php esc_html_e( 'No account yet? Start free', 'kitlet' ); ?>
					</a>
				<?php endif; ?>
			</p>

			<form method="post" action="options.php">
				<?php settings_fields( self::GROUP ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row">
							<label for="kitlet-widgets"><?php esc_html_e( 'Install code', 'kitlet' ); ?></label>
						</th>
						<td>
							<textarea id="kitlet-widgets" class="large-text code" rows="6"
								name="<?php echo esc_attr( Kitlet_Keys::OPTION ); ?>"
								aria-describedby="kitlet-widgets-help"><?php echo esc_textarea( implode( "\n", $keys ) ); ?></textarea>
							<p class="description" id="kitlet-widgets-help">
								<?php esc_html_e( 'Paste the install code of one or more widgets, or just their widget keys, one per line. To remove a widget from this site, delete its line.', 'kitlet' ); ?>
							</p>
						</td>
					</tr>
				</table>
				<?php submit_button(); ?>
			</form>

			<?php if ( ! empty( $keys ) ) : ?>
				<p>
					<?php
					echo esc_html(
						sprintf(
							/* translators: %d: number of widgets. */
							_n( '%d widget is on this site.', '%d widgets are on this site.', count( $keys ), 'kitlet' ),
							count( $keys )
						)
					);
					?>
					<a href="<?php echo esc_url( $origin . '/analytics/' ); ?>" target="_blank" rel="noopener noreferrer">
						<?php esc_html_e( 'See views and clicks', 'kitlet' ); ?>
					</a>
				</p>
			<?php endif; ?>

			<p class="description">
				<?php esc_html_e( 'The widget sets no cookies and does not track your visitors. It counts views, clicks and form sends without identifying anyone.', 'kitlet' ); ?>
			</p>
		</div>
		<?php
	}
}
