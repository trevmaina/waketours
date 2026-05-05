document.addEventListener("DOMContentLoaded", () => {
  const btn = document.getElementById("sidebarCollapse");
  const sidebar = document.getElementById("sidebar");
  const body = document.body;

  if (btn) {
    btn.addEventListener("click", (e) => {
      e.stopPropagation();
      const isOpen = sidebar.classList.toggle("active");
      body.classList.toggle("sidebar-open");
      btn.innerHTML = isOpen ? "✕" : "☰";
    });
  }

  document.addEventListener("click", (e) => {
    if (
      sidebar &&
      sidebar.classList.contains("active") &&
      !sidebar.contains(e.target)
    ) {
      sidebar.classList.remove("active");
      body.classList.remove("sidebar-open");
      if (btn) btn.innerHTML = "☰";
    }
  });
});
