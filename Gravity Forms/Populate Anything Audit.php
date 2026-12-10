/**
 * Populate Anything audit: lists every dynamically populated field and its data source.
 * Read-only. View it at Tools > GPPA Audit.
 */
add_action( 'admin_menu', function () {
	add_management_page( 'GPPA Audit', 'GPPA Audit', 'manage_options', 'ob-gppa-audit', 'ob_render_gppa_audit' );
} );

function ob_gppa_source_label( $type ) {
	if ( $type === 'database' ) {
		return 'Database: ' . DB_NAME;
	}
	if ( $type === 'database-testing' ) {
		return 'External: ' . ( defined( 'OB_HUB_DB_NAME' ) ? OB_HUB_DB_NAME : 'hub (not defined)' );
	}
	return 'Not a database (' . $type . ')';
}

function ob_render_gppa_audit() {
	if ( ! current_user_can( 'manage_options' ) || ! class_exists( 'GFAPI' ) ) {
		return;
	}

	// Active and inactive forms (trashed forms are skipped).
	$forms = array_merge( GFAPI::get_forms( true ), GFAPI::get_forms( false ) );
	$rows  = array();

	foreach ( $forms as $form ) {
		foreach ( $form['fields'] as $field ) {
			foreach ( array( 'choices' => 'Choices', 'values' => 'Value' ) as $key => $usage ) {
				if ( empty( $field[ "gppa-{$key}-enabled" ] ) ) {
					continue;
				}

				$type  = (string) rgobj( $field, "gppa-{$key}-object-type" );
				$table = (string) rgobj( $field, "gppa-{$key}-primary-property" );
				$note  = '';

				// A value can come from the record selected in another field.
				if ( strpos( $type, 'field_value_object:' ) === 0 ) {
					$source_id = (int) substr( $type, strlen( 'field_value_object:' ) );
					$note      = 'via field ' . $source_id;
					$source    = GFAPI::get_field( $form, $source_id );
					if ( $source ) {
						$type  = (string) rgobj( $source, 'gppa-choices-object-type' );
						$table = (string) rgobj( $source, 'gppa-choices-primary-property' );
					}
				}

				$rows[] = array(
					'form_id'  => $form['id'],
					'form'     => $form['title'],
					'active'   => empty( $form['is_active'] ) ? 'No' : 'Yes',
					'field'    => $field->id . ': ' . $field->label,
					'usage'    => trim( $usage . ' ' . $note ),
					'source'   => ob_gppa_source_label( $type ),
					'table'    => strpos( $type, 'database' ) === 0 ? $table : '',
				);
			}
		}
	}

	echo '<div class="wrap"><h1>Populate Anything Audit</h1>';
	echo '<p>' . esc_html( count( $forms ) . ' forms scanned, ' . count( $rows ) . ' dynamic settings found.' ) . '</p>';
	echo '<table class="widefat striped"><thead><tr><th>Form</th><th>Active</th><th>Field</th><th>Populates</th><th>Source</th><th>Table</th></tr></thead><tbody>';

	foreach ( $rows as $row ) {
		printf(
			'<tr><td><a href="%s">%s</a></td><td>%s</td><td>%s</td><td>%s</td><td>%s</td><td>%s</td></tr>',
			esc_url( admin_url( 'admin.php?page=gf_edit_forms&id=' . $row['form_id'] ) ),
			esc_html( $row['form_id'] . ': ' . $row['form'] ),
			esc_html( $row['active'] ),
			esc_html( $row['field'] ),
			esc_html( $row['usage'] ),
			esc_html( $row['source'] ),
			esc_html( $row['table'] )
		);
	}

	echo '</tbody></table></div>';
}