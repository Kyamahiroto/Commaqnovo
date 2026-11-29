<?php
/**
 * Fallback Catalog Items Reader
 * Carrega os itens do catálogo CSV caso o usuário ainda não tenha executado a importação no banco.
 *
 * @package Com_Maquinas
 */

if (!defined('ABSPATH')) {
    exit;
}

$csv_path = get_template_directory() . '/data/produtos_commaq.csv';
$whatsapp = function_exists('cm_get_config') ? cm_get_config('whatsapp', '556536261010') : '556536261010';

// 7 Máquinas Oficiais COMMAQ dos Catálogos e Anexos Técnicos (PDFs)
$commaq_machines = array(
    array(
        'id'    => 'commaq-938-loader',
        'name'  => 'Pá Carregadeira COMMAQ 938 (3.000 kg / 1,8 m³)',
        'sku'   => 'CMQ-938-LDR',
        'cat'   => 'pas-carregadeiras',
        'cat_l' => 'PÁS CARREGADEIRAS',
        'brand' => 'COMMAQ',
        'desc'  => 'Motor Deutz 6 cil 125cv com bomba injetora, Joystick hidráulico, Cabine AC, Concha 1,8m³, Engate rápido, Cap 3.000kg, Peso op 11.000kg, Altura pino 4050mm.',
        'img'   => get_template_directory_uri() . '/assets/images/carregadeira_1.jpg'
    ),
    array(
        'id'    => 'commaq-930t-telescopic',
        'name'  => 'Pá -carregadeira telescópica 930t (Braço Telescópico)',
        'sku'   => 'CMQ-930T-TEL',
        'cat'   => 'pas-carregadeiras',
        'cat_l' => 'PÁS CARREGADEIRAS',
        'brand' => 'COMMAQ',
        'desc'  => 'Motor Weichai Deutz WP6G 125cv bomba injetora, Transmissão 32.000 BS428 / YJ315, Concha 1,6m³, Altura pino 5625mm, Altura despejo 4710mm, Cabine AC, rádio, câmera de ré, joystick e engate rápido.',
        'img'   => get_template_directory_uri() . '/assets/images/carregadeira_2.jpg'
    ),
    array(
        'id'    => 'commaq-937h-loader',
        'name'  => 'Pá Carregadeira COMMAQ 937H (Motor Cummins 130cv / 3t)',
        'sku'   => 'CMQ-937H-LDR',
        'cat'   => 'pas-carregadeiras',
        'cat_l' => 'PÁS CARREGADEIRAS',
        'brand' => 'COMMAQ',
        'desc'  => 'Motor Cummins 6 cil 130cv com bomba injetora, Comando via Joystick, Cabine AC, Concha 1,83m³, Cap 3.000kg, Peso operacional 10.200kg.',
        'img'   => get_template_directory_uri() . '/assets/images/carregadeira_3.jpg'
    ),
    array(
        'id'    => 'commaq-fd30-diesel-47m',
        'name'  => 'Empilhadeira FD30 Diesel - Torre Triplex 4,7m (3.000 kg)',
        'sku'   => 'CMQ-FD30-D47',
        'cat'   => 'empilhadeiras',
        'cat_l' => 'EMPILHADEIRAS',
        'brand' => 'COMMAQ',
        'desc'  => 'Capacidade 3t, Torre triplex 4,7m, Deslocador lateral, Motor Xinchai, Transmissão TCM, 4ª Via hidráulica para implemento, Cabine com coxim, Painel digital.',
        'img'   => get_template_directory_uri() . '/assets/images/empilhadeira_1.jpg'
    ),
    array(
        'id'    => 'commaq-fd30-glp-47m',
        'name'  => 'Empilhadeira FD30 GLP - Torre Triplex 4,7m (Nissan K25 / 3t)',
        'sku'   => 'CMQ-FD30-G47',
        'cat'   => 'empilhadeiras',
        'cat_l' => 'EMPILHADEIRAS',
        'brand' => 'COMMAQ',
        'desc'  => 'Capacidade 3t, Torre triplex 4,7m, Deslocador lateral, Motor Nissan K25, Transmissão TCM, Cabine com coxim, Painel digital com horímetro e alertas.',
        'img'   => get_template_directory_uri() . '/assets/images/empilhadeira_2.jpg'
    ),
    array(
        'id'    => 'commaq-fd30-glp-60m',
        'name'  => 'Empilhadeira FD30 GLP - Torre Triplex 6,0m (Nissan K25 / 6m)',
        'sku'   => 'CMQ-FD30-G60',
        'cat'   => 'empilhadeiras',
        'cat_l' => 'EMPILHADEIRAS',
        'brand' => 'COMMAQ',
        'desc'  => 'Capacidade 3t, Torre triplex 6m grande alcance, Deslocador lateral, Motor Nissan K25, Transmissão TCM, Cabine com coxim, Painel digital.',
        'img'   => get_template_directory_uri() . '/assets/images/empilhadeira_3.jpg'
    ),
    array(
        'id'    => 'commaq-fd30-diesel-60m',
        'name'  => 'Empilhadeira FD30 Diesel - Torre Triplex 6,0m (Motor Xinchai / 6m)',
        'sku'   => 'CMQ-FD30-D60',
        'cat'   => 'empilhadeiras',
        'cat_l' => 'EMPILHADEIRAS',
        'brand' => 'COMMAQ',
        'desc'  => 'Capacidade 3t, Torre triplex 6m, Deslocador lateral, Motor Xinchai Diesel, Transmissão TCM, 4ª Via hidráulica, Cabine com coxim, Painel digital.',
        'img'   => get_template_directory_uri() . '/assets/images/empilhadeira_4.jpg'
    )
);

foreach ($commaq_machines as $m) :
?>
    <div 
        class="catalog-item-card bg-white rounded-xl border border-slate-200 hover:border-amber-400 p-4 sm:p-5 flex flex-col md:flex-row items-start md:items-center justify-between gap-4 transition-all shadow-xs ring-1 ring-amber-400/20"
        data-id="<?php echo esc_attr($m['id']); ?>"
        data-name="<?php echo esc_attr(strtolower($m['name'])); ?>"
        data-pn="<?php echo esc_attr(strtolower($m['sku'])); ?>"
        data-brand="<?php echo esc_attr(strtolower($m['brand'])); ?>"
        data-cat="<?php echo esc_attr(strtolower($m['cat'])); ?>"
        data-desc="<?php echo esc_attr(strtolower($m['desc'])); ?>"
        data-stock="true"
    >
        <div class="flex items-center gap-4 w-full md:w-auto">
            <img 
                src="<?php echo esc_url($m['img']); ?>" 
                alt="<?php echo esc_attr($m['name']); ?>" 
                class="w-20 h-20 sm:w-24 sm:h-24 object-contain rounded-lg border border-slate-200 bg-white p-1 shrink-0"
                loading="lazy"
            />
            <div class="flex-1 min-w-0">
                <div class="flex flex-wrap items-center gap-2 mb-1">
                    <span class="font-mono font-bold text-xs bg-amber-500 text-slate-950 px-2 py-0.5 rounded font-black">
                        MÁQUINA OFICIAL
                    </span>
                    <span class="font-mono font-bold text-xs bg-slate-900 text-amber-400 px-2 py-0.5 rounded">
                        P/N: <?php echo esc_html($m['sku']); ?>
                    </span>
                    <span class="text-xs font-bold text-slate-800 bg-slate-100 px-2 py-0.5 rounded">
                        <?php echo esc_html($m['brand']); ?>
                    </span>
                    <span class="text-xs text-emerald-600 font-bold flex items-center gap-1">
                        <i data-lucide="check" class="w-3 h-3"></i> Pronta Entrega MT
                    </span>
                </div>
                <h3 class="font-extrabold text-base text-slate-900 hover:text-amber-600 transition-colors">
                    <?php echo esc_html($m['name']); ?>
                </h3>
                <p class="text-xs text-slate-600 mt-0.5 line-clamp-2">
                    <?php echo esc_html($m['desc']); ?>
                </p>
                <div class="flex flex-wrap gap-1.5 mt-2">
                    <span class="text-[10px] bg-amber-100 text-amber-900 px-2 py-0.5 rounded font-bold">
                        <?php echo esc_html($m['cat_l']); ?>
                    </span>
                    <span class="text-[10px] bg-emerald-50 text-emerald-800 px-2 py-0.5 rounded font-medium border border-emerald-200">
                        Peças &amp; Assistência Técnica em MT
                    </span>
                </div>
            </div>
        </div>

        <div class="flex flex-wrap sm:flex-nowrap items-center gap-2 w-full md:w-auto shrink-0 pt-2 md:pt-0 border-t md:border-t-0 border-slate-100">
            <a 
                href="https://wa.me/<?php echo esc_attr($whatsapp); ?>?text=Ol%C3%A1%20COMMAQ!%20Gostaria%20de%20cota%C3%A7%C3%A3o%20para%20a%20m%C3%A1quina:%20<?php echo rawurlencode($m['name']); ?>%20(Modelo:%20<?php echo rawurlencode($m['sku']); ?>)." 
                target="_blank" 
                rel="noopener noreferrer" 
                class="flex-1 sm:flex-none px-3.5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold transition-colors flex items-center justify-center gap-1 shadow-xs"
            >
                <i data-lucide="message-square" class="w-3.5 h-3.5"></i>
                <span>Cotar Máquina</span>
            </a>

            <button 
                type="button"
                onclick="addToQuote('<?php echo esc_js($m['id']); ?>', '<?php echo esc_js($m['name']); ?>', '<?php echo esc_js($m['sku']); ?>', '<?php echo esc_js($m['brand']); ?>', 'Sob Consulta')" 
                class="flex-1 sm:flex-none px-4 py-2 rounded-lg text-xs font-bold bg-amber-500 hover:bg-amber-400 text-slate-950 transition-colors flex items-center justify-center gap-1.5 cursor-pointer shadow-xs"
            >
                <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
                <span>Adicionar à Cotação</span>
            </button>
        </div>
    </div>
<?php
endforeach;

if (file_exists($csv_path) && ($handle = fopen($csv_path, 'r')) !== false) {
    $header = fgetcsv($handle, 2048, ',');
    $count = 0;

    while (($row = fgetcsv($handle, 2048, ',')) !== false) {
        if (empty($row[3])) continue; // Nome vazio
        $count++;
        
        $p_id   = !empty($row[0]) ? $row[0] : 'item-' . $count;
        $p_name = $row[3];
        $p_cat_raw = !empty($row[6]) ? $row[6] : 'PEÇAS';
        $p_cat_slug = sanitize_title($p_cat_raw);
        $p_sku  = !empty($row[7]) ? $row[7] : ('CM-' . str_pad($count, 4, '0', STR_PAD_LEFT));
        $p_img  = !empty($row[25]) ? $row[25] : '';
        
        // Brand identification from name
        $p_brand = 'Multimarcas';
        if (stripos($p_name, 'COMMAQ') !== false) $p_brand = 'COMMAQ';
        elseif (stripos($p_name, 'XGMA') !== false) $p_brand = 'XGMA';
        elseif (stripos($p_name, 'SDLG') !== false) $p_brand = 'SDLG';
        elseif (stripos($p_name, 'CAT') !== false || stripos($p_name, 'CATERPILLAR') !== false) $p_brand = 'Caterpillar';
        elseif (stripos($p_name, 'CASE') !== false) $p_brand = 'Case Construction';
        elseif (stripos($p_name, 'HYUNDAI') !== false) $p_brand = 'Hyundai';
        elseif (stripos($p_name, 'CLARK') !== false) $p_brand = 'Clark';
        elseif (stripos($p_name, 'HANGCHA') !== false) $p_brand = 'Hangcha';
        elseif (stripos($p_name, 'HELI') !== false) $p_brand = 'Heli';
        elseif (stripos($p_name, 'KOMATSU') !== false) $p_brand = 'Komatsu';
        elseif (stripos($p_name, 'VOLVO') !== false) $p_brand = 'Volvo CE';
        elseif (stripos($p_name, 'LIUGONG') !== false) $p_brand = 'LiuGong';
        elseif (stripos($p_name, 'MAXIMAL') !== false) $p_brand = 'Maximal';
        elseif (stripos($p_name, 'ISUZU') !== false) $p_brand = 'Isuzu';

        $cat_fallback = function_exists('com_maquinas_get_category_fallback_image') 
            ? com_maquinas_get_category_fallback_image($p_cat_slug) 
            : 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=600&q=80';

        $p_desc = !empty($row[23]) ? $row[23] : 'Peça técnica de reposição com procedência e nota fiscal.';
        if (!empty($p_img) && strpos($p_img, 'assets/') === 0) {
            $thumb = get_template_directory_uri() . '/' . ltrim($p_img, '/');
        } elseif (!empty($p_img) && filter_var($p_img, FILTER_VALIDATE_URL)) {
            $thumb = $p_img;
        } else {
            $thumb = $cat_fallback;
        }
        ?>
        <div 
            class="catalog-item-card bg-white rounded-xl border border-slate-200 hover:border-amber-400 p-4 sm:p-5 flex flex-col md:flex-row items-start md:items-center justify-between gap-4 transition-all shadow-xs"
            data-id="<?php echo esc_attr($p_id); ?>"
            data-name="<?php echo esc_attr(strtolower($p_name)); ?>"
            data-pn="<?php echo esc_attr(strtolower($p_sku)); ?>"
            data-brand="<?php echo esc_attr(strtolower($p_brand)); ?>"
            data-cat="<?php echo esc_attr(strtolower($p_cat_slug)); ?>"
            data-desc="<?php echo esc_attr(strtolower($p_desc)); ?>"
            data-stock="true"
        >
            <div class="flex items-center gap-4 w-full md:w-auto">
                <img 
                    src="<?php echo esc_url($thumb); ?>" 
                    alt="<?php echo esc_attr($p_name); ?>" 
                    class="w-20 h-20 sm:w-24 sm:h-24 object-cover rounded-lg border border-slate-200 shrink-0"
                    loading="lazy"
                    onerror="if(this.src!=='<?php echo esc_js($cat_fallback); ?>')this.src='<?php echo esc_js($cat_fallback); ?>';"
                />
                <div class="flex-1 min-w-0">
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <span class="font-mono font-bold text-xs bg-amber-100 text-amber-900 px-2 py-0.5 rounded border border-amber-300">
                            P/N: <?php echo esc_html($p_sku); ?>
                        </span>
                        <span class="text-xs font-bold text-slate-700 bg-slate-100 px-2 py-0.5 rounded">
                            <?php echo esc_html($p_brand); ?>
                        </span>
                        <span class="text-xs text-emerald-600 font-semibold flex items-center gap-1">
                            <i data-lucide="check" class="w-3 h-3"></i> Pronta Entrega
                        </span>
                    </div>
                    <h3 class="font-bold text-base text-slate-900 hover:text-amber-600 transition-colors">
                        <?php echo esc_html($p_name); ?>
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5 line-clamp-1">
                        <?php echo esc_html($p_desc); ?>
                    </p>
                    <div class="flex flex-wrap gap-1 mt-2">
                        <span class="text-[10px] bg-slate-100 text-slate-600 px-2 py-0.5 rounded font-medium">
                            <?php echo esc_html($p_cat_raw); ?>
                        </span>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap sm:flex-nowrap items-center gap-2 w-full md:w-auto shrink-0 pt-2 md:pt-0 border-t md:border-t-0 border-slate-100">
                <a 
                    href="https://wa.me/<?php echo esc_attr($whatsapp); ?>?text=Ol%C3%A1%20COMMAQ!%20Gostaria%20de%20cota%C3%A7%C3%A3o%20para%20o%20item:%20<?php echo rawurlencode($p_name); ?>%20(PN:%20<?php echo rawurlencode($p_sku); ?>)." 
                    target="_blank" 
                    rel="noopener noreferrer" 
                    class="flex-1 sm:flex-none px-3.5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold transition-colors flex items-center justify-center gap-1 shadow-xs"
                >
                    <i data-lucide="message-square" class="w-3.5 h-3.5"></i>
                    <span>Cotar WhatsApp</span>
                </a>

                <button 
                    type="button"
                    onclick="addToQuote('<?php echo esc_js($p_id); ?>', '<?php echo esc_js($p_name); ?>', '<?php echo esc_js($p_sku); ?>', '<?php echo esc_js($p_brand); ?>', 'Sob Consulta')" 
                    class="flex-1 sm:flex-none px-4 py-2 rounded-lg text-xs font-bold bg-amber-500 hover:bg-amber-400 text-slate-950 transition-colors flex items-center justify-center gap-1.5 cursor-pointer shadow-xs"
                >
                    <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
                    <span>Adicionar à Cotação</span>
                </button>
            </div>
        </div>
        <?php
    }
    fclose($handle);
}
