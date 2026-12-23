# Contrato verificable de campos

Actualizado el 22 de diciembre de 2026 desde [fields.json](../wp-content/mu-plugins/sitio-cero-content/config/fields.json): **17 manejadores y 98 claves de metadatos**. El manifiesto es la fuente ejecutable; actualizar este documento cuando cambie.

No se renombran meta keys ni se reescriben datos. Campo ausente conserva su valor; los marcadores de grupo permiten vaciados intencionales.

## Entradas por formulario

Las filas incluyen campos editables, nonces y marcadores internos. `list` admite índices numéricos dispersos; `map` identifica elementos de menú. Las estructuras se validan antes de leerlas y se limitan a 500 elementos por colección y 5.000 nodos por campo. Los escalares admiten hasta 1 MB; CSS admite hasta 20 KB.

### sitio_cero_save_topbar_item_meta

Tipo: `topbar_item`. Nonce: `sitio_cero_topbar_item_meta_nonce`, acción `sitio_cero_save_topbar_item_meta`.

| Entrada | Tipo y valores permitidos | Obligatoria |
|---|---|---|
| `sitio_cero_topbar_item_icon` | `text` | No |
| `sitio_cero_topbar_item_meta_nonce` | `text` | No |
| `sitio_cero_topbar_item_subtitle` | `text` | No |
| `sitio_cero_topbar_item_target_blank` | `flag ['0', '1']` | No |
| `sitio_cero_topbar_item_type` | `enum ['info', 'cta', 'link']` | No |
| `sitio_cero_topbar_item_url` | `url` | No |
| `sitio_cero_topbar_fields_present` | `enum ['1']` | No |

### sitio_cero_save_participacion_ciudadana_meta

Tipo: `participacion_c`. Nonce: `sitio_cero_participacion_ciudadana_meta_nonce`, acción `sitio_cero_save_participacion_ciudadana_meta`.

| Entrada | Tipo y valores permitidos | Obligatoria |
|---|---|---|
| `sitio_cero_participacion_ciudadana_meta_nonce` | `text` | No |
| `sitio_cero_pc_audiencias_body` | `html` | No |
| `sitio_cero_pc_audiencias_kicker` | `text` | No |
| `sitio_cero_pc_audiencias_link_label` | `list<text>` | No |
| `sitio_cero_pc_audiencias_link_target` | `list<enum ['', '_self', '_blank']>` | No |
| `sitio_cero_pc_audiencias_link_url` | `list<url>` | No |
| `sitio_cero_pc_audiencias_title` | `text` | No |
| `sitio_cero_pc_hero_action_icon` | `list<enum ['', 'folder', 'document', 'form', 'screen', 'globe', 'link']>` | No |
| `sitio_cero_pc_hero_action_label` | `list<text>` | No |
| `sitio_cero_pc_hero_action_target` | `list<enum ['', '_self', '_blank']>` | No |
| `sitio_cero_pc_hero_action_url` | `list<url>` | No |
| `sitio_cero_pc_hero_eyebrow` | `text` | No |
| `sitio_cero_pc_hero_lead` | `textarea` | No |
| `sitio_cero_pc_hero_title` | `text` | No |
| `sitio_cero_pc_kit_item_label` | `list<text>` | No |
| `sitio_cero_pc_kit_item_target` | `list<enum ['', '_self', '_blank']>` | No |
| `sitio_cero_pc_kit_item_url` | `list<url>` | No |
| `sitio_cero_pc_kit_kicker` | `text` | No |
| `sitio_cero_pc_kit_title` | `text` | No |
| `sitio_cero_pc_online_item_label` | `list<text>` | No |
| `sitio_cero_pc_online_item_target` | `list<enum ['', '_self', '_blank']>` | No |
| `sitio_cero_pc_online_item_url` | `list<url>` | No |
| `sitio_cero_pc_online_kicker` | `text` | No |
| `sitio_cero_pc_online_title` | `text` | No |
| `sitio_cero_pc_recursos_item_anchor` | `list<slug>` | No |
| `sitio_cero_pc_recursos_item_content` | `list<html>` | No |
| `sitio_cero_pc_recursos_item_title` | `list<text>` | No |
| `sitio_cero_pc_recursos_kicker` | `text` | No |
| `sitio_cero_pc_recursos_title` | `text` | No |
| `sitio_cero_pc_subnav_label` | `list<text>` | No |
| `sitio_cero_pc_subnav_url` | `list<url>` | No |
| `sitio_cero_pc_recursos_items_present` | `enum ['1']` | No |
| `sitio_cero_pc_hero_actions_present` | `enum ['1']` | No |
| `sitio_cero_pc_subnav_items_present` | `enum ['1']` | No |
| `sitio_cero_pc_audiencias_links_present` | `enum ['1']` | No |
| `sitio_cero_pc_kit_items_present` | `enum ['1']` | No |
| `sitio_cero_pc_online_items_present` | `enum ['1']` | No |

### sitio_cero_save_municipalidad_bio_meta

Tipo: `municipalidad`. Nonce: `sitio_cero_municipalidad_bio_meta_nonce`, acción `sitio_cero_save_municipalidad_bio_meta`.

| Entrada | Tipo y valores permitidos | Obligatoria |
|---|---|---|
| `sitio_cero_municipalidad_bio_enabled` | `flag ['0', '1']` | No |
| `sitio_cero_municipalidad_bio_meta_nonce` | `text` | No |
| `sitio_cero_municipalidad_bio_text` | `post_html` | No |
| `sitio_cero_municipalidad_bio_title` | `text` | No |
| `sitio_cero_municipalidad_concejo_enabled` | `flag ['0', '1']` | No |
| `sitio_cero_municipalidad_concejo_member_email` | `list<email>` | No |
| `sitio_cero_municipalidad_concejo_member_facebook` | `list<text>` | No |
| `sitio_cero_municipalidad_concejo_member_image` | `list<url>` | No |
| `sitio_cero_municipalidad_concejo_member_instagram` | `list<text>` | No |
| `sitio_cero_municipalidad_concejo_member_name` | `list<text>` | No |
| `sitio_cero_municipalidad_concejo_member_whatsapp` | `list<text>` | No |
| `sitio_cero_municipalidad_concejo_member_x` | `list<text>` | No |
| `sitio_cero_municipalidad_signer_name` | `text` | No |
| `sitio_cero_municipalidad_signer_role` | `text` | No |
| `sitio_cero_municipalidad_concejo_members_present` | `enum ['1']` | No |
| `sitio_cero_bio_fields_present` | `enum ['1']` | No |
| `sitio_cero_concejo_fields_present` | `enum ['1']` | No |

### sitio_cero_save_canal_ciudadano_meta

Tipo: `canal_ciudadano`. Nonce: `sitio_cero_canal_ciudadano_meta_nonce`, acción `sitio_cero_save_canal_ciudadano_meta`.

| Entrada | Tipo y valores permitidos | Obligatoria |
|---|---|---|
| `sitio_cero_canal_button_label` | `text` | No |
| `sitio_cero_canal_button_url` | `url` | No |
| `sitio_cero_canal_ciudadano_meta_nonce` | `text` | No |
| `sitio_cero_canal_visible` | `flag ['0', '1']` | No |
| `sitio_cero_canal_fields_present` | `enum ['1']` | No |

### sitio_cero_save_evento_municipal_meta

Tipo: `evento_municipal`. Nonce: `sitio_cero_evento_municipal_meta_nonce`, acción `sitio_cero_save_evento_municipal_meta`.

| Entrada | Tipo y valores permitidos | Obligatoria |
|---|---|---|
| `sitio_cero_evento_fecha` | `date` | No |
| `sitio_cero_evento_hora` | `time` | No |
| `sitio_cero_evento_lugar` | `text` | No |
| `sitio_cero_evento_mapa_url` | `url` | No |
| `sitio_cero_evento_municipal_meta_nonce` | `text` | No |

### sitio_cero_save_directory_meta

Tipo: `direccion_municipal`. Nonce: `sitio_cero_directory_nonce`, acción `sitio_cero_save_directory_meta`.

Admite también la página histórica del directorio mediante el control específico del modelo.

| Entrada | Tipo y valores permitidos | Obligatoria |
|---|---|---|
| `sitio_cero_directory_topic` | `integer` | No |
| `sitio_cero_directory_name` | `text` | No |
| `sitio_cero_directory_acronyms` | `text` | No |
| `sitio_cero_directory_icon` | `text` | No |
| `sitio_cero_directory_icon_attachment` | `integer` | No |
| `sitio_cero_directory_keywords` | `textarea` | No |

### sitio_cero_save_direccion_municipal_meta

Tipo: `direccion_municipal`. Nonce: `sitio_cero_direccion_municipal_meta_nonce`, acción `sitio_cero_save_direccion_municipal_meta`.

| Entrada | Tipo y valores permitidos | Obligatoria |
|---|---|---|
| `sitio_cero_direccion_custom_css` | `css` | No |
| `sitio_cero_direccion_custom_html` | `html` | No |
| `sitio_cero_direccion_direccion` | `text` | No |
| `sitio_cero_direccion_director` | `text` | No |
| `sitio_cero_direccion_director_label` | `text` | No |
| `sitio_cero_direccion_email` | `email` | No |
| `sitio_cero_direccion_mapa_url` | `url` | No |
| `sitio_cero_direccion_municipal_meta_nonce` | `text` | No |
| `sitio_cero_direccion_profesion` | `text` | No |
| `sitio_cero_direccion_recursos_titulo` | `text` | No |
| `sitio_cero_direccion_resource_block_html` | `list<html>` | No |
| `sitio_cero_direccion_resource_block_links` | `list<links>` | No |
| `sitio_cero_direccion_resource_block_title` | `list<text>` | No |
| `sitio_cero_direccion_resource_block_type` | `list<enum ['documentos', 'archivos']>` | No |
| `sitio_cero_direccion_section_accordion_content` | `list<list<html>>` | No |
| `sitio_cero_direccion_section_accordion_title` | `list<list<text>>` | No |
| `sitio_cero_direccion_section_anchor` | `list<slug>` | No |
| `sitio_cero_direccion_section_button_label` | `list<list<text>>` | No |
| `sitio_cero_direccion_section_button_target` | `list<list<enum ['', '_self', '_blank']>>` | No |
| `sitio_cero_direccion_section_button_url` | `list<list<url>>` | No |
| `sitio_cero_direccion_section_buttons_style` | `list<enum ['', 'pill', 'card', 'card-dark']>` | No |
| `sitio_cero_direccion_section_content` | `list<html>` | No |
| `sitio_cero_direccion_section_kicker` | `list<text>` | No |
| `sitio_cero_direccion_section_style` | `list<enum ['', 'paper', 'soft', 'dark']>` | No |
| `sitio_cero_direccion_section_subtab_content` | `list<list<html>>` | No |
| `sitio_cero_direccion_section_subtab_title` | `list<list<text>>` | No |
| `sitio_cero_direccion_section_title` | `list<text>` | No |
| `sitio_cero_direccion_telefonos` | `list<text>` | No |
| `sitio_cero_direccion_telefonos_present` | `enum ['1']` | No |
| `sitio_cero_direccion_sections_present` | `enum ['1']` | No |
| `sitio_cero_direccion_resource_blocks_present` | `enum ['1']` | No |

### sitio_cero_save_noticia_gallery_meta

Tipo: `noticia`. Nonce: `sitio_cero_noticia_gallery_nonce`, acción `sitio_cero_save_noticia_gallery_meta`.

| Entrada | Tipo y valores permitidos | Obligatoria |
|---|---|---|
| `sitio_cero_noticia_gallery_ids` | `gallery_input` | No |
| `sitio_cero_noticia_gallery_nonce` | `text` | No |

### sitio_cero_save_aviso_meta

Tipo: `aviso`. Nonce: `sitio_cero_aviso_meta_nonce`, acción `sitio_cero_save_aviso_meta`.

| Entrada | Tipo y valores permitidos | Obligatoria |
|---|---|---|
| `sitio_cero_aviso_archivos` | `links` | No |
| `sitio_cero_aviso_documentos` | `links` | No |
| `sitio_cero_aviso_image_url` | `url` | No |
| `sitio_cero_aviso_meta_nonce` | `text` | No |
| `sitio_cero_aviso_parrafos` | `post_html` | No |

### sitio_cero_save_aviso_grilla_meta

Tipo: `aviso_grilla`. Nonce: `sitio_cero_aviso_grilla_meta_nonce`, acción `sitio_cero_save_aviso_grilla_meta`.

| Entrada | Tipo y valores permitidos | Obligatoria |
|---|---|---|
| `sitio_cero_aviso_grilla_hover_image_url` | `url` | No |
| `sitio_cero_aviso_grilla_image_url` | `url` | No |
| `sitio_cero_aviso_grilla_meta_nonce` | `text` | No |
| `sitio_cero_aviso_grilla_target_url` | `url` | No |

### sitio_cero_save_menu_item_icon_field

Tipo: `nav_menu_item`. Nonce: `update-nav-menu-nonce`, acción `update-nav_menu`.

| Entrada | Tipo y valores permitidos | Obligatoria |
|---|---|---|
| `menu-item-sitio-cero-icon-custom` | `map<text>` | No |
| `menu-item-sitio-cero-icon-google` | `map<text>` | No |
| `update-nav-menu-nonce` | `text` | No |

### sitio_cero_save_menu_item_submenu_field

Tipo: `nav_menu_item`. Nonce: `update-nav-menu-nonce`, acción `update-nav_menu`.

| Entrada | Tipo y valores permitidos | Obligatoria |
|---|---|---|
| `menu-item-sitio-cero-parent-action` | `map<text ['auto', 'submenu']>` | No |

### sitio_cero_save_concurso_publico_meta

Tipo: `concurso_publico`. Nonce: `sitio_cero_concurso_publico_meta_nonce`, acción `sitio_cero_save_concurso_publico_meta`.

| Entrada | Tipo y valores permitidos | Obligatoria |
|---|---|---|
| `sitio_cero_concurso_documentos` | `list<objeto {id: attachment_document, label: text}>` | No |
| `sitio_cero_concurso_estado` | `enum ['activo', 'inactivo']` | No |
| `sitio_cero_concurso_publico_meta_nonce` | `text` | No |
| `sitio_cero_concurso_documentos_present` | `enum ['1']` | No |

### sitio_cero_save_lamina_meta

Tipo: `lamina_hero`. Nonce: `sitio_cero_lamina_meta_nonce`, acción `sitio_cero_save_lamina_meta`.

| Entrada | Tipo y valores permitidos | Obligatoria |
|---|---|---|
| `sitio_cero_hero_cta_text` | `text` | No |
| `sitio_cero_hero_cta_url` | `url` | No |
| `sitio_cero_lamina_meta_nonce` | `text` | No |

### sitio_cero_save_seo_meta

Tipo: `*seo`. Nonce: `sitio_cero_seo_meta_nonce`, acción `sitio_cero_save_seo_meta`.

| Entrada | Tipo y valores permitidos | Obligatoria |
|---|---|---|
| `sitio_cero_seo_description` | `textarea` | No |
| `sitio_cero_seo_meta_nonce` | `text` | No |
| `sitio_cero_seo_title` | `text` | No |

### sitio_cero_save_plan_regulador_meta

Tipo: `plan_regulador`. Nonce: `sitio_cero_plan_regulador_meta_nonce`, acción `sitio_cero_save_plan_regulador_meta`.

| Entrada | Tipo y valores permitidos | Obligatoria |
|---|---|---|
| `sitio_cero_plan_regulador_bajada` | `text` | No |
| `sitio_cero_plan_regulador_cta_texto` | `text` | No |
| `sitio_cero_plan_regulador_cta_url` | `url` | No |
| `sitio_cero_plan_regulador_custom_css` | `css` | No |
| `sitio_cero_plan_regulador_custom_html` | `html` | No |
| `sitio_cero_plan_regulador_document_date` | `list<list<text>>` | No |
| `sitio_cero_plan_regulador_document_featured` | `list<list<flag ['', '0', '1']>>` | No |
| `sitio_cero_plan_regulador_document_label` | `list<list<text>>` | No |
| `sitio_cero_plan_regulador_document_title` | `list<list<text>>` | No |
| `sitio_cero_plan_regulador_document_type` | `list<list<enum ['', 'decreto', 'memoria', 'plano', 'diario-oficial', 'informe', 'resolucion', 'otro']>>` | No |
| `sitio_cero_plan_regulador_document_url` | `list<list<url>>` | No |
| `sitio_cero_plan_regulador_group_category` | `list<enum ['', 'prcc', 'sector-ribera-norte', 'enmienda', 'modificacion', 'plano-detalle', 'otro']>` | No |
| `sitio_cero_plan_regulador_group_description` | `list<textarea>` | No |
| `sitio_cero_plan_regulador_group_manual_order` | `list<integer>` | No |
| `sitio_cero_plan_regulador_group_title` | `list<text>` | No |
| `sitio_cero_plan_regulador_group_visual_column` | `list<enum ['left', 'right']>` | No |
| `sitio_cero_plan_regulador_group_year` | `list<text>` | No |
| `sitio_cero_plan_regulador_meta_nonce` | `text` | No |
| `sitio_cero_plan_regulador_section_content` | `list<html>` | No |
| `sitio_cero_plan_regulador_section_title` | `list<text>` | No |
| `sitio_cero_plan_regulador_subtitulo` | `text` | No |
| `sitio_cero_plan_regulador_sections_present` | `enum ['1']` | No |
| `sitio_cero_plan_regulador_document_groups_present` | `enum ['1']` | No |

### sitio_cero_save_agenda_canal_meta

Tipo: `agenda_canal`. Nonce: `sitio_cero_agenda_canal_meta_nonce`, acción `sitio_cero_save_agenda_canal_meta`.

| Entrada | Tipo y valores permitidos | Obligatoria |
|---|---|---|
| `sitio_cero_agenda_canal_active` | `flag ['0', '1']` | No |
| `sitio_cero_agenda_canal_block_description` | `textarea` | No |
| `sitio_cero_agenda_canal_block_title` | `text` | No |
| `sitio_cero_agenda_canal_channels` | `list<objeto {icon: text, title: text, description: textarea, url: url, target: enum ['_self', '_blank'], visible: boolean, order: integer}>` | No |
| `sitio_cero_agenda_canal_cta_label` | `text` | No |
| `sitio_cero_agenda_canal_cta_target` | `enum ['', '_self', '_blank']` | No |
| `sitio_cero_agenda_canal_cta_url` | `url` | No |
| `sitio_cero_agenda_canal_meta_nonce` | `text` | No |
| `sitio_cero_agenda_canal_channels_present` | `enum ['1']` | No |
| `sitio_cero_agenda_fields_present` | `enum ['1']` | No |

## Metadatos registrados

La exposición REST de las entradas siguientes permanece desactivada según el manifiesto.

| Meta key | Tipos de contenido | Contrato | Salida | Revisiones | Capacidad adicional |
|---|---|---|---|---|---|
| `sitio_cero_topbar_item_icon` | topbar_item | `text` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_topbar_item_subtitle` | topbar_item | `text` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_topbar_item_target_blank` | topbar_item | `flag ['0', '1']` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_topbar_item_type` | topbar_item | `enum ['info', 'cta', 'link']` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_topbar_item_url` | topbar_item | `url` | url | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_pc_audiencias_body` | participacion_c | `html` | html | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_pc_audiencias_kicker` | participacion_c | `text` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_pc_audiencias_links` | participacion_c | `list<objeto {label: text, url: url, target: enum ['', '_self', '_blank'], icon?: enum ['', 'folder', 'document', 'form', 'screen', 'globe', 'link']}>` | structured | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_pc_audiencias_title` | participacion_c | `text` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_pc_hero_actions` | participacion_c | `list<objeto {label: text, url: url, target: enum ['', '_self', '_blank']}>` | structured | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_pc_hero_eyebrow` | participacion_c | `text` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_pc_hero_lead` | participacion_c | `textarea` | textarea | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_pc_hero_title` | participacion_c | `text` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_pc_kit_items` | participacion_c | `list<objeto {label: text, url: url, target: enum ['', '_self', '_blank']}>` | structured | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_pc_kit_kicker` | participacion_c | `text` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_pc_kit_title` | participacion_c | `text` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_pc_online_items` | participacion_c | `list<objeto {label: text, url: url, target: enum ['', '_self', '_blank']}>` | structured | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_pc_online_kicker` | participacion_c | `text` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_pc_online_title` | participacion_c | `text` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_pc_recursos_items` | participacion_c | `list<objeto {title: text, anchor: slug, content: html}>` | structured | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_pc_recursos_kicker` | participacion_c | `text` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_pc_recursos_title` | participacion_c | `text` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_pc_subnav_items` | participacion_c | `list<objeto {label: text, url: url}>` | structured | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_municipalidad_bio_enabled` | municipalidad | `flag ['0', '1']` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_municipalidad_bio_text` | municipalidad | `post_html` | html | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_municipalidad_bio_title` | municipalidad | `text` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_municipalidad_concejo_enabled` | municipalidad | `flag ['0', '1']` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_municipalidad_concejo_members` | municipalidad | `list<objeto {name: text, email: email, image_url: url, facebook: url, instagram: url, x: url, whatsapp: url}>` | structured | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_municipalidad_signer_name` | municipalidad | `text` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_municipalidad_signer_role` | municipalidad | `text` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_canal_button_label` | canal_ciudadano | `text` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_canal_button_url` | canal_ciudadano | `url` | url | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_canal_visible` | canal_ciudadano | `flag ['0', '1']` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_evento_fecha` | evento_municipal | `date` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_evento_hora` | evento_municipal | `time` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_evento_lugar` | evento_municipal | `text` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_evento_mapa_url` | evento_municipal | `url` | url | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_direccion_archivos` | direccion_municipal | `links` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_direccion_archivos_html` | direccion_municipal | `html` | html | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_direccion_archivos_titulo` | direccion_municipal | `text` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_direccion_custom_css` | direccion_municipal | `css` | textarea | Sí | manage_options |
| `sitio_cero_direccion_custom_html` | direccion_municipal | `html` | html | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_direccion_direccion` | direccion_municipal | `text` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_direccion_director` | direccion_municipal | `text` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_direccion_director_label` | direccion_municipal | `text` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_direccion_documentos` | direccion_municipal | `links` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_direccion_documentos_html` | direccion_municipal | `html` | html | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_direccion_documentos_titulo` | direccion_municipal | `text` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_direccion_email` | direccion_municipal | `email` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_direccion_mapa_url` | direccion_municipal | `url` | url | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_direccion_profesion` | direccion_municipal | `text` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_direccion_recursos_titulo` | direccion_municipal | `text` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_direccion_resource_blocks` | direccion_municipal | `list<objeto {title: text, type: enum ['documentos', 'archivos'], html: html, links: links}>` | structured | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_direccion_sections` | direccion_municipal | `list<objeto {title: text, anchor: slug, kicker: text, content: html, style: enum ['', 'paper', 'soft', 'dark'], buttons_style: enum ['', 'pill', 'card', 'card-dark'], buttons: list<objeto {label: text, url: url, target: enum ['', '_self', '_blank']}>, accordions: list<objeto {title: text, content: html}>, subtabs: list<objeto {title: text, content: html}>}>` | structured | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_direccion_telefonos` | direccion_municipal | `list<text>` | structured | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_directory_name` | direccion_municipal, page | `text` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_directory_acronyms` | direccion_municipal, page | `text` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_directory_icon` | direccion_municipal, page | `text` | internal | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_directory_keywords` | direccion_municipal, page | `textarea` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_noticia_gallery_ids` | noticia | `gallery` | text | Sí | upload_files |
| `sitio_cero_aviso_archivos` | aviso | `links` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_aviso_documentos` | aviso | `links` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_aviso_image_url` | aviso | `url` | url | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_aviso_parrafos` | aviso | `post_html` | html | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_aviso_grilla_hover_image_url` | aviso_grilla | `url` | url | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_aviso_grilla_image_url` | aviso_grilla | `url` | url | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_aviso_grilla_target_url` | aviso_grilla | `url` | url | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_concurso_documentos` | concurso_publico | `list<objeto {id: attachment_document, label: text}>` | structured | Sí | upload_files |
| `sitio_cero_concurso_estado` | concurso_publico | `enum ['activo', 'inactivo']` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_hero_cta_text` | lamina_hero | `text` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_hero_cta_url` | lamina_hero | `url` | url | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_seo_description` | *seo | `textarea` | textarea | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_seo_title` | *seo | `text` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_plan_regulador_bajada` | plan_regulador | `text` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_plan_regulador_cta_texto` | plan_regulador | `text` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_plan_regulador_cta_url` | plan_regulador | `url` | url | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_plan_regulador_custom_css` | plan_regulador | `css` | textarea | Sí | manage_options |
| `sitio_cero_plan_regulador_custom_html` | plan_regulador | `html` | html | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_plan_regulador_document_groups` | plan_regulador | `list<objeto {title: text, year: text, category: enum ['', 'prcc', 'sector-ribera-norte', 'enmienda', 'modificacion', 'plano-detalle', 'otro'], description: textarea, visual_column: enum ['left', 'right'], manual_order: integer, documents: list<objeto {title: text, url: url, type: enum ['', 'decreto', 'memoria', 'plano', 'diario-oficial', 'informe', 'resolucion', 'otro'], date: text, label: text, featured: flag ['', '1']}>}>` | structured | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_plan_regulador_sections` | plan_regulador | `list<objeto {title: text, content: html}>` | structured | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_plan_regulador_subtitulo` | plan_regulador | `text` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_agenda_canal_active` | agenda_canal | `flag ['0', '1']` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_agenda_canal_block_description` | agenda_canal | `textarea` | textarea | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_agenda_canal_block_title` | agenda_canal | `text` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_agenda_canal_channels` | agenda_canal | `list<objeto {icon: text, title: text, description: textarea, url: url, target: enum ['_self', '_blank'], visible: boolean, order: integer}>` | structured | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_agenda_canal_cta_label` | agenda_canal | `text` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_agenda_canal_cta_target` | agenda_canal | `enum ['', '_self', '_blank']` | text | Sí | Ninguna; requiere editar el objeto |
| `sitio_cero_agenda_canal_cta_url` | agenda_canal | `url` | url | Sí | Ninguna; requiere editar el objeto |
| `_sitio_cero_menu_icon` | nav_menu_item | `menu_icon` | attribute/text | No | edit_theme_options |
| `_sitio_cero_demo_agenda_canal` | agenda_canal | `flag ['', '1']` | internal | No | manage_options |
| `_sitio_cero_demo_aviso` | aviso | `flag ['', '1']` | internal | No | manage_options |
| `_sitio_cero_demo_aviso_grilla` | aviso_grilla | `flag ['', '1']` | internal | No | manage_options |
| `_sitio_cero_demo_canal_ciudadano` | canal_ciudadano | `flag ['', '1']` | internal | No | manage_options |
| `_sitio_cero_demo_direccion` | direccion_municipal | `flag ['', '1']` | internal | No | manage_options |
| `_sitio_cero_demo_evento_municipal` | evento_municipal | `flag ['', '1']` | internal | No | manage_options |
| `_sitio_cero_demo_municipalidad` | municipalidad | `flag ['', '1']` | internal | No | manage_options |
| `_sitio_cero_demo_noticia` | noticia | `flag ['', '1']` | internal | No | manage_options |
| `_sitio_cero_footer_columna_default` | footer_columna | `flag ['', '1']` | internal | No | manage_options |

`*seo` corresponde a los tipos devueltos por `sitio_cero_get_seo_supported_post_types()`.

## Sanitización y contextos de salida

- `text`, `enum` y `flag`: texto mediante `sanitize_text_field`; enumeraciones y flags se contrastan con su lista. En inputs se usa `esc_attr`; como texto visible, `esc_html`.
- `textarea`: `sanitize_textarea_field`; salida de edición mediante `esc_textarea` y salida visible como texto escapado.
- `url`: `esc_url_raw` al guardar y `esc_url` al generar enlaces o recursos. No se descargan URLs proporcionadas por estos campos.
- `email`: validación de forma y `sanitize_email`; texto/atributo escapado según el widget.
- `html`: KSES y política de proveedores; la salida HTML vuelve a pasar por la misma política. `post_html` utiliza el HTML editorial permitido por WordPress. Las áreas de edición usan el escape propio de textarea o `wp_editor`.
- `css`: solo administrador con `manage_options`, reglas bajo `{{selector}}` o declaraciones para el contenedor; propiedades filtradas con `safecss_filter_attr`. Se rechazan URLs, importaciones, escapes, scripts y selectores fuera del contenedor. Las reglas `@media` deben contener reglas igualmente acotadas.
- `gallery_input`: CSV de IDs o colección de IDs; se almacena como CSV para conservar el contrato previo. `gallery` comprueba adjuntos de imagen, existencia del archivo, extensión, MIME real y permiso de lectura/asociación.
- `attachment_document`: adjunto existente con extensión y MIME declarados y reales compatibles, más `upload_files` y permiso de lectura del adjunto.
- `structured`: se conserva la estructura documentada, filtrando cada hoja por su contrato. El consumidor aplica el escape de su contexto.
- `date`/`time`: normalizadores de fecha y hora ya utilizados por el sitio.
- `slug`: `sanitize_title`; identificador usado como atributo escapado.

Los títulos visibles de las plantillas y los menús se tratan como texto. Los iconos SVG generados por mapas estáticos y las estructuras HTML construidas por WordPress no se convierten a texto. `the_content()` mantiene el comportamiento nativo de WordPress y sus permisos; la política de incrustaciones descrita gobierna los campos HTML personalizados.

## Proveedores y permisos

Iframes HTTPS permitidos: rutas de reproducción de `www.youtube.com`, `www.youtube-nocookie.com` y `player.vimeo.com`; mapas incrustados de `www.google.com` y `www.openstreetmap.org`. Se rechazan credenciales en URL, puertos no estándar y hosts similares o subdominios no declarados. Un iframe no autorizado pierde su `src` y `srcdoc`.

Los roles conservan las capacidades nativas de WordPress. Administrador/editor pueden editar contenido ajeno; autor, su contenido; colaborador, sus borradores; suscriptor no edita. Los campos de menú requieren `edit_theme_options`; CSS y marcas internas requieren `manage_options`; asociar medios requiere `upload_files` y permiso de lectura. Las APIs internas de WordPress presuponen llamadas autorizadas: los handlers propios comprueban permisos y nonce antes de escribir.

No se añade exposición pública de metadatos por REST. Las rutas y campos nativos de WordPress mantienen sus controles. El núcleo sigue administrando título, contenido, estado, autor, imagen destacada, términos y metadatos internos como `_edit_lock` y `_thumbnail_id`.
