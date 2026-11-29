import React, { useState, useEffect } from 'react';
import { Header } from './components/Header';
import { Hero } from './components/Hero';
import { PartnerBrandsCarousel } from './components/PartnerBrandsCarousel';
import { CategoryGrid } from './components/CategoryGrid';
import { ServicesSection } from './components/ServicesSection';
import { ProductCatalog } from './components/ProductCatalog';
import { HomeFeaturedProducts } from './components/HomeFeaturedProducts';
import { ProductDetailModal } from './components/ProductDetailModal';
import { QuoteDrawer } from './components/QuoteDrawer';
import { ChassisQuoteModal } from './components/ChassisQuoteModal';
import { WhyChooseUs } from './components/WhyChooseUs';
import { AboutSection } from './components/AboutSection';
import { InstagramFeed } from './components/InstagramFeed';
import { FaqSection } from './components/FaqSection';
import { ContactSection } from './components/ContactSection';
import { Footer } from './components/Footer';
import { FloatingWhatsApp } from './components/FloatingWhatsApp';
import { AuthPage } from './components/AuthPage';
import { UserAccountPage } from './components/UserAccountPage';
import { LegalPageModal, LegalDocType } from './components/LegalPageModal';
import { SiteManagerModal } from './components/SiteManagerModal';
import { LgpdBanner } from './components/LgpdBanner';
import { PRODUCTS } from './data/products';
import { CATEGORIES } from './data/categories';
import { getSiteManagerContent, saveSiteManagerContent } from './data/siteManagerContent';
import { 
  Product, 
  MachineCategory, 
  QuoteItem, 
  SiteConfig, 
  CategoryItem, 
  UserProfile, 
  Order, 
  MachineFleetItem,
  SiteManagerContent
} from './types';
import { 
  getStoredUser, 
  storeUserSession, 
  getStoredOrders, 
  saveOrderToUser 
} from './data/userOrdersData';

const DEFAULT_SITE_CONFIG: SiteConfig = {
  headerHorario: 'Seg-Sex das 7:30 às 11:30 e das 13:00 às 17:30h',
  headerPhone: '(65) 3626-1010',
  headerLocalizacao: 'Rua S, Nº 269, Distrito Industrial - Cuiabá/MT',
  topUrgentAlert: 'MÁQUINA PARADA? DESPACHAMOS PEÇAS HOJE MESMO PARA TODO O BRASIL VIA AÉREO E RODOVIÁRIO',
  whatsappNumber: '556536261010',
  whatsappMessage: 'Olá! Estou no site da COMMAQ e gostaria de um orçamento de peças.',
  floatingWhatsAppActive: true,
  email: 'vendas@commaquinas.com.br',
  address: 'Rua S, Nº 269, Complemento Quadra 14, Lotes 50 - Distrito Industrial - Cuiabá - MT',
  pdfCatalogUrl: '/downloads/catalogo-commaquinas-2026.pdf',
  pdfCatalogTitle: 'Catálogo de Peças & Máquinas COMMAQ 2026',
  razaoSocial: 'Centro Oeste Comércio de Máquinas de Movimentação',
  cnpj: '15.381.425/0001-83',
  chavePix: '15.381.425/0001-83 (CNPJ)',
  bancosDados: 'Banco do Brasil e Bradesco (Conta Jurídica COMMAQ)',
  instagramUrl: 'https://instagram.com/commaqmt/',
  facebookUrl: 'https://www.facebook.com/p/Centro-Oeste-Com%C3%A9rcio-De-M%C3%A1quinas-E-Movimenta%C3%A7%C3%A3o-Me-100067424528434/?_rdr'
};

const DEFAULT_CATEGORIES: CategoryItem[] = CATEGORIES.map((cat) => ({
  id: cat.id,
  name: cat.name,
  description: cat.shortDesc,
  slug: cat.id,
  iconName: cat.iconName,
  image: cat.image,
  subcategories: cat.subcategories
}));

export default function App() {
  const [activeCategory, setActiveCategory] = useState<string>('all');
  const [searchTerm, setSearchTerm] = useState<string>('');
  const [selectedBrand, setSelectedBrand] = useState<string>('');
  const [selectedMachineType, setSelectedMachineType] = useState<string>('');
  const [selectedProductForDetail, setSelectedProductForDetail] = useState<Product | null>(null);
  const [isQuoteDrawerOpen, setIsQuoteDrawerOpen] = useState<boolean>(false);
  const [isChassisModalOpen, setIsChassisModalOpen] = useState<boolean>(false);
  const [currentView, setCurrentView] = useState<'home' | 'catalog' | 'auth' | 'contact'>('home');
  const [authInitialMode, setAuthInitialMode] = useState<'login' | 'register'>('login');

  // User Authentication & Customer Account State
  const [currentUser, setCurrentUser] = useState<UserProfile | null>(() => getStoredUser());
  const [userOrders, setUserOrders] = useState<Order[]>(() => getStoredOrders(currentUser?.id));
  const [isAccountPageActive, setIsAccountPageActive] = useState<boolean>(false);

  // Gerenciador do Site (CPT) State
  const [siteContent, setSiteContent] = useState<SiteManagerContent>(() => getSiteManagerContent());
  const [isSiteManagerOpen, setIsSiteManagerOpen] = useState<boolean>(false);

  const handleSaveSiteContent = (newContent: SiteManagerContent) => {
    setSiteContent(newContent);
    saveSiteManagerContent(newContent);
  };

  // Legal / Institutional Policies Modal
  const [isLegalModalOpen, setIsLegalModalOpen] = useState<boolean>(false);
  const [activeLegalDoc, setActiveLegalDoc] = useState<LegalDocType>('politica-troca');

  const handleOpenLegalDoc = (doc: LegalDocType) => {
    setActiveLegalDoc(doc);
    setIsLegalModalOpen(true);
  };

  const handleOpenAuthPage = (mode: 'login' | 'register' = 'login') => {
    setAuthInitialMode(mode);
    setIsAccountPageActive(false);
    setCurrentView('auth');
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };

  useEffect(() => {
    const handleHash = () => {
      const hash = window.location.hash.toLowerCase();
      const pathname = window.location.pathname.toLowerCase();

      if (
        pathname.includes('politica-de-troca') ||
        pathname.includes('politica-troca') ||
        hash.includes('politica') ||
        hash.includes('troca')
      ) {
        setActiveLegalDoc('politica-troca');
        setIsLegalModalOpen(true);
      } else if (
        pathname.includes('termos-de-uso') ||
        pathname.includes('termos-uso') ||
        hash.includes('termo') ||
        hash.includes('seguranca') ||
        hash.includes('privacidade')
      ) {
        setActiveLegalDoc('termos-uso');
        setIsLegalModalOpen(true);
      } else if (hash.includes('login') || hash.includes('entrar')) {
        handleOpenAuthPage('login');
      } else if (hash.includes('cadastro') || hash.includes('register') || hash.includes('criar-conta')) {
        handleOpenAuthPage('register');
      } else if (hash.includes('minha-conta') || hash.includes('conta')) {
        if (currentUser) {
          setIsAccountPageActive(true);
        } else {
          handleOpenAuthPage('login');
        }
      } else if (pathname.includes('/contato')) {
        setCurrentView('contact');
        setIsAccountPageActive(false);
        window.scrollTo({ top: 0, behavior: 'smooth' });
      } else if (hash.includes('catalogo')) {
        setCurrentView('catalog');
        setIsAccountPageActive(false);
      } else if (hash.includes('contato')) {
        setCurrentView('contact');
        setIsAccountPageActive(false);
        window.scrollTo({ top: 0, behavior: 'smooth' });
      } else if (hash.includes('inicio')) {
        setCurrentView('home');
        setIsAccountPageActive(false);
      }
    };
    handleHash();
    window.addEventListener('hashchange', handleHash);
    return () => window.removeEventListener('hashchange', handleHash);
  }, [currentUser]);

  useEffect(() => {
    if (currentUser) {
      setUserOrders(getStoredOrders(currentUser.id));
    }
  }, [currentUser]);

  const handleLoginSuccess = (user: UserProfile) => {
    setCurrentUser(user);
    setUserOrders(getStoredOrders(user.id));
    setIsAccountPageActive(true);
    setCurrentView('home');
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };

  const handleLogout = () => {
    storeUserSession(null);
    setCurrentUser(null);
    setIsAccountPageActive(false);
    setCurrentView('home');
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };

  const handleUpdateUser = (updated: UserProfile) => {
    setCurrentUser(updated);
    storeUserSession(updated);
  };

  const handleSaveNewOrder = (newOrder: Order) => {
    const updated = saveOrderToUser(newOrder, currentUser?.id);
    setUserOrders(updated);
  };

  const handleRepeatOrder = (order: Order) => {
    order.items.forEach(it => {
      const existingProd = products.find(p => p.id === it.productId || p.partNumber === it.partNumber);
      if (existingProd) {
        handleAddToQuote(existingProd);
      } else {
        const fallbackProd: Product = {
          id: it.productId || `prod-${Date.now()}`,
          name: it.name,
          partNumber: it.partNumber,
          brand: (it.brand as any) || 'Multimarcas',
          category: 'pecas',
          categoryName: 'Peças de Reposição',
          machineTypes: ['Pá Carregadeira'],
          compatibleModels: [order.machineModel || 'Diversos'],
          description: `Peça de reposição ${it.name}.`,
          specifications: { 'Part Number': it.partNumber, 'Marca': it.brand },
          image: it.image,
          inStock: true,
          condition: 'Novo',
          warranty: '6 meses'
        };
        handleAddToQuote(fallbackProd);
      }
    });
    setIsAccountPageActive(false);
    setIsQuoteDrawerOpen(true);
  };

  const handleQuoteForMachine = (machine: MachineFleetItem) => {
    setSelectedBrand(machine.brand);
    setSearchTerm(machine.model);
    setIsAccountPageActive(false);
    scrollToCatalog();
  };

  // Dynamic Site Config managed via CPT
  const [siteConfig] = useState<SiteConfig>(() => {
    try {
      const saved = localStorage.getItem('com_maquinas_site_config');
      return saved ? { ...DEFAULT_SITE_CONFIG, ...JSON.parse(saved) } : DEFAULT_SITE_CONFIG;
    } catch {
      return DEFAULT_SITE_CONFIG;
    }
  });

  useEffect(() => {
    try {
      localStorage.setItem('com_maquinas_site_config', JSON.stringify(siteConfig));
    } catch (e) {
      console.error(e);
    }
  }, [siteConfig]);

  // Dynamic Categories managed via CPT (Initializes with default categories, ensures pas-carregadeiras and empilhadeiras are present)
  const [categories, setCategories] = useState<CategoryItem[]>(() => {
    try {
      const saved = localStorage.getItem('com_maquinas_cpt_categories_v7');
      if (saved) {
        const parsed = JSON.parse(saved);
        if (Array.isArray(parsed) && parsed.length >= 5) {
          const mapped = parsed.map((cat: any) => {
            const staticCat = CATEGORIES.find(c => c.id === cat.id);
            return staticCat ? { ...cat, image: staticCat.image } : cat;
          });
          const existingIds = new Set(mapped.map((c: any) => c.id));
          const missing = DEFAULT_CATEGORIES.filter(c => !existingIds.has(c.id));
          if (missing.length > 0) {
            return [...missing, ...mapped];
          }
          return mapped;
        }
      }
      return DEFAULT_CATEGORIES;
    } catch {
      return DEFAULT_CATEGORIES;
    }
  });

  useEffect(() => {
    try {
      localStorage.setItem('com_maquinas_cpt_categories_v7', JSON.stringify(categories));
    } catch (e) {
      console.error(e);
    }
  }, [categories]);

  // Dynamic Products managed via CPT (Always prepends the 7 official COMMAQ machines with fresh specs and images)
  const [products, setProducts] = useState<Product[]>(() => {
    try {
      const officialMachines = PRODUCTS.slice(0, 7);
      const officialIds = new Set(officialMachines.map(m => m.id));

      const saved = localStorage.getItem('com_maquinas_cpt_products_v7');
      if (saved) {
        const parsed = JSON.parse(saved);
        if (Array.isArray(parsed) && parsed.length > 0) {
          const nonOfficial = parsed.filter((p: any) => !officialIds.has(p.id));
          return [...officialMachines, ...nonOfficial];
        }
      }
      return PRODUCTS;
    } catch {
      return PRODUCTS;
    }
  });

  useEffect(() => {
    try {
      localStorage.setItem('com_maquinas_cpt_products_v7', JSON.stringify(products));
    } catch (e) {
      console.error(e);
    }
  }, [products]);

  // Local storage for quote basket
  const [quoteItems, setQuoteItems] = useState<QuoteItem[]>(() => {
    try {
      const saved = localStorage.getItem('com_maquinas_quote_items');
      return saved ? JSON.parse(saved) : [];
    } catch {
      return [];
    }
  });

  useEffect(() => {
    try {
      localStorage.setItem('com_maquinas_quote_items', JSON.stringify(quoteItems));
    } catch (e) {
      console.error(e);
    }
  }, [quoteItems]);

  const handleAddToQuote = (product: Product) => {
    setQuoteItems((prev) => {
      const existing = prev.find((item) => item.product.id === product.id);
      if (existing) {
        return prev.map((item) =>
          item.product.id === product.id
            ? { ...item, quantity: item.quantity + 1 }
            : item
        );
      }
      return [...prev, { product, quantity: 1 }];
    });
  };

  const handleUpdateQuantity = (productId: string, quantity: number) => {
    if (quantity <= 0) {
      handleRemoveQuoteItem(productId);
      return;
    }
    setQuoteItems((prev) =>
      prev.map((item) =>
        item.product.id === productId ? { ...item, quantity } : item
      )
    );
  };

  const handleRemoveQuoteItem = (productId: string) => {
    setQuoteItems((prev) => prev.filter((item) => item.product.id !== productId));
  };

  const handleClearQuote = () => {
    setQuoteItems([]);
  };

  const scrollToCatalog = () => {
    const el = document.getElementById('catalogo');
    if (el) {
      el.scrollIntoView({ behavior: 'smooth' });
    }
  };

  const handleGoToCatalog = (cat?: string, search?: string) => {
    if (cat) {
      setActiveCategory(cat);
    }
    if (search !== undefined) {
      setSearchTerm(search);
    }
    setCurrentView('catalog');
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };

  const handleGoToHome = () => {
    setCurrentView('home');
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };

  const handleSelectCategory = (cat: string) => {
    setActiveCategory(cat);
    setSearchTerm('');
    setSelectedBrand('');
    setSelectedMachineType('');
    handleGoToCatalog(cat, '');
  };

  const handleSearchByMachine = (
    machineType: string,
    brand: string,
    keyword: string,
    categorySlug?: string
  ) => {
    setSelectedBrand(brand);
    const hasSpecificCategory = Boolean(categorySlug && categorySlug !== '' && categorySlug !== 'all');
    setSelectedMachineType(hasSpecificCategory ? '' : machineType);
    const cleanKeyword = keyword ? keyword.trim() : '';
    setSearchTerm(cleanKeyword);
    handleGoToCatalog(categorySlug && categorySlug !== '' ? categorySlug : 'all', cleanKeyword);
  };

  const handleNavigateSection = (sectionId: string) => {
    if (sectionId === 'inicio') {
      handleGoToHome();
      return;
    }
    if (sectionId === 'catalogo') {
      handleGoToCatalog();
      return;
    }
    if (sectionId === 'contato') {
      setCurrentView('contact');
      setIsAccountPageActive(false);
      window.scrollTo({ top: 0, behavior: 'smooth' });
      return;
    }
    if (currentView !== 'home') {
      setCurrentView('home');
      setTimeout(() => {
        const el = document.getElementById(sectionId);
        if (el) {
          el.scrollIntoView({ behavior: 'smooth' });
        }
      }, 50);
      return;
    }
    const el = document.getElementById(sectionId);
    if (el) {
      el.scrollIntoView({ behavior: 'smooth' });
    }
  };

  const quoteItemIds = quoteItems.map((item) => item.product.id);
  const totalQuoteQuantity = quoteItems.reduce((acc, item) => acc + item.quantity, 0);

  // If user navigated to their customer portal / account page
  if (isAccountPageActive && currentUser) {
    return (
      <UserAccountPage
        user={currentUser}
        orders={userOrders}
        onLogout={handleLogout}
        onBackToCatalog={() => setIsAccountPageActive(false)}
        onUpdateUser={handleUpdateUser}
        whatsappNumber={siteConfig.whatsappNumber}
        onRepeatOrder={handleRepeatOrder}
        onQuoteForMachine={handleQuoteForMachine}
      />
    );
  }

  return (
    <div className="min-h-screen bg-slate-50 flex flex-col selection:bg-amber-400 selection:text-slate-950 font-sans">
      
      {/* Header */}
      <Header
        quoteCount={totalQuoteQuantity}
        onOpenQuoteDrawer={() => setIsQuoteDrawerOpen(true)}
        onOpenChassisModal={() => setIsChassisModalOpen(true)}
        siteConfig={siteConfig}
        siteContent={siteContent}
        onOpenSiteManager={() => setIsSiteManagerOpen(true)}
        categories={categories}
        searchTerm={searchTerm}
        onSearchChange={(val) => {
          setSearchTerm(val);
          if (val.trim()) {
            handleGoToCatalog(undefined, val);
          }
        }}
        onSelectCategory={handleSelectCategory}
        activeCategory={activeCategory}
        onNavigateSection={handleNavigateSection}
        currentUser={currentUser}
        onOpenAuthModal={(mode) => handleOpenAuthPage(mode || 'login')}
        onOpenUserAccount={() => {
          if (currentUser) {
            setIsAccountPageActive(true);
          } else {
            handleOpenAuthPage('login');
          }
        }}
        onOpenLegalDoc={handleOpenLegalDoc}
        currentView={currentView}
        onNavigateView={(view) => {
          if (view === 'catalog') {
            handleGoToCatalog();
          } else if (view === 'contact') {
            setCurrentView('contact');
            setIsAccountPageActive(false);
            window.scrollTo({ top: 0, behavior: 'smooth' });
          } else {
            handleGoToHome();
          }
        }}
      />

      {/* Main Content */}
      <main className="flex-grow">
        {currentView === 'auth' ? (
          <AuthPage
            initialMode={authInitialMode}
            onLoginSuccess={handleLoginSuccess}
            onBackToHome={handleGoToHome}
            onBackToCatalog={() => handleGoToCatalog()}
            whatsappNumber={siteConfig.whatsappNumber}
          />
        ) : currentView === 'contact' ? (
          <>
            <div className="bg-slate-950 text-white border-b border-slate-800 py-8 sm:py-10">
              <div className="max-w-7xl mx-auto px-4 sm:px-6">
                <nav className="flex items-center gap-2 text-xs text-slate-400 mb-3">
                  <button
                    type="button"
                    onClick={handleGoToHome}
                    className="hover:text-amber-400 transition-colors cursor-pointer"
                  >
                    Início
                  </button>
                  <span>/</span>
                  <span className="text-white font-semibold">Contato</span>
                </nav>
                <span className="text-amber-400 font-extrabold text-xs uppercase tracking-wider block">
                  {siteContent?.homeContact?.badge || 'Canais de Atendimento'}
                </span>
                <h1 className="text-2xl sm:text-4xl font-black text-white tracking-tight mt-1">
                  {siteContent?.homeContact?.title || 'Fale com a Mesa Técnica da COMMAQ'}
                </h1>
                <p className="text-sm text-slate-300 mt-2 max-w-2xl leading-relaxed">
                  {siteContent?.homeContact?.desc || 'Nossos consultores estão a postos para esclarecer dúvidas técnicas, verificar compatibilidade e emitir propostas comerciais.'}
                </p>
              </div>
            </div>
            <ContactSection siteContent={siteContent} />
          </>
        ) : currentView === 'home' ? (
          <>
            {/* Hero with Machine Finder & COMMAQ Showcase */}
            <Hero
              onSearchByMachine={handleSearchByMachine}
              onOpenChassisModal={() => setIsChassisModalOpen(true)}
              onScrollToCatalog={() => handleGoToCatalog()}
              onSelectProduct={(prod) => setSelectedProductForDetail(prod)}
              siteContent={siteContent}
            />

            {/* Marcas Parceiras Homologadas (Carrossel Proporcional) */}
            <PartnerBrandsCarousel
              partnerBrands={siteContent?.partnerBrands}
              onSelectBrand={(brandName) => {
                setSelectedBrand(brandName);
                handleGoToCatalog();
              }}
            />

            {/* Categories Showcase (Visual Clarity on Business offerings) */}
            <CategoryGrid
              onSelectCategory={(cat) => handleSelectCategory(cat)}
              activeCategory={activeCategory}
              customCategories={siteContent?.categories?.length ? siteContent.categories.map(c => ({
                id: c.id,
                name: c.name,
                description: c.description,
                image: c.image,
                itemCount: c.itemCount
              })) : categories}
            />

            {/* Nossos Serviços Especializados: Locação, Peças e Manutenção */}
            <ServicesSection
              servicesContent={siteContent?.services}
              whatsappNumber={siteConfig.whatsappNumber}
              onNavigateCatalog={() => handleGoToCatalog()}
            />

            {/* Featured Selection on Home (Principais, Mais Recentes & Destaques) */}
            <HomeFeaturedProducts
              products={products}
              onSelectProduct={(prod) => setSelectedProductForDetail(prod)}
              onAddToQuote={handleAddToQuote}
              quoteItemIds={quoteItemIds}
              onOpenFullCatalog={(cat) => handleGoToCatalog(cat)}
            />

            {/* Competitive Differentiators */}
            <WhyChooseUs />

            {/* About COMMAQ */}
            <AboutSection siteContent={siteContent} />

            {/* Instagram Feed Próprio (@commaqmt) */}
            <InstagramFeed
              instagramFeed={siteContent?.instagramFeed}
              whatsappNumber={siteConfig.whatsappNumber}
            />

            {/* FAQ */}
            <FaqSection />

            {/* Contact & Quote Inquiry */}
            <ContactSection siteContent={siteContent} />
          </>
        ) : (
          <>
            {/* Comprehensive Searchable & Filterable Catalog (Paginated, Full 560+ items) */}
            <ProductCatalog
              products={products}
              activeCategory={activeCategory}
              onSelectCategory={handleSelectCategory}
              searchTerm={searchTerm}
              onSearchChange={setSearchTerm}
              selectedBrand={selectedBrand}
              onSelectBrand={setSelectedBrand}
              selectedMachineType={selectedMachineType}
              onSelectMachineType={setSelectedMachineType}
              onOpenProductDetail={(prod) => setSelectedProductForDetail(prod)}
              onAddToQuote={handleAddToQuote}
              quoteItemIds={quoteItemIds}
              customCategories={categories}
              onBackToHome={handleGoToHome}
              isStandalonePage={true}
            />

            {/* Competitive Differentiators */}
            <WhyChooseUs />

            {/* Contact & Quote Inquiry */}
            <ContactSection siteContent={siteContent} />
          </>
        )}
      </main>

      {/* Footer */}
      <Footer
        onSelectCategory={(cat) => handleSelectCategory(cat)}
        onNavigateSection={handleNavigateSection}
        onOpenChassisModal={() => setIsChassisModalOpen(true)}
        onOpenLegalDoc={handleOpenLegalDoc}
        categories={categories}
        siteContent={siteContent}
      />

      {/* Product Detail Modal */}
      <ProductDetailModal
        product={selectedProductForDetail}
        onClose={() => setSelectedProductForDetail(null)}
        onAddToQuote={handleAddToQuote}
        isAddedToQuote={
          selectedProductForDetail ? quoteItemIds.includes(selectedProductForDetail.id) : false
        }
      />

      {/* Quotation Basket Drawer */}
      <QuoteDrawer
        isOpen={isQuoteDrawerOpen}
        onClose={() => setIsQuoteDrawerOpen(false)}
        items={quoteItems}
        onUpdateQuantity={handleUpdateQuantity}
        onRemoveItem={handleRemoveQuoteItem}
        onClearQuote={handleClearQuote}
        currentUser={currentUser}
        onSaveOrder={handleSaveNewOrder}
      />


      {/* Chassis / Serial Plate Quote Request Modal */}
      <ChassisQuoteModal
        isOpen={isChassisModalOpen}
        onClose={() => setIsChassisModalOpen(false)}
      />

      {/* Legal & Policy Pages Modal (Política de Trocas, Termos de Uso e Segurança) */}
      <LegalPageModal
        isOpen={isLegalModalOpen}
        onClose={() => setIsLegalModalOpen(false)}
        initialDoc={activeLegalDoc}
        onNavigateHome={() => {
          setIsLegalModalOpen(false);
          handleNavigateSection('inicio');
        }}
        onOpenChassisModal={() => {
          setIsLegalModalOpen(false);
          setIsChassisModalOpen(true);
        }}
      />


      {/* Gerenciador do Site (CPT) Live Modal */}
      <SiteManagerModal
        isOpen={isSiteManagerOpen}
        onClose={() => setIsSiteManagerOpen(false)}
        content={siteContent}
        onSave={handleSaveSiteContent}
      />

      {/* Floating Fast WhatsApp Assistance */}
      <FloatingWhatsApp
        whatsappNumber={siteConfig.whatsappNumber}
        isActive={siteConfig.floatingWhatsAppActive}
      />

      {/* Aviso de Privacidade e Cookies (LGPD) */}
      <LgpdBanner
        siteContent={siteContent}
        onOpenLegalDoc={handleOpenLegalDoc}
      />
    </div>
  );
}
