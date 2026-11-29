import React, { useRef } from 'react';
import { ChevronLeft, ChevronRight } from 'lucide-react';
import { PartnerBrandItem, SiteManagerPartnerBrandsContent } from '../types';
import { DEFAULT_PARTNER_BRANDS } from '../data/siteManagerContent';

interface PartnerBrandsCarouselProps {
  partnerBrands?: {
    sectionTag?: string;
    sectionTitle?: string;
    sectionSubtitle?: string;
    items?: PartnerBrandItem[];
  };
  onSelectBrand?: (brandName: string) => void;
}

export const PartnerBrandsCarousel: React.FC<PartnerBrandsCarouselProps> = ({
  partnerBrands,
  onSelectBrand
}) => {
  const scrollContainerRef = useRef<HTMLDivElement>(null);

  const brandsList: PartnerBrandItem[] = 
    partnerBrands?.items && partnerBrands.items.length > 0
      ? partnerBrands.items
      : DEFAULT_PARTNER_BRANDS;

  const sectionTag = partnerBrands?.sectionTag && partnerBrands.sectionTag !== 'Multimarcas Homologadas' ? partnerBrands.sectionTag : '';
  const sectionTitle = partnerBrands?.sectionTitle || 'Marcas Parceiras & Linhas Atendidas';
  const sectionSubtitle = partnerBrands?.sectionSubtitle || 'Peças de reposição e conjuntos homologados para as principais fabricantes de pás carregadeiras, empilhadeiras e maquinário pesado do mundo.';

  const handleScroll = (direction: 'left' | 'right') => {
    if (!scrollContainerRef.current) return;
    const scrollAmount = 320;
    scrollContainerRef.current.scrollBy({
      left: direction === 'left' ? -scrollAmount : scrollAmount,
      behavior: 'smooth'
    });
  };

  return (
    <section className="bg-slate-900 border-y border-slate-800 py-10 sm:py-12 relative overflow-hidden">
      {/* Background Accent Gradients */}
      <div className="absolute inset-0 z-0 bg-[radial-gradient(#f59e0b08_1px,transparent_1px)] [background-size:20px_20px]" />
      <div className="absolute -left-20 top-1/2 -translate-y-1/2 w-64 h-64 bg-amber-500/5 rounded-full blur-3xl pointer-events-none" />
      <div className="absolute -right-20 top-1/2 -translate-y-1/2 w-64 h-64 bg-amber-500/5 rounded-full blur-3xl pointer-events-none" />

      <div className="max-w-7xl mx-auto px-4 sm:px-6 relative z-10">
        
        {/* Header */}
        <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
          <div>
            {sectionTag ? (
              <div className="inline-flex items-center gap-2 text-amber-400 font-bold text-xs uppercase tracking-wider mb-1.5">
                <span className="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                <span>{sectionTag}</span>
              </div>
            ) : null}
            <h3 className="text-xl sm:text-2xl md:text-3xl font-black text-white tracking-tight">
              {sectionTitle}
            </h3>
            <p className="text-slate-400 text-xs sm:text-sm mt-1 max-w-2xl leading-relaxed">
              {sectionSubtitle}
            </p>
          </div>

          {/* Navigation Controls */}
          <div className="flex items-center gap-2 self-end sm:self-auto shrink-0">
            <button
              type="button"
              onClick={() => handleScroll('left')}
              className="w-9 h-9 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white border border-slate-700 flex items-center justify-center transition-colors cursor-pointer shadow-sm active:scale-95"
              aria-label="Rolar marcas para a esquerda"
            >
              <ChevronLeft className="w-5 h-5" />
            </button>
            <button
              type="button"
              onClick={() => handleScroll('right')}
              className="w-9 h-9 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white border border-slate-700 flex items-center justify-center transition-colors cursor-pointer shadow-sm active:scale-95"
              aria-label="Rolar marcas para a direita"
            >
              <ChevronRight className="w-5 h-5" />
            </button>
          </div>
        </div>

        {/* Carousel Container with Uniform Proportional Logo Cards */}
        <div 
          ref={scrollContainerRef}
          className="flex items-center gap-4 overflow-x-auto pb-4 pt-1 no-scrollbar scroll-smooth snap-x snap-mandatory"
          style={{ scrollbarWidth: 'none', msOverflowStyle: 'none' }}
        >
          {brandsList.map((brand, idx) => (
            <div
              key={`${brand.id}-${idx}`}
              onClick={() => onSelectBrand?.(brand.name)}
              className="snap-start shrink-0 group cursor-pointer"
              title={`Ver peças e componentes para ${brand.name}`}
            >
              <div className="w-44 h-22 sm:w-48 sm:h-24 bg-white/95 hover:bg-white rounded-xl border border-slate-700/60 hover:border-amber-500/60 shadow-md p-3.5 flex flex-col items-center justify-center transition-all duration-200 group-hover:scale-105 group-hover:shadow-amber-500/10">
                <img
                  src={brand.logoUrl}
                  alt={`Logo ${brand.name}`}
                  className="max-h-12 sm:max-h-14 max-w-[130px] sm:max-w-[140px] w-auto h-auto object-contain filter contrast-105 transition-transform duration-200"
                  loading="lazy"
                  onError={(e) => {
                    // Fallback to text label if image cannot load
                    const target = e.currentTarget;
                    target.style.display = 'none';
                    if (target.nextElementSibling) {
                      (target.nextElementSibling as HTMLElement).style.display = 'block';
                    }
                  }}
                />
                <span className="hidden text-xs font-bold text-slate-800 text-center tracking-wide">
                  {brand.name}
                </span>
              </div>
              <p className="text-[11px] text-slate-400 group-hover:text-amber-400 text-center font-medium mt-1.5 transition-colors truncate max-w-[176px]">
                {brand.name}
              </p>
            </div>
          ))}
        </div>

      </div>
    </section>
  );
};
