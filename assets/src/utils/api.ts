import { showToast } from "@/apps/admin/components/ToastProvider";
import axios from "axios";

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
    if (error.response.data.message) {
      showToast({
        message: error.response.data.message,
        variant: "error",
      });
    }

    return Promise.reject(error);
  }
);

export default apiClient;
