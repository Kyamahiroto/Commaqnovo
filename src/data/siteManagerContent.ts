import { SiteManagerContent, HeroFinderContent, InstagramFeedContent } from '../types';

export const DEFAULT_HERO_FINDER: HeroFinderContent = {
  badgeText: 'Localizador Rápido',
  title: 'Localizador Rápido de Peças',
  subtitle: 'Busque componentes compatíveis com seu maquinário',
  submitText: 'Filtrar no Catálogo',
  showHelper: true,
  helperText: 'Tem apenas a plaqueta ou número de série?',
  helperLinkText: 'Cotação por Plaqueta',
  typeEnabled: true,
  typeLabel: 'Tipo de Máquina:',
  typeDefaultLabel: 'Todos os Equipamentos',
  machineTypes: [
    { id: 'mt-loader', label: 'Pá Carregadeira', value: 'Pá Carregadeira', categorySlug: 'pas-carregadeiras' },
    { id: 'mt-forklift', label: 'Empilhadeira', value: 'Empilhadeira', categorySlug: 'empilhadeiras' },
    { id: 'mt-excavator', label: 'Escavadeira Hidráulica', value: 'Escavadeira Hidráulica', categorySlug: 'all' },
    { id: 'mt-backhoe', label: 'Retroescavadeira', value: 'Retroescavadeira', categorySlug: 'all' },
    { id: 'mt-grader', label: 'Motoniveladora', value: 'Motoniveladora', categorySlug: 'all' },
    { id: 'mt-dozer', label: 'Trator de Esteira', value: 'Trator de Esteira', categorySlug: 'rolamentos' }
  ],
  brandEnabled: true,
  brandLabel: 'Marca / Montadora:',
  brandDefaultLabel: 'Todas as Marcas',
  brands: [
    { id: 'br-commaq', label: 'COMMAQ', value: 'COMMAQ', categorySlug: '', machineTypes: ['Pá Carregadeira', 'Empilhadeira'] },
    { id: 'br-cat', label: 'Caterpillar (CAT)', value: 'Caterpillar', categorySlug: '', machineTypes: ['Pá Carregadeira', 'Escavadeira Hidráulica', 'Retroescavadeira', 'Motoniveladora', 'Trator de Esteira'] },
    { id: 'br-komatsu', label: 'Komatsu', value: 'Komatsu', categorySlug: '', machineTypes: ['Pá Carregadeira', 'Escavadeira Hidráulica', 'Retroescavadeira', 'Motoniveladora', 'Trator de Esteira'] },
    { id: 'br-case', label: 'Case Construction', value: 'Case Construction', categorySlug: '', machineTypes: ['Pá Carregadeira', 'Escavadeira Hidráulica', 'Retroescavadeira', 'Motoniveladora', 'Trator de Esteira'] },
    { id: 'br-jcb', label: 'JCB', value: 'JCB', categorySlug: '', machineTypes: ['Pá Carregadeira', 'Escavadeira Hidráulica', 'Retroescavadeira'] },
    { id: 'br-volvo', label: 'Volvo CE', value: 'Volvo CE', categorySlug: '', machineTypes: ['Pá Carregadeira', 'Escavadeira Hidráulica', 'Motoniveladora'] },
    { id: 'br-newholland', label: 'New Holland', value: 'New Holland', categorySlug: '', machineTypes: ['Pá Carregadeira', 'Escavadeira Hidráulica', 'Retroescavadeira', 'Motoniveladora', 'Trator de Esteira'] },
    { id: 'br-hyundai', label: 'Hyundai', value: 'Hyundai', categorySlug: '', machineTypes: ['Pá Carregadeira', 'Escavadeira Hidráulica', 'Empilhadeira'] },
    { id: 'br-johndeere', label: 'John Deere', value: 'John Deere', categorySlug: '', machineTypes: ['Pá Carregadeira', 'Escavadeira Hidráulica', 'Retroescavadeira', 'Motoniveladora', 'Trator de Esteira'] },
    { id: 'br-xcmg', label: 'XCMG', value: 'XCMG', categorySlug: '', machineTypes: ['Pá Carregadeira', 'Escavadeira Hidráulica', 'Motoniveladora'] },
    { id: 'br-xgma', label: 'XGMA', value: 'XGMA', categorySlug: '', machineTypes: ['Pá Carregadeira'] },
    { id: 'br-sdlg', label: 'SDLG', value: 'SDLG', categorySlug: '', machineTypes: ['Pá Carregadeira'] },
    { id: 'br-hangcha', label: 'Hangcha', value: 'Hangcha', categorySlug: 'empilhadeiras', machineTypes: ['Empilhadeira'] },
    { id: 'br-toyota', label: 'Toyota Empilhadeiras', value: 'Toyota', categorySlug: 'empilhadeiras', machineTypes: ['Empilhadeira'] }
  ],
  keywordEnabled: true,
  keywordLabel: 'Código da Peça ou Palavra-chave:',
  keywordPlaceholder: 'Ex: 1U3352, Corrente, Bomba, Filtro...'
};

export const DEFAULT_PARTNER_BRANDS = [
  { id: 'xgma', name: 'XGMA', logoUrl: '/assets/images/brands/xgma.png' },
  { id: 'xcmg', name: 'XCMG', logoUrl: '/assets/images/brands/xcmg.png' },
  { id: 'sinomach', name: 'SINOMACH', logoUrl: '/assets/images/brands/sinomach.png' },
  { id: 'sem', name: 'SEM (Caterpillar)', logoUrl: '/assets/images/brands/sem.png' },
  { id: 'un-forklift', name: 'U.N. Forklift', logoUrl: '/assets/images/brands/un-forklift.png' },
  { id: 'toyota', name: 'Toyota Empilhadeiras', logoUrl: '/assets/images/brands/toyota.png' },
  { id: 'maximal', name: 'Maximal', logoUrl: '/assets/images/brands/maximal.png' },
  { id: 'huahe', name: 'Huahe', logoUrl: '/assets/images/brands/huahe.png' },
  { id: 'hangcha', name: 'Hangcha', logoUrl: '/assets/images/brands/hangcha.jpg' },
  { id: 'degong', name: 'Degong', logoUrl: '/assets/images/brands/degong.jpg' },
  { id: 'sdlg', name: 'SDLG', logoUrl: '/assets/images/brands/sdlg.png' }
];

export const DEFAULT_INSTAGRAM_FEED: InstagramFeedContent = {
  enabled: true,
  username: 'commaqmt',
  profileName: 'COMMAQ · Máquinas & Peças',
  profileBio: 'Locação, venda e peças para empilhadeiras e pás carregadeiras importadas · Cuiabá/MT · Envio para todo o Brasil',
  profileAvatarUrl: '/assets/images/WhatsApp-Image-2019-06-12-at-11.12-225x267_3b5f9d2d.jpg',
  profileUrl: 'https://instagram.com/commaqmt/',
  sectionTag: 'Siga no Instagram',
  sectionTitle: 'Acompanhe Nosso Dia a Dia e Bastidores',
  sectionSubtitle: 'Novidades em peças pesadas, chegadas de carretas, testes técnicos e despacho aéreo em tempo real.',
  accessToken: '',
  posts: [
    {
      id: 'ig-1',
      imageUrl: '/assets/images/carregadeira_1.jpg',
      caption: 'Pá carregadeira pronta entrega no pátio da COMMAQ em Cuiabá/MT. Locação, venda, peças e manutenção especializada para sua operação não parar!',
      postUrl: 'https://instagram.com/commaqmt/',
      dateLabel: 'Cuiabá · MT',
      mediaType: 'carousel',
      likesCount: 148
    },
    {
      id: 'ig-2',
      imageUrl: '/assets/images/empilhadeira_1.jpg',
      caption: 'Empilhadeiras Diesel e GLP com torre triplex disponíveis para locação mensal e venda imediata. Frota revisada e pronta para trabalhar.',
      postUrl: 'https://instagram.com/commaqmt/',
      dateLabel: 'Locação & Venda',
      mediaType: 'image',
      likesCount: 132
    },
    {
      id: 'ig-3',
      imageUrl: '/assets/images/hero-banner-maquinas.jpg',
      caption: 'Máquina parada na obra ou fazenda? Nossa equipe técnica identifica a peça correta pela plaqueta e despacha no mesmo dia via aéreo ou rodoviário!',
      postUrl: 'https://instagram.com/commaqmt/',
      dateLabel: 'Despacho Expresso',
      mediaType: 'video',
      likesCount: 194
    },
    {
      id: 'ig-4',
      imageUrl: '/assets/images/carregadeira_2.jpg',
      caption: 'Peças e manutenção preventiva e corretiva em pás carregadeiras importadas XCMG, XGMA, SDLG, SEM e Sinomach com equipe especializada.',
      postUrl: 'https://instagram.com/commaqmt/',
      dateLabel: 'Linha Amarela',
      mediaType: 'image',
      likesCount: 117
    },
    {
      id: 'ig-5',
      imageUrl: '/assets/images/empilhadeira_2.jpg',
      caption: 'Componentes de motor, transmissão, freios, filtros e sistema hidráulico para empilhadeiras Hangcha, Maximal, Huahe, U.N. e Toyota.',
      postUrl: 'https://instagram.com/commaqmt/',
      dateLabel: 'Estoque Próprio',
      mediaType: 'carousel',
      likesCount: 98
    },
    {
      id: 'ig-6',
      imageUrl: '/assets/images/WhatsApp-Image-2019-06-12-at-11.12-640x360_39cdf6db.jpg',
      caption: 'Nossa sede no Distrito Industrial de Cuiabá - Mato Grosso. Mais de 20 anos construindo parcerias sólidas com empresas e produtores rurais.',
      postUrl: 'https://instagram.com/commaqmt/',
      dateLabel: 'Matriz Cuiabá',
      mediaType: 'image',
      likesCount: 164
    },
    {
      id: 'ig-7',
      imageUrl: '/assets/images/carregadeira_3.jpg',
      caption: 'Caçambas, lâminas, dentes, pinos, buchas temperadas e comandos hidráulicos em estoque para carregamento imediato.',
      postUrl: 'https://instagram.com/commaqmt/',
      dateLabel: 'Pronta Entrega',
      mediaType: 'image',
      likesCount: 109
    },
    {
      id: 'ig-8',
      imageUrl: '/assets/images/empilhadeira_4.jpg',
      caption: 'Precisando de atendimento rápido? Fale com nossos consultores pelo telefone (65) 3626-1010 ou solicite cotação direta no WhatsApp.',
      postUrl: 'https://instagram.com/commaqmt/',
      dateLabel: 'Mesa Técnica',
      mediaType: 'image',
      likesCount: 125
    }
  ]
};

export const DEFAULT_SITE_MANAGER_CONTENT: SiteManagerContent = {
  header: {
    logoUrl: '',
    topUrgentAlert: 'MÁQUINA PARADA? DESPACHAMOS PEÇAS HOJE MESMO PARA TODO O BRASIL VIA AÉREO E RODOVIÁRIO',
    headerPhone: '(65) 3626-1010',
    whatsappNumber: '556536261010',
    headerHorario: 'Seg-Sex das 7:30 às 11:30 e das 13:00 às 17:30h',
    headerLocalizacao: 'Rua S, Nº 269, Distrito Industrial - Cuiabá/MT',
    pdfCatalogUrl: '/downloads/catalogo-commaquinas-2026.pdf',
    pdfCatalogTitle: 'Baixar Catálogo em PDF'
  },
  homeHero: {
    backgroundBannerUrl: '/assets/images/hero-banner-maquinas.jpg',
    topBadge: 'COMMAQ · MÁQUINAS CHINESAS & PEÇAS DE REPOSIÇÃO',
    toolBadge: 'Locação · Peças · Manutenção Especializada',
    titleMain: 'Máquinas Chinesas &',
    titleHighlight: 'Peças de Reposição',
    description: 'A Centro Oeste Máquinas trabalha com peças e componentes para máquinas chinesas, com soluções para pá carregadeiras, empilhadeiras nacionais e importadas. Qualidade, disponibilidade e suporte para sua máquina não parar.',
    btnCatalogText: 'Navegar no Catálogo',
    btnWhatsappText: 'Cotar no WhatsApp (65) 3626-1010',
    btnPdfText: 'Baixar Catálogo PDF',
    proof1: 'Locação e Venda de Empilhadeiras',
    proof2: 'Peças e Manutenção em Empilhadeiras e Pá Carregadeiras Importadas',
    proof3: 'Pronta Entrega em Cuiabá & Despacho Brasil'
  },
  homeAbout: {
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
  },
  homeWhy: {
    badge: 'Diferenciais COMMAQ',
    title: 'Por Que Mais de 3.000 Frotistas e Construtoras Escolhem a COMMAQ',
    desc: 'Excelência operacional, agilidade logística e conhecimento técnico aprofundado para atender operações que não podem parar.',
    p1Title: 'Pronta Entrega Real',
    p1Desc: 'Armazém estruturado com mais de 35.000 itens disponíveis para carregamento imediato em Cuiabá - MT.',
    p2Title: 'Despacho Expresso',
    p2Desc: 'Envio aéreo para capitais e integração rodoviária com as principais transportadoras do agronegócio.',
    p3Title: 'Procedência & Garantia',
    p3Desc: '100% dos produtos novos acompanhados de Nota Fiscal Eletrônica e garantia técnica de fábrica.',
    p4Title: 'Faturamento Corporativo',
    p4Desc: 'Condições de pagamento via Boleto Bancário faturado a prazo para produtores rurais, construtoras e frotistas.'
  },
  homeMachines: {
    badge: 'Equipamentos Pesados',
    title: 'Máquinas Pronta Entrega: Carregadeiras e Empilhadeiras COMMAQ',
    desc: 'Equipamentos robustos com garantia de fábrica, cabines climatizadas e suporte pós-venda em Mato Grosso.',
    ctaText: 'Solicitar Ficha Técnica e Proposta Comercial'
  },
  homeContact: {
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
  },
  categories: [
    {
      id: 'pas-carregadeiras',
      name: 'PÁS CARREGADEIRAS',
      description: 'Pás carregadeiras robustas COMMAQ de 3 toneladas com caçamba de 1,8m³, motor Deutz e braço telescópico.',
      image: '/assets/aistudio/carregadeira_1.jpg',
      itemCount: '3 modelos'
    },
    {
      id: 'empilhadeiras',
      name: 'EMPILHADEIRAS',
      description: 'Empilhadeiras COMMAQ FD30 Diesel e GLP com torre triplex de 4,7m e 6,0m para verticalização pesada.',
      image: '/assets/aistudio/empilhadeira_1.jpg',
      itemCount: '4 modelos'
    },
    {
      id: 'motor',
      name: 'MOTOR',
      description: 'Kits de motor, pistões, camisas, bronzinas, virabrequins, turbos e juntas para Cummins, Deutz, CAT e Weichai.',
      image: 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=800&q=80',
      itemCount: '+180 peças'
    },
    {
      id: 'transmissao',
      name: 'TRANSMISSÃO',
      description: 'Discos de embreagem, engrenagens, conversores de torque e eixos cardan para ZF, Clark e transmissões pesadas.',
      image: 'https://images.unsplash.com/photo-1619642751034-765dfdf7c58e?auto=format&fit=crop&w=800&q=80',
      itemCount: '+120 peças'
    },
    {
      id: 'rolamentos',
      name: 'ROLAMENTOS & MATERIAL RODANTE',
      description: 'Rolamentos cônicos, roletes, correntes, sapatas e guias para tratores de esteira e escavadeiras.',
      image: 'https://images.unsplash.com/photo-1504917599217-d4dc5ebe6122?auto=format&fit=crop&w=800&q=80',
      itemCount: '+90 peças'
    },
    {
      id: 'filtros',
      name: 'FILTROS & LUBRIFICAÇÃO',
      description: 'Filtros de óleo, combustível, separadores de água, ar primário e secundário e filtros hidráulicos industriais.',
      image: 'https://images.unsplash.com/photo-1486006920555-c77dce18193b?auto=format&fit=crop&w=800&q=80',
      itemCount: '+110 peças'
    },
    {
      id: 'sistema-de-freio',
      name: 'SISTEMA DE FREIO',
      description: 'Pastilhas, discos sinterizados, cilindros mestres, pinças e válvulas pneumáticas de frenagem.',
      image: 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=800&q=80',
      itemCount: '+75 peças'
    },
    {
      id: 'sistema-hidraulico',
      name: 'SISTEMA HIDRÁULICO',
      description: 'Bombas de engrenagem, bombas de pistão, comandos direcionais, cilindros e vedações de alta pressão.',
      image: 'https://images.unsplash.com/photo-1581092335397-9583fe92d232?auto=format&fit=crop&w=800&q=80',
      itemCount: '+95 peças'
    }
  ],
  partnerBrands: {
    sectionTag: '',
    sectionTitle: 'Marcas Parceiras & Linhas Atendidas',
    sectionSubtitle: 'Peças genuínas e conjuntos de reposição para as principais fabricantes de pás carregadeiras, empilhadeiras e maquinário pesado do mercado.',
    items: DEFAULT_PARTNER_BRANDS
  },
  services: {
    sectionTag: 'NOSSOS SERVIÇOS',
    sectionTitle: 'Locação, Peças & Manutenção Especializada',
    sectionSubtitle: 'Trabalhamos com Locação e venda de empilhadeiras, peças e manutenção em empilhadeiras e pá carregadeiras importadas.',
    bannerHeadline: 'Trabalhamos com Locação e venda de empilhadeiras, peças e manutenção em empilhadeiras e pá carregadeiras importadas.',
    service1Tag: 'Movimentação & Logística',
    service1Title: 'Locação e venda de Empilhadeiras',
    service1Desc: 'Locação flexível (mensal e contratos customizados) e venda de empilhadeiras novas e revisadas (Diesel e GLP) com torre triplex. Frotas de pronta-entrega para armazéns, logística, agroindústria e centros de distribuição.',
    service2Tag: 'Assistência Técnica & Oficina',
    service2Title: 'Peças e manutenção em empilhadeiras e pá carregadeiras importadas',
    service2Desc: 'Equipe técnica e mecânica especializada em máquinas importadas (XCMG, XGMA, SEM, SDLG, Hangcha, Huahe, Degong, Maximal, Toyota, U.N.). Manutenção preventiva e corretiva, diagnóstico ágil e socorro emergencial.',
    service3Tag: 'Linha Amarela & Força Pesada',
    service3Title: 'PEÇAS E MANUTENÇÃO Pá Carregadeiras',
    service3Desc: 'Estoque imediato de peças de reposição e suporte técnico para pás carregadeiras importadas. Material rodante, caçambas, pinos, buchas, comandos hidráulicos, bombas e kits completos de motor.'
  },
  heroFinder: DEFAULT_HERO_FINDER,
  lgpd: {
    enabled: true,
    message: 'Utilizamos cookies e armazenamento local para melhorar sua experiência de navegação, salvar sua cesta de cotações e garantir a segurança de seus dados conforme a Lei Geral de Proteção de Dados (LGPD - Lei nº 13.709/2018). Ao continuar navegando, você concorda com nossos Termos de Uso e Política de Privacidade.',
    acceptButtonText: 'Aceitar',
    policyLinkText: 'Termos de Uso e Proteção de Dados'
  },
  instagramFeed: DEFAULT_INSTAGRAM_FEED,
  footer: {
    aboutText: 'Distribuidora e comércio de peças de reposição para escavadeiras, pás carregadeiras, retroescavadeiras, motoniveladoras e tratores de esteira. Agilidade de despacho para não deixar sua máquina parar.',
    address: 'Rua S, Nº 269, Complemento Quadra 14, lotes 50 - Cuiabá, Mato Grosso',
    hours: 'Seg-Sex das 7:30 às 11:30 e das 13:00 às 17:30h',
    phone: '(65) 3626-1010',
    whatsapp: '(65) 3626-1010',
    email: 'vendas@commaquinas.com.br',
    razaoSocial: 'Centro Oeste Comércio de Máquinas de Movimentação',
    cnpj: '15.381.425/0001-83',
    razaoSocialCnpj: 'Centro Oeste Comércio de Máquinas de Movimentação - CNPJ: 15.381.425/0001-83',
    copyrightText: '© 2026 COMMAQ - Todos os direitos reservados.',
    pixNote: 'Chave CNPJ instantânea',
    boletoNote: 'A prazo para PJ e Frotistas',
    cartaoNote: 'Parcelamento em até 12x via Visa, Mastercard e Elo',
    tedNote: 'Banco do Brasil & Bradesco',
    finameNote: 'Linhas BNDES / Finame para maquinário e conjuntos'
  }
};

const STORAGE_KEY = 'com_maquinas_site_manager_content_v1';

export function getSiteManagerContent(): SiteManagerContent {
  if (typeof window === 'undefined') {
    return DEFAULT_SITE_MANAGER_CONTENT;
  }
  try {
    const raw = localStorage.getItem(STORAGE_KEY);
    if (!raw) return DEFAULT_SITE_MANAGER_CONTENT;
    const parsed = JSON.parse(raw);
    return {
      header: { ...DEFAULT_SITE_MANAGER_CONTENT.header, ...parsed.header },
      homeHero: { ...DEFAULT_SITE_MANAGER_CONTENT.homeHero, ...parsed.homeHero },
      homeAbout: { ...DEFAULT_SITE_MANAGER_CONTENT.homeAbout, ...parsed.homeAbout },
      homeWhy: { ...DEFAULT_SITE_MANAGER_CONTENT.homeWhy, ...parsed.homeWhy },
      homeMachines: { ...DEFAULT_SITE_MANAGER_CONTENT.homeMachines, ...parsed.homeMachines },
      homeContact: { ...DEFAULT_SITE_MANAGER_CONTENT.homeContact, ...parsed.homeContact },
      categories: parsed.categories && Array.isArray(parsed.categories) ? parsed.categories : DEFAULT_SITE_MANAGER_CONTENT.categories,
      partnerBrands: parsed.partnerBrands && Array.isArray(parsed.partnerBrands.items) ? parsed.partnerBrands : DEFAULT_SITE_MANAGER_CONTENT.partnerBrands,
      services: parsed.services ? { ...DEFAULT_SITE_MANAGER_CONTENT.services, ...parsed.services } : DEFAULT_SITE_MANAGER_CONTENT.services,
      heroFinder: parsed.heroFinder ? { ...DEFAULT_HERO_FINDER, ...parsed.heroFinder } : DEFAULT_HERO_FINDER,
      lgpd: parsed.lgpd ? { ...DEFAULT_SITE_MANAGER_CONTENT.lgpd!, ...parsed.lgpd } : DEFAULT_SITE_MANAGER_CONTENT.lgpd,
      instagramFeed: parsed.instagramFeed
        ? {
            ...DEFAULT_INSTAGRAM_FEED,
            ...parsed.instagramFeed,
            posts: Array.isArray(parsed.instagramFeed.posts)
              ? parsed.instagramFeed.posts
              : DEFAULT_INSTAGRAM_FEED.posts
          }
        : DEFAULT_INSTAGRAM_FEED,
      footer: { ...DEFAULT_SITE_MANAGER_CONTENT.footer, ...parsed.footer }
    };
  } catch (err) {
    console.error('Error reading site manager content from localStorage', err);
    return DEFAULT_SITE_MANAGER_CONTENT;
  }
}

export function saveSiteManagerContent(content: SiteManagerContent): void {
  if (typeof window === 'undefined') return;
  try {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(content));
    window.dispatchEvent(new CustomEvent('commaq_site_content_updated', { detail: content }));
  } catch (err) {
    console.error('Error saving site manager content to localStorage', err);
  }
}
