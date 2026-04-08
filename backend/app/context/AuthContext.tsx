import { createContext, useContext, useState, ReactNode } from "react";

export interface AuthUser {
  name: string;
  phone: string;
  email: string;
  coins: number;
  avatar?: string;
  memberSince?: string;
  verified?: boolean;
}

interface AuthContextType {
  user: AuthUser | null;
  isLoggedIn: boolean;
  pendingPhone: string;
  setPendingPhone: (phone: string) => void;
  login: (user: AuthUser) => void;
  logout: () => void;
  updateCoins: (coins: number) => void;
  updateUser: (updates: Partial<AuthUser>) => void;
}

const AuthContext = createContext<AuthContextType>({
  user: null,
  isLoggedIn: false,
  pendingPhone: "",
  setPendingPhone: () => {},
  login: () => {},
  logout: () => {},
  updateCoins: () => {},
  updateUser: () => {},
});

export function AuthProvider({ children }: { children: ReactNode }) {
  const [user, setUser] = useState<AuthUser | null>(null);
  const [pendingPhone, setPendingPhone] = useState("");

  const login = (userData: AuthUser) => setUser(userData);
  const logout = () => setUser(null);
  const updateCoins = (coins: number) =>
    setUser((prev) => (prev ? { ...prev, coins } : prev));
  const updateUser = (updates: Partial<AuthUser>) =>
    setUser((prev) => (prev ? { ...prev, ...updates } : prev));

  return (
    <AuthContext.Provider
      value={{
        user,
        isLoggedIn: !!user,
        pendingPhone,
        setPendingPhone,
        login,
        logout,
        updateCoins,
        updateUser,
      }}
    >
      {children}
    </AuthContext.Provider>
  );
}

export function useAuth() {
  return useContext(AuthContext);
}
