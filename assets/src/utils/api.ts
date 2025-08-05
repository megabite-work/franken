import { showToast } from "@/apps/admin/components/ToastProvider";
import axios, { AxiosError } from "axios";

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
  (error: AxiosError) => {
    showToast({
      message:
        error.response?.statusText ??
        error?.message ??
        "Something went wrong, please try again later",
      variant: "error",
    });

    return Promise.reject(error);
  }
);

export default apiClient;
