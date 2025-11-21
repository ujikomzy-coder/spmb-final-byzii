import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Import Leaflet for map functionality
import L from 'leaflet';
window.L = L;

// Import Chart.js for charts
// Note: We'll use CDN for Chart.js in the template instead of importing here