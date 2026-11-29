<?php
/**
 * Gerenciador do Site (CPT) - Painel Central de Edição de Textos e Imagens
 *
 * Permite que o administrador edite todos os textos e imagens da Página Inicial,
 * Categorias, Cabeçalho e Rodapé diretamente pelo painel do WordPress.
 *
 * @package Com_Maquinas
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * 1. Registra o Custom Post Type 'gerenciador_site'
 */
function cm_register_site_manager_cpt() {
    $labels = array(
        'name'               => __('Gerenciador do Site', 'com-maquinas'),
        'singular_name'      => __('Seção do Site', 'com-maquinas'),
        'menu_name'          => __('Gerenciador do Site', 'com-maquinas'),
        'name_admin_bar'     => __('Gerenciador do Site', 'com-maquinas'),
        'add_new'            => __('Nova Configuração', 'com-maquinas'),
        'add_new_item'       => __('Adicionar Configuração do Site', 'com-maquinas'),
        'new_item'           => __('Nova Configuração', 'com-maquinas'),
        'edit_item'          => __('Editar Textos e Imagens do Site', 'com-maquinas'),
        'view_item'          => __('Ver Configuração', 'com-maquinas'),
        'all_items'          => __('Gerenciador do Site (CPT)', 'com-maquinas'),
        'search_items'       => __('Buscar Seções', 'com-maquinas'),
        'not_found'          => __('Nenhuma configuração encontrada.', 'com-maquinas'),
    );

    $args = array(
        'labels'             => $labels,
        'public'             => false,
        'publicly_queryable' => false,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => false,
        'rewrite'            => false,
        'capability_type'    => 'post',
        'has_archive'        => false,
        'hierarchical'       => false,
        'menu_position'      => 4,
        'menu_icon'          => 'dashicons-admin-customizer',
        'supports'           => array('title'),
        'show_in_rest'       => false,
    );

    register_post_type('gerenciador_site', $args);
}
add_action('init', 'cm_register_site_manager_cpt');

/**
 * 2. Helper Global: Recupera o conteúdo editado pelo Gerenciador do Site
 * Busca no CPT 'gerenciador_site' ou na tabela de options, com fallback seguro para o valor padrão.
 */
function cm_get_site_content($section, $key, $default = '') {
    static $cached_site_content = null;

    if ($cached_site_content === null) {
        $cached_site_content = array();

        // 1. Tenta carregar do CPT 'gerenciador_site'
        $posts = get_posts(array(
            'post_type'      => 'gerenciador_site',
            'post_status'    => 'publish',
            'posts_per_page' => 1,
            'orderby'        => 'date',
            'order'          => 'DESC',
        ));

        if (!empty($posts)) {
            $post_id = $posts[0]->ID;
            $meta = get_post_meta($post_id);
            foreach ($meta as $m_key => $m_val) {
                if (strpos($m_key, '_cm_site_') === 0) {
                    $clean_key = substr($m_key, 9); // remove '_cm_site_'
                    $cached_site_content[$clean_key] = maybe_unserialize($m_val[0]);
                }
            }
        }

        // 2. Mescla com wp_options caso tenha sido salvo pelo menu de opções
        $options = get_option('com_maquinas_site_manager_data', array());
        if (!empty($options) && is_array($options)) {
            $cached_site_content = array_merge($options, $cached_site_content);
        }
    }

    $media_keys = array('bg_banner', 'img_fachada', 'img_placa', 'video_url', 'profile_avatar');
    $is_media_key = in_array($key, $media_keys, true);
    $found_val = null;

    $lookup_key = $section . '_' . $key;
    if (isset($cached_site_content[$lookup_key]) && $cached_site_content[$lookup_key] !== '') {
        $found_val = $cached_site_content[$lookup_key];
    } elseif (isset($cached_site_content[$key]) && $cached_site_content[$key] !== '') {
        $found_val = $cached_site_content[$key];
    } elseif (function_exists('cm_get_config')) {
        $legacy = cm_get_config($key, '');
        if ($legacy !== '') {
            $found_val = $legacy;
        }
    }

    if ($found_val !== null) {
        return $is_media_key ? cm_resolve_site_media_url($found_val, $default) : $found_val;
    }

    return $is_media_key ? cm_resolve_site_media_url($default, $default) : $default;
}

/**
 * Helper: Resolve URLs de mídia salvas no Gerenciador do Site (corrige caminhos legados, relativos, de outro tema e mixed content http->https)
 */
function cm_resolve_site_media_url($url, $fallback = '') {
    $url = trim((string) $url);
    if ($url === '') {
        return $fallback;
    }

    $theme_uri = get_template_directory_uri();
    $theme_dir = get_template_directory();

    // Repara caminhos antigos/quebrados que existiam no default v1.4.2
    $legacy_map = array(
        'WhatsApp-Image-2019-06-12-at-11.12-640x360.jpg' => $theme_uri . '/assets/images/WhatsApp-Image-2019-06-12-at-11.12-640x360_39cdf6db.jpg',
        'WhatsApp-Image-2019-06-12-at-11.12-225x267.jpg' => $theme_uri . '/assets/images/WhatsApp-Image-2019-06-12-at-11.12-225x267_3b5f9d2d.jpg',
        '/assets/videos/DJI_0118.mp4'                     => $theme_uri . '/assets/DJI_0118.mp4',
        'assets/videos/DJI_0118.mp4'                      => $theme_uri . '/assets/DJI_0118.mp4',
    );
    foreach ($legacy_map as $needle => $replacement) {
        if (stripos($url, $needle) !== false) {
            return $replacement;
        }
    }

    // Se vier URL absoluta apontando para /wp-content/themes/<qualquer-pasta>/assets/..., valida se o arquivo existe no tema atual
    if (preg_match('#/wp-content/themes/[^/]+/(assets/[^\?\#]+)#i', $url, $m)) {
        $rel_asset = ltrim($m[1], '/');
        if (file_exists($theme_dir . '/' . $rel_asset)) {
            $url_path = parse_url($url, PHP_URL_PATH);
            $abs_theme_path = ABSPATH . ltrim((string) $url_path, '/');
            if (!$url_path || !file_exists($abs_theme_path)) {
                return $theme_uri . '/' . $rel_asset;
            }
        }
    }

    // Se for caminho relativo ao tema (ex: assets/...) ou raiz (/assets/...)
    if (strpos($url, 'assets/') === 0 || strpos($url, '/assets/') === 0) {
        $rel = ltrim($url, '/');
        if (file_exists($theme_dir . '/' . $rel)) {
            return $theme_uri . '/' . $rel;
        }
    }

    if (strpos($url, '/') === 0 && strpos($url, '//') !== 0) {
        return home_url($url);
    }

    // Evita mixed-content http:// quando o site roda em HTTPS no mesmo domínio
    if (is_ssl() && stripos($url, 'http://') === 0) {
        $site_host = parse_url(home_url('/'), PHP_URL_HOST);
        $url_host  = parse_url($url, PHP_URL_HOST);
        if ($site_host && $url_host && strcasecmp($site_host, $url_host) === 0) {
            $url = 'https://' . substr($url, 7);
        }
    }

    return $url;
}

/**
 * Helper: Sanitiza URLs de mídia mantendo caminhos relativos válidos (/assets/..., /wp-content/...)
 */
function cm_sanitize_site_media_url($raw) {
    $val = trim((string) wp_unslash($raw));
    if ($val === '') {
        return '';
    }
    if (strpos($val, '/') === 0 && strpos($val, '//') !== 0) {
        return '/' . ltrim(sanitize_text_field($val), '/');
    }
    return esc_url_raw($val);
}

/**
 * Helper: Converte URLs de YouTube/Vimeo em URL de iframe embed (retorna '' para arquivos MP4 diretos)
 */
function cm_get_video_embed_url($url) {
    $url = trim((string) $url);
    if ($url === '') {
        return '';
    }
    if (preg_match('~(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{6,})~i', $url, $m)) {
        return 'https://www.youtube.com/embed/' . $m[1] . '?rel=0';
    }
    if (preg_match('~vimeo\.com/(?:video/)?(\d+)~i', $url, $m)) {
        return 'https://player.vimeo.com/video/' . $m[1];
    }
    return '';
}

/**
 * Alias Helper Global: Recupera metadados salvos no CPT 'gerenciador_site' por chave direta
 */
function cm_get_site_meta($key, $default = '') {
    $parts = explode('_', $key, 2);
    if (count($parts) === 2) {
        return cm_get_site_content($parts[0], $parts[1], $default);
    }
    return cm_get_site_content('site', $key, $default);
}

/**
 * Helper Global: Recupera lista de marcas parceiras para o Carrossel
 */
function cm_get_partner_brands() {
    $theme_uri = get_template_directory_uri();
    $defaults = array(
        array('id' => 'xgma', 'name' => 'XGMA', 'logoUrl' => $theme_uri . '/assets/images/brands/xgma.png'),
        array('id' => 'xcmg', 'name' => 'XCMG', 'logoUrl' => $theme_uri . '/assets/images/brands/xcmg.png'),
        array('id' => 'sinomach', 'name' => 'SINOMACH', 'logoUrl' => $theme_uri . '/assets/images/brands/sinomach.png'),
        array('id' => 'sem', 'name' => 'SEM (Caterpillar)', 'logoUrl' => $theme_uri . '/assets/images/brands/sem.png'),
        array('id' => 'un-forklift', 'name' => 'U.N. Forklift', 'logoUrl' => $theme_uri . '/assets/images/brands/un-forklift.png'),
        array('id' => 'toyota', 'name' => 'Toyota Empilhadeiras', 'logoUrl' => $theme_uri . '/assets/images/brands/toyota.png'),
        array('id' => 'maximal', 'name' => 'Maximal', 'logoUrl' => $theme_uri . '/assets/images/brands/maximal.png'),
        array('id' => 'huahe', 'name' => 'Huahe', 'logoUrl' => $theme_uri . '/assets/images/brands/huahe.png'),
        array('id' => 'hangcha', 'name' => 'Hangcha', 'logoUrl' => $theme_uri . '/assets/images/brands/hangcha.jpg'),
        array('id' => 'degong', 'name' => 'Degong', 'logoUrl' => $theme_uri . '/assets/images/brands/degong.jpg'),
        array('id' => 'sdlg', 'name' => 'SDLG', 'logoUrl' => $theme_uri . '/assets/images/brands/sdlg.png'),
    );

    $posts = get_posts(array(
        'post_type'      => 'gerenciador_site',
        'post_status'    => 'publish',
        'posts_per_page' => 1,
        'orderby'        => 'date',
        'order'          => 'DESC',
    ));

    $result_brands = $defaults;
    if (!empty($posts)) {
        $saved = get_post_meta($posts[0]->ID, '_cm_site_partner_brands_json', true);
        if (!empty($saved)) {
            $decoded = json_decode($saved, true);
            if (is_array($decoded) && !empty($decoded)) {
                $result_brands = $decoded;
            }
        }
    } else {
        $opt = get_option('cm_site_partner_brands_data', '');
        if (!empty($opt)) {
            $decoded = json_decode($opt, true);
            if (is_array($decoded) && !empty($decoded)) {
                $result_brands = $decoded;
            }
        }
    }

    foreach ($result_brands as $idx => $b) {
        if (!empty($b['logoUrl'])) {
            $result_brands[$idx]['logoUrl'] = cm_resolve_site_media_url($b['logoUrl'], $b['logoUrl']);
        }
    }

    return $result_brands;
}

/**
 * Helper Global: Recupera configurações e postagens do Feed Próprio do Instagram (@commaqmt).
 * Suporta postagens gerenciáveis no CPT + sincronização opcional gratuita via Instagram Graph API.
 */
function cm_get_instagram_feed_data() {
    $theme_uri = get_template_directory_uri();

    $default_posts = array(
        array(
            'id'         => 'ig-1',
            'imageUrl'   => $theme_uri . '/assets/images/carregadeira_1.jpg',
            'caption'    => 'Pá carregadeira pronta entrega no pátio da COMMAQ em Cuiabá/MT. Locação, venda, peças e manutenção especializada para sua operação não parar!',
            'postUrl'    => 'https://instagram.com/commaqmt/',
            'dateLabel'  => 'Cuiabá · MT',
            'mediaType'  => 'carousel',
            'likesCount' => 148,
        ),
        array(
            'id'         => 'ig-2',
            'imageUrl'   => $theme_uri . '/assets/images/empilhadeira_1.jpg',
            'caption'    => 'Empilhadeiras Diesel e GLP com torre triplex disponíveis para locação mensal e venda imediata. Frota revisada e pronta para trabalhar.',
            'postUrl'    => 'https://instagram.com/commaqmt/',
            'dateLabel'  => 'Locação & Venda',
            'mediaType'  => 'image',
            'likesCount' => 132,
        ),
        array(
            'id'         => 'ig-3',
            'imageUrl'   => $theme_uri . '/assets/images/hero-banner-maquinas.jpg',
            'caption'    => 'Máquina parada na obra ou fazenda? Nossa equipe técnica identifica a peça correta pela plaqueta e despacha no mesmo dia via aéreo ou rodoviário!',
            'postUrl'    => 'https://instagram.com/commaqmt/',
            'dateLabel'  => 'Despacho Expresso',
            'mediaType'  => 'video',
            'likesCount' => 194,
        ),
        array(
            'id'         => 'ig-4',
            'imageUrl'   => $theme_uri . '/assets/images/carregadeira_2.jpg',
            'caption'    => 'Peças e manutenção preventiva e corretiva em pás carregadeiras importadas XCMG, XGMA, SDLG, SEM e Sinomach com equipe especializada.',
            'postUrl'    => 'https://instagram.com/commaqmt/',
            'dateLabel'  => 'Linha Amarela',
            'mediaType'  => 'image',
            'likesCount' => 117,
        ),
        array(
            'id'         => 'ig-5',
            'imageUrl'   => $theme_uri . '/assets/images/empilhadeira_2.jpg',
            'caption'    => 'Componentes de motor, transmissão, freios, filtros e sistema hidráulico para empilhadeiras Hangcha, Maximal, Huahe, U.N. e Toyota.',
            'postUrl'    => 'https://instagram.com/commaqmt/',
            'dateLabel'  => 'Estoque Próprio',
            'mediaType'  => 'carousel',
            'likesCount' => 98,
        ),
        array(
            'id'         => 'ig-6',
            'imageUrl'   => $theme_uri . '/assets/images/WhatsApp-Image-2019-06-12-at-11.12-640x360_39cdf6db.jpg',
            'caption'    => 'Nossa sede no Distrito Industrial de Cuiabá - Mato Grosso. Mais de 20 anos construindo parcerias sólidas com empresas e produtores rurais.',
            'postUrl'    => 'https://instagram.com/commaqmt/',
            'dateLabel'  => 'Matriz Cuiabá',
            'mediaType'  => 'image',
            'likesCount' => 164,
        ),
        array(
            'id'         => 'ig-7',
            'imageUrl'   => $theme_uri . '/assets/images/carregadeira_3.jpg',
            'caption'    => 'Caçambas, lâminas, dentes, pinos, buchas temperadas e comandos hidráulicos em estoque para carregamento imediato.',
            'postUrl'    => 'https://instagram.com/commaqmt/',
            'dateLabel'  => 'Pronta Entrega',
            'mediaType'  => 'image',
            'likesCount' => 109,
        ),
        array(
            'id'         => 'ig-8',
            'imageUrl'   => $theme_uri . '/assets/images/empilhadeira_4.jpg',
            'caption'    => 'Precisando de atendimento rápido? Fale com nossos consultores pelo telefone (65) 3626-1010 ou solicite cotação direta no WhatsApp.',
            'postUrl'    => 'https://instagram.com/commaqmt/',
            'dateLabel'  => 'Mesa Técnica',
            'mediaType'  => 'image',
            'likesCount' => 125,
        ),
    );

    $enabled_raw      = cm_get_site_content('instagram', 'enabled', '1');
    $username         = ltrim(trim((string) cm_get_site_content('instagram', 'username', 'commaqmt')), '@');
    if ($username === '') {
        $username = 'commaqmt';
    }
    $profile_name     = cm_get_site_content('instagram', 'profile_name', 'COMMAQ · Máquinas & Peças');
    $profile_bio      = cm_get_site_content('instagram', 'profile_bio', 'Locação, venda e peças para empilhadeiras e pás carregadeiras importadas · Cuiabá/MT · Envio para todo o Brasil');
    $profile_avatar   = cm_get_site_content('instagram', 'profile_avatar', $theme_uri . '/assets/images/WhatsApp-Image-2019-06-12-at-11.12-225x267_3b5f9d2d.jpg');
    $profile_url      = cm_get_site_content('instagram', 'profile_url', 'https://instagram.com/' . $username . '/');
    $section_tag      = cm_get_site_content('instagram', 'section_tag', 'Siga no Instagram');
    $section_title    = cm_get_site_content('instagram', 'section_title', 'Acompanhe Nosso Dia a Dia e Bastidores');
    $section_subtitle = cm_get_site_content('instagram', 'section_subtitle', 'Novidades em peças pesadas, chegadas de carretas, testes técnicos e despacho aéreo em tempo real.');
    $access_token     = trim((string) cm_get_site_content('instagram', 'access_token', ''));

    $manual_posts = $default_posts;
    $posts_query = get_posts(array(
        'post_type'      => 'gerenciador_site',
        'post_status'    => 'publish',
        'posts_per_page' => 1,
        'orderby'        => 'date',
        'order'          => 'DESC',
    ));

    if (!empty($posts_query)) {
        $saved_json = get_post_meta($posts_query[0]->ID, '_cm_site_instagram_posts_json', true);
        if (!empty($saved_json)) {
            $decoded = json_decode($saved_json, true);
            if (is_array($decoded) && !empty($decoded)) {
                $manual_posts = $decoded;
            }
        }
    } else {
        $opt_json = get_option('cm_site_instagram_posts_data', '');
        if (!empty($opt_json)) {
            $decoded = json_decode($opt_json, true);
            if (is_array($decoded) && !empty($decoded)) {
                $manual_posts = $decoded;
            }
        }
    }

    $posts = $manual_posts;
    $source_mode = 'manual';

    // Se houver Token Oficial da Instagram Graph API configurado, busca automaticamente com cache local de 12h
    if ($access_token !== '') {
        $transient_key = 'cm_ig_graph_' . md5($access_token);
        $cached_api = get_transient($transient_key);
        if (is_array($cached_api) && !empty($cached_api)) {
            $posts = $cached_api;
            $source_mode = 'api';
        } else {
            $api_url = 'https://graph.instagram.com/me/media?fields=id,caption,media_type,media_url,thumbnail_url,permalink,timestamp&limit=8&access_token=' . rawurlencode($access_token);
            $response = wp_remote_get($api_url, array('timeout' => 6));
            if (!is_wp_error($response) && wp_remote_retrieve_response_code($response) === 200) {
                $body = json_decode(wp_remote_retrieve_body($response), true);
                if (!empty($body['data']) && is_array($body['data'])) {
                    $api_posts = array();
                    foreach ($body['data'] as $item) {
                        $m_type = isset($item['media_type']) ? strtoupper($item['media_type']) : 'IMAGE';
                        $img = '';
                        if ($m_type === 'VIDEO') {
                            $img = !empty($item['thumbnail_url']) ? $item['thumbnail_url'] : (!empty($item['media_url']) ? $item['media_url'] : '');
                        } else {
                            $img = !empty($item['media_url']) ? $item['media_url'] : '';
                        }
                        if ($img === '') {
                            continue;
                        }
                        $date_lbl = '';
                        if (!empty($item['timestamp'])) {
                            $ts = strtotime($item['timestamp']);
                            if ($ts) {
                                $date_lbl = date_i18n('d/m/Y', $ts);
                            }
                        }
                        $api_posts[] = array(
                            'id'         => isset($item['id']) ? sanitize_text_field($item['id']) : uniqid('ig_'),
                            'imageUrl'   => esc_url_raw($img),
                            'caption'    => isset($item['caption']) ? sanitize_textarea_field($item['caption']) : 'Publicação @' . $username,
                            'postUrl'    => isset($item['permalink']) ? esc_url_raw($item['permalink']) : $profile_url,
                            'dateLabel'  => $date_lbl ?: '@' . $username,
                            'mediaType'  => $m_type === 'VIDEO' ? 'video' : ($m_type === 'CAROUSEL_ALBUM' ? 'carousel' : 'image'),
                            'likesCount' => 0,
                        );
                    }
                    if (!empty($api_posts)) {
                        set_transient($transient_key, $api_posts, 12 * HOUR_IN_SECONDS);
                        $posts = $api_posts;
                        $source_mode = 'api';
                    }
                }
            }
        }
    }

    return array(
        'enabled'          => ($enabled_raw !== '0'),
        'username'         => $username,
        'profile_name'     => $profile_name,
        'profile_bio'      => $profile_bio,
        'profile_avatar'   => $profile_avatar,
        'profile_url'      => $profile_url,
        'section_tag'      => $section_tag,
        'section_title'    => $section_title,
        'section_subtitle' => $section_subtitle,
        'access_token'     => $access_token,
        'source_mode'      => $source_mode,
        'manual_posts'     => $manual_posts,
        'posts'            => array_slice($posts, 0, 8),
    );
}

/**
 * 3. Meta Boxes para o CPT 'gerenciador_site'
 */
function cm_add_site_manager_metaboxes() {
    add_meta_box(
        'cm_site_manager_main_box',
        __('Painel Completo: Gerenciador de Todos os Textos e Imagens do Site', 'com-maquinas'),
        'cm_render_site_manager_metabox',
        'gerenciador_site',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'cm_add_site_manager_metaboxes');

add_action('admin_enqueue_scripts', function($hook) {
    global $post;
    if (($hook === 'post.php' || $hook === 'post-new.php') && $post && $post->post_type === 'gerenciador_site') {
        wp_enqueue_media();
    }
});

function cm_render_site_manager_metabox($post) {
    wp_nonce_field('cm_site_manager_save', 'cm_site_manager_nonce');

    // Recupera dados com fallbacks (resolvendo eventuais URLs quebradas ou antigas)
    $theme_uri        = get_template_directory_uri();
    $default_hero_bg  = $theme_uri . '/assets/images/hero-banner-maquinas.jpg';
    $default_fac      = $theme_uri . '/assets/images/WhatsApp-Image-2019-06-12-at-11.12-640x360_39cdf6db.jpg';
    $default_placa    = $theme_uri . '/assets/images/WhatsApp-Image-2019-06-12-at-11.12-225x267_3b5f9d2d.jpg';
    $default_video    = $theme_uri . '/assets/DJI_0118.mp4';

    $hero_bg_banner   = cm_resolve_site_media_url(get_post_meta($post->ID, '_cm_site_hero_bg_banner', true), $default_hero_bg);
    $hero_top_badge   = get_post_meta($post->ID, '_cm_site_hero_top_badge', true) ?: 'COMMAQ · MÁQUINAS CHINESAS & PEÇAS DE REPOSIÇÃO';
    $hero_tool_badge  = get_post_meta($post->ID, '_cm_site_hero_tool_badge', true) ?: 'Locação · Peças · Manutenção Especializada';
    $hero_title_main  = get_post_meta($post->ID, '_cm_site_hero_title_main', true) ?: 'Máquinas Chinesas &';
    $hero_title_hl    = get_post_meta($post->ID, '_cm_site_hero_title_hl', true) ?: 'Peças de Reposição';
    $hero_description = get_post_meta($post->ID, '_cm_site_hero_description', true) ?: 'A Centro Oeste Máquinas trabalha com peças e componentes para máquinas chinesas, com soluções para pá carregadeiras, empilhadeiras nacionais e importadas. Qualidade, disponibilidade e suporte para sua máquina não parar.';
    $hero_btn_catalog = get_post_meta($post->ID, '_cm_site_hero_btn_catalog', true) ?: 'Navegar no Catálogo';
    $hero_btn_wa      = get_post_meta($post->ID, '_cm_site_hero_btn_wa', true) ?: 'Cotar no WhatsApp (65) 3626-1010';
    $hero_btn_pdf     = get_post_meta($post->ID, '_cm_site_hero_btn_pdf', true) ?: 'Baixar Catálogo PDF';

    // Quem Somos
    $about_title      = get_post_meta($post->ID, '_cm_site_about_title', true) ?: 'COMMAQ: Soluções Confiáveis para o Mercado de Linha Amarela';
    $about_p1         = get_post_meta($post->ID, '_cm_site_about_p1', true) ?: 'A COMMAQ nasceu com o propósito de atender a demanda crítica de peças de reposição para máquinas pesadas, tratores e equipamentos de grande porte. Sabemos que na construção civil, mineração e agronegócio, cada dia de máquina inoperante representa custos severos.';
    $about_p2         = get_post_meta($post->ID, '_cm_site_about_p2', true) ?: 'Por isso, mantemos um dos maiores e mais completos estoques do Centro-Oeste brasileiro, com canais de distribuição aérea e terrestre capacitados a atender obras, fazendas e frotistas em qualquer região do Brasil com prazos recordes e suporte técnico humanizado.';
    $about_badge_num  = get_post_meta($post->ID, '_cm_site_about_badge_num', true) ?: '+20 Anos';
    $about_badge_txt  = get_post_meta($post->ID, '_cm_site_about_badge_txt', true) ?: 'No Mercado de Peças Pesadas';
    $about_matriz_txt = get_post_meta($post->ID, '_cm_site_about_matriz_txt', true) ?: 'Rua S, N° 269, Qd 14, Lt 50 · Distribuidora Centro Oeste Peças e Máquinas';
    $about_img_fac    = cm_resolve_site_media_url(get_post_meta($post->ID, '_cm_site_about_img_fachada', true), $default_fac);
    $about_img_placa  = cm_resolve_site_media_url(get_post_meta($post->ID, '_cm_site_about_img_placa', true), $default_placa);
    $about_video_url  = cm_resolve_site_media_url(get_post_meta($post->ID, '_cm_site_about_video_url', true), $default_video);

    // Contato & Localização Google Maps (#contato)
    $contact_tag           = get_post_meta($post->ID, '_cm_site_contact_tag', true) ?: 'Canais de Atendimento';
    $contact_title         = get_post_meta($post->ID, '_cm_site_contact_title', true) ?: 'Fale com a Mesa Técnica da COMMAQ';
    $contact_desc          = get_post_meta($post->ID, '_cm_site_contact_desc', true) ?: 'Nossos consultores estão a postos para esclarecer dúvidas técnicas, verificar compatibilidade e emitir propostas comerciais.';
    $contact_form_title    = get_post_meta($post->ID, '_cm_site_contact_form_title', true) ?: 'Envie Sua Mensagem ou Solicitação';
    $contact_form_subtitle = get_post_meta($post->ID, '_cm_site_contact_form_subtitle', true) ?: 'Preencha os campos abaixo e nosso consultor entrará em contato prontamente:';
    $contact_phone         = get_post_meta($post->ID, '_cm_site_contact_phone', true) ?: '(65) 3626-1010';
    $contact_whatsapp      = get_post_meta($post->ID, '_cm_site_contact_whatsapp', true) ?: '(65) 3626-1010';
    $contact_email         = get_post_meta($post->ID, '_cm_site_contact_email', true) ?: 'vendas@commaquinas.com.br';
    $contact_hours         = get_post_meta($post->ID, '_cm_site_contact_hours', true) ?: 'Seg-Sex das 7:30 às 11:30 e das 13:00 às 17:30h';
    $contact_address       = get_post_meta($post->ID, '_cm_site_contact_address', true) ?: 'Rua S, Nº 269, Complemento Quadra 14, Lotes 50 - Distrito Industrial';
    $contact_city_state    = get_post_meta($post->ID, '_cm_site_contact_city_state', true) ?: 'Cuiabá - Mato Grosso • CEP 78098-350';
    $contact_maps_query    = get_post_meta($post->ID, '_cm_site_contact_maps_query', true) ?: 'Rua S, 269, Distrito Industrial, Cuiaba - MT';
    $contact_maps_embed    = get_post_meta($post->ID, '_cm_site_contact_maps_embed_url', true) ?: '';

    // Header
    $header_horario   = get_post_meta($post->ID, '_cm_site_header_horario', true) ?: 'Seg-Sex das 7:30 às 11:30 e das 13:00 às 17:30h';
    $header_telefone  = get_post_meta($post->ID, '_cm_site_header_telefone', true) ?: '(65) 3626-1010';
    $header_local     = get_post_meta($post->ID, '_cm_site_header_localizacao', true) ?: 'Rua S, Nº 269, Distrito Industrial - Cuiabá/MT';
    $header_alerta    = get_post_meta($post->ID, '_cm_site_header_alerta', true) ?: 'MÁQUINA PARADA? DESPACHAMOS PEÇAS HOJE MESMO PARA TODO O BRASIL VIA AÉREO E RODOVIÁRIO';
    $header_whatsapp  = get_post_meta($post->ID, '_cm_site_header_whatsapp', true) ?: '556536261010';

    // Marcas Parceiras (Carrossel)
    $brands_list      = cm_get_partner_brands();
    $brands_title     = get_post_meta($post->ID, '_cm_site_brands_title', true) ?: 'Marcas Parceiras & Linhas Atendidas';
    $brands_subtitle  = get_post_meta($post->ID, '_cm_site_brands_subtitle', true) ?: 'Peças genuínas e conjuntos de reposição para as principais fabricantes de pás carregadeiras, empilhadeiras e maquinário pesado do mercado.';
    $brands_tag       = get_post_meta($post->ID, '_cm_site_brands_tag', true) ?: '';

    // Nossos Serviços (Locação, Peças & Manutenção)
    $services_tag      = get_post_meta($post->ID, '_cm_site_services_tag', true) ?: 'NOSSOS SERVIÇOS';
    $services_title    = get_post_meta($post->ID, '_cm_site_services_title', true) ?: 'Locação, Peças & Manutenção Especializada';
    $services_subtitle = get_post_meta($post->ID, '_cm_site_services_subtitle', true) ?: 'Trabalhamos com Locação e venda de empilhadeiras, peças e manutenção em empilhadeiras e pá carregadeiras importadas.';
    $services_banner   = get_post_meta($post->ID, '_cm_site_services_banner', true) ?: 'Trabalhamos com Locação e venda de empilhadeiras, peças e manutenção em empilhadeiras e pá carregadeiras importadas.';
    $services_s1_tag   = get_post_meta($post->ID, '_cm_site_services_s1_tag', true) ?: 'Movimentação & Logística';
    $services_s1_title = get_post_meta($post->ID, '_cm_site_services_s1_title', true) ?: 'Locação e venda de Empilhadeiras';
    $services_s1_desc  = get_post_meta($post->ID, '_cm_site_services_s1_desc', true) ?: 'Locação flexível (mensal e contratos customizados) e venda de empilhadeiras novas e revisadas (Diesel e GLP) com torre triplex. Frotas de pronta-entrega para armazéns, logística, agroindústria e centros de distribuição.';
    $services_s2_tag   = get_post_meta($post->ID, '_cm_site_services_s2_tag', true) ?: 'Assistência Técnica & Oficina';
    $services_s2_title = get_post_meta($post->ID, '_cm_site_services_s2_title', true) ?: 'Peças e manutenção em empilhadeiras e pá carregadeiras importadas';
    $services_s2_desc  = get_post_meta($post->ID, '_cm_site_services_s2_desc', true) ?: 'Equipe técnica e mecânica especializada em máquinas importadas (XCMG, XGMA, SEM, SDLG, Hangcha, Huahe, Degong, Maximal, Toyota, U.N.). Manutenção preventiva e corretiva, diagnóstico ágil e socorro emergencial.';
    $services_s3_tag   = get_post_meta($post->ID, '_cm_site_services_s3_tag', true) ?: 'Linha Amarela & Força Pesada';
    $services_s3_title = get_post_meta($post->ID, '_cm_site_services_s3_title', true) ?: 'PEÇAS E MANUTENÇÃO Pá Carregadeiras';
    $services_s3_desc  = get_post_meta($post->ID, '_cm_site_services_s3_desc', true) ?: 'Estoque imediato de peças de reposição e suporte técnico para pás carregadeiras importadas. Material rodante, caçambas, pinos, buchas, comandos hidráulicos, bombas e kits completos de motor.';

    // Footer & Pagamentos
    $footer_about     = get_post_meta($post->ID, '_cm_site_footer_about', true) ?: 'Distribuidora e comércio de peças de reposição para escavadeiras, pás carregadeiras, retroescavadeiras, motoniveladoras e tratores de esteira. Agilidade de despacho para não deixar sua máquina parar.';
    $footer_address   = get_post_meta($post->ID, '_cm_site_footer_address', true) ?: 'Rua S, Nº 269, Complemento Quadra 14, lotes 50 - Cuiabá, Mato Grosso';
    $footer_hours     = get_post_meta($post->ID, '_cm_site_footer_hours', true) ?: 'Seg-Sex das 7:30 às 11:30 e das 13:00 às 17:30h';
    $footer_phone     = get_post_meta($post->ID, '_cm_site_footer_phone', true) ?: '(65) 3626-1010';
    $footer_whatsapp  = get_post_meta($post->ID, '_cm_site_footer_whatsapp', true) ?: '(65) 3626-1010';
    $footer_email     = get_post_meta($post->ID, '_cm_site_footer_email', true) ?: 'vendas@commaquinas.com.br';
    $footer_razao     = get_post_meta($post->ID, '_cm_site_footer_razao', true) ?: 'Centro Oeste Comércio de Máquinas de Movimentação';
    $footer_cnpj      = get_post_meta($post->ID, '_cm_site_footer_cnpj', true) ?: '15.381.425/0001-83';
    $footer_razao_cnpj = get_post_meta($post->ID, '_cm_site_footer_razao_cnpj', true) ?: 'Centro Oeste Comércio de Máquinas de Movimentação - CNPJ: 15.381.425/0001-83';
    $footer_copyright  = get_post_meta($post->ID, '_cm_site_footer_copyright', true) ?: '© ' . date('Y') . ' COMMAQ - Todos os direitos reservados.';
    $footer_pix_note  = get_post_meta($post->ID, '_cm_site_footer_pix_note', true) ?: 'Chave CNPJ instantânea';
    $footer_boleto    = get_post_meta($post->ID, '_cm_site_footer_boleto', true) ?: 'A prazo para PJ e Frotistas';
    $footer_cartao    = get_post_meta($post->ID, '_cm_site_footer_cartao', true) ?: 'Em até 12x sem burocracia';
    $footer_ted       = get_post_meta($post->ID, '_cm_site_footer_ted', true) ?: 'Banco do Brasil & Bradesco';
    $footer_finame    = get_post_meta($post->ID, '_cm_site_footer_finame', true) ?: 'Financiamento de Máquinas';

    // LGPD
    $lgpd_enabled_raw = get_post_meta($post->ID, '_cm_site_lgpd_enabled', true);
    $lgpd_enabled     = ($lgpd_enabled_raw === '') ? '1' : $lgpd_enabled_raw;
    $lgpd_message     = get_post_meta($post->ID, '_cm_site_lgpd_message', true) ?: 'Utilizamos cookies e armazenamento local para melhorar sua experiência de navegação, salvar sua cesta de cotações e garantir a segurança de seus dados conforme a Lei Geral de Proteção de Dados (LGPD - Lei nº 13.709/2018). Ao continuar navegando, você concorda com nossos Termos de Uso e Política de Privacidade.';
    $lgpd_btn_text    = get_post_meta($post->ID, '_cm_site_lgpd_btn_text', true) ?: 'Aceitar';
    $lgpd_link_text   = get_post_meta($post->ID, '_cm_site_lgpd_link_text', true) ?: 'Termos de Uso e Proteção de Dados';

    // Feed Instagram Próprio (@commaqmt)
    $ig_data          = cm_get_instagram_feed_data();
    $ig_enabled_raw   = get_post_meta($post->ID, '_cm_site_instagram_enabled', true);
    $ig_enabled       = ($ig_enabled_raw === '') ? '1' : $ig_enabled_raw;
    $ig_username      = get_post_meta($post->ID, '_cm_site_instagram_username', true) ?: 'commaqmt';
    $ig_profile_name  = get_post_meta($post->ID, '_cm_site_instagram_profile_name', true) ?: 'COMMAQ · Máquinas & Peças';
    $ig_profile_bio   = get_post_meta($post->ID, '_cm_site_instagram_profile_bio', true) ?: 'Locação, venda e peças para empilhadeiras e pás carregadeiras importadas · Cuiabá/MT · Envio para todo o Brasil';
    $ig_profile_avatar= get_post_meta($post->ID, '_cm_site_instagram_profile_avatar', true) ?: (get_template_directory_uri() . '/assets/images/WhatsApp-Image-2019-06-12-at-11.12-225x267_3b5f9d2d.jpg');
    $ig_profile_url   = get_post_meta($post->ID, '_cm_site_instagram_profile_url', true) ?: 'https://instagram.com/commaqmt/';
    $ig_section_tag   = get_post_meta($post->ID, '_cm_site_instagram_section_tag', true) ?: 'Siga no Instagram';
    $ig_section_title = get_post_meta($post->ID, '_cm_site_instagram_section_title', true) ?: 'Acompanhe Nosso Dia a Dia e Bastidores';
    $ig_section_sub   = get_post_meta($post->ID, '_cm_site_instagram_section_subtitle', true) ?: 'Novidades em peças pesadas, chegadas de carretas, testes técnicos e despacho aéreo em tempo real.';
    $ig_access_token  = get_post_meta($post->ID, '_cm_site_instagram_access_token', true) ?: '';
    $ig_posts_list    = !empty($ig_data['manual_posts']) ? $ig_data['manual_posts'] : array();
    ?>
    <style>
        .cm-cpt-tabs { display: flex; gap: 8px; border-bottom: 2px solid #cbd5e1; margin-bottom: 20px; padding-bottom: 2px; }
        .cm-cpt-tab-btn { background: #f1f5f9; border: 1px solid #cbd5e1; border-bottom: none; padding: 10px 18px; font-weight: 700; font-size: 13px; cursor: pointer; border-radius: 6px 6px 0 0; color: #475569; }
        .cm-cpt-tab-btn.active { background: #0f172a; color: #fff; border-color: #0f172a; }
        .cm-cpt-tab-content { display: none; }
        .cm-cpt-tab-content.active { display: block; }
        .cm-cpt-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; margin-bottom: 16px; }
        .cm-cpt-card-title { font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 12px; display: flex; align-items: center; gap: 8px; border-bottom: 1px solid #f1f5f9; padding-bottom: 8px; }
        .cm-cpt-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 12px; }
        .cm-cpt-field { margin-bottom: 12px; }
        .cm-cpt-field label { display: block; font-weight: 600; font-size: 12px; margin-bottom: 4px; color: #1e293b; }
        .cm-cpt-field input[type="text"], .cm-cpt-field textarea { width: 100%; padding: 8px 10px; border-radius: 6px; border: 1px solid #cbd5e1; font-size: 13px; box-sizing: border-box; }
        .cm-cpt-field input:focus, .cm-cpt-field textarea:focus { border-color: #f59e0b; outline: none; }
        .cm-cpt-desc { font-size: 11px; color: #64748b; margin-top: 3px; }
    </style>

    <div class="cm-cpt-wrapper">
        <div class="cm-cpt-tabs" style="flex-wrap: wrap;">
            <button type="button" class="cm-cpt-tab-btn active" onclick="cmSwitchTab('tab-home')">🏠 Página Inicial (Home)</button>
            <button type="button" class="cm-cpt-tab-btn" onclick="cmSwitchTab('tab-brands')">🤝 Marcas Parceiras (Carrossel)</button>
            <button type="button" class="cm-cpt-tab-btn" onclick="cmSwitchTab('tab-services')">🔧 Nossos Serviços (Locação &amp; Manutenção)</button>
            <button type="button" class="cm-cpt-tab-btn" onclick="cmSwitchTab('tab-instagram')">📸 Feed Instagram (@commaqmt)</button>
            <button type="button" class="cm-cpt-tab-btn" onclick="cmSwitchTab('tab-categories')">📦 Categorias &amp; Departamentos</button>
            <button type="button" class="cm-cpt-tab-btn" onclick="cmSwitchTab('tab-header')">🎯 Header (Cabeçalho)</button>
            <button type="button" class="cm-cpt-tab-btn" onclick="cmSwitchTab('tab-footer')">💳 Rodapé &amp; Pagamentos</button>
        </div>

        <!-- TAB 1: PÁGINA INICIAL -->
        <div id="tab-home" class="cm-cpt-tab-content active">
            <!-- Hero Banner -->
            <div class="cm-cpt-card">
                <div class="cm-cpt-card-title">
                    <span class="dashicons dashicons-format-image" style="color: #d97706;"></span>
                    <span>1. Primeira Seção: Hero & Banner de Fundo (Foto de Maquinário Pesado)</span>
                </div>

                <div class="cm-cpt-field">
                    <label for="cm_site_hero_bg_banner"><strong>URL da Imagem de Fundo do Hero (Banner Background):</strong></label>
                    <div style="display: flex; gap: 8px; align-items: center;">
                        <input type="text" id="cm_site_hero_bg_banner" name="cm_site_hero_bg_banner" value="<?php echo esc_attr($hero_bg_banner); ?>" placeholder="https://... ou escolha na Biblioteca de Mídia" style="flex: 1;" />
                        <button type="button" class="button" onclick="cmPickMediaForInput('cm_site_hero_bg_banner')">Escolher Imagem</button>
                    </div>
                    <p class="cm-cpt-desc">Esta foto aparece em destaque no fundo da primeira seção com efeito cinematográfico.</p>
                </div>

                <div class="cm-cpt-grid">
                    <div class="cm-cpt-field">
                        <label for="cm_site_hero_top_badge">Tag / Selo do Topo:</label>
                        <input type="text" id="cm_site_hero_top_badge" name="cm_site_hero_top_badge" value="<?php echo esc_attr($hero_top_badge); ?>" />
                    </div>
                    <div class="cm-cpt-field">
                        <label for="cm_site_hero_tool_badge">Selo Lateral:</label>
                        <input type="text" id="cm_site_hero_tool_badge" name="cm_site_hero_tool_badge" value="<?php echo esc_attr($hero_tool_badge); ?>" />
                    </div>
                </div>

                <div class="cm-cpt-grid">
                    <div class="cm-cpt-field">
                        <label for="cm_site_hero_title_main">Título Principal (Linha 1):</label>
                        <input type="text" id="cm_site_hero_title_main" name="cm_site_hero_title_main" value="<?php echo esc_attr($hero_title_main); ?>" />
                    </div>
                    <div class="cm-cpt-field">
                        <label for="cm_site_hero_title_hl">Destaque em Dourado (Linha 2):</label>
                        <input type="text" id="cm_site_hero_title_hl" name="cm_site_hero_title_hl" value="<?php echo esc_attr($hero_title_hl); ?>" />
                    </div>
                </div>

                <div class="cm-cpt-field">
                    <label for="cm_site_hero_description">Texto Descritivo do Hero:</label>
                    <textarea id="cm_site_hero_description" name="cm_site_hero_description" rows="3"><?php echo esc_textarea($hero_description); ?></textarea>
                </div>

                <div class="cm-cpt-grid">
                    <div class="cm-cpt-field">
                        <label for="cm_site_hero_btn_catalog">Texto Botão Catálogo:</label>
                        <input type="text" id="cm_site_hero_btn_catalog" name="cm_site_hero_btn_catalog" value="<?php echo esc_attr($hero_btn_catalog); ?>" />
                    </div>
                    <div class="cm-cpt-field">
                        <label for="cm_site_hero_btn_wa">Texto Botão WhatsApp:</label>
                        <input type="text" id="cm_site_hero_btn_wa" name="cm_site_hero_btn_wa" value="<?php echo esc_attr($hero_btn_wa); ?>" />
                    </div>
                </div>
            </div>

            <!-- Quem Somos -->
            <div class="cm-cpt-card">
                <div class="cm-cpt-card-title">
                    <span class="dashicons dashicons-building" style="color: #d97706;"></span>
                    <span>2. Quem Somos: Fotos da Fachada, Placa, Vídeo e Textos Institucionais</span>
                </div>

                <div class="cm-cpt-grid">
                    <div class="cm-cpt-field">
                        <label for="cm_site_about_img_fachada">Foto da Fachada / Sede em Cuiabá:</label>
                        <div style="display: flex; gap: 8px; align-items: center;">
                            <input type="text" id="cm_site_about_img_fachada" name="cm_site_about_img_fachada" value="<?php echo esc_attr($about_img_fac); ?>" style="flex: 1;" />
                            <button type="button" class="button" onclick="cmPickMediaForInput('cm_site_about_img_fachada')">Escolher Imagem</button>
                        </div>
                    </div>
                    <div class="cm-cpt-field">
                        <label for="cm_site_about_img_placa">Foto da Placa Oficial COMMAQ:</label>
                        <div style="display: flex; gap: 8px; align-items: center;">
                            <input type="text" id="cm_site_about_img_placa" name="cm_site_about_img_placa" value="<?php echo esc_attr($about_img_placa); ?>" style="flex: 1;" />
                            <button type="button" class="button" onclick="cmPickMediaForInput('cm_site_about_img_placa')">Escolher Imagem</button>
                        </div>
                    </div>
                </div>

                <div class="cm-cpt-grid">
                    <div class="cm-cpt-field">
                        <label for="cm_site_about_badge_num">Número de Anos de Mercado (+20 Anos):</label>
                        <input type="text" id="cm_site_about_badge_num" name="cm_site_about_badge_num" value="<?php echo esc_attr($about_badge_num); ?>" />
                    </div>
                    <div class="cm-cpt-field">
                        <label for="cm_site_about_badge_txt">Texto do Selo de Anos:</label>
                        <input type="text" id="cm_site_about_badge_txt" name="cm_site_about_badge_txt" value="<?php echo esc_attr($about_badge_txt); ?>" />
                    </div>
                </div>

                <div class="cm-cpt-field">
                    <label for="cm_site_about_title">Título da Seção Quem Somos:</label>
                    <input type="text" id="cm_site_about_title" name="cm_site_about_title" value="<?php echo esc_attr($about_title); ?>" />
                </div>

                <div class="cm-cpt-grid">
                    <div class="cm-cpt-field">
                        <label for="cm_site_about_p1">Parágrafo 1 da História:</label>
                        <textarea id="cm_site_about_p1" name="cm_site_about_p1" rows="3"><?php echo esc_textarea($about_p1); ?></textarea>
                    </div>
                    <div class="cm-cpt-field">
                        <label for="cm_site_about_p2">Parágrafo 2 da História:</label>
                        <textarea id="cm_site_about_p2" name="cm_site_about_p2" rows="3"><?php echo esc_textarea($about_p2); ?></textarea>
                    </div>
                </div>

                <div class="cm-cpt-grid">
                    <div class="cm-cpt-field">
                        <label for="cm_site_about_video_url">URL do Vídeo Aéreo / Tour Institucional (MP4, YouTube ou Vimeo):</label>
                        <div style="display: flex; gap: 8px; align-items: center;">
                            <input type="text" id="cm_site_about_video_url" name="cm_site_about_video_url" value="<?php echo esc_attr($about_video_url); ?>" style="flex: 1;" />
                            <button type="button" class="button" onclick="cmPickVideoForInput('cm_site_about_video_url')">Escolher Vídeo</button>
                        </div>
                        <p class="cm-cpt-desc">Envie um MP4 pela Biblioteca de Mídia ou cole o link de um vídeo do YouTube/Vimeo.</p>
                    </div>
                    <div class="cm-cpt-field">
                        <label for="cm_site_about_matriz_txt">Endereço da Matriz Exibido sobre a Foto:</label>
                        <input type="text" id="cm_site_about_matriz_txt" name="cm_site_about_matriz_txt" value="<?php echo esc_attr($about_matriz_txt); ?>" />
                    </div>
                </div>
            </div>

            <!-- Contato & Google Maps (#contato) -->
            <div class="cm-cpt-card">
                <div class="cm-cpt-card-title">
                    <span class="dashicons dashicons-location-alt" style="color: #0284c7;"></span>
                    <span>3. Seção Contato, Formulário &amp; Localização Google Maps (#contato)</span>
                </div>

                <div class="cm-cpt-grid">
                    <div class="cm-cpt-field">
                        <label for="cm_site_contact_tag">Selo / Tag Superior:</label>
                        <input type="text" id="cm_site_contact_tag" name="cm_site_contact_tag" value="<?php echo esc_attr($contact_tag); ?>" />
                    </div>
                    <div class="cm-cpt-field">
                        <label for="cm_site_contact_title">Título Principal da Seção:</label>
                        <input type="text" id="cm_site_contact_title" name="cm_site_contact_title" value="<?php echo esc_attr($contact_title); ?>" />
                    </div>
                </div>

                <div class="cm-cpt-field">
                    <label for="cm_site_contact_desc">Descrição da Seção:</label>
                    <textarea id="cm_site_contact_desc" name="cm_site_contact_desc" rows="2"><?php echo esc_textarea($contact_desc); ?></textarea>
                </div>

                <div class="cm-cpt-grid">
                    <div class="cm-cpt-field">
                        <label for="cm_site_contact_form_title">Título do Formulário de Contato:</label>
                        <input type="text" id="cm_site_contact_form_title" name="cm_site_contact_form_title" value="<?php echo esc_attr($contact_form_title); ?>" />
                    </div>
                    <div class="cm-cpt-field">
                        <label for="cm_site_contact_form_subtitle">Subtítulo do Formulário:</label>
                        <input type="text" id="cm_site_contact_form_subtitle" name="cm_site_contact_form_subtitle" value="<?php echo esc_attr($contact_form_subtitle); ?>" />
                    </div>
                </div>

                <div class="cm-cpt-grid">
                    <div class="cm-cpt-field">
                        <label for="cm_site_contact_phone">Telefone Comercial:</label>
                        <input type="text" id="cm_site_contact_phone" name="cm_site_contact_phone" value="<?php echo esc_attr($contact_phone); ?>" />
                    </div>
                    <div class="cm-cpt-field">
                        <label for="cm_site_contact_whatsapp">WhatsApp de Atendimento:</label>
                        <input type="text" id="cm_site_contact_whatsapp" name="cm_site_contact_whatsapp" value="<?php echo esc_attr($contact_whatsapp); ?>" />
                    </div>
                </div>

                <div class="cm-cpt-grid">
                    <div class="cm-cpt-field">
                        <label for="cm_site_contact_email">E-mail de Contato:</label>
                        <input type="text" id="cm_site_contact_email" name="cm_site_contact_email" value="<?php echo esc_attr($contact_email); ?>" />
                    </div>
                    <div class="cm-cpt-field">
                        <label for="cm_site_contact_hours">Horário de Atendimento:</label>
                        <input type="text" id="cm_site_contact_hours" name="cm_site_contact_hours" value="<?php echo esc_attr($contact_hours); ?>" />
                    </div>
                </div>

                <div class="cm-cpt-grid">
                    <div class="cm-cpt-field">
                        <label for="cm_site_contact_address">Endereço (Rua, Número, Lotes):</label>
                        <input type="text" id="cm_site_contact_address" name="cm_site_contact_address" value="<?php echo esc_attr($contact_address); ?>" />
                    </div>
                    <div class="cm-cpt-field">
                        <label for="cm_site_contact_city_state">Cidade / Estado / CEP:</label>
                        <input type="text" id="cm_site_contact_city_state" name="cm_site_contact_city_state" value="<?php echo esc_attr($contact_city_state); ?>" />
                    </div>
                </div>

                <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px; padding: 14px; margin-top: 8px;">
                    <div style="font-weight: 800; font-size: 13px; color: #1e3a8a; margin-bottom: 10px;">
                        Localização Google Maps (#contato)
                    </div>
                    <div class="cm-cpt-grid">
                        <div class="cm-cpt-field">
                            <label for="cm_site_contact_maps_query">Endereço / Busca no Google Maps:</label>
                            <input type="text" id="cm_site_contact_maps_query" name="cm_site_contact_maps_query" value="<?php echo esc_attr($contact_maps_query); ?>" placeholder="Rua S, 269, Distrito Industrial, Cuiaba - MT" />
                            <p class="cm-cpt-desc">Usado automaticamente caso a URL embed personalizada esteja vazia.</p>
                        </div>
                        <div class="cm-cpt-field">
                            <label for="cm_site_contact_maps_embed_url">URL Embed Google Maps Personalizada (Opcional):</label>
                            <input type="text" id="cm_site_contact_maps_embed_url" name="cm_site_contact_maps_embed_url" value="<?php echo esc_attr($contact_maps_embed); ?>" placeholder="https://www.google.com/maps/embed?..." />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB: MARCAS PARCEIRAS (CARROSSEL) -->
        <div id="tab-brands" class="cm-cpt-tab-content">
            <div class="cm-cpt-card">
                <div class="cm-cpt-card-title">
                    <span class="dashicons dashicons-awards" style="color: #d97706;"></span>
                    <span>1. Configurações da Seção do Carrossel de Marcas</span>
                </div>

                <div class="cm-cpt-grid">
                    <div class="cm-cpt-field">
                        <label for="cm_site_brands_tag">Tag / Selo do Topo:</label>
                        <input type="text" id="cm_site_brands_tag" name="cm_site_brands_tag" value="<?php echo esc_attr($brands_tag); ?>" />
                    </div>
                    <div class="cm-cpt-field">
                        <label for="cm_site_brands_title">Título Principal da Seção:</label>
                        <input type="text" id="cm_site_brands_title" name="cm_site_brands_title" value="<?php echo esc_attr($brands_title); ?>" />
                    </div>
                </div>

                <div class="cm-cpt-field">
                    <label for="cm_site_brands_subtitle">Subtítulo / Descrição Curta:</label>
                    <input type="text" id="cm_site_brands_subtitle" name="cm_site_brands_subtitle" value="<?php echo esc_attr($brands_subtitle); ?>" />
                </div>
            </div>

            <div class="cm-cpt-card">
                <div class="cm-cpt-card-title" style="justify-content: space-between; display: flex;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span class="dashicons dashicons-images-alt2" style="color: #2563eb;"></span>
                        <span>2. Logos do Carrossel (Mesma Proporção Visual)</span>
                    </div>
                    <button type="button" class="button button-secondary" onclick="cmAddBrandRow()">+ Adicionar Nova Logo</button>
                </div>

                <p style="font-size: 12px; color: #64748b; margin-bottom: 14px;">
                    Todas as marcas são exibidas em caixas de proporção idêntica no carrossel. Você pode alterar o nome, a URL da imagem ou excluir logos:
                </p>

                <div id="cm-brands-container">
                    <?php foreach ($brands_list as $b_idx => $brand) : ?>
                    <div class="cm-brand-row" style="display: flex; align-items: center; gap: 12px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 10px; margin-bottom: 10px;">
                        <div style="width: 80px; height: 50px; background: #fff; border: 1px solid #cbd5e1; border-radius: 4px; display: flex; align-items: center; justify-content: center; padding: 4px; flex-shrink: 0;">
                            <img src="<?php echo esc_url($brand['logoUrl']); ?>" class="cm-brand-preview-img" style="max-height: 40px; max-width: 72px; width: auto; height: auto; object-fit: contain;" alt="<?php echo esc_attr($brand['name']); ?>" />
                        </div>
                        <div style="flex: 1;">
                            <label style="display: block; font-size: 11px; font-weight: 700; color: #1e293b; margin-bottom: 2px;">Nome da Fabricante:</label>
                            <input type="text" name="cm_brand_names[]" value="<?php echo esc_attr($brand['name']); ?>" style="width: 100%; padding: 6px 8px; font-size: 12px;" />
                        </div>
                        <div style="flex: 2;">
                            <label style="display: block; font-size: 11px; font-weight: 700; color: #1e293b; margin-bottom: 2px;">URL / Caminho da Imagem da Logo:</label>
                            <div style="display: flex; gap: 6px;">
                                <input type="text" name="cm_brand_logos[]" class="cm-brand-logo-input" value="<?php echo esc_attr($brand['logoUrl']); ?>" style="flex: 1; padding: 6px 8px; font-size: 12px; font-family: monospace;" />
                                <button type="button" class="button" onclick="cmPickBrandLogo(this)">Escolher Logo</button>
                            </div>
                        </div>
                        <div style="padding-top: 14px;">
                            <button type="button" class="button button-link-delete" onclick="this.closest('.cm-brand-row').remove()" style="color: #dc2626; text-decoration: none; font-size: 12px;">✕ Excluir</button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div style="margin-top: 14px;">
                    <button type="button" class="button button-primary" onclick="cmAddBrandRow()">+ Adicionar Nova Marca ao Carrossel</button>
                </div>
            </div>
        </div>

        <!-- TAB: NOSSOS SERVIÇOS -->
        <div id="tab-services" class="cm-cpt-tab-content">
            <div class="cm-cpt-card">
                <div class="cm-cpt-card-title">
                    <span class="dashicons dashicons-admin-tools" style="color: #d97706;"></span>
                    <span>1. Cabeçalho da Seção de Serviços</span>
                </div>

                <div class="cm-cpt-grid">
                    <div class="cm-cpt-field">
                        <label for="cm_site_services_tag">Tag / Selo do Topo:</label>
                        <input type="text" id="cm_site_services_tag" name="cm_site_services_tag" value="<?php echo esc_attr($services_tag); ?>" />
                    </div>
                    <div class="cm-cpt-field">
                        <label for="cm_site_services_title">Título da Seção:</label>
                        <input type="text" id="cm_site_services_title" name="cm_site_services_title" value="<?php echo esc_attr($services_title); ?>" />
                    </div>
                </div>

                <div class="cm-cpt-field">
                    <label for="cm_site_services_subtitle">Subtítulo / Chamada Institucional:</label>
                    <textarea id="cm_site_services_subtitle" name="cm_site_services_subtitle" rows="2"><?php echo esc_textarea($services_subtitle); ?></textarea>
                </div>

                <div class="cm-cpt-field">
                    <label for="cm_site_services_banner">Chamada do Banner Escuro (Caixa de Atendimento Integrado):</label>
                    <input type="text" id="cm_site_services_banner" name="cm_site_services_banner" value="<?php echo esc_attr($services_banner); ?>" />
                </div>
            </div>

            <div class="cm-cpt-card">
                <div class="cm-cpt-card-title">
                    <span class="dashicons dashicons-forms" style="color: #2563eb;"></span>
                    <span>2. Os 3 Pilares de Serviços Especializados</span>
                </div>

                <!-- Serviço 1 -->
                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px; margin-bottom: 14px;">
                    <strong style="color: #d97706; display: block; margin-bottom: 8px;">Card 1: Locação e Venda de Empilhadeiras</strong>
                    <div class="cm-cpt-grid">
                        <div class="cm-cpt-field">
                            <label for="cm_site_services_s1_tag">Distintivo / Tag:</label>
                            <input type="text" id="cm_site_services_s1_tag" name="cm_site_services_s1_tag" value="<?php echo esc_attr($services_s1_tag); ?>" />
                        </div>
                        <div class="cm-cpt-field">
                            <label for="cm_site_services_s1_title">Título:</label>
                            <input type="text" id="cm_site_services_s1_title" name="cm_site_services_s1_title" value="<?php echo esc_attr($services_s1_title); ?>" />
                        </div>
                    </div>
                    <div class="cm-cpt-field">
                        <label for="cm_site_services_s1_desc">Descrição Detalhada:</label>
                        <textarea id="cm_site_services_s1_desc" name="cm_site_services_s1_desc" rows="3"><?php echo esc_textarea($services_s1_desc); ?></textarea>
                    </div>
                </div>

                <!-- Serviço 2 -->
                <div style="background: #fffbeb; border: 1px solid #fde68a; border-radius: 8px; padding: 14px; margin-bottom: 14px;">
                    <strong style="color: #b45309; display: block; margin-bottom: 8px;">Card 2: Peças e Manutenção em Empilhadeiras e Pá Carregadeiras Importadas</strong>
                    <div class="cm-cpt-grid">
                        <div class="cm-cpt-field">
                            <label for="cm_site_services_s2_tag">Distintivo / Tag:</label>
                            <input type="text" id="cm_site_services_s2_tag" name="cm_site_services_s2_tag" value="<?php echo esc_attr($services_s2_tag); ?>" />
                        </div>
                        <div class="cm-cpt-field">
                            <label for="cm_site_services_s2_title">Título:</label>
                            <input type="text" id="cm_site_services_s2_title" name="cm_site_services_s2_title" value="<?php echo esc_attr($services_s2_title); ?>" />
                        </div>
                    </div>
                    <div class="cm-cpt-field">
                        <label for="cm_site_services_s2_desc">Descrição Detalhada:</label>
                        <textarea id="cm_site_services_s2_desc" name="cm_site_services_s2_desc" rows="3"><?php echo esc_textarea($services_s2_desc); ?></textarea>
                    </div>
                </div>

                <!-- Serviço 3 -->
                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px;">
                    <strong style="color: #d97706; display: block; margin-bottom: 8px;">Card 3: PEÇAS E MANUTENÇÃO Pá Carregadeiras</strong>
                    <div class="cm-cpt-grid">
                        <div class="cm-cpt-field">
                            <label for="cm_site_services_s3_tag">Distintivo / Tag:</label>
                            <input type="text" id="cm_site_services_s3_tag" name="cm_site_services_s3_tag" value="<?php echo esc_attr($services_s3_tag); ?>" />
                        </div>
                        <div class="cm-cpt-field">
                            <label for="cm_site_services_s3_title">Título:</label>
                            <input type="text" id="cm_site_services_s3_title" name="cm_site_services_s3_title" value="<?php echo esc_attr($services_s3_title); ?>" />
                        </div>
                    </div>
                    <div class="cm-cpt-field">
                        <label for="cm_site_services_s3_desc">Descrição Detalhada:</label>
                        <textarea id="cm_site_services_s3_desc" name="cm_site_services_s3_desc" rows="3"><?php echo esc_textarea($services_s3_desc); ?></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 2: CATEGORIAS -->
        <div id="tab-categories" class="cm-cpt-tab-content">
            <div class="cm-cpt-card">
                <div class="cm-cpt-card-title">
                    <span class="dashicons dashicons-category" style="color: #2563eb;"></span>
                    <span>Gestão de Departamentos &amp; Taxonomias</span>
                </div>
                <p style="font-size: 13px; color: #475569; margin-bottom: 14px;">
                    Para criar, renomear ou gerenciar todas as categorias de peças e máquinas com contagem nativa, utilize o gerenciador dedicado de categorias no menu lateral:
                </p>
                <a href="<?php echo esc_url(admin_url('edit-tags.php?taxonomy=categoria_peca&post_type=peca')); ?>" class="button button-primary">
                    Abrir Gerenciador de Categorias de Peça &rarr;
                </a>
            </div>
        </div>

        <!-- TAB 3: HEADER -->
        <div id="tab-header" class="cm-cpt-tab-content">
            <div class="cm-cpt-card">
                <div class="cm-cpt-card-title">
                    <span class="dashicons dashicons-heading" style="color: #059669;"></span>
                    <span>Textos e Contatos do Cabeçalho (Header)</span>
                </div>

                <div class="cm-cpt-field">
                    <label for="cm_site_header_alerta">Faixa de Alerta Superior (Despacho Urgente):</label>
                    <input type="text" id="cm_site_header_alerta" name="cm_site_header_alerta" value="<?php echo esc_attr($header_alerta); ?>" />
                </div>

                <div class="cm-cpt-grid">
                    <div class="cm-cpt-field">
                        <label for="cm_site_header_telefone">Telefone Principal (PABX):</label>
                        <input type="text" id="cm_site_header_telefone" name="cm_site_header_telefone" value="<?php echo esc_attr($header_telefone); ?>" />
                    </div>
                    <div class="cm-cpt-field">
                        <label for="cm_site_header_whatsapp">WhatsApp (com DDD, somente números):</label>
                        <input type="text" id="cm_site_header_whatsapp" name="cm_site_header_whatsapp" value="<?php echo esc_attr($header_whatsapp); ?>" />
                    </div>
                </div>

                <div class="cm-cpt-grid">
                    <div class="cm-cpt-field">
                        <label for="cm_site_header_horario">Horário Exibido no Header:</label>
                        <input type="text" id="cm_site_header_horario" name="cm_site_header_horario" value="<?php echo esc_attr($header_horario); ?>" />
                    </div>
                    <div class="cm-cpt-field">
                        <label for="cm_site_header_localizacao">Texto de Localização / Base:</label>
                        <input type="text" id="cm_site_header_localizacao" name="cm_site_header_localizacao" value="<?php echo esc_attr($header_local); ?>" />
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 4: RODAPÉ & PAGAMENTOS -->
        <div id="tab-footer" class="cm-cpt-tab-content">
            <div class="cm-cpt-card">
                <div class="cm-cpt-card-title">
                    <span class="dashicons dashicons-money-alt" style="color: #10b981;"></span>
                    <span>Rodapé: Textos Institucionais &amp; Formas de Pagamento (Sem Imagens Raster)</span>
                </div>

                <div class="cm-cpt-field">
                    <label for="cm_site_footer_about">Texto de Apresentação Institucional:</label>
                    <textarea id="cm_site_footer_about" name="cm_site_footer_about" rows="3"><?php echo esc_textarea($footer_about); ?></textarea>
                </div>

                <div class="cm-cpt-grid">
                    <div class="cm-cpt-field">
                        <label for="cm_site_footer_address">Endereço Exibido no Rodapé:</label>
                        <input type="text" id="cm_site_footer_address" name="cm_site_footer_address" value="<?php echo esc_attr($footer_address); ?>" />
                    </div>
                    <div class="cm-cpt-field">
                        <label for="cm_site_footer_hours">Horário Exibido no Rodapé:</label>
                        <input type="text" id="cm_site_footer_hours" name="cm_site_footer_hours" value="<?php echo esc_attr($footer_hours); ?>" />
                    </div>
                </div>

                <div class="cm-cpt-grid">
                    <div class="cm-cpt-field">
                        <label for="cm_site_footer_phone">Telefone (Rodapé):</label>
                        <input type="text" id="cm_site_footer_phone" name="cm_site_footer_phone" value="<?php echo esc_attr($footer_phone); ?>" />
                    </div>
                    <div class="cm-cpt-field">
                        <label for="cm_site_footer_whatsapp">WhatsApp (Rodapé):</label>
                        <input type="text" id="cm_site_footer_whatsapp" name="cm_site_footer_whatsapp" value="<?php echo esc_attr($footer_whatsapp); ?>" />
                    </div>
                </div>

                <div class="cm-cpt-field">
                    <label for="cm_site_footer_email">E-mail Comercial (Rodapé):</label>
                    <input type="text" id="cm_site_footer_email" name="cm_site_footer_email" value="<?php echo esc_attr($footer_email); ?>" />
                </div>

                <div class="cm-cpt-grid">
                    <div class="cm-cpt-field">
                        <label for="cm_site_footer_razao">Razão Social Oficial:</label>
                        <input type="text" id="cm_site_footer_razao" name="cm_site_footer_razao" value="<?php echo esc_attr($footer_razao); ?>" />
                    </div>
                    <div class="cm-cpt-field">
                        <label for="cm_site_footer_cnpj">CNPJ:</label>
                        <input type="text" id="cm_site_footer_cnpj" name="cm_site_footer_cnpj" value="<?php echo esc_attr($footer_cnpj); ?>" />
                    </div>
                </div>

                <!-- Textos Legais e Direitos Autorais -->
                <div style="background: #fffbeb; border: 1px solid #fde68a; border-radius: 8px; padding: 14px; margin-bottom: 16px;">
                    <div style="font-weight: 800; font-size: 13px; color: #92400e; margin-bottom: 10px;">
                        Textos Legais e Direitos Autorais do Rodapé
                    </div>
                    <div class="cm-cpt-field">
                        <label for="cm_site_footer_razao_cnpj"><strong>Linha 1 - Razão Social & CNPJ no Rodapé:</strong></label>
                        <input type="text" id="cm_site_footer_razao_cnpj" name="cm_site_footer_razao_cnpj" value="<?php echo esc_attr($footer_razao_cnpj); ?>" />
                        <p class="cm-cpt-desc">Ex: Centro Oeste Comércio de Máquinas de Movimentação - CNPJ: 15.381.425/0001-83</p>
                    </div>
                    <div class="cm-cpt-field">
                        <label for="cm_site_footer_copyright"><strong>Linha 2 - Copyright & Aviso Legal:</strong></label>
                        <input type="text" id="cm_site_footer_copyright" name="cm_site_footer_copyright" value="<?php echo esc_attr($footer_copyright); ?>" />
                        <p class="cm-cpt-desc">Ex: © 2026 COMMAQ - Todos os direitos reservados.</p>
                    </div>
                </div>

                <div class="cm-cpt-grid">
                    <div class="cm-cpt-field">
                        <label for="cm_site_footer_pix_note">Nota PIX:</label>
                        <input type="text" id="cm_site_footer_pix_note" name="cm_site_footer_pix_note" value="<?php echo esc_attr($footer_pix_note); ?>" />
                    </div>
                    <div class="cm-cpt-field">
                        <label for="cm_site_footer_boleto">Nota Boleto Faturado:</label>
                        <input type="text" id="cm_site_footer_boleto" name="cm_site_footer_boleto" value="<?php echo esc_attr($footer_boleto); ?>" />
                    </div>
                </div>

                <div class="cm-cpt-grid">
                    <div class="cm-cpt-field">
                        <label for="cm_site_footer_cartao">Nota Cartão de Crédito:</label>
                        <input type="text" id="cm_site_footer_cartao" name="cm_site_footer_cartao" value="<?php echo esc_attr($footer_cartao); ?>" />
                    </div>
                    <div class="cm-cpt-field">
                        <label for="cm_site_footer_ted">Nota TED / Transferência (BB & Bradesco):</label>
                        <input type="text" id="cm_site_footer_ted" name="cm_site_footer_ted" value="<?php echo esc_attr($footer_ted); ?>" />
                    </div>
                </div>

                <div class="cm-cpt-field">
                    <label for="cm_site_footer_finame">Nota Finame / BNDES:</label>
                    <input type="text" id="cm_site_footer_finame" name="cm_site_footer_finame" value="<?php echo esc_attr($footer_finame); ?>" />
                </div>

                <!-- Aviso de Privacidade e Cookies (LGPD) -->
                <div style="background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 8px; padding: 14px; margin-top: 16px;">
                    <div style="font-weight: 800; font-size: 13px; color: #065f46; margin-bottom: 10px;">
                        Aviso de Privacidade &amp; Proteção de Dados (LGPD)
                    </div>
                    <div class="cm-cpt-grid">
                        <div class="cm-cpt-field">
                            <label for="cm_site_lgpd_enabled">Exibir Barra LGPD para Visitantes:</label>
                            <select id="cm_site_lgpd_enabled" name="cm_site_lgpd_enabled" style="width: 100%; padding: 8px 10px; border-radius: 6px; border: 1px solid #cbd5e1; font-size: 13px;">
                                <option value="1" <?php selected($lgpd_enabled, '1'); ?>>Ativado (Exibir Aviso com Botão Aceitar)</option>
                                <option value="0" <?php selected($lgpd_enabled, '0'); ?>>Desativado</option>
                            </select>
                        </div>
                        <div class="cm-cpt-field">
                            <label for="cm_site_lgpd_btn_text">Texto do Botão de Aceite:</label>
                            <input type="text" id="cm_site_lgpd_btn_text" name="cm_site_lgpd_btn_text" value="<?php echo esc_attr($lgpd_btn_text); ?>" />
                        </div>
                    </div>
                    <div class="cm-cpt-field">
                        <label for="cm_site_lgpd_link_text">Texto do Link para Termos de Uso:</label>
                        <input type="text" id="cm_site_lgpd_link_text" name="cm_site_lgpd_link_text" value="<?php echo esc_attr($lgpd_link_text); ?>" />
                    </div>
                    <div class="cm-cpt-field">
                        <label for="cm_site_lgpd_message">Mensagem Completa do Aviso LGPD:</label>
                        <textarea id="cm_site_lgpd_message" name="cm_site_lgpd_message" rows="2"><?php echo esc_textarea($lgpd_message); ?></textarea>
                    </div>
                </div>
            </div>
        </div>
        <!-- TAB: FEED INSTAGRAM PRÓPRIO (@commaqmt) -->
        <div id="tab-instagram" class="cm-cpt-tab-content">
            <div class="cm-cpt-card">
                <div class="cm-cpt-card-title">
                    <span class="dashicons dashicons-instagram" style="color: #db2777;"></span>
                    <span>1. Feed Próprio do Instagram (@commaqmt) — 100% Independente e Sem Limites</span>
                </div>
                <p style="font-size: 12px; color: #475569; background: #fdf2f8; border: 1px solid #fbcfe8; border-radius: 6px; padding: 10px 12px; margin-bottom: 14px;">
                    Este widget substitui ferramentas pagas/limitadas (como Elfsight) por um feed nativo do seu site: sem limite de visualizações, sem marca d&apos;água de terceiros e com visual idêntico ao feed oficial. Você pode gerenciar as fotos abaixo diretamente pela Biblioteca de Mídia do WordPress ou, se desejar sincronização automática, informar um Token oficial gratuito da Meta/Instagram.
                </p>

                <div class="cm-cpt-grid">
                    <div class="cm-cpt-field">
                        <label for="cm_site_instagram_enabled">Exibir Seção Instagram na Home:</label>
                        <select id="cm_site_instagram_enabled" name="cm_site_instagram_enabled" style="width: 100%; padding: 8px 10px; border-radius: 6px; border: 1px solid #cbd5e1; font-size: 13px;">
                            <option value="1" <?php selected($ig_enabled, '1'); ?>>Ativado (Exibir Feed @commaqmt)</option>
                            <option value="0" <?php selected($ig_enabled, '0'); ?>>Desativado</option>
                        </select>
                    </div>
                    <div class="cm-cpt-field">
                        <label for="cm_site_instagram_username">Usuário do Instagram (sem @):</label>
                        <input type="text" id="cm_site_instagram_username" name="cm_site_instagram_username" value="<?php echo esc_attr($ig_username); ?>" />
                    </div>
                </div>

                <div class="cm-cpt-grid">
                    <div class="cm-cpt-field">
                        <label for="cm_site_instagram_profile_name">Nome Exibido na Barra do Perfil:</label>
                        <input type="text" id="cm_site_instagram_profile_name" name="cm_site_instagram_profile_name" value="<?php echo esc_attr($ig_profile_name); ?>" />
                    </div>
                    <div class="cm-cpt-field">
                        <label for="cm_site_instagram_profile_url">URL do Perfil no Instagram:</label>
                        <input type="text" id="cm_site_instagram_profile_url" name="cm_site_instagram_profile_url" value="<?php echo esc_attr($ig_profile_url); ?>" />
                    </div>
                </div>

                <div class="cm-cpt-field">
                    <label for="cm_site_instagram_profile_avatar">Foto / Avatar do Perfil (@commaqmt):</label>
                    <div style="display: flex; gap: 8px; align-items: center;">
                        <input type="text" id="cm_site_instagram_profile_avatar" name="cm_site_instagram_profile_avatar" value="<?php echo esc_attr($ig_profile_avatar); ?>" style="flex: 1;" />
                        <button type="button" class="button" onclick="cmPickMediaForInput('cm_site_instagram_profile_avatar')">Escolher Imagem</button>
                    </div>
                </div>

                <div class="cm-cpt-field">
                    <label for="cm_site_instagram_profile_bio">Bio / Descrição na Barra do Perfil:</label>
                    <input type="text" id="cm_site_instagram_profile_bio" name="cm_site_instagram_profile_bio" value="<?php echo esc_attr($ig_profile_bio); ?>" />
                </div>

                <div class="cm-cpt-grid">
                    <div class="cm-cpt-field">
                        <label for="cm_site_instagram_section_tag">Tag Superior da Seção:</label>
                        <input type="text" id="cm_site_instagram_section_tag" name="cm_site_instagram_section_tag" value="<?php echo esc_attr($ig_section_tag); ?>" />
                    </div>
                    <div class="cm-cpt-field">
                        <label for="cm_site_instagram_section_title">Título Principal da Seção:</label>
                        <input type="text" id="cm_site_instagram_section_title" name="cm_site_instagram_section_title" value="<?php echo esc_attr($ig_section_title); ?>" />
                    </div>
                </div>

                <div class="cm-cpt-field">
                    <label for="cm_site_instagram_section_subtitle">Subtítulo da Seção:</label>
                    <input type="text" id="cm_site_instagram_section_subtitle" name="cm_site_instagram_section_subtitle" value="<?php echo esc_attr($ig_section_sub); ?>" />
                </div>

                <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px; padding: 12px 14px; margin-top: 12px;">
                    <label for="cm_site_instagram_access_token" style="display: block; font-weight: 800; font-size: 12px; color: #1e3a8a; margin-bottom: 4px;">
                        Sincronização Automática Gratuita via Instagram Graph API (Opcional):
                    </label>
                    <input type="text" id="cm_site_instagram_access_token" name="cm_site_instagram_access_token" value="<?php echo esc_attr($ig_access_token); ?>" placeholder="Cole aqui seu Access Token oficial da Meta/Instagram se quiser puxar novos posts automaticamente..." style="width: 100%; padding: 8px 10px; border-radius: 6px; border: 1px solid #93c5fd; font-size: 12px; font-family: monospace;" />
                    <p class="cm-cpt-desc">Deixe vazio para usar exclusivamente as publicações gerenciadas abaixo (sem depender de API externa). Se preencher um Token oficial da Meta, o WordPress sincroniza os 8 posts mais recentes automaticamente com cache de 12h e limpa o cache ao salvar.</p>
                </div>
            </div>

            <div class="cm-cpt-card">
                <div class="cm-cpt-card-title" style="justify-content: space-between; display: flex;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span class="dashicons dashicons-images-alt2" style="color: #db2777;"></span>
                        <span>2. Publicações do Feed (@commaqmt) — Upload Direto ou URL</span>
                    </div>
                    <button type="button" class="button button-primary" onclick="cmAddInstagramPostRow()">+ Adicionar Publicação</button>
                </div>

                <p style="font-size: 12px; color: #64748b; margin-bottom: 12px;">
                    Clique em <strong>Selecionar Foto</strong> para enviar imagens direto do computador ou Biblioteca de Mídia do WordPress. As 8 primeiras publicações ativas aparecem no grid da página inicial com lightbox interativo ao clicar.
                </p>

                <div id="cm-instagram-posts-container">
                    <?php foreach ($ig_posts_list as $p_idx => $ig_post) :
                        $p_img   = isset($ig_post['imageUrl']) ? $ig_post['imageUrl'] : '';
                        $p_cap   = isset($ig_post['caption']) ? $ig_post['caption'] : '';
                        $p_url   = isset($ig_post['postUrl']) ? $ig_post['postUrl'] : 'https://instagram.com/commaqmt/';
                        $p_date  = isset($ig_post['dateLabel']) ? $ig_post['dateLabel'] : 'Cuiabá · MT';
                        $p_type  = isset($ig_post['mediaType']) ? $ig_post['mediaType'] : 'image';
                        $p_likes = isset($ig_post['likesCount']) ? intval($ig_post['likesCount']) : 120;
                    ?>
                    <div class="cm-ig-post-row" style="display: flex; gap: 14px; align-items: flex-start; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px; margin-bottom: 12px;">
                        <div style="width: 86px; height: 86px; background: #0f172a; border: 1px solid #cbd5e1; border-radius: 6px; overflow: hidden; flex-shrink: 0;">
                            <img src="<?php echo esc_url($p_img); ?>" class="cm-ig-preview-img" style="width: 100%; height: 100%; object-fit: cover;" alt="Preview" />
                        </div>
                        <div style="flex: 1; display: grid; gap: 8px;">
                            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 8px;">
                                <div>
                                    <label style="display: block; font-size: 11px; font-weight: 700; color: #1e293b; margin-bottom: 2px;">URL da Foto / Capa:</label>
                                    <div style="display: flex; gap: 6px;">
                                        <input type="text" name="cm_ig_image[]" value="<?php echo esc_attr($p_img); ?>" class="cm-ig-image-input" style="flex: 1; padding: 6px 8px; font-size: 12px; font-family: monospace;" onchange="cmSyncIgThumb(this)" />
                                        <button type="button" class="button" onclick="cmPickIgRowImage(this)">Selecionar Foto</button>
                                    </div>
                                </div>
                                <div>
                                    <label style="display: block; font-size: 11px; font-weight: 700; color: #1e293b; margin-bottom: 2px;">Tipo de Mídia:</label>
                                    <select name="cm_ig_type[]" style="width: 100%; padding: 6px 8px; font-size: 12px;">
                                        <option value="image" <?php selected($p_type, 'image'); ?>>Foto</option>
                                        <option value="carousel" <?php selected($p_type, 'carousel'); ?>>Carrossel</option>
                                        <option value="video" <?php selected($p_type, 'video'); ?>>Vídeo / Reels</option>
                                    </select>
                                </div>
                            </div>
                            <div style="display: grid; grid-template-columns: 2fr 1fr 80px; gap: 8px;">
                                <div>
                                    <label style="display: block; font-size: 11px; font-weight: 700; color: #1e293b; margin-bottom: 2px;">Link Direto do Post no Instagram:</label>
                                    <input type="text" name="cm_ig_url[]" value="<?php echo esc_attr($p_url); ?>" placeholder="https://instagram.com/p/..." style="width: 100%; padding: 6px 8px; font-size: 12px;" />
                                </div>
                                <div>
                                    <label style="display: block; font-size: 11px; font-weight: 700; color: #1e293b; margin-bottom: 2px;">Etiqueta / Data:</label>
                                    <input type="text" name="cm_ig_date[]" value="<?php echo esc_attr($p_date); ?>" style="width: 100%; padding: 6px 8px; font-size: 12px;" />
                                </div>
                                <div>
                                    <label style="display: block; font-size: 11px; font-weight: 700; color: #1e293b; margin-bottom: 2px;">Curtidas:</label>
                                    <input type="number" name="cm_ig_likes[]" value="<?php echo esc_attr($p_likes); ?>" style="width: 100%; padding: 6px 8px; font-size: 12px;" />
                                </div>
                            </div>
                            <div style="display: flex; gap: 8px; align-items: flex-end;">
                                <div style="flex: 1;">
                                    <label style="display: block; font-size: 11px; font-weight: 700; color: #1e293b; margin-bottom: 2px;">Legenda da Publicação:</label>
                                    <textarea name="cm_ig_caption[]" rows="2" style="width: 100%; padding: 6px 8px; font-size: 12px;"><?php echo esc_textarea($p_cap); ?></textarea>
                                </div>
                                <button type="button" class="button button-link-delete" onclick="this.closest('.cm-ig-post-row').remove()" style="color: #dc2626; text-decoration: none; font-size: 12px; padding: 6px 10px;">✕ Excluir</button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <script>
    function cmSwitchTab(tabId) {
        document.querySelectorAll('.cm-cpt-tab-btn').forEach(function(b) { b.classList.remove('active'); });
        document.querySelectorAll('.cm-cpt-tab-content').forEach(function(c) { c.classList.remove('active'); });
        var target = document.getElementById(tabId);
        if (target) target.classList.add('active');
        if (event && event.target) event.target.classList.add('active');
    }

    function cmAddBrandRow() {
        var container = document.getElementById('cm-brands-container');
        if (!container) return;
        var row = document.createElement('div');
        row.className = 'cm-brand-row';
        row.style.cssText = 'display: flex; align-items: center; gap: 12px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 10px; margin-bottom: 10px;';
        row.innerHTML = '<div style="width: 80px; height: 50px; background: #fff; border: 1px solid #cbd5e1; border-radius: 4px; display: flex; align-items: center; justify-content: center; padding: 4px; flex-shrink: 0;"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/brands/xgma.png" class="cm-brand-preview-img" style="max-height: 40px; max-width: 72px; width: auto; height: auto; object-fit: contain;" alt="Logo" /></div><div style="flex: 1;"><label style="display: block; font-size: 11px; font-weight: 700; color: #1e293b; margin-bottom: 2px;">Nome da Fabricante:</label><input type="text" name="cm_brand_names[]" value="Nova Marca" style="width: 100%; padding: 6px 8px; font-size: 12px;" /></div><div style="flex: 2;"><label style="display: block; font-size: 11px; font-weight: 700; color: #1e293b; margin-bottom: 2px;">URL / Caminho da Imagem da Logo:</label><div style="display: flex; gap: 6px;"><input type="text" name="cm_brand_logos[]" class="cm-brand-logo-input" value="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/brands/xgma.png" style="flex: 1; padding: 6px 8px; font-size: 12px; font-family: monospace;" /><button type="button" class="button" onclick="cmPickBrandLogo(this)">Escolher Logo</button></div></div><div style="padding-top: 14px;"><button type="button" class="button button-link-delete" onclick="this.closest(\'.cm-brand-row\').remove()" style="color: #dc2626; text-decoration: none; font-size: 12px;">✕ Excluir</button></div>';
        container.appendChild(row);
    }

    function cmSyncIgThumb(inputEl) {
        var row = inputEl.closest('.cm-ig-post-row');
        if (!row) return;
        var img = row.querySelector('.cm-ig-preview-img');
        if (img && inputEl.value) {
            img.src = inputEl.value;
        }
    }

    function cmPickMediaForInput(inputId) {
        if (typeof wp === 'undefined' || !wp.media) return;
        var frame = wp.media({ title: 'Selecionar Imagem', multiple: false, library: { type: 'image' } });
        frame.on('select', function() {
            var att = frame.state().get('selection').first().toJSON();
            var el = document.getElementById(inputId);
            if (el && att && att.url) el.value = att.url;
        });
        frame.open();
    }

    function cmPickVideoForInput(inputId) {
        if (typeof wp === 'undefined' || !wp.media) return;
        var frame = wp.media({ title: 'Selecionar Vídeo (MP4 / WebM)', multiple: false, library: { type: 'video' } });
        frame.on('select', function() {
            var att = frame.state().get('selection').first().toJSON();
            var el = document.getElementById(inputId);
            if (el && att && att.url) el.value = att.url;
        });
        frame.open();
    }

    function cmPickBrandLogo(btnEl) {
        if (typeof wp === 'undefined' || !wp.media) return;
        var row = btnEl.closest('.cm-brand-row');
        var input = row ? row.querySelector('.cm-brand-logo-input') : null;
        var img = row ? row.querySelector('.cm-brand-preview-img') : null;
        var frame = wp.media({ title: 'Selecionar Logo da Marca', multiple: false, library: { type: 'image' } });
        frame.on('select', function() {
            var att = frame.state().get('selection').first().toJSON();
            if (att && att.url) {
                if (input) input.value = att.url;
                if (img) img.src = att.url;
            }
        });
        frame.open();
    }

    function cmPickIgRowImage(btnEl) {
        if (typeof wp === 'undefined' || !wp.media) return;
        var row = btnEl.closest('.cm-ig-post-row');
        var input = row ? row.querySelector('.cm-ig-image-input') : null;
        var img = row ? row.querySelector('.cm-ig-preview-img') : null;
        var frame = wp.media({ title: 'Selecionar Foto da Publicação (@commaqmt)', multiple: false, library: { type: 'image' } });
        frame.on('select', function() {
            var att = frame.state().get('selection').first().toJSON();
            if (att && att.url) {
                if (input) input.value = att.url;
                if (img) img.src = att.url;
            }
        });
        frame.open();
    }

    function cmAddInstagramPostRow() {
        var container = document.getElementById('cm-instagram-posts-container');
        if (!container) return;
        var defaultImg = '<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/carregadeira_1.jpg';
        var row = document.createElement('div');
        row.className = 'cm-ig-post-row';
        row.style.cssText = 'display: flex; gap: 14px; align-items: flex-start; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px; margin-bottom: 12px;';
        row.innerHTML = '<div style="width: 86px; height: 86px; background: #0f172a; border: 1px solid #cbd5e1; border-radius: 6px; overflow: hidden; flex-shrink: 0;"><img src="' + defaultImg + '" class="cm-ig-preview-img" style="width: 100%; height: 100%; object-fit: cover;" alt="Preview" /></div>' +
            '<div style="flex: 1; display: grid; gap: 8px;">' +
            '<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 8px;">' +
            '<div><label style="display: block; font-size: 11px; font-weight: 700; color: #1e293b; margin-bottom: 2px;">URL da Foto / Capa:</label><div style="display: flex; gap: 6px;"><input type="text" name="cm_ig_image[]" value="' + defaultImg + '" class="cm-ig-image-input" style="flex: 1; padding: 6px 8px; font-size: 12px; font-family: monospace;" onchange="cmSyncIgThumb(this)" /><button type="button" class="button" onclick="cmPickIgRowImage(this)">Selecionar Foto</button></div></div>' +
            '<div><label style="display: block; font-size: 11px; font-weight: 700; color: #1e293b; margin-bottom: 2px;">Tipo de Mídia:</label><select name="cm_ig_type[]" style="width: 100%; padding: 6px 8px; font-size: 12px;"><option value="image">Foto</option><option value="carousel">Carrossel</option><option value="video">Vídeo / Reels</option></select></div>' +
            '</div>' +
            '<div style="display: grid; grid-template-columns: 2fr 1fr 80px; gap: 8px;">' +
            '<div><label style="display: block; font-size: 11px; font-weight: 700; color: #1e293b; margin-bottom: 2px;">Link Direto do Post no Instagram:</label><input type="text" name="cm_ig_url[]" value="https://instagram.com/commaqmt/" style="width: 100%; padding: 6px 8px; font-size: 12px;" /></div>' +
            '<div><label style="display: block; font-size: 11px; font-weight: 700; color: #1e293b; margin-bottom: 2px;">Etiqueta / Data:</label><input type="text" name="cm_ig_date[]" value="Cuiabá · MT" style="width: 100%; padding: 6px 8px; font-size: 12px;" /></div>' +
            '<div><label style="display: block; font-size: 11px; font-weight: 700; color: #1e293b; margin-bottom: 2px;">Curtidas:</label><input type="number" name="cm_ig_likes[]" value="100" style="width: 100%; padding: 6px 8px; font-size: 12px;" /></div>' +
            '</div>' +
            '<div style="display: flex; gap: 8px; align-items: flex-end;">' +
            '<div style="flex: 1;"><label style="display: block; font-size: 11px; font-weight: 700; color: #1e293b; margin-bottom: 2px;">Legenda da Publicação:</label><textarea name="cm_ig_caption[]" rows="2" style="width: 100%; padding: 6px 8px; font-size: 12px;">Nova publicação COMMAQ @commaqmt</textarea></div>' +
            '<button type="button" class="button button-link-delete" onclick="this.closest(\'.cm-ig-post-row\').remove()" style="color: #dc2626; text-decoration: none; font-size: 12px; padding: 6px 10px;">✕ Excluir</button>' +
            '</div></div>';
        container.insertBefore(row, container.firstChild);
    }
    </script>
    <?php
}

/**
 * 4. Salvar dados do CPT 'gerenciador_site'
 */
function cm_save_site_manager_meta($post_id) {
    if (!isset($_POST['cm_site_manager_nonce']) || !wp_verify_nonce($_POST['cm_site_manager_nonce'], 'cm_site_manager_save')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $fields = array(
        'cm_site_hero_bg_banner'    => 'cm_sanitize_site_media_url',
        'cm_site_hero_top_badge'    => 'sanitize_text_field',
        'cm_site_hero_tool_badge'   => 'sanitize_text_field',
        'cm_site_hero_title_main'   => 'sanitize_text_field',
        'cm_site_hero_title_hl'     => 'sanitize_text_field',
        'cm_site_hero_description'  => 'sanitize_textarea_field',
        'cm_site_hero_btn_catalog'  => 'sanitize_text_field',
        'cm_site_hero_btn_wa'       => 'sanitize_text_field',
        'cm_site_hero_btn_pdf'      => 'sanitize_text_field',
        'cm_site_brands_tag'        => 'sanitize_text_field',
        'cm_site_brands_title'      => 'sanitize_text_field',
        'cm_site_brands_subtitle'   => 'sanitize_text_field',
        'cm_site_services_tag'      => 'sanitize_text_field',
        'cm_site_services_title'    => 'sanitize_text_field',
        'cm_site_services_subtitle' => 'sanitize_textarea_field',
        'cm_site_services_banner'   => 'sanitize_text_field',
        'cm_site_services_s1_tag'   => 'sanitize_text_field',
        'cm_site_services_s1_title' => 'sanitize_text_field',
        'cm_site_services_s1_desc'  => 'sanitize_textarea_field',
        'cm_site_services_s2_tag'   => 'sanitize_text_field',
        'cm_site_services_s2_title' => 'sanitize_text_field',
        'cm_site_services_s2_desc'  => 'sanitize_textarea_field',
        'cm_site_services_s3_tag'   => 'sanitize_text_field',
        'cm_site_services_s3_title' => 'sanitize_text_field',
        'cm_site_services_s3_desc'  => 'sanitize_textarea_field',
        'cm_site_about_img_fachada' => 'cm_sanitize_site_media_url',
        'cm_site_about_img_placa'   => 'cm_sanitize_site_media_url',
        'cm_site_about_video_url'   => 'cm_sanitize_site_media_url',
        'cm_site_about_badge_num'   => 'sanitize_text_field',
        'cm_site_about_badge_txt'   => 'sanitize_text_field',
        'cm_site_about_matriz_txt'  => 'sanitize_text_field',
        'cm_site_about_title'          => 'sanitize_text_field',
        'cm_site_about_p1'             => 'sanitize_textarea_field',
        'cm_site_about_p2'             => 'sanitize_textarea_field',
        'cm_site_contact_tag'          => 'sanitize_text_field',
        'cm_site_contact_title'        => 'sanitize_text_field',
        'cm_site_contact_desc'         => 'sanitize_textarea_field',
        'cm_site_contact_form_title'   => 'sanitize_text_field',
        'cm_site_contact_form_subtitle'=> 'sanitize_text_field',
        'cm_site_contact_phone'        => 'sanitize_text_field',
        'cm_site_contact_whatsapp'     => 'sanitize_text_field',
        'cm_site_contact_email'        => 'sanitize_text_field',
        'cm_site_contact_hours'        => 'sanitize_text_field',
        'cm_site_contact_address'      => 'sanitize_text_field',
        'cm_site_contact_city_state'   => 'sanitize_text_field',
        'cm_site_contact_maps_query'   => 'sanitize_text_field',
        'cm_site_contact_maps_embed_url'=> 'esc_url_raw',
        'cm_site_header_alerta'        => 'sanitize_text_field',
        'cm_site_header_telefone'      => 'sanitize_text_field',
        'cm_site_header_whatsapp'      => 'sanitize_text_field',
        'cm_site_header_horario'       => 'sanitize_text_field',
        'cm_site_header_localizacao'   => 'sanitize_text_field',
        'cm_site_footer_about'         => 'sanitize_textarea_field',
        'cm_site_footer_address'       => 'sanitize_text_field',
        'cm_site_footer_hours'         => 'sanitize_text_field',
        'cm_site_footer_phone'         => 'sanitize_text_field',
        'cm_site_footer_whatsapp'      => 'sanitize_text_field',
        'cm_site_footer_email'         => 'sanitize_text_field',
        'cm_site_footer_razao'         => 'sanitize_text_field',
        'cm_site_footer_cnpj'          => 'sanitize_text_field',
        'cm_site_footer_razao_cnpj'    => 'sanitize_text_field',
        'cm_site_footer_copyright'     => 'sanitize_text_field',
        'cm_site_footer_pix_note'      => 'sanitize_text_field',
        'cm_site_footer_boleto'        => 'sanitize_text_field',
        'cm_site_footer_cartao'        => 'sanitize_text_field',
        'cm_site_footer_ted'           => 'sanitize_text_field',
        'cm_site_footer_finame'        => 'sanitize_text_field',
        'cm_site_lgpd_enabled'         => 'sanitize_text_field',
        'cm_site_lgpd_btn_text'        => 'sanitize_text_field',
        'cm_site_lgpd_link_text'       => 'sanitize_text_field',
        'cm_site_lgpd_message'         => 'sanitize_textarea_field',
        'cm_site_instagram_enabled'          => 'sanitize_text_field',
        'cm_site_instagram_username'         => 'sanitize_text_field',
        'cm_site_instagram_profile_name'     => 'sanitize_text_field',
        'cm_site_instagram_profile_bio'      => 'sanitize_text_field',
        'cm_site_instagram_profile_avatar'   => 'cm_sanitize_site_media_url',
        'cm_site_instagram_profile_url'      => 'esc_url_raw',
        'cm_site_instagram_section_tag'      => 'sanitize_text_field',
        'cm_site_instagram_section_title'    => 'sanitize_text_field',
        'cm_site_instagram_section_subtitle' => 'sanitize_text_field',
        'cm_site_instagram_access_token'     => 'sanitize_text_field',
    );

    $options_sync = array();
    foreach ($fields as $field_key => $sanitize_fn) {
        if (isset($_POST[$field_key])) {
            $val = call_user_func($sanitize_fn, wp_unslash($_POST[$field_key]));
            update_post_meta($post_id, '_' . $field_key, $val);
            $clean_key = substr($field_key, 8); // remove 'cm_site_'
            $options_sync[$clean_key] = $val;
        }
    }

    if (!empty($options_sync)) {
        update_option('com_maquinas_site_manager_data', $options_sync);
    }

    // Limpa transient da API do Instagram ao salvar para sincronização imediata
    if (isset($_POST['cm_site_instagram_access_token'])) {
        $tok = trim(sanitize_text_field(wp_unslash($_POST['cm_site_instagram_access_token'])));
        if ($tok !== '') {
            delete_transient('cm_ig_graph_' . md5($tok));
        }
    }

    // Salvar marcas parceiras repetidoras
    if (isset($_POST['cm_brand_names']) && is_array($_POST['cm_brand_names'])) {
        $brands = array();
        foreach ($_POST['cm_brand_names'] as $i => $b_name) {
            $b_logo = isset($_POST['cm_brand_logos'][$i]) ? esc_url_raw(wp_unslash($_POST['cm_brand_logos'][$i])) : '';
            $b_clean_name = sanitize_text_field(wp_unslash($b_name));
            if (!empty($b_clean_name) || !empty($b_logo)) {
                $brands[] = array(
                    'id'      => sanitize_title($b_clean_name ?: ('marca-' . $i)),
                    'name'    => $b_clean_name,
                    'logoUrl' => $b_logo,
                );
            }
        }
        $json = wp_json_encode($brands, JSON_UNESCAPED_UNICODE);
        update_post_meta($post_id, '_cm_site_partner_brands_json', wp_slash($json));
        update_option('cm_site_partner_brands_data', $json);
    }

    // Salvar publicações do Feed Instagram próprio
    if (isset($_POST['cm_ig_image']) && is_array($_POST['cm_ig_image'])) {
        $ig_posts = array();
        foreach ($_POST['cm_ig_image'] as $i => $img_raw) {
            $img_url = esc_url_raw(wp_unslash($img_raw));
            $caption = isset($_POST['cm_ig_caption'][$i]) ? sanitize_textarea_field(wp_unslash($_POST['cm_ig_caption'][$i])) : '';
            $post_url = isset($_POST['cm_ig_url'][$i]) ? esc_url_raw(wp_unslash($_POST['cm_ig_url'][$i])) : 'https://instagram.com/commaqmt/';
            $date_lbl = isset($_POST['cm_ig_date'][$i]) ? sanitize_text_field(wp_unslash($_POST['cm_ig_date'][$i])) : '';
            $m_type   = isset($_POST['cm_ig_type'][$i]) ? sanitize_text_field(wp_unslash($_POST['cm_ig_type'][$i])) : 'image';
            $likes    = isset($_POST['cm_ig_likes'][$i]) ? intval($_POST['cm_ig_likes'][$i]) : 100;

            if ($img_url !== '' || $caption !== '') {
                $ig_posts[] = array(
                    'id'         => 'ig-' . ($i + 1),
                    'imageUrl'   => $img_url,
                    'caption'    => $caption,
                    'postUrl'    => $post_url ?: 'https://instagram.com/commaqmt/',
                    'dateLabel'  => $date_lbl ?: '@commaqmt',
                    'mediaType'  => in_array($m_type, array('image', 'video', 'carousel'), true) ? $m_type : 'image',
                    'likesCount' => max(0, $likes),
                );
            }
        }
        $ig_json = wp_json_encode($ig_posts, JSON_UNESCAPED_UNICODE);
        update_post_meta($post_id, '_cm_site_instagram_posts_json', wp_slash($ig_json));
        update_option('cm_site_instagram_posts_data', $ig_json);
    }
}
add_action('save_post_gerenciador_site', 'cm_save_site_manager_meta');

/**
 * 5. Garante que exista um post padrão no CPT 'gerenciador_site'
 */
function cm_ensure_default_site_manager_post() {
    if (get_option('com_maquinas_site_manager_initialized_v2')) {
        return;
    }

    $existing = get_posts(array(
        'post_type'      => 'gerenciador_site',
        'post_status'    => 'any',
        'posts_per_page' => 1,
    ));

    if (empty($existing)) {
        $post_id = wp_insert_post(array(
            'post_title'     => 'Conteúdo Geral do Site',
            'post_status'    => 'publish',
            'post_type'      => 'gerenciador_site',
            'comment_status' => 'closed',
            'ping_status'    => 'closed',
        ));

        if ($post_id && !is_wp_error($post_id)) {
            update_post_meta($post_id, '_cm_site_hero_bg_banner', get_template_directory_uri() . '/assets/images/hero-banner-maquinas.jpg');
            update_post_meta($post_id, '_cm_site_about_badge_num', '+20 Anos');
        }
    }

    update_option('com_maquinas_site_manager_initialized_v2', '1');
}
add_action('init', 'cm_ensure_default_site_manager_post', 20);
