(function () {
		const escapeText  = (value) => String( value ).replace( /[&<>"']/g, (char) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[char]) );
		var rowsContainer = document.getElementById( 'sitio-cero-agenda-canales-rows' );
		var addButton     = document.getElementById( 'sitio-cero-agenda-canal-add-row' );
	if ( ! rowsContainer || ! addButton) {
		return;
	}

		var nextIndex = rowsContainer.querySelectorAll( '.sitio-cero-agenda-canal-row' ).length;

		var buildRow = function (index) {
			var wrapper       = document.createElement( 'fieldset' );
			wrapper.className = 'sitio-cero-agenda-canal-row';
			wrapper.innerHTML = ''
				+ '<p><label><strong>' + escapeText( wp.i18n.__( "Título", 'sitio-cero' ) ) + '</strong></label><input type="text" class="widefat" name="sitio_cero_agenda_canal_channels[' + index + '][title]"></p>'
				+ '<p><label><strong>' + escapeText( wp.i18n.__( "Descripción", 'sitio-cero' ) ) + '</strong></label><input type="text" class="widefat" name="sitio_cero_agenda_canal_channels[' + index + '][description]"></p>'
				+ '<p><label><strong>' + escapeText( wp.i18n.__( "Icono Material Symbols (opcional)", 'sitio-cero' ) ) + '</strong></label><input type="text" class="widefat" name="sitio_cero_agenda_canal_channels[' + index + '][icon]" placeholder="call"></p>'
				+ '<p><label><strong>' + escapeText( wp.i18n.__( "URL (opcional)", 'sitio-cero' ) ) + '</strong></label><input type="url" class="widefat" name="sitio_cero_agenda_canal_channels[' + index + '][url]"></p>'
				+ '<p><label><strong>' + escapeText( wp.i18n.__( "Destino", 'sitio-cero' ) ) + '</strong></label><select name="sitio_cero_agenda_canal_channels[' + index + '][target]"><option value="_self">' + escapeText( wp.i18n.__( "Misma pestaña", 'sitio-cero' ) ) + '</option><option value="_blank">' + escapeText( wp.i18n.__( "Nueva pestaña", 'sitio-cero' ) ) + '</option></select></p>'
				+ '<p><label><strong>' + escapeText( wp.i18n.__( "Orden", 'sitio-cero' ) ) + '</strong></label><input type="number" name="sitio_cero_agenda_canal_channels[' + index + '][order]" min="0" step="1" value="' + ((index + 1) * 10) + '"></p>'
				+ '<p><label><input type="checkbox" name="sitio_cero_agenda_canal_channels[' + index + '][visible]" value="1" checked> ' + escapeText( wp.i18n.__( "Visible", 'sitio-cero' ) ) + '</label></p>'
				+ '<p><button type="button" class="button-link-delete sitio-cero-agenda-canal-remove-row">' + escapeText( wp.i18n.__( "Eliminar canal", 'sitio-cero' ) ) + '</button></p>';

			return wrapper;
		};

		addButton.addEventListener(
			'click',
			function () {
				rowsContainer.appendChild( buildRow( nextIndex ) );
				nextIndex += 1;
			}
		);

		rowsContainer.addEventListener(
			'click',
			function (event) {
				var target = event.target;
				if ( ! target || ! target.classList.contains( 'sitio-cero-agenda-canal-remove-row' )) {
					return;
				}

				event.preventDefault();
				var row = target.closest( '.sitio-cero-agenda-canal-row' );
				if (row) {
					row.remove();
				}
			}
		);
})();
