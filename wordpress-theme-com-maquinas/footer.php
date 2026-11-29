<?php
/**
 * Footer Template for COMMAQ WordPress Theme
 *
 * @package Com_Maquinas
 */

$whatsapp_raw    = function_exists('cm_get_site_content') ? cm_get_site_content('header', 'whatsapp', '') : '';
$whatsapp        = $whatsapp_raw ?: (function_exists('cm_get_config') ? cm_get_config('whatsapp', '556536261010') : get_theme_mod('com_maquinas_whatsapp', '556536261010'));
$phone           = function_exists('cm_get_site_content') ? cm_get_site_content('footer', 'phone', function_exists('cm_get_config') ? cm_get_config('phone', '(65) 3626-1010') : '(65) 3626-1010') : '(65) 3626-1010';
$whatsapp_label  = function_exists('cm_get_site_content') ? cm_get_site_content('footer', 'whatsapp', $phone) : $phone;
$email           = function_exists('cm_get_site_content') ? cm_get_site_content('footer', 'email', function_exists('cm_get_config') ? cm_get_config('email', 'vendas@commaquinas.com.br') : 'vendas@commaquinas.com.br') : 'vendas@commaquinas.com.br';
$whatsapp_msg    = function_exists('cm_get_config') ? cm_get_config('whatsapp_mensagem', 'Olá! Estou no site da COMMAQ e gostaria de um orçamento de peças.') : 'Olá! Estou no site da COMMAQ e gostaria de um orçamento de peças.';
$floating_active = function_exists('cm_get_config') ? cm_get_config('whatsapp_flutuante_ativo', '1') : '1';
$horario         = function_exists('cm_get_site_content') ? cm_get_site_content('footer', 'hours', function_exists('cm_get_config') ? cm_get_config('horario', 'Seg-Sex das 7:30 às 11:30 e das 13:00 às 17:30h') : 'Seg-Sex das 7:30 às 11:30 e das 13:00 às 17:30h') : 'Seg-Sex das 7:30 às 11:30 e das 13:00 às 17:30h';
$endereco        = function_exists('cm_get_site_content') ? cm_get_site_content('footer', 'address', function_exists('cm_get_config') ? cm_get_config('endereco', 'Rua S, Nº 269, Complemento Quadra 14, lotes 50 - Cuiabá, Mato Grosso') : 'Rua S, Nº 269, Complemento Quadra 14, lotes 50 - Cuiabá, Mato Grosso') : 'Rua S, Nº 269, Complemento Quadra 14, lotes 50 - Cuiabá, Mato Grosso';
$footer_about    = function_exists('cm_get_site_content') ? cm_get_site_content('footer', 'about', 'Distribuidora e comércio de peças de reposição para escavadeiras, pás carregadeiras, retroescavadeiras, motoniveladoras e tratores de esteira. Agilidade de despacho para não deixar sua máquina parar.') : 'Distribuidora e comércio de peças de reposição para escavadeiras, pás carregadeiras, retroescavadeiras, motoniveladoras e tratores de esteira. Agilidade de despacho para não deixar sua máquina parar.';
$cnpj            = function_exists('cm_get_site_content') ? cm_get_site_content('footer', 'cnpj', function_exists('cm_get_config') ? cm_get_config('cnpj', '15.381.425/0001-83') : '15.381.425/0001-83') : '15.381.425/0001-83';
$razao_social    = function_exists('cm_get_site_content') ? cm_get_site_content('footer', 'razao', function_exists('cm_get_config') ? cm_get_config('razao_social', 'Centro Oeste Comércio de Máquinas de Movimentação') : 'Centro Oeste Comércio de Máquinas de Movimentação') : 'Centro Oeste Comércio de Máquinas de Movimentação';
$link_catalogo   = function_exists('cm_get_config') ? cm_get_config('link_catalogo', get_template_directory_uri() . '/assets/catalogo-commaquinas-2026.pdf') : get_template_directory_uri() . '/assets/catalogo-commaquinas-2026.pdf';
$clean_tel_link  = preg_replace('/\D+/', '', $phone);
?>

<footer class="bg-slate-950 text-slate-400 text-xs border-t border-slate-800">
    
    <!-- Top Highlights Strip -->
    <div class="border-b border-slate-800/80 py-8 bg-slate-900/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400 shrink-0">
                    <i data-lucide="truck" class="w-5 h-5"></i>
                </div>
                <div>
                    <h5 class="text-white font-bold text-sm">Despacho para Todo o Brasil</h5>
                    <p class="text-slate-400 text-xs mt-0.5">Parcerias com as melhores transportadoras e frete aéreo</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400 shrink-0">
                    <i data-lucide="shield-check" class="w-5 h-5"></i>
                </div>
                <div>
                    <h5 class="text-white font-bold text-sm">Garantia e Procedência</h5>
                    <p class="text-slate-400 text-xs mt-0.5">Peças inspecionadas e 100% com Nota Fiscal Eletrônica</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400 shrink-0">
                    <i data-lucide="credit-card" class="w-5 h-5"></i>
                </div>
                <div>
                    <h5 class="text-white font-bold text-sm">Faturamento Facilitado</h5>
                    <p class="text-slate-400 text-xs mt-0.5">Boleto bancário a prazo para empresas e produtores rurais</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Footer Grid -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-12 sm:py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8 lg:gap-10">
            
            <div class="lg:col-span-4 space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-amber-500 text-slate-950 flex items-center justify-center font-extrabold text-lg border-2 border-amber-400">
                        CQ
                    </div>
                    <div>
                        <span class="font-extrabold text-xl text-white tracking-tight block">
                            COMMAQ
                        </span>
                        <span class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">
                            Peças para Máquinas Pesadas & Tratores
                        </span>
                    </div>
                </div>

                <p class="text-slate-400 leading-relaxed text-xs pr-4">
                    <?php echo esc_html($footer_about); ?>
                </p>

                <!-- Endereço Atualizado -->
                <div class="pt-2 text-slate-300 space-y-1.5 bg-slate-900/60 p-3.5 rounded-xl border border-slate-800 text-xs">
                    <p class="flex items-start gap-2">
                        <i data-lucide="map-pin" class="w-4 h-4 text-amber-400 shrink-0 mt-0.5"></i>
                        <span><strong>Endereço:</strong> <?php echo wp_kses_post($endereco); ?></span>
                    </p>
                    <p class="flex items-center gap-2 pt-1 border-t border-slate-800 text-slate-300">
                        <i data-lucide="clock" class="w-4 h-4 text-amber-400 shrink-0"></i>
                        <span><strong>Horário:</strong> <?php echo wp_kses_post($horario); ?></span>
                    </p>
                </div>

                <!-- Redes Sociais -->
                <div class="pt-2">
                    <span class="text-[11px] font-bold text-slate-300 uppercase tracking-wider block mb-2">Redes Sociais:</span>
                    <div class="flex items-center gap-2.5">
                        <a href="https://instagram.com/commaqmt/" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 bg-gradient-to-r from-purple-600 via-pink-600 to-amber-500 text-white font-bold px-3 py-1.5 rounded-lg text-xs hover:opacity-95 shadow">
                            <i data-lucide="instagram" class="w-3.5 h-3.5"></i>
                            <span>Instagram</span>
                        </a>
                        <a href="https://www.facebook.com/p/Centro-Oeste-Com%C3%A9rcio-De-M%C3%A1quinas-E-Movimenta%C3%A7%C3%A3o-Me-100067424528434/?_rdr" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 bg-[#1877F2] text-white font-bold px-3 py-1.5 rounded-lg text-xs hover:bg-[#166fe5] shadow">
                            <i data-lucide="facebook" class="w-3.5 h-3.5"></i>
                            <span>Facebook</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Categories -->
            <div class="lg:col-span-3 space-y-3">
                <h4 class="text-white font-bold text-sm uppercase tracking-wider">
                    Categorias de Peças
                </h4>
                <ul class="space-y-2 text-xs">
                    <li><a href="#catalogo" class="hover:text-amber-400 transition-colors">Material Rodante (Correntes, Roletes)</a></li>
                    <li><a href="#catalogo" class="hover:text-amber-400 transition-colors">Dentes, Cantos e Lâminas (FPS)</a></li>
                    <li><a href="#catalogo" class="hover:text-amber-400 transition-colors">Bombas e Reparos Hidráulicos</a></li>
                    <li><a href="#catalogo" class="hover:text-amber-400 transition-colors">Kits de Motor e Turbinas</a></li>
                    <li><a href="#catalogo" class="hover:text-amber-400 transition-colors">Discos de Transmissão e Freios</a></li>
                    <li><a href="#catalogo" class="hover:text-amber-400 transition-colors">Filtros de Ar, Combustível e Óleo</a></li>
                    <li><a href="#catalogo" class="hover:text-amber-400 transition-colors">Pinos Temperados e Buchas de Aço</a></li>
                </ul>
            </div>

            <!-- Institutional -->
            <div class="lg:col-span-2 space-y-3">
                <h4 class="text-white font-bold text-sm uppercase tracking-wider">
                    Institucional
                </h4>
                <ul class="space-y-2 text-xs">
                    <li><a href="#sobre" class="hover:text-amber-400 transition-colors">Sobre a Empresa</a></li>
                    <li><a href="#diferenciais" class="hover:text-amber-400 transition-colors">Diferenciais & Logística</a></li>
                    <li><button onclick="openChassisModal()" class="text-amber-400 hover:text-amber-300 font-bold">Cotação por Plaqueta</button></li>
                    <li><a href="<?php echo esc_url(function_exists('cm_get_theme_page_url') ? cm_get_theme_page_url('contato') : home_url('/contato/')); ?>" class="hover:text-amber-400 transition-colors">Fale Conosco</a></li>
                    <li class="pt-2 border-t border-slate-800">
                        <a href="<?php echo esc_url(function_exists('cm_get_theme_page_url') ? cm_get_theme_page_url('politica-de-trocas') : home_url('/politica-de-trocas/')); ?>" class="text-slate-300 hover:text-amber-400 flex items-center gap-1">
                            <i data-lucide="refresh-cw" class="w-3 h-3 text-amber-400"></i>
                            <span>Política de Troca</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo esc_url(function_exists('cm_get_theme_page_url') ? cm_get_theme_page_url('termos-de-uso') : home_url('/termos-de-uso/')); ?>" class="text-slate-300 hover:text-amber-400 flex items-center gap-1">
                            <i data-lucide="lock" class="w-3 h-3 text-amber-400"></i>
                            <span>Termos de Uso e Segurança</span>
                        </a>
                    </li>
                    <li class="pt-2 border-t border-slate-800">
                        <a href="<?php echo esc_url($link_catalogo); ?>" download class="text-amber-400 hover:text-amber-300 flex items-center gap-1.5 font-bold">
                            <i data-lucide="file-text" class="w-3.5 h-3.5 text-amber-400"></i>
                            <span>Baixar Catálogo em PDF</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Contact & Schedule -->
            <div class="lg:col-span-3 space-y-3">
                <h4 class="text-white font-bold text-sm uppercase tracking-wider">
                    Atendimento Comercial
                </h4>
                <div class="space-y-2 text-xs">
                    <p class="flex items-center gap-2">
                        <i data-lucide="phone" class="w-4 h-4 text-amber-400 shrink-0"></i>
                        <a href="tel:<?php echo esc_attr($clean_tel_link); ?>" class="hover:text-amber-400 font-bold text-white"><?php echo esc_html($phone); ?></a>
                    </p>
                    <p class="flex items-center gap-2">
                        <i data-lucide="message-square" class="w-4 h-4 text-emerald-400 shrink-0"></i>
                        <a href="https://wa.me/<?php echo esc_attr($whatsapp); ?>?text=<?php echo urlencode($whatsapp_msg); ?>" target="_blank" rel="noopener noreferrer" class="hover:text-emerald-300 font-bold text-emerald-400"><?php echo esc_html($whatsapp_label); ?> (WhatsApp)</a>
                    </p>
                    <p class="flex items-center gap-2">
                        <i data-lucide="mail" class="w-4 h-4 text-amber-400 shrink-0"></i>
                        <span><?php echo esc_html($email); ?></span>
                    </p>
                    <p class="text-slate-400 pt-1">
                        <?php echo wp_kses_post($horario); ?>
                    </p>
                </div>

                <div class="pt-2">
                    <a href="https://wa.me/<?php echo esc_attr($whatsapp); ?>?text=<?php echo urlencode($whatsapp_msg); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-500 text-white font-bold px-3.5 py-2.5 rounded-lg text-xs transition-colors shadow-lg">
                        <i data-lucide="message-circle" class="w-3.5 h-3.5"></i>
                        <span>Chamar Vendedor no WhatsApp</span>
                    </a>
                </div>
            </div>

        </div>
    </div>

    <!-- Formas de Pagamento no Rodapé (3 opções, 100% texto sem ícones conforme solicitado) -->
    <div class="border-t border-slate-800 bg-slate-900/90 py-8 px-4 sm:px-6">
        <div class="max-w-7xl mx-auto flex flex-col lg:flex-row items-center justify-between gap-6">
            <div class="text-center lg:text-left shrink-0">
                <span class="text-amber-400 font-extrabold text-xs uppercase tracking-wider block">
                    Formas de Pagamento Aceitas
                </span>
                <p class="text-slate-300 text-xs mt-0.5">
                    Faturamento corporativo direto e liquidação bancária homologada:
                </p>
            </div>

            <!-- 3 Opções 100% Texto sem ícones -->
            <div class="flex flex-wrap items-center justify-center lg:justify-end gap-2.5">
                <!-- PIX -->
                <div class="px-3.5 py-2 rounded-lg bg-slate-950 border border-slate-800 text-slate-200 text-xs font-semibold tracking-wide shadow-xs">
                    <span class="text-white font-bold">Pix</span> <span class="text-slate-400">(<?php echo esc_html(function_exists('cm_get_site_content') ? cm_get_site_content('footer', 'pix_note', 'Chave CNPJ instantânea') : 'Chave CNPJ instantânea'); ?>)</span>
                </div>

                <!-- Boleto Bancário PJ -->
                <div class="px-3.5 py-2 rounded-lg bg-slate-950 border border-slate-800 text-slate-200 text-xs font-semibold tracking-wide shadow-xs">
                    <span class="text-white font-bold">Boleto Bancário PJ</span> <span class="text-slate-400">(<?php echo esc_html(function_exists('cm_get_site_content') ? (cm_get_site_content('footer', 'boleto', '') ?: cm_get_site_content('footer', 'boleto_note', 'A prazo para PJ e Frotistas')) : 'A prazo para PJ e Frotistas'); ?>)</span>
                </div>

                <!-- TED / Transferência -->
                <div class="px-3.5 py-2 rounded-lg bg-slate-950 border border-slate-800 text-slate-200 text-xs font-semibold tracking-wide shadow-xs">
                    <span class="text-white font-bold">TED / Transferência</span> <span class="text-slate-400">(<?php echo esc_html(function_exists('cm_get_site_content') ? (cm_get_site_content('footer', 'ted', '') ?: cm_get_site_content('footer', 'ted_note', 'Banco do Brasil & Bradesco')) : 'Banco do Brasil & Bradesco'); ?>)</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Copyright -->
    <div class="border-t border-slate-800/80 py-4 bg-slate-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col md:flex-row items-center justify-between gap-2 text-slate-500 text-[11px] text-center md:text-left">
            <div>
                <?php 
                $razao_cnpj_display = function_exists('cm_get_site_content') 
                    ? (cm_get_site_content('footer', 'razao_cnpj', '') ?: ($razao_social . ' - CNPJ: ' . $cnpj)) 
                    : ($razao_social . ' - CNPJ: ' . $cnpj);
                $copyright_display  = function_exists('cm_get_site_content') 
                    ? (cm_get_site_content('footer', 'copyright', '') ?: ('© ' . date('Y') . ' COMMAQ - Todos os direitos reservados.')) 
                    : ('© ' . date('Y') . ' COMMAQ - Todos os direitos reservados.');
                ?>
                <p class="text-slate-300 font-medium"><?php echo esc_html($razao_cnpj_display); ?></p>
                <p class="text-slate-500 mt-0.5"><?php echo esc_html($copyright_display); ?></p>
            </div>
            <div class="flex flex-wrap items-center justify-center gap-3">
                <a href="<?php echo esc_url(home_url('/politica-de-trocas')); ?>" class="hover:text-amber-400 transition-colors">Política de Troca</a>
                <span>•</span>
                <a href="<?php echo esc_url(home_url('/termos-de-uso')); ?>" class="hover:text-amber-400 transition-colors">Termos de Uso e Segurança</a>
                <span>•</span>
                <span>Cuiabá - Mato Grosso</span>
            </div>
        </div>
    </div>

    <!-- Assinatura Digital Gestoron -->
    <div class="gestoron-footer-wrapper w-full bg-amber-400 border-t-2 border-amber-500/80 py-4 shadow-inner">
        <style>
            .gestoron-footer-wrapper * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            .gestoron-footer-link {
                display: inline-block;
                text-decoration: none;
                background: transparent;
                outline: none;
                transition: transform 0.2s ease, opacity 0.2s;
                border-radius: 32px;
                padding: 0.25rem 0.75rem;
            }
            .gestoron-footer {
                background: transparent;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 0.4rem;
                width: 100%;
                font-family: 'Segoe UI', system-ui, -apple-system, 'Roboto', sans-serif;
                text-align: center;
                transition: all 0.2s ease;
            }
            .gestoron-top-area {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 0.6rem;
                background: rgba(255, 255, 255, 0.4);
                border: 1px solid rgba(245, 158, 11, 0.6);
                border-radius: 48px;
                padding: 0.35rem 0.9rem;
                transition: all 0.2s ease;
                cursor: pointer;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
            }
            .gestoron-top-area:hover {
                background: rgba(255, 255, 255, 0.85);
                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.12);
            }
            .gestoron-icon {
                display: flex;
                align-items: center;
                justify-content: center;
                height: 38px;
                width: auto;
                transition: filter 0.2s ease, transform 0.2s ease;
            }
            .gestoron-icon img {
                height: 100%;
                width: auto;
                display: block;
                object-fit: contain;
                pointer-events: none;
                filter: drop-shadow(0 1px 2px rgba(0, 0, 0, 0.15));
            }
            .gestoron-dynamic-text {
                display: inline-block;
                white-space: nowrap;
                overflow: hidden;
                width: 0;
                font-weight: 800;
                font-size: 1.05rem;
                vertical-align: middle;
                background: transparent;
                color: #b91c1c;
                border-right: 2px solid #b91c1c;
                transition: width 0.25s cubic-bezier(0.2, 0.9, 0.4, 1.1);
                letter-spacing: -0.2px;
            }
            @keyframes typingGesture {
                from { width: 0; }
                to { width: 8ch; }
            }
            .gestoron-top-area:hover .gestoron-dynamic-text {
                animation: typingGesture 0.9s steps(8) forwards;
                width: 8ch;
                border-right-color: transparent;
                transition: none;
            }
            .gestoron-dynamic-text {
                border-right-color: #b91c1c;
            }
            .gestoron-static-text {
                display: block;
                font-size: 0.8rem;
                font-weight: 700;
                color: #0f172a;
                background: transparent;
                letter-spacing: 0.3px;
                line-height: 1.4;
                text-shadow: 0 0.5px 1px rgba(255, 255, 255, 0.4);
            }
            .gestoron-footer-link:hover {
                transform: translateY(-2px);
            }
            .gestoron-footer-link:hover .gestoron-icon img {
                filter: drop-shadow(0 3px 6px rgba(0, 0, 0, 0.2));
                transform: scale(1.04);
            }
            @media (max-width: 550px) {
                .gestoron-icon { height: 32px; }
                .gestoron-dynamic-text { font-size: 0.9rem; }
                .gestoron-static-text { font-size: 0.72rem; }
            }
        </style>

        <div style="max-width: 100%; margin: 0 auto; text-align: center;">
            <a 
                href="https://gestoron.com.br/" 
                class="gestoron-footer-link" 
                target="_blank" 
                rel="noopener noreferrer" 
                title="Gestoron - Agência Digital"
            >
                <div class="gestoron-footer">
                    <div class="gestoron-top-area">
                        <div class="gestoron-icon">
                            <img 
                                src="https://gestoron.com.br/wp-content/uploads/2026/05/WhatsApp_Image_2025-09-17_at_09.39.14-removebg-preview-e1758132548693.png" 
                                alt="Ícone Gestoron" 
                                loading="lazy"
                            />
                        </div>
                        <span class="gestoron-dynamic-text">Gestoron</span>
                    </div>
                    <span class="gestoron-static-text">Desenvolvido e hospedado por</span>
                </div>
            </a>
        </div>
    </div>

</footer>

<?php if ($floating_active !== '0') : ?>
<!-- Floating WhatsApp Action -->
<div class="fixed bottom-6 right-6 z-40">
    <a
        href="https://wa.me/<?php echo esc_attr($whatsapp); ?>?text=<?php echo urlencode($whatsapp_msg); ?>"
        target="_blank"
        rel="noopener noreferrer"
        class="w-14 h-14 rounded-full bg-[#25D366] hover:bg-[#20bd5a] text-white shadow-2xl flex items-center justify-center transition-all duration-200 hover:scale-110 active:scale-95 ring-4 ring-emerald-400/25"
        title="Falar no WhatsApp"
        aria-label="Falar no WhatsApp"
    >
        <svg class="w-7 h-7 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
        </svg>
    </a>
</div>
<?php endif; ?>

<!-- Modal: Cotação por Plaqueta ou Chassi -->
<div id="chassis-modal" class="fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-xs hidden items-center justify-center p-4">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl w-full max-w-lg overflow-hidden shadow-2xl text-white">
        <div class="p-6 border-b border-slate-800 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-lg bg-amber-500/20 border border-amber-500/30 flex items-center justify-center text-amber-400">
                    <i data-lucide="scan" class="w-5 h-5"></i>
                </div>
                <h3 class="font-extrabold text-base">Cotação por Plaqueta ou Chassi</h3>
            </div>
            <button onclick="closeChassisModal()" class="text-slate-400 hover:text-white">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>
        
        <form id="chassis-form" onsubmit="handleChassisSubmit(event)" class="p-6 space-y-4 text-xs">
            <p class="text-slate-300">
                Não sabe o código técnico da peça? Digite os dados da sua máquina ou envie uma foto da plaqueta metálica:
            </p>

            <div>
                <label class="block text-slate-300 font-semibold mb-1">Seu Nome / Empresa *</label>
                <input type="text" id="chassis-name" required placeholder="Ex: Roberto - Fazenda Santa Fé" class="w-full bg-slate-950 border border-slate-700 rounded-lg p-2.5 text-white" />
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-slate-300 font-semibold mb-1">Modelo da Máquina *</label>
                    <input type="text" id="chassis-model" required placeholder="Ex: CAT 320D, Case 580N" class="w-full bg-slate-950 border border-slate-700 rounded-lg p-2.5 text-white" />
                </div>
                <div>
                    <label class="block text-slate-300 font-semibold mb-1">Nº de Série / PIN</label>
                    <input type="text" id="chassis-serial" placeholder="Ex: Chassi / Plaqueta" class="w-full bg-slate-950 border border-slate-700 rounded-lg p-2.5 text-white" />
                </div>
            </div>

            <div>
                <label class="block text-slate-300 font-semibold mb-1">Quais peças você precisa? *</label>
                <textarea id="chassis-parts" required rows="3" placeholder="Descreva os componentes ou o defeito que a máquina apresentou..." class="w-full bg-slate-950 border border-slate-700 rounded-lg p-2.5 text-white resize-none"></textarea>
            </div>

            <button type="submit" class="w-full bg-amber-500 hover:bg-amber-400 text-slate-950 font-black py-3 rounded-lg uppercase tracking-wider text-xs flex items-center justify-center gap-2">
                <i data-lucide="send" class="w-4 h-4"></i>
                <span>Enviar para Mesa Técnica via WhatsApp</span>
            </button>
        </form>
    </div>
</div>

<!-- Drawer: Cesto de Cotações WhatsApp -->
<div id="quote-drawer-backdrop" onclick="toggleQuoteDrawer()" class="fixed inset-0 bg-slate-950/70 z-50 hidden backdrop-blur-xs"></div>
<div id="quote-drawer" class="fixed top-0 right-0 bottom-0 w-full max-w-md bg-slate-950 border-l border-slate-800 z-50 transform translate-x-full transition-transform duration-300 flex flex-col text-white">
    <div class="p-5 border-b border-slate-800 flex items-center justify-between">
        <div class="flex items-center gap-2">
            <i data-lucide="shopping-cart" class="w-5 h-5 text-amber-400"></i>
            <h3 class="font-extrabold text-base">Lista de Cotação de Peças</h3>
        </div>
        <button onclick="toggleQuoteDrawer()" class="text-slate-400 hover:text-white">
            <i data-lucide="x" class="w-5 h-5"></i>
        </button>
    </div>

    <!-- Items Container -->
    <div id="quote-items-container" class="flex-1 overflow-y-auto p-5 space-y-3">
        <!-- Rendered by JS -->
    </div>

    <!-- Actions & Send via WhatsApp -->
    <div class="p-5 border-t border-slate-800 bg-slate-900 space-y-3">
        <div>
            <label class="block text-[11px] text-slate-300 font-semibold mb-1">Nome ou Razão Social:</label>
            <input type="text" id="quote-client-name" placeholder="Ex: Construtora MT / Carlos" class="w-full bg-slate-950 border border-slate-700 rounded-lg p-2 text-xs text-white" />
        </div>
        <div>
            <label class="block text-[11px] text-slate-300 font-semibold mb-1">Cidade / Estado de Entrega:</label>
            <input type="text" id="quote-client-city" placeholder="Ex: Cuiabá - MT" class="w-full bg-slate-950 border border-slate-700 rounded-lg p-2 text-xs text-white" />
        </div>

        <button onclick="sendQuoteViaWhatsApp()" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-black py-3 rounded-lg uppercase tracking-wider text-xs flex items-center justify-center gap-2 shadow-lg">
            <i data-lucide="message-circle" class="w-4 h-4"></i>
            <span>Solicitar Cotação no WhatsApp</span>
        </button>
    </div>
</div>

<?php
// Aviso de Proteção de Dados (LGPD - Lei 13.709/2018)
$lgpd_enabled  = function_exists('cm_get_site_content') ? cm_get_site_content('lgpd', 'enabled', '1') : '1';
$lgpd_message  = function_exists('cm_get_site_content') ? cm_get_site_content('lgpd', 'message', 'Utilizamos cookies e armazenamento local para melhorar sua experiência de navegação, salvar sua cesta de cotações e garantir a segurança de seus dados conforme a Lei Geral de Proteção de Dados (LGPD - Lei nº 13.709/2018). Ao continuar navegando, você concorda com nossos Termos de Uso e Política de Privacidade.') : 'Utilizamos cookies e armazenamento local para melhorar sua experiência de navegação, salvar sua cesta de cotações e garantir a segurança de seus dados conforme a Lei Geral de Proteção de Dados (LGPD - Lei nº 13.709/2018). Ao continuar navegando, você concorda com nossos Termos de Uso e Política de Privacidade.';
$lgpd_btn_text = function_exists('cm_get_site_content') ? cm_get_site_content('lgpd', 'btn_text', 'Aceitar') : 'Aceitar';
$lgpd_link_txt = function_exists('cm_get_site_content') ? cm_get_site_content('lgpd', 'link_text', 'Termos de Uso e Proteção de Dados') : 'Termos de Uso e Proteção de Dados';
?>

<?php if ($lgpd_enabled !== '0') : ?>
<div id="cm-lgpd-banner" class="fixed bottom-0 inset-x-0 z-50 p-3 sm:p-4 pointer-events-none hidden" role="dialog" aria-label="Aviso de Privacidade LGPD">
    <div class="max-w-6xl mx-auto bg-slate-950/95 backdrop-blur-md text-slate-200 border border-slate-700/80 rounded-2xl shadow-2xl p-4 sm:px-6 sm:py-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 pointer-events-auto">
        <div class="flex items-start gap-3">
            <div class="w-9 h-9 rounded-xl bg-amber-500/15 border border-amber-500/30 text-amber-400 flex items-center justify-center shrink-0 mt-0.5">
                <i data-lucide="shield-check" class="w-5 h-5"></i>
            </div>
            <div class="text-xs leading-relaxed">
                <span class="font-bold text-white uppercase tracking-wider text-[11px] block mb-0.5">
                    Proteção de Dados e Privacidade (LGPD)
                </span>
                <p class="text-slate-300">
                    <?php echo esc_html($lgpd_message); ?>
                    <a href="<?php echo esc_url(home_url('/termos-de-uso')); ?>" class="text-amber-400 hover:underline font-semibold ml-1.5">
                        <?php echo esc_html($lgpd_link_txt); ?>
                    </a>
                </p>
            </div>
        </div>
        <div class="flex items-center gap-2.5 self-end sm:self-center shrink-0">
            <button type="button" id="cm-lgpd-accept-btn" onclick="cmAcceptLgpdConsent()" class="px-6 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-black text-xs uppercase tracking-wider shadow-lg transition-all cursor-pointer active:scale-95">
                <?php echo esc_html($lgpd_btn_text); ?>
            </button>
        </div>
    </div>
</div>
<script>
(function() {
    var lgpdKey = 'commaq_lgpd_accepted_v1';
    function hasLgpdConsent() {
        try {
            if (window.localStorage && localStorage.getItem(lgpdKey) === '1') return true;
        } catch (e) {}
        return document.cookie.indexOf('commaq_lgpd_accepted=1') !== -1;
    }
    window.cmAcceptLgpdConsent = function() {
        try {
            if (window.localStorage) localStorage.setItem(lgpdKey, '1');
        } catch (e) {}
        document.cookie = 'commaq_lgpd_accepted=1; path=/; max-age=31536000; SameSite=Lax';
        var banner = document.getElementById('cm-lgpd-banner');
        if (banner) banner.classList.add('hidden');
    };
    document.addEventListener('DOMContentLoaded', function() {
        var banner = document.getElementById('cm-lgpd-banner');
        if (banner && !hasLgpdConsent()) {
            banner.classList.remove('hidden');
        }
    });
})();
</script>
<?php endif; ?>

<?php wp_footer(); ?>
<script>
    // Inicia ícones Lucide automaticamente
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
</script>
</body>
</html>
