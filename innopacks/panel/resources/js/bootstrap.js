import axios from 'axios';
window.axios = axios;

// import $ from 'jquery';
// window.$ = window.jquery = $;


window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

let token = document.head.querySelector('meta[name="csrf-token"]');

if (token) {
  window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
}

axios.interceptors.request.use(
  config => {
    // Show a loading layer before sending the request
    layer.load(2, { shade: [0.3, '#fff'] });
    return config;
  },
  error => {
    // Do something with the request error
    layer.closeAll('loading'); // Ensure the loading layer is closed if the request fails.
    return Promise.reject(error);
  }
);
axios.interceptors.response.use(
  response => {
    // Close the loading layer if the response is successful
    layer.closeAll('loading');
    return response.data;
  },
  error => {
    // Close the loading layer if the response fails
    layer.closeAll('loading');
    return Promise.reject(error);
  }
);
