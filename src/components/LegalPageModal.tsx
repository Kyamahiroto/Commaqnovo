import React, { useState, useEffect } from 'react';
import { 
  ShieldCheck, 
  RefreshCw, 
  FileText, 
  Lock, 
  CheckCircle, 
  AlertTriangle, 
  ArrowLeft, 
  Printer, 
  ExternalLink,
  ChevronRight,
  Phone,
  MessageSquare
} from 'lucide-react';
import { Logo } from './Logo';

export type LegalDocType = 'politica-troca' | 'termos-uso';

interface LegalPageModalProps {
  isOpen: boolean;
  onClose: () => void;
  initialDoc?: LegalDocType;
  onNavigateHome?: () => void;
  onOpenChassisModal?: () => void;
}

export const LegalPageModal: React.FC<LegalPageModalProps> = ({
  isOpen,
  onClose,
  initialDoc = 'politica-troca',
  onNavigateHome,
  onOpenChassisModal
}) => {
  const [activeDoc, setActiveDoc] = useState<LegalDocType>(initialDoc);

  useEffect(() => {
    if (initialDoc) {
      setActiveDoc(initialDoc);
    }
  }, [initialDoc]);

  useEffect(() => {
    if (isOpen) {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }
  }, [isOpen, activeDoc]);

  if (!isOpen) return null;

  return (
    <div className="fixed inset-0 z-50 overflow-y-auto bg-slate-900/80 backdrop-blur-sm flex flex-col justify-start">
      {/* Top sticky navigation bar */}
      <header className="sticky top-0 z-20 bg-slate-950 text-white border-b border-slate-800 shadow-lg">
        <div className="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
          <div className="flex items-center gap-4">
            <button
              onClick={onClose}
              className="inline-flex items-center gap-2 text-slate-300 hover:text-amber-400 font-semibold text-xs sm:text-sm transition-colors py-2 px-3 rounded-lg hover:bg-slate-900"
            >
              <ArrowLeft className="w-4 h-4" />
              <span>Voltar à Loja</span>
            </button>
            <div className="h-5 w-px bg-slate-800 hidden sm:block" />
            <div 
              onClick={() => {
                onClose();
                if (onNavigateHome) onNavigateHome();
              }}
              className="cursor-pointer hidden sm:block"
            >
              <Logo className="h-9 w-auto" />
            </div>
          </div>

          {/* Quick tab switcher */}
          <div className="flex items-center bg-slate-900 p-1 rounded-xl border border-slate-800 text-xs">
            <button
              onClick={() => setActiveDoc('politica-troca')}
              className={`px-3 py-1.5 rounded-lg font-bold transition-all flex items-center gap-1.5 ${
                activeDoc === 'politica-troca'
                  ? 'bg-amber-500 text-slate-950 shadow-sm'
                  : 'text-slate-300 hover:text-white'
              }`}
            >
              <RefreshCw className="w-3.5 h-3.5" />
              <span className="hidden sm:inline">Política de</span> Troca
            </button>

            <button
              onClick={() => setActiveDoc('termos-uso')}
              className={`px-3 py-1.5 rounded-lg font-bold transition-all flex items-center gap-1.5 ${
                activeDoc === 'termos-uso'
                  ? 'bg-amber-500 text-slate-950 shadow-sm'
                  : 'text-slate-300 hover:text-white'
              }`}
            >
              <ShieldCheck className="w-3.5 h-3.5" />
              <span className="hidden sm:inline">Termos de</span> Uso e Segurança
            </button>
          </div>

          <div className="flex items-center gap-2">
            <button
              onClick={() => window.print()}
              title="Imprimir documento"
              className="p-2 text-slate-400 hover:text-white rounded-lg hover:bg-slate-900 transition-colors hidden md:flex items-center gap-1.5 text-xs"
            >
              <Printer className="w-4 h-4" />
              <span>Imprimir</span>
            </button>
            <button
              onClick={onClose}
              className="w-8 h-8 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white flex items-center justify-center transition-colors text-sm font-bold"
            >
              ✕
            </button>
          </div>
        </div>
      </header>

      {/* Main Document Content Container */}
      <main className="flex-1 max-w-4xl w-full mx-auto p-4 sm:p-8 my-6">
        
        {/* Breadcrumb */}
        <nav className="flex items-center gap-2 text-xs text-slate-400 mb-6 bg-slate-950/60 p-3 rounded-xl border border-slate-800">
          <button 
            onClick={() => {
              onClose();
              if (onNavigateHome) onNavigateHome();
            }}
            className="hover:text-amber-400 transition-colors"
          >
            Início
          </button>
          <ChevronRight className="w-3 h-3 text-slate-600" />
          <span className="text-slate-400">Institucional & Jurídico</span>
          <ChevronRight className="w-3 h-3 text-slate-600" />
          <span className="text-amber-400 font-semibold">
            {activeDoc === 'politica-troca' ? 'Política de Troca' : 'Termo de Uso e Segurança'}
          </span>
        </nav>

        {/* Paper Container */}
        <div className="bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden text-slate-800">
          
          {/* Header Banner of the Document */}
          <div className="bg-gradient-to-r from-slate-900 to-slate-950 text-white p-6 sm:p-8 border-b border-slate-800">
            <div className="flex flex-wrap items-center justify-between gap-4">
              <div>
                <span className="text-amber-400 text-xs font-black tracking-wider uppercase flex items-center gap-1.5">
                  {activeDoc === 'politica-troca' ? (
                    <>
                      <RefreshCw className="w-4 h-4 text-amber-400" />
                      <span>Transparência & Defesa do Consumidor</span>
                    </>
                  ) : (
                    <>
                      <Lock className="w-4 h-4 text-amber-400" />
                      <span>Termos Legais e Proteção de Dados</span>
                    </>
                  )}
                </span>
                <h1 className="text-2xl sm:text-3xl font-extrabold text-white mt-1">
                  {activeDoc === 'politica-troca' ? 'Política de Trocas e Devoluções' : 'Termos de Uso e Segurança'}
                </h1>
                <p className="text-xs sm:text-sm text-slate-400 mt-1">
                  Centro Oeste Comércio · COMMAQ - Máquinas e Peças
                </p>
              </div>

              <div className="hidden sm:flex flex-col items-end text-xs text-slate-400">
                <span className="bg-slate-800 px-3 py-1 rounded-full text-slate-300 font-mono text-[11px]">
                  Versão Oficial Vigente
                </span>
                <span className="mt-1 text-[11px]">Atualizado: {new Date().toLocaleDateString('pt-BR')}</span>
              </div>
            </div>
          </div>

          {/* Document Body */}
          <div className="p-6 sm:p-10 space-y-8 text-sm sm:text-base leading-relaxed text-slate-700">
            
            {activeDoc === 'politica-troca' ? (
              /* POLÍTICA DE TROCAS E DEVOLUÇÕES CONTENT */
              <div className="space-y-6">
                <div className="border-b border-slate-200 pb-4">
                  <span className="text-xs font-black uppercase tracking-wider text-amber-600 block">
                    CENTRO OESTE COMÉRCIO
                  </span>
                  <h2 className="text-xl sm:text-2xl font-black text-slate-950 mt-1">
                    POLÍTICA DE TROCAS E DEVOLUÇÕES
                  </h2>
                </div>

                <div className="p-4 sm:p-5 bg-amber-50 border border-amber-200 rounded-xl text-amber-950 text-sm">
                  <p className="font-medium leading-relaxed text-amber-950">
                    A Centro Oeste Comércio preza pela qualidade de seus produtos e pela satisfação de seus clientes. Para garantir transparência e segurança nas relações comerciais, estabelecemos as seguintes condições para trocas e devoluções de mercadorias.
                  </p>
                </div>

                {/* 1. PRAZO PARA SOLICITAÇÃO */}
                <section className="space-y-3">
                  <h3 className="text-base sm:text-lg font-extrabold text-slate-900">
                    1. PRAZO PARA SOLICITAÇÃO
                  </h3>
                  <p className="text-sm text-slate-700 leading-relaxed">
                    A solicitação de devolução deverá ser realizada em até <strong>7 (sete) dias corridos</strong>, contados a partir da data de recebimento da mercadoria, nos casos em que se aplique o direito legal de arrependimento.
                  </p>
                  <p className="text-sm text-slate-700 leading-relaxed">
                    Em caso de produto com defeito, a solicitação deverá ser comunicada preferencialmente em até <strong>30 (trinta) dias corridos</strong> após o recebimento, sem prejuízo dos prazos de garantia previstos na legislação vigente.
                  </p>
                </section>

                {/* 2. CONDIÇÕES PARA DEVOLUÇÃO */}
                <section className="space-y-3 pt-4 border-t border-slate-100">
                  <h3 className="text-base sm:text-lg font-extrabold text-slate-900">
                    2. CONDIÇÕES PARA DEVOLUÇÃO
                  </h3>
                  <p className="text-sm text-slate-700">
                    Para análise da solicitação, a mercadoria deverá, sempre que aplicável:
                  </p>
                  <ul className="list-disc pl-6 space-y-2 text-sm text-slate-800">
                    <li>Estar acompanhada da nota fiscal de compra;</li>
                    <li>Conter todos os acessórios e componentes originalmente fornecidos;</li>
                    <li>Estar devidamente embalada para transporte;</li>
                    <li>Não apresentar sinais de mau uso, instalação inadequada ou alterações realizadas pelo cliente.</li>
                  </ul>
                  <p className="text-sm text-slate-700 leading-relaxed">
                    As solicitações estarão sujeitas à análise e autorização prévia da Centro Oeste Comércio, respeitados os direitos assegurados pela legislação.
                  </p>
                </section>

                {/* 3. PRODUTOS COM DEFEITO */}
                <section className="space-y-3 pt-4 border-t border-slate-100">
                  <h3 className="text-base sm:text-lg font-extrabold text-slate-900">
                    3. PRODUTOS COM DEFEITO
                  </h3>
                  <p className="text-sm text-slate-700 leading-relaxed">
                    Em caso de defeito, a mercadoria poderá ser submetida à avaliação técnica para identificação do problema e verificação das condições de garantia.
                  </p>
                  <p className="text-sm text-slate-700 leading-relaxed">
                    Confirmado o defeito coberto pela garantia, serão adotadas as providências cabíveis, conforme o Código de Defesa do Consumidor e demais normas aplicáveis.
                  </p>
                </section>

                {/* 4. PROCEDIMENTO PARA SOLICITAÇÃO */}
                <section className="space-y-3 pt-4 border-t border-slate-100">
                  <h3 className="text-base sm:text-lg font-extrabold text-slate-900">
                    4. PROCEDIMENTO PARA SOLICITAÇÃO
                  </h3>
                  <p className="text-sm text-slate-700">
                    O cliente deverá entrar em contato com a Centro Oeste Comércio, informando:
                  </p>
                  <ul className="list-disc pl-6 space-y-2 text-sm text-slate-800">
                    <li>Número da nota fiscal;</li>
                    <li>Descrição do produto;</li>
                    <li>Motivo da solicitação;</li>
                    <li>Fotos ou vídeos, quando necessários para análise.</li>
                  </ul>
                  <p className="text-sm text-slate-700 leading-relaxed">
                    Após o recebimento das informações, a equipe responsável orientará o cliente sobre os procedimentos para continuidade do atendimento.
                  </p>
                  <div className="p-3.5 bg-rose-50 border border-rose-200 rounded-xl text-rose-900 text-sm font-semibold">
                    Não serão aceitas devoluções enviadas sem comunicação e orientação prévias, ressalvados os direitos previstos em lei.
                  </div>
                </section>

                {/* 5. DISPOSIÇÕES GERAIS */}
                <section className="space-y-3 pt-4 border-t border-slate-100">
                  <h3 className="text-base sm:text-lg font-extrabold text-slate-900">
                    5. DISPOSIÇÕES GERAIS
                  </h3>
                  <p className="text-sm text-slate-700 leading-relaxed">
                    A Centro Oeste Comércio reserva-se o direito de analisar as condições dos produtos devolvidos, respeitando integralmente a legislação aplicável.
                  </p>
                  <p className="text-sm text-slate-700 leading-relaxed">
                    As condições desta política não afastam os direitos e garantias legalmente assegurados aos consumidores.
                  </p>
                </section>

                <div className="p-4 sm:p-5 bg-slate-100 border border-slate-200 rounded-xl text-slate-800 text-sm">
                  <strong className="block text-slate-950">CENTRO OESTE COMÉRCIO</strong>
                  <span>Compromisso com qualidade, transparência e respeito aos nossos clientes.</span>
                </div>

                {/* Canal direto */}
                <div className="p-5 rounded-xl bg-slate-900 text-white space-y-3">
                  <h4 className="font-bold text-sm text-amber-400 flex items-center gap-2">
                    <CheckCircle className="w-4 h-4 text-emerald-400" />
                    <span>Atendimento para Solicitações de Troca ou Garantia</span>
                  </h4>
                  <p className="text-xs text-slate-300 leading-relaxed">
                    Entre em contato pelo telefone <strong>(65) 3626-1010</strong>, e-mail <strong>vendas@commaquinas.com.br</strong> ou WhatsApp comercial informando os dados da Nota Fiscal.
                  </p>
                  <div className="pt-1 flex flex-wrap gap-3">
                    <a
                      href="https://wa.me/556536261010?text=Ol%C3%A1!%20Gostaria%20de%20informa%C3%A7%C3%B5es%20sobre%20troca%20ou%20devolu%C3%A7%C3%A3o%20de%20pe%C3%A7as."
                      target="_blank"
                      rel="noopener noreferrer"
                      className="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-500 text-white font-bold px-4 py-2 rounded-lg text-xs transition-colors"
                    >
                      <MessageSquare className="w-3.5 h-3.5" />
                      <span>Solicitar Atendimento no WhatsApp</span>
                    </a>
                  </div>
                </div>
              </div>
            ) : (
              /* TERMOS DE USO E SEGURANÇA CONTENT */
              <div className="space-y-8">
                {/* 1. TERMOS DE USO */}
                <section className="space-y-6">
                  <div className="border-b border-slate-200 pb-3">
                    <h2 className="text-xl sm:text-2xl font-black text-slate-950 flex items-center gap-2">
                      <span className="w-8 h-8 rounded-lg bg-amber-500 text-slate-950 flex items-center justify-center text-sm font-extrabold">
                        1
                      </span>
                      <span>TERMOS DE USO — CENTRO OESTE COMÉRCIO / COMMAQ</span>
                    </h2>
                  </div>

                  {/* 1.1 Copyright */}
                  <div className="space-y-2">
                    <h3 className="font-extrabold text-base text-slate-900 flex items-center gap-2">
                      <span className="text-amber-600 font-mono text-sm">1.1.</span> Propriedade Intelectual e Copyright
                    </h3>
                    <p className="text-slate-700 text-sm leading-relaxed">
                      O conteúdo integral deste site, incluindo textos, catálogos técnicos, imagens, marcas e demais informações, é de propriedade da <strong>Centro Oeste Comércio de Máquinas de Movimentação (COMMAQ)</strong> ou de seus respectivos fabricantes licenciados. Nenhum conteúdo pode ser modificado, reproduzido, publicado ou redistribuído comercialmente sem autorização prévia por escrito.
                    </p>
                  </div>

                  {/* 1.2 Correções */}
                  <div className="space-y-2">
                    <h3 className="font-extrabold text-base text-slate-900 flex items-center gap-2">
                      <span className="text-amber-600 font-mono text-sm">1.2.</span> Atualizações e Correções
                    </h3>
                    <p className="text-slate-700 text-sm leading-relaxed">
                      As especificações técnicas, referências de Part Numbers e disponibilidade em estoque podem sofrer alterações e atualizações sem aviso prévio. Respeitando os direitos do consumidor, a Centro Oeste Comércio reserva-se o direito de corrigir eventuais erros tipográficos ou informações de catálogo a qualquer momento.
                    </p>
                  </div>

                  {/* 1.3 Produtos */}
                  <div className="space-y-3">
                    <h3 className="font-extrabold text-base text-slate-900 flex items-center gap-2">
                      <span className="text-amber-600 font-mono text-sm">1.3.</span> Produtos, Cotações e Disponibilidade
                    </h3>
                    <p className="text-slate-700 text-sm leading-relaxed">
                      A disponibilização de itens no catálogo digital está sujeita à confirmação de estoque físico e compatibilidade técnica por chassi, plaqueta ou Part Number junto à nossa equipe comercial.
                    </p>
                    <p className="text-slate-700 text-sm leading-relaxed">
                      As imagens dos produtos têm caráter ilustrativo para referência técnica. Os valores e condições de faturamento (à vista, PIX, boleto faturado ou transferência bancária) são válidos exclusivamente em território nacional.
                    </p>
                  </div>

                  {/* 1.4 Parceiros */}
                  <div className="space-y-2">
                    <h3 className="font-extrabold text-base text-slate-900 flex items-center gap-2">
                      <span className="text-amber-600 font-mono text-sm">1.4.</span> Fabricantes e Marcas Parceiras
                    </h3>
                    <p className="text-slate-700 text-sm leading-relaxed">
                      A citação de marcas e montadoras no site tem caráter informativo para auxiliar a identificação de compatibilidade de peças e serviços especializados para equipamentos nacionais e importados.
                    </p>
                  </div>

                  {/* 1.5 Responsabilidade */}
                  <div className="space-y-2">
                    <h3 className="font-extrabold text-base text-slate-900 flex items-center gap-2">
                      <span className="text-amber-600 font-mono text-sm">1.5.</span> Navegação e Segurança de Conexão
                    </h3>
                    <p className="text-slate-700 text-sm leading-relaxed">
                      A Centro Oeste Comércio adota boas práticas de segurança digital para oferecer uma navegação estável e protegida, não se responsabilizando por indisponibilidades decorrentes de fatores externos de conexão ou mau uso do dispositivo pelo usuário.
                    </p>
                  </div>
                </section>

                {/* 2. SEGURANÇA E LGPD */}
                <section className="space-y-6 pt-6 border-t border-slate-200">
                  <div className="border-b border-slate-200 pb-3">
                    <h2 className="text-xl sm:text-2xl font-black text-slate-950 flex items-center gap-2">
                      <span className="w-8 h-8 rounded-lg bg-emerald-600 text-white flex items-center justify-center text-sm font-extrabold">
                        2
                      </span>
                      <span>SEGURANÇA E PROTEÇÃO DE DADOS (LGPD)</span>
                    </h2>
                  </div>

                  <div className="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-950 text-sm font-medium">
                    A Centro Oeste Comércio (COMMAQ) tem compromisso rigoroso com a segurança, privacidade e confidencialidade dos dados informados por clientes, empresas e parceiros em nosso portal.
                  </div>

                  {/* 2.1 Criptografia */}
                  <div className="space-y-2">
                    <h3 className="font-extrabold text-base text-slate-900 flex items-center gap-2">
                      <span className="text-emerald-700 font-mono text-sm">2.1.</span> Criptografia de Tráfego (SSL/HTTPS)
                    </h3>
                    <p className="text-slate-700 text-sm leading-relaxed">
                      Todas as informações enviadas através dos formulários de contato, cadastro e solicitação de cotações são transmitidas em ambiente criptografado com certificado digital SSL.
                    </p>
                  </div>

                  {/* 2.2 Uso de Dados Cadastrais */}
                  <div className="space-y-2">
                    <h3 className="font-extrabold text-base text-slate-900 flex items-center gap-2">
                      <span className="text-emerald-700 font-mono text-sm">2.2.</span> Tratamento de Dados e Privacidade (Lei nº 13.709/2018 - LGPD)
                    </h3>
                    <p className="text-slate-700 text-sm leading-relaxed">
                      Em conformidade com a Lei Geral de Proteção de Dados (LGPD), os dados pessoais e empresariais coletados (nome, CNPJ/CPF, telefone, e-mail e histórico de cotações) são utilizados exclusivamente para atendimento comercial, emissão de orçamentos, faturamento, logística de entrega e suporte técnico. Os dados não são comercializados nem cedidos a terceiros estranhos à operação, podendo o titular solicitar atualização ou exclusão a qualquer tempo pelo e-mail <strong>vendas@commaquinas.com.br</strong>.
                    </p>
                  </div>

                  {/* 2.3 Cookies */}
                  <div className="space-y-2">
                    <h3 className="font-extrabold text-base text-slate-900 flex items-center gap-2">
                      <span className="text-emerald-700 font-mono text-sm">2.3.</span> Uso de Cookies e Preferências
                    </h3>
                    <p className="text-slate-700 text-sm leading-relaxed">
                      Utilizamos cookies essenciais e armazenamento local para manter os itens da sua lista de cotações, lembrar o seu consentimento de privacidade e aprimorar o desempenho das buscas no catálogo de peças.
                    </p>
                  </div>
                </section>
              </div>
            )}

          </div>

          {/* Footer of the Document Modal */}
          <div className="bg-slate-50 border-t border-slate-200 p-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-600">
            <div>
              <p className="font-bold text-slate-800">COMMAQ - Centro-Oeste Máquinas</p>
              <p>Rua S, N° 269 ,Complemento Quadra 14, lotes 50 • Cuiabá - Mato Grosso • (65) 3626-1010</p>
            </div>

            <div className="flex items-center gap-3">
              <button
                onClick={() => setActiveDoc(activeDoc === 'politica-troca' ? 'termos-uso' : 'politica-troca')}
                className="text-amber-700 hover:text-amber-800 font-bold underline cursor-pointer"
              >
                {activeDoc === 'politica-troca' ? 'Ver Termos de Uso e Segurança →' : 'Ver Política de Troca →'}
              </button>
              <button
                onClick={onClose}
                className="bg-slate-900 hover:bg-slate-800 text-white font-bold px-4 py-2 rounded-lg transition-colors cursor-pointer"
              >
                Concluir Leitura e Fechar
              </button>
            </div>
          </div>

        </div>

      </main>
    </div>
  );
};
