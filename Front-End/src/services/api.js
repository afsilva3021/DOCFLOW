// src/services/api.js
const API_BASE_URL = 'http://localhost:8000/api';

let authToken = localStorage.getItem('authToken');

export const setAuthToken = (token) => {
  authToken = token;
  localStorage.setItem('authToken', token);
};

export const getAuthToken = () => {
  return authToken;
};

export const removeAuthToken = () => {
  authToken = null;
  localStorage.removeItem('authToken');
};

const apiRequest = async (endpoint, options = {}) => {
  const headers = {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
    ...options.headers,
  };

  if (authToken) {
    headers['Authorization'] = `Bearer ${authToken}`;
  }

  const response = await fetch(`${API_BASE_URL}${endpoint}`, {
    ...options,
    headers,
    credentials: 'include', // Importante para Sanctum
  });

  if (response.status === 401) {
    removeAuthToken();
    window.location.href = '/login';
    throw new Error('Unauthorized');
  }

  if (!response.ok) {
    const errorData = await response.json().catch(() => ({}));
    throw new Error(errorData.message || 'API request failed');
  }

  return response.json();
};

// Auth endpoints
export const authAPI  = {
  login: (credentials) => apiRequest('/login', {
    method: 'POST',
    body: JSON.stringify(credentials),
  }),

  register: (userData) => apiRequest('/register', {
    method: 'POST',
    body: JSON.stringify(userData),
  }),

  logout: () => apiRequest('/logout', {
    method: 'POST',
  }),

  getUser: () => apiRequest('/user'),
};

// Documents endpoints
export const documentsAPI = {
  getDocuments: () => apiRequest('/documents'),
  createDocument: (documentData) => apiRequest('/documents', {
    method: 'POST',
    body: JSON.stringify(documentData),
  }),
  updateDocument: (id, updates) => apiRequest(`/documents/${id}`, {
    method: 'PUT',
    body: JSON.stringify(updates),
  }),
};

// Templates endpoints
export const templatesAPI = {
  getTemplates: () => apiRequest('/templates'),
};