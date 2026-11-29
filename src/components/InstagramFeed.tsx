import React, { useState, useEffect } from 'react';
import {
  Instagram,
  ExternalLink,
  Heart,
  Play,
  Layers,
  X,
  ChevronLeft,
  ChevronRight,
  MessageCircle
} from 'lucide-react';
import { InstagramFeedContent, InstagramPostItem } from '../types';
import { DEFAULT_INSTAGRAM_FEED } from '../data/siteManagerContent';

interface InstagramFeedProps {
  instagramFeed?: InstagramFeedContent;
  whatsappNumber?: string;
}

export const InstagramFeed: React.FC<InstagramFeedProps> = ({
  instagramFeed,
  whatsappNumber = '556536261010'
}) => {
  const config = instagramFeed || DEFAULT_INSTAGRAM_FEED;
  const posts = (config.posts && config.posts.length > 0 ? config.posts : DEFAULT_INSTAGRAM_FEED.posts).slice(0, 8);

  const [selectedIndex, setSelectedIndex] = useState<number | null>(null);
  const [failedImages, setFailedImages] = useState<Record<string, boolean>>({});

  useEffect(() => {
    if (selectedIndex === null) return;
    const handleKeyDown = (e: KeyboardEvent) => {
      if (e.key === 'Escape') {
        setSelectedIndex(null);
      } else if (e.key === 'ArrowRight') {
        setSelectedIndex((prev) => (prev === null ? 0 : (prev + 1) % posts.length));
      } else if (e.key === 'ArrowLeft') {
        setSelectedIndex((prev) => (prev === null ? 0 : (prev - 1 + posts.length) % posts.length));
      }
    };
    window.addEventListener('keydown', handleKeyDown);
    return () => window.removeEventListener('keydown', handleKeyDown);
  }, [selectedIndex, posts.length]);

  if (config.enabled === false) {
    return null;
  }

  const activePost: InstagramPostItem | null =
    selectedIndex !== null && posts[selectedIndex] ? posts[selectedIndex] : null;

  const cleanUsername = (config.username || 'commaqmt').replace(/^@+/, '');
  const profileUrl = config.profileUrl || `https://instagram.com/${cleanUsername}/`;

  return (
    <section id="instagram" className="py-12 sm:py-16 bg-white border-b border-slate-200">
      <div className="max-w-7xl mx-auto px-4 sm:px-6">
        {/* Section Header */}
        <div className="flex flex-col sm:flex-row sm:items-end justify-between mb-6 gap-4">
          <div>
            <div className="inline-flex items-center gap-2 text-pink-600 font-extrabold text-xs uppercase tracking-wider mb-1">
              <Instagram className="w-4 h-4" />
              <span>{config.sectionTag || 'Siga no Instagram'}</span>
            </div>
            <h2 className="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
              {config.sectionTitle || 'Acompanhe Nosso Dia a Dia e Bastidores'}
            </h2>
            <p className="text-slate-600 text-xs sm:text-sm mt-1 max-w-2xl">
              {config.sectionSubtitle ||
                'Novidades em peças pesadas, chegadas de carretas, testes técnicos e despacho aéreo em tempo real.'}
            </p>
          </div>

          <a
            href={profileUrl}
            target="_blank"
            rel="noopener noreferrer"
            className="inline-flex items-center gap-2 self-start sm:self-auto bg-gradient-to-r from-purple-600 via-pink-600 to-amber-500 hover:opacity-90 text-white font-bold px-4 py-2.5 rounded-xl text-xs transition-all shadow-md group whitespace-nowrap shrink-0"
            title={`Abrir Instagram @${cleanUsername}`}
          >
            <Instagram className="w-4 h-4 group-hover:scale-110 transition-transform" />
            <span>@{cleanUsername}</span>
            <ExternalLink className="w-3.5 h-3.5 opacity-80" />
          </a>
        </div>

        {/* Profile Bar Header (Self-hosted Instagram Widget Bar) */}
        <div className="bg-slate-50 border border-slate-200 rounded-2xl p-4 sm:p-5 mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
          <div className="flex items-center gap-3.5">
            <a
              href={profileUrl}
              target="_blank"
              rel="noopener noreferrer"
              className="w-14 h-14 rounded-full p-0.5 bg-gradient-to-tr from-amber-400 via-pink-600 to-purple-600 shrink-0 shadow-sm hover:scale-105 transition-transform"
              aria-label={`Perfil @${cleanUsername} no Instagram`}
            >
              <div className="w-full h-full rounded-full bg-white p-0.5 overflow-hidden">
                <img
                  src={config.profileAvatarUrl || '/assets/images/WhatsApp-Image-2019-06-12-at-11.12-225x267_3b5f9d2d.jpg'}
                  alt={`Avatar @${cleanUsername}`}
                  referrerPolicy="no-referrer"
                  className="w-full h-full object-cover rounded-full"
                />
              </div>
            </a>

            <div className="min-w-0">
              <div className="flex items-center gap-2 flex-wrap">
                <a
                  href={profileUrl}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="font-extrabold text-sm sm:text-base text-slate-900 hover:text-pink-600 transition-colors"
                >
                  @{cleanUsername}
                </a>
                <span className="text-slate-400" aria-hidden="true">·</span>
                <span className="text-xs font-semibold text-slate-600 truncate">
                  {config.profileName || 'COMMAQ · Máquinas & Peças'}
                </span>
              </div>
              <p className="text-xs text-slate-500 mt-0.5 line-clamp-2">
                {config.profileBio ||
                  'Locação, venda e peças para empilhadeiras e pás carregadeiras importadas · Cuiabá/MT · Envio para todo o Brasil'}
              </p>
            </div>
          </div>

          <div className="flex items-center gap-3 shrink-0 self-start md:self-center">
            <div className="text-right hidden sm:block pr-2 border-r border-slate-200">
              <span className="block text-sm font-black text-slate-900 tabular-nums">{posts.length}</span>
              <span className="block text-[11px] text-slate-500">Destaques</span>
            </div>
            <a
              href={profileUrl}
              target="_blank"
              rel="noopener noreferrer"
              className="inline-flex items-center gap-2 bg-slate-900 hover:bg-slate-800 text-white font-bold px-4 py-2 rounded-xl text-xs transition-colors whitespace-nowrap"
            >
              <Instagram className="w-3.5 h-3.5 text-pink-400" />
              <span>Seguir no Instagram</span>
            </a>
          </div>
        </div>

        {/* 4-Column Square Grid Feed */}
        <div className="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4">
          {posts.map((post, index) => {
            const isBroken = failedImages[post.id];
            return (
              <button
                key={post.id || index}
                type="button"
                onClick={() => setSelectedIndex(index)}
                className="group relative aspect-square rounded-xl overflow-hidden bg-slate-900 border border-slate-200 text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500 cursor-pointer shadow-xs"
                aria-label={`Abrir publicação de @${cleanUsername}: ${post.caption.slice(0, 60)}`}
              >
                {!isBroken && post.imageUrl ? (
                  <img
                    src={post.imageUrl}
                    alt={post.caption || `Publicação COMMAQ @${cleanUsername}`}
                    loading="lazy"
                    referrerPolicy="no-referrer"
                    onError={() =>
                      setFailedImages((prev) => ({
                        ...prev,
                        [post.id]: true
                      }))
                    }
                    className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                  />
                ) : (
                  <div className="w-full h-full bg-gradient-to-br from-slate-800 to-slate-950 flex flex-col items-center justify-center p-4 text-center text-slate-300">
                    <Instagram className="w-7 h-7 text-amber-400 mb-2" />
                    <span className="text-xs font-bold line-clamp-2">@{cleanUsername}</span>
                  </div>
                )}

                {/* Top-right media type indicator (Video / Carousel) */}
                {post.mediaType === 'video' && (
                  <span
                    className="absolute top-2.5 right-2.5 w-7 h-7 rounded-full bg-slate-950/70 text-white flex items-center justify-center backdrop-blur-xs"
                    aria-hidden="true"
                  >
                    <Play className="w-3.5 h-3.5 fill-current ml-0.5" />
                  </span>
                )}
                {post.mediaType === 'carousel' && (
                  <span
                    className="absolute top-2.5 right-2.5 w-7 h-7 rounded-full bg-slate-950/70 text-white flex items-center justify-center backdrop-blur-xs"
                    aria-hidden="true"
                  >
                    <Layers className="w-3.5 h-3.5" />
                  </span>
                )}

                {/* Hover Overlay Scrim */}
                <div className="absolute inset-0 bg-gradient-to-t from-slate-950/95 via-slate-950/60 to-slate-950/20 opacity-0 group-hover:opacity-100 transition-opacity duration-200 p-3.5 sm:p-4 flex flex-col justify-between text-white">
                  <div className="flex items-center justify-between text-[11px] font-bold text-slate-200">
                    <span className="inline-flex items-center gap-1">
                      <Heart className="w-3.5 h-3.5 text-pink-400 fill-pink-400" />
                      <span className="tabular-nums">{post.likesCount ?? 120}</span>
                    </span>
                    <span className="text-amber-400 font-semibold">{post.dateLabel || `@${cleanUsername}`}</span>
                  </div>

                  <div className="space-y-2">
                    <p className="text-xs leading-relaxed text-slate-100 line-clamp-3">
                      {post.caption}
                    </p>
                    <span className="inline-flex items-center gap-1 text-[11px] font-bold text-amber-400">
                      <span>Ver detalhes</span>
                      <ExternalLink className="w-3 h-3" />
                    </span>
                  </div>
                </div>
              </button>
            );
          })}
        </div>

        {/* Bottom Profile CTA */}
        <div className="mt-6 flex flex-col sm:flex-row items-center justify-between gap-3 pt-4 border-t border-slate-100 text-xs text-slate-500">
          <span>
            Feed oficial <strong className="text-slate-800">@{cleanUsername}</strong> integrado ao site COMMAQ
          </span>
          <a
            href={profileUrl}
            target="_blank"
            rel="noopener noreferrer"
            className="inline-flex items-center gap-1.5 font-bold text-pink-600 hover:text-pink-700 hover:underline transition-colors"
          >
            <span>Ver todas as publicações no Instagram</span>
            <ExternalLink className="w-3.5 h-3.5" />
          </a>
        </div>
      </div>

      {/* Interactive Lightbox Modal */}
      {activePost && selectedIndex !== null && (
        <div
          className="fixed inset-0 z-50 bg-slate-950/85 backdrop-blur-sm flex items-center justify-center p-3 sm:p-6"
          onClick={() => setSelectedIndex(null)}
          role="dialog"
          aria-modal="true"
          aria-label={`Publicação de @${cleanUsername}`}
        >
          <div
            className="relative bg-white rounded-2xl max-w-4xl w-full overflow-hidden shadow-2xl grid grid-cols-1 md:grid-cols-12 border border-slate-800"
            onClick={(e) => e.stopPropagation()}
          >
            {/* Close Button */}
            <button
              type="button"
              onClick={() => setSelectedIndex(null)}
              className="absolute top-3 right-3 z-20 w-9 h-9 rounded-full bg-slate-900/80 hover:bg-slate-900 text-white flex items-center justify-center transition-colors cursor-pointer"
              aria-label="Fechar visualização"
            >
              <X className="w-5 h-5" />
            </button>

            {/* Left Media Stage */}
            <div className="md:col-span-7 bg-slate-950 relative flex items-center justify-center min-h-[280px] sm:min-h-[380px] max-h-[65vh]">
              <img
                src={activePost.imageUrl}
                alt={activePost.caption}
                referrerPolicy="no-referrer"
                className="w-full h-full object-contain max-h-[65vh]"
              />

              {posts.length > 1 && (
                <>
                  <button
                    type="button"
                    onClick={() => setSelectedIndex((selectedIndex - 1 + posts.length) % posts.length)}
                    className="absolute left-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-slate-900/80 hover:bg-amber-500 hover:text-slate-950 text-white flex items-center justify-center transition-colors cursor-pointer"
                    aria-label="Publicação anterior"
                  >
                    <ChevronLeft className="w-5 h-5" />
                  </button>
                  <button
                    type="button"
                    onClick={() => setSelectedIndex((selectedIndex + 1) % posts.length)}
                    className="absolute right-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-slate-900/80 hover:bg-amber-500 hover:text-slate-950 text-white flex items-center justify-center transition-colors cursor-pointer"
                    aria-label="Próxima publicação"
                  >
                    <ChevronRight className="w-5 h-5" />
                  </button>
                </>
              )}
            </div>

            {/* Right Post Info Panel */}
            <div className="md:col-span-5 p-5 sm:p-6 flex flex-col justify-between bg-white text-slate-800">
              <div className="space-y-4">
                <div className="flex items-center gap-3 pb-3 border-b border-slate-100 pr-8">
                  <div className="w-10 h-10 rounded-full p-0.5 bg-gradient-to-tr from-amber-400 via-pink-600 to-purple-600 shrink-0">
                    <img
                      src={config.profileAvatarUrl || '/assets/images/WhatsApp-Image-2019-06-12-at-11.12-225x267_3b5f9d2d.jpg'}
                      alt={`@${cleanUsername}`}
                      referrerPolicy="no-referrer"
                      className="w-full h-full object-cover rounded-full border border-white"
                    />
                  </div>
                  <div>
                    <span className="font-extrabold text-sm text-slate-900 block leading-tight">
                      @{cleanUsername}
                    </span>
                    <span className="text-[11px] text-slate-500">
                      {activePost.dateLabel || config.profileName}
                    </span>
                  </div>
                </div>

                <p className="text-xs sm:text-sm text-slate-700 leading-relaxed whitespace-pre-line">
                  {activePost.caption}
                </p>

                <div className="flex items-center gap-2 text-xs font-bold text-slate-600 pt-1">
                  <Heart className="w-4 h-4 text-pink-500 fill-pink-500" />
                  <span className="tabular-nums">{activePost.likesCount ?? 120} curtidas</span>
                </div>
              </div>

              <div className="pt-5 mt-5 border-t border-slate-100 space-y-2.5">
                <a
                  href={activePost.postUrl || profileUrl}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="w-full py-2.5 px-4 rounded-xl bg-gradient-to-r from-purple-600 via-pink-600 to-amber-500 hover:opacity-95 text-white font-bold text-xs flex items-center justify-center gap-2 shadow-sm"
                >
                  <Instagram className="w-4 h-4" />
                  <span>Ver Publicação no Instagram</span>
                  <ExternalLink className="w-3.5 h-3.5" />
                </a>
                <a
                  href={`https://wa.me/${whatsappNumber}?text=${encodeURIComponent(
                    `Olá! Vi esta publicação no Instagram @${cleanUsername} da COMMAQ e gostaria de solicitar um orçamento:\n"${activePost.caption.slice(0, 120)}"`
                  )}`}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs flex items-center justify-center gap-2 shadow-sm"
                >
                  <MessageCircle className="w-4 h-4" />
                  <span>Cotar pelo WhatsApp</span>
                </a>
              </div>
            </div>
          </div>
        </div>
      )}
    </section>
  );
};
