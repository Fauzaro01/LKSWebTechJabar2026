import { createContext, useCallback, useContext, useEffect, useMemo, useState } from 'react';
import { authApi } from '../lib/endpoints';
import { getStoredToken, setStoredToken, onUnauthorized } from '../lib/api';

const USER_STORAGE_KEY = 'tripplanner_user';

const AuthContext = createContext(null);

function readStoredUser() {
  try {
    const raw = localStorage.getItem(USER_STORAGE_KEY);
    return raw ? JSON.parse(raw) : null;
  } catch {
    return null;
  }
}

export function AuthProvider({ children }) {
  const [user, setUser] = useState(readStoredUser);
  const [token, setToken] = useState(getStoredToken);
  const [initializing, setInitializing] = useState(false);

  const persistSession = useCallback((nextUser, nextToken) => {
    setUser(nextUser);
    setToken(nextToken);
    setStoredToken(nextToken);

    if (nextUser) {
      localStorage.setItem(USER_STORAGE_KEY, JSON.stringify(nextUser));
    } else {
      localStorage.removeItem(USER_STORAGE_KEY);
    }
  }, []);

  const clearSession = useCallback(() => {
    persistSession(null, null);
  }, [persistSession]);

  // If any API call ever comes back 401 (revoked/expired token), drop
  // the local session so the app falls back to the login screen.
  useEffect(() => {
    onUnauthorized(() => clearSession());
  }, [clearSession]);

  const register = useCallback(
    async ({ name, email, password }) => {
      const { data } = await authApi.register({ name, email, password });
      const { token: issuedToken, ...userData } = data.data;
      persistSession(userData, issuedToken);
      return userData;
    },
    [persistSession]
  );

  const login = useCallback(
    async ({ email, password }) => {
      const { data } = await authApi.login({ email, password });
      const { token: issuedToken, ...userData } = data.data;
      persistSession(userData, issuedToken);
      return userData;
    },
    [persistSession]
  );

  const logout = useCallback(async () => {
    try {
      await authApi.logout();
    } finally {
      clearSession();
    }
  }, [clearSession]);

  const value = useMemo(
    () => ({
      user,
      token,
      isAuthenticated: Boolean(token),
      initializing,
      register,
      login,
      logout,
    }),
    [user, token, initializing, register, login, logout]
  );

  // initializing is kept for symmetry with apps that verify the
  // session against the server on load; this API has no /me
  // endpoint, so there's nothing to await before rendering.
  useEffect(() => {
    setInitializing(false);
  }, []);

  return <AuthContext.Provider value={value}>{children}</AuthContext.Provider>;
}

export function useAuth() {
  const ctx = useContext(AuthContext);
  if (!ctx) {
    throw new Error('useAuth must be used within an AuthProvider');
  }
  return ctx;
}
