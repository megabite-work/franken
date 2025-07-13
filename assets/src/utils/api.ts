import axios from "axios";
import { toast } from "sonner";

const csrfToken =
  document.querySelector('meta[name="csrf-token"]')?.getAttribute("content") ||
  "";

const apiClient = axios.create({
  headers: {
    "Content-Type": "application/json",
    "X-CSRF-TOKEN": csrfToken,
  },
});

apiClient.interceptors.request.use((config) => {
  return config;
});

apiClient.interceptors.response.use(
  (response) => {
    return response;
  },
  (error) => {
    toast.error(error.response.data.message ?? "Xatolik yuz berdi");

    return Promise.reject(error);
  }
);

export default apiClient;
