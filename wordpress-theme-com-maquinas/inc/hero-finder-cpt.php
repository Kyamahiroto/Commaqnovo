<?php
/**
 * CPT: Localizador Rápido de Peças (Filtro do Hero)
 *
 * Permite editar todos os títulos, labels, placeholders, opções de Tipo de Máquina,
 * Marcas / Montadoras e associar cada filtro às Categorias de Produtos para filtragem no catálogo.
 *
 * @package Com_Maquinas
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * 1. Registra o Custom Post Type 'localizador_hero'
 */
function cm_register_hero_finder_cpt() {
    $labels = array(
        'name'               => __('Localizador Rápido', 'com-maquinas'),
        'singular_name'      => __('Filtro do Hero', 'com-maquinas'),
        'menu_name'          => __('Localizador Hero (CPT)', 'com-maquinas'),
        'name_admin_bar'     => __('Localizador Hero', 'com-maquinas'),
        'add_new'            => __('Novo Localizador', 'com-maquinas'),
        'add_new_item'       => __('Configurar Localizador Rápido', 'com-maquinas'),
        'new_item'           => __('Novo Localizador', 'com-maquinas'),
        'edit_item'          => __('Editar Bloco Localizador Rápido de Peças (Hero)', 'com-maquinas'),
        'view_item'          => __('Ver Localizador', 'com-maquinas'),
        'all_items'          => __('Localizador Rápido (Hero)', 'com-maquinas'),
        'search_items'       => __('Buscar Localizador', 'com-maquinas'),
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
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-filter',
        'supports'           => array('title'),
        'show_in_rest'       => false,
    );

    register_post_type('localizador_hero', $args);
}
add_action('init', 'cm_register_hero_finder_cpt');

/**
 * 2. Valores padrão completos do Localizador Rápido
 */
function cm_get_default_hero_finder_config() {
    return array(
        'badge_text'            => 'Localizador Rápido',
        'title'                 => 'Localizador Rápido de Peças',
        'subtitle'              => 'Busque componentes compatíveis com seu maquinário',
        'submit_text'           => 'Filtrar no Catálogo',
        'show_helper'           => '1',
        'helper_text'           => 'Tem apenas a plaqueta ou número de série?',
        'helper_link_text'      => 'Cotação por Plaqueta',

        // Campo 1: Tipo de Máquina
        'type_enabled'          => '1',
        'type_label'            => 'Tipo de Máquina:',
        'type_default_label'    => 'Todos os Equipamentos',
        'machine_types'         => array(
            array('label' => 'Pá Carregadeira', 'value' => 'Pá Carregadeira', 'category_slug' => 'pas-carregadeiras'),
            array('label' => 'Empilhadeira', 'value' => 'Empilhadeira', 'category_slug' => 'empilhadeiras'),
            array('label' => 'Escavadeira Hidráulica', 'value' => 'Escavadeira Hidráulica', 'category_slug' => 'all'),
            array('label' => 'Retroescavadeira', 'value' => 'Retroescavadeira', 'category_slug' => 'all'),
            array('label' => 'Motoniveladora', 'value' => 'Motoniveladora', 'category_slug' => 'all'),
            array('label' => 'Trator de Esteira', 'value' => 'Trator de Esteira', 'category_slug' => 'rolamentos'),
        ),

        // Campo 2: Marca / Montadora
        'brand_enabled'         => '1',
        'brand_label'           => 'Marca / Montadora:',
        'brand_default_label'   => 'Todas as Marcas',
        'brands'                => array(
            array('label' => 'COMMAQ', 'value' => 'COMMAQ', 'category_slug' => '', 'machine_types' => array('Pá Carregadeira', 'Empilhadeira')),
            array('label' => 'Caterpillar (CAT)', 'value' => 'Caterpillar', 'category_slug' => '', 'machine_types' => array('Pá Carregadeira', 'Escavadeira Hidráulica', 'Retroescavadeira', 'Motoniveladora', 'Trator de Esteira')),
            array('label' => 'Komatsu', 'value' => 'Komatsu', 'category_slug' => '', 'machine_types' => array('Pá Carregadeira', 'Escavadeira Hidráulica', 'Retroescavadeira', 'Motoniveladora', 'Trator de Esteira')),
            array('label' => 'Case Construction', 'value' => 'Case Construction', 'category_slug' => '', 'machine_types' => array('Pá Carregadeira', 'Escavadeira Hidráulica', 'Retroescavadeira', 'Motoniveladora', 'Trator de Esteira')),
            array('label' => 'JCB', 'value' => 'JCB', 'category_slug' => '', 'machine_types' => array('Pá Carregadeira', 'Escavadeira Hidráulica', 'Retroescavadeira')),
            array('label' => 'Volvo CE', 'value' => 'Volvo CE', 'category_slug' => '', 'machine_types' => array('Pá Carregadeira', 'Escavadeira Hidráulica', 'Motoniveladora')),
            array('label' => 'New Holland', 'value' => 'New Holland', 'category_slug' => '', 'machine_types' => array('Pá Carregadeira', 'Escavadeira Hidráulica', 'Retroescavadeira', 'Motoniveladora', 'Trator de Esteira')),
            array('label' => 'Hyundai', 'value' => 'Hyundai', 'category_slug' => '', 'machine_types' => array('Pá Carregadeira', 'Escavadeira Hidráulica', 'Empilhadeira')),
            array('label' => 'John Deere', 'value' => 'John Deere', 'category_slug' => '', 'machine_types' => array('Pá Carregadeira', 'Escavadeira Hidráulica', 'Retroescavadeira', 'Motoniveladora', 'Trator de Esteira')),
            array('label' => 'XCMG', 'value' => 'XCMG', 'category_slug' => '', 'machine_types' => array('Pá Carregadeira', 'Escavadeira Hidráulica', 'Motoniveladora')),
            array('label' => 'XGMA', 'value' => 'XGMA', 'category_slug' => '', 'machine_types' => array('Pá Carregadeira')),
            array('label' => 'SDLG', 'value' => 'SDLG', 'category_slug' => '', 'machine_types' => array('Pá Carregadeira')),
            array('label' => 'Hangcha', 'value' => 'Hangcha', 'category_slug' => 'empilhadeiras', 'machine_types' => array('Empilhadeira')),
            array('label' => 'Toyota Empilhadeiras', 'value' => 'Toyota', 'category_slug' => 'empilhadeiras', 'machine_types' => array('Empilhadeira')),
        ),

        // Campo 3: Código da Peça ou Palavra-chave
        'keyword_enabled'       => '1',
        'keyword_label'         => 'Código da Peça ou Palavra-chave:',
        'keyword_placeholder'   => 'Ex: 1U3352, Corrente, Bomba, Filtro...',
    );
}

/**
 * Corrige escapes unicode corrompidos por wp_unslash em metadados antigos (ex: Pu00e1 -> Pá)
 */
function cm_hf_fix_unicode_string($str) {
    if (!is_string($str) || strpos($str, 'u00') === false) {
        return $str;
    }
    $map = array(
        'u00e1' => 'á', 'u00e0' => 'à', 'u00e2' => 'â', 'u00e3' => 'ã',
        'u00e9' => 'é', 'u00ea' => 'ê', 'u00ed' => 'í', 'u00f3' => 'ó',
        'u00f4' => 'ô', 'u00f5' => 'õ', 'u00fa' => 'ú', 'u00e7' => 'ç',
        'u00c1' => 'Á', 'u00c0' => 'À', 'u00c2' => 'Â', 'u00c3' => 'Ã',
        'u00c9' => 'É', 'u00ca' => 'Ê', 'u00cd' => 'Í', 'u00d3' => 'Ó',
        'u00d4' => 'Ô', 'u00d5' => 'Õ', 'u00da' => 'Ú', 'u00c7' => 'Ç',
    );
    return strtr($str, $map);
}

function cm_hf_normalize_items($items) {
    if (!is_array($items)) return array();
    foreach ($items as $idx => $item) {
        if (!is_array($item)) continue;
        if (isset($item['label'])) {
            $items[$idx]['label'] = cm_hf_fix_unicode_string($item['label']);
        }
        if (isset($item['value'])) {
            $items[$idx]['value'] = cm_hf_fix_unicode_string($item['value']);
        }
        if (isset($item['machine_types']) && is_array($item['machine_types'])) {
            $items[$idx]['machine_types'] = array_map('cm_hf_fix_unicode_string', $item['machine_types']);
        }
    }
    return $items;
}

/**
 * 3. Helper Global: Recupera as configurações do CPT 'localizador_hero'
 */
function cm_get_hero_finder_config() {
    static $cached_finder = null;
    if ($cached_finder !== null) {
        return $cached_finder;
    }

    $defaults = cm_get_default_hero_finder_config();
    $config = $defaults;

    $posts = get_posts(array(
        'post_type'      => 'localizador_hero',
        'post_status'    => 'publish',
        'posts_per_page' => 1,
        'orderby'        => 'date',
        'order'          => 'DESC',
    ));

    $post_id = !empty($posts) ? $posts[0]->ID : 0;

    if ($post_id) {
        $text_keys = array(
            'badge_text', 'title', 'subtitle', 'submit_text',
            'show_helper', 'helper_text', 'helper_link_text',
            'type_enabled', 'type_label', 'type_default_label',
            'brand_enabled', 'brand_label', 'brand_default_label',
            'keyword_enabled', 'keyword_label', 'keyword_placeholder',
        );

        foreach ($text_keys as $k) {
            $meta_val = get_post_meta($post_id, '_cm_hf_' . $k, true);
            if ($meta_val !== '') {
                $config[$k] = $meta_val;
            }
        }

        $saved_types = get_post_meta($post_id, '_cm_hf_machine_types_json', true);
        if (!empty($saved_types)) {
            $decoded = json_decode($saved_types, true);
            if (is_array($decoded)) {
                $config['machine_types'] = $decoded;
            }
        }

        $saved_brands = get_post_meta($post_id, '_cm_hf_brands_json', true);
        if (!empty($saved_brands)) {
            $decoded = json_decode($saved_brands, true);
            if (is_array($decoded)) {
                $config['brands'] = $decoded;
            }
        }
    } else {
        $opt = get_option('cm_hero_finder_config_data', array());
        if (!empty($opt) && is_array($opt)) {
            $config = array_merge($defaults, $opt);
        }
    }

    if (!empty($config['machine_types']) && is_array($config['machine_types'])) {
        $config['machine_types'] = cm_hf_normalize_items($config['machine_types']);
        $config['machine_types'] = cm_hf_sort_alpha_items($config['machine_types']);
    }

    // Preenche compatibilidade padrão em memória para marcas antigas que ainda não possuem 'machine_types' salvo
    if (!empty($config['brands']) && is_array($config['brands'])) {
        $config['brands'] = cm_hf_normalize_items($config['brands']);
        $default_map = array();
        foreach ($defaults['brands'] as $db_item) {
            if (!empty($db_item['value']) && !empty($db_item['machine_types'])) {
                $default_map[strtolower($db_item['value'])] = $db_item['machine_types'];
            }
        }
        // Também garante mapeamento para marcas extras já existentes em outros bancos
        $extra_map = array(
            'sem'           => array('Pá Carregadeira', 'Motoniveladora', 'Trator de Esteira'),
            'sinomach'      => array('Pá Carregadeira', 'Motoniveladora'),
            'degong'        => array('Pá Carregadeira'),
            'changlin'      => array('Pá Carregadeira', 'Motoniveladora'),
            'clark'         => array('Empilhadeira'),
            'heli'          => array('Empilhadeira'),
            'maximal'       => array('Empilhadeira'),
            'huahe'         => array('Empilhadeira'),
            'u.n. forklift' => array('Empilhadeira'),
        );
        $default_map = array_merge($extra_map, $default_map);

        foreach ($config['brands'] as $idx => $b_item) {
            if (!array_key_exists('machine_types', $b_item)) {
                $b_key = strtolower(isset($b_item['value']) ? $b_item['value'] : '');
                $config['brands'][$idx]['machine_types'] = isset($default_map[$b_key]) ? $default_map[$b_key] : array();
            }
        }
        $config['brands'] = cm_hf_sort_alpha_items($config['brands']);
    }

    $cached_finder = $config;
    return $cached_finder;
}

/**
 * Helper: Ordena alfabeticamente os itens (A-Z, insensível a acentos e maiúsculas)
 */
function cm_hf_sort_alpha_items($items) {
    if (!is_array($items)) {
        return array();
    }
    usort($items, function($a, $b) {
        $la = isset($a['label']) ? (string) $a['label'] : (isset($a['value']) ? (string) $a['value'] : '');
        $lb = isset($b['label']) ? (string) $b['label'] : (isset($b['value']) ? (string) $b['value'] : '');
        $na = function_exists('remove_accents') ? remove_accents($la) : $la;
        $nb = function_exists('remove_accents') ? remove_accents($lb) : $lb;
        return strnatcasecmp($na, $nb);
    });
    return array_values($items);
}

/**
 * Helper: Lista todas as categorias de produtos disponíveis para associação
 */
function cm_get_available_product_categories_for_finder() {
    $cats = array(
        ''                   => '— Sem associação automática —',
        'all'                => 'Todas as Peças (Catálogo Geral)',
        'pas-carregadeiras'  => 'Pás Carregadeiras',
        'empilhadeiras'      => 'Empilhadeiras',
        'motor'              => 'Motor',
        'transmissao'        => 'Transmissão',
        'rolamentos'         => 'Rolamentos & Material Rodante',
        'filtros'            => 'Filtros & Lubrificação',
        'sistema-de-freio'   => 'Sistema de Freio',
        'sistema-hidraulico' => 'Sistema Hidráulico',
        'sistema-eletrico'   => 'Sistema Elétrico',
        'diferencial'        => 'Diferencial',
        'material-rodante'   => 'Material Rodante',
        'fps'                => 'Dentes e Cantos (FPS)',
        'juntas-e-calcos'    => 'Juntas, Calços, Pinos e Buchas',
        'uso-geral'          => 'Uso Geral',
    );

    if (taxonomy_exists('categoria_peca')) {
        $terms = get_terms(array(
            'taxonomy'   => 'categoria_peca',
            'hide_empty' => false,
        ));
        if (!is_wp_error($terms) && !empty($terms)) {
            foreach ($terms as $t) {
                if (!isset($cats[$t->slug])) {
                    $cats[$t->slug] = $t->name . ' (' . $t->slug . ')';
                }
            }
        }
    }

    if (taxonomy_exists('product_cat')) {
        $wc_terms = get_terms(array(
            'taxonomy'   => 'product_cat',
            'hide_empty' => false,
        ));
        if (!is_wp_error($wc_terms) && !empty($wc_terms)) {
            foreach ($wc_terms as $wt) {
                if (!isset($cats[$wt->slug])) {
                    $cats[$wt->slug] = '[Woo] ' . $wt->name;
                }
            }
        }
    }

    return $cats;
}

/**
 * 4. Meta Box completa do CPT 'localizador_hero'
 */
function cm_add_hero_finder_metaboxes() {
    add_meta_box(
        'cm_hero_finder_main_box',
        __('Configuração Completa: Localizador Rápido de Peças (Bloco de Filtro do Hero)', 'com-maquinas'),
        'cm_render_hero_finder_metabox',
        'localizador_hero',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'cm_add_hero_finder_metaboxes');

function cm_render_hero_finder_metabox($post) {
    wp_nonce_field('cm_hero_finder_save', 'cm_hero_finder_nonce');
    $defaults = cm_get_default_hero_finder_config();

    $get_val = function($key) use ($post, $defaults) {
        $v = get_post_meta($post->ID, '_cm_hf_' . $key, true);
        return ($v !== '') ? $v : (isset($defaults[$key]) ? $defaults[$key] : '');
    };

    $badge_text          = $get_val('badge_text');
    $title               = $get_val('title');
    $subtitle            = $get_val('subtitle');
    $submit_text         = $get_val('submit_text');
    $show_helper         = $get_val('show_helper');
    $helper_text         = $get_val('helper_text');
    $helper_link_text    = $get_val('helper_link_text');

    $type_enabled        = $get_val('type_enabled');
    $type_label          = $get_val('type_label');
    $type_default_label  = $get_val('type_default_label');

    $brand_enabled       = $get_val('brand_enabled');
    $brand_label         = $get_val('brand_label');
    $brand_default_label = $get_val('brand_default_label');

    $keyword_enabled     = $get_val('keyword_enabled');
    $keyword_label       = $get_val('keyword_label');
    $keyword_placeholder = $get_val('keyword_placeholder');

    $saved_types_raw = get_post_meta($post->ID, '_cm_hf_machine_types_json', true);
    $machine_types = !empty($saved_types_raw) ? json_decode($saved_types_raw, true) : $defaults['machine_types'];
    if (!is_array($machine_types)) $machine_types = $defaults['machine_types'];
    $machine_types = cm_hf_normalize_items($machine_types);

    $saved_brands_raw = get_post_meta($post->ID, '_cm_hf_brands_json', true);
    $brands = !empty($saved_brands_raw) ? json_decode($saved_brands_raw, true) : $defaults['brands'];
    if (!is_array($brands)) $brands = $defaults['brands'];
    $brands = cm_hf_normalize_items($brands);

    $default_brand_types_map = array(
        'sem'           => array('Pá Carregadeira', 'Motoniveladora', 'Trator de Esteira'),
        'sinomach'      => array('Pá Carregadeira', 'Motoniveladora'),
        'degong'        => array('Pá Carregadeira'),
        'changlin'      => array('Pá Carregadeira', 'Motoniveladora'),
        'clark'         => array('Empilhadeira'),
        'heli'          => array('Empilhadeira'),
        'maximal'       => array('Empilhadeira'),
        'huahe'         => array('Empilhadeira'),
        'u.n. forklift' => array('Empilhadeira'),
    );
    foreach ($defaults['brands'] as $db_item) {
        if (!empty($db_item['value']) && !empty($db_item['machine_types'])) {
            $default_brand_types_map[strtolower($db_item['value'])] = $db_item['machine_types'];
        }
    }

    $available_cats = cm_get_available_product_categories_for_finder();
    ?>
    <style>
        .cm-hf-wrap { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; }
        .cm-hf-card { background: #fff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 18px; margin-bottom: 18px; }
        .cm-hf-card-head { display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #e2e8f0; padding-bottom: 10px; margin-bottom: 14px; }
        .cm-hf-card-title { font-size: 14px; font-weight: 800; color: #0f172a; margin: 0; display: flex; align-items: center; gap: 8px; }
        .cm-hf-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .cm-hf-grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 14px; }
        .cm-hf-field { margin-bottom: 12px; }
        .cm-hf-field label { display: block; font-weight: 700; font-size: 12px; color: #1e293b; margin-bottom: 4px; }
        .cm-hf-field input[type="text"], .cm-hf-field select { width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; box-sizing: border-box; }
        .cm-hf-row { display: grid; grid-template-columns: 2fr 1.5fr 2fr auto; gap: 10px; align-items: end; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 10px; margin-bottom: 8px; }
        .cm-hf-row label { display: block; font-size: 11px; font-weight: 700; color: #475569; margin-bottom: 3px; }
        .cm-hf-row input, .cm-hf-row select { width: 100%; padding: 6px 8px; font-size: 12px; border: 1px solid #cbd5e1; border-radius: 5px; box-sizing: border-box; }
        .cm-hf-badge-info { background: #fffbeb; border: 1px solid #fde68a; color: #92400e; padding: 10px 14px; border-radius: 6px; font-size: 12px; margin-bottom: 16px; }
        @media (max-width: 782px) {
            .cm-hf-grid-2, .cm-hf-grid-3, .cm-hf-row { grid-template-columns: 1fr; }
        }
    </style>

    <div class="cm-hf-wrap">
        <div class="cm-hf-badge-info">
            <strong>Dica de Gestão:</strong> Tudo o que você configurar nesta página controla instantaneamente o bloco <strong>"Localizador Rápido de Peças"</strong> exibido na primeira dobra (Hero) da página inicial. Você pode alterar títulos, textos dos campos, adicionar/remover tipos de máquina ou marcas e associar qualquer filtro diretamente às categorias do catálogo.
        </div>

        <!-- 1. TÍTULOS DO BLOCO E BOTÃO -->
        <div class="cm-hf-card">
            <div class="cm-hf-card-head">
                <h3 class="cm-hf-card-title">1. Cabeçalho, Títulos Principais &amp; Botão do Bloco</h3>
            </div>

            <div class="cm-hf-grid-3">
                <div class="cm-hf-field">
                    <label for="cm_hf_badge_text">Selo Superior (Badge - deixe vazio para ocultar):</label>
                    <input type="text" id="cm_hf_badge_text" name="cm_hf_badge_text" value="<?php echo esc_attr($badge_text); ?>" placeholder="Ex: Localizador Rápido" />
                </div>
                <div class="cm-hf-field">
                    <label for="cm_hf_title">Título Principal do Bloco:</label>
                    <input type="text" id="cm_hf_title" name="cm_hf_title" value="<?php echo esc_attr($title); ?>" placeholder="Localizador Rápido de Peças" />
                </div>
                <div class="cm-hf-field">
                    <label for="cm_hf_submit_text">Texto do Botão de Busca/Filtro:</label>
                    <input type="text" id="cm_hf_submit_text" name="cm_hf_submit_text" value="<?php echo esc_attr($submit_text); ?>" placeholder="Filtrar no Catálogo" />
                </div>
            </div>

            <div class="cm-hf-field">
                <label for="cm_hf_subtitle">Subtítulo / Descrição abaixo do Título:</label>
                <input type="text" id="cm_hf_subtitle" name="cm_hf_subtitle" value="<?php echo esc_attr($subtitle); ?>" placeholder="Busque componentes compatíveis com seu maquinário" />
            </div>

            <div class="cm-hf-grid-3" style="padding-top: 8px; border-top: 1px dashed #e2e8f0;">
                <div class="cm-hf-field">
                    <label for="cm_hf_show_helper">Exibir Link "Cotação por Plaqueta" no Rodapé do Card?</label>
                    <select id="cm_hf_show_helper" name="cm_hf_show_helper">
                        <option value="1" <?php selected($show_helper, '1'); ?>>Sim — Exibir link auxiliar</option>
                        <option value="0" <?php selected($show_helper, '0'); ?>>Não — Ocultar</option>
                    </select>
                </div>
                <div class="cm-hf-field">
                    <label for="cm_hf_helper_text">Texto Auxiliar:</label>
                    <input type="text" id="cm_hf_helper_text" name="cm_hf_helper_text" value="<?php echo esc_attr($helper_text); ?>" />
                </div>
                <div class="cm-hf-field">
                    <label for="cm_hf_helper_link_text">Texto do Link Clicável:</label>
                    <input type="text" id="cm_hf_helper_link_text" name="cm_hf_helper_link_text" value="<?php echo esc_attr($helper_link_text); ?>" />
                </div>
            </div>
        </div>

        <!-- 2. CAMPO 1: TIPO DE MÁQUINA & ASSOCIAÇÃO COM CATEGORIAS -->
        <div class="cm-hf-card">
            <div class="cm-hf-card-head">
                <h3 class="cm-hf-card-title">2. Campo 1 — Tipo de Máquina (com Associação de Categorias de Produtos)</h3>
                <button type="button" class="button button-secondary" onclick="cmHfAddTypeRow()">+ Adicionar Tipo de Máquina</button>
            </div>

            <div class="cm-hf-grid-3">
                <div class="cm-hf-field">
                    <label for="cm_hf_type_enabled">Status do Campo:</label>
                    <select id="cm_hf_type_enabled" name="cm_hf_type_enabled">
                        <option value="1" <?php selected($type_enabled, '1'); ?>>Ativado (Visível)</option>
                        <option value="0" <?php selected($type_enabled, '0'); ?>>Oculto</option>
                    </select>
                </div>
                <div class="cm-hf-field">
                    <label for="cm_hf_type_label">Título / Label do Campo:</label>
                    <input type="text" id="cm_hf_type_label" name="cm_hf_type_label" value="<?php echo esc_attr($type_label); ?>" placeholder="Tipo de Máquina:" />
                </div>
                <div class="cm-hf-field">
                    <label for="cm_hf_type_default_label">Label da 1ª Opção (Padrão / Vazia):</label>
                    <input type="text" id="cm_hf_type_default_label" name="cm_hf_type_default_label" value="<?php echo esc_attr($type_default_label); ?>" placeholder="Todos os Equipamentos" />
                </div>
            </div>

            <p style="font-size: 12px; color: #475569; margin: 6px 0 10px;">
                Configure abaixo os itens que aparecem na lista suspensa. Você pode associar cada Tipo de Máquina diretamente a uma <strong>Categoria de Produtos</strong> para filtrar o catálogo automaticamente:
            </p>

            <div id="cm-hf-types-container">
                <?php foreach ($machine_types as $t_item) : 
                    $t_label = isset($t_item['label']) ? $t_item['label'] : '';
                    $t_val   = isset($t_item['value']) ? $t_item['value'] : '';
                    $t_cat   = isset($t_item['category_slug']) ? $t_item['category_slug'] : '';
                ?>
                <div class="cm-hf-row cm-hf-type-row">
                    <div>
                        <label>Nome Exibido (Label):</label>
                        <input type="text" name="cm_hf_type_opt_label[]" value="<?php echo esc_attr($t_label); ?>" placeholder="Ex: Pá Carregadeira" />
                    </div>
                    <div>
                        <label>Valor / Slug do Filtro:</label>
                        <input type="text" name="cm_hf_type_opt_value[]" value="<?php echo esc_attr($t_val); ?>" placeholder="Ex: carregadeira" />
                    </div>
                    <div>
                        <label>Categoria de Produtos Associada (Filtrar):</label>
                        <select name="cm_hf_type_opt_cat[]">
                            <?php foreach ($available_cats as $c_slug => $c_name) : ?>
                                <option value="<?php echo esc_attr($c_slug); ?>" <?php selected($t_cat, $c_slug); ?>>
                                    <?php echo esc_html($c_name); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <button type="button" class="button button-link-delete" onclick="this.closest('.cm-hf-type-row').remove()" style="color: #dc2626; font-size: 12px;">✕ Remover</button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- 3. CAMPO 2: MARCA / MONTADORA -->
        <div class="cm-hf-card">
            <div class="cm-hf-card-head">
                <h3 class="cm-hf-card-title">3. Campo 2 — Marca / Montadora (Editar, Adicionar ou Remover Marcas)</h3>
                <button type="button" class="button button-secondary" onclick="cmHfAddBrandRow()">+ Adicionar Marca / Montadora</button>
            </div>

            <div class="cm-hf-grid-3">
                <div class="cm-hf-field">
                    <label for="cm_hf_brand_enabled">Status do Campo:</label>
                    <select id="cm_hf_brand_enabled" name="cm_hf_brand_enabled">
                        <option value="1" <?php selected($brand_enabled, '1'); ?>>Ativado (Visível)</option>
                        <option value="0" <?php selected($brand_enabled, '0'); ?>>Oculto</option>
                    </select>
                </div>
                <div class="cm-hf-field">
                    <label for="cm_hf_brand_label">Título / Label do Campo:</label>
                    <input type="text" id="cm_hf_brand_label" name="cm_hf_brand_label" value="<?php echo esc_attr($brand_label); ?>" placeholder="Marca / Montadora:" />
                </div>
                <div class="cm-hf-field">
                    <label for="cm_hf_brand_default_label">Label da 1ª Opção (Padrão / Vazia):</label>
                    <input type="text" id="cm_hf_brand_default_label" name="cm_hf_brand_default_label" value="<?php echo esc_attr($brand_default_label); ?>" placeholder="Todas as Marcas" />
                </div>
            </div>

            <div id="cm-hf-brands-container">
                <?php foreach ($brands as $b_idx => $b_item) : 
                    $b_label = isset($b_item['label']) ? $b_item['label'] : '';
                    $b_val   = isset($b_item['value']) ? $b_item['value'] : '';
                    $b_cat   = isset($b_item['category_slug']) ? $b_item['category_slug'] : '';
                    if (array_key_exists('machine_types', $b_item)) {
                        $b_types = is_array($b_item['machine_types']) ? $b_item['machine_types'] : array();
                    } else {
                        $lookup_k = strtolower($b_val);
                        $b_types = isset($default_brand_types_map[$lookup_k]) ? $default_brand_types_map[$lookup_k] : array();
                    }
                ?>
                <div class="cm-hf-brand-row" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 12px; margin-bottom: 10px;">
                    <input type="hidden" name="cm_hf_brand_row_idx[]" value="<?php echo esc_attr($b_idx); ?>" />
                    <div class="cm-hf-row" style="background: transparent; border: none; padding: 0; margin-bottom: 8px;">
                        <div>
                            <label>Nome Exibido da Marca:</label>
                            <input type="text" name="cm_hf_brand_opt_label[]" value="<?php echo esc_attr($b_label); ?>" placeholder="Ex: Caterpillar (CAT)" />
                        </div>
                        <div>
                            <label>Valor / Slug para Filtro:</label>
                            <input type="text" name="cm_hf_brand_opt_value[]" value="<?php echo esc_attr($b_val); ?>" placeholder="Ex: Caterpillar" />
                        </div>
                        <div>
                            <label>Categoria Associada (Opcional):</label>
                            <select name="cm_hf_brand_opt_cat[]">
                                <?php foreach ($available_cats as $c_slug => $c_name) : ?>
                                    <option value="<?php echo esc_attr($c_slug); ?>" <?php selected($b_cat, $c_slug); ?>>
                                        <?php echo esc_html($c_name); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <button type="button" class="button button-link-delete" onclick="this.closest('.cm-hf-brand-row').remove()" style="color: #dc2626; font-size: 12px;">✕ Remover</button>
                        </div>
                    </div>
                    <div style="border-top: 1px dashed #cbd5e1; padding-top: 8px;">
                        <span style="display: block; font-size: 11px; font-weight: 700; color: #334155; margin-bottom: 6px;">
                            Exibir esta marca apenas para os seguintes Tipos de Máquina <span style="font-weight: 400; color: #64748b;">(se nenhum marcado, aparece em todos)</span>:
                        </span>
                        <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                            <?php foreach ($machine_types as $mt_opt) :
                                $mt_val = isset($mt_opt['value']) ? $mt_opt['value'] : (isset($mt_opt['label']) ? $mt_opt['label'] : '');
                                $mt_lbl = isset($mt_opt['label']) ? $mt_opt['label'] : $mt_val;
                                if ($mt_val === '') continue;
                                $is_checked = in_array($mt_val, $b_types, true);
                            ?>
                            <label style="display: inline-flex; align-items: center; gap: 5px; background: #fff; border: 1px solid #cbd5e1; border-radius: 4px; padding: 4px 8px; font-size: 11px; cursor: pointer;">
                                <input type="checkbox" name="cm_hf_brand_types[<?php echo esc_attr($b_idx); ?>][]" value="<?php echo esc_attr($mt_val); ?>" <?php checked($is_checked); ?> />
                                <span><?php echo esc_html($mt_lbl); ?></span>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- 4. CAMPO 3: CÓDIGO DA PEÇA OU PALAVRA-CHAVE -->
        <div class="cm-hf-card">
            <div class="cm-hf-card-head">
                <h3 class="cm-hf-card-title">4. Campo 3 — Código da Peça ou Palavra-chave (Input de Busca Livre)</h3>
            </div>

            <div class="cm-hf-grid-3">
                <div class="cm-hf-field">
                    <label for="cm_hf_keyword_enabled">Status do Campo:</label>
                    <select id="cm_hf_keyword_enabled" name="cm_hf_keyword_enabled">
                        <option value="1" <?php selected($keyword_enabled, '1'); ?>>Ativado (Visível)</option>
                        <option value="0" <?php selected($keyword_enabled, '0'); ?>>Oculto</option>
                    </select>
                </div>
                <div class="cm-hf-field">
                    <label for="cm_hf_keyword_label">Título / Label do Campo:</label>
                    <input type="text" id="cm_hf_keyword_label" name="cm_hf_keyword_label" value="<?php echo esc_attr($keyword_label); ?>" placeholder="Código da Peça ou Palavra-chave:" />
                </div>
                <div class="cm-hf-field">
                    <label for="cm_hf_keyword_placeholder">Placeholder (Texto interno do campo):</label>
                    <input type="text" id="cm_hf_keyword_placeholder" name="cm_hf_keyword_placeholder" value="<?php echo esc_attr($keyword_placeholder); ?>" placeholder="Ex: 1U3352, Corrente, Bomba, Filtro..." />
                </div>
            </div>
        </div>
    </div>

    <script>
    (function() {
        var catOptionsHtml = <?php
            $opts = '';
            foreach ($available_cats as $c_slug => $c_name) {
                $opts .= '<option value="' . esc_attr($c_slug) . '">' . esc_html($c_name) . '</option>';
            }
            echo wp_json_encode($opts);
        ?>;

        var machineTypesList = <?php
            $mt_js = array();
            foreach ($machine_types as $mt_opt) {
                $mt_val = isset($mt_opt['value']) ? $mt_opt['value'] : (isset($mt_opt['label']) ? $mt_opt['label'] : '');
                $mt_lbl = isset($mt_opt['label']) ? $mt_opt['label'] : $mt_val;
                if ($mt_val !== '') {
                    $mt_js[] = array('value' => $mt_val, 'label' => $mt_lbl);
                }
            }
            echo wp_json_encode($mt_js);
        ?>;
        var cmHfBrandNextIdx = <?php echo intval(count($brands)); ?>;

        window.cmHfAddTypeRow = function() {
            var container = document.getElementById('cm-hf-types-container');
            if (!container) return;
            var row = document.createElement('div');
            row.className = 'cm-hf-row cm-hf-type-row';
            row.innerHTML = '<div><label>Nome Exibido (Label):</label><input type="text" name="cm_hf_type_opt_label[]" value="" placeholder="Ex: Novo Equipamento" /></div>' +
                '<div><label>Valor / Slug do Filtro:</label><input type="text" name="cm_hf_type_opt_value[]" value="" placeholder="Ex: novo-equipamento" /></div>' +
                '<div><label>Categoria de Produtos Associada (Filtrar):</label><select name="cm_hf_type_opt_cat[]">' + catOptionsHtml + '</select></div>' +
                '<div><button type="button" class="button button-link-delete" onclick="this.closest(\'.cm-hf-type-row\').remove()" style="color: #dc2626; font-size: 12px;">✕ Remover</button></div>';
            container.appendChild(row);
        };

        window.cmHfAddBrandRow = function() {
            var container = document.getElementById('cm-hf-brands-container');
            if (!container) return;
            var idx = cmHfBrandNextIdx++;
            var checksHtml = '';
            machineTypesList.forEach(function(mt) {
                checksHtml += '<label style="display: inline-flex; align-items: center; gap: 5px; background: #fff; border: 1px solid #cbd5e1; border-radius: 4px; padding: 4px 8px; font-size: 11px; cursor: pointer;">' +
                    '<input type="checkbox" name="cm_hf_brand_types[' + idx + '][]" value="' + mt.value.replace(/"/g, '&quot;') + '" />' +
                    '<span>' + mt.label.replace(/</g, '&lt;') + '</span>' +
                    '</label>';
            });
            var row = document.createElement('div');
            row.className = 'cm-hf-brand-row';
            row.style.cssText = 'background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 12px; margin-bottom: 10px;';
            row.innerHTML = '<input type="hidden" name="cm_hf_brand_row_idx[]" value="' + idx + '" />' +
                '<div class="cm-hf-row" style="background: transparent; border: none; padding: 0; margin-bottom: 8px;">' +
                '<div><label>Nome Exibido da Marca:</label><input type="text" name="cm_hf_brand_opt_label[]" value="" placeholder="Ex: Nova Marca" /></div>' +
                '<div><label>Valor / Slug para Filtro:</label><input type="text" name="cm_hf_brand_opt_value[]" value="" placeholder="Ex: Nova Marca" /></div>' +
                '<div><label>Categoria Associada (Opcional):</label><select name="cm_hf_brand_opt_cat[]">' + catOptionsHtml + '</select></div>' +
                '<div><button type="button" class="button button-link-delete" onclick="this.closest(\'.cm-hf-brand-row\').remove()" style="color: #dc2626; font-size: 12px;">✕ Remover</button></div>' +
                '</div>' +
                '<div style="border-top: 1px dashed #cbd5e1; padding-top: 8px;">' +
                '<span style="display: block; font-size: 11px; font-weight: 700; color: #334155; margin-bottom: 6px;">Exibir esta marca apenas para os seguintes Tipos de Máquina <span style="font-weight: 400; color: #64748b;">(se nenhum marcado, aparece em todos)</span>:</span>' +
                '<div style="display: flex; flex-wrap: wrap; gap: 8px;">' + checksHtml + '</div>' +
                '</div>';
            container.appendChild(row);
        };
    })();
    </script>
    <?php
}

/**
 * 5. Salvar os metadados do CPT 'localizador_hero'
 */
function cm_save_hero_finder_meta($post_id) {
    if (!isset($_POST['cm_hero_finder_nonce']) || !wp_verify_nonce($_POST['cm_hero_finder_nonce'], 'cm_hero_finder_save')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $text_keys = array(
        'badge_text', 'title', 'subtitle', 'submit_text',
        'show_helper', 'helper_text', 'helper_link_text',
        'type_enabled', 'type_label', 'type_default_label',
        'brand_enabled', 'brand_label', 'brand_default_label',
        'keyword_enabled', 'keyword_label', 'keyword_placeholder',
    );

    $options_sync = array();
    foreach ($text_keys as $k) {
        $post_key = 'cm_hf_' . $k;
        if (isset($_POST[$post_key])) {
            $val = sanitize_text_field(wp_unslash($_POST[$post_key]));
            update_post_meta($post_id, '_cm_hf_' . $k, wp_slash($val));
            $options_sync[$k] = $val;
        }
    }

    // Tipos de Máquina
    $machine_types = array();
    if (isset($_POST['cm_hf_type_opt_label']) && is_array($_POST['cm_hf_type_opt_label'])) {
        foreach ($_POST['cm_hf_type_opt_label'] as $i => $lbl) {
            $clean_lbl = cm_hf_fix_unicode_string(sanitize_text_field(wp_unslash($lbl)));
            $clean_val = isset($_POST['cm_hf_type_opt_value'][$i]) ? cm_hf_fix_unicode_string(sanitize_text_field(wp_unslash($_POST['cm_hf_type_opt_value'][$i]))) : '';
            $clean_cat = isset($_POST['cm_hf_type_opt_cat'][$i]) ? sanitize_text_field(wp_unslash($_POST['cm_hf_type_opt_cat'][$i])) : '';
            if ($clean_lbl !== '' || $clean_val !== '') {
                $machine_types[] = array(
                    'label'         => $clean_lbl ?: $clean_val,
                    'value'         => $clean_val ?: $clean_lbl,
                    'category_slug' => $clean_cat,
                );
            }
        }
    }
    $types_json = wp_json_encode($machine_types, JSON_UNESCAPED_UNICODE);
    update_post_meta($post_id, '_cm_hf_machine_types_json', wp_slash($types_json));
    $options_sync['machine_types'] = $machine_types;

    // Marcas / Montadoras
    $brands = array();
    if (isset($_POST['cm_hf_brand_opt_label']) && is_array($_POST['cm_hf_brand_opt_label'])) {
        $row_indices = isset($_POST['cm_hf_brand_row_idx']) && is_array($_POST['cm_hf_brand_row_idx']) ? $_POST['cm_hf_brand_row_idx'] : array();
        $brand_types_post = isset($_POST['cm_hf_brand_types']) && is_array($_POST['cm_hf_brand_types']) ? $_POST['cm_hf_brand_types'] : array();
        foreach ($_POST['cm_hf_brand_opt_label'] as $i => $lbl) {
            $clean_lbl = cm_hf_fix_unicode_string(sanitize_text_field(wp_unslash($lbl)));
            $clean_val = isset($_POST['cm_hf_brand_opt_value'][$i]) ? cm_hf_fix_unicode_string(sanitize_text_field(wp_unslash($_POST['cm_hf_brand_opt_value'][$i]))) : '';
            $clean_cat = isset($_POST['cm_hf_brand_opt_cat'][$i]) ? sanitize_text_field(wp_unslash($_POST['cm_hf_brand_opt_cat'][$i])) : '';
            $row_idx   = isset($row_indices[$i]) ? $row_indices[$i] : $i;
            $raw_types = isset($brand_types_post[$row_idx]) && is_array($brand_types_post[$row_idx]) ? $brand_types_post[$row_idx] : array();
            $clean_types = array();
            foreach ($raw_types as $rt) {
                $ct = cm_hf_fix_unicode_string(sanitize_text_field(wp_unslash($rt)));
                if ($ct !== '') {
                    $clean_types[] = $ct;
                }
            }
            if ($clean_lbl !== '' || $clean_val !== '') {
                $brands[] = array(
                    'label'         => $clean_lbl ?: $clean_val,
                    'value'         => $clean_val ?: $clean_lbl,
                    'category_slug' => $clean_cat,
                    'machine_types' => $clean_types,
                );
            }
        }
    }
    $brands_json = wp_json_encode($brands, JSON_UNESCAPED_UNICODE);
    update_post_meta($post_id, '_cm_hf_brands_json', wp_slash($brands_json));
    $options_sync['brands'] = $brands;

    update_option('cm_hero_finder_config_data', $options_sync);
}
add_action('save_post_localizador_hero', 'cm_save_hero_finder_meta');

/**
 * 6. Garante criação automática da publicação padrão do CPT 'localizador_hero'
 */
function cm_ensure_default_hero_finder_post() {
    if (get_option('com_maquinas_hero_finder_initialized_v1')) {
        return;
    }

    $existing = get_posts(array(
        'post_type'      => 'localizador_hero',
        'post_status'    => 'any',
        'posts_per_page' => 1,
    ));

    if (empty($existing)) {
        $post_id = wp_insert_post(array(
            'post_title'     => 'Localizador Rápido de Peças (Hero Principal)',
            'post_status'    => 'publish',
            'post_type'      => 'localizador_hero',
            'comment_status' => 'closed',
            'ping_status'    => 'closed',
        ));

        if ($post_id && !is_wp_error($post_id)) {
            $defaults = cm_get_default_hero_finder_config();
            foreach ($defaults as $k => $v) {
                if ($k === 'machine_types') {
                    update_post_meta($post_id, '_cm_hf_machine_types_json', wp_slash(wp_json_encode($v, JSON_UNESCAPED_UNICODE)));
                } elseif ($k === 'brands') {
                    update_post_meta($post_id, '_cm_hf_brands_json', wp_slash(wp_json_encode($v, JSON_UNESCAPED_UNICODE)));
                } else {
                    update_post_meta($post_id, '_cm_hf_' . $k, wp_slash($v));
                }
            }
        }
    }

    update_option('com_maquinas_hero_finder_initialized_v1', '1');
}
add_action('init', 'cm_ensure_default_hero_finder_post', 20);
