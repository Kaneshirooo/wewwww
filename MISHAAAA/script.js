// Check if product details page
if (document.querySelector(".product-detail-image")) {
  // Product image zoom effect on hover
  const productImage = document.querySelector(".product-detail-image")

  productImage.addEventListener("mouseover", function () {
    this.style.transform = "scale(1.05)"
    this.style.transition = "transform 0.3s ease"
  })

  productImage.addEventListener("mouseout", function () {
    this.style.transform = "scale(1)"
  })
}

class OrderCleanupManager {
  constructor() {
    this.endpoint = "api_cleanup.php"
    this.init()
  }

  init() {
    // Setup cleanup button if it exists
    const cleanupBtn = document.getElementById("cleanup-old-orders-btn")
    if (cleanupBtn) {
      cleanupBtn.addEventListener("click", (e) => {
        e.preventDefault()
        this.showCleanupStats()
      })
    }
  }

  async getCleanupStats() {
    try {
      const formData = new FormData()
      formData.append("action", "get_cleanup_stats")

      const response = await fetch(this.endpoint, {
        method: "POST",
        body: formData,
      })

      if (!response.ok) throw new Error("Network response was not ok")

      const data = await response.json()
      return data
    } catch (error) {
      console.error("Error fetching cleanup stats:", error)
      return { success: false, error: error.message }
    }
  }

  async performCleanup() {
    try {
      const formData = new FormData()
      formData.append("action", "cleanup_orders")

      const response = await fetch(this.endpoint, {
        method: "POST",
        body: formData,
      })

      if (!response.ok) throw new Error("Network response was not ok")

      const data = await response.json()
      return data
    } catch (error) {
      console.error("Error performing cleanup:", error)
      return { success: false, error: error.message }
    }
  }

  async showCleanupStats() {
    console.log("[v0] Fetching cleanup statistics...")
    const stats = await this.getCleanupStats()

    if (stats.success) {
      const message = `
        Old Orders Found: ${stats.old_orders}\n
        - Completed: ${stats.completed}\n
        - Cancelled: ${stats.cancelled}\n
        Oldest Order: ${stats.oldest_date || "None"}\n\n
        Proceed with cleanup?
      `

      if (confirm(message)) {
        await this.performCleanupWithFeedback()
      }
    }
  }

  async performCleanupWithFeedback() {
    const btn = document.getElementById("cleanup-old-orders-btn")
    if (btn) {
      btn.disabled = true
      btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Cleaning...'
    }

    const result = await this.performCleanup()

    if (result.success) {
      alert(`Cleanup completed!\nOrders deleted: ${result.orders_deleted}\nItems deleted: ${result.items_deleted}`)
      if (btn) {
        btn.innerHTML = '<i class="bi bi-trash me-2"></i> Cleanup Done'
        setTimeout(() => {
          btn.disabled = false
          btn.innerHTML = '<i class="bi bi-trash me-2"></i> Cleanup Old Orders'
        }, 2000)
      }
    } else {
      alert("Cleanup failed: " + result.error)
      if (btn) {
        btn.disabled = false
        btn.innerHTML = '<i class="bi bi-trash me-2"></i> Cleanup Old Orders'
      }
    }
  }
}

// Initialize cleanup manager when DOM is ready
document.addEventListener("DOMContentLoaded", () => {
  if (document.body.classList.contains("admin-page")) {
    window.cleanupManager = new OrderCleanupManager()
  }
})

// Add to cart animation
document.addEventListener("DOMContentLoaded", () => {
  const addToCartButtons = document.querySelectorAll('form[action="add_to_cart.php"] button')

  addToCartButtons.forEach((button) => {
    button.addEventListener("click", function (e) {
      this.classList.add("btn-success")
      this.innerHTML = '<i class="bi bi-check"></i> Added'

      setTimeout(() => {
        this.classList.remove("btn-success")
        this.innerHTML = '<i class="bi bi-cart-plus"></i> Add to Cart'
      }, 1000)
    })
  })
})

// Search form validation
const searchForms = document.querySelectorAll('form[action*="products.php"], form[action*="manage_products.php"]')

searchForms.forEach((form) => {
  form.addEventListener("submit", function (e) {
    const searchInput = this.querySelector('input[name="search"]')
    if (searchInput && searchInput.value.trim() === "") {
      e.preventDefault()
      searchInput.focus()
    }
  })
})

// Mobile menu toggle
document.addEventListener("DOMContentLoaded", () => {
  const navbarToggler = document.querySelector(".navbar-toggler")
  const navbarCollapse = document.querySelector(".navbar-collapse")

  if (navbarToggler && navbarCollapse) {
    navbarToggler.addEventListener("click", () => {
      navbarCollapse.classList.toggle("show")
    })

    document.addEventListener("click", (e) => {
      if (
        !navbarToggler.contains(e.target) &&
        !navbarCollapse.contains(e.target) &&
        navbarCollapse.classList.contains("show")
      ) {
        navbarCollapse.classList.remove("show")
      }
    })
  }
})
