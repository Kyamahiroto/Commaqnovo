import React, { useState } from 'react';
import {
  Search,
  ShieldCheck,
  Truck,
  Wrench,
  MessageSquare,
  CheckCircle2,
  ChevronRight,
  Layers,
  FileText
} from 'lucide-react';
import { DEFAULT_HERO_FINDER } from '../data/siteManagerContent';
import { Product, SiteManagerContent } from '../types';

interface HeroProps {
  onSearchByMachine: (
    machineType: string,
    brand: string,
    keyword: string,
    categorySlug?: string
  ) => void;
  onOpenChassisModal: () => void;
  onScrollToCatalog: () => void;
  onSelectProduct?: (product: Product) => void;
  siteContent?: SiteManagerContent;
}

export const Hero: React.FC<HeroProps> = ({
  onSearchByMachine,
  onOpenChassisModal,
  onScrollToCatalog,
  siteContent
}) => {
  const [selectedType, setSelectedType] = useState('');
  const [selectedBrand, setSelectedBrand] = useState('');
  const [keyword, setKeyword] = useState('');

  // Fallbacks para textos do Gerenciador do Site
  const heroContent = siteContent?.homeHero || {
    backgroundBannerUrl: '/assets/images/hero-banner-maquinas.jpg',
    topBadge: 'COMMAQ · MÁQUINAS CHINESAS & PEÇAS DE REPOSIÇÃO',
    toolBadge: 'Localizador de Peças Multimarcas',
    titleMain: 'Máquinas Chinesas &',
    titleHighlight: 'Peças de Reposição',
    description: 'A Centro Oeste Máquinas trabalha com peças e componentes para máquinas chinesas, com soluções para pá carregadeiras, empilhadeiras nacionais e importadas. Qualidade, disponibilidade e suporte para sua máquina não parar.',
    btnCatalogText: 'Navegar no Catálogo',
    btnWhatsappText: 'Cotar no WhatsApp (65) 3626-1010',
    btnPdfText: 'Baixar Catálogo PDF',
    proof1: 'Locação e Venda de Empilhadeiras',
    proof2: 'Peças e Manutenção em Empilhadeiras e Pá Carregadeiras Importadas',
    proof3: 'Pronta Entrega em Cuiabá & Despacho Brasil'
  };

  // Configuração editável do Localizador Hero (CPT 'localizador_hero')
  const heroFinder = siteContent?.heroFinder || DEFAULT_HERO_FINDER;

  // Tipos de Máquina em ordem alfabética
  const sortedMachineTypes = React.useMemo(() => {
    return heroFinder.machineTypes
      .slice()
      .sort((a, b) => (a.label || '').localeCompare(b.label || '', 'pt-BR', { sensitivity: 'base' }));
  }, [heroFinder.machineTypes]);

  // Filtrar marcas disponíveis conforme o Tipo de Máquina selecionado (em ordem alfabética)
  const availableBrands = React.useMemo(() => {
    const filtered = !selectedType
      ? heroFinder.brands
      : heroFinder.brands.filter((brandOpt) => {
          if (!brandOpt.machineTypes || brandOpt.machineTypes.length === 0) {
            return true;
          }
          return brandOpt.machineTypes.includes(selectedType);
        });
    return filtered
      .slice()
      .sort((a, b) => (a.label || '').localeCompare(b.label || '', 'pt-BR', { sensitivity: 'base' }));
  }, [heroFinder.brands, selectedType]);

  const handleTypeChange = (newType: string) => {
    setSelectedType(newType);
    if (newType && selectedBrand) {
      const stillValid = heroFinder.brands.some((b) => {
        const val = b.value || b.label;
        if (val !== selectedBrand) return false;
        if (!b.machineTypes || b.machineTypes.length === 0) return true;
        return b.machineTypes.includes(newType);
      });
      if (!stillValid) {
        setSelectedBrand('');
      }
    }
  };

  const handleFinderSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    const matchedType = heroFinder.machineTypes.find(
      (opt) => (opt.value || opt.label) === selectedType
    );
    const matchedBrand = heroFinder.brands.find(
      (opt) => (opt.value || opt.label) === selectedBrand
    );
    const associatedCategorySlug =
      matchedType?.categorySlug || matchedBrand?.categorySlug || '';

    onSearchByMachine(selectedType, selectedBrand, keyword, associatedCategorySlug);
  };

  return (
    <section id="inicio" className="relative bg-slate-950 text-white overflow-hidden">
      {/* Background Graphic & Texture - Heavy Machinery Photo clearly visible */}
      <div 
        className="absolute inset-0 z-0 opacity-45 bg-cover bg-center transition-all duration-300"
        style={{ 
          backgroundImage: `url('${heroContent.backgroundBannerUrl}')` 
        }}
      />
      {/* Balanced gradient overlay: text readable while keeping machinery photo clearly distinguishable */}
      <div className="absolute inset-0 z-0 bg-gradient-to-r from-slate-950/95 via-slate-950/80 to-slate-900/65" />

      {/* Decorative Grid Lines */}
      <div className="absolute inset-0 z-0 bg-[linear-gradient(to_right,#1e293b15_1px,transparent_1px),linear-gradient(to_bottom,#1e293b15_1px,transparent_1px)] bg-[size:4rem_4rem]" />

      <div className="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 py-8 sm:py-12 md:py-16">
        
        {/* Top Header Badge */}
        <div className="flex flex-col sm:flex-row items-center justify-between gap-3 mb-6 sm:mb-8">
          <div className="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/15 border border-amber-500/40 text-amber-300 text-xs font-bold uppercase tracking-wider backdrop-blur-xs">
            <span className="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
            <span>{heroContent.topBadge}</span>
          </div>

          <div className="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-900/90 border border-slate-800 text-amber-400 text-xs font-bold shadow-sm backdrop-blur-xs">
            <Wrench className="w-3.5 h-3.5 text-amber-400" />
            <span>{heroContent.toolBadge}</span>
          </div>
        </div>

        <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
          
          {/* Left Column: Headline & Value Proposition */}
          <div className="lg:col-span-7 space-y-6 text-center lg:text-left">
            
            <h1 className="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-white leading-tight font-sans">
              {heroContent.titleMain} <br />
              <span className="text-amber-500 drop-shadow-md">{heroContent.titleHighlight}</span>
            </h1>

            <p className="text-base sm:text-lg text-slate-200 max-w-2xl mx-auto lg:mx-0 font-normal leading-relaxed drop-shadow-xs">
              {heroContent.description}
            </p>

            {/* Quick Action Buttons */}
            <div className="flex flex-wrap items-center justify-center lg:justify-start gap-3 sm:gap-4 pt-2">
              <button
                onClick={onScrollToCatalog}
                id="btn-hero-catalog"
                className="bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold px-6 py-3.5 rounded-lg shadow-lg hover:shadow-amber-500/20 transition-all flex items-center gap-2 text-sm uppercase tracking-wide cursor-pointer"
              >
                <span>{heroContent.btnCatalogText}</span>
                <ChevronRight className="w-4 h-4" />
              </button>

              <a
                href="https://wa.me/556536261010?text=Ol%C3%A1%20COMMAQ!%20Gostaria%20de%20solicitar%20uma%20cota%C3%A7%C3%A3o%20urgente%20de%20m%C3%A1quinas%20ou%20pe%C3%A7as."
                target="_blank"
                rel="noopener noreferrer"
                id="btn-hero-whatsapp"
                className="bg-emerald-600 hover:bg-emerald-500 text-white font-bold px-5 py-3.5 rounded-lg shadow transition-all flex items-center gap-2 text-sm tracking-wide"
              >
                <MessageSquare className="w-4 h-4 text-emerald-200" />
                <span>{heroContent.btnWhatsappText}</span>
              </a>

              <a
                href="/downloads/catalogo-commaquinas-2026.pdf"
                download="catalogo-commaquinas-2026.pdf"
                id="btn-hero-download-pdf"
                className="bg-slate-900/90 hover:bg-slate-800 text-amber-400 border border-amber-500/40 hover:border-amber-400 font-bold px-4 py-3.5 rounded-lg shadow transition-all flex items-center gap-2 text-sm tracking-wide backdrop-blur-xs"
                title="Baixar Catálogo Geral de Peças e Máquinas em PDF"
              >
                <FileText className="w-4 h-4 text-amber-400" />
                <span>{heroContent.btnPdfText}</span>
              </a>

            </div>

            {/* Micro proof tags */}
            <div className="pt-3 sm:pt-4 flex flex-wrap items-center justify-center lg:justify-start gap-y-2 gap-x-6 text-xs text-slate-300 font-medium">
              <span className="flex items-center gap-1.5">
                <CheckCircle2 className="w-4 h-4 text-emerald-400 shrink-0" />
                {heroContent.proof1}
              </span>
              <span className="flex items-center gap-1.5">
                <CheckCircle2 className="w-4 h-4 text-emerald-400 shrink-0" />
                {heroContent.proof2}
              </span>
              <span className="flex items-center gap-1.5">
                <CheckCircle2 className="w-4 h-4 text-emerald-400 shrink-0" />
                {heroContent.proof3}
              </span>
            </div>
          </div>

          {/* Right Column: Localizador Rápido de Peças (Editável via CPT Localizador Hero) */}
          <div className="lg:col-span-5">
            <div className="bg-slate-900/95 border border-slate-700/80 rounded-2xl p-5 sm:p-7 shadow-2xl backdrop-blur-sm relative">
              {heroFinder.badgeText && (
                <div className="absolute -top-3 left-6 bg-amber-500 text-slate-950 text-[11px] font-black uppercase px-3 py-1 rounded shadow tracking-wider">
                  {heroFinder.badgeText}
                </div>
              )}

              <div className="mb-5 pt-1">
                <h3 className="text-lg sm:text-xl font-bold text-white flex items-center gap-2">
                  <Wrench className="w-5 h-5 text-amber-400 shrink-0" />
                  <span>{heroFinder.title}</span>
                </h3>
                {heroFinder.subtitle && (
                  <p className="text-xs text-slate-400 mt-1">
                    {heroFinder.subtitle}
                  </p>
                )}
              </div>

              <form onSubmit={handleFinderSubmit} className="space-y-4">
                {/* 1. Tipo de Máquina */}
                {heroFinder.typeEnabled && (
                  <div>
                    <label className="block text-xs font-semibold text-slate-300 mb-1.5 uppercase tracking-wider">
                      {heroFinder.typeLabel}
                    </label>
                    <select
                      value={selectedType}
                      onChange={(e) => handleTypeChange(e.target.value)}
                      className="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-3 text-sm text-slate-200 focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 cursor-pointer"
                    >
                      <option value="">{heroFinder.typeDefaultLabel}</option>
                      {sortedMachineTypes.map((typeOpt) => (
                        <option key={typeOpt.id} value={typeOpt.value || typeOpt.label}>
                          {typeOpt.label}
                        </option>
                      ))}
                    </select>
                  </div>
                )}

                {/* 2. Marca / Montadora (filtrada dinamicamente pelo Tipo de Máquina selecionado) */}
                {heroFinder.brandEnabled && (
                  <div>
                    <label className="block text-xs font-semibold text-slate-300 mb-1.5 uppercase tracking-wider">
                      {heroFinder.brandLabel}
                    </label>
                    <select
                      value={selectedBrand}
                      onChange={(e) => setSelectedBrand(e.target.value)}
                      className="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-3 text-sm text-slate-200 focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 cursor-pointer"
                    >
                      <option value="">{heroFinder.brandDefaultLabel}</option>
                      {availableBrands.map((brandOpt) => (
                        <option key={brandOpt.id} value={brandOpt.value || brandOpt.label}>
                          {brandOpt.label}
                        </option>
                      ))}
                    </select>
                  </div>
                )}

                {/* 3. Código da Peça ou Palavra-chave */}
                {heroFinder.keywordEnabled && (
                  <div>
                    <label className="block text-xs font-semibold text-slate-300 mb-1.5 uppercase tracking-wider">
                      {heroFinder.keywordLabel}
                    </label>
                    <input
                      type="text"
                      value={keyword}
                      onChange={(e) => setKeyword(e.target.value)}
                      placeholder={heroFinder.keywordPlaceholder}
                      className="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-3 text-sm text-slate-200 placeholder-slate-500 focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500"
                    />
                  </div>
                )}

                <button
                  type="submit"
                  id="btn-filter-machine-parts"
                  className="w-full bg-amber-500 hover:bg-amber-400 active:bg-amber-600 text-slate-950 font-black py-3.5 px-4 rounded-xl transition-all flex items-center justify-center gap-2 text-sm uppercase tracking-wide cursor-pointer shadow-lg mt-3"
                >
                  <Search className="w-4 h-4" />
                  <span>{heroFinder.submitText}</span>
                </button>

                {heroFinder.showHelper && (
                  <div className="text-center pt-1.5">
                    <span className="text-[11px] text-slate-400">
                      {heroFinder.helperText}{' '}
                      <button
                        type="button"
                        onClick={onOpenChassisModal}
                        className="text-amber-400 hover:underline font-bold cursor-pointer"
                      >
                        {heroFinder.helperLinkText}
                      </button>
                    </span>
                  </div>
                )}
              </form>
            </div>
          </div>

        </div>

        {/* 4 Pillars Trust Bar */}
        <div className="mt-12 sm:mt-16 pt-8 border-t border-slate-800 grid grid-cols-2 md:grid-cols-4 gap-6">
          <div className="flex items-start gap-3.5">
            <div className="w-10 h-10 rounded-lg bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400 shrink-0">
              <Layers className="w-5 h-5" />
            </div>
            <div>
              <h4 className="font-bold text-sm text-white">+500 Peças Catalogadas</h4>
              <p className="text-xs text-slate-400 mt-0.5">Estoque físico a pronta entrega em MT</p>
            </div>
          </div>

          <div className="flex items-start gap-3.5">
            <div className="w-10 h-10 rounded-lg bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400 shrink-0">
              <Truck className="w-5 h-5" />
            </div>
            <div>
              <h4 className="font-bold text-sm text-white">Despacho Imediato</h4>
              <p className="text-xs text-slate-400 mt-0.5">Transporte expresso para todo o Brasil</p>
            </div>
          </div>

          <div className="flex items-start gap-3.5">
            <div className="w-10 h-10 rounded-lg bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400 shrink-0">
              <ShieldCheck className="w-5 h-5" />
            </div>
            <div>
              <h4 className="font-bold text-sm text-white">Garantia COMMAQ</h4>
              <p className="text-xs text-slate-400 mt-0.5">Procedência técnica e nota fiscal</p>
            </div>
          </div>

          <div className="flex items-start gap-3.5">
            <div className="w-10 h-10 rounded-lg bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400 shrink-0">
              <Wrench className="w-5 h-5" />
            </div>
            <div>
              <h4 className="font-bold text-sm text-white">Suporte Técnico MT</h4>
              <p className="text-xs text-slate-400 mt-0.5">Atendimento ágil em Cuiabá</p>
            </div>
          </div>
        </div>

      </div>
    </section>
  );
};
