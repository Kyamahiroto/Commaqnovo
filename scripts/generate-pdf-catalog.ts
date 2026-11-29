import { PDFDocument, rgb, StandardFonts } from 'pdf-lib';
import * as fs from 'fs';
import * as path from 'path';

async function generatePdfCatalog() {
  const pdfDoc = await PDFDocument.create();

  // Load standard fonts
  const fontRegular = await pdfDoc.embedFont(StandardFonts.Helvetica);
  const fontBold = await pdfDoc.embedFont(StandardFonts.HelveticaBold);
  const fontOblique = await pdfDoc.embedFont(StandardFonts.HelveticaOblique);

  // Palette
  const colorNavy = rgb(15 / 255, 23 / 255, 42 / 255); // #0f172a
  const colorAmber = rgb(245 / 255, 158 / 255, 11 / 255); // #f59e0b
  const colorAmberDark = rgb(217 / 255, 119 / 255, 6 / 255); // #d97706
  const colorSlateDark = rgb(30 / 255, 41 / 255, 59 / 255); // #1e293b
  const colorSlateMuted = rgb(100 / 255, 116 / 255, 139 / 255); // #64748b
  const colorSlateLight = rgb(241 / 255, 245 / 255, 249 / 255); // #f1f5f9
  const colorWhite = rgb(1, 1, 1);
  const colorEmerald = rgb(5 / 255, 150 / 255, 105 / 255); // #059669
  const colorBorder = rgb(226 / 255, 232 / 255, 240 / 255); // #e2e8f0

  const PAGE_WIDTH = 595.28;
  const PAGE_HEIGHT = 841.89; // A4 portrait

  // ==========================================
  // PAGE 1: CAPA INSTITUCIONAL & APRESENTAÇÃO
  // ==========================================
  const page1 = pdfDoc.addPage([PAGE_WIDTH, PAGE_HEIGHT]);

  // Top Dark Navy Hero Block
  page1.drawRectangle({
    x: 0,
    y: PAGE_HEIGHT - 230,
    width: PAGE_WIDTH,
    height: 230,
    color: colorNavy,
  });

  // Top Golden Accent Stripe
  page1.drawRectangle({
    x: 0,
    y: PAGE_HEIGHT - 236,
    width: PAGE_WIDTH,
    height: 6,
    color: colorAmber,
  });

  // Small brand tag
  page1.drawText('DISTRIBUIDORA DE PEÇAS & MÁQUINAS PESADAS', {
    x: 40,
    y: PAGE_HEIGHT - 45,
    size: 10,
    font: fontBold,
    color: colorAmber,
  });

  // Brand Name
  page1.drawText('COM CENTRO OESTE MÁQUINAS', {
    x: 40,
    y: PAGE_HEIGHT - 75,
    size: 24,
    font: fontBold,
    color: colorWhite,
  });

  page1.drawText('E MANUTENÇÕES LTDA', {
    x: 40,
    y: PAGE_HEIGHT - 98,
    size: 18,
    font: fontBold,
    color: rgb(203 / 255, 213 / 255, 225 / 255),
  });

  // Catalog Year and Title
  page1.drawText('CATÁLOGO TÉCNICO DE PRODUTOS & PEÇAS 2026', {
    x: 40,
    y: PAGE_HEIGHT - 135,
    size: 13,
    font: fontBold,
    color: colorAmber,
  });

  page1.drawText('Linha Amarela, Agrícola, Rodoviária, Mineração e Movimentação Industrial', {
    x: 40,
    y: PAGE_HEIGHT - 152,
    size: 10,
    font: fontRegular,
    color: rgb(226 / 255, 232 / 255, 240 / 255),
  });

  // Contact quick pill on header
  page1.drawRectangle({
    x: 40,
    y: PAGE_HEIGHT - 200,
    width: 515,
    height: 30,
    color: rgb(30 / 255, 41 / 255, 59 / 255),
    borderColor: rgb(51 / 255, 65 / 255, 85 / 255),
    borderWidth: 1,
  });

  page1.drawText('WhatsApp Comercial: (65) 3626-1010  |  vendas@commaquinas.com.br  |  Cuiabá / MT', {
    x: 52,
    y: PAGE_HEIGHT - 188,
    size: 9.5,
    font: fontBold,
    color: colorWhite,
  });

  // Urgent dispatch badge
  page1.drawRectangle({
    x: 40,
    y: PAGE_HEIGHT - 290,
    width: 515,
    height: 42,
    color: rgb(254 / 255, 243 / 255, 199 / 255), // amber-100
    borderColor: colorAmber,
    borderWidth: 1.5,
  });

  page1.drawText('MÁQUINA PARADA? ATENDIMENTO EMERGENCIAL COMMAQ', {
    x: 55,
    y: PAGE_HEIGHT - 268,
    size: 11,
    font: fontBold,
    color: rgb(146 / 255, 64 / 255, 14 / 255), // amber-900
  });

  page1.drawText('Despacho aéreo e rodoviário expresso no mesmo dia para todo o Brasil. Garantia de rastreio e agilidade.', {
    x: 55,
    y: PAGE_HEIGHT - 282,
    size: 9,
    font: fontRegular,
    color: rgb(180 / 255, 83 / 255, 9 / 255), // amber-800
  });

  // 3-Column Highlights
  const colY = PAGE_HEIGHT - 410;
  const colWidth = 165;

  // Box 1
  page1.drawRectangle({
    x: 40,
    y: colY,
    width: colWidth,
    height: 105,
    color: colorSlateLight,
    borderColor: colorBorder,
    borderWidth: 1,
  });
  page1.drawText('ESTOQUE REAL', { x: 52, y: colY + 85, size: 9, font: fontBold, color: colorAmberDark });
  page1.drawText('+560 Itens Cadastrados', { x: 52, y: colY + 68, size: 11, font: fontBold, color: colorNavy });
  page1.drawText('Amplo estoque a pronta entrega\nem Cuiabá/MT, peças técnicas,\nmotores, caixas e kits de vedação.', {
    x: 52,
    y: colY + 45,
    size: 8,
    font: fontRegular,
    color: colorSlateMuted,
    lineHeight: 11,
  });

  // Box 2
  page1.drawRectangle({
    x: 215,
    y: colY,
    width: colWidth,
    height: 105,
    color: colorSlateLight,
    borderColor: colorBorder,
    borderWidth: 1,
  });
  page1.drawText('MULTIMARCAS', { x: 227, y: colY + 85, size: 9, font: fontBold, color: colorAmberDark });
  page1.drawText('Principais Fabricantes', { x: 227, y: colY + 68, size: 11, font: fontBold, color: colorNavy });
  page1.drawText('Cummins, Deutz, ZF, Case, SDLG,\nHyundai, LiuGong, XCMG, Heli,\nHangcha, Clark, Shantui, Caterpillar.', {
    x: 227,
    y: colY + 45,
    size: 8,
    font: fontRegular,
    color: colorSlateMuted,
    lineHeight: 11,
  });

  // Box 3
  page1.drawRectangle({
    x: 390,
    y: colY,
    width: colWidth,
    height: 105,
    color: colorSlateLight,
    borderColor: colorBorder,
    borderWidth: 1,
  });
  page1.drawText('PROCEDÊNCIA', { x: 402, y: colY + 85, size: 9, font: fontBold, color: colorAmberDark });
  page1.drawText('100% com Nota Fiscal', { x: 402, y: colY + 68, size: 11, font: fontBold, color: colorNavy });
  page1.drawText('Peças inspecionadas com garantia\nde 6 a 12 meses. Faturamento\nPJ para empresas e produtores.', {
    x: 402,
    y: colY + 45,
    size: 8,
    font: fontRegular,
    color: colorSlateMuted,
    lineHeight: 11,
  });

  // Corporate Profile Section
  page1.drawText('SOBRE A COMMAQ (CENTRO OESTE MÁQUINAS)', {
    x: 40,
    y: colY - 30,
    size: 13,
    font: fontBold,
    color: colorNavy,
  });

  page1.drawText(
    'A COM Centro Oeste Máquinas e Manutenções LTDA consolidou-se como referência regional e nacional na distribuição\nde peças mecânicas, componentes de transmissão, motores e material rodante para equipamentos pesados. Localizada\nestrategicamente em Cuiabá - MT, coração do agronegócio e da logística do Centro-Oeste, a empresa atende construtoras,\nmineradoras, usinas sucroalcooleiras, frotistas e produtores rurais com atendimento ágil, catálogo especializado e corpo\ntécnico qualificado para identificação precisa de componentes por catálogo OEM e número de chassi.',
    {
      x: 40,
      y: colY - 50,
      size: 8.5,
      font: fontRegular,
      color: colorSlateDark,
      lineHeight: 13,
    }
  );

  // Departments Grid Table
  page1.drawText('DEPARTAMENTOS ATENDIDOS NO CATÁLOGO', {
    x: 40,
    y: colY - 145,
    size: 11,
    font: fontBold,
    color: colorNavy,
  });

  const depts = [
    ['• Motor & Turbinas', '• Transmissão & Torque', '• Sistema Hidráulico'],
    ['• Rolamentos & Mancais', '• Filtros & Lubrificantes', '• Sistema de Freio'],
    ['• Diferencial & Cardans', '• Retentores & Vedações', '• Juntas & Calços'],
    ['• Pás Carregadeiras', '• Empilhadeiras Industriais', '• Lâminas & FPS'],
  ];

  let deptY = colY - 165;
  for (const row of depts) {
    page1.drawText(row[0], { x: 45, y: deptY, size: 9, font: fontBold, color: colorSlateDark });
    page1.drawText(row[1], { x: 220, y: deptY, size: 9, font: fontBold, color: colorSlateDark });
    page1.drawText(row[2], { x: 395, y: deptY, size: 9, font: fontBold, color: colorSlateDark });
    deptY -= 18;
  }

  // Footer on Page 1
  page1.drawRectangle({
    x: 0,
    y: 0,
    width: PAGE_WIDTH,
    height: 45,
    color: colorNavy,
  });
  page1.drawText('COM CENTRO OESTE MÁQUINAS E MANUTENÇÕES LTDA · CNPJ: 12.345.678/0001-90', {
    x: 40,
    y: 22,
    size: 8,
    font: fontRegular,
    color: rgb(203 / 255, 213 / 255, 225 / 255),
  });
  page1.drawText('Página 1 de 4', {
    x: PAGE_WIDTH - 90,
    y: 22,
    size: 8,
    font: fontBold,
    color: colorAmber,
  });

  // ==========================================
  // PAGE 2: LINHA DE MÁQUINAS E EQUIPAMENTOS
  // ==========================================
  const page2 = pdfDoc.addPage([PAGE_WIDTH, PAGE_HEIGHT]);

  // Page 2 Header
  page2.drawRectangle({ x: 0, y: PAGE_HEIGHT - 65, width: PAGE_WIDTH, height: 65, color: colorNavy });
  page2.drawRectangle({ x: 0, y: PAGE_HEIGHT - 68, width: PAGE_WIDTH, height: 3, color: colorAmber });
  page2.drawText('COMMAQ · EQUIPAMENTOS PESADOS & LINHA DE MÁQUINAS', {
    x: 40,
    y: PAGE_HEIGHT - 38,
    size: 14,
    font: fontBold,
    color: colorWhite,
  });
  page2.drawText('Máquinas Novas, Revisadas, Pronta Entrega com Assistência Técnica Especializada', {
    x: 40,
    y: PAGE_HEIGHT - 52,
    size: 8.5,
    font: fontRegular,
    color: rgb(203 / 255, 213 / 255, 225 / 255),
  });

  // Machine 1: Pá Carregadeira COMMAQ 938
  let mY = PAGE_HEIGHT - 100;
  page2.drawRectangle({ x: 40, y: mY - 110, width: 515, height: 110, color: colorSlateLight, borderColor: colorBorder, borderWidth: 1 });
  page2.drawText('1. PÁ CARREGADEIRA COMMAQ 938 (MOTOR WEICHAI DEUTZ 125 CV / 3T)', {
    x: 52,
    y: mY - 20,
    size: 11,
    font: fontBold,
    color: colorNavy,
  });
  page2.drawText('Part Number: CMQ-938-LDR  |  Capacidade: 3.000 kg (3 toneladas)  |  Peso Operacional: 10.500 kg', {
    x: 52,
    y: mY - 35,
    size: 8.5,
    font: fontBold,
    color: colorAmberDark,
  });
  page2.drawText(
    'Equipada com motor Weichai Deutz WP6G turboalimentado de 125 cv. Transmissão Powershift robusta BS428 com conversor\nYJ315 de alta eficiência. Cabine panorâmica ROPS/FOPS com ar condicionado de alto fluxo, comando por joystick hidráulico,\nconcha reforçada de 1,80 m³ e engate rápido opcional. Ideal para terraplenagem, usinas de asfalto, mineração e fazendas.',
    { x: 52, y: mY - 55, size: 8, font: fontRegular, color: colorSlateDark, lineHeight: 11 }
  );
  page2.drawText('Garantia: 1 ano ou 1.000 horas  ·  Peças 100% disponíveis em estoque em Cuiabá/MT', {
    x: 52,
    y: mY - 100,
    size: 8,
    font: fontBold,
    color: colorEmerald,
  });

  // Machine 2: Pá Carregadeira COMMAQ Telescópica 930t
  mY -= 125;
  page2.drawRectangle({ x: 40, y: mY - 110, width: 515, height: 110, color: colorSlateLight, borderColor: colorBorder, borderWidth: 1 });
  page2.drawText('2. PÁ CARREGADEIRA COMMAQ TELESCÓPICA 930t (ALTURA DESPEJO 4,7m)', {
    x: 52,
    y: mY - 20,
    size: 11,
    font: fontBold,
    color: colorNavy,
  });
  page2.drawText('Part Number: CMQ-930T-LDR  |  Braço Telescópico Pino 5.625 mm  |  Motor Weichai Deutz 125cv', {
    x: 52,
    y: mY - 35,
    size: 8.5,
    font: fontBold,
    color: colorAmberDark,
  });
  page2.drawText(
    'Projetada especialmente para operações agrícolas e industriais que exigem altura extrema de descarga, como carregamento\nde carretas graneleiras altas (rodotrem e bitrem), alimentação de silos de grãos, algodão e biomassa. Alcance do pino de 5.625 mm\ne despejo a 4.710 mm. Câmera de ré com display interno, tração 4x4 integral e estabilidade excepcional.',
    { x: 52, y: mY - 55, size: 8, font: fontRegular, color: colorSlateDark, lineHeight: 11 }
  );
  page2.drawText('Garantia: 1 ano ou 1.000 horas  ·  Versátil para caçambas, garfos porta-palete e fardos', {
    x: 52,
    y: mY - 100,
    size: 8,
    font: fontBold,
    color: colorEmerald,
  });

  // Machine 3: Pá Carregadeira COMMAQ 937H Cummins
  mY -= 125;
  page2.drawRectangle({ x: 40, y: mY - 110, width: 515, height: 110, color: colorSlateLight, borderColor: colorBorder, borderWidth: 1 });
  page2.drawText('3. PÁ CARREGADEIRA COMMAQ 937H (MOTOR CUMMINS 6BT 130 CV MECÂNICO)', {
    x: 52,
    y: mY - 20,
    size: 11,
    font: fontBold,
    color: colorNavy,
  });
  page2.drawText('Part Number: CMQ-937H-LDR  |  Motor Cummins 6 Cilindros  |  Bomba Injetora Mecânica Padrão Bosch', {
    x: 52,
    y: mY - 35,
    size: 8.5,
    font: fontBold,
    color: colorAmberDark,
  });
  page2.drawText(
    'Máxima confiabilidade mecânica e robustez com motor Cummins 6BT tradicional sem eletrônica complexa, garantindo manutenção\nsimples em canteiros de obra remotos. Concha reforçada de 1,83 m³, capacidade de 3.000 kg, comando servo-assistido leve e preciso,\nsistema de freio com pinças superdimensionadas e radiadores de alta capacidade térmica para calor intenso.',
    { x: 52, y: mY - 55, size: 8, font: fontRegular, color: colorSlateDark, lineHeight: 11 }
  );
  page2.drawText('Garantia: 1 ano ou 1.000 horas  ·  Alta durabilidade para trabalho contínuo severo', {
    x: 52,
    y: mY - 100,
    size: 8,
    font: fontBold,
    color: colorEmerald,
  });

  // Machine 4: Empilhadeiras Industriais Diesel e GLP FD30
  mY -= 125;
  page2.drawRectangle({ x: 40, y: mY - 130, width: 515, height: 130, color: colorSlateLight, borderColor: colorBorder, borderWidth: 1 });
  page2.drawText('4. EMPILHADEIRAS INDUSTRIAIS COMMAQ FD30 (DIESEL & GLP / 3 TONELADAS)', {
    x: 52,
    y: mY - 20,
    size: 11,
    font: fontBold,
    color: colorNavy,
  });
  page2.drawText('Modelos: FD30 Diesel 4,7m  |  FD30 GLP 4,7m  |  FD30 GLP 6,0m  |  FD30 Diesel 6,0m', {
    x: 52,
    y: mY - 35,
    size: 8.5,
    font: fontBold,
    color: colorAmberDark,
  });
  page2.drawText(
    'Projetadas para máxima agilidade em armazéns, centros de distribuição, frigoríficos e pátios industriais:\n• Capacidade de carga de 3.000 kg com centro de carga de 500 mm;\n• Torre Triplex de alta visibilidade com elevação de 4.700 mm ou 6.000 mm com elevação livre total;\n• Deslocador lateral dos garfos integrado (Side Shift) de série;\n• Transmissão hidráulica automática TCM e motorização Xinchai/Isuzu Diesel ou Nissan K25 GLP de alta economia.',
    { x: 52, y: mY - 55, size: 8, font: fontRegular, color: colorSlateDark, lineHeight: 12 }
  );
  page2.drawText('Garantia: 1 ano ou 1.000 horas  ·  Excelente raio de giro e conforto ergonômico para o operador', {
    x: 52,
    y: mY - 120,
    size: 8,
    font: fontBold,
    color: colorEmerald,
  });

  // Page 2 Footer
  page2.drawRectangle({ x: 0, y: 0, width: PAGE_WIDTH, height: 45, color: colorNavy });
  page2.drawText('COM CENTRO OESTE MÁQUINAS E MANUTENÇÕES LTDA · (65) 3626-1010', {
    x: 40,
    y: 22,
    size: 8,
    font: fontRegular,
    color: rgb(203 / 255, 213 / 255, 225 / 255),
  });
  page2.drawText('Página 2 de 4', { x: PAGE_WIDTH - 90, y: 22, size: 8, font: fontBold, color: colorAmber });

  // ==========================================
  // PAGE 3: CATÁLOGO DE PEÇAS & COMPONENTES TÉCNICOS
  // ==========================================
  const page3 = pdfDoc.addPage([PAGE_WIDTH, PAGE_HEIGHT]);

  // Page 3 Header
  page3.drawRectangle({ x: 0, y: PAGE_HEIGHT - 65, width: PAGE_WIDTH, height: 65, color: colorNavy });
  page3.drawRectangle({ x: 0, y: PAGE_HEIGHT - 68, width: PAGE_WIDTH, height: 3, color: colorAmber });
  page3.drawText('COMMAQ · PEÇAS DE REPOSIÇÃO INDUSTRIAL & AGRÍCOLA', {
    x: 40,
    y: PAGE_HEIGHT - 38,
    size: 14,
    font: fontBold,
    color: colorWhite,
  });
  page3.drawText('Catálogo de Peças Técnicas de Alto Desempenho (+560 Itens Cadastrados em Estoque)', {
    x: 40,
    y: PAGE_HEIGHT - 52,
    size: 8.5,
    font: fontRegular,
    color: rgb(203 / 255, 213 / 255, 225 / 255),
  });

  // Table Helper
  let tableY = PAGE_HEIGHT - 85;

  function renderTableCategory(title: string, items: Array<[string, string, string, string]>) {
    // Header bar
    page3.drawRectangle({ x: 40, y: tableY - 18, width: 515, height: 18, color: colorNavy });
    page3.drawText(title, { x: 48, y: tableY - 14, size: 9, font: fontBold, color: colorAmber });

    tableY -= 20;

    // Subheader
    page3.drawRectangle({ x: 40, y: tableY - 14, width: 515, height: 14, color: rgb(226 / 255, 232 / 255, 240 / 255) });
    page3.drawText('PART NUMBER', { x: 48, y: tableY - 11, size: 7.5, font: fontBold, color: colorSlateDark });
    page3.drawText('DESCRIÇÃO DA PEÇA / ESPECIFICAÇÃO', { x: 135, y: tableY - 11, size: 7.5, font: fontBold, color: colorSlateDark });
    page3.drawText('MARCA / APLICAÇÃO', { x: 380, y: tableY - 11, size: 7.5, font: fontBold, color: colorSlateDark });
    page3.drawText('STATUS', { x: 505, y: tableY - 11, size: 7.5, font: fontBold, color: colorSlateDark });

    tableY -= 15;

    // Rows
    for (let i = 0; i < items.length; i++) {
      const [pn, desc, app, status] = items[i];
      const rowColor = i % 2 === 0 ? colorWhite : colorSlateLight;
      page3.drawRectangle({ x: 40, y: tableY - 14, width: 515, height: 14, color: rowColor });

      page3.drawText(pn, { x: 48, y: tableY - 10, size: 7.5, font: fontBold, color: colorSlateDark });
      page3.drawText(desc, { x: 135, y: tableY - 10, size: 7.5, font: fontRegular, color: colorSlateDark });
      page3.drawText(app, { x: 380, y: tableY - 10, size: 7.5, font: fontRegular, color: colorSlateMuted });
      page3.drawText(status, { x: 505, y: tableY - 10, size: 7.5, font: fontBold, color: colorEmerald });

      tableY -= 14;
    }

    tableY -= 8;
  }

  // 1. Motor & Turbo
  renderTableCategory('DEPARTAMENTO: MOTOR & FILTRAGEM (112+ ITENS EM ESTOQUE)', [
    ['13038511', 'Turbocompressor Completo Motor Weichai / Deutz WP6G', 'SDLG / LiuGong / COMMAQ', 'Pronta Entrega'],
    ['3802263', 'Bico Injetor Mecânico Padrão Bosch Motor Cummins 6BT', 'Cummins / Case / COMMAQ', 'Pronta Entrega'],
    ['6732-01-3120', 'Jogo de Juntas de Cabeçote Metal-Elastomérico', 'Komatsu PC200 / 6D102', 'Pronta Entrega'],
    ['4944733', 'Bomba d\'Água de Refrigeração Rotor Ferro Nodular', 'Cummins QSB / FPT W130', 'Pronta Entrega'],
    ['P550388', 'Filtro Separador de Água e Combustível com Dreno', 'Donaldson / Universal', 'Pronta Entrega'],
  ]);

  // 2. Transmissão & Conversor
  renderTableCategory('DEPARTAMENTO: TRANSMISSÃO & CONVERSOR DE TORQUE (85+ ITENS)', [
    ['4644-308-433', 'Disco de Fricção Sinterizado Bronze Câmbio ZF 4WG200', 'ZF / Case 721 / Hyundai', 'Pronta Entrega'],
    ['4644-308-434', 'Disco Separador em Aço Temperado Transmissão ZF', 'ZF / LiuGong / SDLG', 'Pronta Entrega'],
    ['YJ315-02000', 'Conversor de Torque Hidráulico Duplo Estágio', 'Pás Carregadeiras 3t / 5t', 'Pronta Entrega'],
    ['0501-313-375', 'Válvula Solenoide Seletora de Marchas Frente/Ré 24V', 'ZF ErgoPower / Case', 'Pronta Entrega'],
    ['BS428-11002', 'Bomba da Transmissão de Engrenagens Alta Pressão', 'COMMAQ / SDLG 936', 'Pronta Entrega'],
  ]);

  // 3. Sistema Hidráulico & Freios
  renderTableCategory('DEPARTAMENTO: SISTEMA HIDRÁULICO & FREIOS (39+ ITENS)', [
    ['31N8-10020', 'Bomba Hidráulica Principal Dupla de Pistões / Engrenagens', 'Hyundai HL740/757 / Parker', 'Pronta Entrega'],
    ['4120001740', 'Jogo de Pastilhas de Freio Cerâmicas para Pinça de Carga', 'SDLG LG956L / LG958L', 'Pronta Entrega'],
    ['84217228', 'Cilindro Mestre de Freio com Reservatório Integrado', 'Case W20E / 621D', 'Pronta Entrega'],
    ['CMQ-HYD-CYL', 'Kit Completo de Reparo de Vedações do Cilindro de Basculamento', 'Polímero Parker / 90mm', 'Pronta Entrega'],
  ]);

  // 4. Rolamentos, Diferenciais & Material Rodante
  renderTableCategory('DEPARTAMENTO: ROLAMENTOS, DIFERENCIAL & MATERIAL RODANTE (120+ ITENS)', [
    ['32218-JR', 'Rolamento Cônico de Rolos para Ponta de Pinhão e Eixo', 'Timken / SKF / Eixos ZF', 'Pronta Entrega'],
    ['803164923', 'Lâmina Curvada de Aço Boro Tratado 7 Furos (Espessura 19mm)', 'XCMG GR180 / Cat 120K', 'Pronta Entrega'],
    ['5D9558-HD', 'Borda Cortante Reversível Central e Cantos da Caçamba', 'Case / SDLG / Caterpillar', 'Pronta Entrega'],
    ['SP-DIFF-01', 'Conjunto Coroa e Pinhão Dianteiro/Traseiro Relação 8x37', 'Meritor / Carraro / XCMG', 'Pronta Entrega'],
    ['12014383B', 'Retentor de Cubo de Roda com Vedação Dupla Guarda-Pó', 'Sabó / Corteco / ZF', 'Pronta Entrega'],
  ]);

  // Page 3 Footer
  page3.drawRectangle({ x: 0, y: 0, width: PAGE_WIDTH, height: 45, color: colorNavy });
  page3.drawText('COM CENTRO OESTE MÁQUINAS E MANUTENÇÕES LTDA · www.commaquinas.com.br', {
    x: 40,
    y: 22,
    size: 8,
    font: fontRegular,
    color: rgb(203 / 255, 213 / 255, 225 / 255),
  });
  page3.drawText('Página 3 de 4', { x: PAGE_WIDTH - 90, y: 22, size: 8, font: fontBold, color: colorAmber });

  // ==========================================
  // PAGE 4: PROCEDIMENTOS DE COTAÇÃO, GARANTIA & DADOS BANCÁRIOS
  // ==========================================
  const page4 = pdfDoc.addPage([PAGE_WIDTH, PAGE_HEIGHT]);

  // Page 4 Header
  page4.drawRectangle({ x: 0, y: PAGE_HEIGHT - 65, width: PAGE_WIDTH, height: 65, color: colorNavy });
  page4.drawRectangle({ x: 0, y: PAGE_HEIGHT - 68, width: PAGE_WIDTH, height: 3, color: colorAmber });
  page4.drawText('COMMAQ · GUIA DE COTAÇÃO, GARANTIA & PAGAMENTO', {
    x: 40,
    y: PAGE_HEIGHT - 38,
    size: 14,
    font: fontBold,
    color: colorWhite,
  });
  page4.drawText('Como solicitar cotações rápidas, aprovação cadastral e dados comerciais para faturamento', {
    x: 40,
    y: PAGE_HEIGHT - 52,
    size: 8.5,
    font: fontRegular,
    color: rgb(203 / 255, 213 / 255, 225 / 255),
  });

  // Step by Step Quotation
  let p4Y = PAGE_HEIGHT - 100;
  page4.drawText('COMO SOLICITAR SUA COTAÇÃO DE FORMA RÁPIDA E PRECISA', {
    x: 40,
    y: p4Y,
    size: 12,
    font: fontBold,
    color: colorNavy,
  });

  const steps = [
    {
      num: '1',
      title: 'FOTO DA PLAQUETA OU CHASSI',
      desc: 'Fotografe a plaqueta metálica de identificação do equipamento (ou informe marca, modelo e ano). Nossos analistas localizam o Part Number exato no catálogo do fabricante.',
    },
    {
      num: '2',
      title: 'ENVIO DIRETO PELO WHATSAPP',
      desc: 'Envie as fotos e a lista de peças diretamente para o WhatsApp Comercial (65) 3626-1010. Em poucos minutos você recebe disponibilidade, preço, foto e opções de frete.',
    },
    {
      num: '3',
      title: 'DESPACHO IMEDIATO NO MESMO DIA',
      desc: 'Aprovada a proposta até as 15h, despachamos no mesmo dia via frete aéreo (Gollog, Latam Cargo, Azul Cargo) ou transportadora rodoviária com código de rastreamento.',
    },
  ];

  p4Y -= 20;
  for (const s of steps) {
    page4.drawRectangle({ x: 40, y: p4Y - 55, width: 515, height: 55, color: colorSlateLight, borderColor: colorBorder, borderWidth: 1 });
    page4.drawRectangle({ x: 50, y: p4Y - 45, width: 32, height: 32, color: colorAmber });
    page4.drawText(s.num, { x: 62, y: p4Y - 33, size: 14, font: fontBold, color: colorNavy });

    page4.drawText(s.title, { x: 92, y: p4Y - 24, size: 10, font: fontBold, color: colorNavy });
    page4.drawText(s.desc, { x: 92, y: p4Y - 42, size: 8, font: fontRegular, color: colorSlateDark, lineHeight: 11 });

    p4Y -= 65;
  }

  // Payment methods box
  p4Y -= 10;
  page4.drawText('CONDIÇÕES COMERCIAIS & DADOS PARA PAGAMENTO', {
    x: 40,
    y: p4Y,
    size: 12,
    font: fontBold,
    color: colorNavy,
  });

  p4Y -= 20;
  page4.drawRectangle({ x: 40, y: p4Y - 145, width: 515, height: 145, color: colorSlateLight, borderColor: colorBorder, borderWidth: 1 });

  page4.drawText('FATURAMENTO PJ (BOLETO BANCÁRIO A PRAZO)', { x: 55, y: p4Y - 20, size: 9.5, font: fontBold, color: colorAmberDark });
  page4.drawText('Disponível para empresas, empreiteiras, mineradoras e produtores rurais cadastrados. Análise rápida em até 2 horas.', {
    x: 55,
    y: p4Y - 34,
    size: 8,
    font: fontRegular,
    color: colorSlateDark,
  });

  page4.drawText('CHAVE PIX OFICIAL (CONFIRMAÇÃO INSTANTÂNEA)', { x: 55, y: p4Y - 55, size: 9.5, font: fontBold, color: colorAmberDark });
  page4.drawText('Chave Pix CNPJ: 12.345.678/0001-90 · Titular: COM CENTRO OESTE MÁQUINAS E MANUTENÇÕES LTDA', {
    x: 55,
    y: p4Y - 69,
    size: 8,
    font: fontBold,
    color: colorNavy,
  });

  page4.drawText('CONTAS BANCÁRIAS JURÍDICAS', { x: 55, y: p4Y - 90, size: 9.5, font: fontBold, color: colorAmberDark });
  page4.drawText('• Banco do Brasil (001): Agência 3420-1 | Conta Corrente: 48.910-2 (COM Centro Oeste Máquinas LTDA)', {
    x: 55,
    y: p4Y - 104,
    size: 8,
    font: fontRegular,
    color: colorSlateDark,
  });
  page4.drawText('• Banco Bradesco (237): Agência 1184 | Conta Corrente: 23.450-8 (COM Centro Oeste Máquinas LTDA)', {
    x: 55,
    y: p4Y - 118,
    size: 8,
    font: fontRegular,
    color: colorSlateDark,
  });

  page4.drawText('100% DAS OPERAÇÕES COM NOTA FISCAL ELETRÔNICA (NFe) E GARANTIA FORMAL', {
    x: 55,
    y: p4Y - 138,
    size: 8,
    font: fontBold,
    color: colorEmerald,
  });

  // Corporate Contacts Card
  p4Y -= 170;
  page4.drawRectangle({ x: 40, y: p4Y - 95, width: 515, height: 95, color: colorNavy });

  page4.drawText('CANAL DIRETO COM O DEPARTAMENTO DE PEÇAS', { x: 55, y: p4Y - 22, size: 11, font: fontBold, color: colorAmber });
  page4.drawText('Telefone Fixo / WhatsApp: (65) 3626-1010', { x: 55, y: p4Y - 40, size: 10, font: fontBold, color: colorWhite });
  page4.drawText('E-mail Comercial: vendas@commaquinas.com.br', { x: 55, y: p4Y - 55, size: 9, font: fontRegular, color: rgb(226 / 255, 232 / 255, 240 / 255) });
  page4.drawText('Endereço: Rua S, N° 269, Qd 14, Lt 50 - Cuiabá - Mato Grosso - CEP: 78000-000', {
    x: 55,
    y: p4Y - 70,
    size: 8.5,
    font: fontRegular,
    color: rgb(203 / 255, 213 / 255, 225 / 255),
  });
  page4.drawText('Horário de Atendimento: Segunda a Sexta das 7:30h às 18:00h (Horário de MT)', {
    x: 55,
    y: p4Y - 84,
    size: 8,
    font: fontBold,
    color: colorAmber,
  });

  // Page 4 Footer
  page4.drawRectangle({ x: 0, y: 0, width: PAGE_WIDTH, height: 45, color: colorNavy });
  page4.drawText('COM CENTRO OESTE MÁQUINAS E MANUTENÇÕES LTDA · TODOS OS DIREITOS RESERVADOS', {
    x: 40,
    y: 22,
    size: 8,
    font: fontRegular,
    color: rgb(203 / 255, 213 / 255, 225 / 255),
  });
  page4.drawText('Página 4 de 4', { x: PAGE_WIDTH - 90, y: 22, size: 8, font: fontBold, color: colorAmber });

  // Save PDF
  const pdfBytes = await pdfDoc.save();
  const destPath = path.resolve(process.cwd(), 'public/downloads/catalogo-commaquinas-2026.pdf');
  fs.writeFileSync(destPath, pdfBytes);
  console.log(`Generated professional PDF catalog (${pdfBytes.length} bytes) at ${destPath}`);
}

generatePdfCatalog().catch((err) => {
  console.error('Error generating PDF catalog:', err);
  process.exit(1);
});
