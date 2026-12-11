/**
 * API Service for connecting Frontend to Laravel Backend (`back-vide`)
 *
 * Base API URL defaults to http://127.0.0.1:8000/api
 */

const API_BASE_URL = 'http://127.0.0.1:8000/api';

async function request(endpoint, method = 'GET', data = null) {
  const options = {
    method,
    headers: {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
    },
  };

  if (data) {
    options.body = JSON.stringify(data);
  }

  try {
    const response = await fetch(`${API_BASE_URL}${endpoint}`, options);
    const result = await response.json();

    if (!response.ok) {
      throw new Error(result.message || `HTTP error! status: ${response.status}`);
    }

    return result;
  } catch (error) {
    console.error(`API Error [${method} ${endpoint}]:`, error);
    throw error;
  }
}

export const ApiService = {
  // --- Cars (Voitures) ---
  getCars: () => request('/cars', 'GET'),
  addCar: (carData) => request('/cars', 'POST', carData),
  updateCar: (carData) => request('/cars', 'PUT', carData),
  deleteCar: (id) => request('/cars', 'DELETE', { id }),

  // --- Documents ---
  getDocuments: () => request('/documents', 'GET'),
  addDocument: (docData) => request('/documents', 'POST', docData),
  updateDocument: (docData) => request('/documents', 'PUT', docData),
  deleteDocument: (id) => request('/documents', 'DELETE', { id }),

  // --- Reservations ---
  getReservations: () => request('/reservations', 'GET'),
  addReservation: (resData) => request('/reservations', 'POST', resData),
  deleteReservation: (id) => request('/reservations', 'DELETE', { id }),

  // --- Sous-Locations ---
  getSousLocations: () => request('/sous-locations', 'GET'),
  addSousLocation: (locData) => request('/sous-locations', 'POST', locData),
  updateSousLocation: (locData) => request('/sous-locations', 'PUT', locData),
  deleteSousLocation: (id) => request('/sous-locations', 'DELETE', { id }),
};

export default ApiService;
