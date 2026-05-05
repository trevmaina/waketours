document.addEventListener("DOMContentLoaded", () => {
  const btn = document.getElementById("sidebarCollapse");
  const sidebar = document.getElementById("sidebar");
  const body = document.body;

  btn.addEventListener("click", () => {
    const isOpen = sidebar.classList.toggle("active");
    body.classList.toggle("sidebar-open");

    // Change Icon ☰ to ✕
    btn.innerHTML = isOpen ? "✕" : "☰";
  });

  // Close sidebar if user clicks on the blurred content
  document.addEventListener("click", (e) => {
    if (
      body.classList.contains("sidebar-open") &&
      !sidebar.contains(e.target) &&
      !btn.contains(e.target)
    ) {
      sidebar.classList.remove("active");
      body.classList.remove("sidebar-open");
      btn.innerHTML = "☰";
    }
  });
});
