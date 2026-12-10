"""HTTP role/authorization regression extracted from the stage-3 test driver."""
import json

def run(m, db, wp, request, record, snapshot):
    fixtures = json.loads(m.docker('exec', wp, 'php', '/tmp/stage3-integration.php', 'http-fixtures'))
    (snapshot / 'http-fixtures.private.json').write_text(json.dumps(fixtures, indent=2) + '\n')
    escape_path = fixtures.pop('_escape_path')
    http_matrix = []

    def assert_request(label, response, expected):
        if response['status'] not in expected:
            (snapshot / 'failed-request.private.html').write_text(response['body'])
            raise RuntimeError(label + ': HTTP ' + str(response['status']))
        http_matrix.append({'test': label, 'status': response['status'], 'passed': True})

    before_denied = m.database_state(db)
    escaped_title = request(escape_path)
    assert_request('escaped_dynamic_title', escaped_title, [200])
    if '<img src="invalid" onerror=' in escaped_title['body'] or '&lt;img' not in escaped_title['body']:
        raise RuntimeError('A stored dynamic title was not escaped as text.')
    for role, fixture in fixtures.items():
        for action, ids, nonce in [('sitio_cero_sort_topbar_items', fixture['topbar'], fixture['topbar_nonce']), ('sitio_cero_sort_lamina_items', fixture['laminas'], fixture['lamina_nonce'])]:
            for payload in [dict(action=action, nonce='invalid', **{'order[0]': ids[0]}), dict(action=action, **{'nonce[bad]': 'array', 'order[0]': ids[0]}), dict(action=action, nonce=nonce, order='incorrect scalar'), dict(action=action, nonce=nonce, **{'order[0][bad]': 'nested'})]:
                response = request('/wp-admin/admin-ajax.php', 'POST', payload, fixture['cookie'])
                assert_request('denied_ajax:' + role + ':' + action, response, [400, 403])
        response = request('/wp-admin/admin.php?action=sitio_cero_clone_lamina&post=' + str(fixture['laminas'][0]) + '&_wpnonce=invalid', cookie=fixture['cookie'])
        assert_request('denied_clone_nonce:' + role, response, [403])
        response = request('/wp-admin/admin.php?action=sitio_cero_clone_lamina&post[bad]=array', cookie=fixture['cookie'])
        assert_request('denied_clone_shape:' + role, response, [400])
    after_denied = m.database_state(db)
    content_tables = ['wp_posts', 'wp_postmeta', 'wp_terms', 'wp_term_taxonomy', 'wp_term_relationships', 'wp_termmeta']
    if any(before_denied['checksums'][table] != after_denied['checksums'][table] for table in content_tables):
        raise RuntimeError('Denied HTTP operations modified institutional content.')
    for role, fixture in fixtures.items():
        allowed = 'subscriber' != role
        for action, ids, nonce in [('sitio_cero_sort_topbar_items', fixture['topbar'], fixture['topbar_nonce']), ('sitio_cero_sort_lamina_items', fixture['laminas'], fixture['lamina_nonce'])]:
            response = request('/wp-admin/admin-ajax.php', 'POST', {'action': action, 'nonce': nonce, 'order[0]': ids[1], 'order[1]': ids[0]}, fixture['cookie'])
            assert_request('authorized_ajax:' + role + ':' + action, response, [200] if allowed else [403])
            if allowed:
                result = json.loads(response['body'])
                if not result.get('success') or result.get('data', {}).get('updated') != 2:
                    raise RuntimeError('An authorized order did not update both items.')
                rows = m.sql(db, 'SELECT ID,menu_order FROM wp_posts WHERE ID IN (' + ','.join(str(int(i)) for i in ids) + ') ORDER BY menu_order;').splitlines()
                if rows != [str(ids[1]) + '\t0', str(ids[0]) + '\t1']:
                    raise RuntimeError('The saved item order is incorrect.')
        original_content = m.sql(db, 'SELECT post_content FROM wp_posts WHERE ID=' + str(int(fixture['laminas'][0])) + ';')
        original_meta = m.sql(db, "SELECT meta_value FROM wp_postmeta WHERE meta_key='sitio_cero_hero_cta_text' AND post_id=" + str(int(fixture['laminas'][0])) + ';')
        response = request('/wp-admin/admin.php?action=sitio_cero_clone_lamina&post=' + str(fixture['laminas'][0]) + '&_wpnonce=' + fixture['clone_nonce'], cookie=fixture['cookie'])
        assert_request('authorized_clone:' + role, response, [302] if allowed else [403])
        if allowed:
            cloned = int(m.sql(db, "SELECT ID FROM wp_posts WHERE post_type='lamina_hero' AND post_author=" + str(int(fixture['user_id'])) + ' ORDER BY ID DESC LIMIT 1;').strip())
            if cloned in fixture['laminas'] or m.sql(db, 'SELECT post_content FROM wp_posts WHERE ID=' + str(cloned) + ';') != original_content or m.sql(db, "SELECT meta_value FROM wp_postmeta WHERE meta_key='sitio_cero_hero_cta_text' AND post_id=" + str(cloned) + ';') != original_meta:
                raise RuntimeError('Cloning changed source content or escaped metadata.')
        rest_path = '/wp-json/wp/v2/noticia/' + str(fixture['noticia']) + '?_wpnonce=' + fixture['rest_nonce']
        response = request(rest_path, 'POST', {'title': 'Actualización REST de prueba'}, fixture['cookie'])
        assert_request('authorized_core_rest:' + role, response, [200] if allowed else [403])
        if allowed:
            data = json.loads(response['body'])
            if any(key.startswith(('sitio_cero_', '_sitio_cero_')) for key in data.get('meta', {})):
                raise RuntimeError('Private custom metadata was exposed through REST.')
        before_private_meta = m.sql(db, 'SELECT meta_key,meta_value FROM wp_postmeta WHERE post_id=' + str(int(fixture['noticia'])) + ' ORDER BY meta_id;')
        response = request(rest_path, 'POST', {'meta[sitio_cero_seo_title]': 'unintended REST write'}, fixture['cookie'])
        assert_request('private_metadata_rest:' + role, response, [200, 400, 403])
        if before_private_meta != m.sql(db, 'SELECT meta_key,meta_value FROM wp_postmeta WHERE post_id=' + str(int(fixture['noticia'])) + ' ORDER BY meta_id;'):
            raise RuntimeError('REST modified metadata that was declared private.')
    assert_request('anonymous_ajax', request('/wp-admin/admin-ajax.php', 'POST', {'action': 'sitio_cero_sort_topbar_items'}), [400])
    record('http_role_matrix', http_matrix)
    print('HTTP: ' + str(len(http_matrix)) + ' role/authorization checks passed.', flush=True)
    return http_matrix
