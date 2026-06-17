export default function pageUrl() {
  const el = document.getElementById('page_url');
  if (el) el.value = window.location.href;
}
