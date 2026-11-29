<?php
/**
 * Template Name: Termos de Uso e Segurança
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
            <span class="text-slate-800 font-semibold">Termos de Uso e Privacidade</span>
        </nav>

        <article class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="bg-slate-900 text-white p-6 sm:p-8 border-b border-slate-800">
                <span class="text-amber-400 font-extrabold text-xs uppercase tracking-wider block">
                    CENTRO OESTE COMÉRCIO · SEGURANÇA &amp; LGPD
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold mt-1 text-white">
                    Termos de Uso e Política de Privacidade
                </h1>
                <p class="text-xs text-slate-400 mt-1">COMMAQ - Centro Oeste Comércio de Máquinas de Movimentação</p>
            </div>

            <div class="p-6 sm:p-10 space-y-8 text-sm sm:text-base leading-relaxed text-slate-700">
                
                <!-- 1. TERMOS DE USO -->
                <section class="space-y-6">
                    <h2 class="text-xl sm:text-2xl font-black text-slate-950 border-b border-slate-200 pb-3">
                        1. TERMOS DE USO
                    </h2>

                    <div>
                        <h3 class="font-extrabold text-base text-slate-900 mb-1">1.1. Propriedade Intelectual e Copyright</h3>
                        <p class="text-slate-700 leading-relaxed text-sm">
                            O conteúdo integral deste site, incluindo textos, gráficos, catálogos técnicos, imagens e informações institucionais, é de propriedade da <strong>Centro Oeste Comércio / COMMAQ</strong>, que detém os direitos de autor sobre o mesmo. Nenhum conteúdo pode ser modificado, reproduzido, publicado ou distribuído comercialmente sem consentimento prévio por escrito.
                        </p>
                    </div>

                    <div>
                        <h3 class="font-extrabold text-base text-slate-900 mb-1">1.2. Atualizações e Correções</h3>
                        <p class="text-slate-700 leading-relaxed text-sm">
                            As informações disponíveis no site podem eventualmente conter erros tipográficos ou alterações de especificações técnicas fornecidas pelos fabricantes. Respeitando os direitos do consumidor, a Centro Oeste Comércio reserva-se o direito de promover correções e atualizações de catálogo e estoque a qualquer momento.
                        </p>
                    </div>

                    <div>
                        <h3 class="font-extrabold text-base text-slate-900 mb-1">1.3. Produtos, Máquinas e Cotações</h3>
                        <div class="text-slate-700 leading-relaxed text-sm space-y-2">
                            <p>A disponibilidade imediata de peças de reposição, empilhadeiras e carregadeiras é confirmada junto à nossa mesa técnica no momento do atendimento comercial ou cotação.</p>
                            <p>As imagens apresentadas no catálogo possuem caráter ilustrativo para auxílio na identificação visual dos componentes, devendo a aplicação ser validada sempre pelo part number ou número de série/chassi do equipamento.</p>
                        </div>
                    </div>

                    <div>
                        <h3 class="font-extrabold text-base text-slate-900 mb-1">1.4. Parceiros e Marcas</h3>
                        <p class="text-slate-700 leading-relaxed text-sm">
                            As marcas e logotipos de fabricantes exibidos neste portal (como XCMG, XGMA, SEM, SDLG, SINOMACH, Hangcha, Huahe, Degong, Maximal, Toyota, U.N., entre outros) têm caráter informativo para indicar linhas atendidas e compatibilidade de peças de reposição.
                        </p>
                    </div>

                    <div>
                        <h3 class="font-extrabold text-base text-slate-900 mb-1">1.5. Responsabilidade e Navegação Segura</h3>
                        <p class="text-slate-700 leading-relaxed text-sm">
                            A COMMAQ empenha os melhores esforços técnicos para manter uma navegação segura, estável e protegida. Não nos responsabilizamos por falhas de conexão externas ou softwares instalados nos dispositivos do usuário.
                        </p>
                    </div>
                </section>

                <!-- 2. SEGURANÇA E LGPD -->
                <section class="space-y-6 pt-6 border-t border-slate-200">
                    <h2 class="text-xl sm:text-2xl font-black text-slate-950 border-b border-slate-200 pb-3">
                        2. SEGURANÇA E PROTEÇÃO DE DADOS (LGPD)
                    </h2>

                    <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-950 text-sm">
                        A <strong>Centro Oeste Comércio / COMMAQ</strong> atua em conformidade com a Lei Geral de Proteção de Dados Pessoais (<strong>LGPD - Lei nº 13.709/2018</strong>), respeitando o sigilo, a privacidade e a segurança das informações fornecidas por seus clientes e parceiros.
                    </div>

                    <div>
                        <h3 class="font-extrabold text-base text-slate-900 mb-1">2.1. Coleta e Finalidade dos Dados</h3>
                        <p class="text-slate-700 leading-relaxed text-sm">
                            Os dados informados nos formulários de contato, cadastro de cliente ou solicitação de cotação (como nome, razão social, telefone, WhatsApp, e-mail e informações da máquina) são utilizados exclusivamente para atendimento comercial, emissão de orçamentos, faturamento e suporte técnico.
                        </p>
                    </div>

                    <div>
                        <h3 class="font-extrabold text-base text-slate-900 mb-1">2.2. Cookies e Armazenamento Local</h3>
                        <p class="text-slate-700 leading-relaxed text-sm">
                            Utilizamos cookies essenciais e armazenamento local do navegador para manter sua cesta de cotações ativa, lembrar seu aceite ao aviso da LGPD e agilizar sua experiência de pesquisa no catálogo de peças.
                        </p>
                    </div>

                    <div>
                        <h3 class="font-extrabold text-base text-slate-900 mb-1">2.3. Direitos do Titular e Confidencialidade</h3>
                        <p class="text-slate-700 leading-relaxed text-sm">
                            Seus dados cadastrais não são comercializados ou compartilhados com terceiros alheios à operação logística e fiscal de atendimento ao seu pedido. O titular pode solicitar a qualquer momento a confirmação, atualização ou exclusão de seus dados pelos nossos canais oficiais de atendimento.
                        </p>
                    </div>
                </section>

                <div class="pt-6 border-t border-slate-200 text-xs text-slate-500">
                    <p>COMMAQ - Centro Oeste Comércio de Máquinas de Movimentação • Telefone: <strong><?php echo esc_html($contact_phone); ?></strong> • E-mail: <?php echo esc_html($contact_email); ?></p>
                    <p class="mt-1">Endereço: <?php echo esc_html($contact_address); ?> • <?php echo esc_html($contact_city); ?></p>
                </div>
            </div>
        </article>

    </div>
</main>

<?php
get_footer();
