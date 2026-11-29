import React, { useState } from 'react';
import { 
  X, 
  Save, 
  RotateCcw, 
  Download, 
  Image as ImageIcon, 
  Layers, 
  Home, 
  LayoutTemplate, 
  AlignLeft, 
  CheckCircle2, 
  Sliders, 
  Smartphone, 
  Building2, 
  CreditCard,
  ExternalLink,
  Award,
  Plus,
  Trash2,
  Wrench,
  Search,
  Instagram
} from 'lucide-react';
import {
  SiteManagerContent,
  SiteManagerCategoryItem,
  PartnerBrandItem,
  SiteManagerServicesContent,
  HeroFinderContent,
  HeroFinderOptionItem,
  InstagramFeedContent,
  InstagramPostItem
} from '../types';
import {
  DEFAULT_SITE_MANAGER_CONTENT,
  DEFAULT_PARTNER_BRANDS,
  DEFAULT_HERO_FINDER,
  DEFAULT_INSTAGRAM_FEED
} from '../data/siteManagerContent';

interface SiteManagerModalProps {
  isOpen: boolean;
  onClose: () => void;
  content: SiteManagerContent;
  onSave: (newContent: SiteManagerContent) => void;
}

export const SiteManagerModal: React.FC<SiteManagerModalProps> = ({
  isOpen,
  onClose,
  content: initialContent,
  onSave
}) => {
  const [formData, setFormData] = useState<SiteManagerContent>(initialContent);
  const [activeTab, setActiveTab] = useState<'home' | 'heroFinder' | 'partnerBrands' | 'services' | 'instagram' | 'categories' | 'header' | 'footer'>('home');
  const [homeSubTab, setHomeSubTab] = useState<'hero' | 'about' | 'why' | 'machines' | 'contact'>('hero');
  const [savedSuccess, setSavedSuccess] = useState(false);

  // Sync state if initialContent changes when opened
  React.useEffect(() => {
    if (isOpen) {
      setFormData(initialContent);
      setSavedSuccess(false);
    }
  }, [isOpen, initialContent]);

  if (!isOpen) return null;

  const handleTextChange = (section: keyof SiteManagerContent, field: string, value: string) => {
    setFormData((prev) => ({
      ...prev,
      [section]: {
        ...(prev[section] as Record<string, any>),
        [field]: value
      }
    }));
  };

  const handleServicesChange = (field: keyof SiteManagerServicesContent, value: string) => {
    setFormData((prev) => ({
      ...prev,
      services: {
        ...(prev.services || DEFAULT_SITE_MANAGER_CONTENT.services!),
        [field]: value
      }
    }));
  };

  const handleCategoryChange = (index: number, field: keyof SiteManagerCategoryItem, value: string) => {
    setFormData((prev) => {
      const updated = [...prev.categories];
      updated[index] = { ...updated[index], [field]: value };
      return { ...prev, categories: updated };
    });
  };

  const handleBrandSectionChange = (field: 'sectionTag' | 'sectionTitle' | 'sectionSubtitle', value: string) => {
    setFormData((prev) => ({
      ...prev,
      partnerBrands: {
        sectionTag: prev.partnerBrands?.sectionTag || '',
        sectionTitle: prev.partnerBrands?.sectionTitle || 'Marcas Parceiras & Linhas Atendidas',
        sectionSubtitle: prev.partnerBrands?.sectionSubtitle || '',
        items: prev.partnerBrands?.items || DEFAULT_PARTNER_BRANDS,
        [field]: value
      }
    }));
  };

  const handleBrandChange = (index: number, field: keyof PartnerBrandItem, value: string) => {
    setFormData((prev) => {
      const currentItems = prev.partnerBrands?.items ? [...prev.partnerBrands.items] : [...DEFAULT_PARTNER_BRANDS];
      currentItems[index] = { ...currentItems[index], [field]: value };
      return {
        ...prev,
        partnerBrands: {
          sectionTag: prev.partnerBrands?.sectionTag || '',
          sectionTitle: prev.partnerBrands?.sectionTitle || 'Marcas Parceiras & Linhas Atendidas',
          sectionSubtitle: prev.partnerBrands?.sectionSubtitle || '',
          items: currentItems
        }
      };
    });
  };

  const handleAddBrand = () => {
    setFormData((prev) => {
      const currentItems = prev.partnerBrands?.items ? [...prev.partnerBrands.items] : [...DEFAULT_PARTNER_BRANDS];
      const newBrand: PartnerBrandItem = {
        id: `marca-${Date.now()}`,
        name: 'Nova Fabricante',
        logoUrl: '/assets/images/brands/xgma.png'
      };
      return {
        ...prev,
        partnerBrands: {
          sectionTag: prev.partnerBrands?.sectionTag || '',
          sectionTitle: prev.partnerBrands?.sectionTitle || 'Marcas Parceiras & Linhas Atendidas',
          sectionSubtitle: prev.partnerBrands?.sectionSubtitle || '',
          items: [...currentItems, newBrand]
        }
      };
    });
  };

  const handleRemoveBrand = (index: number) => {
    setFormData((prev) => {
      const currentItems = prev.partnerBrands?.items ? [...prev.partnerBrands.items] : [...DEFAULT_PARTNER_BRANDS];
      currentItems.splice(index, 1);
      return {
        ...prev,
        partnerBrands: {
          sectionTag: prev.partnerBrands?.sectionTag || '',
          sectionTitle: prev.partnerBrands?.sectionTitle || 'Marcas Parceiras & Linhas Atendidas',
          sectionSubtitle: prev.partnerBrands?.sectionSubtitle || '',
          items: currentItems
        }
      };
    });
  };

  const handleResetBrands = () => {
    setFormData((prev) => ({
      ...prev,
      partnerBrands: {
        sectionTag: '',
        sectionTitle: 'Marcas Parceiras & Linhas Atendidas',
        sectionSubtitle: 'Peças genuínas e conjuntos de reposição para as principais fabricantes de pás carregadeiras, empilhadeiras e maquinário pesado do mercado.',
        items: [...DEFAULT_PARTNER_BRANDS]
      }
    }));
  };

  const handleHeroFinderChange = <K extends keyof HeroFinderContent>(
    field: K,
    value: HeroFinderContent[K]
  ) => {
    setFormData((prev) => ({
      ...prev,
      heroFinder: {
        ...(prev.heroFinder || DEFAULT_HERO_FINDER),
        [field]: value
      }
    }));
  };

  const handleHeroFinderOptionChange = (
    listKey: 'machineTypes' | 'brands',
    index: number,
    field: keyof HeroFinderOptionItem,
    value: string
  ) => {
    setFormData((prev) => {
      const hf = prev.heroFinder || DEFAULT_HERO_FINDER;
      const list = [...(hf[listKey] || [])];
      list[index] = { ...list[index], [field]: value };
      return {
        ...prev,
        heroFinder: {
          ...hf,
          [listKey]: list
        }
      };
    });
  };

  const handleAddHeroFinderOption = (listKey: 'machineTypes' | 'brands') => {
    setFormData((prev) => {
      const hf = prev.heroFinder || DEFAULT_HERO_FINDER;
      const list = [...(hf[listKey] || [])];
      const newItem: HeroFinderOptionItem =
        listKey === 'machineTypes'
          ? {
              id: `mt-${Date.now()}`,
              label: 'Novo Tipo de Máquina',
              value: 'Novo Tipo de Máquina',
              categorySlug: ''
            }
          : {
              id: `br-${Date.now()}`,
              label: 'Nova Marca',
              value: 'Nova Marca',
              categorySlug: ''
            };
      return {
        ...prev,
        heroFinder: {
          ...hf,
          [listKey]: [...list, newItem]
        }
      };
    });
  };

  const handleRemoveHeroFinderOption = (
    listKey: 'machineTypes' | 'brands',
    index: number
  ) => {
    setFormData((prev) => {
      const hf = prev.heroFinder || DEFAULT_HERO_FINDER;
      const list = [...(hf[listKey] || [])];
      list.splice(index, 1);
      return {
        ...prev,
        heroFinder: {
          ...hf,
          [listKey]: list
        }
      };
    });
  };

  const handleResetHeroFinder = () => {
    setFormData((prev) => ({
      ...prev,
      heroFinder: {
        ...DEFAULT_HERO_FINDER,
        machineTypes: DEFAULT_HERO_FINDER.machineTypes.map((item) => ({ ...item })),
        brands: DEFAULT_HERO_FINDER.brands.map((item) => ({ ...item }))
      }
    }));
  };

  const handleToggleBrandMachineType = (brandIdx: number, machineTypeValue: string) => {
    setFormData((prev) => {
      const hf = prev.heroFinder || DEFAULT_HERO_FINDER;
      const list = [...(hf.brands || [])];
      const current = list[brandIdx];
      if (!current) return prev;
      const currentTypes = Array.isArray(current.machineTypes) ? [...current.machineTypes] : [];
      const exists = currentTypes.includes(machineTypeValue);
      const nextTypes = exists
        ? currentTypes.filter((t) => t !== machineTypeValue)
        : [...currentTypes, machineTypeValue];
      list[brandIdx] = { ...current, machineTypes: nextTypes };
      return {
        ...prev,
        heroFinder: {
          ...hf,
          brands: list
        }
      };
    });
  };

  const handleLgpdChange = (field: 'enabled' | 'message' | 'acceptButtonText' | 'policyLinkText', value: string | boolean) => {
    setFormData((prev) => ({
      ...prev,
      lgpd: {
        ...(prev.lgpd || DEFAULT_SITE_MANAGER_CONTENT.lgpd!),
        [field]: value
      }
    }));
  };

  const handleInstagramFieldChange = <K extends keyof InstagramFeedContent>(
    field: K,
    value: InstagramFeedContent[K]
  ) => {
    setFormData((prev) => ({
      ...prev,
      instagramFeed: {
        ...(prev.instagramFeed || DEFAULT_INSTAGRAM_FEED),
        [field]: value
      }
    }));
  };

  const handleInstagramPostChange = (
    index: number,
    field: keyof InstagramPostItem,
    value: string | number
  ) => {
    setFormData((prev) => {
      const ig = prev.instagramFeed || DEFAULT_INSTAGRAM_FEED;
      const list = [...(ig.posts || [])];
      list[index] = { ...list[index], [field]: value };
      return {
        ...prev,
        instagramFeed: {
          ...ig,
          posts: list
        }
      };
    });
  };

  const handleAddInstagramPost = () => {
    setFormData((prev) => {
      const ig = prev.instagramFeed || DEFAULT_INSTAGRAM_FEED;
      const newPost: InstagramPostItem = {
        id: `ig-${Date.now()}`,
        imageUrl: '/assets/images/carregadeira_1.jpg',
        caption: 'Nova publicação da COMMAQ no Instagram @commaqmt.',
        postUrl: ig.profileUrl || 'https://instagram.com/commaqmt/',
        dateLabel: 'Cuiabá · MT',
        mediaType: 'image',
        likesCount: 100
      };
      return {
        ...prev,
        instagramFeed: {
          ...ig,
          posts: [newPost, ...(ig.posts || [])]
        }
      };
    });
  };

  const handleRemoveInstagramPost = (index: number) => {
    setFormData((prev) => {
      const ig = prev.instagramFeed || DEFAULT_INSTAGRAM_FEED;
      const list = [...(ig.posts || [])];
      list.splice(index, 1);
      return {
        ...prev,
        instagramFeed: {
          ...ig,
          posts: list
        }
      };
    });
  };

  const handleSave = () => {
    onSave(formData);
    setSavedSuccess(true);
    setTimeout(() => {
      setSavedSuccess(false);
    }, 2500);
  };

  const handleReset = () => {
    if (window.confirm('Tem certeza que deseja restaurar todos os textos e imagens para o padrão oficial?')) {
      setFormData(DEFAULT_SITE_MANAGER_CONTENT);
      onSave(DEFAULT_SITE_MANAGER_CONTENT);
      setSavedSuccess(true);
      setTimeout(() => setSavedSuccess(false), 2500);
    }
  };

  const handleExportJson = () => {
    const dataStr = 'data:text/json;charset=utf-8,' + encodeURIComponent(JSON.stringify(formData, null, 2));
    const downloadAnchor = document.createElement('a');
    downloadAnchor.setAttribute('href', dataStr);
    downloadAnchor.setAttribute('download', `commaq-gerenciador-site-${new Date().toISOString().slice(0, 10)}.json`);
    document.body.appendChild(downloadAnchor);
    downloadAnchor.click();
    downloadAnchor.remove();
  };

  return (
    <div className="fixed inset-0 z-50 bg-slate-950/85 backdrop-blur-sm flex items-center justify-center p-3 sm:p-5 overflow-y-auto">
      <div className="bg-white rounded-2xl shadow-2xl border border-slate-300 w-full max-w-5xl flex flex-col max-h-[92vh] overflow-hidden animate-in fade-in zoom-in-95 duration-200 text-slate-800">
        
        {/* Modal Header */}
        <div className="bg-slate-900 text-white px-5 sm:px-6 py-4 flex items-center justify-between border-b border-slate-800 shrink-0">
          <div className="flex items-center gap-3">
            <div className="w-10 h-10 rounded-xl bg-amber-500 text-slate-950 font-black flex items-center justify-center text-lg shadow">
              <Sliders className="w-5 h-5 text-slate-950" />
            </div>
            <div>
              <div className="flex items-center gap-2">
                <h3 className="font-extrabold text-base sm:text-lg leading-tight text-white">
                  Gerenciador do Site (CPT)
                </h3>
                <span className="bg-amber-500 text-slate-950 text-[10px] font-black px-2 py-0.5 rounded uppercase tracking-wider">
                  Live Editor
                </span>
              </div>
              <p className="text-xs text-slate-400">
                Edite todos os textos, imagens de background, fotos institucionais, categorias, cabeçalho e rodapé.
              </p>
            </div>
          </div>

          <button 
            type="button"
            onClick={onClose}
            className="p-2 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 transition-colors cursor-pointer"
            title="Fechar Gerenciador"
          >
            <X className="w-5 h-5" />
          </button>
        </div>

        {/* Top Main Navigation Tabs */}
        <div className="bg-slate-100 border-b border-slate-200 px-4 sm:px-6 flex items-center gap-2 overflow-x-auto shrink-0 py-2 scrollbar-none">
          <button
            type="button"
            onClick={() => setActiveTab('home')}
            className={`flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold transition-all cursor-pointer whitespace-nowrap ${
              activeTab === 'home'
                ? 'bg-amber-500 text-slate-950 shadow-sm'
                : 'text-slate-600 hover:text-slate-950 hover:bg-slate-200/60'
            }`}
          >
            <Home className="w-4 h-4" />
            <span>Página Inicial (Home)</span>
          </button>

          <button
            type="button"
            onClick={() => setActiveTab('heroFinder')}
            className={`flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold transition-all cursor-pointer whitespace-nowrap ${
              activeTab === 'heroFinder'
                ? 'bg-amber-500 text-slate-950 shadow-sm'
                : 'text-slate-600 hover:text-slate-950 hover:bg-slate-200/60'
            }`}
          >
            <Search className="w-4 h-4" />
            <span>Localizador Hero (CPT)</span>
          </button>

          <button
            type="button"
            onClick={() => setActiveTab('partnerBrands')}
            className={`flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold transition-all cursor-pointer whitespace-nowrap ${
              activeTab === 'partnerBrands'
                ? 'bg-amber-500 text-slate-950 shadow-sm'
                : 'text-slate-600 hover:text-slate-950 hover:bg-slate-200/60'
            }`}
          >
            <Award className="w-4 h-4" />
            <span>Marcas Parceiras ({formData.partnerBrands?.items?.length || 11})</span>
          </button>

          <button
            type="button"
            onClick={() => setActiveTab('services')}
            className={`flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold transition-all cursor-pointer whitespace-nowrap ${
              activeTab === 'services'
                ? 'bg-amber-500 text-slate-950 shadow-sm'
                : 'text-slate-600 hover:text-slate-950 hover:bg-slate-200/60'
            }`}
          >
            <Wrench className="w-4 h-4" />
            <span>Nossos Serviços</span>
          </button>

          <button
            type="button"
            onClick={() => setActiveTab('instagram')}
            className={`flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold transition-all cursor-pointer whitespace-nowrap ${
              activeTab === 'instagram'
                ? 'bg-amber-500 text-slate-950 shadow-sm'
                : 'text-slate-600 hover:text-slate-950 hover:bg-slate-200/60'
            }`}
          >
            <Instagram className="w-4 h-4" />
            <span>Feed Instagram ({formData.instagramFeed?.posts?.length || 8})</span>
          </button>

          <button
            type="button"
            onClick={() => setActiveTab('categories')}
            className={`flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold transition-all cursor-pointer whitespace-nowrap ${
              activeTab === 'categories'
                ? 'bg-amber-500 text-slate-950 shadow-sm'
                : 'text-slate-600 hover:text-slate-950 hover:bg-slate-200/60'
            }`}
          >
            <Layers className="w-4 h-4" />
            <span>Categorias &amp; Departamentos ({formData.categories.length})</span>
          </button>

          <button
            type="button"
            onClick={() => setActiveTab('header')}
            className={`flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold transition-all cursor-pointer whitespace-nowrap ${
              activeTab === 'header'
                ? 'bg-amber-500 text-slate-950 shadow-sm'
                : 'text-slate-600 hover:text-slate-950 hover:bg-slate-200/60'
            }`}
          >
            <LayoutTemplate className="w-4 h-4" />
            <span>Header (Cabeçalho)</span>
          </button>

          <button
            type="button"
            onClick={() => setActiveTab('footer')}
            className={`flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold transition-all cursor-pointer whitespace-nowrap ${
              activeTab === 'footer'
                ? 'bg-amber-500 text-slate-950 shadow-sm'
                : 'text-slate-600 hover:text-slate-950 hover:bg-slate-200/60'
            }`}
          >
            <CreditCard className="w-4 h-4" />
            <span>Rodapé (Footer &amp; Pagamentos)</span>
          </button>
        </div>

        {/* Tab Content Body */}
        <div className="flex-1 overflow-y-auto p-5 sm:p-6 space-y-6">
          
          {/* TAB 1: PÁGINA INICIAL */}
          {activeTab === 'home' && (
            <div className="space-y-6">
              {/* Home Sub Tabs */}
              <div className="flex items-center gap-1.5 p-1 bg-slate-100 rounded-xl max-w-full overflow-x-auto scrollbar-none border border-slate-200">
                {[
                  { id: 'hero', label: '1. Hero & Banner de Fundo' },
                  { id: 'about', label: '2. Quem Somos & Fotos Sede' },
                  { id: 'why', label: '3. 4 Pilares / Diferenciais' },
                  { id: 'machines', label: '4. Máquinas em Destaque' },
                  { id: 'contact', label: '5. Canais de Contato' }
                ].map((sub) => (
                  <button
                    key={sub.id}
                    type="button"
                    onClick={() => setHomeSubTab(sub.id as any)}
                    className={`px-3 py-1.5 rounded-lg text-xs font-bold transition-all whitespace-nowrap cursor-pointer ${
                      homeSubTab === sub.id
                        ? 'bg-white text-slate-950 shadow-xs border border-slate-200'
                        : 'text-slate-600 hover:text-slate-950'
                    }`}
                  >
                    {sub.label}
                  </button>
                ))}
              </div>

              {/* Sub 1: Hero */}
              {homeSubTab === 'hero' && (
                <div className="space-y-4">
                  <div className="p-4 bg-amber-50/60 border border-amber-200 rounded-xl">
                    <label className="block text-xs font-bold text-amber-950 uppercase tracking-wider mb-1">
                      Imagem de Background do Hero Banner (Primeira Seção)
                    </label>
                    <p className="text-xs text-amber-800 mb-2">
                      Insira a URL de uma foto de máquina pesada, escavadeira, trator ou canteiro de obras. Ela ficará no fundo da primeira seção com efeito cinematográfico.
                    </p>
                    <div className="flex items-center gap-3">
                      <input
                        type="text"
                        value={formData.homeHero.backgroundBannerUrl}
                        onChange={(e) => handleTextChange('homeHero', 'backgroundBannerUrl', e.target.value)}
                        placeholder="https://... ou /assets/..."
                        className="flex-1 bg-white border border-slate-300 rounded-lg px-3.5 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-500"
                      />
                      {formData.homeHero.backgroundBannerUrl && (
                        <div className="w-14 h-10 rounded-lg overflow-hidden border border-slate-300 shrink-0 bg-slate-900">
                          <img 
                            src={formData.homeHero.backgroundBannerUrl} 
                            alt="Preview Hero" 
                            className="w-full h-full object-cover" 
                          />
                        </div>
                      )}
                    </div>
                  </div>

                  <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                      <label className="block text-xs font-bold text-slate-700 mb-1">Tag / Selo do Topo</label>
                      <input
                        type="text"
                        value={formData.homeHero.topBadge}
                        onChange={(e) => handleTextChange('homeHero', 'topBadge', e.target.value)}
                        className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3.5 py-2 text-xs"
                      />
                    </div>
                    <div>
                      <label className="block text-xs font-bold text-slate-700 mb-1">Selo Lateral</label>
                      <input
                        type="text"
                        value={formData.homeHero.toolBadge}
                        onChange={(e) => handleTextChange('homeHero', 'toolBadge', e.target.value)}
                        className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3.5 py-2 text-xs"
                      />
                    </div>
                  </div>

                  <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                      <label className="block text-xs font-bold text-slate-700 mb-1">Título Principal (Linha 1)</label>
                      <input
                        type="text"
                        value={formData.homeHero.titleMain}
                        onChange={(e) => handleTextChange('homeHero', 'titleMain', e.target.value)}
                        className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3.5 py-2 text-xs"
                      />
                    </div>
                    <div>
                      <label className="block text-xs font-bold text-slate-700 mb-1">Destaque Dourado (Linha 2)</label>
                      <input
                        type="text"
                        value={formData.homeHero.titleHighlight}
                        onChange={(e) => handleTextChange('homeHero', 'titleHighlight', e.target.value)}
                        className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3.5 py-2 text-xs font-bold text-amber-600"
                      />
                    </div>
                  </div>

                  <div>
                    <label className="block text-xs font-bold text-slate-700 mb-1">Descrição / Subtítulo Geral</label>
                    <textarea
                      rows={3}
                      value={formData.homeHero.description}
                      onChange={(e) => handleTextChange('homeHero', 'description', e.target.value)}
                      className="w-full bg-slate-50 border border-slate-300 rounded-lg p-3 text-xs leading-relaxed"
                    />
                  </div>

                  <div className="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                      <label className="block text-xs font-bold text-slate-700 mb-1">Botão 1 (Catálogo)</label>
                      <input
                        type="text"
                        value={formData.homeHero.btnCatalogText}
                        onChange={(e) => handleTextChange('homeHero', 'btnCatalogText', e.target.value)}
                        className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-2 text-xs"
                      />
                    </div>
                    <div>
                      <label className="block text-xs font-bold text-slate-700 mb-1">Botão 2 (WhatsApp)</label>
                      <input
                        type="text"
                        value={formData.homeHero.btnWhatsappText}
                        onChange={(e) => handleTextChange('homeHero', 'btnWhatsappText', e.target.value)}
                        className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-2 text-xs"
                      />
                    </div>
                    <div>
                      <label className="block text-xs font-bold text-slate-700 mb-1">Botão 3 (PDF)</label>
                      <input
                        type="text"
                        value={formData.homeHero.btnPdfText}
                        onChange={(e) => handleTextChange('homeHero', 'btnPdfText', e.target.value)}
                        className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-2 text-xs"
                      />
                    </div>
                  </div>

                  <div className="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                      <label className="block text-xs font-bold text-slate-700 mb-1">Garantia / Selo 1</label>
                      <input
                        type="text"
                        value={formData.homeHero.proof1}
                        onChange={(e) => handleTextChange('homeHero', 'proof1', e.target.value)}
                        className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-1.5 text-xs"
                      />
                    </div>
                    <div>
                      <label className="block text-xs font-bold text-slate-700 mb-1">Garantia / Selo 2</label>
                      <input
                        type="text"
                        value={formData.homeHero.proof2}
                        onChange={(e) => handleTextChange('homeHero', 'proof2', e.target.value)}
                        className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-1.5 text-xs"
                      />
                    </div>
                    <div>
                      <label className="block text-xs font-bold text-slate-700 mb-1">Garantia / Selo 3</label>
                      <input
                        type="text"
                        value={formData.homeHero.proof3}
                        onChange={(e) => handleTextChange('homeHero', 'proof3', e.target.value)}
                        className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-1.5 text-xs"
                      />
                    </div>
                  </div>
                </div>
              )}

              {/* Sub 2: Quem Somos */}
              {homeSubTab === 'about' && (
                <div className="space-y-4">
                  <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div className="p-3 bg-slate-50 border border-slate-200 rounded-xl">
                      <label className="block text-xs font-bold text-slate-700 mb-1">Foto da Fachada e Sede (URL)</label>
                      <div className="flex items-center gap-2">
                        <input
                          type="text"
                          value={formData.homeAbout.fachadaImgUrl}
                          onChange={(e) => handleTextChange('homeAbout', 'fachadaImgUrl', e.target.value)}
                          className="flex-1 bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-xs"
                        />
                        {formData.homeAbout.fachadaImgUrl && (
                          <img src={formData.homeAbout.fachadaImgUrl} alt="Fachada" className="w-10 h-10 object-cover rounded-lg border border-slate-300 shrink-0" />
                        )}
                      </div>
                    </div>

                    <div className="p-3 bg-slate-50 border border-slate-200 rounded-xl">
                      <label className="block text-xs font-bold text-slate-700 mb-1">Foto da Placa Oficial (URL)</label>
                      <div className="flex items-center gap-2">
                        <input
                          type="text"
                          value={formData.homeAbout.placaImgUrl}
                          onChange={(e) => handleTextChange('homeAbout', 'placaImgUrl', e.target.value)}
                          className="flex-1 bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-xs"
                        />
                        {formData.homeAbout.placaImgUrl && (
                          <img src={formData.homeAbout.placaImgUrl} alt="Placa" className="w-10 h-10 object-cover rounded-lg border border-slate-300 shrink-0" />
                        )}
                      </div>
                    </div>
                  </div>

                  <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                      <label className="block text-xs font-bold text-slate-700 mb-1">Número de Anos (+20 Anos)</label>
                      <input
                        type="text"
                        value={formData.homeAbout.yearsBadgeNumber}
                        onChange={(e) => handleTextChange('homeAbout', 'yearsBadgeNumber', e.target.value)}
                        className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-1.5 text-xs font-black text-amber-600"
                      />
                    </div>
                    <div>
                      <label className="block text-xs font-bold text-slate-700 mb-1">Texto do Badge de Experiência</label>
                      <input
                        type="text"
                        value={formData.homeAbout.yearsBadgeText}
                        onChange={(e) => handleTextChange('homeAbout', 'yearsBadgeText', e.target.value)}
                        className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-1.5 text-xs"
                      />
                    </div>
                  </div>

                  <div>
                    <label className="block text-xs font-bold text-slate-700 mb-1">Título da Seção Quem Somos</label>
                    <input
                      type="text"
                      value={formData.homeAbout.title}
                      onChange={(e) => handleTextChange('homeAbout', 'title', e.target.value)}
                      className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3.5 py-2 text-xs font-bold"
                    />
                  </div>

                  <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                      <label className="block text-xs font-bold text-slate-700 mb-1">Parágrafo 1</label>
                      <textarea
                        rows={3}
                        value={formData.homeAbout.p1}
                        onChange={(e) => handleTextChange('homeAbout', 'p1', e.target.value)}
                        className="w-full bg-slate-50 border border-slate-300 rounded-lg p-2.5 text-xs"
                      />
                    </div>
                    <div>
                      <label className="block text-xs font-bold text-slate-700 mb-1">Parágrafo 2</label>
                      <textarea
                        rows={3}
                        value={formData.homeAbout.p2}
                        onChange={(e) => handleTextChange('homeAbout', 'p2', e.target.value)}
                        className="w-full bg-slate-50 border border-slate-300 rounded-lg p-2.5 text-xs"
                      />
                    </div>
                  </div>

                  <div>
                    <label className="block text-xs font-bold text-slate-700 mb-1">URL do Vídeo Institucional / Drone (MP4)</label>
                    <input
                      type="text"
                      value={formData.homeAbout.videoUrl}
                      onChange={(e) => handleTextChange('homeAbout', 'videoUrl', e.target.value)}
                      className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3.5 py-2 text-xs"
                    />
                  </div>

                  <div>
                    <label className="block text-xs font-bold text-slate-700 mb-1">Endereço da Matriz (Card Sobreposto)</label>
                    <input
                      type="text"
                      value={formData.homeAbout.addressCardText}
                      onChange={(e) => handleTextChange('homeAbout', 'addressCardText', e.target.value)}
                      className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3.5 py-2 text-xs"
                    />
                  </div>
                </div>
              )}

              {/* Sub 3: 4 Pilares */}
              {homeSubTab === 'why' && (
                <div className="space-y-4">
                  <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                      <label className="block text-xs font-bold text-slate-700 mb-1">Título da Seção de Diferenciais</label>
                      <input
                        type="text"
                        value={formData.homeWhy.title}
                        onChange={(e) => handleTextChange('homeWhy', 'title', e.target.value)}
                        className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-1.5 text-xs font-bold"
                      />
                    </div>
                    <div>
                      <label className="block text-xs font-bold text-slate-700 mb-1">Subtítulo</label>
                      <input
                        type="text"
                        value={formData.homeWhy.desc}
                        onChange={(e) => handleTextChange('homeWhy', 'desc', e.target.value)}
                        className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-1.5 text-xs"
                      />
                    </div>
                  </div>

                  <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div className="p-3 bg-slate-50 border border-slate-200 rounded-xl space-y-2">
                      <label className="block text-xs font-bold text-slate-800">Pilar 1</label>
                      <input
                        type="text"
                        value={formData.homeWhy.p1Title}
                        onChange={(e) => handleTextChange('homeWhy', 'p1Title', e.target.value)}
                        className="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-xs font-bold"
                      />
                      <textarea
                        rows={2}
                        value={formData.homeWhy.p1Desc}
                        onChange={(e) => handleTextChange('homeWhy', 'p1Desc', e.target.value)}
                        className="w-full bg-white border border-slate-300 rounded-lg p-2 text-xs"
                      />
                    </div>

                    <div className="p-3 bg-slate-50 border border-slate-200 rounded-xl space-y-2">
                      <label className="block text-xs font-bold text-slate-800">Pilar 2</label>
                      <input
                        type="text"
                        value={formData.homeWhy.p2Title}
                        onChange={(e) => handleTextChange('homeWhy', 'p2Title', e.target.value)}
                        className="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-xs font-bold"
                      />
                      <textarea
                        rows={2}
                        value={formData.homeWhy.p2Desc}
                        onChange={(e) => handleTextChange('homeWhy', 'p2Desc', e.target.value)}
                        className="w-full bg-white border border-slate-300 rounded-lg p-2 text-xs"
                      />
                    </div>

                    <div className="p-3 bg-slate-50 border border-slate-200 rounded-xl space-y-2">
                      <label className="block text-xs font-bold text-slate-800">Pilar 3</label>
                      <input
                        type="text"
                        value={formData.homeWhy.p3Title}
                        onChange={(e) => handleTextChange('homeWhy', 'p3Title', e.target.value)}
                        className="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-xs font-bold"
                      />
                      <textarea
                        rows={2}
                        value={formData.homeWhy.p3Desc}
                        onChange={(e) => handleTextChange('homeWhy', 'p3Desc', e.target.value)}
                        className="w-full bg-white border border-slate-300 rounded-lg p-2 text-xs"
                      />
                    </div>

                    <div className="p-3 bg-slate-50 border border-slate-200 rounded-xl space-y-2">
                      <label className="block text-xs font-bold text-slate-800">Pilar 4</label>
                      <input
                        type="text"
                        value={formData.homeWhy.p4Title}
                        onChange={(e) => handleTextChange('homeWhy', 'p4Title', e.target.value)}
                        className="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-xs font-bold"
                      />
                      <textarea
                        rows={2}
                        value={formData.homeWhy.p4Desc}
                        onChange={(e) => handleTextChange('homeWhy', 'p4Desc', e.target.value)}
                        className="w-full bg-white border border-slate-300 rounded-lg p-2 text-xs"
                      />
                    </div>
                  </div>
                </div>
              )}

              {/* Sub 4: Máquinas */}
              {homeSubTab === 'machines' && (
                <div className="space-y-4">
                  <div>
                    <label className="block text-xs font-bold text-slate-700 mb-1">Título da Seção de Máquinas</label>
                    <input
                      type="text"
                      value={formData.homeMachines.title}
                      onChange={(e) => handleTextChange('homeMachines', 'title', e.target.value)}
                      className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3.5 py-2 text-xs font-bold"
                    />
                  </div>
                  <div>
                    <label className="block text-xs font-bold text-slate-700 mb-1">Subtítulo / Descrição</label>
                    <textarea
                      rows={2}
                      value={formData.homeMachines.desc}
                      onChange={(e) => handleTextChange('homeMachines', 'desc', e.target.value)}
                      className="w-full bg-slate-50 border border-slate-300 rounded-lg p-2.5 text-xs"
                    />
                  </div>
                  <div>
                    <label className="block text-xs font-bold text-slate-700 mb-1">Texto do Botão de Cotação de Máquinas</label>
                    <input
                      type="text"
                      value={formData.homeMachines.ctaText}
                      onChange={(e) => handleTextChange('homeMachines', 'ctaText', e.target.value)}
                      className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3.5 py-2 text-xs"
                    />
                  </div>
                </div>
              )}

              {/* Sub 5: Contato */}
              {homeSubTab === 'contact' && (
                <div className="space-y-4">
                  <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                      <label className="block text-xs font-bold text-slate-700 mb-1">Selo / Badge da Seção</label>
                      <input
                        type="text"
                        value={formData.homeContact.badge}
                        onChange={(e) => handleTextChange('homeContact', 'badge', e.target.value)}
                        className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-1.5 text-xs"
                      />
                    </div>
                    <div>
                      <label className="block text-xs font-bold text-slate-700 mb-1">Título Principal (#contato)</label>
                      <input
                        type="text"
                        value={formData.homeContact.title}
                        onChange={(e) => handleTextChange('homeContact', 'title', e.target.value)}
                        className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-1.5 text-xs font-bold"
                      />
                    </div>
                  </div>

                  <div>
                    <label className="block text-xs font-bold text-slate-700 mb-1">Descrição da Seção de Contato</label>
                    <textarea
                      rows={2}
                      value={formData.homeContact.desc}
                      onChange={(e) => handleTextChange('homeContact', 'desc', e.target.value)}
                      className="w-full bg-slate-50 border border-slate-300 rounded-lg p-2.5 text-xs"
                    />
                  </div>

                  <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                      <label className="block text-xs font-bold text-slate-700 mb-1">Título do Formulário</label>
                      <input
                        type="text"
                        value={formData.homeContact.formTitle || 'Envie Sua Mensagem ou Solicitação'}
                        onChange={(e) => handleTextChange('homeContact', 'formTitle', e.target.value)}
                        className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-1.5 text-xs"
                      />
                    </div>
                    <div>
                      <label className="block text-xs font-bold text-slate-700 mb-1">Subtítulo do Formulário</label>
                      <input
                        type="text"
                        value={formData.homeContact.formSubtitle || 'Preencha os campos abaixo e nosso consultor entrará em contato prontamente:'}
                        onChange={(e) => handleTextChange('homeContact', 'formSubtitle', e.target.value)}
                        className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-1.5 text-xs"
                      />
                    </div>
                  </div>

                  <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                      <label className="block text-xs font-bold text-slate-700 mb-1">Telefone Principal</label>
                      <input
                        type="text"
                        value={formData.homeContact.phone}
                        onChange={(e) => handleTextChange('homeContact', 'phone', e.target.value)}
                        className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-1.5 text-xs"
                      />
                    </div>
                    <div>
                      <label className="block text-xs font-bold text-slate-700 mb-1">WhatsApp de Vendas</label>
                      <input
                        type="text"
                        value={formData.homeContact.whatsapp}
                        onChange={(e) => handleTextChange('homeContact', 'whatsapp', e.target.value)}
                        className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-1.5 text-xs"
                      />
                    </div>
                    <div>
                      <label className="block text-xs font-bold text-slate-700 mb-1">E-mail Comercial</label>
                      <input
                        type="email"
                        value={formData.homeContact.email}
                        onChange={(e) => handleTextChange('homeContact', 'email', e.target.value)}
                        className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-1.5 text-xs"
                      />
                    </div>
                    <div>
                      <label className="block text-xs font-bold text-slate-700 mb-1">Horário de Funcionamento</label>
                      <input
                        type="text"
                        value={formData.homeContact.hours}
                        onChange={(e) => handleTextChange('homeContact', 'hours', e.target.value)}
                        className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-1.5 text-xs"
                      />
                    </div>
                  </div>

                  <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                      <label className="block text-xs font-bold text-slate-700 mb-1">Endereço Completo</label>
                      <input
                        type="text"
                        value={formData.homeContact.address}
                        onChange={(e) => handleTextChange('homeContact', 'address', e.target.value)}
                        className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3.5 py-2 text-xs"
                      />
                    </div>
                    <div>
                      <label className="block text-xs font-bold text-slate-700 mb-1">Cidade / Estado / CEP</label>
                      <input
                        type="text"
                        value={formData.homeContact.cityState || 'Cuiabá - Mato Grosso • CEP 78098-350'}
                        onChange={(e) => handleTextChange('homeContact', 'cityState', e.target.value)}
                        className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3.5 py-2 text-xs"
                      />
                    </div>
                  </div>

                  <div className="p-4 bg-blue-50/70 border border-blue-200 rounded-xl space-y-3">
                    <span className="text-xs font-black text-blue-950 uppercase tracking-wider block">
                      Localização Google Maps (#contato)
                    </span>
                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                      <div>
                        <label className="block text-[11px] font-bold text-slate-700 mb-1">Endereço / Busca no Google Maps</label>
                        <input
                          type="text"
                          value={formData.homeContact.mapsQuery || 'Rua S, 269, Distrito Industrial, Cuiaba - MT'}
                          onChange={(e) => handleTextChange('homeContact', 'mapsQuery', e.target.value)}
                          className="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-xs"
                          placeholder="Rua S, 269, Distrito Industrial, Cuiaba - MT"
                        />
                      </div>
                      <div>
                        <label className="block text-[11px] font-bold text-slate-700 mb-1">URL Embed Personalizada do Google Maps (Opcional)</label>
                        <input
                          type="text"
                          value={formData.homeContact.mapsEmbedUrl || ''}
                          onChange={(e) => handleTextChange('homeContact', 'mapsEmbedUrl', e.target.value)}
                          className="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-xs font-mono"
                          placeholder="https://www.google.com/maps/embed?..."
                        />
                      </div>
                    </div>
                  </div>
                </div>
              )}
            </div>
          )}

          {/* TAB: LOCALIZADOR HERO (CPT) */}
          {activeTab === 'heroFinder' && (() => {
            const hf = formData.heroFinder || DEFAULT_HERO_FINDER;
            const categoryAssociationOptions = [
              { slug: '', label: 'Não associar (usar filtro padrão)' },
              { slug: 'all', label: 'Todos os Produtos (Catálogo Geral)' },
              ...formData.categories.map((cat) => ({
                slug: cat.id,
                label: `${cat.name} (${cat.id})`
              })),
              ...(formData.categories.some((c) => c.id === 'pecas')
                ? []
                : [{ slug: 'pecas', label: 'PEÇAS GERAIS (pecas)' }]),
              ...(formData.categories.some((c) => c.id === 'uso-e-consumo')
                ? []
                : [{ slug: 'uso-e-consumo', label: 'USO E CONSUMO (uso-e-consumo)' }])
            ];

            return (
              <div className="space-y-6">
                <div className="p-4 bg-amber-500/10 border border-amber-500/30 rounded-xl flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                  <div>
                    <h4 className="text-xs font-black text-amber-950 uppercase tracking-wider">
                      Localizador Rápido de Peças — Editor Completo (CPT)
                    </h4>
                    <p className="text-[11px] text-amber-900 mt-0.5">
                      Edite todos os títulos, rótulos (labels), placeholders, opções de Tipos de Máquina, Marcas e associe cada filtro diretamente a uma categoria do catálogo.
                    </p>
                  </div>
                  <button
                    type="button"
                    onClick={handleResetHeroFinder}
                    className="px-3 py-1.5 bg-slate-200 hover:bg-slate-300 text-slate-800 font-semibold text-xs rounded-lg transition-colors cursor-pointer shrink-0"
                  >
                    Restaurar Padrão do Localizador
                  </button>
                </div>

                {/* Textos Gerais do Bloco */}
                <div className="bg-white border border-slate-200 rounded-xl p-4 sm:p-5 space-y-4">
                  <h5 className="text-xs font-black uppercase tracking-wider text-slate-700 border-b border-slate-100 pb-2">
                    1. Textos do Cartão e Botão de Ação
                  </h5>

                  <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                      <label className="block text-[11px] font-bold text-slate-700 mb-1">Selo / Badge Superior</label>
                      <input
                        type="text"
                        value={hf.badgeText}
                        onChange={(e) => handleHeroFinderChange('badgeText', e.target.value)}
                        className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-2 text-xs"
                        placeholder="Ex: Localizador Rápido"
                      />
                    </div>
                    <div>
                      <label className="block text-[11px] font-bold text-slate-700 mb-1">Título Principal do Bloco</label>
                      <input
                        type="text"
                        value={hf.title}
                        onChange={(e) => handleHeroFinderChange('title', e.target.value)}
                        className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-2 text-xs font-bold"
                        placeholder="Localizador Rápido de Peças"
                      />
                    </div>
                    <div>
                      <label className="block text-[11px] font-bold text-slate-700 mb-1">Subtítulo Explicativo</label>
                      <input
                        type="text"
                        value={hf.subtitle}
                        onChange={(e) => handleHeroFinderChange('subtitle', e.target.value)}
                        className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-2 text-xs"
                        placeholder="Busque componentes compatíveis com seu maquinário"
                      />
                    </div>
                    <div>
                      <label className="block text-[11px] font-bold text-slate-700 mb-1">Texto do Botão de Filtrar</label>
                      <input
                        type="text"
                        value={hf.submitText}
                        onChange={(e) => handleHeroFinderChange('submitText', e.target.value)}
                        className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-2 text-xs font-bold"
                        placeholder="Filtrar no Catálogo"
                      />
                    </div>
                  </div>

                  <div className="pt-2 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
                    <label className="flex items-center gap-2 text-xs font-bold text-slate-700 cursor-pointer pb-2">
                      <input
                        type="checkbox"
                        checked={hf.showHelper}
                        onChange={(e) => handleHeroFinderChange('showHelper', e.target.checked)}
                        className="w-4 h-4 rounded accent-amber-500"
                      />
                      <span>Exibir rodapé de cotação por plaqueta</span>
                    </label>
                    <div>
                      <label className="block text-[11px] font-bold text-slate-700 mb-1">Texto Auxiliar</label>
                      <input
                        type="text"
                        value={hf.helperText}
                        onChange={(e) => handleHeroFinderChange('helperText', e.target.value)}
                        className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-2 text-xs"
                      />
                    </div>
                    <div>
                      <label className="block text-[11px] font-bold text-slate-700 mb-1">Texto do Link (Plaqueta)</label>
                      <input
                        type="text"
                        value={hf.helperLinkText}
                        onChange={(e) => handleHeroFinderChange('helperLinkText', e.target.value)}
                        className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-2 text-xs font-bold text-amber-700"
                      />
                    </div>
                  </div>
                </div>

                {/* Campo 1: Tipo de Máquina */}
                <div className="bg-white border border-slate-200 rounded-xl p-4 sm:p-5 space-y-4">
                  <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
                    <div>
                      <h5 className="text-xs font-black uppercase tracking-wider text-slate-800">
                        2. Campo: Tipo de Máquina & Associação de Categorias
                      </h5>
                      <p className="text-[11px] text-slate-500">
                        Configure o título do campo, o rótulo inicial e associe cada tipo de equipamento a uma categoria do catálogo.
                      </p>
                    </div>
                    <label className="flex items-center gap-2 text-xs font-bold text-slate-700 cursor-pointer">
                      <input
                        type="checkbox"
                        checked={hf.typeEnabled}
                        onChange={(e) => handleHeroFinderChange('typeEnabled', e.target.checked)}
                        className="w-4 h-4 rounded accent-amber-500"
                      />
                      <span>Ativar Campo</span>
                    </label>
                  </div>

                  <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                      <label className="block text-[11px] font-bold text-slate-700 mb-1">Título do Campo (Label)</label>
                      <input
                        type="text"
                        value={hf.typeLabel}
                        onChange={(e) => handleHeroFinderChange('typeLabel', e.target.value)}
                        className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-2 text-xs font-semibold"
                        placeholder="Tipo de Máquina:"
                      />
                    </div>
                    <div>
                      <label className="block text-[11px] font-bold text-slate-700 mb-1">Texto da Opção Padrão (Todos)</label>
                      <input
                        type="text"
                        value={hf.typeDefaultLabel}
                        onChange={(e) => handleHeroFinderChange('typeDefaultLabel', e.target.value)}
                        className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-2 text-xs"
                        placeholder="Todos os Equipamentos"
                      />
                    </div>
                  </div>

                  <div className="space-y-2">
                    <div className="flex items-center justify-between">
                      <span className="text-[11px] font-bold text-slate-600 uppercase tracking-wider">
                        Opções de Tipo de Máquina ({hf.machineTypes.length})
                      </span>
                      <button
                        type="button"
                        onClick={() => handleAddHeroFinderOption('machineTypes')}
                        className="px-3 py-1.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs rounded-lg flex items-center gap-1 transition-colors cursor-pointer"
                      >
                        <Plus className="w-3.5 h-3.5" />
                        <span>Adicionar Tipo</span>
                      </button>
                    </div>

                    <div className="space-y-2">
                      {hf.machineTypes.map((opt, idx) => (
                        <div
                          key={`${opt.id}-${idx}`}
                          className="grid grid-cols-1 sm:grid-cols-12 gap-2 items-center p-2.5 bg-slate-50 border border-slate-200 rounded-lg"
                        >
                          <div className="sm:col-span-4">
                            <label className="block text-[10px] font-semibold text-slate-500 mb-0.5">Texto Exibido (Label)</label>
                            <input
                              type="text"
                              value={opt.label}
                              onChange={(e) => handleHeroFinderOptionChange('machineTypes', idx, 'label', e.target.value)}
                              className="w-full bg-white border border-slate-300 rounded px-2.5 py-1.5 text-xs font-semibold"
                              placeholder="Ex: Pá Carregadeira"
                            />
                          </div>
                          <div className="sm:col-span-3">
                            <label className="block text-[10px] font-semibold text-slate-500 mb-0.5">Valor do Filtro</label>
                            <input
                              type="text"
                              value={opt.value}
                              onChange={(e) => handleHeroFinderOptionChange('machineTypes', idx, 'value', e.target.value)}
                              className="w-full bg-white border border-slate-300 rounded px-2.5 py-1.5 text-xs font-mono"
                              placeholder="Pá Carregadeira"
                            />
                          </div>
                          <div className="sm:col-span-4">
                            <label className="block text-[10px] font-semibold text-slate-500 mb-0.5">Categoria Associada no Catálogo</label>
                            <select
                              value={opt.categorySlug || ''}
                              onChange={(e) => handleHeroFinderOptionChange('machineTypes', idx, 'categorySlug', e.target.value)}
                              className="w-full bg-white border border-slate-300 rounded px-2.5 py-1.5 text-xs text-slate-800"
                            >
                              {categoryAssociationOptions.map((c) => (
                                <option key={c.slug || 'none'} value={c.slug}>
                                  {c.label}
                                </option>
                              ))}
                            </select>
                          </div>
                          <div className="sm:col-span-1 flex justify-end pt-3 sm:pt-4">
                            <button
                              type="button"
                              onClick={() => handleRemoveHeroFinderOption('machineTypes', idx)}
                              className="p-1.5 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors cursor-pointer"
                              title="Remover tipo"
                            >
                              <Trash2 className="w-4 h-4" />
                            </button>
                          </div>
                        </div>
                      ))}
                    </div>
                  </div>
                </div>

                {/* Campo 2: Marca / Montadora */}
                <div className="bg-white border border-slate-200 rounded-xl p-4 sm:p-5 space-y-4">
                  <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
                    <div>
                      <h5 className="text-xs font-black uppercase tracking-wider text-slate-800">
                        3. Campo: Marca / Montadora & Associação Opcional
                      </h5>
                      <p className="text-[11px] text-slate-500">
                        Personalize o título, o texto inicial e a lista de fabricantes/marcas disponíveis no filtro.
                      </p>
                    </div>
                    <label className="flex items-center gap-2 text-xs font-bold text-slate-700 cursor-pointer">
                      <input
                        type="checkbox"
                        checked={hf.brandEnabled}
                        onChange={(e) => handleHeroFinderChange('brandEnabled', e.target.checked)}
                        className="w-4 h-4 rounded accent-amber-500"
                      />
                      <span>Ativar Campo</span>
                    </label>
                  </div>

                  <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                      <label className="block text-[11px] font-bold text-slate-700 mb-1">Título do Campo (Label)</label>
                      <input
                        type="text"
                        value={hf.brandLabel}
                        onChange={(e) => handleHeroFinderChange('brandLabel', e.target.value)}
                        className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-2 text-xs font-semibold"
                        placeholder="Marca / Montadora:"
                      />
                    </div>
                    <div>
                      <label className="block text-[11px] font-bold text-slate-700 mb-1">Texto da Opção Padrão (Todas)</label>
                      <input
                        type="text"
                        value={hf.brandDefaultLabel}
                        onChange={(e) => handleHeroFinderChange('brandDefaultLabel', e.target.value)}
                        className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-2 text-xs"
                        placeholder="Todas as Marcas"
                      />
                    </div>
                  </div>

                  <div className="space-y-2">
                    <div className="flex items-center justify-between">
                      <span className="text-[11px] font-bold text-slate-600 uppercase tracking-wider">
                        Marcas Disponíveis no Filtro ({hf.brands.length})
                      </span>
                      <button
                        type="button"
                        onClick={() => handleAddHeroFinderOption('brands')}
                        className="px-3 py-1.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs rounded-lg flex items-center gap-1 transition-colors cursor-pointer"
                      >
                        <Plus className="w-3.5 h-3.5" />
                        <span>Adicionar Marca</span>
                      </button>
                    </div>

                    <div className="space-y-2.5">
                      {hf.brands.map((opt, idx) => (
                        <div
                          key={`${opt.id}-${idx}`}
                          className="p-3 bg-slate-50 border border-slate-200 rounded-lg space-y-2.5"
                        >
                          <div className="grid grid-cols-1 sm:grid-cols-12 gap-2 items-center">
                            <div className="sm:col-span-4">
                              <label className="block text-[10px] font-semibold text-slate-500 mb-0.5">Texto Exibido (Label)</label>
                              <input
                                type="text"
                                value={opt.label}
                                onChange={(e) => handleHeroFinderOptionChange('brands', idx, 'label', e.target.value)}
                                className="w-full bg-white border border-slate-300 rounded px-2.5 py-1.5 text-xs font-semibold"
                                placeholder="Ex: Caterpillar (CAT)"
                              />
                            </div>
                            <div className="sm:col-span-3">
                              <label className="block text-[10px] font-semibold text-slate-500 mb-0.5">Valor da Marca</label>
                              <input
                                type="text"
                                value={opt.value}
                                onChange={(e) => handleHeroFinderOptionChange('brands', idx, 'value', e.target.value)}
                                className="w-full bg-white border border-slate-300 rounded px-2.5 py-1.5 text-xs font-mono"
                                placeholder="Caterpillar"
                              />
                            </div>
                            <div className="sm:col-span-4">
                              <label className="block text-[10px] font-semibold text-slate-500 mb-0.5">Categoria Associada (Opcional)</label>
                              <select
                                value={opt.categorySlug || ''}
                                onChange={(e) => handleHeroFinderOptionChange('brands', idx, 'categorySlug', e.target.value)}
                                className="w-full bg-white border border-slate-300 rounded px-2.5 py-1.5 text-xs text-slate-800"
                              >
                                {categoryAssociationOptions.map((c) => (
                                  <option key={c.slug || 'none'} value={c.slug}>
                                    {c.label}
                                  </option>
                                ))}
                              </select>
                            </div>
                            <div className="sm:col-span-1 flex justify-end pt-3 sm:pt-4">
                              <button
                                type="button"
                                onClick={() => handleRemoveHeroFinderOption('brands', idx)}
                                className="p-1.5 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors cursor-pointer"
                                title="Remover marca"
                              >
                                <Trash2 className="w-4 h-4" />
                              </button>
                            </div>
                          </div>

                          <div className="pt-2 border-t border-slate-200/80">
                            <span className="block text-[10px] font-bold text-slate-600 uppercase tracking-wider mb-1.5">
                              Exibir esta marca para os Tipos de Máquina: <span className="font-normal text-slate-400 normal-case">(se nenhum marcado, aparece em todos)</span>
                            </span>
                            <div className="flex flex-wrap gap-2">
                              {hf.machineTypes.map((mt) => {
                                const checked = Array.isArray(opt.machineTypes) && opt.machineTypes.includes(mt.value);
                                return (
                                  <label
                                    key={`${opt.id}-${mt.value}`}
                                    className={`inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md border text-[11px] font-medium cursor-pointer transition-colors ${
                                      checked
                                        ? 'bg-amber-500/15 border-amber-500 text-amber-950 font-semibold'
                                        : 'bg-white border-slate-200 text-slate-600 hover:border-slate-300'
                                    }`}
                                  >
                                    <input
                                      type="checkbox"
                                      checked={checked}
                                      onChange={() => handleToggleBrandMachineType(idx, mt.value)}
                                      className="w-3.5 h-3.5 rounded accent-amber-500"
                                    />
                                    <span>{mt.label}</span>
                                  </label>
                                );
                              })}
                            </div>
                          </div>
                        </div>
                      ))}
                    </div>
                  </div>
                </div>

                {/* Campo 3: Código da Peça ou Palavra-chave */}
                <div className="bg-white border border-slate-200 rounded-xl p-4 sm:p-5 space-y-4">
                  <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
                    <div>
                      <h5 className="text-xs font-black uppercase tracking-wider text-slate-800">
                        4. Campo: Código da Peça ou Palavra-chave
                      </h5>
                      <p className="text-[11px] text-slate-500">
                        Edite o rótulo (label) e o texto de exemplo (placeholder) do campo de busca livre.
                      </p>
                    </div>
                    <label className="flex items-center gap-2 text-xs font-bold text-slate-700 cursor-pointer">
                      <input
                        type="checkbox"
                        checked={hf.keywordEnabled}
                        onChange={(e) => handleHeroFinderChange('keywordEnabled', e.target.checked)}
                        className="w-4 h-4 rounded accent-amber-500"
                      />
                      <span>Ativar Campo</span>
                    </label>
                  </div>

                  <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                      <label className="block text-[11px] font-bold text-slate-700 mb-1">Título do Campo (Label)</label>
                      <input
                        type="text"
                        value={hf.keywordLabel}
                        onChange={(e) => handleHeroFinderChange('keywordLabel', e.target.value)}
                        className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-2 text-xs font-semibold"
                        placeholder="Código da Peça ou Palavra-chave:"
                      />
                    </div>
                    <div>
                      <label className="block text-[11px] font-bold text-slate-700 mb-1">Placeholder (Exemplo no Campo)</label>
                      <input
                        type="text"
                        value={hf.keywordPlaceholder}
                        onChange={(e) => handleHeroFinderChange('keywordPlaceholder', e.target.value)}
                        className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-2 text-xs"
                        placeholder="Ex: 1U3352, Corrente, Bomba, Filtro..."
                      />
                    </div>
                  </div>
                </div>
              </div>
            );
          })()}

          {/* TAB: MARCAS PARCEIRAS (CARROSSEL) */}
          {activeTab === 'partnerBrands' && (
            <div className="space-y-6">
              <div className="p-4 bg-amber-500/10 border border-amber-500/30 rounded-xl space-y-3">
                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                  <div>
                    <h4 className="text-xs font-black text-amber-950 uppercase tracking-wider">
                      🤝 Configurações da Seção de Marcas Parceiras
                    </h4>
                    <p className="text-[11px] text-amber-900 mt-0.5">
                      Edite os textos de introdução e adicione, edite ou remova as logos exibidas no carrossel.
                    </p>
                  </div>
                  <div className="flex items-center gap-2">
                    <button
                      type="button"
                      onClick={handleAddBrand}
                      className="px-3 py-1.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs rounded-lg flex items-center gap-1.5 transition-colors cursor-pointer shadow-xs"
                    >
                      <Plus className="w-3.5 h-3.5" />
                      <span>Adicionar Marca</span>
                    </button>
                    <button
                      type="button"
                      onClick={handleResetBrands}
                      className="px-3 py-1.5 bg-slate-200 hover:bg-slate-300 text-slate-700 font-semibold text-xs rounded-lg transition-colors cursor-pointer"
                      title="Restaurar a lista original das 11 marcas enviadas"
                    >
                      <span>Restaurar 11 Marcas</span>
                    </button>
                  </div>
                </div>

                <div className="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2">
                  <div>
                    <label className="block text-[11px] font-bold text-slate-700 mb-1">Tag / Selo do Topo</label>
                    <input
                      type="text"
                      value={formData.partnerBrands?.sectionTag || 'Multimarcas Homologadas'}
                      onChange={(e) => handleBrandSectionChange('sectionTag', e.target.value)}
                      className="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-xs font-semibold text-slate-900"
                    />
                  </div>
                  <div>
                    <label className="block text-[11px] font-bold text-slate-700 mb-1">Título da Seção</label>
                    <input
                      type="text"
                      value={formData.partnerBrands?.sectionTitle || 'Marcas Parceiras & Linhas Atendidas'}
                      onChange={(e) => handleBrandSectionChange('sectionTitle', e.target.value)}
                      className="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-xs font-bold text-slate-900"
                    />
                  </div>
                  <div>
                    <label className="block text-[11px] font-bold text-slate-700 mb-1">Subtítulo / Descrição Curta</label>
                    <input
                      type="text"
                      value={formData.partnerBrands?.sectionSubtitle || 'Peças de reposição e conjuntos homologados para as principais fabricantes do mercado.'}
                      onChange={(e) => handleBrandSectionChange('sectionSubtitle', e.target.value)}
                      className="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-xs text-slate-700"
                    />
                  </div>
                </div>
              </div>

              {/* Lista de Logos com Proporção Visual Idêntica */}
              <div className="space-y-3">
                <div className="flex items-center justify-between">
                  <h5 className="text-xs font-bold text-slate-800 uppercase tracking-wider">
                    Logos Ativas no Carrossel ({formData.partnerBrands?.items?.length || DEFAULT_PARTNER_BRANDS.length})
                  </h5>
                  <span className="text-[11px] text-slate-500">
                    Todas as logos são renderizadas no carrossel com caixas de mesma proporção óptica.
                  </span>
                </div>

                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
                  {(formData.partnerBrands?.items || DEFAULT_PARTNER_BRANDS).map((brand, idx) => (
                    <div 
                      key={`${brand.id}-${idx}`}
                      className="p-3 bg-white border border-slate-200 rounded-xl shadow-xs space-y-2.5 relative group hover:border-amber-400 transition-colors"
                    >
                      <div className="flex items-center gap-3">
                        {/* Caixa Proporcional Idêntica da Logo */}
                        <div className="w-20 h-14 bg-slate-50 border border-slate-200 rounded-lg p-1.5 flex items-center justify-center shrink-0">
                          <img
                            src={brand.logoUrl}
                            alt={brand.name}
                            className="max-h-10 max-w-[68px] w-auto h-auto object-contain"
                            onError={(e) => {
                              (e.currentTarget as HTMLElement).style.display = 'none';
                            }}
                          />
                        </div>

                        <div className="flex-1 min-w-0">
                          <span className="text-[10px] font-mono text-slate-400 block">#{idx + 1} ID: {brand.id}</span>
                          <input
                            type="text"
                            value={brand.name}
                            onChange={(e) => handleBrandChange(idx, 'name', e.target.value)}
                            className="w-full bg-slate-50 border border-slate-200 rounded px-2 py-1 text-xs font-bold text-slate-900 mt-0.5"
                            placeholder="Nome da Marca"
                          />
                        </div>

                        <button
                          type="button"
                          onClick={() => handleRemoveBrand(idx)}
                          className="p-1.5 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors cursor-pointer shrink-0"
                          title="Remover esta logo do carrossel"
                        >
                          <Trash2 className="w-4 h-4" />
                        </button>
                      </div>

                      <div>
                        <label className="block text-[10px] font-semibold text-slate-500 mb-0.5">Caminho / URL da Logo</label>
                        <input
                          type="text"
                          value={brand.logoUrl}
                          onChange={(e) => handleBrandChange(idx, 'logoUrl', e.target.value)}
                          className="w-full bg-slate-50 border border-slate-200 rounded px-2.5 py-1 text-[11px] font-mono text-slate-600"
                          placeholder="/assets/images/brands/... ou https://..."
                        />
                      </div>
                    </div>
                  ))}
                </div>

                <div className="pt-2 flex justify-center">
                  <button
                    type="button"
                    onClick={handleAddBrand}
                    className="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-amber-400 font-bold text-xs rounded-xl flex items-center gap-2 transition-all cursor-pointer shadow-xs border border-amber-500/30"
                  >
                    <Plus className="w-4 h-4" />
                    <span>Adicionar Outra Fabricante / Logo ao Carrossel</span>
                  </button>
                </div>
              </div>
            </div>
          )}

          {/* TAB: NOSSOS SERVIÇOS */}
          {activeTab === 'services' && (
            <div className="space-y-6">
              <div className="bg-amber-50 border border-amber-200 rounded-xl p-4 text-xs text-amber-900">
                <span className="font-bold block text-sm mb-1">Configuração da Seção Nossos Serviços</span>
                Personalize os textos dos 3 pilares de atendimento da COMMAQ: Locação de Empilhadeiras, Peças &amp; Manutenção de Linhas Importadas e Suporte Dedicado para Pás Carregadeiras.
              </div>

              {/* Informações Gerais da Seção */}
              <div className="bg-white border border-slate-200 rounded-xl p-5 shadow-xs space-y-4">
                <h4 className="text-xs font-bold uppercase tracking-wider text-slate-500">Cabeçalho da Seção</h4>
                
                <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                  <div>
                    <label className="block text-xs font-semibold text-slate-700 mb-1">Tag / Distintivo Superior</label>
                    <input
                      type="text"
                      value={formData.services?.sectionTag || 'NOSSOS SERVIÇOS'}
                      onChange={(e) => handleServicesChange('sectionTag', e.target.value)}
                      className="w-full bg-slate-50 border border-slate-300 rounded-lg p-2.5 text-xs text-slate-900 focus:bg-white"
                      placeholder="Ex: NOSSOS SERVIÇOS"
                    />
                  </div>
                  <div className="md:col-span-2">
                    <label className="block text-xs font-semibold text-slate-700 mb-1">Título Principal</label>
                    <input
                      type="text"
                      value={formData.services?.sectionTitle || 'Locação, Peças & Manutenção Especializada'}
                      onChange={(e) => handleServicesChange('sectionTitle', e.target.value)}
                      className="w-full bg-slate-50 border border-slate-300 rounded-lg p-2.5 text-xs text-slate-900 focus:bg-white"
                      placeholder="Ex: Locação, Peças & Manutenção Especializada"
                    />
                  </div>
                </div>

                <div>
                  <label className="block text-xs font-semibold text-slate-700 mb-1">Subtítulo / Chamada Institucional</label>
                  <textarea
                    rows={2}
                    value={formData.services?.sectionSubtitle || 'Trabalhamos com Locação e venda de empilhadeiras, peças e manutenção em empilhadeiras e pá carregadeiras importadas.'}
                    onChange={(e) => handleServicesChange('sectionSubtitle', e.target.value)}
                    className="w-full bg-slate-50 border border-slate-300 rounded-lg p-2.5 text-xs text-slate-900 focus:bg-white"
                  />
                </div>

                <div>
                  <label className="block text-xs font-semibold text-slate-700 mb-1">Chamada do Banner Escuro (Caixa de Destaque)</label>
                  <input
                    type="text"
                    value={formData.services?.bannerHeadline || 'Trabalhamos com Locação e venda de empilhadeiras, peças e manutenção em empilhadeiras e pá carregadeiras importadas.'}
                    onChange={(e) => handleServicesChange('bannerHeadline', e.target.value)}
                    className="w-full bg-slate-50 border border-slate-300 rounded-lg p-2.5 text-xs text-slate-900 focus:bg-white font-medium"
                  />
                </div>
              </div>

              {/* Os 3 Cards de Serviços */}
              <div className="grid grid-cols-1 md:grid-cols-3 gap-5">
                
                {/* Serviço 1 */}
                <div className="bg-white border border-slate-200 rounded-xl p-4 shadow-xs space-y-3">
                  <div className="flex items-center justify-between border-b border-slate-100 pb-2">
                    <span className="text-xs font-bold text-amber-600 uppercase">Card 1: Empilhadeiras</span>
                    <span className="text-[10px] text-slate-400">Locação & Venda</span>
                  </div>
                  <div>
                    <label className="block text-[11px] font-semibold text-slate-600 mb-1">Distintivo / Tag</label>
                    <input
                      type="text"
                      value={formData.services?.service1Tag || 'Movimentação & Logística'}
                      onChange={(e) => handleServicesChange('service1Tag', e.target.value)}
                      className="w-full bg-slate-50 border border-slate-300 rounded p-2 text-xs"
                    />
                  </div>
                  <div>
                    <label className="block text-[11px] font-semibold text-slate-600 mb-1">Título do Serviço</label>
                    <input
                      type="text"
                      value={formData.services?.service1Title || 'Locação e venda de Empilhadeiras'}
                      onChange={(e) => handleServicesChange('service1Title', e.target.value)}
                      className="w-full bg-slate-50 border border-slate-300 rounded p-2 text-xs font-bold"
                    />
                  </div>
                  <div>
                    <label className="block text-[11px] font-semibold text-slate-600 mb-1">Descrição Detalhada</label>
                    <textarea
                      rows={4}
                      value={formData.services?.service1Desc || ''}
                      onChange={(e) => handleServicesChange('service1Desc', e.target.value)}
                      className="w-full bg-slate-50 border border-slate-300 rounded p-2 text-xs leading-relaxed"
                    />
                  </div>
                </div>

                {/* Serviço 2 */}
                <div className="bg-white border-2 border-amber-300 rounded-xl p-4 shadow-xs space-y-3">
                  <div className="flex items-center justify-between border-b border-slate-100 pb-2">
                    <span className="text-xs font-bold text-amber-700 uppercase">Card 2: Importadas</span>
                    <span className="text-[10px] text-slate-400">Oficina & Campo</span>
                  </div>
                  <div>
                    <label className="block text-[11px] font-semibold text-slate-600 mb-1">Distintivo / Tag</label>
                    <input
                      type="text"
                      value={formData.services?.service2Tag || 'Assistência Técnica & Oficina'}
                      onChange={(e) => handleServicesChange('service2Tag', e.target.value)}
                      className="w-full bg-slate-50 border border-slate-300 rounded p-2 text-xs"
                    />
                  </div>
                  <div>
                    <label className="block text-[11px] font-semibold text-slate-600 mb-1">Título do Serviço</label>
                    <input
                      type="text"
                      value={formData.services?.service2Title || 'Peças e manutenção em empilhadeiras e pá carregadeiras importadas'}
                      onChange={(e) => handleServicesChange('service2Title', e.target.value)}
                      className="w-full bg-slate-50 border border-slate-300 rounded p-2 text-xs font-bold"
                    />
                  </div>
                  <div>
                    <label className="block text-[11px] font-semibold text-slate-600 mb-1">Descrição Detalhada</label>
                    <textarea
                      rows={4}
                      value={formData.services?.service2Desc || ''}
                      onChange={(e) => handleServicesChange('service2Desc', e.target.value)}
                      className="w-full bg-slate-50 border border-slate-300 rounded p-2 text-xs leading-relaxed"
                    />
                  </div>
                </div>

                {/* Serviço 3 */}
                <div className="bg-white border border-slate-200 rounded-xl p-4 shadow-xs space-y-3">
                  <div className="flex items-center justify-between border-b border-slate-100 pb-2">
                    <span className="text-xs font-bold text-amber-600 uppercase">Card 3: Pá Carregadeiras</span>
                    <span className="text-[10px] text-slate-400">Linha Amarela</span>
                  </div>
                  <div>
                    <label className="block text-[11px] font-semibold text-slate-600 mb-1">Distintivo / Tag</label>
                    <input
                      type="text"
                      value={formData.services?.service3Tag || 'Linha Amarela & Força Pesada'}
                      onChange={(e) => handleServicesChange('service3Tag', e.target.value)}
                      className="w-full bg-slate-50 border border-slate-300 rounded p-2 text-xs"
                    />
                  </div>
                  <div>
                    <label className="block text-[11px] font-semibold text-slate-600 mb-1">Título do Serviço</label>
                    <input
                      type="text"
                      value={formData.services?.service3Title || 'PEÇAS E MANUTENÇÃO Pá Carregadeiras'}
                      onChange={(e) => handleServicesChange('service3Title', e.target.value)}
                      className="w-full bg-slate-50 border border-slate-300 rounded p-2 text-xs font-bold"
                    />
                  </div>
                  <div>
                    <label className="block text-[11px] font-semibold text-slate-600 mb-1">Descrição Detalhada</label>
                    <textarea
                      rows={4}
                      value={formData.services?.service3Desc || ''}
                      onChange={(e) => handleServicesChange('service3Desc', e.target.value)}
                      className="w-full bg-slate-50 border border-slate-300 rounded p-2 text-xs leading-relaxed"
                    />
                  </div>
                </div>

              </div>
            </div>
          )}

          {/* TAB 2: CATEGORIAS */}
          {activeTab === 'categories' && (
            <div className="space-y-4">
              <p className="text-xs text-slate-500">
                Edite os títulos, descrições e fotos de capa de cada departamento e categoria de peças do catálogo:
              </p>

              <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                {formData.categories.map((cat, idx) => (
                  <div key={cat.id} className="p-4 bg-slate-50 border border-slate-200 rounded-xl space-y-3">
                    <div className="flex items-center justify-between">
                      <span className="text-xs font-black text-amber-600 uppercase">
                        #{idx + 1} {cat.id}
                      </span>
                      <span className="text-[11px] text-slate-400 font-mono">
                        {cat.itemCount}
                      </span>
                    </div>

                    <div>
                      <label className="block text-[11px] font-bold text-slate-700 mb-1">Nome do Departamento</label>
                      <input
                        type="text"
                        value={cat.name}
                        onChange={(e) => handleCategoryChange(idx, 'name', e.target.value)}
                        className="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-xs font-bold text-slate-900"
                      />
                    </div>

                    <div>
                      <label className="block text-[11px] font-bold text-slate-700 mb-1">Descrição Curta</label>
                      <textarea
                        rows={2}
                        value={cat.description}
                        onChange={(e) => handleCategoryChange(idx, 'description', e.target.value)}
                        className="w-full bg-white border border-slate-300 rounded-lg p-2 text-xs"
                      />
                    </div>

                    <div>
                      <label className="block text-[11px] font-bold text-slate-700 mb-1">URL da Imagem de Capa</label>
                      <div className="flex items-center gap-2">
                        <input
                          type="text"
                          value={cat.image}
                          onChange={(e) => handleCategoryChange(idx, 'image', e.target.value)}
                          className="flex-1 bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-xs text-slate-700 font-mono"
                        />
                        {cat.image && (
                          <div className="w-10 h-10 rounded-lg overflow-hidden border border-slate-300 shrink-0 bg-white">
                            <img src={cat.image} alt={cat.name} className="w-full h-full object-cover" />
                          </div>
                        )}
                      </div>
                    </div>
                  </div>
                ))}
              </div>
            </div>
          )}

          {/* TAB 3: HEADER */}
          {activeTab === 'header' && (
            <div className="space-y-4">
              <div>
                <label className="block text-xs font-bold text-slate-700 mb-1">Barra de Alerta Urgente de Topo (Faixa Âmbar)</label>
                <input
                  type="text"
                  value={formData.header.topUrgentAlert}
                  onChange={(e) => handleTextChange('header', 'topUrgentAlert', e.target.value)}
                  className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3.5 py-2 text-xs font-semibold"
                />
              </div>

              <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label className="block text-xs font-bold text-slate-700 mb-1">Telefone Principal (PABX)</label>
                  <input
                    type="text"
                    value={formData.header.headerPhone}
                    onChange={(e) => handleTextChange('header', 'headerPhone', e.target.value)}
                    className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-1.5 text-xs"
                  />
                </div>
                <div>
                  <label className="block text-xs font-bold text-slate-700 mb-1">Número de WhatsApp (somente números com DDD)</label>
                  <input
                    type="text"
                    value={formData.header.whatsappNumber}
                    onChange={(e) => handleTextChange('header', 'whatsappNumber', e.target.value)}
                    className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-1.5 text-xs"
                  />
                </div>
              </div>

              <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label className="block text-xs font-bold text-slate-700 mb-1">Horário Exibido no Header</label>
                  <input
                    type="text"
                    value={formData.header.headerHorario}
                    onChange={(e) => handleTextChange('header', 'headerHorario', e.target.value)}
                    className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-1.5 text-xs"
                  />
                </div>
                <div>
                  <label className="block text-xs font-bold text-slate-700 mb-1">Localização / Base de Despacho</label>
                  <input
                    type="text"
                    value={formData.header.headerLocalizacao}
                    onChange={(e) => handleTextChange('header', 'headerLocalizacao', e.target.value)}
                    className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-1.5 text-xs"
                  />
                </div>
              </div>

              <div>
                <label className="block text-xs font-bold text-slate-700 mb-1">Link de Download do Catálogo PDF</label>
                <input
                  type="text"
                  value={formData.header.pdfCatalogUrl}
                  onChange={(e) => handleTextChange('header', 'pdfCatalogUrl', e.target.value)}
                  className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3.5 py-2 text-xs"
                />
              </div>
            </div>
          )}

          {/* TAB 4: FOOTER & PAGAMENTOS */}
          {activeTab === 'footer' && (
            <div className="space-y-4">
              <div>
                <label className="block text-xs font-bold text-slate-700 mb-1">Texto Institucional de Apresentação (Rodapé)</label>
                <textarea
                  rows={3}
                  value={formData.footer.aboutText}
                  onChange={(e) => handleTextChange('footer', 'aboutText', e.target.value)}
                  className="w-full bg-slate-50 border border-slate-300 rounded-lg p-2.5 text-xs leading-relaxed"
                />
              </div>

              <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label className="block text-xs font-bold text-slate-700 mb-1">Razão Social Oficial</label>
                  <input
                    type="text"
                    value={formData.footer.razaoSocial}
                    onChange={(e) => handleTextChange('footer', 'razaoSocial', e.target.value)}
                    className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-1.5 text-xs"
                  />
                </div>
                <div>
                  <label className="block text-xs font-bold text-slate-700 mb-1">CNPJ</label>
                  <input
                    type="text"
                    value={formData.footer.cnpj}
                    onChange={(e) => handleTextChange('footer', 'cnpj', e.target.value)}
                    className="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-1.5 text-xs"
                  />
                </div>
              </div>

              {/* Razão Social & CNPJ unificados e Copyright editáveis */}
              <div className="p-4 bg-amber-500/5 border border-amber-500/20 rounded-xl space-y-3">
                <span className="text-xs font-black text-amber-900 uppercase tracking-wider block">
                  ⚖️ Textos Legais e Direitos Autorais do Rodapé
                </span>

                <div>
                  <label className="block text-[11px] font-bold text-slate-700 mb-1">
                    Linha 1: Razão Social Completa & CNPJ
                  </label>
                  <input
                    type="text"
                    value={formData.footer.razaoSocialCnpj || `${formData.footer.razaoSocial} · CNPJ: ${formData.footer.cnpj}`}
                    onChange={(e) => handleTextChange('footer', 'razaoSocialCnpj', e.target.value)}
                    className="w-full bg-white border border-slate-300 rounded-lg px-3.5 py-2 text-xs font-semibold text-slate-900"
                    placeholder="Centro Oeste Comércio de Máquinas de Movimentação - CNPJ: 15.381.425/0001-83"
                  />
                </div>

                <div>
                  <label className="block text-[11px] font-bold text-slate-700 mb-1">
                    Linha 2: Copyright & Aviso Legal
                  </label>
                  <input
                    type="text"
                    value={formData.footer.copyrightText || '© 2026 COMMAQ - Todos os direitos reservados.'}
                    onChange={(e) => handleTextChange('footer', 'copyrightText', e.target.value)}
                    className="w-full bg-white border border-slate-300 rounded-lg px-3.5 py-2 text-xs font-medium text-slate-800"
                    placeholder="© 2026 COMMAQ - Todos os direitos reservados."
                  />
                </div>
              </div>

              <div className="p-4 bg-slate-50 border border-slate-200 rounded-xl space-y-3">
                <span className="text-xs font-black text-slate-900 uppercase tracking-wider block">
                  Textos das Formas de Pagamento no Rodapé (Sem imagens, design corporativo)
                </span>
                
                <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                  <div>
                    <label className="block text-[11px] font-bold text-slate-700 mb-1">Nota PIX</label>
                    <input
                      type="text"
                      value={formData.footer.pixNote}
                      onChange={(e) => handleTextChange('footer', 'pixNote', e.target.value)}
                      className="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-xs"
                    />
                  </div>
                  <div>
                    <label className="block text-[11px] font-bold text-slate-700 mb-1">Nota Boleto Faturado</label>
                    <input
                      type="text"
                      value={formData.footer.boletoNote}
                      onChange={(e) => handleTextChange('footer', 'boletoNote', e.target.value)}
                      className="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-xs"
                    />
                  </div>
                  <div>
                    <label className="block text-[11px] font-bold text-slate-700 mb-1">Nota Cartão de Crédito</label>
                    <input
                      type="text"
                      value={formData.footer.cartaoNote}
                      onChange={(e) => handleTextChange('footer', 'cartaoNote', e.target.value)}
                      className="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-xs"
                    />
                  </div>
                  <div>
                    <label className="block text-[11px] font-bold text-slate-700 mb-1">Nota TED Bancário (BB e Bradesco)</label>
                    <input
                      type="text"
                      value={formData.footer.tedNote}
                      onChange={(e) => handleTextChange('footer', 'tedNote', e.target.value)}
                      className="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-xs"
                    />
                  </div>
                </div>

                <div>
                  <label className="block text-[11px] font-bold text-slate-700 mb-1">Nota Finame / BNDES Maquinário</label>
                  <input
                    type="text"
                    value={formData.footer.finameNote}
                    onChange={(e) => handleTextChange('footer', 'finameNote', e.target.value)}
                    className="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-xs"
                  />
                </div>
              </div>

              {/* Aviso de Privacidade LGPD */}
              <div className="p-4 bg-emerald-50/50 border border-emerald-200 rounded-xl space-y-3">
                <div className="flex items-center justify-between gap-2">
                  <span className="text-xs font-black text-emerald-950 uppercase tracking-wider">
                    Aviso de Privacidade &amp; Cookies (LGPD)
                  </span>
                  <label className="flex items-center gap-2 text-xs font-bold text-emerald-900 cursor-pointer">
                    <input
                      type="checkbox"
                      checked={formData.lgpd?.enabled ?? true}
                      onChange={(e) => handleLgpdChange('enabled', e.target.checked)}
                      className="w-4 h-4 rounded accent-emerald-600"
                    />
                    <span>Exibir Aviso LGPD</span>
                  </label>
                </div>

                <div>
                  <label className="block text-[11px] font-bold text-slate-700 mb-1">Mensagem LGPD</label>
                  <textarea
                    rows={2}
                    value={formData.lgpd?.message || DEFAULT_SITE_MANAGER_CONTENT.lgpd?.message || ''}
                    onChange={(e) => handleLgpdChange('message', e.target.value)}
                    className="w-full bg-white border border-slate-300 rounded-lg p-2.5 text-xs"
                  />
                </div>

                <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                  <div>
                    <label className="block text-[11px] font-bold text-slate-700 mb-1">Texto do Botão Aceitar</label>
                    <input
                      type="text"
                      value={formData.lgpd?.acceptButtonText || 'Aceitar'}
                      onChange={(e) => handleLgpdChange('acceptButtonText', e.target.value)}
                      className="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-xs font-bold"
                    />
                  </div>
                  <div>
                    <label className="block text-[11px] font-bold text-slate-700 mb-1">Texto do Link Termos de Uso</label>
                    <input
                      type="text"
                      value={formData.lgpd?.policyLinkText || 'Termos de Uso e Proteção de Dados'}
                      onChange={(e) => handleLgpdChange('policyLinkText', e.target.value)}
                      className="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-xs"
                    />
                  </div>
                </div>
              </div>
            </div>
          )}

          {/* TAB: FEED INSTAGRAM PRÓPRIO */}
          {activeTab === 'instagram' && (
            <div className="space-y-6">
              <div className="p-4 rounded-xl bg-pink-50 border border-pink-200 text-xs text-pink-950 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                  <strong className="block text-sm">Feed Próprio do Instagram (@{formData.instagramFeed?.username || 'commaqmt'}) — Sem Limites de Plano Gratuito</strong>
                  <span>Este widget é 100% próprio do seu site: sem restrições de visualizações, sem marca d&apos;água de terceiros e com suporte a sincronização oficial ou postagens gerenciáveis.</span>
                </div>
                <label className="flex items-center gap-2 font-bold cursor-pointer shrink-0 bg-white px-3 py-2 rounded-lg border border-pink-200">
                  <input
                    type="checkbox"
                    checked={formData.instagramFeed?.enabled ?? true}
                    onChange={(e) => handleInstagramFieldChange('enabled', e.target.checked)}
                    className="w-4 h-4 accent-pink-600 rounded"
                  />
                  <span>Exibir na Home</span>
                </label>
              </div>

              <div className="grid grid-cols-1 md:grid-cols-2 gap-4 bg-slate-50 p-4 rounded-xl border border-slate-200">
                <div>
                  <label className="block text-[11px] font-bold text-slate-700 mb-1">Usuário do Instagram (sem @)</label>
                  <input
                    type="text"
                    value={formData.instagramFeed?.username || 'commaqmt'}
                    onChange={(e) => handleInstagramFieldChange('username', e.target.value)}
                    className="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-xs font-bold"
                  />
                </div>
                <div>
                  <label className="block text-[11px] font-bold text-slate-700 mb-1">Nome Exibido na Barra do Perfil</label>
                  <input
                    type="text"
                    value={formData.instagramFeed?.profileName || ''}
                    onChange={(e) => handleInstagramFieldChange('profileName', e.target.value)}
                    className="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-xs"
                  />
                </div>
                <div>
                  <label className="block text-[11px] font-bold text-slate-700 mb-1">Título da Seção</label>
                  <input
                    type="text"
                    value={formData.instagramFeed?.sectionTitle || ''}
                    onChange={(e) => handleInstagramFieldChange('sectionTitle', e.target.value)}
                    className="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-xs"
                  />
                </div>
                <div>
                  <label className="block text-[11px] font-bold text-slate-700 mb-1">URL da Foto / Avatar do Perfil</label>
                  <input
                    type="text"
                    value={formData.instagramFeed?.profileAvatarUrl || ''}
                    onChange={(e) => handleInstagramFieldChange('profileAvatarUrl', e.target.value)}
                    className="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-xs font-mono"
                  />
                </div>
                <div className="md:col-span-2">
                  <label className="block text-[11px] font-bold text-slate-700 mb-1">Bio / Descrição do Perfil</label>
                  <input
                    type="text"
                    value={formData.instagramFeed?.profileBio || ''}
                    onChange={(e) => handleInstagramFieldChange('profileBio', e.target.value)}
                    className="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-xs"
                  />
                </div>
              </div>

              <div className="space-y-3">
                <div className="flex items-center justify-between">
                  <h4 className="font-extrabold text-sm text-slate-900">
                    Publicações Exibidas no Grid ({formData.instagramFeed?.posts?.length || 0})
                  </h4>
                  <button
                    type="button"
                    onClick={handleAddInstagramPost}
                    className="inline-flex items-center gap-1.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-black px-3.5 py-2 rounded-lg text-xs cursor-pointer shadow-xs"
                  >
                    <Plus className="w-4 h-4" />
                    <span>Adicionar Publicação</span>
                  </button>
                </div>

                <div className="space-y-3">
                  {(formData.instagramFeed?.posts || []).map((post, idx) => (
                    <div
                      key={post.id || idx}
                      className="p-4 rounded-xl bg-slate-50 border border-slate-200 grid grid-cols-1 md:grid-cols-12 gap-4 items-start"
                    >
                      <div className="md:col-span-2">
                        <div className="aspect-square rounded-lg overflow-hidden bg-slate-900 border border-slate-300">
                          <img
                            src={post.imageUrl}
                            alt={post.caption}
                            className="w-full h-full object-cover"
                          />
                        </div>
                      </div>

                      <div className="md:col-span-10 space-y-3">
                        <div className="grid grid-cols-1 sm:grid-cols-3 gap-3">
                          <div className="sm:col-span-2">
                            <label className="block text-[11px] font-bold text-slate-700 mb-1">URL da Imagem / Capa</label>
                            <input
                              type="text"
                              value={post.imageUrl}
                              onChange={(e) => handleInstagramPostChange(idx, 'imageUrl', e.target.value)}
                              className="w-full bg-white border border-slate-300 rounded-lg px-2.5 py-1.5 text-xs font-mono"
                            />
                          </div>
                          <div>
                            <label className="block text-[11px] font-bold text-slate-700 mb-1">Tipo</label>
                            <select
                              value={post.mediaType || 'image'}
                              onChange={(e) => handleInstagramPostChange(idx, 'mediaType', e.target.value)}
                              className="w-full bg-white border border-slate-300 rounded-lg px-2.5 py-1.5 text-xs"
                            >
                              <option value="image">Foto</option>
                              <option value="carousel">Carrossel</option>
                              <option value="video">Vídeo / Reels</option>
                            </select>
                          </div>
                        </div>

                        <div className="grid grid-cols-1 sm:grid-cols-3 gap-3">
                          <div className="sm:col-span-2">
                            <label className="block text-[11px] font-bold text-slate-700 mb-1">Link Direto do Post no Instagram</label>
                            <input
                              type="text"
                              value={post.postUrl}
                              onChange={(e) => handleInstagramPostChange(idx, 'postUrl', e.target.value)}
                              placeholder="https://instagram.com/p/..."
                              className="w-full bg-white border border-slate-300 rounded-lg px-2.5 py-1.5 text-xs"
                            />
                          </div>
                          <div>
                            <label className="block text-[11px] font-bold text-slate-700 mb-1">Etiqueta / Data</label>
                            <input
                              type="text"
                              value={post.dateLabel}
                              onChange={(e) => handleInstagramPostChange(idx, 'dateLabel', e.target.value)}
                              className="w-full bg-white border border-slate-300 rounded-lg px-2.5 py-1.5 text-xs"
                            />
                          </div>
                        </div>

                        <div className="flex flex-col sm:flex-row gap-3 items-end">
                          <div className="flex-1 w-full">
                            <label className="block text-[11px] font-bold text-slate-700 mb-1">Legenda da Publicação</label>
                            <textarea
                              rows={2}
                              value={post.caption}
                              onChange={(e) => handleInstagramPostChange(idx, 'caption', e.target.value)}
                              className="w-full bg-white border border-slate-300 rounded-lg p-2 text-xs"
                            />
                          </div>
                          <button
                            type="button"
                            onClick={() => handleRemoveInstagramPost(idx)}
                            className="inline-flex items-center gap-1 px-3 py-2 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 font-bold text-xs border border-red-200 cursor-pointer shrink-0"
                          >
                            <Trash2 className="w-3.5 h-3.5" />
                            <span>Remover</span>
                          </button>
                        </div>
                      </div>
                    </div>
                  ))}
                </div>
              </div>
            </div>
          )}

        </div>

        {/* Modal Footer Actions */}
        <div className="bg-slate-50 border-t border-slate-200 px-5 sm:px-6 py-4 flex flex-col sm:flex-row items-center justify-between gap-3 shrink-0">
          <div className="flex items-center gap-2">
            <button
              type="button"
              onClick={handleReset}
              className="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 text-xs font-semibold transition-colors cursor-pointer"
            >
              <RotateCcw className="w-3.5 h-3.5 text-slate-500" />
              <span>Restaurar Padrões</span>
            </button>

            <button
              type="button"
              onClick={handleExportJson}
              className="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 text-xs font-semibold transition-colors cursor-pointer"
            >
              <Download className="w-3.5 h-3.5 text-slate-500" />
              <span>Exportar .JSON</span>
            </button>
          </div>

          <div className="flex items-center gap-3">
            {savedSuccess && (
              <span className="inline-flex items-center gap-1.5 text-emerald-600 font-bold text-xs animate-in fade-in">
                <CheckCircle2 className="w-4 h-4 text-emerald-500" />
                Alterações salvas com sucesso!
              </span>
            )}

            <button
              type="button"
              onClick={onClose}
              className="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-200 text-xs font-bold transition-colors cursor-pointer"
            >
              Fechar
            </button>

            <button
              type="button"
              onClick={handleSave}
              className="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-400 text-slate-950 px-5 py-2 rounded-xl text-xs font-black uppercase tracking-wider transition-all shadow-md cursor-pointer hover:shadow-amber-500/20"
            >
              <Save className="w-4 h-4" />
              <span>Salvar Alterações</span>
            </button>
          </div>
        </div>

      </div>
    </div>
  );
};
