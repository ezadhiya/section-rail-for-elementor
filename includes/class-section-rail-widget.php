<?php
namespace SRFE;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Group_Control_Typography;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * "Section Rail" widget: a fixed list of ticks that links to page sections
 * and highlights the one currently in view.
 */
class Section_Rail_Widget extends Widget_Base {

	public function get_name() {
		return 'srfe-section-rail';
	}

	public function get_title() {
		return esc_html__( 'Section Rail', 'srfe' );
	}

	public function get_icon() {
		return 'eicon-navigation-vertical';
	}

	public function get_categories() {
		return array( 'general' );
	}

	public function get_keywords() {
		return array( 'rail', 'navigation', 'dots', 'scroll', 'one page', 'onepage', 'anchor', 'section', 'nav' );
	}

	public function get_script_depends() {
		return array( 'srfe-section-rail' );
	}

	public function get_style_depends() {
		return array( 'srfe-section-rail' );
	}

	protected function register_controls() {

		/* ---------- CONTENT: items ---------- */
		$this->start_controls_section(
			'section_items',
			array(
				'label' => esc_html__( 'Items', 'srfe' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'label',
			array(
				'label'   => esc_html__( 'Label', 'srfe' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Section', 'srfe' ),
			)
		);

		$repeater->add_control(
			'target_id',
			array(
				'label'       => esc_html__( 'Section ID', 'srfe' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => 'about',
				'description' => esc_html__( 'The CSS ID of the target section (Advanced > CSS ID), without the #.', 'srfe' ),
			)
		);

		$repeater->add_control(
			'other_labels',
			array(
				'label'       => esc_html__( 'Labels in other languages', 'srfe' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 2,
				'default'     => '',
				'placeholder' => 'zh: 关于',
				'description' => esc_html__( 'Optional, used when Multilingual is on. One per line: language code, colon, label.', 'srfe' ),
			)
		);

		$this->add_control(
			'items',
			array(
				'label'       => esc_html__( 'Items', 'srfe' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ label }}} — #{{{ target_id }}}',
				'default'     => array(
					array( 'label' => 'Home', 'target_id' => 'home' ),
					array( 'label' => 'About', 'target_id' => 'about' ),
					array( 'label' => 'Contact', 'target_id' => 'contact' ),
				),
			)
		);

		$this->end_controls_section();

		/* ---------- CONTENT: behaviour ---------- */
		$this->start_controls_section(
			'section_behavior',
			array(
				'label' => esc_html__( 'Behaviour', 'srfe' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'scroll_offset',
			array(
				'label'       => esc_html__( 'Scroll offset (px)', 'srfe' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => array( 'px' ),
				'range'       => array(
					'px' => array(
						'min' => 0,
						'max' => 300,
					),
				),
				'default'     => array(
					'unit' => 'px',
					'size' => 0,
				),
				'description' => esc_html__( 'Height of a sticky header, so section titles are not hidden behind it.', 'srfe' ),
			)
		);

		$this->add_control(
			'smooth',
			array(
				'label'        => esc_html__( 'Smooth scroll', 'srfe' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'update_hash',
			array(
				'label'        => esc_html__( 'Update URL hash on click', 'srfe' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			)
		);

		$this->add_control(
			'dark_class',
			array(
				'label'       => esc_html__( 'Dark section class', 'srfe' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'rail-dark',
				'description' => esc_html__( 'Add this class (Advanced > CSS Classes) to sections with a dark or photo background. The rail switches to its dark colours over them. Leave empty to disable.', 'srfe' ),
			)
		);

		$this->add_control(
			'nav_label',
			array(
				'label'       => esc_html__( 'Accessible label', 'srfe' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'Page sections',
				'description' => esc_html__( 'Announced by screen readers for this navigation.', 'srfe' ),
			)
		);

		$this->end_controls_section();

		/* ---------- CONTENT: multilingual ---------- */
		$this->start_controls_section(
			'section_multilingual',
			array(
				'label' => esc_html__( 'Multilingual', 'srfe' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'multilingual',
			array(
				'label'        => esc_html__( 'Multilingual page', 'srfe' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
				'description'  => esc_html__( 'Turn on when the page has a copy of each section per language (e.g. #about and #about-zh).', 'srfe' ),
			)
		);

		$this->add_control(
			'default_lang',
			array(
				'label'       => esc_html__( 'Default language code', 'srfe' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'en',
				'description' => esc_html__( 'Sections in this language use the plain ID (e.g. #about). If you use Language Switch for Elementor, this must match its default language.', 'srfe' ),
				'condition'   => array( 'multilingual' => 'yes' ),
			)
		);

		$this->add_control(
			'id_suffix',
			array(
				'label'       => esc_html__( 'ID suffix pattern', 'srfe' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '-{lang}',
				'description' => esc_html__( 'How other language copies are named. "-{lang}" turns #about into #about-zh.', 'srfe' ),
				'condition'   => array( 'multilingual' => 'yes' ),
			)
		);

		$this->add_control(
			'detect',
			array(
				'label'       => esc_html__( 'Detect language from', 'srfe' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'lsfe',
				'options'     => array(
					'lsfe' => esc_html__( 'Language Switch for Elementor', 'srfe' ),
					'html' => esc_html__( '<html lang> attribute', 'srfe' ),
					'auto' => esc_html__( 'Visible section copies', 'srfe' ),
				),
				'description' => esc_html__( '"Visible section copies" works with any language toggle that hides one copy of each section.', 'srfe' ),
				'condition'   => array( 'multilingual' => 'yes' ),
			)
		);

		$this->add_control(
			'nav_label_other',
			array(
				'label'       => esc_html__( 'Accessible label in other languages', 'srfe' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 2,
				'default'     => '',
				'placeholder' => 'zh: 页面导航',
				'condition'   => array( 'multilingual' => 'yes' ),
			)
		);

		$this->end_controls_section();

		/* ---------- STYLE: position ---------- */
		$this->start_controls_section(
			'section_style_position',
			array(
				'label' => esc_html__( 'Position', 'srfe' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'side',
			array(
				'label'        => esc_html__( 'Side', 'srfe' ),
				'type'         => Controls_Manager::CHOOSE,
				'options'      => array(
					'left'  => array(
						'title' => esc_html__( 'Left', 'srfe' ),
						'icon'  => 'eicon-h-align-left',
					),
					'right' => array(
						'title' => esc_html__( 'Right', 'srfe' ),
						'icon'  => 'eicon-h-align-right',
					),
				),
				'default'      => 'right',
				'toggle'       => false,
				'prefix_class' => 'srfe-side-',
			)
		);

		$this->add_control(
			'vertical',
			array(
				'label'        => esc_html__( 'Vertical position', 'srfe' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'middle',
				'options'      => array(
					'top'    => esc_html__( 'Top', 'srfe' ),
					'middle' => esc_html__( 'Middle', 'srfe' ),
					'bottom' => esc_html__( 'Bottom', 'srfe' ),
				),
				'prefix_class' => 'srfe-v-',
			)
		);

		$this->add_responsive_control(
			'offset_x',
			array(
				'label'      => esc_html__( 'Distance from side', 'srfe' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'vw' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 200,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .srfe' => '--srfe-x: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'offset_y',
			array(
				'label'      => esc_html__( 'Distance from top / bottom', 'srfe' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'vh' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 300,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .srfe' => '--srfe-y: {{SIZE}}{{UNIT}};',
				),
				'condition'  => array( 'vertical!' => 'middle' ),
			)
		);

		$this->add_control(
			'z_index',
			array(
				'label'     => esc_html__( 'Z-index', 'srfe' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 0,
				'selectors' => array(
					'{{WRAPPER}} .srfe' => 'z-index: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();

		/* ---------- STYLE: ticks ---------- */
		$this->start_controls_section(
			'section_style_ticks',
			array(
				'label' => esc_html__( 'Ticks', 'srfe' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'tick_width',
			array(
				'label'      => esc_html__( 'Length', 'srfe' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 2, 'max' => 80 ) ),
				'selectors'  => array( '{{WRAPPER}} .srfe' => '--srfe-w: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'tick_width_active',
			array(
				'label'      => esc_html__( 'Active length', 'srfe' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 2, 'max' => 120 ) ),
				'selectors'  => array( '{{WRAPPER}} .srfe' => '--srfe-w-active: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'tick_thickness',
			array(
				'label'      => esc_html__( 'Thickness', 'srfe' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 1, 'max' => 12 ) ),
				'selectors'  => array( '{{WRAPPER}} .srfe' => '--srfe-h: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'item_gap',
			array(
				'label'      => esc_html__( 'Space between items', 'srfe' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'selectors'  => array( '{{WRAPPER}} .srfe' => '--srfe-gap: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->start_controls_tabs( 'tick_tabs' );

		$this->start_controls_tab( 'tick_tab_light', array( 'label' => esc_html__( 'On light', 'srfe' ) ) );
		$this->add_control(
			'tick_color',
			array(
				'label'     => esc_html__( 'Tick color', 'srfe' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .srfe' => '--srfe-tick: {{VALUE}};' ),
			)
		);
		$this->add_control(
			'tick_color_active',
			array(
				'label'     => esc_html__( 'Active tick color', 'srfe' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .srfe' => '--srfe-active: {{VALUE}};' ),
			)
		);
		$this->end_controls_tab();

		$this->start_controls_tab( 'tick_tab_dark', array( 'label' => esc_html__( 'On dark', 'srfe' ) ) );
		$this->add_control(
			'tick_color_dark',
			array(
				'label'     => esc_html__( 'Tick color', 'srfe' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .srfe' => '--srfe-tick-dark: {{VALUE}};' ),
			)
		);
		$this->add_control(
			'tick_color_active_dark',
			array(
				'label'     => esc_html__( 'Active tick color', 'srfe' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .srfe' => '--srfe-active-dark: {{VALUE}};' ),
			)
		);
		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();

		/* ---------- STYLE: labels ---------- */
		$this->start_controls_section(
			'section_style_labels',
			array(
				'label' => esc_html__( 'Labels', 'srfe' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'label_mode',
			array(
				'label'        => esc_html__( 'Show labels', 'srfe' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'active',
				'options'      => array(
					'active' => esc_html__( 'Active item and on hover', 'srfe' ),
					'always' => esc_html__( 'Always', 'srfe' ),
					'hover'  => esc_html__( 'On hover only', 'srfe' ),
					'none'   => esc_html__( 'Never (ticks only)', 'srfe' ),
				),
				'prefix_class' => 'srfe-labels-',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'label_typography',
				'selector' => '{{WRAPPER}} .srfe .srfe__label',
			)
		);

		$this->add_control(
			'label_color',
			array(
				'label'     => esc_html__( 'Color on light', 'srfe' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .srfe' => '--srfe-text: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'label_color_dark',
			array(
				'label'     => esc_html__( 'Color on dark', 'srfe' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .srfe' => '--srfe-text-dark: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'label_gap',
			array(
				'label'      => esc_html__( 'Space to tick', 'srfe' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'selectors'  => array( '{{WRAPPER}} .srfe' => '--srfe-label-gap: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Parse "code: label" lines into an array( code => label ).
	 *
	 * @param string $text
	 * @return array
	 */
	private static function parse_labels( $text ) {
		$out = array();
		foreach ( preg_split( '/\r\n|\r|\n/', (string) $text ) as $line ) {
			if ( ! preg_match( '/^\s*([A-Za-z0-9_-]+)\s*[:=]\s*(.+?)\s*$/u', $line, $m ) ) {
				continue;
			}
			$code = sanitize_key( $m[1] );
			if ( '' !== $code ) {
				$out[ $code ] = sanitize_text_field( $m[2] );
			}
		}
		return $out;
	}

	private function is_edit_mode() {
		return class_exists( '\Elementor\Plugin' )
			&& isset( \Elementor\Plugin::$instance->editor )
			&& \Elementor\Plugin::$instance->editor->is_edit_mode();
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$items = array();

		foreach ( (array) ( $s['items'] ?? array() ) as $item ) {
			$id = sanitize_html_class( ltrim( (string) ( $item['target_id'] ?? '' ), '#' ) );
			if ( '' === $id ) {
				continue;
			}
			$items[] = array(
				'id'     => $id,
				'label'  => (string) ( $item['label'] ?? $id ),
				'labels' => self::parse_labels( $item['other_labels'] ?? '' ),
			);
		}

		if ( empty( $items ) ) {
			if ( $this->is_edit_mode() ) {
				echo '<div class="srfe-editor-note">' . esc_html__( 'Section Rail: add at least one item with a Section ID.', 'srfe' ) . '</div>';
			}
			return;
		}

		$multi    = ( 'yes' === ( $s['multilingual'] ?? '' ) );
		$def      = sanitize_key( $s['default_lang'] ?? 'en' );
		$def      = '' !== $def ? $def : 'en';
		$nav      = (string) ( $s['nav_label'] ?? '' );
		$detect   = in_array( $s['detect'] ?? '', array( 'lsfe', 'html', 'auto' ), true ) ? $s['detect'] : 'lsfe';
		$suffix   = preg_replace( '/[^A-Za-z0-9_{}-]/', '', (string) ( $s['id_suffix'] ?? '-{lang}' ) );
		$nav_lang = array_merge( array( $def => $nav ), $multi ? self::parse_labels( $s['nav_label_other'] ?? '' ) : array() );

		$config = array(
			'offset'    => isset( $s['scroll_offset']['size'] ) ? (int) $s['scroll_offset']['size'] : 0,
			'smooth'    => ( 'yes' === ( $s['smooth'] ?? '' ) ),
			'hash'      => ( 'yes' === ( $s['update_hash'] ?? '' ) ),
			'dark'      => sanitize_html_class( $s['dark_class'] ?? '' ),
			'multi'     => $multi,
			'def'       => $def,
			'suffix'    => '' !== $suffix ? $suffix : '-{lang}',
			'detect'    => $detect,
			'navLabels' => $nav_lang,
		);

		$json_flags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE;

		if ( $this->is_edit_mode() ) {
			echo '<div class="srfe-editor-note">' . esc_html__( 'Section Rail: shown fixed at the edge of the page.', 'srfe' ) . '</div>';
		}
		?>
		<nav class="srfe"<?php echo '' !== $nav ? ' aria-label="' . esc_attr( $nav ) . '"' : ''; ?> data-srfe-config="<?php echo esc_attr( wp_json_encode( $config, $json_flags ) ); ?>">
			<ol class="srfe__list">
				<?php foreach ( $items as $i => $item ) : ?>
					<li><a class="srfe__link<?php echo 0 === $i ? ' is-active' : ''; ?>" href="#<?php echo esc_attr( $item['id'] ); ?>" data-target="<?php echo esc_attr( $item['id'] ); ?>" data-label="<?php echo esc_attr( $item['label'] ); ?>" data-labels="<?php echo esc_attr( wp_json_encode( (object) $item['labels'], $json_flags ) ); ?>"><span class="srfe__label"><?php echo esc_html( $item['label'] ); ?></span></a></li>
				<?php endforeach; ?>
			</ol>
		</nav>
		<?php
	}
}
