import axios from 'axios';

const TOKEN_STORAGE_KEY = 'tripplanner_token';

export const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL || 'http://localhost:8000/api',
  headers: {
    Accept: 'application/json',
  },
});

export function getStoredToken() {
  return localStorage.getItem(TOKEN_STORAGE_KEY);
}

export function setStoredToken(token) {
  if (token) {
    localStorage.setItem(TOKEN_STORAGE_KEY, token);
  } else {
    localStorage.removeItem(TOKEN_STORAGE_KEY);
  }
}

api.interceptors.request.use((config) => {
  const token = getStoredToken();
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
});

// Listeners notified when the API responds 401 so the app can clear
// auth state and redirect to /login, even for requests fired outside
// of a React event handler (e.g. background refreshes).
let unauthorizedHandler = null;

export function onUnauthorized(handler) {
  unauthorizedHandler = handler;
}

api.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401 && unauthorizedHandler) {
      unauthorizedHandler();
    }
    return Promise.reject(error);
  }
);

/**
 * Extracts a human-readable error message and field-level validation
 * errors from a failed API call, falling back to a generic message
 * when the response doesn't match the documented error envelope
 * (e.g. a network failure or unexpected server error).
 */
export function parseApiError(error) {
  const data = error?.response?.data;

  return {
    message: data?.message || 'Something went wrong. Please try again.',
    errors: data?.errors || {},
    status: error?.response?.status ?? null,
  };
}
