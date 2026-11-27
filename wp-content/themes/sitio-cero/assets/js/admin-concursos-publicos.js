(function () {
    const scTranslate = (message, domain) => window.wp?.i18n ? window.wp.i18n.__(message, domain) : message;
    const scFormat = (format, ...values) => window.wp?.i18n ? window.wp.i18n.sprintf(format, ...values) : format.replace(/%[sd]/g, () => String(values.shift()));
    const scEscape = (value) => window.wp?.escapeHtml ? window.wp.escapeHtml.escapeAttribute(value) : String(value).replace(/[&<>"']/g, (char) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[char]));
(function ($) {
	function updateFilename($item, attachment) {
		var filename = attachment && attachment.filename ? attachment.filename : '';
		$item.find( '[data-doc-filename]' ).text( filename );
	}

	function bindItem($item) {
		$item.find( '[data-doc-select]' ).off( 'click' ).on(
			'click',
			function (e) {
				e.preventDefault();
				var frame = wp.media(
					{
						title: scTranslate( "Seleccionar documento", 'sitio-cero' ),
						button: { text: scTranslate( "Usar este documento", 'sitio-cero' ) },
						multiple: false
					}
				);

				frame.on(
					'select',
					function () {
						var attachment = frame.state().get( 'selection' ).first().toJSON();
						if ( ! attachment) {
							return;
						}
						$item.find( '[data-doc-id]' ).val( attachment.id );
						var $label = $item.find( '[data-doc-label]' );
						if ($label.val().trim() === '') {
							$label.val( attachment.title || attachment.filename || '' );
						}
						updateFilename( $item, attachment );
					}
				);

				frame.open();
			}
		);

		$item.find( '[data-doc-remove]' ).off( 'click' ).on(
			'click',
			function (e) {
				e.preventDefault();
				$item.remove();
			}
		);
	}

	function refreshIndexes($container) {
		$container.find( '[data-doc-item]' ).each(
			function (index) {
				var $item = $( this );
				$item.find( '[data-doc-id]' ).attr( 'name', 'sitio_cero_concurso_documentos[' + index + '][id]' );
				$item.find( '[data-doc-label]' ).attr( 'name', 'sitio_cero_concurso_documentos[' + index + '][label]' );
			}
		);
	}

	$(
		function () {
			var $root = $( '[data-docs]' );
			if ( ! $root.length) {
				return;
			}

			$root.find( '[data-doc-item]' ).each(
				function () {
					bindItem( $( this ) );
				}
			);

			$root.find( '[data-doc-add]' ).on(
				'click',
				function (e) {
					e.preventDefault();
					var $list = $root.find( '.sitio-cero-docs__list' );
					var index = $list.find( '[data-doc-item]' ).length;
					var $item = $(
						'<div class="sitio-cero-docs__item" data-doc-item>' +
						'<input type="hidden" data-doc-id>' +
						"<input type=\"text\" class=\"widefat\" data-doc-label placeholder=\"" + scEscape( scTranslate( "Etiqueta del documento (opcional)", 'sitio-cero' ) ) + "\">" +
						'<div class="sitio-cero-docs__actions">' +
							"<button type=\"button\" class=\"button sitio-cero-docs__select\" data-doc-select>" + scEscape( scTranslate( "Seleccionar archivo", 'sitio-cero' ) ) + "</button>" +
							"<button type=\"button\" class=\"button-link-delete sitio-cero-docs__remove\" data-doc-remove>" + scEscape( scTranslate( "Quitar", 'sitio-cero' ) ) + "</button>" +
						'</div>' +
						'<p class="description sitio-cero-docs__filename" data-doc-filename></p>' +
						'</div>'
					);
					$item.find( '[data-doc-id]' ).attr( 'name', 'sitio_cero_concurso_documentos[' + index + '][id]' );
					$item.find( '[data-doc-label]' ).attr( 'name', 'sitio_cero_concurso_documentos[' + index + '][label]' );
					$list.append( $item );
					bindItem( $item );
					refreshIndexes( $root );
				}
			);

			$root.on(
				'click',
				'[data-doc-remove]',
				function () {
					refreshIndexes( $root );
				}
			);
		}
	);
})( jQuery );

})();
