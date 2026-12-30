// Hands an already-authenticated admin/organizer session off to the admin
// app, which runs on a different origin and can't read this app's localStorage.
export function goToAdminDashboard(token, role) {
  const adminUrl = import.meta.env.VITE_ADMIN_URL;
  window.location.href = `${adminUrl}/?token=${encodeURIComponent(token)}&role=${encodeURIComponent(role)}`;
}
