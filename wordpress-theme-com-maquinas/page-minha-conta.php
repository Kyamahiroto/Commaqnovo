<?php
/**
 * Template Name: Área do Cliente - Minha Conta & Pedidos
 *
 * @package Com_Maquinas
 */

$login_error = '';
$register_error = '';
$register_success = '';

// Determinar modo inicial via query string (?action=register ou ?action=login)
$action_mode = isset($_GET['action']) && $_GET['action'] === 'register' ? 'register' : 'login';

// Processar Registro de Novo Cliente (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cm_action']) && $_POST['cm_action'] === 'register') {
    $action_mode = 'register';
    
    // Verificação de campos
    $email       = isset($_POST['user_email']) ? sanitize_email($_POST['user_email']) : '';
    $pass1       = isset($_POST['user_pass']) ? $_POST['user_pass'] : '';
    $pass2       = isset($_POST['user_pass_confirm']) ? $_POST['user_pass_confirm'] : '';
    $company     = isset($_POST['company_name']) ? sanitize_text_field($_POST['company_name']) : '';
    $doc_type    = isset($_POST['doc_type']) ? sanitize_text_field($_POST['doc_type']) : 'PJ';
    $doc_number  = isset($_POST['document_number']) ? sanitize_text_field($_POST['document_number']) : '';
    $phone       = isset($_POST['phone']) ? sanitize_text_field($_POST['phone']) : '';
    $contact     = isset($_POST['contact_name']) ? sanitize_text_field($_POST['contact_name']) : '';
    $city        = isset($_POST['city']) ? sanitize_text_field($_POST['city']) : '';
    $state       = isset($_POST['state']) ? sanitize_text_field($_POST['state']) : '';

    if (empty($email) || !is_email($email)) {
        $register_error = 'Por favor, informe um endereço de e-mail comercial válido.';
    } elseif (email_exists($email)) {
        $register_error = 'Este e-mail já está cadastrado em nosso sistema. Por favor, acerte a senha ou entre na conta.';
    } elseif (empty($company)) {
        $register_error = 'Informe a Razão Social ou Nome Completo.';
    } elseif (empty($doc_number)) {
        $register_error = 'Informe o CNPJ ou CPF para emissão de cotações.';
    } elseif (strlen($pass1) < 6) {
        $register_error = 'A senha de acesso deve possuir no mínimo 6 caracteres.';
    } elseif ($pass1 !== $pass2) {
        $register_error = 'A confirmação de senha não coincide com a senha digitada.';
    } else {
        // Criar usuário no WordPress
        $username = sanitize_user(current(explode('@', $email)), true);
        if (username_exists($username)) {
            $username .= '_' . rand(100, 999);
        }

        $user_id = wp_create_user($username, $pass1, $email);

        if (is_wp_error($user_id)) {
            $register_error = $user_id->get_error_message();
        } else {
            // Salvar metadados
            wp_update_user(array(
                'ID'           => $user_id,
                'display_name' => !empty($contact) ? $contact : $company,
                'first_name'   => $contact,
            ));

            update_user_meta($user_id, 'company_name', $company);
            update_user_meta($user_id, 'document_number', $doc_number);
            update_user_meta($user_id, 'doc_type', $doc_type);
            update_user_meta($user_id, 'billing_phone', $phone);
            update_user_meta($user_id, 'city', $city);
            update_user_meta($user_id, 'state', $state);

            // Logar o usuário automaticamente
            wp_set_current_user($user_id);
            wp_set_auth_cookie($user_id);

            // Redirecionar para limpar o POST
            wp_safe_redirect(home_url('/minha-conta/'));
            exit;
        }
    }
}

// Processar Login de Cliente (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cm_action']) && $_POST['cm_action'] === 'login') {
    $action_mode = 'login';
    $creds = array(
        'user_login'    => isset($_POST['log']) ? sanitize_text_field($_POST['log']) : '',
        'user_password' => isset($_POST['pwd']) ? $_POST['pwd'] : '',
        'remember'      => isset($_POST['rememberme']),
    );

    $user = wp_signon($creds, false);

    if (is_wp_error($user)) {
        $login_error = 'Usuário ou senha incorretos. Verifique suas credenciais ou solicite redefinição.';
    } else {
        wp_safe_redirect(home_url('/minha-conta/'));
        exit;
    }
}

get_header();

$whatsapp = function_exists('cm_get_config') ? cm_get_config('whatsapp', '556536261010') : '556536261010';
?>

<main class="min-h-screen bg-slate-950 text-slate-100 py-8 sm:py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        
        <!-- Breadcrumb & Top Bar -->
        <div class="mb-8 pb-4 border-b border-slate-800 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-2 text-xs text-slate-400 font-medium">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="hover:text-amber-400 font-bold transition-colors flex items-center gap-1.5">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                    <span>Início</span>
                </a>
                <span>/</span>
                <span class="text-slate-300 font-bold">Área do Cliente</span>
                <span>/</span>
                <span class="text-amber-400 font-black uppercase tracking-wider" id="breadcrumb-current-step">
                    <?php echo is_user_logged_in() ? 'Meu Painel' : ($action_mode === 'register' ? 'Criar Conta' : 'Entrar'); ?>
                </span>
            </div>

            <div class="flex items-center gap-2.5">
                <a 
                    href="<?php echo esc_url(home_url('/catalogo/')); ?>" 
                    class="inline-flex items-center gap-2 bg-slate-900 hover:bg-slate-800 text-slate-300 hover:text-white border border-slate-800 px-3.5 py-2 rounded-xl text-xs font-bold transition-all shadow-xs"
                >
                    <i data-lucide="package" class="w-3.5 h-3.5 text-amber-400"></i>
                    <span>Ver Catálogo de Peças</span>
                </a>

                <a 
                    href="https://wa.me/<?php echo esc_attr($whatsapp); ?>?text=Ol%C3%A1!%20Preciso%20de%20ajuda%20para%20acessar%20minha%20conta%20na%20COMMAQ." 
                    target="_blank" 
                    rel="noopener noreferrer" 
                    class="inline-flex items-center gap-1.5 bg-emerald-600 hover:bg-emerald-500 text-white px-3.5 py-2 rounded-xl text-xs font-bold transition-all shadow-xs"
                >
                    <i data-lucide="message-square" class="w-3.5 h-3.5"></i>
                    <span class="hidden sm:inline">Ajuda via WhatsApp</span>
                </a>
            </div>
        </div>

        <?php if (is_user_logged_in()) : 
            $current_user = wp_get_current_user();
            $company_name = get_user_meta($current_user->ID, 'company_name', true) ?: $current_user->display_name;
            $doc_number   = get_user_meta($current_user->ID, 'document_number', true) ?: 'Não informado';
            $user_phone   = get_user_meta($current_user->ID, 'billing_phone', true) ?: 'Não informado';
            $user_city    = get_user_meta($current_user->ID, 'city', true) ?: 'Cuiabá';
            $user_state   = get_user_meta($current_user->ID, 'state', true) ?: 'MT';
        ?>
            <!-- PAINEL DO CLIENTE LOGADO -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                <!-- Perfil do Cliente Card -->
                <div class="lg:col-span-4 bg-slate-900 border border-slate-800 rounded-3xl p-6 sm:p-7 space-y-6 shadow-xl relative overflow-hidden">
                    <div class="flex items-center gap-3.5 pb-5 border-b border-slate-800">
                        <div class="w-12 h-12 rounded-2xl bg-amber-500 text-slate-950 font-black flex items-center justify-center text-lg shadow-md">
                            <?php echo esc_html(strtoupper(substr($current_user->display_name, 0, 1))); ?>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h2 class="text-sm font-extrabold text-white truncate"><?php echo esc_html($company_name); ?></h2>
                            <span class="text-xs text-slate-400 truncate block"><?php echo esc_html($current_user->user_email); ?></span>
                            <span class="inline-flex items-center gap-1 text-[10px] text-emerald-400 font-bold bg-emerald-500/10 px-2 py-0.5 rounded-full mt-1 border border-emerald-500/30">
                                <i data-lucide="check-circle" class="w-3 h-3"></i> Cadastro Ativo
                            </span>
                        </div>
                    </div>

                    <div class="space-y-3 text-xs text-slate-300">
                        <div class="flex justify-between py-1 border-b border-slate-800/60">
                            <span class="text-slate-400">Responsável:</span>
                            <span class="font-bold text-white"><?php echo esc_html($current_user->display_name); ?></span>
                        </div>
                        <div class="flex justify-between py-1 border-b border-slate-800/60">
                            <span class="text-slate-400">CNPJ / CPF:</span>
                            <span class="font-mono text-white"><?php echo esc_html($doc_number); ?></span>
                        </div>
                        <div class="flex justify-between py-1 border-b border-slate-800/60">
                            <span class="text-slate-400">Telefone:</span>
                            <span class="text-white"><?php echo esc_html($user_phone); ?></span>
                        </div>
                        <div class="flex justify-between py-1 border-b border-slate-800/60">
                            <span class="text-slate-400">Localidade:</span>
                            <span class="text-white"><?php echo esc_html($user_city . ' / ' . $user_state); ?></span>
                        </div>
                        <div class="flex justify-between py-1">
                            <span class="text-slate-400">Nível de Acesso:</span>
                            <span class="font-bold text-amber-400"><?php echo current_user_can('manage_options') ? 'Administrador Geral' : 'Cliente Faturado'; ?></span>
                        </div>
                    </div>

                    <?php if (current_user_can('manage_options')) : ?>
                        <div class="p-4 bg-amber-500/10 border border-amber-500/30 rounded-2xl space-y-2.5">
                            <div class="flex items-center gap-2 text-amber-400 font-bold text-xs">
                                <i data-lucide="shield" class="w-4 h-4"></i>
                                <span>Acesso Administrativo WordPress</span>
                            </div>
                            <p class="text-[11px] text-slate-300 leading-relaxed">
                                Você tem permissão de administrador para gerenciar o catálogo de peças CPT e importar planilhas CSV.
                            </p>
                            <div class="pt-1 flex flex-col gap-2">
                                <a href="<?php echo esc_url(admin_url('edit.php?post_type=peca')); ?>" class="bg-amber-500 hover:bg-amber-400 text-slate-950 font-black text-xs py-2 px-3 rounded-xl text-center transition-all">
                                    Catálogo de Peças (CPT)
                                </a>
                                <a href="<?php echo esc_url(admin_url('edit.php?post_type=peca&page=com-maquinas-csv-importer')); ?>" class="bg-slate-800 hover:bg-slate-700 text-slate-200 font-bold text-xs py-2 px-3 rounded-xl text-center transition-all border border-slate-700">
                                    Importador CSV
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="pt-4 border-t border-slate-800 flex items-center justify-between">
                        <a href="<?php echo esc_url(wp_logout_url(home_url('/minha-conta/'))); ?>" class="text-xs font-bold text-red-400 hover:text-red-300 flex items-center gap-1.5 transition-colors">
                            <i data-lucide="log-out" class="w-4 h-4"></i>
                            <span>Sair da Conta</span>
                        </a>
                        <a href="<?php echo esc_url(home_url('/catalogo/')); ?>" class="text-xs font-bold text-amber-400 hover:text-amber-300 flex items-center gap-1.5 transition-colors">
                            <span>Fazer Cotação</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>

                <!-- Pedidos & Cotações Recentes -->
                <div class="lg:col-span-8 bg-slate-900 border border-slate-800 rounded-3xl p-6 sm:p-8 space-y-6 shadow-xl">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-800">
                        <div>
                            <h2 class="text-lg font-black text-white flex items-center gap-2">
                                <i data-lucide="package" class="w-5 h-5 text-amber-400"></i>
                                <span>Meus Pedidos &amp; Despachos</span>
                            </h2>
                            <p class="text-xs text-slate-400 mt-0.5">Consulte ordens de fornecimento e códigos de rastreamento da sua frota.</p>
                        </div>
                        <a 
                            href="https://wa.me/<?php echo esc_attr($whatsapp); ?>?text=Ol%C3%A1!%20Gostaria%20de%20consultar%20o%20status%20do%20meu%20pedido%20faturado." 
                            target="_blank" 
                            class="inline-flex items-center gap-1.5 text-xs font-bold text-amber-400 hover:text-amber-300"
                        >
                            <i data-lucide="message-circle" class="w-4 h-4"></i>
                            <span>Consultar Despacho no WhatsApp</span>
                        </a>
                    </div>

                    <div class="space-y-4">
                        <?php 
                        // Carregar pedidos reais salvos do usuário (via meta ou vazio)
                        $user_orders = get_user_meta($current_user->ID, 'commaq_user_orders', true);
                        if (is_string($user_orders)) {
                            $user_orders = json_decode($user_orders, true);
                        }
                        
                        if (!empty($user_orders) && is_array($user_orders)) : 
                            foreach ($user_orders as $ord) :
                                $ord_id = !empty($ord['id']) ? $ord['id'] : '#CM-' . rand(1000, 9999);
                                $ord_date = !empty($ord['date']) ? $ord['date'] : date('d/m/Y');
                                $ord_status = !empty($ord['status']) ? $ord['status'] : 'em_analise';
                                $ord_title = !empty($ord['name']) ? $ord['name'] : (!empty($ord['items'][0]['name']) ? $ord['items'][0]['name'] : 'Pedido de Peças');
                                $ord_track = !empty($ord['trackingCode']) ? $ord['trackingCode'] : '';
                        ?>
                            <div class="p-5 bg-slate-950/80 rounded-2xl border border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <span class="font-mono text-xs font-bold text-amber-400 bg-amber-500/10 px-2 py-0.5 rounded border border-amber-500/30">
                                            <?php echo esc_html($ord_id); ?>
                                        </span>
                                        <span class="text-xs text-slate-400">Emissão: <?php echo esc_html($ord_date); ?></span>
                                    </div>
                                    <h3 class="text-white font-extrabold text-sm sm:text-base">
                                        <?php echo esc_html($ord_title); ?>
                                    </h3>
                                    <?php if ($ord_track) : ?>
                                        <p class="text-xs text-slate-400 flex items-center gap-1.5">
                                            <i data-lucide="plane" class="w-3.5 h-3.5 text-amber-400"></i>
                                            <span>Rastreio: <strong><?php echo esc_html($ord_track); ?></strong></span>
                                        </p>
                                    <?php endif; ?>
                                </div>
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-500/15 text-amber-400 border border-amber-500/30">
                                    <?php echo esc_html(ucfirst(str_replace('_', ' ', $ord_status))); ?>
                                </span>
                            </div>
                        <?php 
                            endforeach;
                        else : 
                        ?>
                            <!-- Estado Vazio: Nenhum pedido mockado -->
                            <div class="text-center py-12 px-6 bg-slate-950/40 rounded-2xl border border-slate-800/80">
                                <div class="w-12 h-12 rounded-2xl bg-slate-800 text-slate-400 flex items-center justify-center mx-auto mb-3">
                                    <i data-lucide="package" class="w-6 h-6"></i>
                                </div>
                                <h3 class="text-white font-bold text-sm">Você ainda não possui pedidos ou despachos registrados</h3>
                                <p class="text-slate-400 text-xs mt-1 max-w-md mx-auto">
                                    Quando você solicitar cotações ou formalizar pedidos de peças pelo catálogo, o histórico de notas fiscais e rastreios de despacho aparecerá automaticamente aqui.
                                </p>
                                <div class="mt-4">
                                    <a href="<?php echo esc_url(home_url('/catalogo/')); ?>" class="inline-flex items-center gap-1.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-black text-xs px-4 py-2 rounded-xl transition-all shadow-sm">
                                        <i data-lucide="search" class="w-3.5 h-3.5"></i>
                                        <span>Explorar Catálogo de Peças</span>
                                    </a>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- CTA Nova Cotação -->
                    <div class="pt-4 border-t border-slate-800 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <p class="text-xs text-slate-400">Precisa repor novos componentes ou cotar filtros para sua próxima revisão preventiva?</p>
                        <a 
                            href="<?php echo esc_url(home_url('/catalogo/')); ?>" 
                            class="bg-amber-500 hover:bg-amber-400 text-slate-950 font-black text-xs px-5 py-3 rounded-xl transition-all shadow-md uppercase tracking-wider shrink-0"
                        >
                            Explorar Catálogo (+560 Itens)
                        </a>
                    </div>
                </div>

            </div>

        <?php else : ?>
            
            <!-- PÁGINA PRÓPRIA DE AUTENTICAÇÃO (ENTRAR OU CRIAR CONTA) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                <!-- Coluna Principal com Abas Interativas -->
                <div class="lg:col-span-7 bg-slate-900 border border-slate-800 rounded-3xl p-6 sm:p-8 shadow-2xl relative overflow-hidden">
                    
                    <div class="absolute top-0 right-0 w-64 h-64 bg-amber-500/5 rounded-full blur-3xl pointer-events-none"></div>

                    <!-- Header do Formulário -->
                    <div class="mb-6">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-amber-400 animate-pulse"></span>
                            <span class="text-xs font-black uppercase tracking-widest text-amber-400">
                                Portal Seguro COMMAQ
                            </span>
                        </div>
                        <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight" id="form-main-heading">
                            <?php echo $action_mode === 'register' ? 'Cadastre Sua Empresa ou Frota' : 'Acesse Sua Conta Comercial'; ?>
                        </h1>
                        <p class="text-xs sm:text-sm text-slate-400 mt-1" id="form-main-subheading">
                            <?php echo $action_mode === 'register' 
                                ? 'Preencha os dados abaixo para faturamento direto, suporte técnico e cotações imediatas.' 
                                : 'Consulte pedidos em andamento, código de rastreamento e solicite cotações prioritárias.'; ?>
                        </p>
                    </div>

                    <!-- Alternador de Abas (Entrar vs Criar Conta) -->
                    <div class="flex items-center p-1.5 bg-slate-950/80 rounded-2xl border border-slate-800 mb-6">
                        <button
                            type="button"
                            id="tab-btn-login"
                            onclick="switchAuthTab('login')"
                            class="flex-1 py-3 px-4 rounded-xl text-xs sm:text-sm font-extrabold transition-all flex items-center justify-center gap-2 cursor-pointer <?php echo $action_mode === 'login' ? 'bg-amber-500 text-slate-950 shadow-md' : 'text-slate-400 hover:text-white hover:bg-slate-900/60'; ?>"
                        >
                            <i data-lucide="user" class="w-4 h-4"></i>
                            <span>Entrar na Conta</span>
                        </button>

                        <button
                            type="button"
                            id="tab-btn-register"
                            onclick="switchAuthTab('register')"
                            class="flex-1 py-3 px-4 rounded-xl text-xs sm:text-sm font-extrabold transition-all flex items-center justify-center gap-2 cursor-pointer <?php echo $action_mode === 'register' ? 'bg-amber-500 text-slate-950 shadow-md' : 'text-slate-400 hover:text-white hover:bg-slate-900/60'; ?>"
                        >
                            <i data-lucide="building" class="w-4 h-4"></i>
                            <span>Criar Conta (Cadastro)</span>
                        </button>
                    </div>

                    <!-- Mensagens de Alerta (Login) -->
                    <?php if (!empty($login_error)) : ?>
                        <div class="mb-6 p-4 bg-red-500/10 border border-red-500/40 rounded-2xl text-xs text-red-300 flex items-start gap-3">
                            <i data-lucide="alert-circle" class="w-5 h-5 text-red-400 shrink-0 mt-0.5"></i>
                            <div class="font-medium"><?php echo esc_html($login_error); ?></div>
                        </div>
                    <?php endif; ?>

                    <!-- Mensagens de Alerta (Registro) -->
                    <?php if (!empty($register_error)) : ?>
                        <div class="mb-6 p-4 bg-red-500/10 border border-red-500/40 rounded-2xl text-xs text-red-300 flex items-start gap-3">
                            <i data-lucide="alert-circle" class="w-5 h-5 text-red-400 shrink-0 mt-0.5"></i>
                            <div class="font-medium"><?php echo esc_html($register_error); ?></div>
                        </div>
                    <?php endif; ?>

                    <!-- 1. FORMULÁRIO DE LOGIN -->
                    <div id="auth-panel-login" class="<?php echo $action_mode === 'register' ? 'hidden' : ''; ?>">
                        <form method="post" action="<?php echo esc_url(home_url('/minha-conta/')); ?>" class="space-y-4">
                            <input type="hidden" name="cm_action" value="login" />

                            <div>
                                <label class="block text-xs font-bold text-slate-300 mb-1.5 uppercase tracking-wider">
                                    E-mail Comercial ou Usuário:
                                </label>
                                <div class="relative">
                                    <input 
                                        type="text" 
                                        name="log" 
                                        placeholder="Ex: financeiro@empresa.com.br"
                                        class="w-full bg-slate-950 border border-slate-700/80 rounded-xl pl-10 pr-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400"
                                        required
                                    />
                                    <i data-lucide="mail" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5"></i>
                                </div>
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider">
                                        Senha de Acesso:
                                    </label>
                                    <a 
                                        href="https://wa.me/<?php echo esc_attr($whatsapp); ?>?text=Ol%C3%A1!%20Esqueci%20minha%20senha%20de%20acesso%20na%20COMMAQ." 
                                        target="_blank" 
                                        class="text-[11px] text-amber-400 hover:text-amber-300 font-semibold"
                                    >
                                        Esqueceu sua senha?
                                    </a>
                                </div>
                                <div class="relative">
                                    <input 
                                        type="password" 
                                        name="pwd" 
                                        id="login-pwd-input"
                                        placeholder="Sua senha cadastrada"
                                        class="w-full bg-slate-950 border border-slate-700/80 rounded-xl pl-10 pr-11 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400"
                                        required
                                    />
                                    <i data-lucide="lock" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5"></i>
                                    <button 
                                        type="button" 
                                        onclick="togglePwdVisibility('login-pwd-input')"
                                        class="absolute right-3.5 top-3.5 text-slate-400 hover:text-white cursor-pointer"
                                    >
                                        <i data-lucide="eye" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="flex items-center justify-between pt-1">
                                <label class="flex items-center gap-2 cursor-pointer select-none text-xs text-slate-300">
                                    <input 
                                        type="checkbox" 
                                        name="rememberme" 
                                        value="forever" 
                                        checked 
                                        class="w-4 h-4 rounded border-slate-700 bg-slate-950 text-amber-500 focus:ring-0 focus:ring-offset-0 cursor-pointer"
                                    />
                                    <span>Manter minha sessão conectada</span>
                                </label>
                            </div>

                            <button 
                                type="submit" 
                                class="w-full bg-amber-500 hover:bg-amber-400 text-slate-950 font-black py-3.5 px-4 rounded-xl text-sm uppercase tracking-wider transition-all shadow-lg flex items-center justify-center gap-2 cursor-pointer mt-2"
                            >
                                <span>Entrar na Minha Conta</span>
                                <i data-lucide="arrow-right" class="w-4 h-4"></i>
                            </button>

                            <div class="pt-4 border-t border-slate-800 text-center">
                                <p class="text-xs text-slate-400">
                                    Ainda não possui conta na COMMAQ?
                                    <button 
                                        type="button" 
                                        onclick="switchAuthTab('register')" 
                                        class="text-amber-400 hover:text-amber-300 font-bold hover:underline cursor-pointer ml-1"
                                    >
                                        Cadastre sua empresa aqui
                                    </button>
                                </p>
                            </div>
                        </form>
                    </div>

                    <!-- 2. FORMULÁRIO DE REGISTRO / CRIAR CONTA -->
                    <div id="auth-panel-register" class="<?php echo $action_mode === 'login' ? 'hidden' : ''; ?>">
                        <form method="post" action="<?php echo esc_url(home_url('/minha-conta/')); ?>" class="space-y-4">
                            <input type="hidden" name="cm_action" value="register" />

                            <!-- Seletor de Tipo PJ / PF -->
                            <div>
                                <label class="block text-xs font-bold text-slate-300 mb-1.5 uppercase tracking-wider">
                                    Tipo de Cadastro:
                                </label>
                                <div class="grid grid-cols-2 gap-3">
                                    <label class="p-3 rounded-xl border border-amber-500 bg-amber-500/10 text-amber-400 text-xs font-extrabold flex items-center justify-center gap-2 cursor-pointer">
                                        <input type="radio" name="doc_type" value="PJ" checked class="hidden" onchange="updateDocLabels('PJ')" />
                                        <i data-lucide="building" class="w-4 h-4"></i>
                                        <span>Pessoa Jurídica (Empresa)</span>
                                    </label>
                                    <label class="p-3 rounded-xl border border-slate-800 bg-slate-950 text-slate-400 text-xs font-extrabold flex items-center justify-center gap-2 cursor-pointer hover:border-slate-700">
                                        <input type="radio" name="doc_type" value="PF" class="hidden" onchange="updateDocLabels('PF')" />
                                        <i data-lucide="user" class="w-4 h-4"></i>
                                        <span>Pessoa Física / Rural</span>
                                    </label>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-300 mb-1.5 uppercase tracking-wider" id="lbl-company-name">
                                        Razão Social *:
                                    </label>
                                    <input 
                                        type="text" 
                                        name="company_name" 
                                        placeholder="Ex: Construtora MT Ltda" 
                                        class="w-full bg-slate-950 border border-slate-700/80 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-400" 
                                        required 
                                    />
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-300 mb-1.5 uppercase tracking-wider" id="lbl-doc-number">
                                        CNPJ *:
                                    </label>
                                    <input 
                                        type="text" 
                                        name="document_number" 
                                        id="input-doc-number"
                                        placeholder="00.000.000/0001-00" 
                                        class="w-full bg-slate-950 border border-slate-700/80 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-400 font-mono" 
                                        required 
                                    />
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-300 mb-1.5 uppercase tracking-wider">
                                        Nome do Comprador / Contato *:
                                    </label>
                                    <input 
                                        type="text" 
                                        name="contact_name" 
                                        placeholder="Ex: Carlos Mendes" 
                                        class="w-full bg-slate-950 border border-slate-700/80 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-400" 
                                        required 
                                    />
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-300 mb-1.5 uppercase tracking-wider">
                                        WhatsApp / Telefone *:
                                    </label>
                                    <input 
                                        type="tel" 
                                        name="phone" 
                                        placeholder="(65) 99999-9999" 
                                        class="w-full bg-slate-950 border border-slate-700/80 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-400 font-mono" 
                                        required 
                                    />
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div class="sm:col-span-2">
                                    <label class="block text-xs font-bold text-slate-300 mb-1.5 uppercase tracking-wider">
                                        E-mail Comercial *:
                                    </label>
                                    <input 
                                        type="email" 
                                        name="user_email" 
                                        placeholder="contato@empresa.com.br" 
                                        class="w-full bg-slate-950 border border-slate-700/80 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-400" 
                                        required 
                                    />
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-300 mb-1.5 uppercase tracking-wider">
                                        UF *:
                                    </label>
                                    <select name="state" class="w-full bg-slate-950 border border-slate-700/80 rounded-xl px-3 py-2.5 text-sm text-white focus:outline-none focus:border-amber-400">
                                        <option value="MT">MT</option>
                                        <option value="MS">MS</option>
                                        <option value="GO">GO</option>
                                        <option value="RO">RO</option>
                                        <option value="PA">PA</option>
                                        <option value="TO">TO</option>
                                        <option value="SP">SP</option>
                                        <option value="PR">PR</option>
                                        <option value="MG">MG</option>
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-300 mb-1.5 uppercase tracking-wider">
                                        Senha (mínimo 6 dígitos) *:
                                    </label>
                                    <input 
                                        type="password" 
                                        name="user_pass" 
                                        placeholder="Crie sua senha segura" 
                                        class="w-full bg-slate-950 border border-slate-700/80 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-400" 
                                        required 
                                    />
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-300 mb-1.5 uppercase tracking-wider">
                                        Confirmar Senha *:
                                    </label>
                                    <input 
                                        type="password" 
                                        name="user_pass_confirm" 
                                        placeholder="Repita a senha" 
                                        class="w-full bg-slate-950 border border-slate-700/80 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-400" 
                                        required 
                                    />
                                </div>
                            </div>

                            <button 
                                type="submit" 
                                class="w-full bg-amber-500 hover:bg-amber-400 text-slate-950 font-black py-3.5 px-4 rounded-xl text-sm uppercase tracking-wider transition-all shadow-lg flex items-center justify-center gap-2 cursor-pointer mt-4"
                            >
                                <span>Concluir Cadastro &amp; Acessar Painel</span>
                                <i data-lucide="arrow-right" class="w-4 h-4"></i>
                            </button>

                            <div class="pt-3 border-t border-slate-800 text-center">
                                <p class="text-xs text-slate-400">
                                    Já possui cadastro na COMMAQ?
                                    <button 
                                        type="button" 
                                        onclick="switchAuthTab('login')" 
                                        class="text-amber-400 hover:text-amber-300 font-bold hover:underline cursor-pointer ml-1"
                                    >
                                        Acesse sua conta aqui
                                    </button>
                                </p>
                            </div>
                        </form>
                    </div>

                </div>

                <!-- Coluna Lateral de Benefícios e Contato -->
                <div class="lg:col-span-5 space-y-6">
                    
                    <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 sm:p-7 shadow-xl space-y-4">
                        <div class="flex items-center gap-2">
                            <i data-lucide="shield-check" class="w-5 h-5 text-amber-400"></i>
                            <h3 class="font-extrabold text-white text-base">Vantagens do Cliente Cadastrado</h3>
                        </div>
                        <p class="text-xs text-slate-400">
                            Seu cadastro empresarial conecta sua empresa diretamente ao estoque físico em Cuiabá/MT:
                        </p>

                        <div class="space-y-3.5 pt-2">
                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 rounded-lg bg-amber-500/10 text-amber-400 flex items-center justify-center shrink-0 mt-0.5 border border-amber-500/20">
                                    <i data-lucide="truck" class="w-4 h-4"></i>
                                </div>
                                <div>
                                    <h4 class="text-xs font-bold text-white">Rastreamento de Despacho</h4>
                                    <p class="text-[11px] text-slate-400">Acompanhe remessas rodoviárias e aéreas em tempo real com código de rastreio.</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 rounded-lg bg-amber-500/10 text-amber-400 flex items-center justify-center shrink-0 mt-0.5 border border-amber-500/20">
                                    <i data-lucide="wrench" class="w-4 h-4"></i>
                                </div>
                                <div>
                                    <h4 class="text-xs font-bold text-white">Histórico da Frota de Máquinas</h4>
                                    <p class="text-[11px] text-slate-400">Salve seus equipamentos para orçar rapidamente peças 100% compatíveis.</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 rounded-lg bg-amber-500/10 text-amber-400 flex items-center justify-center shrink-0 mt-0.5 border border-amber-500/20">
                                    <i data-lucide="file-text" class="w-4 h-4"></i>
                                </div>
                                <div>
                                    <h4 class="text-xs font-bold text-white">Faturamento Facilitado PJ</h4>
                                    <p class="text-[11px] text-slate-400">Condições para compra a prazo com boleto bancário e faturamento com Nota Fiscal.</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 rounded-lg bg-emerald-500/10 text-emerald-400 flex items-center justify-center shrink-0 mt-0.5 border border-emerald-500/20">
                                    <i data-lucide="plane" class="w-4 h-4"></i>
                                </div>
                                <div>
                                    <h4 class="text-xs font-bold text-white">Máquina Parada? Envio Imediato</h4>
                                    <p class="text-[11px] text-slate-400">Atendimento prioritário para emergências de maquinário no campo ou em obras.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Box de Suporte Imediato WhatsApp -->
                    <div class="bg-gradient-to-br from-slate-900 via-slate-900 to-slate-950 border border-slate-800 rounded-3xl p-6 sm:p-7 shadow-xl space-y-4">
                        <div class="flex items-center gap-2.5">
                            <div class="w-9 h-9 rounded-xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center">
                                <i data-lucide="message-square" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h4 class="font-extrabold text-white text-sm">Dúvidas no Cadastro ou Acesso?</h4>
                                <p class="text-[11px] text-slate-400">Nossa equipe comercial auxilia no cadastro imediato</p>
                            </div>
                        </div>

                        <p class="text-xs text-slate-300 leading-relaxed">
                            Envie seus dados fiscais (cartão CNPJ) diretamente aos nossos consultores para abertura rápida de cadastro.
                        </p>

                        <a 
                            href="https://wa.me/<?php echo esc_attr($whatsapp); ?>?text=Ol%C3%A1!%20Gostaria%20de%20ajuda%20para%20abrir%20o%20cadastro%20da%20minha%20empresa%20na%20COMMAQ." 
                            target="_blank" 
                            rel="noopener noreferrer" 
                            class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-extrabold text-xs py-3 rounded-xl transition-all shadow flex items-center justify-center gap-2"
                        >
                            <i data-lucide="message-circle" class="w-4 h-4"></i>
                            <span>Chamar Consultor Técnico WhatsApp</span>
                        </a>
                    </div>

                </div>

            </div>

        <?php endif; ?>

    </div>
</main>

<script>
function switchAuthTab(mode) {
    var panelLogin = document.getElementById('auth-panel-login');
    var panelRegister = document.getElementById('auth-panel-register');
    var btnLogin = document.getElementById('tab-btn-login');
    var btnRegister = document.getElementById('tab-btn-register');
    var heading = document.getElementById('form-main-heading');
    var subheading = document.getElementById('form-main-subheading');
    var breadcrumbStep = document.getElementById('breadcrumb-current-step');

    if (mode === 'register') {
        if (panelLogin) panelLogin.classList.add('hidden');
        if (panelRegister) panelRegister.classList.remove('hidden');

        if (btnRegister) {
            btnRegister.className = 'flex-1 py-3 px-4 rounded-xl text-xs sm:text-sm font-extrabold transition-all flex items-center justify-center gap-2 cursor-pointer bg-amber-500 text-slate-950 shadow-md';
        }
        if (btnLogin) {
            btnLogin.className = 'flex-1 py-3 px-4 rounded-xl text-xs sm:text-sm font-extrabold transition-all flex items-center justify-center gap-2 cursor-pointer text-slate-400 hover:text-white hover:bg-slate-900/60';
        }
        if (heading) heading.innerText = 'Cadastre Sua Empresa ou Frota';
        if (subheading) subheading.innerText = 'Preencha os dados abaixo para faturamento direto, suporte técnico e cotações imediatas.';
        if (breadcrumbStep) breadcrumbStep.innerText = 'Criar Conta';
    } else {
        if (panelRegister) panelRegister.classList.add('hidden');
        if (panelLogin) panelLogin.classList.remove('hidden');

        if (btnLogin) {
            btnLogin.className = 'flex-1 py-3 px-4 rounded-xl text-xs sm:text-sm font-extrabold transition-all flex items-center justify-center gap-2 cursor-pointer bg-amber-500 text-slate-950 shadow-md';
        }
        if (btnRegister) {
            btnRegister.className = 'flex-1 py-3 px-4 rounded-xl text-xs sm:text-sm font-extrabold transition-all flex items-center justify-center gap-2 cursor-pointer text-slate-400 hover:text-white hover:bg-slate-900/60';
        }
        if (heading) heading.innerText = 'Acesse Sua Conta Comercial';
        if (subheading) subheading.innerText = 'Consulte pedidos em andamento, código de rastreamento e solicite cotações prioritárias.';
        if (breadcrumbStep) breadcrumbStep.innerText = 'Entrar na Conta';
    }

    if (history.pushState) {
        var newUrl = window.location.protocol + "//" + window.location.host + window.location.pathname + '?action=' + mode;
        window.history.pushState({path: newUrl}, '', newUrl);
    }
}

function togglePwdVisibility(inputId) {
    var el = document.getElementById(inputId);
    if (el) {
        el.type = el.type === 'password' ? 'text' : 'password';
    }
}

function updateDocLabels(type) {
    var lblComp = document.getElementById('lbl-company-name');
    var lblDoc = document.getElementById('lbl-doc-number');
    var inputDoc = document.getElementById('input-doc-number');

    if (type === 'PF') {
        if (lblComp) lblComp.innerText = 'Nome Completo *:';
        if (lblDoc) lblDoc.innerText = 'CPF *:';
        if (inputDoc) inputDoc.placeholder = '000.000.000-00';
    } else {
        if (lblComp) lblComp.innerText = 'Razão Social *:';
        if (lblDoc) lblDoc.innerText = 'CNPJ *:';
        if (inputDoc) inputDoc.placeholder = '00.000.000/0001-00';
    }
}
</script>

<?php get_footer(); ?>
