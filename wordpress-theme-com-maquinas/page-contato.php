<?php
/**
 * Template Name: Página de Contato
 *
 * Página dedicada ao Contato COMMAQ. Consome exatamente os mesmos campos do CPT
 * 'Gerenciador do Site' (aba Página Inicial > 3. Seção Contato & Google Maps)
 * que a seção #contato da página inicial, garantindo atualização simultânea.
 *
 * @package Com_Maquinas
 */

get_header();

$whatsapp              = function_exists('cm_get_site_content') ? cm_get_site_content('header', 'whatsapp', '556536261010') : '556536261010';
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

<main class="bg-slate-50 min-h-screen">
    <!-- Cabeçalho da Página Dedicada de Contato -->
    <div class="bg-slate-950 text-white border-b border-slate-800 py-10 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <nav class="flex items-center gap-2 text-xs text-slate-400 mb-4">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="hover:text-amber-400 transition-colors">Início</a>
                <span>/</span>
                <span class="text-white font-semibold">Contato</span>
            </nav>

            <span class="text-amber-400 font-extrabold text-xs uppercase tracking-wider block">
                <?php echo esc_html($contact_tag); ?>
            </span>
            <h1 class="text-2xl sm:text-4xl font-black text-white tracking-tight mt-1">
                <?php echo esc_html($contact_title); ?>
            </h1>
            <p class="text-sm text-slate-300 mt-2 max-w-2xl leading-relaxed">
                <?php echo esc_html($contact_desc); ?>
            </p>
        </div>
    </div>

    <!-- Conteúdo Completo de Contato, Google Maps & Formulário -->
    <section id="contato" class="py-12 sm:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">

                <!-- Coluna Esquerda: Informações + Google Maps -->
                <div class="lg:col-span-5 space-y-6">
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
                            <h2 class="text-lg sm:text-xl font-extrabold text-slate-900">
                                <?php echo esc_html($contact_form_title); ?>
                            </h2>
                            <p class="text-xs sm:text-sm text-slate-500 mt-1 mb-6">
                                <?php echo esc_html($contact_form_subtitle); ?>
                            </p>

                            <div id="wp-contact-page-success-box" class="hidden p-6 rounded-xl bg-emerald-50 border border-emerald-200 text-center space-y-3 mb-4">
                                <div class="w-12 h-12 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto">
                                    <i data-lucide="check-circle" class="w-6 h-6"></i>
                                </div>
                                <h3 class="font-bold text-base text-slate-900">Solicitação Enviada para a Equipe COMMAQ!</h3>
                                <p class="text-xs text-slate-600">
                                    Caso a janela do WhatsApp não tenha aberto automaticamente, nossos consultores já receberão seus dados ou responda pelo telefone <?php echo esc_html($contact_phone); ?>.
                                </p>
                                <button type="button" onclick="cmResetContactPageForm()" class="text-xs font-bold text-emerald-700 hover:underline cursor-pointer">
                                    Enviar outra mensagem
                                </button>
                            </div>

                            <form id="wp-contact-page-form" onsubmit="cmSubmitWpContactPageForm(event)" class="space-y-4 text-xs">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label for="cm-contact-page-name" class="block font-bold text-slate-700 mb-1">Nome Completo *</label>
                                        <input type="text" id="cm-contact-page-name" required placeholder="Ex: João Silva" class="w-full px-3.5 py-3 rounded-lg bg-slate-50 border border-slate-300 focus:border-amber-500 focus:outline-none text-slate-900" />
                                    </div>
                                    <div>
                                        <label for="cm-contact-page-company" class="block font-bold text-slate-700 mb-1">Empresa ou Fazenda *</label>
                                        <input type="text" id="cm-contact-page-company" required placeholder="Ex: Construtora Norte / Fazenda" class="w-full px-3.5 py-3 rounded-lg bg-slate-50 border border-slate-300 focus:border-amber-500 focus:outline-none text-slate-900" />
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label for="cm-contact-page-phone" class="block font-bold text-slate-700 mb-1">Telefone / WhatsApp *</label>
                                        <input type="tel" id="cm-contact-page-phone" required placeholder="(65) 99999-9999" class="w-full px-3.5 py-3 rounded-lg bg-slate-50 border border-slate-300 focus:border-amber-500 focus:outline-none text-slate-900" />
                                    </div>
                                    <div>
                                        <label for="cm-contact-page-email" class="block font-bold text-slate-700 mb-1">E-mail *</label>
                                        <input type="email" id="cm-contact-page-email" required placeholder="compras@suaempresa.com.br" class="w-full px-3.5 py-3 rounded-lg bg-slate-50 border border-slate-300 focus:border-amber-500 focus:outline-none text-slate-900" />
                                    </div>
                                </div>

                                <div>
                                    <label for="cm-contact-page-message" class="block font-bold text-slate-700 mb-1">Peças, Serviços, Locação ou Dúvidas *</label>
                                    <textarea id="cm-contact-page-message" required rows="5" placeholder="Informe os modelos das máquinas, part numbers das peças ou necessidade de locação e manutenção..." class="w-full px-3.5 py-3 rounded-lg bg-slate-50 border border-slate-300 focus:border-amber-500 focus:outline-none text-slate-900 resize-none"></textarea>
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
</main>

<script>
function cmSubmitWpContactPageForm(e) {
    e.preventDefault();
    var name = (document.getElementById('cm-contact-page-name').value || '').trim();
    var company = (document.getElementById('cm-contact-page-company').value || '').trim();
    var phone = (document.getElementById('cm-contact-page-phone').value || '').trim();
    var email = (document.getElementById('cm-contact-page-email').value || '').trim();
    var msg = (document.getElementById('cm-contact-page-message').value || '').trim();

    var waNumber = <?php echo wp_json_encode($clean_wa_digits); ?>;
    var text = '*CONTATO PELO SITE COMMAQ*\n\n' +
        '*Nome:* ' + name + '\n' +
        '*Empresa/Fazenda:* ' + company + '\n' +
        '*Telefone:* ' + phone + '\n' +
        '*E-mail:* ' + email + '\n\n' +
        '*Mensagem:*\n' + msg;

    var formEl = document.getElementById('wp-contact-page-form');
    var successEl = document.getElementById('wp-contact-page-success-box');
    if (formEl) formEl.classList.add('hidden');
    if (successEl) successEl.classList.remove('hidden');

    window.open('https://wa.me/' + waNumber + '?text=' + encodeURIComponent(text), '_blank', 'noopener,noreferrer');
}

function cmResetContactPageForm() {
    var formEl = document.getElementById('wp-contact-page-form');
    var successEl = document.getElementById('wp-contact-page-success-box');
    if (formEl) {
        formEl.reset();
        formEl.classList.remove('hidden');
    }
    if (successEl) successEl.classList.add('hidden');
}
</script>

<?php
get_footer();
