import {
  BarChart3, BellRing, Building2, Calculator, CheckCircle2, Cloud, CloudOff, CreditCard, Database, FileText, Handshake, Headphones, HeartHandshake, HelpCircle,
  LayoutGrid, Lock, LockKeyhole, MessageCircle, Monitor, Package, PiggyBank, Receipt, RefreshCw, Rocket, Shield, ShieldCheck, ShoppingCart, Smartphone,
  Sparkles, Store, Truck, Users, Wallet, WifiOff, Zap,
} from 'lucide-react';

/** Icons an admin can pick for content items (stored by name). */
export const ICONS = {
  WifiOff, CloudOff, Cloud, Database, Store, Sparkles, Zap, LayoutGrid, Shield, ShieldCheck, Handshake, Building2, Lock, LockKeyhole, HelpCircle,
  Receipt, BellRing, Package, CreditCard, Users, BarChart3, Smartphone, Monitor, RefreshCw, Rocket, Wallet, PiggyBank, Calculator,
  ShoppingCart, Truck, FileText, MessageCircle, Headphones, HeartHandshake, CheckCircle2,
};

export function Icon({ name, image, size = 20, ...rest }) {
  if (image) {
    return <img src={image} alt="" width={size} height={size} style={{ width: size, height: size, objectFit: 'contain' }} {...rest} />;
  }
  const C = ICONS[name] || Sparkles;
  return <C size={size} {...rest} />;
}
