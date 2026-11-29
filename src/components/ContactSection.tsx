import React, { useState } from 'react';
import {
  Mail,
  MapPin,
  Clock,
  MessageSquare,
  Send,
  CheckCircle2,
  Phone,
  Instagram,
  Facebook,
  ExternalLink
} from 'lucide-react';
import { SiteManagerContent } from '../types';

interface ContactSectionProps {
  siteContent?: SiteManagerContent;
}

export const ContactSection: React.FC<ContactSectionProps> = ({ siteContent }) => {
  const [name, setName] = useState('');
  const [phone, setPhone] = useState('');
  const [email, setEmail] = useState('');
  const [message, setMessage] = useState('');
  const [submitted, setSubmitted] = useState(false);

  const contact = siteContent?.homeContact || {
    badge: 'Canais de Atendimento',
    title: 'Fale com a Mesa Técnica da COMMAQ',
    desc: 'Nossos consultores estão a postos para esclarecer dúvidas técnicas, verificar compatibilidade e emitir propostas comerciais.',
    formTitle: 'Envie Sua Mensagem ou Solicitação',
    formSubtitle: 'Preencha os campos abaixo e nosso consultor entrará em contato prontamente:',
    whatsapp: '(65) 3626-1010',
    phone: '(65) 3626-1010',
    email: 'vendas@commaquinas.com.br',
    hours: 'Seg-Sex das 7:30 às 11:30 e das 13:00 às 17:30h',
    address: 'Rua S, Nº 269, Complemento Quadra 14, Lotes 50 - Distrito Industrial',
    cityState: 'Cuiabá - Mato Grosso • CEP 78098-350',
    mapsQuery: 'Rua S, 269, Distrito Industrial, Cuiaba - MT',
    mapsEmbedUrl: '',
    instagramUrl: 'https://instagram.com/commaqmt/',
    facebookUrl: 'https://www.facebook.com/p/Centro-Oeste-Com%C3%A9rcio-De-M%C3%A1quinas-E-Movimenta%C3%A7%C3%A3o-Me-100067424528434/?_rdr'
  };

  const whatsappDigits = (contact.whatsapp || '556536261010').replace(/[^0-9]/g, '');
  const waFull = whatsappDigits.startsWith('55') ? whatsappDigits : `55${whatsappDigits}`;
  const telDigits = (contact.phone || '6536261010').replace(/[^0-9]/g, '');
  const mapsQuery = contact.mapsQuery || contact.address || 'Rua S, 269, Distrito Industrial, Cuiaba - MT';
  const mapsEmbedSrc =
    contact.mapsEmbedUrl && contact.mapsEmbedUrl.trim() !== ''
      ? contact.mapsEmbedUrl
      : `https://maps.google.com/maps?q=${encodeURIComponent(mapsQuery)}&t=&z=15&ie=UTF8&iwloc=&output=embed`;
  const mapsExternalLink = `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(mapsQuery)}`;

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    const text =
      `*NOVA MENSAGEM VIA SITE COMMAQ*\n\n` +
      `*Nome/Empresa:* ${name}\n` +
      `*Telefone:* ${phone}\n` +
      `*E-mail:* ${email || 'Não informado'}\n` +
      `*Mensagem/Dúvida:* ${message}`;

    window.open(`https://wa.me/${waFull}?text=${encodeURIComponent(text)}`, '_blank');
    setSubmitted(true);
    setTimeout(() => setSubmitted(false), 5000);
  };

  return (
    <section id="contato" className="py-14 sm:py-20 bg-slate-900 text-white">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 space-y-10">
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-10">
          {/* Left Column: Direct channels and addresses */}
          <div className="lg:col-span-5 space-y-6">
            <div>
              <span className="text-amber-400 font-extrabold text-xs tracking-wider uppercase">
                {contact.badge}
              </span>
              <h2 className="text-2xl sm:text-3xl font-extrabold tracking-tight mt-1 text-white">
                {contact.title}
              </h2>
              <p className="text-sm text-slate-400 mt-2 leading-relaxed">
                {contact.desc}
              </p>
            </div>

            <div className="space-y-3.5 text-xs sm:text-sm">
              {/* Telefone & WhatsApp */}
              <div className="flex items-start gap-3.5 p-4 rounded-xl bg-slate-950 border border-slate-800">
                <div className="w-10 h-10 rounded-lg bg-emerald-500/10 border border-emerald-500/30 flex items-center justify-center text-emerald-400 shrink-0">
                  <Phone className="w-5 h-5" />
                </div>
                <div className="space-y-1">
                  <span className="text-slate-400 text-xs block">Telefone &amp; WhatsApp Comercial</span>
                  <div className="flex flex-wrap items-center gap-3">
                    <a
                      href={`tel:${telDigits}`}
                      className="font-bold text-white hover:text-amber-400 text-base transition-colors"
                    >
                      {contact.phone}
                    </a>
                    <span className="text-slate-700">|</span>
                    <a
                      href={`https://wa.me/${waFull}?text=Ol%C3%A1!%20Gostaria%20de%20um%20or%C3%A7amento%20de%20pe%C3%A7as%20na%20COMMAQ.`}
                      target="_blank"
                      rel="noopener noreferrer"
                      className="inline-flex items-center gap-1.5 font-bold text-emerald-400 hover:text-emerald-300 text-sm transition-colors"
                    >
                      <MessageSquare className="w-4 h-4" />
                      <span>{contact.whatsapp} (WhatsApp)</span>
                    </a>
                  </div>
                  <p className="text-slate-500 text-xs">Envio de fotos de peças, códigos e cotações</p>
                </div>
              </div>

              {/* E-mail */}
              <div className="flex items-start gap-3.5 p-4 rounded-xl bg-slate-950 border border-slate-800">
                <div className="w-10 h-10 rounded-lg bg-amber-500/10 border border-amber-500/30 flex items-center justify-center text-amber-400 shrink-0">
                  <Mail className="w-5 h-5" />
                </div>
                <div>
                  <span className="text-slate-400 text-xs block">E-mail Comercial &amp; Cotações</span>
                  <a
                    href={`mailto:${contact.email}`}
                    className="font-bold text-white hover:text-amber-400 transition-colors"
                  >
                    {contact.email}
                  </a>
                  <p className="text-slate-500 text-xs mt-0.5">Envio de editais, concorrências e ordens de compra</p>
                </div>
              </div>

              {/* Horário */}
              <div className="flex items-start gap-3.5 p-4 rounded-xl bg-slate-950 border border-slate-800">
                <div className="w-10 h-10 rounded-lg bg-amber-500/10 border border-amber-500/30 flex items-center justify-center text-amber-400 shrink-0">
                  <Clock className="w-5 h-5" />
                </div>
                <div>
                  <span className="text-slate-400 text-xs block">Horário de Funcionamento</span>
                  <p className="font-bold text-white">{contact.hours}</p>
                  <p className="text-slate-400 text-xs">Atendimento presencial e despacho nacional</p>
                </div>
              </div>

              {/* Endereço */}
              <div className="flex items-start gap-3.5 p-4 rounded-xl bg-slate-950 border border-slate-800">
                <div className="w-10 h-10 rounded-lg bg-amber-500/10 border border-amber-500/30 flex items-center justify-center text-amber-400 shrink-0">
                  <MapPin className="w-5 h-5" />
                </div>
                <div>
                  <span className="text-slate-400 text-xs block">Endereço &amp; Distribuição</span>
                  <p className="font-bold text-white leading-snug">{contact.address}</p>
                  <p className="text-amber-400 font-semibold text-xs mt-0.5">
                    {contact.cityState || 'Cuiabá - Mato Grosso'}
                  </p>
                  <p className="text-slate-400 text-xs mt-0.5">
                    Despacho para todo o Brasil via transportadora e frete aéreo
                  </p>
                </div>
              </div>

              {/* Redes Sociais */}
              <div className="p-4 rounded-xl bg-slate-950 border border-slate-800 space-y-2.5">
                <span className="text-slate-400 text-xs font-semibold block">Redes Sociais Oficiais</span>
                <div className="flex flex-wrap items-center gap-2">
                  <a
                    href={contact.instagramUrl || 'https://instagram.com/commaqmt/'}
                    target="_blank"
                    rel="noopener noreferrer"
                    className="inline-flex items-center gap-2 bg-gradient-to-r from-purple-600 via-pink-600 to-amber-500 hover:opacity-95 text-white font-bold px-3 py-2 rounded-lg text-xs transition-all shadow"
                  >
                    <Instagram className="w-4 h-4" />
                    <span>Instagram @commaqmt</span>
                  </a>

                  <a
                    href={
                      contact.facebookUrl ||
                      'https://www.facebook.com/p/Centro-Oeste-Com%C3%A9rcio-De-M%C3%A1quinas-E-Movimenta%C3%A7%C3%A3o-Me-100067424528434/?_rdr'
                    }
                    target="_blank"
                    rel="noopener noreferrer"
                    className="inline-flex items-center gap-2 bg-[#1877F2] hover:bg-[#166fe5] text-white font-bold px-3 py-2 rounded-lg text-xs transition-all shadow"
                  >
                    <Facebook className="w-4 h-4" />
                    <span>Facebook COMMAQ</span>
                  </a>
                </div>
              </div>
            </div>
          </div>

          {/* Right Column: Direct Fast Message Form + Google Maps */}
          <div className="lg:col-span-7 flex flex-col gap-6">
            <div className="bg-slate-950 border border-slate-800 rounded-2xl p-6 sm:p-8 shadow-xl">
              <h3 className="text-xl font-bold text-white mb-1 flex items-center gap-2">
                <Send className="w-5 h-5 text-amber-400" />
                <span>{contact.formTitle || 'Envie Sua Mensagem ou Solicitação'}</span>
              </h3>
              <p className="text-xs text-slate-400 mb-6">
                {contact.formSubtitle || 'Preencha os campos abaixo e nosso consultor entrará em contato prontamente:'}
              </p>

              {submitted ? (
                <div className="p-6 bg-emerald-950/60 border border-emerald-800 rounded-xl text-center space-y-2">
                  <CheckCircle2 className="w-10 h-10 text-emerald-400 mx-auto" />
                  <h4 className="text-base font-bold text-white">Mensagem Encaminhada!</h4>
                  <p className="text-xs text-emerald-300">
                    Sua solicitação foi direcionada para a equipe comercial. Agradecemos o contato.
                  </p>
                </div>
              ) : (
                <form onSubmit={handleSubmit} className="space-y-4 text-xs">
                  <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                      <label className="block text-slate-300 font-medium mb-1.5">
                        Seu Nome ou Empresa *
                      </label>
                      <input
                        type="text"
                        required
                        value={name}
                        onChange={(e) => setName(e.target.value)}
                        placeholder="Ex: João da Silva / Construtora Norte"
                        className="w-full bg-slate-900 border border-slate-700 rounded-lg px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500"
                      />
                    </div>

                    <div>
                      <label className="block text-slate-300 font-medium mb-1.5">
                        WhatsApp / Telefone com DDD *
                      </label>
                      <input
                        type="text"
                        required
                        value={phone}
                        onChange={(e) => setPhone(e.target.value)}
                        placeholder="(65) 99999-0000"
                        className="w-full bg-slate-900 border border-slate-700 rounded-lg px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500"
                      />
                    </div>
                  </div>

                  <div>
                    <label className="block text-slate-300 font-medium mb-1.5">
                      E-mail (opcional)
                    </label>
                    <input
                      type="email"
                      value={email}
                      onChange={(e) => setEmail(e.target.value)}
                      placeholder="seuemail@empresa.com.br"
                      className="w-full bg-slate-900 border border-slate-700 rounded-lg px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500"
                    />
                  </div>

                  <div>
                    <label className="block text-slate-300 font-medium mb-1.5">
                      Descreva as peças que você precisa ou sua dúvida *
                    </label>
                    <textarea
                      required
                      rows={4}
                      value={message}
                      onChange={(e) => setMessage(e.target.value)}
                      placeholder="Ex: Preciso de cotação para 1 jogo de dentes da CAT 320D e 2 filtros de combustível..."
                      className="w-full bg-slate-900 border border-slate-700 rounded-lg px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 resize-none"
                    />
                  </div>

                  <button
                    type="submit"
                    className="w-full bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold py-3 px-4 rounded-lg transition-all flex items-center justify-center gap-2 text-xs uppercase tracking-wider cursor-pointer shadow-md"
                  >
                    <Send className="w-4 h-4" />
                    <span>Enviar Mensagem para Vendas</span>
                  </button>
                </form>
              )}
            </div>

            {/* Google Maps Location Card */}
            <div className="bg-slate-950 border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
              <div className="px-5 py-3.5 border-b border-slate-800 flex flex-wrap items-center justify-between gap-2">
                <div className="flex items-center gap-2">
                  <MapPin className="w-4 h-4 text-amber-400" />
                  <span className="text-xs font-bold text-white uppercase tracking-wider">
                    Localização no Google Maps
                  </span>
                </div>
                <a
                  href={mapsExternalLink}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="inline-flex items-center gap-1 text-xs font-bold text-amber-400 hover:text-amber-300 transition-colors"
                >
                  <span>Abrir Rota no Google Maps</span>
                  <ExternalLink className="w-3.5 h-3.5" />
                </a>
              </div>
              <div className="w-full h-64 sm:h-72 bg-slate-900">
                <iframe
                  title="Localização COMMAQ - Centro Oeste Máquinas no Google Maps"
                  src={mapsEmbedSrc}
                  className="w-full h-full border-0"
                  loading="lazy"
                  referrerPolicy="no-referrer-when-downgrade"
                  allowFullScreen
                />
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  );
};
