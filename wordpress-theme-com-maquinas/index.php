<?php
/**
 * Main Template File (Home / Front-page) for Com Máquinas WordPress Theme
 *
 * @package Com_Maquinas
 */

get_header();

$whatsapp = function_exists('cm_get_site_content') ? cm_get_site_content('header', 'whatsapp', '556536261010') : '556536261010';
$hero_bg_banner = function_exists('cm_get_site_content') ? cm_get_site_content('hero', 'bg_banner', get_template_directory_uri() . '/assets/images/hero-banner-maquinas.jpg') : get_template_directory_uri() . '/assets/images/hero-banner-maquinas.jpg';
$hero_top_badge = function_exists('cm_get_site_content') ? cm_get_site_content('hero', 'top_badge', 'COMMAQ · MÁQUINAS CHINESAS & PEÇAS DE REPOSIÇÃO') : 'COMMAQ · MÁQUINAS CHINESAS & PEÇAS DE REPOSIÇÃO';
$hero_title_main = function_exists('cm_get_site_content') ? cm_get_site_content('hero', 'title_main', 'Máquinas Chinesas &') : 'Máquinas Chinesas &';
$hero_title_hl = function_exists('cm_get_site_content') ? cm_get_site_content('hero', 'title_hl', 'Peças de Reposição') : 'Peças de Reposição';
$hero_description = function_exists('cm_get_site_content') ? cm_get_site_content('hero', 'description', 'A Centro Oeste Máquinas trabalha com peças e componentes para máquinas chinesas, com soluções para pá carregadeiras, empilhadeiras nacionais e importadas. Qualidade, disponibilidade e suporte para sua máquina não parar.') : 'A Centro Oeste Máquinas trabalha com peças e componentes para máquinas chinesas, com soluções para pá carregadeiras, empilhadeiras nacionais e importadas. Qualidade, disponibilidade e suporte para sua máquina não parar.';
$hero_btn_catalog = function_exists('cm_get_site_content') ? cm_get_site_content('hero', 'btn_catalog', 'Navegar no Catálogo') : 'Navegar no Catálogo';
?>

<!-- Hero Section with Machine Finder & Background Banner (Vibrant & Clearly Visible) -->
<section class="relative bg-slate-950 text-white overflow-hidden py-16 sm:py-24 border-b border-slate-800">
    <!-- Hero Background Banner: Heavy Machinery photo clearly visible behind balanced gradient -->
    <div class="absolute inset-0 z-0 opacity-45 bg-cover bg-center transition-opacity" style="background-image: url('<?php echo esc_url($hero_bg_banner); ?>');"></div>
    <div class="absolute inset-0 z-0 bg-gradient-to-r from-slate-950/95 via-slate-950/80 to-slate-900/65"></div>
    <div class="absolute inset-0 z-0 opacity-15 bg-[radial-gradient(#f59e0b_1px,transparent_1px)] [background-size:24px_24px]"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            
            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/15 border border-amber-500/40 text-amber-300 text-xs font-bold uppercase tracking-wider backdrop-blur-xs">
                    <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                    <span><?php echo esc_html($hero_top_badge); ?></span>
                </div>

                <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black tracking-tight text-white leading-tight">
                    <?php echo esc_html($hero_title_main); ?> <br />
                    <span class="text-amber-500 drop-shadow-md">
                        <?php echo esc_html($hero_title_hl); ?>
                    </span>
                </h1>

                <p class="text-sm sm:text-base text-slate-200 max-w-2xl leading-relaxed drop-shadow-xs">
                    <?php echo esc_html($hero_description); ?>
                </p>

                <!-- Action Buttons -->
                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <a href="<?php echo esc_url(home_url('/catalogo/')); ?>" class="px-6 py-3.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-black text-xs uppercase tracking-wider transition-all shadow-lg flex items-center gap-2">
                        <i data-lucide="package" class="w-4 h-4"></i>
                        <span><?php echo esc_html($hero_btn_catalog); ?></span>
                    </a>

                    <button onclick="openChassisModal()" class="px-6 py-3.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs uppercase tracking-wider border border-slate-700 transition-all flex items-center gap-2">
                        <i data-lucide="scan" class="w-4 h-4 text-amber-400"></i>
                        <span>Cotação por Chassi / Plaqueta</span>
                    </button>
                </div>

                <!-- Live Proof Badges -->
                <div class="pt-4 grid grid-cols-3 gap-4 border-t border-slate-800/80 text-xs text-slate-400">
                    <div>
                        <span class="block text-xl font-black text-white">+35.000</span>
                        <span>Peças em Estoque</span>
                    </div>
                    <div>
                        <span class="block text-xl font-black text-white">15 Min</span>
                        <span>Tempo Médio Cotação</span>
                    </div>
                    <div>
                        <span class="block text-xl font-black text-white">100% Brasil</span>
                        <span>Envio Aéreo & Rodoviário</span>
                    </div>
                </div>
            </div>

            <!-- Quick Filter Machine Box (Editável via CPT 'localizador_hero') -->
            <?php
            $hf = function_exists('cm_get_hero_finder_config') ? cm_get_hero_finder_config() : array();
            $hf_badge = isset($hf['badge_text']) ? $hf['badge_text'] : 'Localizador Rápido';
            $hf_title = isset($hf['title']) ? $hf['title'] : 'Localizador Rápido de Peças';
            $hf_sub = isset($hf['subtitle']) ? $hf['subtitle'] : 'Busque componentes compatíveis com seu maquinário';
            $hf_btn = isset($hf['submit_text']) ? $hf['submit_text'] : 'Filtrar no Catálogo';
            $hf_show_helper = isset($hf['show_helper']) ? $hf['show_helper'] : '1';
            $hf_helper_txt = isset($hf['helper_text']) ? $hf['helper_text'] : 'Tem apenas a plaqueta ou número de série?';
            $hf_helper_link = isset($hf['helper_link_text']) ? $hf['helper_link_text'] : 'Cotação por Plaqueta';

            $hf_type_enabled = isset($hf['type_enabled']) ? $hf['type_enabled'] : '1';
            $hf_type_label = isset($hf['type_label']) ? $hf['type_label'] : 'Tipo de Máquina:';
            $hf_type_def = isset($hf['type_default_label']) ? $hf['type_default_label'] : 'Todos os Equipamentos';
            $hf_types = isset($hf['machine_types']) && is_array($hf['machine_types']) ? $hf['machine_types'] : array();

            $hf_brand_enabled = isset($hf['brand_enabled']) ? $hf['brand_enabled'] : '1';
            $hf_brand_label = isset($hf['brand_label']) ? $hf['brand_label'] : 'Marca / Montadora:';
            $hf_brand_def = isset($hf['brand_default_label']) ? $hf['brand_default_label'] : 'Todas as Marcas';
            $hf_brands = isset($hf['brands']) && is_array($hf['brands']) ? $hf['brands'] : array();

            $hf_kw_enabled = isset($hf['keyword_enabled']) ? $hf['keyword_enabled'] : '1';
            $hf_kw_label = isset($hf['keyword_label']) ? $hf['keyword_label'] : 'Código da Peça ou Palavra-chave:';
            $hf_kw_ph = isset($hf['keyword_placeholder']) ? $hf['keyword_placeholder'] : 'Ex: 1U3352, Corrente, Bomba, Filtro...';
            ?>
            <div class="lg:col-span-5">
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8 shadow-2xl relative">
                    <?php if (!empty($hf_badge)) : ?>
                    <div class="absolute -top-3 left-6 bg-amber-500 text-slate-950 text-[11px] font-black uppercase px-3 py-1 rounded shadow tracking-wider z-10">
                        <?php echo esc_html($hf_badge); ?>
                    </div>
                    <?php endif; ?>

                    <div class="flex items-center gap-2.5 mb-5 pt-1">
                        <div class="w-9 h-9 rounded-lg bg-amber-500/20 text-amber-400 flex items-center justify-center shrink-0">
                            <i data-lucide="search" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h3 class="font-extrabold text-white text-base"><?php echo esc_html($hf_title); ?></h3>
                            <?php if (!empty($hf_sub)) : ?>
                            <p class="text-[11px] text-slate-400"><?php echo esc_html($hf_sub); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <form action="<?php echo esc_url(home_url('/catalogo/')); ?>" method="get" class="space-y-4 text-xs" id="wp-hero-finder-form">
                        <input type="hidden" name="categoria_peca" id="wp-hero-finder-cat-input" value="" />

                        <?php if ($hf_type_enabled === '1') : ?>
                        <div>
                            <label for="wp-hero-finder-type" class="block text-slate-300 font-semibold mb-1"><?php echo esc_html($hf_type_label); ?></label>
                            <select name="tipo_equipamento" id="wp-hero-finder-type" onchange="cmFilterHeroBrandsByType()" class="w-full bg-slate-950 border border-slate-700 rounded-lg p-3 text-white focus:border-amber-500 focus:outline-none">
                                <option value="" data-cat=""><?php echo esc_html($hf_type_def); ?></option>
                                <?php foreach ($hf_types as $t_opt) : 
                                    $t_lbl = isset($t_opt['label']) ? $t_opt['label'] : '';
                                    $t_val = isset($t_opt['value']) ? $t_opt['value'] : $t_lbl;
                                    $t_cat = isset($t_opt['category_slug']) ? $t_opt['category_slug'] : '';
                                ?>
                                <option value="<?php echo esc_attr($t_val); ?>" data-cat="<?php echo esc_attr($t_cat); ?>">
                                    <?php echo esc_html($t_lbl); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <?php endif; ?>

                        <?php if ($hf_brand_enabled === '1') : ?>
                        <div>
                            <label for="wp-hero-finder-brand" class="block text-slate-300 font-semibold mb-1"><?php echo esc_html($hf_brand_label); ?></label>
                            <select name="montadora" id="wp-hero-finder-brand" onchange="cmSyncHeroFinderCategory()" class="w-full bg-slate-950 border border-slate-700 rounded-lg p-3 text-white focus:border-amber-500 focus:outline-none">
                                <option value="" data-cat=""><?php echo esc_html($hf_brand_def); ?></option>
                                <?php foreach ($hf_brands as $b_opt) : 
                                    $b_lbl   = isset($b_opt['label']) ? $b_opt['label'] : '';
                                    $b_val   = isset($b_opt['value']) ? $b_opt['value'] : $b_lbl;
                                    $b_cat   = isset($b_opt['category_slug']) ? $b_opt['category_slug'] : '';
                                    $b_types = isset($b_opt['machine_types']) && is_array($b_opt['machine_types']) ? $b_opt['machine_types'] : array();
                                ?>
                                <option value="<?php echo esc_attr($b_val); ?>" data-cat="<?php echo esc_attr($b_cat); ?>" data-machine-types="<?php echo esc_attr(wp_json_encode(array_values($b_types))); ?>">
                                    <?php echo esc_html($b_lbl); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <?php endif; ?>

                        <?php if ($hf_kw_enabled === '1') : ?>
                        <div>
                            <label for="wp-hero-finder-kw" class="block text-slate-300 font-semibold mb-1"><?php echo esc_html($hf_kw_label); ?></label>
                            <input type="text" name="q" id="wp-hero-finder-kw" placeholder="<?php echo esc_attr($hf_kw_ph); ?>" class="w-full bg-slate-950 border border-slate-700 rounded-lg p-3 text-white focus:border-amber-500 focus:outline-none" />
                        </div>
                        <?php endif; ?>

                        <button type="submit" class="w-full bg-amber-500 hover:bg-amber-400 text-slate-950 font-black py-3 rounded-lg uppercase tracking-wider text-xs flex items-center justify-center gap-2 shadow-lg cursor-pointer">
                            <i data-lucide="filter" class="w-4 h-4"></i>
                            <span><?php echo esc_html($hf_btn); ?></span>
                        </button>

                        <?php if ($hf_show_helper === '1') : ?>
                        <div class="text-center pt-1">
                            <span class="text-[11px] text-slate-400">
                                <?php echo esc_html($hf_helper_txt); ?>
                                <button type="button" onclick="openChassisModal()" class="text-amber-400 hover:underline font-bold ml-1 cursor-pointer">
                                    <?php echo esc_html($hf_helper_link); ?>
                                </button>
                            </span>
                        </div>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
            <script>
            (function() {
                var cmAllHeroBrands = null;

                function snapshotHeroBrands() {
                    var brandSel = document.getElementById('wp-hero-finder-brand');
                    if (!brandSel || cmAllHeroBrands !== null) return;
                    cmAllHeroBrands = [];
                    for (var i = 0; i < brandSel.options.length; i++) {
                        var opt = brandSel.options[i];
                        var typesAttr = opt.getAttribute('data-machine-types');
                        var parsedTypes = [];
                        if (typesAttr) {
                            try {
                                var arr = JSON.parse(typesAttr);
                                if (Array.isArray(arr)) parsedTypes = arr;
                            } catch (e) {}
                        }
                        cmAllHeroBrands.push({
                            value: opt.value,
                            text: opt.text,
                            cat: opt.getAttribute('data-cat') || '',
                            types: parsedTypes
                        });
                    }
                }

                window.cmSyncHeroFinderCategory = function() {
                    var typeSel = document.getElementById('wp-hero-finder-type');
                    var brandSel = document.getElementById('wp-hero-finder-brand');
                    var catInput = document.getElementById('wp-hero-finder-cat-input');
                    if (!catInput) return;

                    var typeCat = '';
                    if (typeSel && typeSel.selectedIndex >= 0) {
                        typeCat = typeSel.options[typeSel.selectedIndex].getAttribute('data-cat') || '';
                    }
                    var brandCat = '';
                    if (brandSel && brandSel.selectedIndex >= 0) {
                        brandCat = brandSel.options[brandSel.selectedIndex].getAttribute('data-cat') || '';
                    }
                    catInput.value = typeCat || brandCat || '';
                };

                window.cmFilterHeroBrandsByType = function() {
                    snapshotHeroBrands();
                    var typeSel = document.getElementById('wp-hero-finder-type');
                    var brandSel = document.getElementById('wp-hero-finder-brand');
                    if (brandSel && Array.isArray(cmAllHeroBrands)) {
                        var selectedType = typeSel ? (typeSel.value || '').trim().toLowerCase() : '';
                        var selectedTypeLabel = (typeSel && typeSel.selectedIndex >= 0) ? (typeSel.options[typeSel.selectedIndex].text || '').trim().toLowerCase() : '';
                        var prevBrand = brandSel.value;

                        brandSel.innerHTML = '';
                        var stillValid = false;
                        var filteredBrands = [];

                        cmAllHeroBrands.forEach(function(item) {
                            if (item.value === '') {
                                var defOpt = document.createElement('option');
                                defOpt.value = '';
                                defOpt.text = item.text;
                                defOpt.setAttribute('data-cat', item.cat);
                                brandSel.appendChild(defOpt);
                                return;
                            }

                            var show = false;
                            if (!selectedType || !item.types || item.types.length === 0) {
                                show = true;
                            } else {
                                show = item.types.some(function(t) {
                                    var cleanT = String(t || '').trim().toLowerCase();
                                    return cleanT === selectedType || (selectedTypeLabel && cleanT === selectedTypeLabel);
                                });
                            }

                            if (show) {
                                filteredBrands.push(item);
                            }
                        });

                        filteredBrands.sort(function(a, b) {
                            return String(a.text || '').localeCompare(String(b.text || ''), 'pt-BR', { sensitivity: 'base' });
                        });

                        filteredBrands.forEach(function(item) {
                            var optEl = document.createElement('option');
                            optEl.value = item.value;
                            optEl.text = item.text;
                            optEl.setAttribute('data-cat', item.cat);
                            optEl.setAttribute('data-machine-types', JSON.stringify(item.types));
                            brandSel.appendChild(optEl);
                            if (item.value === prevBrand) {
                                stillValid = true;
                            }
                        });

                        brandSel.value = stillValid ? prevBrand : '';
                    }
                    window.cmSyncHeroFinderCategory();
                };

                document.addEventListener('DOMContentLoaded', function() {
                    snapshotHeroBrands();
                    window.cmFilterHeroBrandsByType();
                });
            })();
            </script>

        </div>
    </div>
</section>

<!-- Carrossel de Marcas Parceiras -->
<?php
$brands = function_exists('cm_get_partner_brands') ? cm_get_partner_brands() : array();
$brands_tag = function_exists('cm_get_site_meta') ? cm_get_site_meta('brands_tag', '') : '';
$brands_title = function_exists('cm_get_site_meta') ? cm_get_site_meta('brands_title', 'Marcas Parceiras & Linhas Atendidas') : 'Marcas Parceiras & Linhas Atendidas';
$brands_subtitle = function_exists('cm_get_site_meta') ? cm_get_site_meta('brands_subtitle', 'Peças genuínas e conjuntos de reposição para as principais fabricantes de pás carregadeiras, empilhadeiras e maquinário pesado do mercado.') : 'Peças genuínas e conjuntos de reposição para as principais fabricantes de pás carregadeiras, empilhadeiras e maquinário pesado do mercado.';
?>
<section class="bg-slate-900 border-y border-slate-800 py-10 sm:py-12 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 relative z-10">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <?php if (!empty($brands_tag) && $brands_tag !== 'Multimarcas Homologadas') : ?>
                <div class="inline-flex items-center gap-2 text-amber-400 font-bold text-xs uppercase tracking-wider mb-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                    <span><?php echo esc_html($brands_tag); ?></span>
                </div>
                <?php endif; ?>
                <h3 class="text-xl sm:text-2xl md:text-3xl font-black text-white tracking-tight">
                    <?php echo esc_html($brands_title); ?>
                </h3>
                <p class="text-slate-400 text-xs sm:text-sm mt-1 max-w-2xl leading-relaxed">
                    <?php echo esc_html($brands_subtitle); ?>
                </p>
            </div>

            <div class="flex items-center gap-2 self-end sm:self-auto shrink-0">
                <button
                    type="button"
                    onclick="document.getElementById('wp-brands-carousel').scrollBy({left: -320, behavior: 'smooth'})"
                    class="w-9 h-9 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white border border-slate-700 flex items-center justify-center transition-colors cursor-pointer shadow-sm active:scale-95"
                    aria-label="Rolar marcas para a esquerda"
                >
                    <i data-lucide="chevron-left" class="w-5 h-5"></i>
                </button>
                <button
                    type="button"
                    onclick="document.getElementById('wp-brands-carousel').scrollBy({left: 320, behavior: 'smooth'})"
                    class="w-9 h-9 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white border border-slate-700 flex items-center justify-center transition-colors cursor-pointer shadow-sm active:scale-95"
                    aria-label="Rolar marcas para a direita"
                >
                    <i data-lucide="chevron-right" class="w-5 h-5"></i>
                </button>
            </div>
        </div>

        <div 
            id="wp-brands-carousel"
            class="flex items-center gap-4 overflow-x-auto pb-4 pt-1 scroll-smooth snap-x snap-mandatory"
            style="scrollbar-width: none; -ms-overflow-style: none;"
        >
            <?php foreach ($brands as $b): ?>
            <div class="snap-start shrink-0 group">
                <div class="w-44 h-22 sm:w-48 sm:h-24 bg-white/95 hover:bg-white rounded-xl border border-slate-700/60 hover:border-amber-500/60 shadow-md p-3.5 flex flex-col items-center justify-center transition-all duration-200 group-hover:scale-105 group-hover:shadow-amber-500/10">
                    <img
                        src="<?php echo esc_url($b['logoUrl']); ?>"
                        alt="<?php echo esc_attr('Logo ' . $b['name']); ?>"
                        class="max-h-12 sm:max-h-14 max-w-[130px] sm:max-w-[140px] w-auto h-auto object-contain filter contrast-105 transition-transform duration-200"
                        loading="lazy"
                    />
                </div>
                <p class="text-[11px] text-slate-400 group-hover:text-amber-400 text-center font-medium mt-1.5 transition-colors truncate max-w-[176px]">
                    <?php echo esc_html($b['name']); ?>
                </p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Categorias em Destaque -->
<section class="py-14 bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <span class="text-amber-600 font-extrabold text-xs uppercase tracking-wider">Linhas de Reposição</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">Peças para Toda a Sua Frota Pesada</h2>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
            <?php
            $cats = array(
                array('title' => 'Material Rodante', 'desc' => 'Correntes, roletes, sapatas e rodas guia.', 'icon' => 'truck'),
                array('title' => 'Dentes & Lâminas FPS', 'desc' => 'Pontas, cantos forjados e adaptadores.', 'icon' => 'anchor'),
                array('title' => 'Sistema Hidráulico', 'desc' => 'Bombas principais, comandos e vedações.', 'icon' => 'cpu'),
                array('title' => 'Kits de Motor', 'desc' => 'Pistões, camisas, turbinas e juntas.', 'icon' => 'gauge'),
                array('title' => 'Transmissão & Freios', 'desc' => 'Discos sinterizados e engrenagens.', 'icon' => 'cog'),
                array('title' => 'Filtros & Lubrificação', 'desc' => 'Combustível, ar, hidráulico e óleos.', 'icon' => 'droplet'),
                array('title' => 'Pinos & Buchas', 'desc' => 'Aço temperado para articulações.', 'icon' => 'wrench'),
                array('title' => 'Elétrica & Sensores', 'desc' => 'Motores de partida, alternadores 24V.', 'icon' => 'zap'),
            );

            foreach ($cats as $c):
                $c_slug = 'all';
                if ($c['title'] === 'Material Rodante') $c_slug = 'rolamentos';
                elseif ($c['title'] === 'Dentes & Lâminas FPS') $c_slug = 'uso-geral';
                elseif ($c['title'] === 'Sistema Hidráulico') $c_slug = 'sistema-hidraulico';
                elseif ($c['title'] === 'Kits de Motor') $c_slug = 'motor';
                elseif ($c['title'] === 'Transmissão & Freios') $c_slug = 'transmissao';
                elseif ($c['title'] === 'Filtros & Lubrificação') $c_slug = 'filtros';
                elseif ($c['title'] === 'Pinos & Buchas') $c_slug = 'juntas-e-calcos';
                elseif ($c['title'] === 'Elétrica & Sensores') $c_slug = 'sistema-eletrico';
            ?>
            <a href="<?php echo esc_url(home_url('/catalogo/?categoria_peca=' . $c_slug)); ?>" class="p-5 rounded-2xl bg-slate-50 border border-slate-200 hover:border-amber-400 hover:shadow-md transition-all group">
                <div class="w-10 h-10 rounded-xl bg-white border border-slate-200 flex items-center justify-center text-amber-500 mb-3 group-hover:bg-amber-500 group-hover:text-slate-950 transition-colors">
                    <i data-lucide="<?php echo esc_attr($c['icon']); ?>" class="w-5 h-5"></i>
                </div>
                <h4 class="font-extrabold text-sm text-slate-900 group-hover:text-amber-600 transition-colors"><?php echo esc_html($c['title']); ?></h4>
                <p class="text-xs text-slate-500 mt-1"><?php echo esc_html($c['desc']); ?></p>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Seção Nossos Serviços: Locação, Peças & Manutenção -->
<?php
$serv_tag = function_exists('cm_get_site_meta') ? cm_get_site_meta('services_tag', 'NOSSOS SERVIÇOS') : 'NOSSOS SERVIÇOS';
$serv_title = function_exists('cm_get_site_meta') ? cm_get_site_meta('services_title', 'Locação, Peças & Manutenção Especializada') : 'Locação, Peças & Manutenção Especializada';
$serv_subtitle = function_exists('cm_get_site_meta') ? cm_get_site_meta('services_subtitle', 'Trabalhamos com Locação e venda de empilhadeiras, peças e manutenção em empilhadeiras e pá carregadeiras importadas.') : 'Trabalhamos com Locação e venda de empilhadeiras, peças e manutenção em empilhadeiras e pá carregadeiras importadas.';
$serv_banner = function_exists('cm_get_site_meta') ? cm_get_site_meta('services_banner', 'Trabalhamos com Locação e venda de empilhadeiras, peças e manutenção em empilhadeiras e pá carregadeiras importadas.') : 'Trabalhamos com Locação e venda de empilhadeiras, peças e manutenção em empilhadeiras e pá carregadeiras importadas.';

$serv1_tag = function_exists('cm_get_site_meta') ? cm_get_site_meta('services_s1_tag', 'Movimentação & Logística') : 'Movimentação & Logística';
$serv1_title = function_exists('cm_get_site_meta') ? cm_get_site_meta('services_s1_title', 'Locação e venda de Empilhadeiras') : 'Locação e venda de Empilhadeiras';
$serv1_desc = function_exists('cm_get_site_meta') ? cm_get_site_meta('services_s1_desc', 'Locação flexível (mensal e contratos customizados) e venda de empilhadeiras novas e revisadas (Diesel e GLP) com torre triplex. Frotas de pronta-entrega para armazéns, logística, agroindústria e centros de distribuição.') : 'Locação flexível (mensal e contratos customizados) e venda de empilhadeiras novas e revisadas (Diesel e GLP) com torre triplex. Frotas de pronta-entrega para armazéns, logística, agroindústria e centros de distribuição.';

$serv2_tag = function_exists('cm_get_site_meta') ? cm_get_site_meta('services_s2_tag', 'Assistência Técnica & Oficina') : 'Assistência Técnica & Oficina';
$serv2_title = function_exists('cm_get_site_meta') ? cm_get_site_meta('services_s2_title', 'Peças e manutenção em empilhadeiras e pá carregadeiras importadas') : 'Peças e manutenção em empilhadeiras e pá carregadeiras importadas';
$serv2_desc = function_exists('cm_get_site_meta') ? cm_get_site_meta('services_s2_desc', 'Equipe técnica e mecânica especializada em máquinas importadas (XCMG, XGMA, SEM, SDLG, Hangcha, Huahe, Degong, Maximal, Toyota, U.N.). Manutenção preventiva e corretiva, diagnóstico ágil e socorro emergencial.') : 'Equipe técnica e mecânica especializada em máquinas importadas (XCMG, XGMA, SEM, SDLG, Hangcha, Huahe, Degong, Maximal, Toyota, U.N.). Manutenção preventiva e corretiva, diagnóstico ágil e socorro emergencial.';

$serv3_tag = function_exists('cm_get_site_meta') ? cm_get_site_meta('services_s3_tag', 'Linha Amarela & Força Pesada') : 'Linha Amarela & Força Pesada';
$serv3_title = function_exists('cm_get_site_meta') ? cm_get_site_meta('services_s3_title', 'PEÇAS E MANUTENÇÃO Pá Carregadeiras') : 'PEÇAS E MANUTENÇÃO Pá Carregadeiras';
$serv3_desc = function_exists('cm_get_site_meta') ? cm_get_site_meta('services_s3_desc', 'Estoque imediato de peças de reposição e suporte técnico para pás carregadeiras importadas. Material rodante, caçambas, pinos, buchas, comandos hidráulicos, bombas e kits completos de motor.') : 'Estoque imediato de peças de reposição e suporte técnico para pás carregadeiras importadas. Material rodante, caçambas, pinos, buchas, comandos hidráulicos, bombas e kits completos de motor.';
?>
<section id="servicos" class="py-16 sm:py-20 bg-slate-100 border-b border-slate-200 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 relative z-10">
        
        <!-- Header -->
        <div class="text-center max-w-3xl mx-auto mb-12 sm:mb-16">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/15 border border-amber-500/40 text-amber-700 text-xs font-black uppercase tracking-wider mb-3">
                <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                <span><?php echo esc_html($serv_tag); ?></span>
            </div>
            
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-slate-950 tracking-tight leading-tight">
                <?php echo esc_html($serv_title); ?>
            </h2>

            <p class="mt-3 text-base sm:text-lg text-slate-700 font-medium leading-relaxed">
                <?php echo esc_html($serv_subtitle); ?>
            </p>
        </div>

        <!-- 3 Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8 mb-12">
            
            <!-- Card 1: Locação e venda de Empilhadeiras -->
            <div class="bg-white rounded-2xl border border-slate-200 hover:border-amber-400 p-6 sm:p-7 shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col justify-between group">
                <div>
                    <div class="flex items-center justify-between mb-5">
                        <span class="text-[11px] font-black uppercase tracking-wider text-amber-600 bg-amber-50 px-2.5 py-1 rounded-md border border-amber-200">
                            <?php echo esc_html($serv1_tag); ?>
                        </span>
                        <div class="w-12 h-12 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center group-hover:bg-amber-500 group-hover:text-slate-950 transition-colors">
                            <i data-lucide="truck" class="w-6 h-6"></i>
                        </div>
                    </div>

                    <h3 class="text-xl font-extrabold text-slate-900 group-hover:text-amber-600 transition-colors mb-3 leading-snug">
                        <?php echo esc_html($serv1_title); ?>
                    </h3>

                    <p class="text-sm text-slate-600 leading-relaxed mb-6">
                        <?php echo esc_html($serv1_desc); ?>
                    </p>

                    <div class="space-y-2.5 pt-4 border-t border-slate-100 text-xs text-slate-700">
                        <div class="flex items-start gap-2">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i>
                            <span>Locação mensal para indústrias, armazéns e logística</span>
                        </div>
                        <div class="flex items-start gap-2">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i>
                            <span>Empilhadeiras revisadas (Diesel e GLP) com torre triplex</span>
                        </div>
                        <div class="flex items-start gap-2">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i>
                            <span>Manutenção preventiva inclusa durante o contrato</span>
                        </div>
                    </div>
                </div>

                <div class="pt-6 mt-6 border-t border-slate-100">
                    <a
                        href="https://wa.me/<?php echo esc_attr($whatsapp); ?>?text=<?php echo urlencode('Olá COMMAQ! Gostaria de informações e cotação sobre Locação e Venda de Empilhadeiras.'); ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="w-full inline-flex items-center justify-center gap-2 bg-slate-900 hover:bg-amber-500 text-white hover:text-slate-950 font-bold text-xs uppercase tracking-wider py-3 rounded-xl transition-all shadow-xs"
                    >
                        <i data-lucide="message-square" class="w-4 h-4"></i>
                        <span>Cotar Locação ou Compra</span>
                    </a>
                </div>
            </div>

            <!-- Card 2: Peças e manutenção em empilhadeiras e pá carregadeiras importadas -->
            <div class="bg-white rounded-2xl border-2 border-amber-400 p-6 sm:p-7 shadow-md hover:shadow-xl transition-all duration-300 flex flex-col justify-between group relative">
                <div class="absolute -top-3 left-6 bg-amber-500 text-slate-950 text-[10px] font-black uppercase tracking-wider px-2.5 py-0.5 rounded shadow">
                    Especialistas em Importadas
                </div>

                <div>
                    <div class="flex items-center justify-between mb-5 mt-1">
                        <span class="text-[11px] font-black uppercase tracking-wider text-amber-700 bg-amber-50 px-2.5 py-1 rounded-md border border-amber-200">
                            <?php echo esc_html($serv2_tag); ?>
                        </span>
                        <div class="w-12 h-12 rounded-xl bg-amber-500 text-slate-950 flex items-center justify-center shadow-xs">
                            <i data-lucide="wrench" class="w-6 h-6"></i>
                        </div>
                    </div>

                    <h3 class="text-xl font-extrabold text-slate-900 group-hover:text-amber-600 transition-colors mb-3 leading-snug">
                        <?php echo esc_html($serv2_title); ?>
                    </h3>

                    <p class="text-sm text-slate-600 leading-relaxed mb-6">
                        <?php echo esc_html($serv2_desc); ?>
                    </p>

                    <div class="space-y-2.5 pt-4 border-t border-slate-100 text-xs text-slate-700">
                        <div class="flex items-start gap-2">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i>
                            <span>XCMG, XGMA, SEM, SDLG, Hangcha, Huahe, Degong, Maximal, Toyota</span>
                        </div>
                        <div class="flex items-start gap-2">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i>
                            <span>Revisão preventiva, corretiva e diagnóstico eletrônico</span>
                        </div>
                        <div class="flex items-start gap-2">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i>
                            <span>Substituição ágil de peças com garantia de procedência</span>
                        </div>
                    </div>
                </div>

                <div class="pt-6 mt-6 border-t border-slate-100">
                    <a
                        href="https://wa.me/<?php echo esc_attr($whatsapp); ?>?text=<?php echo urlencode('Olá COMMAQ! Preciso de peças e manutenção especializada para empilhadeiras ou pás carregadeiras importadas.'); ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="w-full inline-flex items-center justify-center gap-2 bg-amber-500 hover:bg-amber-400 text-slate-950 font-black text-xs uppercase tracking-wider py-3 rounded-xl transition-all shadow-md"
                    >
                        <i data-lucide="message-square" class="w-4 h-4"></i>
                        <span>Agendar Manutenção Técnica</span>
                    </a>
                </div>
            </div>

            <!-- Card 3: PEÇAS E MANUTENÇÃO Pá Carregadeiras -->
            <div class="bg-white rounded-2xl border border-slate-200 hover:border-amber-400 p-6 sm:p-7 shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col justify-between group">
                <div>
                    <div class="flex items-center justify-between mb-5">
                        <span class="text-[11px] font-black uppercase tracking-wider text-amber-600 bg-amber-50 px-2.5 py-1 rounded-md border border-amber-200">
                            <?php echo esc_html($serv3_tag); ?>
                        </span>
                        <div class="w-12 h-12 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center group-hover:bg-amber-500 group-hover:text-slate-950 transition-colors">
                            <i data-lucide="layers" class="w-6 h-6"></i>
                        </div>
                    </div>

                    <h3 class="text-xl font-extrabold text-slate-900 group-hover:text-amber-600 transition-colors mb-3 leading-snug">
                        <?php echo esc_html($serv3_title); ?>
                    </h3>

                    <p class="text-sm text-slate-600 leading-relaxed mb-6">
                        <?php echo esc_html($serv3_desc); ?>
                    </p>

                    <div class="space-y-2.5 pt-4 border-t border-slate-100 text-xs text-slate-700">
                        <div class="flex items-start gap-2">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i>
                            <span>Caçambas, pinos, buchas, lâminas e dentes FPS</span>
                        </div>
                        <div class="flex items-start gap-2">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i>
                            <span>Bombas principais, comandos hidráulicos e conversores</span>
                        </div>
                        <div class="flex items-start gap-2">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i>
                            <span>Despacho aéreo e rodoviário expresso para todo o Brasil</span>
                        </div>
                    </div>
                </div>

                <div class="pt-6 mt-6 border-t border-slate-100">
                    <a
                        href="https://wa.me/<?php echo esc_attr($whatsapp); ?>?text=<?php echo urlencode('Olá COMMAQ! Gostaria de consultar peças e manutenção para pás carregadeiras.'); ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="w-full inline-flex items-center justify-center gap-2 bg-slate-900 hover:bg-amber-500 text-white hover:text-slate-950 font-bold text-xs uppercase tracking-wider py-3 rounded-xl transition-all shadow-xs"
                    >
                        <i data-lucide="message-square" class="w-4 h-4"></i>
                        <span>Consultar Peças & Manutenção</span>
                    </a>
                </div>
            </div>

        </div>

        <!-- Callout Banner -->
        <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 sm:p-8 text-white relative overflow-hidden shadow-xl">
            <div class="relative z-10 flex flex-col lg:flex-row items-center justify-between gap-6">
                <div class="max-w-2xl text-center lg:text-left">
                    <span class="text-xs font-black text-amber-400 uppercase tracking-wider block mb-1">
                        Atendimento Técnico Integrado
                    </span>
                    <h4 class="text-lg sm:text-xl md:text-2xl font-black text-white leading-snug">
                        <?php echo esc_html($serv_banner); ?>
                    </h4>
                    <p class="text-xs sm:text-sm text-slate-400 mt-2">
                        Conte com nossa sede própria em Cuiabá/MT, pátio estruturado e equipe especializada pronta para atender a sua operação em qualquer lugar do Brasil.
                    </p>
                </div>

                <div class="flex flex-wrap items-center justify-center gap-3 shrink-0">
                    <a
                        href="https://wa.me/<?php echo esc_attr($whatsapp); ?>?text=<?php echo urlencode('Olá COMMAQ! Gostaria de falar com um consultor técnico sobre serviços de locação e manutenção.'); ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-500 text-white font-extrabold text-xs uppercase tracking-wider px-5 py-3 rounded-xl transition-all shadow-lg"
                    >
                        <i data-lucide="phone-call" class="w-4 h-4"></i>
                        <span>Falar com Técnico (65) 3626-1010</span>
                    </a>

                    <a
                        href="<?php echo esc_url(home_url('/catalogo/')); ?>"
                        class="inline-flex items-center gap-2 bg-slate-800 hover:bg-slate-700 text-amber-400 border border-slate-700 font-bold text-xs uppercase tracking-wider px-4 py-3 rounded-xl transition-colors"
                    >
                        <span>Ver Catálogo de Peças</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- Catálogo Dinâmico de Peças (Loop WordPress CPT 'peca' ou Fallback) -->
<section id="catalogo" class="py-16 bg-slate-50 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
            <div>
                <span class="text-amber-600 font-extrabold text-xs uppercase tracking-wider">Estoque Pronta Entrega</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">Catálogo de Peças Pesadas</h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-1">Consulte números de peças originais e adicione à sua cotação WhatsApp</p>
            </div>
            
            <a href="https://wa.me/<?php echo esc_attr($whatsapp); ?>?text=Ol%C3%A1!%20Gostaria%20de%20consultar%20uma%20pe%C3%A7a%20espec%C3%ADfica." target="_blank" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs uppercase px-4 py-2.5 rounded-xl transition-all">
                <i data-lucide="message-circle" class="w-4 h-4"></i>
                <span>Consultar Peça Não Listada</span>
            </a>
        </div>

        <!-- Filtro Ativo Banner -->
        <div id="active-cat-filter-banner" class="hidden mb-6 bg-amber-500/15 border border-amber-500/30 rounded-xl p-3.5 flex items-center justify-between text-xs text-amber-900 bg-amber-50">
            <div class="flex items-center gap-2">
                <i data-lucide="filter" class="w-4 h-4 text-amber-600"></i>
                <span>Filtrando por departamento: <strong id="active-cat-filter-name" class="text-amber-800 text-sm"></strong></span>
                <span id="active-cat-filter-count" class="bg-amber-500 text-slate-950 font-black px-2 py-0.5 rounded-full text-[10px]"></span>
            </div>
            <button 
                type="button" 
                onclick="filterWpCatalog('all', 'Todas as Peças')" 
                class="text-xs font-bold text-slate-700 hover:text-slate-950 hover:underline flex items-center gap-1 cursor-pointer"
            >
                <i data-lucide="x" class="w-3.5 h-3.5"></i>
                <span>Limpar Filtro</span>
            </button>
        </div>

        <div id="cat-empty-notice" class="hidden py-16 text-center text-slate-500 bg-white rounded-2xl border border-slate-200 p-8">
            <i data-lucide="package" class="w-12 h-12 mx-auto mb-3 opacity-40 text-slate-400"></i>
            <h4 class="font-extrabold text-slate-800 text-base">Nenhum produto exibido nesta categoria</h4>
            <p class="text-xs text-slate-500 mt-1">Trabalhamos com mais de 35.000 itens sob encomenda imediata via mesa técnica.</p>
            <div class="mt-4 flex items-center justify-center gap-3">
                <button type="button" onclick="filterWpCatalog('all', 'Todas as Peças')" class="px-4 py-2 rounded-lg bg-slate-900 text-white font-bold text-xs">
                    Ver Todas as Peças
                </button>
                <a href="https://wa.me/<?php echo esc_attr($whatsapp); ?>?text=Ol%C3%A1!%20Procuro%20pe%C3%A7as%20espec%C3%ADficas." target="_blank" class="px-4 py-2 rounded-lg bg-emerald-600 text-white font-bold text-xs">
                    Consultar Vendedor
                </a>
            </div>
        </div>

        <!-- Loop de Produtos -->
        <div id="wp-products-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <?php
            $args = array(
                'post_type' => array('peca', 'product'),
                'posts_per_page' => 24,
            );
            $query = new WP_Query($args);

            if ($query->have_posts()) :
                while ($query->have_posts()) : $query->the_post();
                    $part_number = get_post_meta(get_the_ID(), '_cm_part_number', true) ?: (get_post_meta(get_the_ID(), 'part_number', true) ?: 'OEM-REF');
                    $brand = get_post_meta(get_the_ID(), '_cm_brand', true) ?: (get_post_meta(get_the_ID(), 'marca', true) ?: 'COMMAQ / Multimarcas');
                    $custom_img = get_post_meta(get_the_ID(), '_cm_image_url', true);
                    $cat_terms = get_the_terms(get_the_ID(), 'categoria_peca');
                    $cat_slug = !empty($cat_terms) && !is_wp_error($cat_terms) ? $cat_terms[0]->slug : 'pecas';
                    $cat_fallback = function_exists('com_maquinas_get_category_fallback_image') 
                        ? com_maquinas_get_category_fallback_image($cat_slug) 
                        : 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=600&q=80';
                    if (!empty($custom_img) && strpos($custom_img, 'assets/') === 0) {
                        $custom_img = get_template_directory_uri() . '/' . ltrim($custom_img, '/');
                    } elseif (!empty($custom_img) && function_exists('cm_resolve_site_media_url')) {
                        $custom_img = cm_resolve_site_media_url($custom_img, $cat_fallback);
                    }
                    $thumb = has_post_thumbnail() ? get_the_post_thumbnail_url(get_the_ID(), 'medium') : ($custom_img ? $custom_img : $cat_fallback);
            ?>
                <div 
                    class="wp-product-card bg-white rounded-2xl border border-slate-200 overflow-hidden hover:shadow-lg transition-all flex flex-col justify-between"
                    data-category="<?php echo esc_attr(strtolower($cat_slug)); ?>"
                    data-name="<?php echo esc_attr(strtolower(get_the_title())); ?>"
                    data-pn="<?php echo esc_attr(strtolower($part_number)); ?>"
                >
                    <div>
                        <div class="h-44 bg-slate-100 relative overflow-hidden">
                            <img src="<?php echo esc_url($thumb); ?>" alt="<?php the_title(); ?>" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300" onerror="if(this.src!=='<?php echo esc_js($cat_fallback); ?>')this.src='<?php echo esc_js($cat_fallback); ?>';" />
                            <span class="absolute top-2 left-2 bg-slate-900/90 text-amber-400 font-mono text-[10px] font-bold px-2 py-0.5 rounded">
                                PN: <?php echo esc_html($part_number); ?>
                            </span>
                            <span class="absolute top-2 right-2 bg-emerald-600 text-white text-[10px] font-bold px-2 py-0.5 rounded">
                                Pronta Entrega
                            </span>
                        </div>

                        <div class="p-4 space-y-2">
                            <div class="flex items-center justify-between text-xs text-slate-500">
                                <span class="font-semibold text-slate-700"><?php echo esc_html($brand); ?></span>
                            </div>
                            <h3 class="font-extrabold text-sm text-slate-900 leading-snug line-clamp-2">
                                <?php the_title(); ?>
                            </h3>
                            <p class="text-xs text-slate-600 line-clamp-2">
                                <?php echo wp_trim_words(get_the_excerpt(), 15); ?>
                            </p>
                        </div>
                    </div>

                    <div class="p-4 pt-0">
                        <button 
                            onclick="addToQuote('<?php echo get_the_ID(); ?>', '<?php echo esc_js(get_the_title()); ?>', '<?php echo esc_js($part_number); ?>', '<?php echo esc_js($brand); ?>', 'Sob Consulta')"
                            class="w-full bg-slate-900 hover:bg-amber-500 hover:text-slate-950 text-white font-bold py-2.5 px-3 rounded-xl text-xs uppercase tracking-wider transition-colors flex items-center justify-center gap-2 cursor-pointer"
                        >
                            <i data-lucide="plus-circle" class="w-4 h-4"></i>
                            <span>Adicionar à Cotação</span>
                        </button>
                    </div>
                </div>
            <?php
                endwhile;
                wp_reset_postdata();
            else :
                // Mock products se o WP acabou de ser instalado
                $mock_items = array(
                    array('id' => 'm1', 'cat' => 'pas-carregadeiras', 'name' => 'Pá Carregadeira COMMAQ 938 (3.000 kg / 1,8 m³)', 'pn' => 'CMQ-938-LDR', 'brand' => 'COMMAQ', 'img' => get_template_directory_uri() . '/assets/images/carregadeira_1.jpg'),
                    array('id' => 'm2', 'cat' => 'pas-carregadeiras', 'name' => 'Pá -carregadeira telescópica 930t (Braço Telescópico 5,6m)', 'pn' => 'CMQ-930T-TEL', 'brand' => 'COMMAQ', 'img' => get_template_directory_uri() . '/assets/images/carregadeira_2.jpg'),
                    array('id' => 'm3', 'cat' => 'pas-carregadeiras', 'name' => 'Pá Carregadeira COMMAQ 937H (Cummins 130cv / 3t)', 'pn' => 'CMQ-937H-LDR', 'brand' => 'COMMAQ', 'img' => get_template_directory_uri() . '/assets/images/carregadeira_3.jpg'),
                    array('id' => 'm4', 'cat' => 'empilhadeiras', 'name' => 'Empilhadeira FD30 Diesel - Torre Triplex 4,7m (3.000 kg)', 'pn' => 'CMQ-FD30-D47', 'brand' => 'COMMAQ', 'img' => get_template_directory_uri() . '/assets/images/empilhadeira_1.jpg'),
                    array('id' => 'm5', 'cat' => 'empilhadeiras', 'name' => 'Empilhadeira FD30 GLP - Torre Triplex 4,7m (Nissan K25 / 3t)', 'pn' => 'CMQ-FD30-G47', 'brand' => 'COMMAQ', 'img' => get_template_directory_uri() . '/assets/images/empilhadeira_2.jpg'),
                    array('id' => 'm6', 'cat' => 'empilhadeiras', 'name' => 'Empilhadeira FD30 GLP - Torre Triplex 6,0m (Nissan K25 / 6m)', 'pn' => 'CMQ-FD30-G60', 'brand' => 'COMMAQ', 'img' => get_template_directory_uri() . '/assets/images/empilhadeira_3.jpg'),
                    array('id' => 'm7', 'cat' => 'empilhadeiras', 'name' => 'Empilhadeira FD30 Diesel - Torre Triplex 6,0m (Xinchai / 6m)', 'pn' => 'CMQ-FD30-D60', 'brand' => 'COMMAQ', 'img' => get_template_directory_uri() . '/assets/images/empilhadeira_4.jpg'),
                    array('id' => '1', 'cat' => 'fps', 'name' => 'Dente Ponta Curta CAT J350 Forjado', 'pn' => '1U3352', 'brand' => 'Caterpillar', 'img' => 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=600&q=80'),
                    array('id' => '2', 'cat' => 'material-rodante', 'name' => 'Corrente de Esteira Selada e Lubrificada CAT 320D', 'pn' => '228-2736', 'brand' => 'Caterpillar', 'img' => 'https://images.unsplash.com/photo-1581092335397-9583fe92d232?auto=format&fit=crop&w=600&q=80'),
                    array('id' => '3', 'cat' => 'sistema-hidraulico', 'name' => 'Bomba Hidráulica Principal Komatsu PC200-8 HPV95', 'pn' => '708-2L-00300', 'brand' => 'Komatsu', 'img' => 'https://images.unsplash.com/photo-1579829366248-204fe8413f31?auto=format&fit=crop&w=600&q=80'),
                    array('id' => '4', 'cat' => 'motor', 'name' => 'Kit Motor Cummins 6BT 5.9L Turbo', 'pn' => '3802360', 'brand' => 'Cummins / Case', 'img' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=600&q=80'),
                    array('id' => '5', 'cat' => 'transmissao', 'name' => 'Disco Sinterizado de Transmissão ZF 4WG200', 'pn' => '0501-313-375', 'brand' => 'ZF / Changlin', 'img' => 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=600&q=80'),
                );

                foreach ($mock_items as $item) :
            ?>
                <div 
                    class="wp-product-card bg-white rounded-2xl border border-slate-200 overflow-hidden hover:shadow-lg transition-all flex flex-col justify-between"
                    data-category="<?php echo esc_attr($item['cat']); ?>"
                    data-name="<?php echo esc_attr(strtolower($item['name'])); ?>"
                    data-pn="<?php echo esc_attr(strtolower($item['pn'])); ?>"
                >
                    <div>
                        <div class="h-44 bg-slate-100 relative overflow-hidden">
                            <?php $is_mach = ($item['cat'] === 'pas-carregadeiras' || $item['cat'] === 'empilhadeiras' || $item['brand'] === 'COMMAQ'); ?>
                            <img src="<?php echo esc_url($item['img']); ?>" alt="<?php echo esc_attr($item['name']); ?>" class="w-full h-full <?php echo $is_mach ? 'object-contain p-2 bg-white' : 'object-cover'; ?>" />
                            <span class="absolute top-2 left-2 bg-slate-900/90 text-amber-400 font-mono text-[10px] font-bold px-2 py-0.5 rounded">
                                PN: <?php echo esc_html($item['pn']); ?>
                            </span>
                            <span class="absolute top-2 right-2 bg-emerald-600 text-white text-[10px] font-bold px-2 py-0.5 rounded">
                                Pronta Entrega
                            </span>
                        </div>
                        <div class="p-4 space-y-2">
                            <div class="flex items-center justify-between text-xs text-slate-500">
                                <span class="font-semibold text-slate-700"><?php echo esc_html($item['brand']); ?></span>
                            </div>
                            <h3 class="font-extrabold text-sm text-slate-900 leading-snug">
                                <?php echo esc_html($item['name']); ?>
                            </h3>
                            <p class="text-xs text-slate-600">Alta resistência mecânica forjada em ligas nobres com tratamento térmico.</p>
                        </div>
                    </div>
                    <div class="p-4 pt-0">
                        <button 
                            onclick="addToQuote('<?php echo $item['id']; ?>', '<?php echo esc_js($item['name']); ?>', '<?php echo esc_js($item['pn']); ?>', '<?php echo esc_js($item['brand']); ?>', 'Sob Consulta')"
                            class="w-full bg-slate-900 hover:bg-amber-500 hover:text-slate-950 text-white font-bold py-2.5 px-3 rounded-xl text-xs uppercase tracking-wider transition-colors flex items-center justify-center gap-2 cursor-pointer"
                        >
                            <i data-lucide="plus-circle" class="w-4 h-4"></i>
                            <span>Adicionar à Cotação</span>
                        </button>
                    </div>
                </div>
            <?php
                endforeach;
            endif;
            ?>
        </div>

        <!-- Botão CTA para Abrir Catálogo Completo com Filtros -->
        <div class="mt-12 text-center bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="text-left">
                <h4 class="text-base sm:text-lg font-black text-slate-900">Procurando por um componente técnico específico?</h4>
                <p class="text-xs text-slate-600 mt-1">Acesse a página do catálogo completo com filtros de marca, Part Number, modo de exibição em lista técnica e pronta entrega.</p>
            </div>
            <a 
                href="<?php echo esc_url(home_url('/catalogo/')); ?>" 
                class="shrink-0 bg-amber-500 hover:bg-amber-400 text-slate-950 font-black px-6 py-3.5 rounded-xl uppercase tracking-wider text-xs flex items-center gap-2 shadow-md transition-all"
            >
                <i data-lucide="package" class="w-4 h-4"></i>
                <span>Abrir Catálogo Completo (+560 Itens)</span>
            </a>
        </div>

    </div>
</section>

<!-- Seção Quem Somos com Foto Real da Fachada -->
<?php
$about_title      = function_exists('cm_get_site_content') ? cm_get_site_content('about', 'title', 'COMMAQ: Soluções Confiáveis para o Mercado de Linha Amarela') : 'COMMAQ: Soluções Confiáveis para o Mercado de Linha Amarela';
$about_p1         = function_exists('cm_get_site_content') ? cm_get_site_content('about', 'p1', 'A COMMAQ nasceu com o propósito de atender a demanda crítica de peças de reposição para máquinas pesadas, tratores e equipamentos de grande porte. Sabemos que na construção civil, mineração e agronegócio, cada dia de máquina inoperante representa custos severos.') : 'A COMMAQ nasceu com o propósito de atender a demanda crítica de peças de reposição para máquinas pesadas, tratores e equipamentos de grande porte. Sabemos que na construção civil, mineração e agronegócio, cada dia de máquina inoperante representa custos severos.';
$about_p2         = function_exists('cm_get_site_content') ? cm_get_site_content('about', 'p2', 'Por isso, mantemos um dos maiores e mais completos estoques do Centro-Oeste brasileiro, com canais de distribuição aérea e terrestre capacitados a atender obras, fazendas e frotistas em qualquer região do Brasil com prazos recordes e suporte técnico humanizado.') : 'Por isso, mantemos um dos maiores e mais completos estoques do Centro-Oeste brasileiro, com canais de distribuição aérea e terrestre capacitados a atender obras, fazendas e frotistas em qualquer região do Brasil com prazos recordes e suporte técnico humanizado.';
$about_badge_num  = function_exists('cm_get_site_content') ? cm_get_site_content('about', 'badge_num', '+20 Anos') : '+20 Anos';
$about_badge_txt  = function_exists('cm_get_site_content') ? cm_get_site_content('about', 'badge_txt', 'No Mercado de Peças Pesadas') : 'No Mercado de Peças Pesadas';
$about_matriz_txt = function_exists('cm_get_site_content') ? cm_get_site_content('about', 'matriz_txt', 'Rua S, N° 269, Qd 14, Lt 50 · Distribuidora Centro Oeste Peças e Máquinas') : 'Rua S, N° 269, Qd 14, Lt 50 · Distribuidora Centro Oeste Peças e Máquinas';
$default_about_fac   = get_template_directory_uri() . '/assets/images/WhatsApp-Image-2019-06-12-at-11.12-640x360_39cdf6db.jpg';
$default_about_placa = get_template_directory_uri() . '/assets/images/WhatsApp-Image-2019-06-12-at-11.12-225x267_3b5f9d2d.jpg';
$default_about_video = get_template_directory_uri() . '/assets/DJI_0118.mp4';
$about_img_fac       = function_exists('cm_get_site_content') ? cm_get_site_content('about', 'img_fachada', $default_about_fac) : $default_about_fac;
$about_img_placa     = function_exists('cm_get_site_content') ? cm_get_site_content('about', 'img_placa', $default_about_placa) : $default_about_placa;
$about_video_url     = function_exists('cm_get_site_content') ? cm_get_site_content('about', 'video_url', $default_about_video) : $default_about_video;
$about_video_embed   = function_exists('cm_get_video_embed_url') ? cm_get_video_embed_url($about_video_url) : '';
?>
<section id="sobre" class="py-16 sm:py-20 bg-slate-100 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            
            <!-- Foto e Fachada Real -->
            <div class="lg:col-span-6 relative">
                <div class="relative rounded-2xl overflow-hidden border border-slate-300 shadow-2xl bg-slate-900 group">
                    <img
                        src="<?php echo esc_url($about_img_fac); ?>"
                        alt="Fachada e Sede da COM Centro Oeste Máquinas em Cuiabá/MT"
                        class="w-full h-80 sm:h-96 object-cover object-center group-hover:scale-102 transition-transform duration-500"
                        loading="lazy"
                        onerror="if(this.src!=='<?php echo esc_js($default_about_fac); ?>')this.src='<?php echo esc_js($default_about_fac); ?>';"
                    />
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/20 to-transparent"></div>
                    
                    <!-- Address Info Bar (Cleanly containerized at bottom) -->
                    <div class="absolute bottom-4 left-4 right-4 text-white z-10 bg-slate-950/85 backdrop-blur-xs p-3.5 sm:p-4 rounded-xl border border-slate-700/60 shadow-lg">
                        <span class="text-xs font-black text-amber-400 uppercase tracking-wider block flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            Sede Própria &amp; Matriz em Cuiabá - MT
                        </span>
                        <p class="text-xs sm:text-sm font-bold text-slate-100 mt-1">
                            <?php echo esc_html($about_matriz_txt); ?>
                        </p>
                        <p class="text-[11px] sm:text-xs text-slate-300 mt-0.5">
                            Pátio de máquinas, armazém estruturado e equipe técnica especializada pronta para atender todo o Brasil.
                        </p>
                    </div>
                </div>

                <!-- Foto Detalhe Placa Oficial Inset -->
                <div class="hidden sm:block absolute -top-4 -right-4 w-28 h-32 rounded-xl overflow-hidden shadow-2xl border-2 border-white bg-white z-20">
                    <img 
                        src="<?php echo esc_url($about_img_placa); ?>" 
                        alt="Placa Oficial Centro Oeste Peças e Máquinas" 
                        class="w-full h-full object-cover"
                        loading="lazy"
                        onerror="if(this.src!=='<?php echo esc_js($default_about_placa); ?>')this.src='<?php echo esc_js($default_about_placa); ?>';"
                    />
                    <div class="absolute bottom-0 inset-x-0 bg-slate-950/80 text-[9px] font-bold text-amber-400 text-center py-0.5">
                        Matriz MT
                    </div>
                </div>

                <!-- Badge de Tradição (+20 Anos posicionado no topo superior esquerdo para não sobrepor o texto) -->
                <div class="absolute -top-3 -left-2 sm:-left-3 bg-amber-500 text-slate-950 px-4 py-2.5 rounded-xl shadow-xl border-2 border-white z-20">
                    <span class="block text-xl sm:text-2xl font-black leading-tight">
                        <?php echo esc_html($about_badge_num); ?>
                    </span>
                    <span class="text-[10px] sm:text-xs font-bold uppercase tracking-wider block">
                        <?php echo esc_html($about_badge_txt); ?>
                    </span>
                </div>
            </div>

            <!-- História & Pilares -->
            <div class="lg:col-span-6 space-y-5">
                <div>
                    <span class="text-amber-600 font-extrabold text-xs tracking-wider uppercase">
                        Quem Somos
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mt-1">
                        <?php echo esc_html($about_title); ?>
                    </h2>
                </div>

                <p class="text-sm text-slate-600 leading-relaxed">
                    <?php echo esc_html($about_p1); ?>
                </p>

                <p class="text-sm text-slate-600 leading-relaxed">
                    <?php echo esc_html($about_p2); ?>
                </p>

                <!-- Checklist de Confiança -->
                <div class="pt-2 space-y-2.5 text-xs text-slate-700">
                    <div class="flex items-center gap-2.5">
                        <i data-lucide="check-circle" class="w-4 h-4 text-amber-500 shrink-0"></i>
                        <span><strong>Especialistas certificados:</strong> Equipe treinada nos manuais de peças das principais marcas.</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <i data-lucide="check-circle" class="w-4 h-4 text-amber-500 shrink-0"></i>
                        <span><strong>Estoque real com Nota Fiscal:</strong> 100% de produtos novos com garantia formal e rastreabilidade.</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <i data-lucide="check-circle" class="w-4 h-4 text-amber-500 shrink-0"></i>
                        <span><strong>Atendimento corporativo B2B:</strong> Cadastro facilitado para compras faturadas de frotas e empresas.</span>
                    </div>
                </div>

                <div class="pt-4 flex flex-wrap items-center gap-4">
                    <a
                        href="#contato"
                        class="px-5 py-3 rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs uppercase tracking-wider transition-colors"
                    >
                        Conhecer Nossos Canais de Contato
                    </a>

                    <a
                        href="https://wa.me/<?php echo esc_attr($whatsapp); ?>?text=Ol%C3%A1!%20Gostaria%20de%20saber%20mais%20sobre%20a%20COMMAQ."
                        target="_blank"
                        rel="noopener noreferrer"
                        class="px-5 py-3 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs uppercase tracking-wider transition-colors"
                    >
                        Falar com a Diretoria Comercial
                    </a>
                </div>

            </div>

        </div>

        <!-- Tour em Vídeo da Sede e Pátio da COMMAQ -->
        <div class="mt-14 pt-10 border-t border-slate-200">
            <div class="max-w-3xl mx-auto text-center mb-8">
                <span class="text-amber-600 font-extrabold text-xs uppercase tracking-wider block">
                    Estrutura Física &amp; Logística
                </span>
                <h3 class="text-xl sm:text-2xl lg:text-3xl font-extrabold text-slate-900 mt-1">
                    Tour Aéreo: Conheça a Sede da COMMAQ em Cuiabá - MT
                </h3>
                <p class="text-xs sm:text-sm text-slate-600 mt-2">
                    Veja em vídeo nosso pátio de máquinas pesadas, empilhadeiras, estoque de peças à pronta entrega e instalações preparadas para atender todo o território nacional.
                </p>
            </div>

            <div class="max-w-5xl mx-auto">
                <div class="relative rounded-2xl overflow-hidden border-2 border-slate-300 shadow-2xl bg-slate-950 aspect-video group">
                    <?php if (!empty($about_video_embed)) : ?>
                    <iframe
                        src="<?php echo esc_url($about_video_embed); ?>"
                        title="Tour Aéreo COMMAQ Cuiabá - MT"
                        class="w-full h-full border-0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen
                    ></iframe>
                    <?php else : ?>
                    <video
                        id="cm-about-tour-video"
                        src="<?php echo esc_url($about_video_url); ?>"
                        poster="<?php echo esc_url($about_img_fac); ?>"
                        controls
                        preload="metadata"
                        class="w-full h-full object-cover"
                        playsinline
                        onerror="if(this.src!=='<?php echo esc_js($default_about_video); ?>'){this.src='<?php echo esc_js($default_about_video); ?>';}"
                    >
                        <source src="<?php echo esc_url($about_video_url); ?>" type="video/mp4" />
                        Seu navegador não suporta a reprodução de vídeos MP4.
                    </video>
                    <?php endif; ?>
                </div>

                <!-- Destaques Operacionais -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4 mt-6">
                    <div class="bg-white p-3.5 rounded-xl border border-slate-200 text-center shadow-xs">
                        <span class="text-amber-600 font-black text-sm sm:text-base block">Pátio Próprio</span>
                        <span class="text-[11px] text-slate-600">Área ampla em Cuiabá</span>
                    </div>
                    <div class="bg-white p-3.5 rounded-xl border border-slate-200 text-center shadow-xs">
                        <span class="text-amber-600 font-black text-sm sm:text-base block">+35.000 Itens</span>
                        <span class="text-[11px] text-slate-600">Estoque de reposição</span>
                    </div>
                    <div class="bg-white p-3.5 rounded-xl border border-slate-200 text-center shadow-xs">
                        <span class="text-amber-600 font-black text-sm sm:text-base block">Linha Amarela</span>
                        <span class="text-[11px] text-slate-600">Tratores e empilhadeiras</span>
                    </div>
                    <div class="bg-white p-3.5 rounded-xl border border-slate-200 text-center shadow-xs">
                        <span class="text-amber-600 font-black text-sm sm:text-base block">Despacho Imediato</span>
                        <span class="text-[11px] text-slate-600">Aéreo e rodoviário</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- Seção Feed do Instagram (@commaqmt via shortcode [instagram-feed feed=1]) -->
<?php
$ig_feed = function_exists('cm_get_instagram_feed_data') ? cm_get_instagram_feed_data() : array(
    'enabled'          => true,
    'username'         => 'commaqmt',
    'profile_url'      => 'https://instagram.com/commaqmt/',
    'section_tag'      => 'Siga no Instagram',
    'section_title'    => 'Acompanhe Nosso Dia a Dia e Bastidores',
    'section_subtitle' => 'Novidades em peças pesadas, chegadas de carretas, testes técnicos e despacho aéreo em tempo real.',
);

if (!empty($ig_feed['enabled'])) :
    $ig_user        = esc_html($ig_feed['username']);
    $ig_profile_url = esc_url($ig_feed['profile_url']);
?>
<section id="instagram" class="py-12 sm:py-16 bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-6 gap-4">
            <div>
                <div class="inline-flex items-center gap-2 text-pink-600 font-extrabold text-xs uppercase tracking-wider mb-1">
                    <i data-lucide="instagram" class="w-4 h-4"></i>
                    <span><?php echo esc_html($ig_feed['section_tag']); ?></span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    <?php echo esc_html($ig_feed['section_title']); ?>
                </h2>
                <p class="text-slate-600 text-xs sm:text-sm mt-1 max-w-2xl">
                    <?php echo esc_html($ig_feed['section_subtitle']); ?>
                </p>
            </div>

            <a
                href="<?php echo $ig_profile_url; ?>"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-center gap-2 self-start sm:self-auto bg-gradient-to-r from-purple-600 via-pink-600 to-amber-500 hover:opacity-90 text-white font-bold px-4 py-2.5 rounded-xl text-xs transition-all shadow-md group whitespace-nowrap shrink-0"
                title="Abrir Instagram @<?php echo esc_attr($ig_feed['username']); ?>"
            >
                <i data-lucide="instagram" class="w-4 h-4"></i>
                <span>@<?php echo $ig_user; ?></span>
                <i data-lucide="external-link" class="w-3.5 h-3.5 opacity-80"></i>
            </a>
        </div>

        <div class="mt-4">
            <?php echo do_shortcode('[instagram-feed feed=1]'); ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Diferenciais de Combate a Máquina Parada -->
<section id="diferenciais" class="py-16 bg-slate-950 border-b border-slate-800 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center max-w-3xl mx-auto mb-12">
            <span class="text-amber-400 font-extrabold text-xs uppercase tracking-wider">Por que Comprar na COMMAQ</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-white mt-1">Construímos Relações de Confiança para Não Deixar Sua Obra Parar</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-xs sm:text-sm">
            <div class="p-6 rounded-2xl bg-slate-900 border border-slate-800 space-y-3">
                <div class="w-12 h-12 rounded-xl bg-slate-950 border border-slate-800 text-amber-400 flex items-center justify-center font-bold">
                    <i data-lucide="zap" class="w-6 h-6"></i>
                </div>
                <h3 class="font-extrabold text-base text-white">Urgência com Máquina Parada</h3>
                <p class="text-slate-300 leading-relaxed">Prioridade zero de atendimento. Cruzamos o código no manual e despachamos via transporte aéreo ou rodoviário expresso no mesmo dia.</p>
            </div>

            <div class="p-6 rounded-2xl bg-slate-900 border border-slate-800 space-y-3">
                <div class="w-12 h-12 rounded-xl bg-slate-950 border border-slate-800 text-amber-400 flex items-center justify-center font-bold">
                    <i data-lucide="shield-check" class="w-6 h-6"></i>
                </div>
                <h3 class="font-extrabold text-base text-white">100% com Nota Fiscal e Garantia</h3>
                <p class="text-slate-300 leading-relaxed">Peças testadas e homologadas sob padrões internacionais de forjamento e metalurgia. Segurança jurídica e fiscal para sua empresa.</p>
            </div>

            <div class="p-6 rounded-2xl bg-slate-900 border border-slate-800 space-y-3">
                <div class="w-12 h-12 rounded-xl bg-slate-950 border border-slate-800 text-amber-400 flex items-center justify-center font-bold">
                    <i data-lucide="credit-card" class="w-6 h-6"></i>
                </div>
                <h3 class="font-extrabold text-base text-white">Faturamento para PJ e Produtor</h3>
                <p class="text-slate-300 leading-relaxed">Condições a prazo no boleto bancário para frotistas, empreiteiras e produtores rurais cadastrados, sob rápida aprovação cadastral.</p>
            </div>
        </div>
    </div>
</section>

<script>
window.applyCatalogCategoryFilter = function(slug, name) {
    var cards = document.querySelectorAll('.wp-product-card');
    var banner = document.getElementById('active-cat-filter-banner');
    var nameEl = document.getElementById('active-cat-filter-name');
    var countEl = document.getElementById('active-cat-filter-count');
    var emptyNotice = document.getElementById('cat-empty-notice');

    var cleanSlug = (slug || '').toLowerCase().trim();
    var matchCount = 0;

    cards.forEach(function(card) {
        var cardCat = (card.getAttribute('data-category') || '').toLowerCase();
        var cardName = (card.getAttribute('data-name') || '').toLowerCase();
        var cardPn = (card.getAttribute('data-pn') || '').toLowerCase();

        var matches = false;
        if (!cleanSlug || cleanSlug === 'all') {
            matches = true;
        } else if (cardCat.indexOf(cleanSlug) > -1 || cleanSlug.indexOf(cardCat) > -1) {
            matches = true;
        } else if (cardName.indexOf(cleanSlug) > -1 || cardPn.indexOf(cleanSlug) > -1) {
            matches = true;
        }

        if (matches) {
            card.style.display = 'flex';
            matchCount++;
        } else {
            card.style.display = 'none';
        }
    });

    if (banner && nameEl) {
        if (!cleanSlug || cleanSlug === 'all') {
            banner.classList.add('hidden');
        } else {
            nameEl.textContent = name || slug;
            if (countEl) countEl.textContent = matchCount + ' itens';
            banner.classList.remove('hidden');
        }
    }

    if (emptyNotice) {
        if (matchCount === 0) {
            emptyNotice.classList.remove('hidden');
        } else {
            emptyNotice.classList.add('hidden');
        }
    }
};

document.addEventListener('DOMContentLoaded', function() {
    var params = new URLSearchParams(window.location.search);
    var cat = params.get('categoria_peca') || params.get('cat');
    if (cat) {
        window.applyCatalogCategoryFilter(cat, cat.toUpperCase());
    }
});
</script>

<!-- Seção Contato, Endereço, Telefone & Google Maps (#contato) -->
<?php
$contact_tag           = function_exists('cm_get_site_content') ? cm_get_site_content('contact', 'tag', 'Canais de Atendimento') : 'Canais de Atendimento';
$contact_title         = function_exists('cm_get_site_content') ? cm_get_site_content('contact', 'title', 'Fale com a Mesa Técnica da COMMAQ') : 'Fale com a Mesa Técnica da COMMAQ';
$contact_desc          = function_exists('cm_get_site_content') ? cm_get_site_content('contact', 'desc', 'Nossos consultores estão a postos para esclarecer dúvidas técnicas, verificar compatibilidade e emitir propostas comerciais.') : 'Nossos consultores estão a postos para esclarecer dúvidas técnicas, verificar compatibilidade e emitir propostas comerciais.';
$contact_form_title    = function_exists('cm_get_site_content') ? cm_get_site_content('contact', 'form_title', 'Envie Sua Mensagem ou Solicitação') : 'Envie Sua Mensagem ou Solicitação';
$contact_form_subtitle = function_exists('cm_get_site_content') ? cm_get_site_content('contact', 'form_subtitle', 'Preencha os campos abaixo e nosso consultor entrará em contato prontamente:') : 'Preencha os campos abaixo e nosso consultor entrará em contato prontamente:';
$contact_phone         = function_exists('cm_get_site_content') ? cm_get_site_content('contact', 'phone', '(65) 3626-1010') : '(65) 3626-1010';
$contact_whatsapp_lbl  = function_exists('cm_get_site_content') ? cm_get_site_content('contact', 'whatsapp', '(65) 3626-1010') : '(65) 3626-1010';
$contact_email         = function_exists('cm_get_site_content') ? cm_get_site_content('contact', 'email', 'vendas@commaquinas.com.br') : 'vendas@commaquinas.com.br';
$contact_hours         = function_exists('cm_get_site_content') ? cm_get_site_content('contact', 'hours', 'Seg-Sex das 7:30 às 11:30 e das 13:00 às 17:30h') : 'Seg-Sex das 7:30 às 11:30 e das 13:00 às 17:30h';
$contact_address       = function_exists('cm_get_site_content') ? cm_get_site_content('contact', 'address', 'Rua S, Nº 269, Complemento Quadra 14, Lotes 50 - Distrito Industrial') : 'Rua S, Nº 269, Complemento Quadra 14, Lotes 50 - Distrito Industrial';
$contact_city_state    = function_exists('cm_get_site_content') ? cm_get_site_content('contact', 'city_state', 'Cuiabá - Mato Grosso • CEP 78098-350') : 'Cuiabá - Mato Grosso • CEP 78098-350';
$contact_maps_query    = function_exists('cm_get_site_content') ? cm_get_site_content('contact', 'maps_query', 'Rua S, 269, Distrito Industrial, Cuiaba - MT') : 'Rua S, 269, Distrito Industrial, Cuiaba - MT';
$contact_maps_embed    = function_exists('cm_get_site_content') ? cm_get_site_content('contact', 'maps_embed_url', '') : '';

$final_maps_iframe_url = !empty($contact_maps_embed)
    ? $contact_maps_embed
    : ('https://maps.google.com/maps?q=' . urlencode($contact_maps_query) . '&t=&z=15&ie=UTF8&iwloc=&output=embed');
$external_maps_url = 'https://www.google.com/maps/search/?api=1&query=' . urlencode($contact_maps_query);
$clean_phone_tel   = preg_replace('/\D+/', '', $contact_phone);
$clean_wa_digits   = preg_replace('/\D+/', '', $contact_whatsapp_lbl);
if ($clean_wa_digits && strpos($clean_wa_digits, '55') !== 0) {
    $clean_wa_digits = '55' . $clean_wa_digits;
}
if (!$clean_wa_digits) {
    $clean_wa_digits = $whatsapp;
}
?>
<section id="contato" class="py-16 sm:py-20 bg-slate-50 border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">

            <!-- Coluna Esquerda: Informações + Google Maps -->
            <div class="lg:col-span-5 space-y-6">
                <div>
                    <span class="text-amber-600 font-extrabold text-xs uppercase tracking-wider block">
                        <?php echo esc_html($contact_tag); ?>
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">
                        <?php echo esc_html($contact_title); ?>
                    </h2>
                    <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                        <?php echo esc_html($contact_desc); ?>
                    </p>
                </div>

                <!-- Card de Dados Comerciais -->
                <div class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-xs space-y-4">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                            <i data-lucide="phone-call" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <span class="text-[11px] font-bold text-slate-400 uppercase block">Telefone / Central de Peças</span>
                            <a href="tel:<?php echo esc_attr($clean_phone_tel); ?>" class="text-sm font-extrabold text-slate-900 hover:text-amber-600 transition-colors">
                                <?php echo esc_html($contact_phone); ?>
                            </a>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                            <i data-lucide="message-circle" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <span class="text-[11px] font-bold text-slate-400 uppercase block">WhatsApp Comercial</span>
                            <a href="https://wa.me/<?php echo esc_attr($clean_wa_digits); ?>?text=Ol%C3%A1!%20Gostaria%20de%20um%20or%C3%A7amento%20de%20pe%C3%A7as%20ou%20servi%C3%A7os." target="_blank" rel="noopener noreferrer" class="text-sm font-extrabold text-emerald-700 hover:underline">
                                <?php echo esc_html($contact_whatsapp_lbl); ?>
                            </a>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                            <i data-lucide="mail" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <span class="text-[11px] font-bold text-slate-400 uppercase block">E-mail de Cotações</span>
                            <a href="mailto:<?php echo esc_attr($contact_email); ?>" class="text-sm font-bold text-slate-800 hover:text-amber-600 transition-colors">
                                <?php echo esc_html($contact_email); ?>
                            </a>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center shrink-0">
                            <i data-lucide="clock" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <span class="text-[11px] font-bold text-slate-400 uppercase block">Horário de Funcionamento</span>
                            <span class="text-xs font-semibold text-slate-700"><?php echo esc_html($contact_hours); ?></span>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 pt-2 border-t border-slate-100">
                        <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                            <i data-lucide="map-pin" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <span class="text-[11px] font-bold text-slate-400 uppercase block">Endereço / Matriz</span>
                            <span class="text-xs font-bold text-slate-800 block"><?php echo esc_html($contact_address); ?></span>
                            <span class="text-xs text-slate-500 block mt-0.5"><?php echo esc_html($contact_city_state); ?></span>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex flex-wrap gap-2">
                        <a href="https://instagram.com/commaqmt/" target="_blank" rel="noopener noreferrer" class="flex-1 inline-flex items-center justify-center gap-1.5 bg-gradient-to-r from-purple-600 via-pink-600 to-amber-500 text-white font-bold px-3 py-2 rounded-lg text-xs hover:opacity-95 shadow-xs">
                            <i data-lucide="instagram" class="w-3.5 h-3.5"></i>
                            <span>@commaqmt</span>
                        </a>
                        <a href="https://www.facebook.com/p/Centro-Oeste-Com%C3%A9rcio-De-M%C3%A1quinas-E-Movimenta%C3%A7%C3%A3o-Me-100067424528434/?_rdr" target="_blank" rel="noopener noreferrer" class="flex-1 inline-flex items-center justify-center gap-1.5 bg-[#1877F2] text-white font-bold px-3 py-2 rounded-lg text-xs hover:bg-[#166fe5] shadow-xs">
                            <i data-lucide="facebook" class="w-3.5 h-3.5"></i>
                            <span>Facebook</span>
                        </a>
                    </div>
                </div>

                <!-- Mapa Google Maps -->
                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
                    <div class="px-4 py-3 bg-slate-900 text-white flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2 text-xs font-bold">
                            <i data-lucide="map-pin" class="w-4 h-4 text-amber-400"></i>
                            <span>Localização Google Maps</span>
                        </div>
                        <a href="<?php echo esc_url($external_maps_url); ?>" target="_blank" rel="noopener noreferrer" class="text-[11px] font-bold text-amber-400 hover:underline flex items-center gap-1">
                            <span>Abrir Rota</span>
                            <i data-lucide="external-link" class="w-3 h-3"></i>
                        </a>
                    </div>
                    <div class="w-full h-56 sm:h-64 bg-slate-100">
                        <iframe
                            title="Localização COMMAQ no Google Maps"
                            src="<?php echo esc_url($final_maps_iframe_url); ?>"
                            class="w-full h-full border-0"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            allowfullscreen
                        ></iframe>
                    </div>
                </div>
            </div>

            <!-- Coluna Direita: Formulário de Contato -->
            <div class="lg:col-span-7">
                <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm h-full flex flex-col justify-between">
                    <div>
                        <h3 class="text-lg sm:text-xl font-extrabold text-slate-900">
                            <?php echo esc_html($contact_form_title); ?>
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1 mb-6">
                            <?php echo esc_html($contact_form_subtitle); ?>
                        </p>

                        <div id="wp-contact-success-box" class="hidden p-6 rounded-xl bg-emerald-50 border border-emerald-200 text-center space-y-3 mb-4">
                            <div class="w-12 h-12 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto">
                                <i data-lucide="check-circle" class="w-6 h-6"></i>
                            </div>
                            <h4 class="font-bold text-base text-slate-900">Solicitação Enviada para a Equipe COMMAQ!</h4>
                            <p class="text-xs text-slate-600">
                                Caso a janela do WhatsApp não tenha aberto automaticamente, nossos consultores já receberão seus dados ou responda pelo telefone <?php echo esc_html($contact_phone); ?>.
                            </p>
                            <button type="button" onclick="cmResetContactForm()" class="text-xs font-bold text-emerald-700 hover:underline cursor-pointer">
                                Enviar outra mensagem
                            </button>
                        </div>

                        <form id="wp-contact-form" onsubmit="cmSubmitWpContactForm(event)" class="space-y-4 text-xs">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="cm-contact-name" class="block font-bold text-slate-700 mb-1">Nome Completo *</label>
                                    <input type="text" id="cm-contact-name" required placeholder="Ex: João Silva" class="w-full px-3.5 py-3 rounded-lg bg-slate-50 border border-slate-300 focus:border-amber-500 focus:outline-none text-slate-900" />
                                </div>
                                <div>
                                    <label for="cm-contact-company" class="block font-bold text-slate-700 mb-1">Empresa ou Fazenda *</label>
                                    <input type="text" id="cm-contact-company" required placeholder="Ex: Construtora Norte / Fazenda" class="w-full px-3.5 py-3 rounded-lg bg-slate-50 border border-slate-300 focus:border-amber-500 focus:outline-none text-slate-900" />
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="cm-contact-phone" class="block font-bold text-slate-700 mb-1">Telefone / WhatsApp *</label>
                                    <input type="tel" id="cm-contact-phone" required placeholder="(65) 99999-9999" class="w-full px-3.5 py-3 rounded-lg bg-slate-50 border border-slate-300 focus:border-amber-500 focus:outline-none text-slate-900" />
                                </div>
                                <div>
                                    <label for="cm-contact-email" class="block font-bold text-slate-700 mb-1">E-mail *</label>
                                    <input type="email" id="cm-contact-email" required placeholder="compras@suaempresa.com.br" class="w-full px-3.5 py-3 rounded-lg bg-slate-50 border border-slate-300 focus:border-amber-500 focus:outline-none text-slate-900" />
                                </div>
                            </div>

                            <div>
                                <label for="cm-contact-message" class="block font-bold text-slate-700 mb-1">Peças, Serviços, Locação ou Dúvidas *</label>
                                <textarea id="cm-contact-message" required rows="5" placeholder="Informe os modelos das máquinas, part numbers das peças ou necessidade de locação e manutenção..." class="w-full px-3.5 py-3 rounded-lg bg-slate-50 border border-slate-300 focus:border-amber-500 focus:outline-none text-slate-900 resize-none"></textarea>
                            </div>

                            <button type="submit" class="w-full py-3.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-black uppercase tracking-wider text-xs transition-all flex items-center justify-center gap-2 shadow-md cursor-pointer">
                                <i data-lucide="send" class="w-4 h-4"></i>
                                <span>Enviar Contato via WhatsApp &amp; Atendimento</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<script>
function cmSubmitWpContactForm(e) {
    e.preventDefault();
    var name = (document.getElementById('cm-contact-name').value || '').trim();
    var company = (document.getElementById('cm-contact-company').value || '').trim();
    var phone = (document.getElementById('cm-contact-phone').value || '').trim();
    var email = (document.getElementById('cm-contact-email').value || '').trim();
    var msg = (document.getElementById('cm-contact-message').value || '').trim();

    var waNumber = <?php echo wp_json_encode($clean_wa_digits); ?>;
    var text = '*CONTATO PELO SITE COMMAQ*\n\n' +
        '*Nome:* ' + name + '\n' +
        '*Empresa/Fazenda:* ' + company + '\n' +
        '*Telefone:* ' + phone + '\n' +
        '*E-mail:* ' + email + '\n\n' +
        '*Mensagem:*\n' + msg;

    var formEl = document.getElementById('wp-contact-form');
    var successEl = document.getElementById('wp-contact-success-box');
    if (formEl) formEl.classList.add('hidden');
    if (successEl) successEl.classList.remove('hidden');

    window.open('https://wa.me/' + waNumber + '?text=' + encodeURIComponent(text), '_blank', 'noopener,noreferrer');
}

function cmResetContactForm() {
    var formEl = document.getElementById('wp-contact-form');
    var successEl = document.getElementById('wp-contact-success-box');
    if (formEl) {
        formEl.reset();
        formEl.classList.remove('hidden');
    }
    if (successEl) successEl.classList.add('hidden');
}
</script>

<?php
get_footer();
