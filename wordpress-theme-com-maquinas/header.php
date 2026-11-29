<?php
/**
 * Header Template for Com Máquinas WordPress Theme
 *
 * @package Com_Maquinas
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> class="scroll-smooth">
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class('bg-slate-50 text-slate-800 antialiased selection:bg-amber-400 selection:text-slate-950'); ?>>
<?php wp_body_open(); ?>

<?php
$whatsapp          = function_exists('cm_get_site_content') ? cm_get_site_content('header', 'whatsapp', '556536261010') : '556536261010';
$phone             = function_exists('cm_get_site_content') ? cm_get_site_content('header', 'telefone', '(65) 3626-1010') : '(65) 3626-1010';
$header_horario    = function_exists('cm_get_site_content') ? cm_get_site_content('header', 'horario', 'Seg-Sex das 7:30 às 11:30 e das 13:00 às 17:30h') : 'Seg-Sex das 7:30 às 11:30 e das 13:00 às 17:30h';
$header_telefone   = function_exists('cm_get_site_content') ? cm_get_site_content('header', 'telefone', '(65) 3626-1010') : '(65) 3626-1010';
$header_local      = function_exists('cm_get_site_content') ? cm_get_site_content('header', 'localizacao', 'Rua S, Nº 269, Distrito Industrial - Cuiabá/MT') : 'Rua S, Nº 269, Distrito Industrial - Cuiabá/MT';
$email             = function_exists('cm_get_site_content') ? cm_get_site_content('contact', 'email', 'vendas@commaquinas.com.br') : 'vendas@commaquinas.com.br';
$alerta_topo       = function_exists('cm_get_site_content') ? cm_get_site_content('header', 'alerta', 'MÁQUINA PARADA? DESPACHAMOS PEÇAS HOJE MESMO PARA TODO O BRASIL VIA AÉREO E RODOVIÁRIO') : 'MÁQUINA PARADA? DESPACHAMOS PEÇAS HOJE MESMO PARA TODO O BRASIL VIA AÉREO E RODOVIÁRIO';
$link_catalogo     = function_exists('cm_get_config') ? cm_get_config('link_catalogo', get_template_directory_uri() . '/assets/catalogo-commaquinas-2026.pdf') : get_template_directory_uri() . '/assets/catalogo-commaquinas-2026.pdf';
$catalog_page_url  = function_exists('cm_get_theme_page_url') ? cm_get_theme_page_url('catalogo') : home_url('/catalogo/');
$contact_page_url  = function_exists('cm_get_theme_page_url') ? cm_get_theme_page_url('contato') : home_url('/contato/');
$account_page_url  = function_exists('cm_get_theme_page_url') ? cm_get_theme_page_url('minha-conta') : home_url('/minha-conta/');
$current_route_key = function_exists('cm_get_requested_theme_route') ? cm_get_requested_theme_route() : '';
$is_contact_active = is_page('contato') || $current_route_key === 'contato';
$is_catalog_active = is_page('catalogo') || $current_route_key === 'catalogo';
$is_home_active    = (is_front_page() || is_home()) && !$is_contact_active && !$is_catalog_active && $current_route_key === '';
$header_search_val = isset($_GET['q']) ? sanitize_text_field(wp_unslash($_GET['q'])) : (isset($_GET['busca']) ? sanitize_text_field(wp_unslash($_GET['busca'])) : (isset($_GET['s']) ? sanitize_text_field(wp_unslash($_GET['s'])) : get_search_query()));
?>

<!-- Top Urgent Dispatch Announcement Bar -->
<div class="bg-amber-500 text-slate-950 font-bold text-xs py-2 px-4 shadow-sm border-b border-amber-600/30">
    <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-2">
        <div class="flex items-center gap-2">
            <span class="inline-block w-2.5 h-2.5 rounded-full bg-slate-950 animate-pulse"></span>
            <span><?php echo esc_html($alerta_topo); ?></span>
        </div>
        <div class="hidden md:flex items-center gap-4 text-[11px]">
            <span>Televendas: <strong><?php echo esc_html($header_telefone); ?></strong></span>
            <span>•</span>
            <a href="https://wa.me/<?php echo esc_attr($whatsapp); ?>" target="_blank" class="hover:underline flex items-center gap-1 font-extrabold">
                Plantão WhatsApp
            </a>
        </div>
    </div>
</div>

<!-- Header Top Utility Bar: Horário & Localização Configuráveis -->
<div class="bg-slate-900 text-slate-300 text-[11px] py-1.5 px-4 border-b border-slate-800">
    <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-2">
        <div class="flex items-center gap-4 flex-wrap">
            <div class="flex items-center gap-1.5 text-amber-400 font-semibold">
                <i data-lucide="truck" class="w-3.5 h-3.5"></i>
                <span>Despacho Aéreo & Rodoviário Expresso</span>
            </div>
            <div class="flex items-center gap-1.5 text-slate-300">
                <i data-lucide="clock" class="w-3.5 h-3.5 text-slate-400"></i>
                <span><?php echo esc_html($header_horario); ?></span>
            </div>
            <div class="hidden lg:flex items-center gap-1.5 text-slate-400">
                <i data-lucide="map-pin" class="w-3.5 h-3.5 text-slate-500"></i>
                <span><?php echo esc_html($header_local); ?></span>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <div class="flex items-center gap-2 text-slate-400">
                <a href="https://instagram.com/commaqmt/" target="_blank" rel="noopener noreferrer" class="hover:text-pink-400 transition-colors" title="Instagram">
                    <i data-lucide="instagram" class="w-3.5 h-3.5"></i>
                </a>
                <a href="https://www.facebook.com/p/Centro-Oeste-Com%C3%A9rcio-De-M%C3%A1quinas-E-Movimenta%C3%A7%C3%A3o-Me-100067424528434/?_rdr" target="_blank" rel="noopener noreferrer" class="hover:text-blue-400 transition-colors" title="Facebook">
                    <i data-lucide="facebook" class="w-3.5 h-3.5"></i>
                </a>
            </div>
            <span class="text-slate-700">|</span>
            <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9]/', '', $header_telefone)); ?>" class="flex items-center gap-1 text-slate-200 hover:text-amber-400 font-bold transition-colors">
                <i data-lucide="phone" class="w-3.5 h-3.5 text-amber-400"></i>
                <span><?php echo esc_html($header_telefone); ?></span>
            </a>
            <span class="text-slate-700">|</span>
            <a href="mailto:<?php echo esc_attr($email); ?>" class="text-slate-400 hover:text-slate-200 transition-colors hidden sm:inline">
                <?php echo esc_html($email); ?>
            </a>
        </div>
    </div>
</div>

<!-- Main Navigation Header (White Header Bar matching preview) -->
<header class="sticky top-0 z-40 shadow-md">
    <div class="bg-white text-slate-900 border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="flex items-center justify-between h-20 gap-4">
                
                <!-- Logo Oficial COM Centro Oeste -->
                <a href="<?php echo esc_url(home_url('/')); ?>" class="flex items-center shrink-0 group" title="COM Centro Oeste - Máquinas e Manutenções">
                    <?php if (file_exists(get_template_directory() . '/assets/logo.svg')) : ?>
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/logo.svg'); ?>" 
                             alt="COM Centro Oeste - Máquinas e Manutenções" 
                             class="h-10 sm:h-12 w-auto object-contain transition-transform group-hover:scale-105 duration-200" />
                    <?php else : ?>
                        <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-amber-400 to-amber-600 text-slate-950 flex items-center justify-center font-black text-xl shadow-md border-2 border-amber-300">
                            CM
                        </div>
                        <div class="flex flex-col ml-3">
                            <span class="font-extrabold text-xl tracking-tight text-slate-900 leading-none">
                                COM <span class="text-amber-500">CENTRO OESTE</span>
                            </span>
                            <span class="text-[10px] uppercase font-bold text-slate-500 tracking-wider mt-1">
                                Máquinas e Manutenções
                            </span>
                        </div>
                    <?php endif; ?>
                </a>

                <!-- Search Bar in Header -->
                <div class="hidden lg:flex flex-1 max-w-xl mx-6">
                    <form role="search" method="get" action="<?php echo esc_url($catalog_page_url); ?>" class="w-full relative">
                        <input 
                            type="search" 
                            name="q" 
                            value="<?php echo esc_attr($header_search_val); ?>"
                            placeholder="O que você está procurando?" 
                            class="w-full bg-slate-100 border border-slate-300 text-slate-900 rounded-xl py-2.5 pl-4 pr-10 text-xs focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 focus:bg-white transition-all placeholder:text-slate-400"
                        />
                        <button type="submit" aria-label="Buscar no catálogo" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-amber-600 cursor-pointer">
                            <i data-lucide="search" class="w-4 h-4"></i>
                        </button>
                    </form>
                </div>

                <!-- Header Quick Actions -->
                <div class="flex items-center gap-2.5">
                    
                    <!-- Área do Cliente: Olá [Nome] ou Entrar / Criar Conta -->
                    <div class="flex items-center gap-1.5">
                        <?php if (is_user_logged_in()) : 
                            $current_wp_user = wp_get_current_user();
                            $first_name = !empty($current_wp_user->first_name) ? $current_wp_user->first_name : $current_wp_user->display_name;
                            $first_name = explode(' ', trim($first_name))[0];
                        ?>
                            <a 
                                href="<?php echo esc_url(home_url('/minha-conta/')); ?>" 
                                class="inline-flex items-center gap-2 bg-slate-900 hover:bg-slate-800 text-white border border-slate-700 px-3 py-2 rounded-xl text-xs font-bold transition-all shadow-xs"
                                title="Acessar Minha Conta e Meus Pedidos"
                            >
                                <div class="w-6 h-6 rounded-full bg-amber-500 text-slate-950 flex items-center justify-center font-black text-xs shrink-0">
                                    <?php echo esc_html(strtoupper(substr($first_name, 0, 1))); ?>
                                </div>
                                <div class="hidden sm:flex flex-col text-left leading-tight">
                                    <span class="text-[10px] text-amber-400 font-black tracking-wider">Olá, <?php echo esc_html($first_name); ?>!</span>
                                    <span class="text-xs text-slate-200">Minha Conta</span>
                                </div>
                            </a>
                        <?php else : ?>
                            <a 
                                href="<?php echo esc_url(home_url('/minha-conta/?action=login')); ?>" 
                                class="inline-flex items-center gap-1.5 bg-slate-100 hover:bg-slate-200 text-slate-800 hover:text-amber-600 border border-slate-300 px-3 py-2 rounded-xl text-xs font-bold transition-all shadow-xs"
                                title="Entrar na Área do Cliente"
                            >
                                <i data-lucide="user" class="w-4 h-4 text-amber-600"></i>
                                <span>Entrar</span>
                            </a>
                            <a 
                                href="<?php echo esc_url(home_url('/minha-conta/?action=register')); ?>" 
                                class="hidden sm:inline-flex items-center gap-1.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-black px-3 py-2 rounded-xl text-xs transition-all shadow-xs"
                                title="Criar nova conta na COMMAQ"
                            >
                                <span>Criar Conta</span>
                            </a>
                        <?php endif; ?>
                    </div>

                    <!-- Plaqueta / Chassi Button -->
                    <button 
                        type="button"
                        onclick="openChassisModal()" 
                        class="hidden sm:inline-flex items-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-800 border border-slate-300 px-3.5 py-2 rounded-xl text-xs font-bold transition-all shadow-xs cursor-pointer"
                    >
                        <i data-lucide="scan" class="w-4 h-4 text-amber-600"></i>
                        <span>Cotação por Plaqueta</span>
                    </button>

                    <!-- WhatsApp Direct -->
                    <a 
                        href="https://wa.me/<?php echo esc_attr($whatsapp); ?>?text=Ol%C3%A1!%20Preciso%20de%20cota%C3%A7%C3%A3o%20de%20pe%C3%A7as%20urgente." 
                        target="_blank" 
                        class="hidden md:inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-500 text-white px-3.5 py-2 rounded-xl text-xs font-bold transition-all shadow-md"
                    >
                        <i data-lucide="message-circle" class="w-4 h-4"></i>
                        <span>Vendedor Online</span>
                    </a>

                    <!-- Quotation Drawer Trigger -->
                    <button 
                        type="button"
                        onclick="toggleQuoteDrawer()" 
                        class="relative flex items-center gap-2 bg-amber-500 hover:bg-amber-400 text-slate-950 font-black px-3.5 sm:px-4 py-2.5 rounded-xl text-xs uppercase tracking-wider transition-all shadow-lg cursor-pointer"
                        id="quote-cart-btn"
                    >
                        <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                        <span class="hidden sm:inline">Cotação</span>
                        <span id="quote-counter" class="bg-slate-950 text-amber-400 text-[10px] w-5 h-5 rounded-full flex items-center justify-center font-extrabold ml-0.5">
                            0
                        </span>
                    </button>

                    <!-- Mobile Menu Hamburger Button -->
                    <button 
                        type="button"
                        onclick="toggleMobileMenu()" 
                        class="md:hidden p-2 rounded-xl text-slate-700 hover:text-slate-900 hover:bg-slate-100 border border-slate-300 transition-colors focus:outline-none"
                        aria-label="Abrir Menu de Navegação"
                    >
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>

                </div>

            </div>

            <!-- Mobile Search Bar (Only visible on small screens) -->
            <div class="md:hidden pb-3 pt-1 border-t border-slate-200">
                <form role="search" method="get" action="<?php echo esc_url($catalog_page_url); ?>" class="relative w-full">
                    <input 
                        type="search" 
                        name="q" 
                        value="<?php echo esc_attr($header_search_val); ?>"
                        placeholder="O que você está procurando? (Nome, Part Number...)" 
                        class="w-full bg-slate-100 border border-slate-300 text-slate-900 rounded-lg py-2 pl-9 pr-10 text-xs focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 placeholder:text-slate-400 focus:bg-white"
                    />
                    <button type="submit" aria-label="Buscar no catálogo" class="absolute left-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-amber-600 cursor-pointer">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Submenu Clean e Profissional (Organizado e espaçoso, sem deformações) -->
    <nav class="hidden md:block bg-slate-900 border-t border-slate-800 text-white shadow-inner relative z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex items-center justify-between text-xs font-semibold gap-3">
            
            <!-- Grupo Principal Fixo (Nunca deformado por scroll horizontal) -->
            <div class="flex items-center gap-2 shrink-0 py-1.5">
                <!-- Início -->
                <a 
                    href="<?php echo esc_url(home_url('/')); ?>" 
                    class="px-3.5 py-2 rounded-lg transition-colors uppercase tracking-wider font-bold <?php echo $is_home_active ? 'text-amber-400 bg-slate-800' : 'text-slate-300 hover:text-white hover:bg-slate-800/80'; ?>"
                >
                    Início
                </a>

                <!-- Catálogo Geral com Badge -->
                <a 
                    href="<?php echo esc_url($catalog_page_url); ?>" 
                    class="flex items-center gap-1.5 px-3.5 py-2 rounded-lg transition-colors uppercase tracking-wider font-bold cursor-pointer <?php echo $is_catalog_active ? 'text-amber-400 bg-slate-800' : 'text-slate-300 hover:text-white hover:bg-slate-800/80'; ?>"
                >
                    <span>Catálogo</span>
                    <span class="text-[10px] bg-amber-500 text-slate-950 font-black px-1.5 py-0.5 rounded-full">
                        +560
                    </span>
                </a>

                <!-- Serviços (Locação & Manutenção) -->
                <a 
                    href="<?php echo esc_url(home_url('/#servicos')); ?>" 
                    class="px-3.5 py-2 text-slate-300 hover:text-white hover:bg-slate-800/80 rounded-lg transition-colors uppercase tracking-wider font-bold"
                >
                    Serviços
                </a>

                <!-- Contato -->
                <a 
                    href="<?php echo esc_url($contact_page_url); ?>" 
                    class="px-3.5 py-2 rounded-lg transition-colors uppercase tracking-wider font-bold <?php echo $is_contact_active ? 'text-amber-400 bg-slate-800' : 'text-slate-300 hover:text-white hover:bg-slate-800/80'; ?>"
                >
                    Contato
                </a>

                <!-- Dropdown Todas as Categorias com Campo de Busca Instantânea (ISOLADO de overflow) -->
                <div class="relative shrink-0" id="wp-categories-dropdown-wrapper">
                    <button 
                        type="button"
                        onclick="toggleWpCategoriesDropdown(event)" 
                        class="flex items-center gap-2 bg-amber-500 hover:bg-amber-400 text-slate-950 py-2 px-3.5 rounded-lg font-bold transition-colors uppercase tracking-wider cursor-pointer shadow-sm"
                        id="wp-categories-trigger-btn"
                    >
                        <span>Todas as Categorias</span>
                        <i data-lucide="chevron-down" class="w-4 h-4"></i>
                    </button>

                    <!-- Dropdown Panel -->
                    <div 
                        id="wp-categories-dropdown-menu" 
                        class="hidden absolute left-0 top-full mt-1.5 w-80 bg-white text-slate-800 shadow-2xl border border-slate-200 rounded-xl py-2 z-50 overflow-hidden"
                    >
                        <!-- Search inside dropdown -->
                        <div class="px-3 pt-1 pb-2 border-b border-slate-100">
                            <div class="relative">
                                <input 
                                    type="text" 
                                    id="wp-cat-filter-input" 
                                    onkeyup="filterWpCategories()" 
                                    placeholder="Filtrar departamentos..." 
                                    class="w-full bg-slate-100 text-slate-800 text-[11px] rounded-lg pl-7 pr-3 py-1.5 focus:outline-none focus:ring-1 focus:ring-amber-500 border border-slate-200"
                                />
                                <i data-lucide="search" class="w-3.5 h-3.5 text-slate-400 absolute left-2 top-2"></i>
                            </div>
                        </div>

                        <!-- Category List -->
                        <div class="max-h-80 overflow-y-auto" id="wp-categories-list">
                            <button 
                                type="button"
                                onclick="filterWpCatalog('all', 'Todas as Peças')" 
                                class="w-full text-left px-4 py-2 hover:bg-amber-50 text-xs font-bold border-b border-slate-100 flex items-center justify-between text-slate-900 cursor-pointer"
                            >
                                <span>Ver Todas as Peças</span>
                                <span class="text-[10px] bg-amber-500 text-slate-950 font-black px-1.5 py-0.5 rounded">
                                    +560
                                </span>
                            </button>

                            <?php
                            $all_categories = get_terms(array(
                                'taxonomy'   => 'categoria_peca',
                                'hide_empty' => false,
                                'number'     => 50,
                            ));

                            if (!empty($all_categories) && !is_wp_error($all_categories)) :
                                foreach ($all_categories as $c_term) : ?>
                                    <button 
                                        type="button"
                                        onclick="filterWpCatalog('<?php echo esc_js($c_term->slug); ?>', '<?php echo esc_js($c_term->name); ?>')" 
                                        class="wp-cat-link-item w-full text-left px-4 py-2 hover:bg-amber-50 text-xs text-slate-700 hover:text-amber-600 transition-colors flex items-center justify-between cursor-pointer"
                                        data-name="<?php echo esc_attr(strtolower($c_term->name)); ?>"
                                    >
                                        <span class="truncate"><?php echo esc_html($c_term->name); ?></span>
                                        <?php if ($c_term->count > 0) : ?>
                                            <span class="text-[10px] text-slate-400 font-mono">(<?php echo esc_html($c_term->count); ?>)</span>
                                        <?php endif; ?>
                                    </button>
                                <?php endforeach;
                            else : ?>
                                <button type="button" onclick="filterWpCatalog('venda-de-maquinas', 'Venda de Máquinas')" class="wp-cat-link-item w-full text-left px-4 py-2 hover:bg-amber-50 text-xs text-slate-700 cursor-pointer">VENDA DE MÁQUINAS</button>
                                <button type="button" onclick="filterWpCatalog('pecas', 'Peças Pesadas')" class="wp-cat-link-item w-full text-left px-4 py-2 hover:bg-amber-50 text-xs text-slate-700 cursor-pointer">PEÇAS PESADAS</button>
                                <button type="button" onclick="filterWpCatalog('motor', 'Motor')" class="wp-cat-link-item w-full text-left px-4 py-2 hover:bg-amber-50 text-xs text-slate-700 cursor-pointer">MOTOR</button>
                                <button type="button" onclick="filterWpCatalog('transmissao', 'Transmissão')" class="wp-cat-link-item w-full text-left px-4 py-2 hover:bg-amber-50 text-xs text-slate-700 cursor-pointer">TRANSMISSÃO</button>
                                <button type="button" onclick="filterWpCatalog('rolamentos', 'Rolamentos')" class="wp-cat-link-item w-full text-left px-4 py-2 hover:bg-amber-50 text-xs text-slate-700 cursor-pointer">ROLAMENTOS</button>
                                <button type="button" onclick="filterWpCatalog('filtros', 'Filtros')" class="wp-cat-link-item w-full text-left px-4 py-2 hover:bg-amber-50 text-xs text-slate-700 cursor-pointer">FILTROS</button>
                                <button type="button" onclick="filterWpCatalog('sistema-de-freio', 'Freios')" class="wp-cat-link-item w-full text-left px-4 py-2 hover:bg-amber-50 text-xs text-slate-700 cursor-pointer">FREIOS</button>
                                <button type="button" onclick="filterWpCatalog('sistema-hidraulico', 'Hidráulica')" class="wp-cat-link-item w-full text-left px-4 py-2 hover:bg-amber-50 text-xs text-slate-700 cursor-pointer">SISTEMA HIDRÁULICO</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="h-5 w-px bg-slate-800 mx-1 shrink-0"></div>
            </div>

            <!-- Botões de Acesso Rápido aos Principais Departamentos (Contido em faixa rolável sem deformar o menu) -->
            <div class="flex items-center gap-1 overflow-x-auto py-1.5 scrollbar-none min-w-0 flex-1">
                <button 
                    type="button" 
                    onclick="filterWpCatalog('motor', 'Motor')"
                    class="px-2.5 py-1.5 text-slate-300 hover:text-amber-400 hover:bg-slate-800/80 rounded-lg transition-colors whitespace-nowrap cursor-pointer text-xs shrink-0"
                >
                    Motor
                </button>
                <button 
                    type="button" 
                    onclick="filterWpCatalog('transmissao', 'Transmissão')"
                    class="px-2.5 py-1.5 text-slate-300 hover:text-amber-400 hover:bg-slate-800/80 rounded-lg transition-colors whitespace-nowrap cursor-pointer text-xs shrink-0"
                >
                    Transmissão
                </button>
                <button 
                    type="button" 
                    onclick="filterWpCatalog('rolamentos', 'Rolamentos')"
                    class="px-2.5 py-1.5 text-slate-300 hover:text-amber-400 hover:bg-slate-800/80 rounded-lg transition-colors whitespace-nowrap cursor-pointer text-xs shrink-0"
                >
                    Rolamentos
                </button>
                <button 
                    type="button" 
                    onclick="filterWpCatalog('filtros', 'Filtros')"
                    class="px-2.5 py-1.5 text-slate-300 hover:text-amber-400 hover:bg-slate-800/80 rounded-lg transition-colors whitespace-nowrap cursor-pointer text-xs shrink-0"
                >
                    Filtros
                </button>
                <button 
                    type="button" 
                    onclick="filterWpCatalog('sistema-de-freio', 'Freios')"
                    class="px-2.5 py-1.5 text-slate-300 hover:text-amber-400 hover:bg-slate-800/80 rounded-lg transition-colors whitespace-nowrap cursor-pointer text-xs shrink-0"
                >
                    Freios
                </button>
                <button 
                    type="button" 
                    onclick="filterWpCatalog('sistema-hidraulico', 'Hidráulica')"
                    class="px-2.5 py-1.5 text-slate-300 hover:text-amber-400 hover:bg-slate-800/80 rounded-lg transition-colors whitespace-nowrap cursor-pointer text-xs shrink-0"
                >
                    Hidráulica
                </button>
                <button 
                    type="button" 
                    onclick="filterWpCatalog('pas-carregadeiras', 'Pás Carregadeiras')"
                    class="px-2.5 py-1.5 text-slate-300 hover:text-amber-400 hover:bg-slate-800/80 rounded-lg transition-colors whitespace-nowrap cursor-pointer text-xs shrink-0"
                >
                    Pás Carregadeiras
                </button>
                <button 
                    type="button" 
                    onclick="filterWpCatalog('empilhadeiras', 'Empilhadeiras')"
                    class="px-2.5 py-1.5 text-slate-300 hover:text-amber-400 hover:bg-slate-800/80 rounded-lg transition-colors whitespace-nowrap cursor-pointer text-xs shrink-0"
                >
                    Empilhadeiras
                </button>
            </div>

            <!-- Botão Baixar Catálogo PDF (Destaque limpo na extremidade direita) -->
            <div class="flex items-center shrink-0 py-1.5 pl-2 border-l border-slate-800">
                <a 
                    href="<?php echo esc_url($link_catalogo); ?>" 
                    download="catalogo-commaquinas-2026.pdf"
                    class="inline-flex items-center gap-1.5 bg-amber-500 hover:bg-amber-400 text-slate-950 px-3 py-1.5 rounded-lg text-xs font-bold transition-all shadow hover:shadow-amber-500/20"
                    title="Baixar Catálogo Geral de Peças e Máquinas em PDF"
                >
                    <i data-lucide="file-text" class="w-3.5 h-3.5 text-slate-950"></i>
                    <span>Baixar Catálogo PDF</span>
                </a>
            </div>

        </div>
    </nav>
</header>

<!-- Mobile Navigation Drawer -->
<div id="mobile-nav-drawer" class="fixed inset-0 z-50 hidden transition-opacity duration-300">
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm" onclick="toggleMobileMenu()"></div>
    
    <!-- Drawer Content -->
    <div class="relative ml-auto w-full max-w-xs bg-slate-950 text-white h-full shadow-2xl flex flex-col p-5 overflow-y-auto border-l border-slate-800">
        <div class="flex items-center justify-between pb-4 border-b border-slate-800">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-amber-500 text-slate-950 font-black flex items-center justify-center text-sm">
                    CM
                </div>
                <span class="font-bold text-sm tracking-wide">Menu COMMAQ</span>
            </div>
            <button onclick="toggleMobileMenu()" class="p-1.5 text-slate-400 hover:text-white rounded-lg hover:bg-slate-900">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <div class="py-4 space-y-2 border-b border-slate-800">
            <a href="<?php echo esc_url(home_url('/')); ?>" onclick="toggleMobileMenu()" class="flex items-center justify-between p-2.5 rounded-lg hover:bg-slate-900 text-slate-200 font-semibold text-sm">
                <span>Início</span>
                <i data-lucide="chevron-right" class="w-4 h-4 text-slate-500"></i>
            </a>
            <a href="<?php echo esc_url($catalog_page_url); ?>" onclick="toggleMobileMenu()" class="flex items-center justify-between p-2.5 rounded-lg hover:bg-slate-900 text-slate-200 hover:text-white font-bold text-sm">
                <span>Catálogo Completo (+560)</span>
                <span class="bg-amber-500 text-slate-950 text-[10px] font-black px-2 py-0.5 rounded-full">560+</span>
            </a>
            <a href="<?php echo esc_url(home_url('/#servicos')); ?>" onclick="toggleMobileMenu()" class="flex items-center justify-between p-2.5 rounded-lg hover:bg-slate-900 text-amber-400 font-bold text-sm">
                <span>Nossos Serviços (Locação &amp; Manutenção)</span>
                <i data-lucide="wrench" class="w-4 h-4 text-amber-400"></i>
            </a>
            <a href="<?php echo esc_url($contact_page_url); ?>" onclick="toggleMobileMenu()" class="flex items-center justify-between p-2.5 rounded-lg hover:bg-slate-900 font-bold text-sm <?php echo $is_contact_active ? 'bg-slate-900 text-amber-400' : 'text-slate-200 hover:text-amber-400'; ?>">
                <span>Contato</span>
                <i data-lucide="phone" class="w-4 h-4 text-amber-400"></i>
            </a>
            <div class="grid grid-cols-2 gap-2 pt-1">
                <a href="<?php echo esc_url(home_url('/minha-conta/?action=login')); ?>" onclick="toggleMobileMenu()" class="flex items-center justify-center gap-1.5 p-2 rounded-lg bg-slate-900 hover:bg-slate-800 text-slate-200 text-xs font-bold border border-slate-800">
                    <i data-lucide="user" class="w-3.5 h-3.5 text-amber-400"></i>
                    <span>Entrar</span>
                </a>
                <a href="<?php echo esc_url(home_url('/minha-conta/?action=register')); ?>" onclick="toggleMobileMenu()" class="flex items-center justify-center gap-1.5 p-2 rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-black">
                    <span>Criar Conta</span>
                </a>
            </div>
            <button onclick="openChassisModal(); toggleMobileMenu();" class="w-full flex items-center justify-between p-2.5 rounded-lg hover:bg-slate-900 text-amber-400 font-semibold text-sm text-left">
                <span class="flex items-center gap-2">
                    <i data-lucide="scan" class="w-4 h-4 text-amber-400"></i>
                    Cotação por Plaqueta
                </span>
                <i data-lucide="chevron-right" class="w-4 h-4 text-slate-500"></i>
            </button>
            <a href="<?php echo esc_url($link_catalogo); ?>" download class="flex items-center justify-between p-2.5 rounded-lg bg-amber-500 text-slate-950 font-bold text-xs uppercase tracking-wider">
                <span class="flex items-center gap-2">
                    <i data-lucide="file-text" class="w-4 h-4"></i>
                    Baixar Catálogo em PDF
                </span>
                <i data-lucide="download" class="w-4 h-4"></i>
            </a>
        </div>

        <div class="py-4 border-b border-slate-800">
            <span class="text-[11px] uppercase tracking-wider text-slate-500 font-bold block mb-2 px-2">Departamentos</span>
            <div class="space-y-1 max-h-48 overflow-y-auto">
                <?php if (!empty($all_categories) && !is_wp_error($all_categories)) :
                    foreach (array_slice($all_categories, 0, 8) as $m_cat) : ?>
                        <a href="<?php echo esc_url(get_term_link($m_cat)); ?>" class="block px-2.5 py-1.5 rounded text-xs text-slate-300 hover:text-amber-400 hover:bg-slate-900">
                            <?php echo esc_html($m_cat->name); ?>
                        </a>
                    <?php endforeach;
                endif; ?>
            </div>
        </div>

        <div class="mt-auto pt-4 space-y-3">
            <a 
                href="https://wa.me/<?php echo esc_attr($whatsapp); ?>?text=Ol%C3%A1!%20Gostaria%20de%20atendimento%20da%20COMMAQ." 
                target="_blank" 
                class="w-full flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-500 text-white font-bold py-2.5 px-3 rounded-xl text-xs shadow"
            >
                <i data-lucide="message-circle" class="w-4 h-4"></i>
                <span>Chamar Vendedor Online</span>
            </a>
            <div class="text-[11px] text-slate-400 space-y-1">
                <p class="flex items-center gap-1.5"><i data-lucide="phone" class="w-3.5 h-3.5 text-amber-400"></i> <?php echo esc_html($header_telefone); ?></p>
                <p class="flex items-center gap-1.5"><i data-lucide="clock" class="w-3.5 h-3.5 text-slate-500"></i> <?php echo esc_html($header_horario); ?></p>
            </div>
        </div>
    </div>
</div>

<script>
function toggleWpCategoriesDropdown(e) {
    if (e) e.stopPropagation();
    var menu = document.getElementById('wp-categories-dropdown-menu');
    if (menu) {
        menu.classList.toggle('hidden');
    }
}

function filterWpCategories() {
    var input = document.getElementById('wp-cat-filter-input');
    var filter = input.value.toLowerCase();
    var items = document.querySelectorAll('.wp-cat-link-item');
    items.forEach(function(item) {
        var text = item.getAttribute('data-name') || item.innerText.toLowerCase();
        if (text.indexOf(filter) > -1) {
            item.style.display = 'flex';
        } else {
            item.style.display = 'none';
        }
    });
}

function toggleMobileMenu() {
    var drawer = document.getElementById('mobile-nav-drawer');
    if (drawer) {
        drawer.classList.toggle('hidden');
    }
}

function filterWpCatalog(catSlug, catName) {
    var menu = document.getElementById('wp-categories-dropdown-menu');
    if (menu) menu.classList.add('hidden');

    // If on the dedicated /catalogo/ page
    if (typeof setCatalogCategory === 'function') {
        setCatalogCategory(catSlug);
        window.scrollTo({ top: 0, behavior: 'smooth' });
        return;
    }

    // Otherwise redirect to the dedicated /catalogo/ page with the filter parameter
    var targetUrl = '<?php echo esc_url(home_url('/catalogo/')); ?>';
    if (catSlug && catSlug !== 'all') {
        targetUrl += '?categoria_peca=' + encodeURIComponent(catSlug);
    }
    window.location.href = targetUrl;
}

document.addEventListener('click', function(e) {
    var wrapper = document.getElementById('wp-categories-dropdown-wrapper');
    var menu = document.getElementById('wp-categories-dropdown-menu');
    if (wrapper && menu && !wrapper.contains(e.target)) {
        menu.classList.add('hidden');
    }
});
</script>
