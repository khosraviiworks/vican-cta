jQuery( document ).ready( function ( $ ) {
	// Initialize WP Color Picker (covers both the global colors section
	// and the optional per-predefined-action color fields).
	$( '.vican-color-picker' ).wpColorPicker();

	// Make the custom items table sortable (drag and drop).
	$( '#vican-cta-items-body' ).sortable( {
		handle: 'td:first-child',
		update: function () {
			updateRowIndices();
		}
	} );

	// Add new custom item row.
	$( '#vican-add-row' ).on( 'click', function () {
		var rowCount = $( '#vican-cta-items-body tr' ).length;

		var newRow = `
            <tr>
                <td style="cursor: move;">☰</td>
                <td><input type="text" name="vican_cta_items[${rowCount}][title]" value="" class="regular-text" style="width: 100%;" placeholder="Title" /></td>
                <td><input type="url" name="vican_cta_items[${rowCount}][url]" value="" class="regular-text" style="width: 100%;" placeholder="https://" /></td>
                <td>
                    <select name="vican_cta_items[${rowCount}][target]">
                        <option value="_self">No</option>
                        <option value="_blank">Yes</option>
                    </select>
                </td>
                <td><textarea name="vican_cta_items[${rowCount}][icon]" rows="3" style="width: 100%; font-family: monospace;" placeholder="<svg>...</svg>"></textarea></td>
                <td><button type="button" class="button vican-remove-row">Remove</button></td>
            </tr>
        `;

		$( '#vican-cta-items-body' ).append( newRow );
	} );

	// Remove custom item row.
	$( document ).on( 'click', '.vican-remove-row', function () {
		if ( confirm( 'Are you sure you want to remove this item?' ) ) {
			$( this ).closest( 'tr' ).remove();
			updateRowIndices();
		}
	} );

	// Re-index array naming to maintain WP settings format post-sorting/deletion.
	function updateRowIndices() {
		$( '#vican-cta-items-body tr' ).each( function ( index ) {
			$( this ).find( 'input, select, textarea' ).each( function () {
				var name = $( this ).attr( 'name' );
				if ( name ) {
					name = name.replace( /\[\d+\]/, '[' + index + ']' );
					$( this ).attr( 'name', name );
				}
			} );
		} );
	}

	// ------------------------------------------------------------------
	// Predefined CTA Actions (Telegram / Instagram / Phone / WhatsApp)
	// ------------------------------------------------------------------

	function toggleCustomIconField( $row ) {
		var isCustom = $row.find( '.vican-icon-type-select' ).val() === 'custom';
		$row.find( '.vican-custom-icon-field' ).toggle( isCustom );
	}

	// Set initial state on load.
	$( '#vican-cta-predefined-table tbody tr' ).each( function () {
		toggleCustomIconField( $( this ) );
	} );

	// Toggle the custom SVG textarea when the icon type select changes.
	$( '#vican-cta-predefined-table' ).on( 'change', '.vican-icon-type-select', function () {
		toggleCustomIconField( $( this ).closest( 'tr' ) );
	} );
} );
