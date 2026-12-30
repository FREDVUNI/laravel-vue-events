import { computed } from "vue";
import { useAuthStore } from "../../stores/authStore";

export const url = `${import.meta.env.VITE_API_URL}`;

export const setHeaders = () => {
  const authStore = useAuthStore();
  const token = authStore.token || localStorage.getItem("token");

  // console.log("Sending Token:", token);

  // No Content-Type here: axios sets the right one per request body
  // (application/json for a plain object, multipart/form-data with the
  // correct boundary for a FormData payload like event/image uploads).
  return {
    headers: {
      Authorization: `Bearer ${token}`,
      Accept: "application/json",
    },
  };
};
