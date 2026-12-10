import {
  BarChart3, BellRing, Building2, Calculator, CloudOff, CreditCard, Database, FileText, Handshake, HeartHandshake, HelpCircle,
  LayoutGrid, LockKeyhole, MessageCircle, Monitor, Package, PiggyBank, Receipt, Rocket, ShieldCheck, ShoppingCart, Smartphone,
  Sparkles, Store, Truck, Users, Wallet, WifiOff, Zap,
} from 'lucide-react';

/** Icons an admin can pick for content items (stored by name). */
export const ICONS = {
  WifiOff, CloudOff, Database, Store, Sparkles, Zap, LayoutGrid, ShieldCheck, Handshake, Building2, LockKeyhole, HelpCircle,
  Receipt, BellRing, Package, CreditCard, Users, BarChart3, Smartphone, Monitor, Rocket, Wallet, PiggyBank, Calculator,
  ShoppingCart, Truck, FileText, MessageCircle, HeartHandshake,
};

export function Icon({ name, size = 20, ...rest }) {
  const C = ICONS[name] || Sparkles;
  return <C size={size} {...rest} />;
}
