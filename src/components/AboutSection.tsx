import { 
  Building2, 
  Award, 
  Users, 
  MapPin, 
  Clock, 
  ShieldCheck, 
  Truck, 
  CheckCircle 
} from 'lucide-react';
import { SiteManagerContent } from '../types';

interface AboutSectionProps {
  siteContent?: SiteManagerContent;
}

export const AboutSection: React.FC<AboutSectionProps> = ({ siteContent }) => {
  const about = siteContent?.homeAbout || {
    tag: 'Quem Somos',
    title: 'COMMAQ: Soluções Confiáveis para o Mercado de Linha Amarela',
    p1: 'A COMMAQ nasceu com o propósito de atender a demanda crítica de peças de reposição para máquinas pesadas, tratores e equipamentos de grande porte. Sabemos que na construção civil, mineração e agronegócio, cada dia de máquina inoperante representa custos severos.',
    p2: 'Por isso, mantemos um dos maiores e mais completos estoques do Centro-Oeste brasileiro, com canais de distribuição aérea e terrestre capacitados a atender obras, fazendas e frotistas em qualquer região do Brasil com prazos recordes e suporte técnico humanizado.',
    yearsBadgeNumber: '+20 Anos',
    yearsBadgeText: 'No Mercado de Peças Pesadas',
    addressCardTitle: 'Sede Própria & Matriz em Cuiabá - MT',
    addressCardText: 'Rua S, N° 269, Qd 14, Lt 50 · Distribuidora Centro Oeste Peças e Máquinas',
    addressCardDesc: 'Pátio de máquinas, armazém estruturado e equipe técnica especializada pronta para atender todo o Brasil.',
    fachadaImgUrl: '/assets/aistudio/WhatsApp-Image-2019-06-12-at-11.12-640x360_39cdf6db.jpg',
    placaImgUrl: '/assets/aistudio/WhatsApp-Image-2019-06-12-at-11.12-225x267_3b5f9d2d.jpg',
    videoUrl: '/assets/aistudio/DJI_0118_471b5df1.mp4',
    stat1Val: 'Pátio Próprio',
    stat1Label: 'Área ampla em Cuiabá',
    stat2Val: '+35.000 Itens',
    stat2Label: 'Estoque de reposição',
    stat3Val: 'Linha Amarela',
    stat3Label: 'Tratores e empilhadeiras',
    stat4Val: 'Despacho Imediato',
    stat4Label: 'Aéreo e rodoviário'
  };

  return (
    <section id="sobre" className="py-14 sm:py-20 bg-slate-50 border-b border-slate-200">
      <div className="max-w-7xl mx-auto px-4 sm:px-6">
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
          
          {/* Left: Imagery and stats badge */}
          <div className="lg:col-span-6 relative">
            <div className="relative rounded-2xl overflow-hidden border border-slate-300 shadow-2xl bg-slate-900 group">
              <img
                src={about.fachadaImgUrl}
                alt="Fachada e Sede da COM Centro Oeste Máquinas em Cuiabá/MT"
                className="w-full h-80 sm:h-96 object-cover object-center group-hover:scale-102 transition-transform duration-500"
                loading="lazy"
                onError={(e) => {
                  const fallback = '/assets/aistudio/WhatsApp-Image-2019-06-12-at-11.12-640x360_39cdf6db.jpg';
                  if (e.currentTarget.getAttribute('src') !== fallback) {
                    e.currentTarget.src = fallback;
                  }
                }}
              />
              <div className="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/20 to-transparent" />
              
              {/* Address Info Container */}
              <div className="absolute bottom-4 left-4 right-4 text-white z-10 bg-slate-950/85 backdrop-blur-xs p-3.5 sm:p-4 rounded-xl border border-slate-700/60 shadow-lg">
                <span className="text-xs font-black text-amber-400 uppercase tracking-wider block flex items-center gap-1.5">
                  <span className="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                  {about.addressCardTitle}
                </span>
                <p className="text-xs sm:text-sm font-bold text-slate-100 mt-1">
                  {about.addressCardText}
                </p>
                <p className="text-[11px] sm:text-xs text-slate-300 mt-0.5">
                  {about.addressCardDesc}
                </p>
              </div>
            </div>

            {/* Inset Photo Detail (Fachada Placa Oficial) */}
            <div className="hidden sm:block absolute -top-4 -right-4 w-28 h-32 rounded-xl overflow-hidden shadow-2xl border-2 border-white bg-white z-20">
              <img 
                src={about.placaImgUrl} 
                alt="Placa Oficial Centro Oeste Peças e Máquinas" 
                className="w-full h-full object-cover"
                loading="lazy"
                onError={(e) => {
                  const fallback = '/assets/aistudio/WhatsApp-Image-2019-06-12-at-11.12-225x267_3b5f9d2d.jpg';
                  if (e.currentTarget.getAttribute('src') !== fallback) {
                    e.currentTarget.src = fallback;
                  }
                }}
              />
              <div className="absolute bottom-0 inset-x-0 bg-slate-950/80 text-[9px] font-bold text-amber-400 text-center py-0.5">
                Matriz MT
              </div>
            </div>

            {/* Experience Badge (+20 Anos no topo esquerdo para não cobrir o endereço da matriz) */}
            <div className="absolute -top-3 -left-2 sm:-left-3 bg-amber-500 text-slate-950 px-4 py-2.5 rounded-xl shadow-xl border-2 border-white z-20">
              <span className="block text-xl sm:text-2xl font-black leading-tight">
                {about.yearsBadgeNumber}
              </span>
              <span className="text-[10px] sm:text-xs font-bold uppercase tracking-wider block">
                {about.yearsBadgeText}
              </span>
            </div>
          </div>

          {/* Right: Text Story */}
          <div className="lg:col-span-6 space-y-5">
            <div>
              <span className="text-amber-600 font-extrabold text-xs tracking-wider uppercase">
                {about.tag}
              </span>
              <h2 className="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mt-1">
                {about.title}
              </h2>
            </div>

            <p className="text-sm text-slate-600 leading-relaxed">
              {about.p1}
            </p>

            <p className="text-sm text-slate-600 leading-relaxed">
              {about.p2}
            </p>

            {/* Credibility Checklist */}
            <div className="pt-2 space-y-2.5 text-xs text-slate-700">
              <div className="flex items-center gap-2.5">
                <CheckCircle className="w-4 h-4 text-amber-500 shrink-0" />
                <span><strong>Especialistas certificados:</strong> Equipe treinada nos catálogos de peças das principais marcas.</span>
              </div>
              <div className="flex items-center gap-2.5">
                <CheckCircle className="w-4 h-4 text-amber-500 shrink-0" />
                <span><strong>Estoque real com Nota Fiscal:</strong> 100% de produtos novos com garantia formal e rastreabilidade.</span>
              </div>
              <div className="flex items-center gap-2.5">
                <CheckCircle className="w-4 h-4 text-amber-500 shrink-0" />
                <span><strong>Atendimento corporativo B2B:</strong> Cadastro facilitado para compras faturadas de frotas e empresas.</span>
              </div>
            </div>

            <div className="pt-4 flex flex-wrap items-center gap-4">
              <a
                href="#contato"
                className="px-5 py-3 rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs uppercase tracking-wider transition-colors"
              >
                Conhecer Nossos Canais de Contato
              </a>

              <a
                href="https://wa.me/556536261010?text=Ol%C3%A1!%20Gostaria%20de%20saber%20mais%20sobre%20a%20COMMAQ."
                target="_blank"
                rel="noopener noreferrer"
                className="px-5 py-3 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs uppercase tracking-wider transition-colors"
              >
                Falar com a Diretoria Comercial
              </a>
            </div>

          </div>

        </div>

        {/* Video Tour Continuation: Sede, Pátio & Estrutura Operacional */}
        <div className="mt-14 pt-10 border-t border-slate-200">
          <div className="max-w-3xl mx-auto text-center mb-8">
            <span className="text-amber-600 font-extrabold text-xs uppercase tracking-wider block">
              Estrutura Física &amp; Logística
            </span>
            <h3 className="text-xl sm:text-2xl lg:text-3xl font-extrabold text-slate-900 mt-1">
              Tour Aéreo: Conheça a Sede da COMMAQ em Cuiabá - MT
            </h3>
            <p className="text-xs sm:text-sm text-slate-600 mt-2">
              Veja em vídeo nosso pátio de máquinas pesadas, empilhadeiras, estoque de peças à pronta entrega e instalações preparadas para atender todo o território nacional.
            </p>
          </div>

          <div className="max-w-5xl mx-auto">
            <div className="relative rounded-2xl overflow-hidden border-2 border-slate-300 shadow-2xl bg-slate-950 aspect-video group">
              {(() => {
                const rawUrl = (about.videoUrl || '').trim();
                const ytMatch = rawUrl.match(/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([A-Za-z0-9_-]{6,})/i);
                const vimeoMatch = rawUrl.match(/vimeo\.com\/(?:video\/)?(\d+)/i);
                if (ytMatch) {
                  return (
                    <iframe
                      src={`https://www.youtube.com/embed/${ytMatch[1]}?rel=0`}
                      title="Tour Aéreo COMMAQ"
                      className="w-full h-full border-0"
                      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                      allowFullScreen
                    />
                  );
                }
                if (vimeoMatch) {
                  return (
                    <iframe
                      src={`https://player.vimeo.com/video/${vimeoMatch[1]}`}
                      title="Tour Aéreo COMMAQ"
                      className="w-full h-full border-0"
                      allow="autoplay; fullscreen; picture-in-picture"
                      allowFullScreen
                    />
                  );
                }
                return (
                  <video
                    src={rawUrl || '/assets/aistudio/DJI_0118_471b5df1.mp4'}
                    poster={about.fachadaImgUrl}
                    controls
                    preload="metadata"
                    className="w-full h-full object-cover"
                    playsInline
                    onError={(e) => {
                      const fallback = '/assets/aistudio/DJI_0118_471b5df1.mp4';
                      if (e.currentTarget.getAttribute('src') !== fallback) {
                        e.currentTarget.src = fallback;
                      }
                    }}
                  >
                    Seu navegador não suporta a reprodução de vídeos MP4.
                  </video>
                );
              })()}
            </div>

            {/* Structure Highlights Below Video */}
            <div className="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4 mt-6">
              <div className="bg-white p-3.5 rounded-xl border border-slate-200 text-center shadow-xs">
                <span className="text-amber-600 font-black text-sm sm:text-base block">{about.stat1Val}</span>
                <span className="text-[11px] text-slate-600">{about.stat1Label}</span>
              </div>
              <div className="bg-white p-3.5 rounded-xl border border-slate-200 text-center shadow-xs">
                <span className="text-amber-600 font-black text-sm sm:text-base block">{about.stat2Val}</span>
                <span className="text-[11px] text-slate-600">{about.stat2Label}</span>
              </div>
              <div className="bg-white p-3.5 rounded-xl border border-slate-200 text-center shadow-xs">
                <span className="text-amber-600 font-black text-sm sm:text-base block">{about.stat3Val}</span>
                <span className="text-[11px] text-slate-600">{about.stat3Label}</span>
              </div>
              <div className="bg-white p-3.5 rounded-xl border border-slate-200 text-center shadow-xs">
                <span className="text-amber-600 font-black text-sm sm:text-base block">{about.stat4Val}</span>
                <span className="text-[11px] text-slate-600">{about.stat4Label}</span>
              </div>
            </div>
          </div>
        </div>

      </div>
    </section>
  );
};
