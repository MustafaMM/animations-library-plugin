<?php
/**
 * Admin library page.
 *
 * @package ElementorAnimationLibrary
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class EAL_Admin_Page {
	/**
	 * Tabs shown in the library.
	 *
	 * @var array<string,string>
	 */
	private $tabs = array(
		'text'      => 'Text Animations',
		'image'     => 'Image Animations',
		'button'    => 'Button Animations',
		'container' => 'Container Animations',
		'hover'     => 'Hover Effects',
		'reveal'    => 'Scroll / Reveal',
	);

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'register_menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
	}

	/**
	 * Register top-level admin menu.
	 *
	 * @return void
	 */
	public function register_menu() {
		add_menu_page(
			__( 'Elementor Animation Library', 'elementor-animation-library' ),
			__( 'Animations', 'elementor-animation-library' ),
			'manage_options',
			'elementor-animation-library',
			array( $this, 'render' ),
			'dashicons-controls-play',
			58
		);
	}

	/**
	 * Register stored active animation setting.
	 *
	 * @return void
	 */
	public function register_settings() {
		register_setting(
			'eal_settings',
			EAL_OPTION_ACTIVE_ANIMATIONS,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( 'EAL_Registry', 'sanitize_active_ids' ),
				'default'           => array(),
			)
		);
	}

	/**
	 * Render the admin page.
	 *
	 * @return void
	 */
	public function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$active_ids  = EAL_Registry::get_active_ids();
		$animations  = EAL_Registry::get_animations();
		$active_flip = array_flip( $active_ids );
		$active_tab  = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'text';

		if ( ! isset( $this->tabs[ $active_tab ] ) ) {
			$active_tab = 'text';
		}

		?>
		<div class="wrap eal-admin">
			<div class="eal-admin__header">
				<div>
					<h1><?php esc_html_e( 'Elementor Animation Library', 'elementor-animation-library' ); ?></h1>
					<p><?php esc_html_e( 'Activate reusable animation classes, then paste the copied class into Elementor Advanced CSS Classes.', 'elementor-animation-library' ); ?></p>
				</div>
				<div class="eal-admin__count">
					<strong><?php echo esc_html( count( $active_ids ) ); ?></strong>
					<span><?php esc_html_e( 'active', 'elementor-animation-library' ); ?></span>
				</div>
			</div>

			<nav class="nav-tab-wrapper eal-tabs" aria-label="<?php esc_attr_e( 'Animation categories', 'elementor-animation-library' ); ?>">
				<?php foreach ( $this->tabs as $slug => $label ) : ?>
					<a
						class="nav-tab <?php echo $active_tab === $slug ? 'nav-tab-active' : ''; ?>"
						href="<?php echo esc_url( admin_url( 'admin.php?page=elementor-animation-library&tab=' . $slug ) ); ?>"
					>
						<?php echo esc_html( $label ); ?>
					</a>
				<?php endforeach; ?>
			</nav>

			<form method="post" action="options.php" class="eal-form">
				<?php settings_fields( 'eal_settings' ); ?>
				<?php foreach ( $active_ids as $active_id ) : ?>
					<?php
					$active_animation = isset( $animations[ $active_id ] ) ? $animations[ $active_id ] : null;
					if ( $active_animation && $this->animation_matches_tab( $active_animation, $active_tab ) ) {
						continue;
					}
					?>
					<input type="hidden" name="<?php echo esc_attr( EAL_OPTION_ACTIVE_ANIMATIONS ); ?>[]" value="<?php echo esc_attr( $active_id ); ?>" />
				<?php endforeach; ?>
				<div class="eal-grid">
					<?php
					foreach ( $animations as $animation ) :
						if ( ! $this->animation_matches_tab( $animation, $active_tab ) ) {
							continue;
						}

						$is_active = isset( $active_flip[ $animation['id'] ] );
						?>
						<article class="eal-card <?php echo $is_active ? 'is-active' : ''; ?>">
							<div class="eal-card__preview">
								<?php $this->render_preview( $animation ); ?>
							</div>
							<div class="eal-card__body">
								<div class="eal-card__title-row">
									<h2><?php echo esc_html( $animation['name'] ); ?></h2>
									<span class="eal-pill"><?php echo esc_html( ucfirst( $animation['category'] ) ); ?></span>
								</div>
								<p><?php echo esc_html( $animation['description'] ); ?></p>
								<code class="eal-class-name"><?php echo esc_html( $animation['class'] ); ?></code>
								<div class="eal-meta">
									<span><?php echo esc_html( $animation['speed'] ); ?></span>
									<span><?php echo esc_html( $animation['intensity'] ); ?></span>
								</div>
								<div class="eal-card__actions">
									<label class="eal-switch">
										<input
											type="checkbox"
											name="<?php echo esc_attr( EAL_OPTION_ACTIVE_ANIMATIONS ); ?>[]"
											value="<?php echo esc_attr( $animation['id'] ); ?>"
											<?php checked( $is_active ); ?>
										/>
										<span class="eal-switch__track" aria-hidden="true"></span>
										<span class="eal-switch__label"><?php echo $is_active ? esc_html__( 'Active', 'elementor-animation-library' ) : esc_html__( 'Inactive', 'elementor-animation-library' ); ?></span>
									</label>
									<button type="button" class="button eal-copy" data-class="<?php echo esc_attr( $animation['class'] ); ?>">
										<?php esc_html_e( 'Copy Class', 'elementor-animation-library' ); ?>
									</button>
								</div>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
				<?php submit_button( __( 'Save Active Animations', 'elementor-animation-library' ), 'primary eal-save' ); ?>
			</form>
		</div>
		<?php
	}

	/**
	 * Check if an animation belongs on a tab.
	 *
	 * @param array<string,string> $animation Animation definition.
	 * @param string               $tab Active tab.
	 * @return bool
	 */
	private function animation_matches_tab( $animation, $tab ) {
		if ( $tab === $animation['category'] ) {
			return true;
		}

		if ( 'hover' === $tab ) {
			return false !== strpos( $animation['id'], 'hover' ) || false !== strpos( $animation['css'], ':hover' ) || false !== strpos( $animation['css'], ':active' );
		}

		if ( 'reveal' === $tab ) {
			return false !== strpos( $animation['id'], 'reveal' ) || false !== strpos( $animation['id'], 'entrance' ) || false !== strpos( $animation['id'], 'fade' ) || false !== strpos( $animation['id'], 'slide' );
		}

		return false;
	}

	/**
	 * Render the live preview element.
	 *
	 * @param array<string,string> $animation Animation definition.
	 * @return void
	 */
	private function render_preview( $animation ) {
		$class = 'eal-preview-target ' . $animation['class'];

		if ( 'button' === $animation['preview'] ) {
			printf( '<button type="button" class="%1$s">%2$s</button>', esc_attr( $class . ' eal-preview-button' ), esc_html__( 'Preview', 'elementor-animation-library' ) );
			return;
		}

		if ( 'image' === $animation['preview'] ) {
			printf( '<div class="%1$s"><span></span></div>', esc_attr( $class . ' eal-preview-image' ) );
			return;
		}

		if ( 'container' === $animation['preview'] ) {
			printf( '<div class="%1$s"><strong>%2$s</strong><span>%3$s</span></div>', esc_attr( $class . ' eal-preview-container' ), esc_html__( 'Feature Block', 'elementor-animation-library' ), esc_html__( 'Motion system', 'elementor-animation-library' ) );
			return;
		}

		printf( '<div class="%1$s">%2$s</div>', esc_attr( $class . ' eal-preview-text' ), esc_html__( 'Elegant motion', 'elementor-animation-library' ) );
	}
}
