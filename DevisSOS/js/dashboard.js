// Mobile menu toggle
document.addEventListener("DOMContentLoaded", () => {
  const menuButton = document.getElementById("menuButton")
  const sidebar = document.querySelector(".sidebar")

  if (menuButton) {
    menuButton.addEventListener("click", () => {
      sidebar.classList.toggle("active")
    })
  }

  // Close sidebar when clicking outside on mobile
  document.addEventListener("click", (event) => {
    if (window.innerWidth <= 768) {
      if (!sidebar.contains(event.target) && !menuButton.contains(event.target)) {
        sidebar.classList.remove("active")
      }
    }
  })

  // Close sidebar on window resize
  window.addEventListener("resize", () => {
    if (window.innerWidth > 768) {
      sidebar.classList.remove("active")
    }
  })
})
