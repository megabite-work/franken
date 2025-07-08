import axios from "axios";

const apiClient = axios.create({
  baseURL: "https://test.api.mulkiy.uz",
  headers: {
    "Content-Type": "application/json",
  },
});

apiClient.interceptors.request.use((config) => {
  return config;
});

export default apiClient;
