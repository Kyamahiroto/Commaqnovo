<?php
/**
 * Template Name: Catálogo de Peças Completo
 *
 * @package Com_Maquinas
 */

get_header();

// Parâmetros de URL para filtros iniciais
$url_cat   = isset($_GET['categoria_peca']) ? sanitize_text_field(wp_unslash($_GET['categoria_peca'])) : (isset($_GET['categoria']) ? sanitize_text_field(wp_unslash($_GET['categoria'])) : 'all');
$url_tipo  = isset($_GET['tipo_equipamento']) ? sanitize_text_field(wp_unslash($_GET['tipo_equipamento'])) : '';
$url_marca = isset($_GET['montadora']) ? sanitize_text_field(wp_unslash($_GET['montadora'])) : (isset($_GET['marca']) ? sanitize_text_field(wp_unslash($_GET['marca'])) : '');
$url_busca = isset($_GET['q']) ? sanitize_text_field(wp_unslash($_GET['q'])) : (isset($_GET['busca']) ? sanitize_text_field(wp_unslash($_GET['busca'])) : (isset($_GET['s']) ? sanitize_text_field(wp_unslash($_GET['s'])) : ''));

// Resolver associação de categoria configurada no CPT 'localizador_hero'
if (($url_cat === 'all' || $url_cat === '') && function_exists('cm_get_hero_finder_config')) {
    $hf_cfg = cm_get_hero_finder_config();
    if (!empty($url_tipo) && !empty($hf_cfg['machine_types'])) {
        foreach ($hf_cfg['machine_types'] as $t_cfg) {
            if (strtolower($t_cfg['value']) === strtolower($url_tipo) && !empty($t_cfg['category_slug'])) {
                $url_cat = sanitize_text_field($t_cfg['category_slug']);
                break;
            }
        }
    } elseif (!empty($url_marca) && !empty($hf_cfg['brands'])) {
        foreach ($hf_cfg['brands'] as $b_cfg) {
            if (strtolower($b_cfg['value']) === strtolower($url_marca) && !empty($b_cfg['category_slug'])) {
                $url_cat = sanitize_text_field($b_cfg['category_slug']);
                break;
            }
        }
    }
}

$whatsapp = function_exists('cm_get_config') ? cm_get_config('whatsapp', '556536261010') : '556536261010';
$link_catalogo = function_exists('cm_get_config') ? cm_get_config('link_catalogo', get_template_directory_uri() . '/assets/catalogo-commaquinas-2026.pdf') : get_template_directory_uri() . '/assets/catalogo-commaquinas-2026.pdf';
?>

<main class="min-h-screen bg-slate-50 py-8 sm:py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        
        <!-- Breadcrumb & Top Bar -->
        <div class="mb-6 pb-4 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2 text-xs text-slate-500 font-medium">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="hover:text-amber-600 font-bold transition-colors">
                    Início
                </a>
                <span>/</span>
                <span class="text-slate-900 font-bold">Catálogo Completo</span>
                <span class="bg-amber-100 text-amber-900 text-[10px] font-black px-2 py-0.5 rounded-full border border-amber-300">
                    +560 itens cadastrados
                </span>
            </div>

            <div class="flex items-center gap-2">
                <a 
                    href="<?php echo esc_url($link_catalogo); ?>" 
                    download="catalogo-commaquinas-2026.pdf" 
                    class="inline-flex items-center gap-1.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs px-3.5 py-2 rounded-xl transition-all shadow-xs"
                    title="Baixar Catálogo Geral em PDF"
                >
                    <i data-lucide="file-text" class="w-3.5 h-3.5"></i>
                    <span>Baixar Catálogo em PDF</span>
                </a>

                <a 
                    href="<?php echo esc_url(home_url('/')); ?>" 
                    class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-700 hover:text-slate-950 bg-white hover:bg-slate-100 border border-slate-300 px-3.5 py-2 rounded-xl transition-all shadow-xs"
                >
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5 text-amber-600"></i>
                    <span>Voltar à Página Inicial</span>
                </a>
            </div>
        </div>

        <!-- Page Header & Title -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-6 border-b border-slate-200">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                    <span class="text-xs font-bold text-amber-600 uppercase tracking-wider">
                        Catálogo Técnico com Part Number
                    </span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mt-1">
                    Peças de Reposição &amp; Máquinas em Estoque
                </h1>
                <p class="text-xs sm:text-sm text-slate-600 mt-1">
                    Consulte especificações técnicas, compatibilidade por modelo de máquina e solicite cotação instantânea.
                </p>
            </div>

            <!-- View Mode Switcher & In-Stock Filter -->
            <div class="flex flex-wrap items-center gap-2 sm:gap-2.5">
                <button
                    type="button"
                    id="btn-stock-filter"
                    onclick="toggleStockFilter()"
                    class="text-xs font-semibold px-3 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 hover:bg-slate-100 transition-colors flex items-center gap-1.5 cursor-pointer"
                >
                    <i data-lucide="check-circle" class="w-3.5 h-3.5 text-slate-400" id="stock-icon"></i>
                    <span>Apenas Pronta Entrega</span>
                </button>

                <div class="flex items-center bg-white border border-slate-300 rounded-lg p-1 text-slate-600">
                    <button
                        type="button"
                        id="btn-view-list"
                        onclick="switchViewMode('list')"
                        class="p-1.5 rounded bg-amber-500 text-slate-950 font-bold transition-colors cursor-pointer"
                        title="Visualização em Lista"
                    >
                        <i data-lucide="list" class="w-4 h-4"></i>
                    </button>
                    <button
                        type="button"
                        id="btn-view-grid"
                        onclick="switchViewMode('grid')"
                        class="p-1.5 rounded hover:text-slate-900 transition-colors cursor-pointer"
                        title="Visualização em Grade"
                    >
                        <i data-lucide="layout-grid" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Search Input Bar -->
        <div class="mt-6 bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <div class="relative w-full">
                <input 
                    type="text" 
                    id="catalog-search-input"
                    value="<?php echo esc_attr($url_busca); ?>"
                    onkeyup="onCatalogSearchChange(this.value)"
                    placeholder="O que você está procurando? (Nome, Part Number, Modelo da máquina ou código OEM...)"
                    class="w-full bg-slate-50 border border-slate-300 rounded-xl pl-10 pr-10 py-3 text-sm text-slate-900 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:bg-white transition-all shadow-inner"
                />
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-4"></i>
                <button 
                    type="button"
                    id="btn-clear-search"
                    onclick="clearCatalogSearch()"
                    class="hidden absolute right-3 top-3 text-xs bg-slate-200 hover:bg-slate-300 text-slate-600 rounded-full w-6 h-6 flex items-center justify-center cursor-pointer"
                >
                    ✕
                </button>
            </div>
        </div>

        <!-- Categories Horizontal Filter Tabs -->
        <div class="mt-4 overflow-x-auto pb-2 scrollbar-none">
            <div class="flex items-center gap-2 min-w-max text-xs" id="category-tabs-container">
                <?php
                $cat_tabs = array(
                    array('id' => 'all', 'label' => 'Todas as Peças (+560)'),
                    array('id' => 'pas-carregadeiras', 'label' => 'Pás Carregadeiras'),
                    array('id' => 'empilhadeiras', 'label' => 'Empilhadeiras'),
                    array('id' => 'motor', 'label' => 'Motor'),
                    array('id' => 'transmissao', 'label' => 'Transmissão'),
                    array('id' => 'rolamentos', 'label' => 'Rolamentos'),
                    array('id' => 'filtros', 'label' => 'Filtros'),
                    array('id' => 'sistema-de-freio', 'label' => 'Freios'),
                    array('id' => 'sistema-hidraulico', 'label' => 'Hidráulica'),
                    array('id' => 'material-rodante', 'label' => 'Material Rodante'),
                    array('id' => 'fps', 'label' => 'Dentes e Cantos (FPS)'),
                    array('id' => 'diferencial', 'label' => 'Diferencial'),
                    array('id' => 'sistema-eletrico', 'label' => 'Elétrica'),
                );

                foreach ($cat_tabs as $tab) :
                    $is_active = ($url_cat === $tab['id']) || ($url_cat === '' && $tab['id'] === 'all');
                ?>
                    <button
                        type="button"
                        onclick="setCatalogCategory('<?php echo esc_js($tab['id']); ?>')"
                        data-cat-id="<?php echo esc_attr($tab['id']); ?>"
                        class="cat-tab-btn px-3.5 py-2 rounded-xl text-xs font-semibold transition-all whitespace-nowrap cursor-pointer <?php echo $is_active ? 'bg-slate-900 text-amber-400 font-bold shadow-sm ring-1 ring-slate-800' : 'bg-white text-slate-700 hover:bg-slate-200 border border-slate-200'; ?>"
                    >
                        <?php echo esc_html($tab['label']); ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Brands Horizontal Filter Pills -->
        <div class="mt-2 overflow-x-auto pb-2 scrollbar-none">
            <div class="flex items-center gap-2 min-w-max text-xs" id="brand-pills-container">
                <span class="text-slate-500 font-bold uppercase text-[10px] pl-1 pr-1 tracking-wider flex items-center gap-1">
                    <i data-lucide="tag" class="w-3 h-3 text-slate-400"></i> Marca:
                </span>
                <button
                    type="button"
                    onclick="setCatalogBrand('')"
                    data-brand=""
                    class="brand-pill-btn px-3 py-1 rounded-full text-xs font-medium transition-colors cursor-pointer <?php echo empty($url_marca) ? 'bg-amber-500 text-slate-950 font-bold' : 'bg-slate-200/80 text-slate-700 hover:bg-slate-300'; ?>"
                >
                    Todas
                </button>
                <?php
                $brands_list = array(
                    'COMMAQ', 'Hyundai', 'Case Construction', 'New Holland', 'SDLG', 
                    'John Deere', 'XCMG', 'LiuGong', 'Changlin', 'Clark', 'Hangcha', 
                    'Heli', 'Caterpillar', 'Komatsu', 'Volvo CE', 'JCB', 'Multimarcas'
                );
                foreach ($brands_list as $b) :
                    $is_b_active = ($url_marca === $b);
                ?>
                    <button
                        type="button"
                        onclick="setCatalogBrand('<?php echo esc_js($b); ?>')"
                        data-brand="<?php echo esc_attr(strtolower($b)); ?>"
                        class="brand-pill-btn px-3 py-1 rounded-full text-xs font-medium transition-colors cursor-pointer <?php echo $is_b_active ? 'bg-amber-500 text-slate-950 font-bold shadow-xs' : 'bg-white border border-slate-200 text-slate-700 hover:border-slate-400'; ?>"
                    >
                        <?php echo esc_html($b); ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Counter & Reset Active Filters Bar -->
        <div class="mt-4 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-600 bg-white p-3 rounded-xl border border-slate-200">
            <div class="flex items-center gap-2">
                <span class="font-bold text-slate-900" id="catalog-counter-text">
                    Carregando produtos...
                </span>
                <span id="active-filters-badge" class="hidden text-amber-800 bg-amber-100 font-bold px-2 py-0.5 rounded text-[11px]">
                    Filtros ativos
                </span>
            </div>

            <button
                type="button"
                id="btn-reset-all-filters"
                onclick="resetAllCatalogFilters()"
                class="hidden items-center gap-1 text-amber-700 hover:text-amber-800 font-bold cursor-pointer"
            >
                <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                <span>Limpar todos os filtros</span>
            </button>
        </div>

        <!-- Empty State -->
        <div id="catalog-empty-state" class="hidden mt-10 bg-white rounded-2xl border border-slate-200 p-8 sm:p-12 text-center max-w-lg mx-auto">
            <div class="w-14 h-14 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center mx-auto mb-4">
                <i data-lucide="search" class="w-6 h-6"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-900">
                Nenhuma peça encontrada com esses filtros
            </h3>
            <p class="text-xs text-slate-600 mt-2 mb-6">
                Nosso estoque conta com mais de 35.000 itens físicos que podem não estar listados no catálogo online. Fale diretamente com nossa mesa técnica via WhatsApp!
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                <button
                    type="button"
                    onclick="resetAllCatalogFilters()"
                    class="w-full sm:w-auto px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-800 font-semibold rounded-lg text-xs cursor-pointer"
                >
                    Limpar Filtros
                </button>
                <a
                    href="https://wa.me/<?php echo esc_attr($whatsapp); ?>?text=Ol%C3%A1!%20Procuro%20uma%20pe%C3%A7a%20espec%C3%ADfica%20no%20estoque."
                    target="_blank"
                    rel="noopener noreferrer"
                    class="w-full sm:w-auto px-4 py-2 bg-emerald-600 hover:bg-emerald-500 text-white font-bold rounded-lg text-xs flex items-center justify-center gap-2"
                >
                    <i data-lucide="message-square" class="w-3.5 h-3.5"></i>
                    <span>Consultar Vendedor no WhatsApp</span>
                </a>
            </div>
        </div>

        <!-- PRODUCTS LIST VIEW (DEFAULT VIEW) -->
        <div id="catalog-list-view" class="mt-6 space-y-3">
            <?php
            // Query WordPress CPT 'peca' ou fallback mock
            $q_args = array(
                'post_type'      => array('peca', 'product'),
                'posts_per_page' => 150,
                'orderby'        => 'date',
                'order'          => 'DESC'
            );
            $c_query = new WP_Query($q_args);

            if ($c_query->have_posts()) :
                while ($c_query->have_posts()) : $c_query->the_post();
                    $p_id = get_the_ID();
                    $p_name = get_the_title();
                    $pn = get_post_meta($p_id, '_cm_part_number', true) ?: (get_post_meta($p_id, 'part_number', true) ?: 'OEM-REF');
                    $p_brand = get_post_meta($p_id, '_cm_brand', true) ?: (get_post_meta($p_id, 'marca', true) ?: 'Multimarcas');
                    $custom_img = get_post_meta($p_id, '_cm_image_url', true);
                    $cat_terms = get_the_terms($p_id, 'categoria_peca');
                    $cat_slug = !empty($cat_terms) && !is_wp_error($cat_terms) ? $cat_terms[0]->slug : 'pecas';
                    $cat_name = !empty($cat_terms) && !is_wp_error($cat_terms) ? $cat_terms[0]->name : 'Peças Pesadas';
                    $tipo_terms = get_the_terms($p_id, 'tipo_equipamento');
                    $tipo_slugs = !empty($tipo_terms) && !is_wp_error($tipo_terms) ? implode(',', wp_list_pluck($tipo_terms, 'slug')) . ',' . implode(',', wp_list_pluck($tipo_terms, 'name')) : '';
                    $montadora_terms = get_the_terms($p_id, 'montadora');
                    if ($p_brand === 'Multimarcas' && !empty($montadora_terms) && !is_wp_error($montadora_terms)) {
                        $p_brand = $montadora_terms[0]->name;
                    }
                    
                    $cat_fallback = function_exists('com_maquinas_get_category_fallback_image') 
                        ? com_maquinas_get_category_fallback_image($cat_slug) 
                        : 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=600&q=80';
                    if (!empty($custom_img) && strpos($custom_img, 'assets/') === 0) {
                        $custom_img = get_template_directory_uri() . '/' . ltrim($custom_img, '/');
                    } elseif (!empty($custom_img) && function_exists('cm_resolve_site_media_url')) {
                        $custom_img = cm_resolve_site_media_url($custom_img, $cat_fallback);
                    }
                    $p_thumb = has_post_thumbnail() ? get_the_post_thumbnail_url($p_id, 'medium') : ($custom_img ? $custom_img : $cat_fallback);
                    $p_modelos = get_post_meta($p_id, '_cm_modelos_aplicacao', true);
                    $p_excerpt_clean = wp_strip_all_tags(get_the_excerpt());
                    $p_desc_attr = strtolower(trim($p_excerpt_clean . ' ' . $p_modelos . ' ' . $cat_name));
            ?>
                <div 
                    class="catalog-item-card bg-white rounded-xl border border-slate-200 hover:border-amber-400 p-4 sm:p-5 flex flex-col md:flex-row items-start md:items-center justify-between gap-4 transition-all shadow-xs"
                    data-id="<?php echo esc_attr($p_id); ?>"
                    data-name="<?php echo esc_attr(strtolower($p_name)); ?>"
                    data-pn="<?php echo esc_attr(strtolower($pn)); ?>"
                    data-brand="<?php echo esc_attr(strtolower($p_brand)); ?>"
                    data-cat="<?php echo esc_attr(strtolower($cat_slug)); ?>"
                    data-tipo="<?php echo esc_attr(strtolower($tipo_slugs)); ?>"
                    data-desc="<?php echo esc_attr($p_desc_attr); ?>"
                    data-stock="true"
                >
                    <div class="flex items-center gap-4 w-full md:w-auto">
                        <img 
                            src="<?php echo esc_url($p_thumb); ?>" 
                            alt="<?php echo esc_attr($p_name); ?>" 
                            class="w-20 h-20 sm:w-24 sm:h-24 object-cover rounded-lg border border-slate-200 shrink-0"
                            loading="lazy"
                            onerror="if(this.src!=='<?php echo esc_js($cat_fallback); ?>')this.src='<?php echo esc_js($cat_fallback); ?>';"
                        />
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-2 mb-1">
                                <span class="font-mono font-bold text-xs bg-amber-100 text-amber-900 px-2 py-0.5 rounded border border-amber-300">
                                    P/N: <?php echo esc_html($pn); ?>
                                </span>
                                <span class="text-xs font-bold text-slate-700 bg-slate-100 px-2 py-0.5 rounded">
                                    <?php echo esc_html($p_brand); ?>
                                </span>
                                <span class="text-xs text-emerald-600 font-semibold flex items-center gap-1">
                                    <i data-lucide="check" class="w-3 h-3"></i> Pronta Entrega
                                </span>
                            </div>
                            <h3 class="font-bold text-base text-slate-900 hover:text-amber-600 transition-colors cursor-pointer">
                                <?php echo esc_html($p_name); ?>
                            </h3>
                            <p class="text-xs text-slate-500 mt-0.5 line-clamp-1">
                                <?php echo esc_html(wp_trim_words(get_the_excerpt(), 18)); ?>
                            </p>
                            <div class="flex flex-wrap gap-1 mt-2">
                                <span class="text-[10px] bg-slate-100 text-slate-600 px-2 py-0.5 rounded font-medium">
                                    <?php echo esc_html($cat_name); ?>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap sm:flex-nowrap items-center gap-2 w-full md:w-auto shrink-0 pt-2 md:pt-0 border-t md:border-t-0 border-slate-100">
                        <a 
                            href="https://wa.me/<?php echo esc_attr($whatsapp); ?>?text=Ol%C3%A1%20COMMAQ!%20Gostaria%20de%20cota%C3%A7%C3%A3o%20para%20o%20item:%20<?php echo rawurlencode($p_name); ?>%20(PN:%20<?php echo rawurlencode($pn); ?>)." 
                            target="_blank" 
                            rel="noopener noreferrer" 
                            class="flex-1 sm:flex-none px-3.5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold transition-colors flex items-center justify-center gap-1 shadow-xs"
                        >
                            <i data-lucide="message-square" class="w-3.5 h-3.5"></i>
                            <span>Cotar WhatsApp</span>
                        </a>

                        <button 
                            type="button"
                            onclick="addToQuote('<?php echo esc_js($p_id); ?>', '<?php echo esc_js($p_name); ?>', '<?php echo esc_js($pn); ?>', '<?php echo esc_js($p_brand); ?>', 'Sob Consulta')" 
                            class="flex-1 sm:flex-none px-4 py-2 rounded-lg text-xs font-bold bg-amber-500 hover:bg-amber-400 text-slate-950 transition-colors flex items-center justify-center gap-1.5 cursor-pointer shadow-xs"
                        >
                            <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
                            <span>Adicionar à Cotação</span>
                        </button>
                    </div>
                </div>
            <?php
                endwhile;
                wp_reset_postdata();
            else :
                // Mock products se o WP não possuir peças ainda
                include locate_template('inc/mock-catalog-items.php');
            endif;
            ?>
        </div>

        <!-- PRODUCTS GRID VIEW (Hidden by default, shown when user clicks Grid view) -->
        <div id="catalog-grid-view" class="hidden mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
            <!-- As mesmíssimas peças serão duplicadas ou re-renderizadas via CSS flex/grid switcher -->
        </div>

        <!-- Pagination Controls -->
        <div class="mt-10 pt-6 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="text-xs text-slate-600">
                <span id="pagination-status-text">Exibindo catálogo completo de peças e maquinários</span>
            </div>

            <div class="flex items-center gap-2">
                <span class="text-xs text-slate-500 font-semibold">Exibir na Lista:</span>
                <button type="button" onclick="setItemsLimit(24)" class="limit-btn px-2.5 py-1 rounded text-xs font-bold bg-white border border-slate-200 text-slate-700 cursor-pointer">24</button>
                <button type="button" onclick="setItemsLimit(48)" class="limit-btn px-2.5 py-1 rounded text-xs font-bold bg-white border border-slate-200 text-slate-700 cursor-pointer">48</button>
                <button type="button" onclick="setItemsLimit(96)" class="limit-btn px-2.5 py-1 rounded text-xs font-bold bg-white border border-slate-200 text-slate-700 cursor-pointer">96</button>
                <button type="button" onclick="setItemsLimit(9999)" class="limit-btn px-2.5 py-1 rounded text-xs font-bold bg-amber-500 text-slate-950 cursor-pointer">Todos os Produtos (+560)</button>
            </div>
        </div>

    </div>
</main>

<script>
// Catalog Client State
var currentCat = '<?php echo esc_js($url_cat); ?>' || 'all';
var currentTipo = '<?php echo esc_js(strtolower($url_tipo)); ?>' || '';
var currentBrand = '<?php echo esc_js(strtolower($url_marca)); ?>' || '';
var currentSearch = '<?php echo esc_js(strtolower($url_busca)); ?>' || '';
var onlyInStock = false;
var currentLimit = 9999;
var viewMode = 'list';

function updateCatalogFilterView() {
    var cards = document.querySelectorAll('.catalog-item-card');
    var visibleCount = 0;
    var searchVal = currentSearch.toLowerCase().trim();
    var searchTokens = searchVal ? searchVal.split(/\s+/).filter(Boolean) : [];

    cards.forEach(function(card) {
        var cardName = (card.getAttribute('data-name') || '').toLowerCase();
        var cardPn = (card.getAttribute('data-pn') || '').toLowerCase();
        var cardBrand = (card.getAttribute('data-brand') || '').toLowerCase();
        var cardCat = (card.getAttribute('data-cat') || '').toLowerCase();
        var cardTipo = (card.getAttribute('data-tipo') || '').toLowerCase();
        var cardDesc = (card.getAttribute('data-desc') || '').toLowerCase();
        var searchableBlob = cardName + ' ' + cardPn + ' ' + cardBrand + ' ' + cardCat + ' ' + cardTipo + ' ' + cardDesc;

        var cardStock = card.getAttribute('data-stock') || 'true';
        var matchesCat = (currentCat === 'all' || currentCat === '' || cardCat.indexOf(currentCat) > -1);
        var matchesBrand = (currentBrand === '' || cardBrand.indexOf(currentBrand) > -1 || cardName.indexOf(currentBrand) > -1);
        var matchesTipo = (currentTipo === '' || (currentCat !== 'all' && currentCat !== '') || cardTipo.indexOf(currentTipo) > -1 || cardName.indexOf(currentTipo) > -1 || cardCat.indexOf(currentTipo) > -1);
        var matchesSearch = (searchTokens.length === 0 || searchTokens.every(function(tok) {
            return searchableBlob.indexOf(tok) > -1;
        }));
        var matchesStock = !onlyInStock || cardStock === 'true';

        if (matchesCat && matchesBrand && matchesTipo && matchesSearch && matchesStock) {
            visibleCount++;
            if (visibleCount <= currentLimit) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        } else {
            card.style.display = 'none';
        }
    });

    // Update Counter
    var counterEl = document.getElementById('catalog-counter-text');
    if (counterEl) {
        counterEl.innerText = visibleCount + (visibleCount === 1 ? ' peça encontrada' : ' peças encontradas no catálogo');
    }

    // Toggle Empty State
    var emptyEl = document.getElementById('catalog-empty-state');
    if (emptyEl) {
        emptyEl.style.display = visibleCount === 0 ? 'block' : 'none';
    }

    // Toggle Active Filters Indicator
    var hasActiveFilters = (currentCat !== 'all' && currentCat !== '') || currentTipo !== '' || currentBrand !== '' || searchVal !== '';
    var badgeEl = document.getElementById('active-filters-badge');
    var resetBtn = document.getElementById('btn-reset-all-filters');
    if (badgeEl) badgeEl.style.display = hasActiveFilters ? 'inline-block' : 'none';
    if (resetBtn) resetBtn.style.display = hasActiveFilters ? 'inline-flex' : 'none';

    // Toggle Clear button in search
    var clearBtn = document.getElementById('btn-clear-search');
    if (clearBtn) clearBtn.style.display = searchVal !== '' ? 'flex' : 'none';

    // Update Category Tabs Active State
    document.querySelectorAll('.cat-tab-btn').forEach(function(btn) {
        var catId = btn.getAttribute('data-cat-id');
        if (catId === currentCat || (currentCat === '' && catId === 'all')) {
            btn.className = 'cat-tab-btn px-3.5 py-2 rounded-xl text-xs font-bold transition-all whitespace-nowrap cursor-pointer bg-slate-900 text-amber-400 shadow-sm ring-1 ring-slate-800';
        } else {
            btn.className = 'cat-tab-btn px-3.5 py-2 rounded-xl text-xs font-semibold transition-all whitespace-nowrap cursor-pointer bg-white text-slate-700 hover:bg-slate-200 border border-slate-200';
        }
    });

    // Update Brand Pills Active State
    document.querySelectorAll('.brand-pill-btn').forEach(function(btn) {
        var b = btn.getAttribute('data-brand') || '';
        if (b === currentBrand) {
            btn.className = 'brand-pill-btn px-3 py-1 rounded-full text-xs font-bold transition-colors cursor-pointer bg-amber-500 text-slate-950 shadow-xs';
        } else {
            btn.className = 'brand-pill-btn px-3 py-1 rounded-full text-xs font-medium transition-colors cursor-pointer bg-white border border-slate-200 text-slate-700 hover:border-slate-400';
        }
    });
}

function onCatalogSearchChange(val) {
    currentSearch = val;
    updateCatalogFilterView();
}

function clearCatalogSearch() {
    var input = document.getElementById('catalog-search-input');
    if (input) input.value = '';
    currentSearch = '';
    updateCatalogFilterView();
}

function setCatalogCategory(catId) {
    currentCat = catId;
    updateCatalogFilterView();
    // Update browser URL without reload for shareability
    if (history.pushState) {
        var newurl = window.location.protocol + "//" + window.location.host + window.location.pathname + (catId !== 'all' ? '?categoria_peca=' + encodeURIComponent(catId) : '');
        window.history.pushState({path:newurl},'',newurl);
    }
}

function setCatalogBrand(brand) {
    currentBrand = (brand || '').toLowerCase();
    updateCatalogFilterView();
}

function toggleStockFilter() {
    onlyInStock = !onlyInStock;
    var btn = document.getElementById('btn-stock-filter');
    var icon = document.getElementById('stock-icon');
    if (onlyInStock) {
        btn.classList.add('bg-emerald-50', 'border-emerald-300', 'text-emerald-800');
        btn.classList.remove('bg-white', 'text-slate-700');
        if (icon) icon.classList.add('text-emerald-600');
    } else {
        btn.classList.remove('bg-emerald-50', 'border-emerald-300', 'text-emerald-800');
        btn.classList.add('bg-white', 'text-slate-700');
        if (icon) icon.classList.remove('text-emerald-600');
    }
    updateCatalogFilterView();
}

function switchViewMode(mode) {
    viewMode = mode;
    var listContainer = document.getElementById('catalog-list-view');
    var btnList = document.getElementById('btn-view-list');
    var btnGrid = document.getElementById('btn-view-grid');

    if (mode === 'grid') {
        if (listContainer) {
            listContainer.className = 'mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5';
        }
        btnGrid.className = 'p-1.5 rounded bg-amber-500 text-slate-950 font-bold transition-colors cursor-pointer';
        btnList.className = 'p-1.5 rounded hover:text-slate-900 transition-colors cursor-pointer text-slate-600';
    } else {
        if (listContainer) {
            listContainer.className = 'mt-6 space-y-3';
        }
        btnList.className = 'p-1.5 rounded bg-amber-500 text-slate-950 font-bold transition-colors cursor-pointer';
        btnGrid.className = 'p-1.5 rounded hover:text-slate-900 transition-colors cursor-pointer text-slate-600';
    }
}

function setItemsLimit(limit) {
    currentLimit = limit;
    updateCatalogFilterView();
}

function resetAllCatalogFilters() {
    currentCat = 'all';
    currentTipo = '';
    currentBrand = '';
    currentSearch = '';
    onlyInStock = false;
    var input = document.getElementById('catalog-search-input');
    if (input) input.value = '';
    updateCatalogFilterView();
}

// Initial Run on Page Load
document.addEventListener('DOMContentLoaded', function() {
    updateCatalogFilterView();
});
</script>

<?php
get_footer();
