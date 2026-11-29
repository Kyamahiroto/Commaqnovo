<?php
/**
 * Template Name: Política de Trocas e Devoluções
 *
 * @package Com_Maquinas
 */

get_header();

$contact_phone   = function_exists('cm_get_site_content') ? cm_get_site_content('contact', 'phone', '(65) 3626-1010') : '(65) 3626-1010';
$contact_email   = function_exists('cm_get_site_content') ? cm_get_site_content('contact', 'email', 'vendas@commaquinas.com.br') : 'vendas@commaquinas.com.br';
$contact_address = function_exists('cm_get_site_content') ? cm_get_site_content('contact', 'address', 'Rua S, Nº 269, Complemento Quadra 14, Lotes 50 - Distrito Industrial') : 'Rua S, Nº 269, Complemento Quadra 14, Lotes 50 - Distrito Industrial';
$contact_city    = function_exists('cm_get_site_content') ? cm_get_site_content('contact', 'city_state', 'Cuiabá - Mato Grosso') : 'Cuiabá - Mato Grosso';
?>

<main class="py-12 bg-slate-50 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6">
        
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-xs text-slate-500 mb-6">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="hover:text-amber-600 transition-colors">Início</a>
            <span>/</span>
            <span class="text-slate-400">Institucional</span>
            <span>/</span>
            <span class="text-slate-800 font-semibold">Política de Trocas e Devoluções</span>
        </nav>

        <article class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="bg-slate-900 text-white p-6 sm:p-8 border-b border-slate-800">
                <span class="text-amber-400 font-extrabold text-xs uppercase tracking-wider block">
                    CENTRO OESTE COMÉRCIO
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold mt-1 text-white">
                    POLÍTICA DE TROCAS E DEVOLUÇÕES
                </h1>
                <p class="text-xs text-slate-400 mt-1">COMMAQ - Centro Oeste Comércio de Máquinas de Movimentação</p>
            </div>

            <div class="p-6 sm:p-10 space-y-6 text-sm sm:text-base leading-relaxed text-slate-700">

                <div class="p-4 bg-amber-50 border border-amber-200 rounded-xl text-amber-950 font-medium text-sm">
                    A Centro Oeste Comércio preza pela qualidade de seus produtos e pela satisfação de seus clientes. Para garantir transparência e segurança nas relações comerciais, estabelecemos as seguintes condições para trocas e devoluções de mercadorias.
                </div>

                <!-- 1. PRAZO PARA SOLICITAÇÃO -->
                <section class="space-y-3">
                    <h2 class="text-lg sm:text-xl font-black text-slate-900 border-b border-slate-200 pb-2">
                        1. PRAZO PARA SOLICITAÇÃO
                    </h2>
                    <p class="text-sm text-slate-700 leading-relaxed">
                        A solicitação de devolução deverá ser realizada em até <strong>7 (sete) dias corridos</strong>, contados a partir da data de recebimento da mercadoria, nos casos em que se aplique o direito legal de arrependimento.
                    </p>
                    <p class="text-sm text-slate-700 leading-relaxed">
                        Em caso de produto com defeito, a solicitação deverá ser comunicada preferencialmente em até <strong>30 (trinta) dias corridos</strong> após o recebimento, sem prejuízo dos prazos de garantia previstos na legislação vigente.
                    </p>
                </section>

                <!-- 2. CONDIÇÕES PARA DEVOLUÇÃO -->
                <section class="space-y-3">
                    <h2 class="text-lg sm:text-xl font-black text-slate-900 border-b border-slate-200 pb-2">
                        2. CONDIÇÕES PARA DEVOLUÇÃO
                    </h2>
                    <p class="text-sm text-slate-700 leading-relaxed">
                        Para análise da solicitação, a mercadoria deverá, sempre que aplicável:
                    </p>
                    <ul class="space-y-2 text-sm text-slate-800 bg-slate-50 border border-slate-200 rounded-xl p-4">
                        <li class="flex items-start gap-2.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mt-2 shrink-0"></span>
                            <span>Estar acompanhada da nota fiscal de compra;</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mt-2 shrink-0"></span>
                            <span>Conter todos os acessórios e componentes originalmente fornecidos;</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mt-2 shrink-0"></span>
                            <span>Estar devidamente embalada para transporte;</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mt-2 shrink-0"></span>
                            <span>Não apresentar sinais de mau uso, instalação inadequada ou alterações realizadas pelo cliente.</span>
                        </li>
                    </ul>
                    <p class="text-sm text-slate-700 leading-relaxed">
                        As solicitações estarão sujeitas à análise e autorização prévia da Centro Oeste Comércio, respeitados os direitos assegurados pela legislação.
                    </p>
                </section>

                <!-- 3. PRODUTOS COM DEFEITO -->
                <section class="space-y-3">
                    <h2 class="text-lg sm:text-xl font-black text-slate-900 border-b border-slate-200 pb-2">
                        3. PRODUTOS COM DEFEITO
                    </h2>
                    <p class="text-sm text-slate-700 leading-relaxed">
                        Em caso de defeito, a mercadoria poderá ser submetida à avaliação técnica para identificação do problema e verificação das condições de garantia.
                    </p>
                    <p class="text-sm text-slate-700 leading-relaxed">
                        Confirmado o defeito coberto pela garantia, serão adotadas as providências cabíveis, conforme o Código de Defesa do Consumidor e demais normas aplicáveis.
                    </p>
                </section>

                <!-- 4. PROCEDIMENTO PARA SOLICITAÇÃO -->
                <section class="space-y-3">
                    <h2 class="text-lg sm:text-xl font-black text-slate-900 border-b border-slate-200 pb-2">
                        4. PROCEDIMENTO PARA SOLICITAÇÃO
                    </h2>
                    <p class="text-sm text-slate-700 leading-relaxed">
                        O cliente deverá entrar em contato com a Centro Oeste Comércio, informando:
                    </p>
                    <ul class="space-y-2 text-sm text-slate-800 bg-slate-50 border border-slate-200 rounded-xl p-4">
                        <li class="flex items-start gap-2.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mt-2 shrink-0"></span>
                            <span>Número da nota fiscal;</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mt-2 shrink-0"></span>
                            <span>Descrição do produto;</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mt-2 shrink-0"></span>
                            <span>Motivo da solicitação;</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mt-2 shrink-0"></span>
                            <span>Fotos ou vídeos, quando necessários para análise.</span>
                        </li>
                    </ul>
                    <p class="text-sm text-slate-700 leading-relaxed">
                        Após o recebimento das informações, a equipe responsável orientará o cliente sobre os procedimentos para continuidade do atendimento.
                    </p>
                    <div class="p-4 bg-rose-50 border border-rose-200 rounded-xl text-rose-900 text-sm">
                        <strong>Não serão aceitas devoluções enviadas sem comunicação e orientação prévias</strong>, ressalvados os direitos previstos em lei.
                    </div>
                </section>

                <!-- 5. DISPOSIÇÕES GERAIS -->
                <section class="space-y-3">
                    <h2 class="text-lg sm:text-xl font-black text-slate-900 border-b border-slate-200 pb-2">
                        5. DISPOSIÇÕES GERAIS
                    </h2>
                    <p class="text-sm text-slate-700 leading-relaxed">
                        A Centro Oeste Comércio reserva-se o direito de analisar as condições dos produtos devolvidos, respeitando integralmente a legislação aplicável.
                    </p>
                    <p class="text-sm text-slate-700 leading-relaxed">
                        As condições desta política não afastam os direitos e garantias legalmente assegurados aos consumidores.
                    </p>
                </section>

                <div class="p-4 bg-slate-900 text-white rounded-xl text-center space-y-1">
                    <p class="font-extrabold text-amber-400 text-sm uppercase tracking-wider">CENTRO OESTE COMÉRCIO</p>
                    <p class="text-xs text-slate-300">Compromisso com qualidade, transparência e respeito aos nossos clientes.</p>
                </div>

                <div class="pt-4 border-t border-slate-200 text-xs text-slate-500">
                    <p>Para dúvidas e suporte ao cliente: Telefone <strong><?php echo esc_html($contact_phone); ?></strong> • E-mail: <?php echo esc_html($contact_email); ?></p>
                    <p class="mt-1">Endereço: <?php echo esc_html($contact_address); ?> • <?php echo esc_html($contact_city); ?></p>
                </div>
            </div>
        </article>

    </div>
</main>

<?php
get_footer();
