import React from 'react';
import { 
  Wrench, 
  Truck, 
  Layers, 
  CheckCircle2, 
  MessageSquare, 
  PhoneCall, 
  ArrowRight,
  ShieldCheck,
  Settings,
  Clock
} from 'lucide-react';
import { SiteManagerServicesContent } from '../types';

interface ServicesSectionProps {
  servicesContent?: SiteManagerServicesContent;
  whatsappNumber?: string;
  onNavigateCatalog?: () => void;
}

export const ServicesSection: React.FC<ServicesSectionProps> = ({
  servicesContent,
  whatsappNumber = '556536261010',
  onNavigateCatalog
}) => {
  const cleanPhone = whatsappNumber.replace(/\D/g, '') || '556536261010';

  const tag = servicesContent?.sectionTag || 'NOSSOS SERVIÇOS';
  const title = servicesContent?.sectionTitle || 'Locação, Peças & Manutenção Especializada';
  const subtitle = servicesContent?.sectionSubtitle || 'Trabalhamos com Locação e venda de empilhadeiras, peças e manutenção em empilhadeiras e pá carregadeiras importadas.';
  
  const s1Tag = servicesContent?.service1Tag || 'Movimentação & Logística';
  const s1Title = servicesContent?.service1Title || 'Locação e venda de Empilhadeiras';
  const s1Desc = servicesContent?.service1Desc || 'Locação flexível (mensal e contratos customizados) e venda de empilhadeiras novas e revisadas (Diesel e GLP) com torre triplex. Frotas de pronta-entrega para armazéns, logística, agroindústria e centros de distribuição.';

  const s2Tag = servicesContent?.service2Tag || 'Assistência Técnica & Oficina';
  const s2Title = servicesContent?.service2Title || 'Peças e manutenção em empilhadeiras e pá carregadeiras importadas';
  const s2Desc = servicesContent?.service2Desc || 'Equipe técnica e mecânica especializada em máquinas importadas (XCMG, XGMA, SEM, SDLG, Hangcha, Huahe, Degong, Maximal, Toyota, U.N.). Manutenção preventiva e corretiva, diagnóstico ágil e socorro emergencial.';

  const s3Tag = servicesContent?.service3Tag || 'Linha Amarela & Força Pesada';
  const s3Title = servicesContent?.service3Title || 'PEÇAS E MANUTENÇÃO Pá Carregadeiras';
  const s3Desc = servicesContent?.service3Desc || 'Estoque imediato de peças de reposição e suporte técnico para pás carregadeiras importadas. Material rodante, caçambas, pinos, buchas, comandos hidráulicos, bombas e kits completos de motor.';

  return (
    <section id="servicos" className="py-16 sm:py-20 bg-slate-100 border-b border-slate-200 relative overflow-hidden">
      {/* Subtle geometric background accents */}
      <div className="absolute top-0 right-0 w-96 h-96 bg-amber-500/5 rounded-full blur-3xl pointer-events-none" />
      <div className="absolute bottom-0 left-0 w-96 h-96 bg-slate-900/5 rounded-full blur-3xl pointer-events-none" />

      <div className="max-w-7xl mx-auto px-4 sm:px-6 relative z-10">
        
        {/* Section Header */}
        <div className="text-center max-w-3xl mx-auto mb-12 sm:mb-16">
          <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/15 border border-amber-500/40 text-amber-700 text-xs font-black uppercase tracking-wider mb-3">
            <span className="w-2 h-2 rounded-full bg-amber-500 animate-pulse" />
            <span>{tag}</span>
          </div>
          
          <h2 className="text-2xl sm:text-3xl md:text-4xl font-extrabold text-slate-950 tracking-tight leading-tight">
            {title}
          </h2>

          <p className="mt-3 text-base sm:text-lg text-slate-700 font-medium leading-relaxed">
            {subtitle}
          </p>
        </div>

        {/* 3 Core Services Cards */}
        <div className="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8 mb-12">
          
          {/* Card 1: Locação e venda de Empilhadeiras */}
          <div className="bg-white rounded-2xl border border-slate-200 hover:border-amber-400 p-6 sm:p-7 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between group">
            <div>
              <div className="flex items-center justify-between mb-5">
                <span className="text-[11px] font-black uppercase tracking-wider text-amber-600 bg-amber-50 px-2.5 py-1 rounded-md border border-amber-200">
                  {s1Tag}
                </span>
                <div className="w-12 h-12 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center group-hover:bg-amber-500 group-hover:text-slate-950 transition-colors">
                  <Truck className="w-6 h-6" />
                </div>
              </div>

              <h3 className="text-xl font-extrabold text-slate-900 group-hover:text-amber-600 transition-colors mb-3 leading-snug">
                {s1Title}
              </h3>

              <p className="text-sm text-slate-600 leading-relaxed mb-6">
                {s1Desc}
              </p>

              <div className="space-y-2.5 pt-4 border-t border-slate-100 text-xs text-slate-700">
                <div className="flex items-start gap-2">
                  <CheckCircle2 className="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" />
                  <span>Locação mensal para indústrias, armazéns e logística</span>
                </div>
                <div className="flex items-start gap-2">
                  <CheckCircle2 className="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" />
                  <span>Empilhadeiras revisadas (Diesel e GLP) com torre triplex</span>
                </div>
                <div className="flex items-start gap-2">
                  <CheckCircle2 className="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" />
                  <span>Manutenção preventiva inclusa durante o contrato</span>
                </div>
              </div>
            </div>

            <div className="pt-6 mt-6 border-t border-slate-100">
              <a
                href={`https://wa.me/${cleanPhone}?text=${encodeURIComponent('Olá COMMAQ! Gostaria de informações e cotação sobre Locação e Venda de Empilhadeiras.')}`}
                target="_blank"
                rel="noopener noreferrer"
                className="w-full inline-flex items-center justify-center gap-2 bg-slate-900 hover:bg-amber-500 text-white hover:text-slate-950 font-bold text-xs uppercase tracking-wider py-3 rounded-xl transition-all shadow-sm"
              >
                <MessageSquare className="w-4 h-4" />
                <span>Cotar Locação ou Compra</span>
              </a>
            </div>
          </div>

          {/* Card 2: Peças e manutenção em empilhadeiras e pá carregadeiras importadas */}
          <div className="bg-white rounded-2xl border-2 border-amber-400 p-6 sm:p-7 shadow-md hover:shadow-xl transition-all duration-300 flex flex-col justify-between group relative">
            <div className="absolute -top-3 left-6 bg-amber-500 text-slate-950 text-[10px] font-black uppercase tracking-wider px-2.5 py-0.5 rounded shadow">
              Especialistas em Importadas
            </div>

            <div>
              <div className="flex items-center justify-between mb-5 mt-1">
                <span className="text-[11px] font-black uppercase tracking-wider text-amber-700 bg-amber-50 px-2.5 py-1 rounded-md border border-amber-200">
                  {s2Tag}
                </span>
                <div className="w-12 h-12 rounded-xl bg-amber-500 text-slate-950 flex items-center justify-center shadow-sm">
                  <Wrench className="w-6 h-6" />
                </div>
              </div>

              <h3 className="text-xl font-extrabold text-slate-900 group-hover:text-amber-600 transition-colors mb-3 leading-snug">
                {s2Title}
              </h3>

              <p className="text-sm text-slate-600 leading-relaxed mb-6">
                {s2Desc}
              </p>

              <div className="space-y-2.5 pt-4 border-t border-slate-100 text-xs text-slate-700">
                <div className="flex items-start gap-2">
                  <CheckCircle2 className="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" />
                  <span>XCMG, XGMA, SEM, SDLG, Hangcha, Huahe, Degong, Maximal, Toyota</span>
                </div>
                <div className="flex items-start gap-2">
                  <CheckCircle2 className="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" />
                  <span>Revisão preventiva, corretiva e diagnóstico eletrônico</span>
                </div>
                <div className="flex items-start gap-2">
                  <CheckCircle2 className="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" />
                  <span>Substituição ágil de peças com garantia de procedência</span>
                </div>
              </div>
            </div>

            <div className="pt-6 mt-6 border-t border-slate-100">
              <a
                href={`https://wa.me/${cleanPhone}?text=${encodeURIComponent('Olá COMMAQ! Preciso de peças e manutenção especializada para empilhadeiras ou pás carregadeiras importadas.')}`}
                target="_blank"
                rel="noopener noreferrer"
                className="w-full inline-flex items-center justify-center gap-2 bg-amber-500 hover:bg-amber-400 text-slate-950 font-black text-xs uppercase tracking-wider py-3 rounded-xl transition-all shadow-md"
              >
                <MessageSquare className="w-4 h-4" />
                <span>Agendar Manutenção Técnica</span>
              </a>
            </div>
          </div>

          {/* Card 3: PEÇAS E MANUTENÇÃO Pá Carregadeiras */}
          <div className="bg-white rounded-2xl border border-slate-200 hover:border-amber-400 p-6 sm:p-7 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between group">
            <div>
              <div className="flex items-center justify-between mb-5">
                <span className="text-[11px] font-black uppercase tracking-wider text-amber-600 bg-amber-50 px-2.5 py-1 rounded-md border border-amber-200">
                  {s3Tag}
                </span>
                <div className="w-12 h-12 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center group-hover:bg-amber-500 group-hover:text-slate-950 transition-colors">
                  <Layers className="w-6 h-6" />
                </div>
              </div>

              <h3 className="text-xl font-extrabold text-slate-900 group-hover:text-amber-600 transition-colors mb-3 leading-snug">
                {s3Title}
              </h3>

              <p className="text-sm text-slate-600 leading-relaxed mb-6">
                {s3Desc}
              </p>

              <div className="space-y-2.5 pt-4 border-t border-slate-100 text-xs text-slate-700">
                <div className="flex items-start gap-2">
                  <CheckCircle2 className="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" />
                  <span>Caçambas, pinos, buchas, lâminas e dentes FPS</span>
                </div>
                <div className="flex items-start gap-2">
                  <CheckCircle2 className="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" />
                  <span>Bombas principais, comandos hidráulicos e conversores</span>
                </div>
                <div className="flex items-start gap-2">
                  <CheckCircle2 className="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" />
                  <span>Despacho aéreo e rodoviário expresso para todo o Brasil</span>
                </div>
              </div>
            </div>

            <div className="pt-6 mt-6 border-t border-slate-100 flex flex-col gap-2">
              <a
                href={`https://wa.me/${cleanPhone}?text=${encodeURIComponent('Olá COMMAQ! Gostaria de consultar peças e manutenção para pás carregadeiras.')}`}
                target="_blank"
                rel="noopener noreferrer"
                className="w-full inline-flex items-center justify-center gap-2 bg-slate-900 hover:bg-amber-500 text-white hover:text-slate-950 font-bold text-xs uppercase tracking-wider py-3 rounded-xl transition-all shadow-sm"
              >
                <MessageSquare className="w-4 h-4" />
                <span>Consultar Peças & Manutenção</span>
              </a>
            </div>
          </div>

        </div>

        {/* Industrial Highlight Callout Box */}
        <div className="bg-slate-950 border border-slate-800 rounded-2xl p-6 sm:p-8 text-white relative overflow-hidden shadow-xl">
          <div className="absolute right-0 top-0 w-80 h-full bg-amber-500/10 transform skew-x-12 pointer-events-none" />
          <div className="relative z-10 flex flex-col lg:flex-row items-center justify-between gap-6">
            <div className="max-w-2xl text-center lg:text-left">
              <span className="text-xs font-black text-amber-400 uppercase tracking-wider block mb-1">
                Atendimento Técnico Integrado
              </span>
              <h4 className="text-lg sm:text-xl md:text-2xl font-black text-white leading-snug">
                Trabalhamos com Locação e venda de empilhadeiras, peças e manutenção em empilhadeiras e pá carregadeiras importadas.
              </h4>
              <p className="text-xs sm:text-sm text-slate-400 mt-2">
                Conte com nossa sede própria em Cuiabá/MT, pátio estruturado e equipe especializada pronta para atender a sua operação em qualquer lugar do Brasil.
              </p>
            </div>

            <div className="flex flex-wrap items-center justify-center gap-3 shrink-0">
              <a
                href={`https://wa.me/${cleanPhone}?text=${encodeURIComponent('Olá COMMAQ! Gostaria de falar com um consultor técnico sobre serviços de locação e manutenção.')}`}
                target="_blank"
                rel="noopener noreferrer"
                className="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-500 text-white font-extrabold text-xs uppercase tracking-wider px-5 py-3 rounded-xl transition-all shadow-lg"
              >
                <PhoneCall className="w-4 h-4" />
                <span>Falar com Técnico (65) 3626-1010</span>
              </a>

              {onNavigateCatalog && (
                <button
                  type="button"
                  onClick={onNavigateCatalog}
                  className="inline-flex items-center gap-2 bg-slate-800 hover:bg-slate-700 text-amber-400 border border-slate-700 font-bold text-xs uppercase tracking-wider px-4 py-3 rounded-xl transition-colors cursor-pointer"
                >
                  <span>Ver Catálogo de Peças</span>
                  <ArrowRight className="w-4 h-4" />
                </button>
              )}
            </div>
          </div>
        </div>

      </div>
    </section>
  );
};
