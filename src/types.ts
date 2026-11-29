export type MachineCategory = string;

export type Brand = 
  | 'Caterpillar'
  | 'Komatsu'
  | 'Case Construction'
  | 'JCB'
  | 'New Holland'
  | 'Volvo CE'
  | 'Hyundai'
  | 'John Deere'
  | 'Doosan'
  | 'XCMG'
  | 'LiuGong'
  | 'SDLG'
  | 'Shantui'
  | 'SEM'
  | 'XGMA'
  | 'Yutong'
  | 'Changlin'
  | 'Clark'
  | 'Hangcha'
  | 'Heli'
  | 'Tiangong'
  | 'Degong'
  | 'Sinomach'
  | 'Titan'
  | 'Isuzu'
  | 'COMMAQ'
  | 'Multimarcas';

export type MachineType = 
  | 'Escavadeira Hidráulica'
  | 'Retroescavadeira'
  | 'Pá Carregadeira'
  | 'Motoniveladora'
  | 'Trator de Esteira'
  | 'Miniescavadeira / Bobcat'
  | 'Trator Agrícola'
  | 'Empilhadeira';

export interface Product {
  id: string;
  name: string;
  partNumber: string;
  oemCode?: string;
  brand: Brand;
  category: MachineCategory;
  categoryName: string;
  machineTypes: MachineType[];
  compatibleModels: string[];
  description: string;
  specifications: Record<string, string>;
  image: string;
  secondaryImages?: string[];
  inStock: boolean;
  stockQuantityText?: string;
  condition: 'Novo' | 'OEM' | 'Genuíno';
  featured?: boolean;
  warranty: string;
  weightKg?: number;
  price?: string;
  isUnderQuote?: boolean;
  originalImageUrl?: string;
  localImagePath?: string;
  fallbackImage?: string;
  futureFields?: Record<string, string>;
}

export interface QuoteItem {
  product: Product;
  quantity: number;
  notes?: string;
}

export interface MachineFilterState {
  machineType: string;
  brand: string;
  model: string;
}

export interface SiteConfig {
  headerHorario: string;
  headerPhone: string;
  headerLocalizacao: string;
  topUrgentAlert: string;
  whatsappNumber: string;
  whatsappMessage: string;
  floatingWhatsAppActive: boolean;
  email: string;
  address: string;
  // Future Expansion & Company Details
  pdfCatalogUrl?: string;
  pdfCatalogTitle?: string;
  razaoSocial?: string;
  cnpj?: string;
  chavePix?: string;
  bancosDados?: string;
  instagramUrl?: string;
  facebookUrl?: string;
}

export interface CategoryItem {
  id: string;
  name: string;
  description?: string;
  itemCount?: number | string;
  slug?: string;
  iconName?: string;
  image?: string;
  subcategories?: string[];
}

export interface MachineFleetItem {
  id: string;
  name: string;
  brand: string;
  model: string;
  serialNumber?: string;
  year?: string;
  notes?: string;
}

export interface UserAddress {
  street: string;
  number: string;
  complement?: string;
  neighborhood: string;
  city: string;
  state: string;
  zipCode: string;
  reference?: string;
}

export interface UserProfile {
  id: string;
  name: string;
  tradeName?: string;
  email: string;
  document: string;
  documentType: 'PJ' | 'PF';
  contactPerson: string;
  phone: string;
  stateRegistration?: string;
  address: UserAddress;
  createdAt: string;
  fleet?: MachineFleetItem[];
}

export interface OrderItem {
  productId: string;
  name: string;
  partNumber: string;
  brand: string;
  quantity: number;
  unitPrice?: string;
  image: string;
}

export type OrderStatus = 
  | 'em_analise' 
  | 'cotado' 
  | 'aprovado' 
  | 'faturado' 
  | 'em_transporte' 
  | 'entregue';

export interface Order {
  id: string;
  date: string;
  status: OrderStatus;
  statusLabel: string;
  items: OrderItem[];
  totalValue?: string;
  shippingMethod: string;
  trackingCode?: string;
  trackingUrl?: string;
  invoiceNumber?: string;
  notes?: string;
  estimatedDelivery?: string;
  machineModel?: string;
}

export interface SiteManagerCategoryItem {
  id: string;
  name: string;
  description: string;
  image: string;
  itemCount: string;
}

export interface SiteManagerContent {
  header: {
    logoUrl: string;
    topUrgentAlert: string;
    headerPhone: string;
    whatsappNumber: string;
    headerHorario: string;
    headerLocalizacao: string;
    pdfCatalogUrl: string;
    pdfCatalogTitle: string;
  };
  homeHero: {
    backgroundBannerUrl: string;
    topBadge: string;
    toolBadge: string;
    titleMain: string;
    titleHighlight: string;
    description: string;
    btnCatalogText: string;
    btnWhatsappText: string;
    btnPdfText: string;
    proof1: string;
    proof2: string;
    proof3: string;
  };
  homeAbout: {
    tag: string;
    title: string;
    p1: string;
    p2: string;
    yearsBadgeNumber: string;
    yearsBadgeText: string;
    addressCardTitle: string;
    addressCardText: string;
    addressCardDesc: string;
    fachadaImgUrl: string;
    placaImgUrl: string;
    videoUrl: string;
    stat1Val: string;
    stat1Label: string;
    stat2Val: string;
    stat2Label: string;
    stat3Val: string;
    stat3Label: string;
    stat4Val: string;
    stat4Label: string;
  };
  homeWhy: {
    badge: string;
    title: string;
    desc: string;
    p1Title: string;
    p1Desc: string;
    p2Title: string;
    p2Desc: string;
    p3Title: string;
    p3Desc: string;
    p4Title: string;
    p4Desc: string;
  };
  homeMachines: {
    badge: string;
    title: string;
    desc: string;
    ctaText: string;
  };
  homeContact: {
    badge: string;
    title: string;
    desc: string;
    formTitle?: string;
    formSubtitle?: string;
    whatsapp: string;
    phone: string;
    email: string;
    hours: string;
    address: string;
    cityState?: string;
    mapsQuery?: string;
    mapsEmbedUrl?: string;
    instagramUrl?: string;
    facebookUrl?: string;
  };
  categories: SiteManagerCategoryItem[];
  partnerBrands?: SiteManagerPartnerBrandsContent;
  services?: SiteManagerServicesContent;
  heroFinder?: HeroFinderContent;
  lgpd?: {
    enabled: boolean;
    message: string;
    acceptButtonText: string;
    policyLinkText: string;
  };
  instagramFeed?: InstagramFeedContent;
  footer: {
    aboutText: string;
    address: string;
    hours: string;
    phone: string;
    whatsapp: string;
    email: string;
    razaoSocial: string;
    cnpj: string;
    razaoSocialCnpj?: string;
    copyrightText?: string;
    pixNote: string;
    boletoNote: string;
    cartaoNote: string;
    tedNote: string;
    finameNote: string;
  };
}

export interface HeroFinderOptionItem {
  id: string;
  label: string;
  value: string;
  categorySlug: string;
  machineTypes?: string[];
}

export interface HeroFinderContent {
  badgeText: string;
  title: string;
  subtitle: string;
  submitText: string;
  showHelper: boolean;
  helperText: string;
  helperLinkText: string;
  typeEnabled: boolean;
  typeLabel: string;
  typeDefaultLabel: string;
  machineTypes: HeroFinderOptionItem[];
  brandEnabled: boolean;
  brandLabel: string;
  brandDefaultLabel: string;
  brands: HeroFinderOptionItem[];
  keywordEnabled: boolean;
  keywordLabel: string;
  keywordPlaceholder: string;
}

export interface SiteManagerServicesContent {
  sectionTag: string;
  sectionTitle: string;
  sectionSubtitle: string;
  bannerHeadline: string;
  service1Tag: string;
  service1Title: string;
  service1Desc: string;
  service2Tag: string;
  service2Title: string;
  service2Desc: string;
  service3Tag: string;
  service3Title: string;
  service3Desc: string;
}

export interface PartnerBrandItem {
  id: string;
  name: string;
  logoUrl: string;
}

export interface SiteManagerPartnerBrandsContent {
  sectionTag: string;
  sectionTitle: string;
  sectionSubtitle: string;
  items: PartnerBrandItem[];
}

export interface InstagramPostItem {
  id: string;
  imageUrl: string;
  caption: string;
  postUrl: string;
  dateLabel: string;
  mediaType?: 'image' | 'video' | 'carousel';
  likesCount?: number;
}

export interface InstagramFeedContent {
  enabled: boolean;
  username: string;
  profileName: string;
  profileBio: string;
  profileAvatarUrl: string;
  profileUrl: string;
  sectionTag: string;
  sectionTitle: string;
  sectionSubtitle: string;
  accessToken?: string;
  posts: InstagramPostItem[];
}



