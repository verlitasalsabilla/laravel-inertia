import axios from 'axios';

// Menyediakan Axios global dengan header yang dikenali sebagai permintaan AJAX.
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
