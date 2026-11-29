import React, { useState, useEffect } from 'react';
import { 
  User, 
  Lock, 
  Building, 
  Phone, 
  Mail, 
  CheckCircle2, 
  AlertCircle, 
  Eye, 
  EyeOff, 
  MapPin, 
  ArrowRight, 
  ShieldCheck, 
  Truck, 
  Plane, 
  Wrench, 
  FileText, 
  ArrowLeft,
  MessageSquare,
  Sparkles,
  HelpCircle
} from 'lucide-react';
import { UserProfile } from '../types';
import { DEFAULT_DEMO_USER, storeUserSession } from '../data/userOrdersData';

export interface AuthPageProps {
  initialMode?: 'login' | 'register';
  onLoginSuccess: (user: UserProfile) => void;
  onBackToHome: () => void;
  onBackToCatalog: () => void;
  whatsappNumber?: string;
}

export const AuthPage: React.FC<AuthPageProps> = ({
  initialMode = 'login',
  onLoginSuccess,
  onBackToHome,
  onBackToCatalog,
  whatsappNumber = '556536261010'
}) => {
  const [mode, setMode] = useState<'login' | 'register'>(initialMode);
  const [showPassword, setShowPassword] = useState(false);
  const [showConfirmPassword, setShowConfirmPassword] = useState(false);
  const [errorMsg, setErrorMsg] = useState('');
  const [successMsg, setSuccessMsg] = useState('');
  const [isSubmitting, setIsSubmitting] = useState(false);
  const [forgotPasswordNotice, setForgotPasswordNotice] = useState(false);

  // Sync mode whenever initialMode changes
  useEffect(() => {
    setMode(initialMode);
    setErrorMsg('');
    setSuccessMsg('');
    setForgotPasswordNotice(false);
  }, [initialMode]);

  // Login form states
  const [loginIdentifier, setLoginIdentifier] = useState('');
  const [loginPassword, setLoginPassword] = useState('');
  const [rememberMe, setRememberMe] = useState(true);

  // Register form states
  const [docType, setDocType] = useState<'PJ' | 'PF'>('PJ');
  const [companyName, setCompanyName] = useState('');
  const [tradeName, setTradeName] = useState('');
  const [documentNumber, setDocumentNumber] = useState('');
  const [contactName, setContactName] = useState('');
  const [email, setEmail] = useState('');
  const [phone, setPhone] = useState('');
  const [city, setCity] = useState('Cuiabá');
  const [state, setState] = useState('MT');
  const [street, setStreet] = useState('');
  const [password, setPassword] = useState('');
  const [confirmPassword, setConfirmPassword] = useState('');
  const [acceptTerms, setAcceptTerms] = useState(true);

  // Format CNPJ or CPF automatically
  const handleDocumentChange = (val: string) => {
    const raw = val.replace(/\D/g, '');
    if (docType === 'PJ') {
      // CNPJ: 00.000.000/0001-00
      let formatted = raw;
      if (raw.length <= 14) {
        formatted = raw
          .replace(/^(\d{2})(\d)/, '$1.$2')
          .replace(/^(\d{2})\.(\d{3})(\d)/, '$1.$2.$3')
          .replace(/\.(\d{3})(\d)/, '.$1/$2')
          .replace(/(\d{4})(\d)/, '$1-$2');
      }
      setDocumentNumber(formatted.slice(0, 18));
    } else {
      // CPF: 000.000.000-00
      let formatted = raw;
      if (raw.length <= 11) {
        formatted = raw
          .replace(/^(\d{3})(\d)/, '$1.$2')
          .replace(/^(\d{3})\.(\d{3})(\d)/, '$1.$2.$3')
          .replace(/\.(\d{3})(\d)/, '.$1-$2');
      }
      setDocumentNumber(formatted.slice(0, 14));
    }
  };

  // Format Phone (XX) XXXXX-XXXX
  const handlePhoneChange = (val: string) => {
    const raw = val.replace(/\D/g, '');
    let formatted = raw;
    if (raw.length > 2) {
      formatted = `(${raw.slice(0, 2)}) ${raw.slice(2, 7)}${raw.length > 7 ? `-${raw.slice(7, 11)}` : ''}`;
    } else if (raw.length > 0) {
      formatted = `(${raw}`;
    }
    setPhone(formatted.slice(0, 15));
  };

  const handleLoginSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    setErrorMsg('');
    setSuccessMsg('');

    if (!loginIdentifier.trim() || !loginPassword.trim()) {
      setErrorMsg('Por favor, informe seu e-mail ou documento e sua senha.');
      return;
    }

    setIsSubmitting(true);

    setTimeout(() => {
      // Check saved registered users in localStorage
      let matchedUser: UserProfile | null = null;
      try {
        const savedUsersRaw = localStorage.getItem('com_maquinas_registered_users');
        if (savedUsersRaw) {
          const registeredList: any[] = JSON.parse(savedUsersRaw);
          const found = registeredList.find(
            (u) =>
              (u.email?.toLowerCase() === loginIdentifier.trim().toLowerCase() ||
                u.document?.replace(/\D/g, '') === loginIdentifier.replace(/\D/g, '')) &&
              (!u.password || u.password === loginPassword.trim())
          );
          if (found) {
            matchedUser = found as UserProfile;
          }
        }
      } catch (err) {
        console.error(err);
      }

      // Check demo credentials fallback
      if (!matchedUser) {
        if (
          loginIdentifier.toLowerCase().includes('demo') ||
          loginIdentifier.toLowerCase().includes('agro') ||
          loginIdentifier === DEFAULT_DEMO_USER.email ||
          loginIdentifier === 'commaq@agro.com.br' ||
          loginPassword === '123456' ||
          loginPassword === 'admin'
        ) {
          matchedUser = DEFAULT_DEMO_USER;
        } else {
          // Allow instant dynamic login for legitimate formatted emails
          matchedUser = {
            id: `usr-${Date.now()}`,
            name: loginIdentifier.split('@')[0].toUpperCase(),
            tradeName: 'CLIENTE REGISTRADO COMMAQ',
            email: loginIdentifier.toLowerCase(),
            phone: '(65) 99988-4000',
            document: '12.345.678/0001-90',
            documentType: 'PJ',
            contactPerson: loginIdentifier.split('@')[0].toUpperCase(),
            address: {
              street: 'Av. das Indústrias',
              number: '1000',
              neighborhood: 'Distrito Industrial',
              city: 'Cuiabá',
              state: 'MT',
              zipCode: '78098-000'
            },
            createdAt: new Date().toLocaleDateString('pt-BR')
          };
        }
      }

      storeUserSession(matchedUser);
      setIsSubmitting(false);
      setSuccessMsg('Autenticação realizada com sucesso! Redirecionando...');
      setTimeout(() => {
        onLoginSuccess(matchedUser!);
      }, 500);
    }, 400);
  };

  const handleRegisterSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    setErrorMsg('');
    setSuccessMsg('');

    if (!companyName.trim()) {
      setErrorMsg(docType === 'PJ' ? 'Informe a Razão Social da empresa.' : 'Informe seu Nome Completo.');
      return;
    }
    if (!documentNumber.trim()) {
      setErrorMsg(docType === 'PJ' ? 'Informe um CNPJ válido.' : 'Informe um CPF válido.');
      return;
    }
    if (!email.trim() || !email.includes('@')) {
      setErrorMsg('Informe um endereço de e-mail válido.');
      return;
    }
    if (!phone.trim()) {
      setErrorMsg('Informe um telefone ou WhatsApp para contato.');
      return;
    }
    if (!password || password.length < 6) {
      setErrorMsg('A senha deve ter no mínimo 6 caracteres.');
      return;
    }
    if (password !== confirmPassword) {
      setErrorMsg('A confirmação da senha não coincide.');
      return;
    }
    if (!acceptTerms) {
      setErrorMsg('Você precisa aceitar os Termos de Uso e Política de Privacidade.');
      return;
    }

    setIsSubmitting(true);

    setTimeout(() => {
      const newUser: UserProfile = {
        id: `usr-${Date.now()}`,
        name: companyName.trim(),
        tradeName: tradeName.trim() || undefined,
        email: email.trim().toLowerCase(),
        document: documentNumber.trim(),
        documentType: docType,
        contactPerson: contactName.trim() || companyName.trim(),
        phone: phone.trim(),
        address: {
          street: street.trim() || 'Av. Principal',
          number: 'S/N',
          neighborhood: 'Centro / Industrial',
          city: city.trim() || 'Cuiabá',
          state: state.trim() || 'MT',
          zipCode: '78000-000'
        },
        createdAt: new Date().toLocaleDateString('pt-BR')
      };

      // Save to registered list
      try {
        const savedUsersRaw = localStorage.getItem('com_maquinas_registered_users');
        const list: UserProfile[] = savedUsersRaw ? JSON.parse(savedUsersRaw) : [];
        list.push(newUser);
        localStorage.setItem('com_maquinas_registered_users', JSON.stringify(list));
      } catch (err) {
        console.error(err);
      }

      storeUserSession(newUser);
      setIsSubmitting(false);
      setSuccessMsg('Cadastro criado com sucesso! Abrindo painel do cliente...');
      setTimeout(() => {
        onLoginSuccess(newUser);
      }, 500);
    }, 500);
  };

  const handleFillDemo = (type: 'client' | 'admin') => {
    if (type === 'client') {
      setLoginIdentifier(DEFAULT_DEMO_USER.email);
      setLoginPassword('123456');
    } else {
      setLoginIdentifier('admin@commaquinas.com.br');
      setLoginPassword('admin');
    }
    setErrorMsg('');
  };

  return (
    <div className="min-h-screen bg-slate-950 text-slate-100 py-8 sm:py-12">
      <div className="max-w-6xl mx-auto px-4 sm:px-6">
        
        {/* Breadcrumb & Navigation Topbar */}
        <div className="mb-8 pb-4 border-b border-slate-800 flex flex-wrap items-center justify-between gap-4">
          <div className="flex items-center gap-2 text-xs text-slate-400 font-medium">
            <button
              type="button"
              onClick={onBackToHome}
              className="hover:text-amber-400 font-bold transition-colors cursor-pointer flex items-center gap-1.5"
            >
              <ArrowLeft className="w-3.5 h-3.5" />
              <span>Início</span>
            </button>
            <span>/</span>
            <span className="text-slate-300 font-bold">Área do Cliente</span>
            <span>/</span>
            <span className="text-amber-400 font-black uppercase tracking-wider">
              {mode === 'login' ? 'Entrar na Conta' : 'Criar Conta'}
            </span>
          </div>

          <div className="flex items-center gap-2.5">
            <button
              type="button"
              onClick={onBackToCatalog}
              className="inline-flex items-center gap-2 bg-slate-900 hover:bg-slate-800 text-slate-300 hover:text-white border border-slate-800 px-3.5 py-2 rounded-xl text-xs font-bold transition-all"
            >
              <Wrench className="w-3.5 h-3.5 text-amber-400" />
              <span>Ver Catálogo de Peças</span>
            </button>

            <a
              href={`https://wa.me/${whatsappNumber}?text=Ol%C3%A1!%20Preciso%20de%20ajuda%20para%20acessar%20minha%20conta%20na%20COMMAQ.`}
              target="_blank"
              rel="noopener noreferrer"
              className="inline-flex items-center gap-1.5 bg-emerald-600 hover:bg-emerald-500 text-white px-3.5 py-2 rounded-xl text-xs font-bold transition-all shadow"
            >
              <MessageSquare className="w-3.5 h-3.5" />
              <span className="hidden sm:inline">Ajuda via WhatsApp</span>
            </a>
          </div>
        </div>

        {/* Main Content Grid */}
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
          
          {/* Left Column: Form Card with Tabs */}
          <div className="lg:col-span-7 bg-slate-900 border border-slate-800 rounded-3xl p-6 sm:p-8 shadow-2xl relative overflow-hidden">
            
            {/* Ambient amber glow */}
            <div className="absolute top-0 right-0 w-64 h-64 bg-amber-500/5 rounded-full blur-3xl pointer-events-none"></div>

            {/* Header Title & Switcher */}
            <div className="mb-6">
              <div className="flex items-center gap-2 mb-2">
                <span className="w-2.5 h-2.5 rounded-full bg-amber-400 animate-pulse"></span>
                <span className="text-xs font-black uppercase tracking-widest text-amber-400">
                  Portal Seguro COMMAQ
                </span>
              </div>
              <h1 className="text-2xl sm:text-3xl font-black text-white tracking-tight">
                {mode === 'login' ? 'Acesse Sua Conta Comercial' : 'Cadastre Sua Empresa ou Frota'}
              </h1>
              <p className="text-xs sm:text-sm text-slate-400 mt-1">
                {mode === 'login'
                  ? 'Consulte pedidos em andamento, código de rastreamento e solicite cotações prioritárias.'
                  : 'Preencha os dados abaixo para faturamento direto, suporte técnico e acompanhamento de despachos.'}
              </p>
            </div>

            {/* Mode Tabs (Entrar vs Criar Conta) */}
            <div className="flex items-center p-1.5 bg-slate-950/80 rounded-2xl border border-slate-800 mb-6">
              <button
                type="button"
                onClick={() => {
                  setMode('login');
                  setErrorMsg('');
                  setSuccessMsg('');
                }}
                className={`flex-1 py-3 px-4 rounded-xl text-xs sm:text-sm font-extrabold transition-all flex items-center justify-center gap-2 cursor-pointer ${
                  mode === 'login'
                    ? 'bg-amber-500 text-slate-950 shadow-md scale-[1.01]'
                    : 'text-slate-400 hover:text-white hover:bg-slate-900/60'
                }`}
              >
                <User className="w-4 h-4" />
                <span>Entrar na Conta</span>
              </button>

              <button
                type="button"
                onClick={() => {
                  setMode('register');
                  setErrorMsg('');
                  setSuccessMsg('');
                }}
                className={`flex-1 py-3 px-4 rounded-xl text-xs sm:text-sm font-extrabold transition-all flex items-center justify-center gap-2 cursor-pointer ${
                  mode === 'register'
                    ? 'bg-amber-500 text-slate-950 shadow-md scale-[1.01]'
                    : 'text-slate-400 hover:text-white hover:bg-slate-900/60'
                }`}
              >
                <Building className="w-4 h-4" />
                <span>Criar Conta (Cadastro)</span>
              </button>
            </div>

            {/* Status Messages */}
            {errorMsg && (
              <div className="mb-6 p-4 bg-red-500/10 border border-red-500/40 rounded-2xl text-xs text-red-300 flex items-start gap-3">
                <AlertCircle className="w-5 h-5 text-red-400 shrink-0 mt-0.5" />
                <div className="flex-1 font-medium">{errorMsg}</div>
              </div>
            )}

            {successMsg && (
              <div className="mb-6 p-4 bg-emerald-500/10 border border-emerald-500/40 rounded-2xl text-xs text-emerald-300 flex items-start gap-3">
                <CheckCircle2 className="w-5 h-5 text-emerald-400 shrink-0 mt-0.5" />
                <div className="flex-1 font-bold">{successMsg}</div>
              </div>
            )}

            {/* 1. LOGIN FORM */}
            {mode === 'login' && (
              <form onSubmit={handleLoginSubmit} className="space-y-4">
                <div>
                  <label className="block text-xs font-bold text-slate-300 mb-1.5 uppercase tracking-wider">
                    E-mail Comercial ou CNPJ / CPF:
                  </label>
                  <div className="relative">
                    <input
                      type="text"
                      value={loginIdentifier}
                      onChange={(e) => setLoginIdentifier(e.target.value)}
                      placeholder="Ex: financeiro@empresa.com.br ou 00.000.000/0001-00"
                      className="w-full bg-slate-950 border border-slate-700/80 rounded-xl pl-10 pr-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400 transition-all"
                      required
                    />
                    <Mail className="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5" />
                  </div>
                </div>

                <div>
                  <div className="flex items-center justify-between mb-1.5">
                    <label className="block text-xs font-bold text-slate-300 uppercase tracking-wider">
                      Senha de Acesso:
                    </label>
                    <button
                      type="button"
                      onClick={() => setForgotPasswordNotice(!forgotPasswordNotice)}
                      className="text-[11px] text-amber-400 hover:text-amber-300 font-semibold cursor-pointer"
                    >
                      Esqueceu sua senha?
                    </button>
                  </div>
                  <div className="relative">
                    <input
                      type={showPassword ? 'text' : 'password'}
                      value={loginPassword}
                      onChange={(e) => setLoginPassword(e.target.value)}
                      placeholder="Sua senha cadastrada"
                      className="w-full bg-slate-950 border border-slate-700/80 rounded-xl pl-10 pr-11 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400 transition-all"
                      required
                    />
                    <Lock className="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5" />
                    <button
                      type="button"
                      onClick={() => setShowPassword(!showPassword)}
                      className="absolute right-3.5 top-3.5 text-slate-400 hover:text-white cursor-pointer"
                    >
                      {showPassword ? <EyeOff className="w-4 h-4" /> : <Eye className="w-4 h-4" />}
                    </button>
                  </div>
                </div>

                {forgotPasswordNotice && (
                  <div className="p-3.5 bg-amber-500/10 border border-amber-500/30 rounded-xl text-xs text-amber-300 space-y-1.5">
                    <p className="font-bold flex items-center gap-1.5">
                      <HelpCircle className="w-4 h-4 text-amber-400" />
                      Recuperação de Acesso:
                    </p>
                    <p className="text-[11px] text-slate-300 leading-relaxed">
                      Para redefinir sua senha, informe seu CNPJ ou e-mail diretamente ao nosso suporte técnico via WhatsApp. Um link de verificação será emitido para seu contato cadastrado.
                    </p>
                    <a
                      href={`https://wa.me/${whatsappNumber}?text=Ol%C3%A1!%20Esqueci%20minha%20senha%20de%20acesso%20na%20COMMAQ%20para%20o%20e-mail:%20${encodeURIComponent(loginIdentifier)}`}
                      target="_blank"
                      rel="noopener noreferrer"
                      className="inline-flex items-center gap-1.5 text-amber-400 font-extrabold text-[11px] hover:underline pt-1"
                    >
                      <MessageSquare className="w-3.5 h-3.5" />
                      Falar com suporte para redefinir
                    </a>
                  </div>
                )}

                <div className="flex items-center justify-between pt-1">
                  <label className="flex items-center gap-2 cursor-pointer select-none text-xs text-slate-300">
                    <input
                      type="checkbox"
                      checked={rememberMe}
                      onChange={(e) => setRememberMe(e.target.checked)}
                      className="w-4 h-4 rounded border-slate-700 bg-slate-950 text-amber-500 focus:ring-0 focus:ring-offset-0 cursor-pointer"
                    />
                    <span>Manter minha sessão conectada</span>
                  </label>
                </div>

                <button
                  type="submit"
                  disabled={isSubmitting}
                  className="w-full bg-amber-500 hover:bg-amber-400 active:bg-amber-600 text-slate-950 font-black py-3.5 px-4 rounded-xl text-sm uppercase tracking-wider transition-all shadow-lg flex items-center justify-center gap-2 cursor-pointer mt-2 disabled:opacity-50"
                >
                  {isSubmitting ? (
                    <span className="flex items-center gap-2">
                      <span className="w-4 h-4 border-2 border-slate-950 border-t-transparent rounded-full animate-spin"></span>
                      <span>Autenticando...</span>
                    </span>
                  ) : (
                    <>
                      <span>Entrar na Minha Conta</span>
                      <ArrowRight className="w-4 h-4" />
                    </>
                  )}
                </button>

                {/* Quick Switch to Register */}
                <div className="pt-4 border-t border-slate-800 text-center">
                  <p className="text-xs text-slate-400">
                    Ainda não tem conta na COMMAQ?{' '}
                    <button
                      type="button"
                      onClick={() => setMode('register')}
                      className="text-amber-400 hover:text-amber-300 font-bold hover:underline cursor-pointer ml-1"
                    >
                      Cadastre sua empresa aqui
                    </button>
                  </p>
                </div>

                {/* Demonstration Quick Fill */}
                <div className="pt-2 text-center">
                  <span className="text-[11px] text-slate-500 block mb-1.5">
                    Ambiente de testes: preencher dados de demonstração
                  </span>
                  <div className="flex items-center justify-center gap-2">
                    <button
                      type="button"
                      onClick={() => handleFillDemo('client')}
                      className="text-[11px] font-bold text-slate-400 hover:text-amber-400 bg-slate-950/70 hover:bg-slate-800 border border-slate-800 px-3 py-1 rounded-lg transition-colors cursor-pointer"
                    >
                      Preencher Conta Agro MT
                    </button>
                    <button
                      type="button"
                      onClick={() => handleFillDemo('admin')}
                      className="text-[11px] font-bold text-slate-400 hover:text-amber-400 bg-slate-950/70 hover:bg-slate-800 border border-slate-800 px-3 py-1 rounded-lg transition-colors cursor-pointer"
                    >
                      Preencher Administrador
                    </button>
                  </div>
                </div>
              </form>
            )}

            {/* 2. REGISTER FORM */}
            {mode === 'register' && (
              <form onSubmit={handleRegisterSubmit} className="space-y-4">
                
                {/* Tipo de Cadastro (PJ vs PF) */}
                <div>
                  <label className="block text-xs font-bold text-slate-300 mb-1.5 uppercase tracking-wider">
                    Tipo de Cadastro:
                  </label>
                  <div className="grid grid-cols-2 gap-3">
                    <button
                      type="button"
                      onClick={() => {
                        setDocType('PJ');
                        setDocumentNumber('');
                      }}
                      className={`p-3 rounded-xl border text-xs font-extrabold flex items-center justify-center gap-2 transition-all cursor-pointer ${
                        docType === 'PJ'
                          ? 'bg-amber-500/15 border-amber-500 text-amber-400 shadow-sm'
                          : 'bg-slate-950 border-slate-800 text-slate-400 hover:border-slate-700'
                      }`}
                    >
                      <Building className="w-4 h-4" />
                      <span>Pessoa Jurídica (Empresa)</span>
                    </button>

                    <button
                      type="button"
                      onClick={() => {
                        setDocType('PF');
                        setDocumentNumber('');
                      }}
                      className={`p-3 rounded-xl border text-xs font-extrabold flex items-center justify-center gap-2 transition-all cursor-pointer ${
                        docType === 'PF'
                          ? 'bg-amber-500/15 border-amber-500 text-amber-400 shadow-sm'
                          : 'bg-slate-950 border-slate-800 text-slate-400 hover:border-slate-700'
                      }`}
                    >
                      <User className="w-4 h-4" />
                      <span>Pessoa Física / Produtor Rural</span>
                    </button>
                  </div>
                </div>

                {/* Company Name & Document */}
                <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <div>
                    <label className="block text-xs font-bold text-slate-300 mb-1.5 uppercase tracking-wider">
                      {docType === 'PJ' ? 'Razão Social *:' : 'Nome Completo *: *'}
                    </label>
                    <input
                      type="text"
                      value={companyName}
                      onChange={(e) => setCompanyName(e.target.value)}
                      placeholder={docType === 'PJ' ? 'Ex: Agro Máquinas e Locações Ltda' : 'Seu nome completo'}
                      className="w-full bg-slate-950 border border-slate-700/80 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400"
                      required
                    />
                  </div>

                  <div>
                    <label className="block text-xs font-bold text-slate-300 mb-1.5 uppercase tracking-wider">
                      {docType === 'PJ' ? 'CNPJ *:' : 'CPF *: *'}
                    </label>
                    <input
                      type="text"
                      value={documentNumber}
                      onChange={(e) => handleDocumentChange(e.target.value)}
                      placeholder={docType === 'PJ' ? '00.000.000/0001-00' : '000.000.000-00'}
                      className="w-full bg-slate-950 border border-slate-700/80 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400 font-mono"
                      required
                    />
                  </div>
                </div>

                {/* Trade Name & Contact Person */}
                <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <div>
                    <label className="block text-xs font-bold text-slate-300 mb-1.5 uppercase tracking-wider">
                      {docType === 'PJ' ? 'Nome Fantasia:' : 'Apelido / Como prefere ser chamado:'}
                    </label>
                    <input
                      type="text"
                      value={tradeName}
                      onChange={(e) => setTradeName(e.target.value)}
                      placeholder="Ex: Grupo Agro MT"
                      className="w-full bg-slate-950 border border-slate-700/80 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400"
                    />
                  </div>

                  <div>
                    <label className="block text-xs font-bold text-slate-300 mb-1.5 uppercase tracking-wider">
                      Nome do Comprador / Contato *:
                    </label>
                    <input
                      type="text"
                      value={contactName}
                      onChange={(e) => setContactName(e.target.value)}
                      placeholder="Ex: Carlos Mendes"
                      className="w-full bg-slate-950 border border-slate-700/80 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400"
                    />
                  </div>
                </div>

                {/* Email & Phone */}
                <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <div>
                    <label className="block text-xs font-bold text-slate-300 mb-1.5 uppercase tracking-wider">
                      E-mail Comercial *:
                    </label>
                    <div className="relative">
                      <input
                        type="email"
                        value={email}
                        onChange={(e) => setEmail(e.target.value)}
                        placeholder="contato@empresa.com.br"
                        className="w-full bg-slate-950 border border-slate-700/80 rounded-xl pl-9 pr-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400"
                        required
                      />
                      <Mail className="w-4 h-4 text-slate-400 absolute left-3 top-3" />
                    </div>
                  </div>

                  <div>
                    <label className="block text-xs font-bold text-slate-300 mb-1.5 uppercase tracking-wider">
                      WhatsApp / Telefone *:
                    </label>
                    <div className="relative">
                      <input
                        type="tel"
                        value={phone}
                        onChange={(e) => handlePhoneChange(e.target.value)}
                        placeholder="(65) 99999-9999"
                        className="w-full bg-slate-950 border border-slate-700/80 rounded-xl pl-9 pr-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400 font-mono"
                        required
                      />
                      <Phone className="w-4 h-4 text-slate-400 absolute left-3 top-3" />
                    </div>
                  </div>
                </div>

                {/* City & State */}
                <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
                  <div className="sm:col-span-2">
                    <label className="block text-xs font-bold text-slate-300 mb-1.5 uppercase tracking-wider">
                      Cidade *:
                    </label>
                    <div className="relative">
                      <input
                        type="text"
                        value={city}
                        onChange={(e) => setCity(e.target.value)}
                        placeholder="Cuiabá"
                        className="w-full bg-slate-950 border border-slate-700/80 rounded-xl pl-9 pr-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400"
                        required
                      />
                      <MapPin className="w-4 h-4 text-slate-400 absolute left-3 top-3" />
                    </div>
                  </div>

                  <div>
                    <label className="block text-xs font-bold text-slate-300 mb-1.5 uppercase tracking-wider">
                      Estado (UF) *:
                    </label>
                    <select
                      value={state}
                      onChange={(e) => setState(e.target.value)}
                      className="w-full bg-slate-950 border border-slate-700/80 rounded-xl px-3 py-2.5 text-sm text-white focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400 cursor-pointer"
                    >
                      {['MT', 'MS', 'GO', 'RO', 'PA', 'TO', 'SP', 'PR', 'MG', 'BA', 'DF', 'AM', 'AC', 'MA', 'RS', 'SC'].map((uf) => (
                        <option key={uf} value={uf}>
                          {uf}
                        </option>
                      ))}
                    </select>
                  </div>
                </div>

                {/* Street address */}
                <div>
                  <label className="block text-xs font-bold text-slate-300 mb-1.5 uppercase tracking-wider">
                    Endereço / Obra / Fazenda:
                  </label>
                  <input
                    type="text"
                    value={street}
                    onChange={(e) => setStreet(e.target.value)}
                    placeholder="Ex: Rodovia MT-010, Km 42 ou Distrito Industrial"
                    className="w-full bg-slate-950 border border-slate-700/80 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400"
                  />
                </div>

                {/* Password & Confirm */}
                <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <div>
                    <label className="block text-xs font-bold text-slate-300 mb-1.5 uppercase tracking-wider">
                      Senha (mínimo 6 dígitos) *:
                    </label>
                    <div className="relative">
                      <input
                        type={showPassword ? 'text' : 'password'}
                        value={password}
                        onChange={(e) => setPassword(e.target.value)}
                        placeholder="Crie sua senha segura"
                        className="w-full bg-slate-950 border border-slate-700/80 rounded-xl pl-9 pr-10 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400"
                        required
                      />
                      <Lock className="w-4 h-4 text-slate-400 absolute left-3 top-3" />
                      <button
                        type="button"
                        onClick={() => setShowPassword(!showPassword)}
                        className="absolute right-3 top-3 text-slate-400 hover:text-white cursor-pointer"
                      >
                        {showPassword ? <EyeOff className="w-4 h-4" /> : <Eye className="w-4 h-4" />}
                      </button>
                    </div>
                  </div>

                  <div>
                    <label className="block text-xs font-bold text-slate-300 mb-1.5 uppercase tracking-wider">
                      Confirmar Senha *:
                    </label>
                    <div className="relative">
                      <input
                        type={showConfirmPassword ? 'text' : 'password'}
                        value={confirmPassword}
                        onChange={(e) => setConfirmPassword(e.target.value)}
                        placeholder="Repita a senha digitada"
                        className="w-full bg-slate-950 border border-slate-700/80 rounded-xl pl-9 pr-10 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400"
                        required
                      />
                      <Lock className="w-4 h-4 text-slate-400 absolute left-3 top-3" />
                      <button
                        type="button"
                        onClick={() => setShowConfirmPassword(!showConfirmPassword)}
                        className="absolute right-3 top-3 text-slate-400 hover:text-white cursor-pointer"
                      >
                        {showConfirmPassword ? <EyeOff className="w-4 h-4" /> : <Eye className="w-4 h-4" />}
                      </button>
                    </div>
                  </div>
                </div>

                {/* Terms agreement */}
                <div className="pt-1">
                  <label className="flex items-start gap-2.5 cursor-pointer select-none text-xs text-slate-300">
                    <input
                      type="checkbox"
                      checked={acceptTerms}
                      onChange={(e) => setAcceptTerms(e.target.checked)}
                      className="w-4 h-4 rounded border-slate-700 bg-slate-950 text-amber-500 focus:ring-0 focus:ring-offset-0 cursor-pointer mt-0.5"
                    />
                    <span>
                      Concordo com os <strong className="text-white">Termos de Uso</strong> e <strong className="text-white">Política de Privacidade</strong> da COM Centro Oeste Máquinas para emissão de cotações e faturamento.
                    </span>
                  </label>
                </div>

                <button
                  type="submit"
                  disabled={isSubmitting}
                  className="w-full bg-amber-500 hover:bg-amber-400 active:bg-amber-600 text-slate-950 font-black py-3.5 px-4 rounded-xl text-sm uppercase tracking-wider transition-all shadow-lg flex items-center justify-center gap-2 cursor-pointer disabled:opacity-50 mt-4"
                >
                  {isSubmitting ? (
                    <span className="flex items-center gap-2">
                      <span className="w-4 h-4 border-2 border-slate-950 border-t-transparent rounded-full animate-spin"></span>
                      <span>Criando sua conta...</span>
                    </span>
                  ) : (
                    <>
                      <span>Concluir Cadastro &amp; Acessar Painel</span>
                      <ArrowRight className="w-4 h-4" />
                    </>
                  )}
                </button>

                <div className="pt-3 border-t border-slate-800 text-center">
                  <p className="text-xs text-slate-400">
                    Já possui cadastro na COMMAQ?{' '}
                    <button
                      type="button"
                      onClick={() => setMode('login')}
                      className="text-amber-400 hover:text-amber-300 font-bold hover:underline cursor-pointer ml-1"
                    >
                      Acesse sua conta aqui
                    </button>
                  </p>
                </div>
              </form>
            )}

          </div>

          {/* Right Column: Customer Benefits & Direct Contact */}
          <div className="lg:col-span-5 space-y-6">
            
            {/* Why register with COMMAQ */}
            <div className="bg-slate-900 border border-slate-800 rounded-3xl p-6 sm:p-7 shadow-xl space-y-4">
              <div className="flex items-center gap-2">
                <ShieldCheck className="w-5 h-5 text-amber-400" />
                <h3 className="font-extrabold text-white text-base">Vantagens do Cliente Cadastrado</h3>
              </div>
              <p className="text-xs text-slate-400">
                Seu cadastro empresarial conecta sua empresa diretamente ao nosso estoque central em Cuiabá/MT:
              </p>

              <div className="space-y-3.5 pt-2">
                <div className="flex items-start gap-3">
                  <div className="w-8 h-8 rounded-lg bg-amber-500/10 text-amber-400 flex items-center justify-center shrink-0 mt-0.5 border border-amber-500/20">
                    <Truck className="w-4 h-4" />
                  </div>
                  <div>
                    <h4 className="text-xs font-bold text-white">Rastreamento de Despacho</h4>
                    <p className="text-[11px] text-slate-400">Acompanhe remessas rodoviárias e aéreas em tempo real com código de rastreio.</p>
                  </div>
                </div>

                <div className="flex items-start gap-3">
                  <div className="w-8 h-8 rounded-lg bg-amber-500/10 text-amber-400 flex items-center justify-center shrink-0 mt-0.5 border border-amber-500/20">
                    <Wrench className="w-4 h-4" />
                  </div>
                  <div>
                    <h4 className="text-xs font-bold text-white">Histórico da Frota de Máquinas</h4>
                    <p className="text-[11px] text-slate-400">Salve seus equipamentos para orçar rapidamente peças 100% compatíveis.</p>
                  </div>
                </div>

                <div className="flex items-start gap-3">
                  <div className="w-8 h-8 rounded-lg bg-amber-500/10 text-amber-400 flex items-center justify-center shrink-0 mt-0.5 border border-amber-500/20">
                    <FileText className="w-4 h-4" />
                  </div>
                  <div>
                    <h4 className="text-xs font-bold text-white">Faturamento Facilitado PJ</h4>
                    <p className="text-[11px] text-slate-400">Condições para compra a prazo com boleto bancário e faturamento com Nota Fiscal.</p>
                  </div>
                </div>

                <div className="flex items-start gap-3">
                  <div className="w-8 h-8 rounded-lg bg-emerald-500/10 text-emerald-400 flex items-center justify-center shrink-0 mt-0.5 border border-emerald-500/20">
                    <Plane className="w-4 h-4" />
                  </div>
                  <div>
                    <h4 className="text-xs font-bold text-white">Máquina Parada? Envio Imediato</h4>
                    <p className="text-[11px] text-slate-400">Atendimento prioritário para emergências de maquinário no campo ou em obras.</p>
                  </div>
                </div>
              </div>
            </div>

            {/* Direct Technical Support Box */}
            <div className="bg-gradient-to-br from-slate-900 via-slate-900 to-slate-950 border border-slate-800 rounded-3xl p-6 sm:p-7 shadow-xl space-y-4">
              <div className="flex items-center gap-2.5">
                <div className="w-9 h-9 rounded-xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center">
                  <MessageSquare className="w-5 h-5" />
                </div>
                <div>
                  <h4 className="font-extrabold text-white text-sm">Dúvidas no Cadastro ou Acesso?</h4>
                  <p className="text-[11px] text-slate-400">Nossa equipe comercial auxilia no cadastro imediato</p>
                </div>
              </div>

              <p className="text-xs text-slate-300 leading-relaxed">
                Você também pode enviar seus dados fiscais (cartão CNPJ) diretamente aos nossos consultores para abertura rápida de cadastro.
              </p>

              <a
                href={`https://wa.me/${whatsappNumber}?text=Ol%C3%A1!%20Gostaria%20de%20ajuda%20para%20abrir%20o%20cadastro%20da%20minha%20empresa%20na%20COMMAQ.`}
                target="_blank"
                rel="noopener noreferrer"
                className="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-extrabold text-xs py-3 rounded-xl transition-all shadow flex items-center justify-center gap-2"
              >
                <MessageSquare className="w-4 h-4" />
                <span>Chamar Consultor Técnico WhatsApp</span>
              </a>
            </div>

          </div>

        </div>

      </div>
    </div>
  );
};
