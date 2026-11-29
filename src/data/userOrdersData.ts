import { UserProfile, Order } from '../types';

export const DEFAULT_DEMO_USER: UserProfile = {
  id: 'usr-demo-01',
  name: 'Construtora & Agropecuária Rio Verde Ltda',
  tradeName: 'Grupo Agro & Terraplenagem MT',
  email: 'compras@agroterramt.com.br',
  document: '14.892.410/0001-35',
  documentType: 'PJ',
  contactPerson: 'Marcos Silveira (Gerente de Frotas)',
  phone: '(65) 99844-3210',
  stateRegistration: '13.489.201-9',
  address: {
    street: 'Rodovia BR-163, KM 742 - Setor Industrial',
    number: '4500',
    complement: 'Galpão 02 / Pátio de Máquinas',
    neighborhood: 'Distrito Industrial',
    city: 'Cuiabá',
    state: 'MT',
    zipCode: '78098-000',
    reference: 'Próximo ao Trevo do Lagarto e Posto São Matheus'
  },
  createdAt: '15/01/2025',
  fleet: [
    {
      id: 'flt-01',
      name: 'Pá Carregadeira Hyundai HL757-9',
      brand: 'Hyundai',
      model: 'HL757-9 Heavy Duty',
      serialNumber: 'HL7579-MT0482',
      year: '2021',
      notes: 'Operação em cascalheira e carregamento de calcário'
    },
    {
      id: 'flt-02',
      name: 'Motoniveladora XCMG GR1803',
      brand: 'XCMG',
      model: 'GR1803',
      serialNumber: 'GR180-89104',
      year: '2022',
      notes: 'Manutenção de estradas vicinais da fazenda'
    },
    {
      id: 'flt-03',
      name: 'Pá Carregadeira SDLG LG936L',
      brand: 'SDLG',
      model: 'LG936L',
      serialNumber: 'LG936-33918',
      year: '2020',
      notes: 'Almoxarifado central de obras'
    }
  ]
};

// No mock orders: only real orders created/quoted by the user are shown
export const DEFAULT_DEMO_ORDERS: Order[] = [];

const USER_SESSION_KEY = 'com_maquinas_logged_user';
const USERS_REGISTRY_KEY = 'com_maquinas_registered_users';
const ORDERS_STORAGE_KEY = 'com_maquinas_user_orders';

// Get currently logged-in user
export function getStoredUser(): UserProfile | null {
  try {
    const raw = localStorage.getItem(USER_SESSION_KEY);
    return raw ? JSON.parse(raw) : null;
  } catch {
    return null;
  }
}

// Store logged-in user
export function storeUserSession(user: UserProfile | null): void {
  try {
    if (user) {
      localStorage.setItem(USER_SESSION_KEY, JSON.stringify(user));
    } else {
      localStorage.removeItem(USER_SESSION_KEY);
    }
  } catch (e) {
    console.error('Error saving user session', e);
  }
}

// Get user orders from storage or default
export function getStoredOrders(userId?: string): Order[] {
  try {
    const key = userId ? `${ORDERS_STORAGE_KEY}_${userId}` : ORDERS_STORAGE_KEY;
    const raw = localStorage.getItem(key);
    if (raw) {
      return JSON.parse(raw);
    }
    // If demo user or empty, return default demo orders
    return DEFAULT_DEMO_ORDERS;
  } catch {
    return DEFAULT_DEMO_ORDERS;
  }
}

// Save order to user list
export function saveOrderToUser(order: Order, userId?: string): Order[] {
  try {
    const key = userId ? `${ORDERS_STORAGE_KEY}_${userId}` : ORDERS_STORAGE_KEY;
    const current = getStoredOrders(userId);
    const updated = [order, ...current];
    localStorage.setItem(key, JSON.stringify(updated));
    return updated;
  } catch (e) {
    console.error('Error saving order', e);
    return DEFAULT_DEMO_ORDERS;
  }
}
