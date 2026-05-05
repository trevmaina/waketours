document.addEventListener("DOMContentLoaded", () => {
  const menuToggle = document.getElementById("menuToggle");
  const mobileOverlay = document.getElementById("mobileOverlay");
  const body = document.body;

  // Toggle Mobile Menu
  menuToggle.addEventListener("click", () => {
    const isOpen = mobileOverlay.classList.toggle("active");
    menuToggle.classList.toggle("open");

    // Prevent background scrolling when menu is open
    body.style.overflow = isOpen ? "hidden" : "auto";
  });

  // Close menu when clicking an overlay link
  const links = document.querySelectorAll(".overlay-content a");
  links.forEach((link) => {
    link.addEventListener("click", () => {
      mobileOverlay.classList.remove("active");
      menuToggle.classList.remove("open");
      body.style.overflow = "auto";
    });
  });

  // Close menu if user clicks outside the content area
  mobileOverlay.addEventListener("click", (e) => {
    if (e.target === mobileOverlay) {
      mobileOverlay.classList.remove("active");
      menuToggle.classList.remove("open");
      body.style.overflow = "auto";
    }
  });

  // Scroll Effect for Nav
  window.addEventListener("scroll", () => {
    const nav = document.querySelector(".main-nav");
    if (window.scrollY > 50) {
      nav.classList.add("scrolled");
    } else {
      nav.classList.remove("scrolled");
    }
  });
});

function toggleChat() {
  const window = document.getElementById("chat-window");
  window.style.display = window.style.display === "flex" ? "none" : "flex";
}

function handlePrompt(question) {
  const chatBox = document.getElementById("chat-box");

  // 1. Add User Message
  chatBox.innerHTML += `<div class="msg user">${question}</div>`;

  // 2. Logic for Responses
  let response = "";
  if (question.includes("budget")) {
    response =
      "Our Smart Budget Planner lets you set a trip limit and tracks your expenses in real-time as you book!";
  } else if (question.includes("verified")) {
    response =
      "Yes! Every hotel and service in our curated list is manually verified by the Wake Tours team.";
  } else if (question.includes("book")) {
    response =
      "It's easy! Sign in to your account, browse our catalog, and click 'Secure Spot' to book instantly.";
  } else if (question.includes("M-Pesa")) {
    response =
      "We fully support M-Pesa via Paystack. You can also pay using your credit or debit card securely.";
  }

  // 3. Add Bot Response after a small delay
  setTimeout(() => {
    chatBox.innerHTML += `<div class="msg bot">${response}</div>`;
    chatBox.scrollTop = chatBox.scrollHeight; // Auto scroll to bottom
  }, 600);
}
