import { api } from './api';

export const authApi = {
  register: (payload) => api.post('/register', payload),
  login: (payload) => api.post('/login', payload),
  logout: () => api.post('/logout'),
};

export const itineraryApi = {
  list: () => api.get('/itineraries'),
  create: (payload) => api.post('/itineraries', payload),
  get: (slug) => api.get(`/itineraries/${slug}`),
  update: (slug, payload) => api.put(`/itineraries/${slug}`, payload),
  remove: (slug) => api.delete(`/itineraries/${slug}`),
};

export const templateApi = {
  list: () => api.get('/templates'),
  get: (slug) => api.get(`/templates/${slug}`),
};

export const blockApi = {
  add: (itinerarySlug, payload) => api.post(`/itineraries/${itinerarySlug}/blocks`, payload),
  updateFields: (itinerarySlug, blockId, payload) =>
    api.put(`/itineraries/${itinerarySlug}/blocks/${blockId}/fields`, payload),
  reorder: (itinerarySlug, blockIds) =>
    api.put(`/itineraries/${itinerarySlug}/blocks/reorder`, { blocks: blockIds }),
  remove: (itinerarySlug, blockId) =>
    api.delete(`/itineraries/${itinerarySlug}/blocks/${blockId}`),
};
