import React, { useState, useEffect } from 'react';
import { ShieldCheck } from 'lucide-react';
import { SiteManagerContent } from '../types';
import { LegalDocType } from './LegalPageModal';

interface LgpdBannerProps {
  siteContent?: SiteManagerContent;
  onOpenLegalDoc: (doc: LegalDocType) => void;
}

const LGPD_STORAGE_KEY = 'commaq_lgpd_accepted_v1';

export const LgpdBanner: React.FC<LgpdBannerProps> = ({
  siteContent,
  onOpenLegalDoc
}) => {
  const [visible, setVisible] = useState(false);

  const lgpdConfig = siteContent?.lgpd || {
    enabled: true,
    message:
      'Utilizamos cookies e armazenamento local para melhorar sua experiência de navegação, salvar sua cesta de cotações e garantir a segurança de seus dados conforme a Lei Geral de Proteção de Dados (LGPD - Lei nº 13.709/2018). Ao continuar navegando, você concorda com nossos Termos de Uso e Política de Privacidade.',
    acceptButtonText: 'Aceitar',
    policyLinkText: 'Termos de Uso e Proteção de Dados'
  };

  useEffect(() => {
    if (!lgpdConfig.enabled) {
      setVisible(false);
      return;
    }
    try {
      const saved = localStorage.getItem(LGPD_STORAGE_KEY);
      const hasCookie = document.cookie.split(';').some((c) => c.trim().startsWith('commaq_lgpd_accepted=1'));
      if (!saved && !hasCookie) {
        setVisible(true);
      }
    } catch {
      setVisible(true);
    }
  }, [lgpdConfig.enabled]);

  const handleAccept = () => {
    try {
      localStorage.setItem(LGPD_STORAGE_KEY, new Date().toISOString());
      document.cookie = 'commaq_lgpd_accepted=1; path=/; max-age=31536000; SameSite=Lax';
    } catch (err) {
      console.error('Erro ao salvar consentimento LGPD:', err);
    }
    setVisible(false);
  };

  if (!visible || !lgpdConfig.enabled) return null;

  return (
    <div
      id="cm-lgpd-banner"
      role="dialog"
      aria-label="Aviso de Privacidade e Proteção de Dados (LGPD)"
      className="fixed bottom-0 inset-x-0 z-50 bg-slate-950/95 backdrop-blur-md border-t border-amber-500/40 text-white shadow-2xl"
    >
      <div className="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div className="flex items-start gap-3 text-xs sm:text-sm text-slate-200 leading-relaxed">
          <div className="w-9 h-9 rounded-xl bg-amber-500/15 border border-amber-500/30 text-amber-400 flex items-center justify-center shrink-0 mt-0.5">
            <ShieldCheck className="w-5 h-5" />
          </div>
          <div>
            <p className="font-bold text-white text-xs uppercase tracking-wider text-amber-400 mb-0.5">
              Lei Geral de Proteção de Dados (LGPD)
            </p>
            <p className="text-xs text-slate-300 leading-relaxed">
              {lgpdConfig.message}{' '}
              <button
                type="button"
                onClick={() => onOpenLegalDoc('termos-uso')}
                className="text-amber-400 hover:text-amber-300 underline font-semibold cursor-pointer ml-1"
              >
                {lgpdConfig.policyLinkText || 'Termos de Uso e Proteção de Dados'}
              </button>
              .
            </p>
          </div>
        </div>

        <div className="flex items-center gap-2.5 shrink-0 w-full sm:w-auto justify-end">
          <button
            type="button"
            onClick={handleAccept}
            id="btn-lgpd-accept"
            className="w-full sm:w-auto bg-amber-500 hover:bg-amber-400 active:bg-amber-600 text-slate-950 font-black px-6 py-2.5 rounded-xl text-xs uppercase tracking-wider shadow-lg transition-all cursor-pointer"
          >
            {lgpdConfig.acceptButtonText || 'Aceitar'}
          </button>
        </div>
      </div>
    </div>
  );
};
