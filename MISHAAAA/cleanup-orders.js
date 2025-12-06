class CustomerCleanupManager {
  constructor() {
    this.cleanupBtn = document.getElementById("cleanup-old-orders-btn")
    this.setupEventListener()
  }

  setupEventListener() {
    if (this.cleanupBtn) {
      this.cleanupBtn.addEventListener("click", () => this.initializeCleanup())
    }
  }

  async initializeCleanup() {
    console.log("[v0] Customer cleanup initiated")

    this.cleanupBtn.disabled = true
    const originalText = this.cleanupBtn.innerHTML
    this.cleanupBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Loading...'

    try {
      // Create modal
      const modalHTML = `
                <div class="modal fade" id="customerCleanupModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header bg-warning">
                                <h5 class="modal-title">
                                    <i class="bi bi-trash me-2"></i>Delete Old Orders
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body" id="customerCleanupContent">
                                <div class="text-center">
                                    <div class="spinner-border" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                    <p class="mt-3">Checking your old orders...</p>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="button" class="btn btn-danger" id="customerConfirmCleanup" style="display: none;">
                                    <i class="bi bi-trash me-2"></i>Delete Orders
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `

      document.body.insertAdjacentHTML("beforeend", modalHTML)

      const modal = new window.bootstrap.Modal(document.getElementById("customerCleanupModal"))
      modal.show()

      // Fetch cleanup stats
      const response = await fetch("delete_old_orders.php", {
        method: "POST",
        headers: {
          "Content-Type": "application/x-www-form-urlencoded",
        },
        body: "action=check",
      })

      const data = await response.json()
      console.log("[v0] Cleanup check:", data)

      const contentDiv = document.getElementById("customerCleanupContent")
      const confirmBtn = document.getElementById("customerConfirmCleanup")

      if (data.success) {
        if (data.deleted === 0) {
          contentDiv.innerHTML = `
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            No old orders found to delete.
                        </div>
                    `
          confirmBtn.style.display = "none"
        } else {
          contentDiv.innerHTML = `
                        <div class="alert alert-warning">
                            <h6 class="mb-3"><i class="bi bi-exclamation-triangle me-2"></i>Orders to Delete</h6>
                            <p class="mb-2"><strong>${data.deleted}</strong> old order(s) found</p>
                            <p class="mb-2">
                                <small class="text-muted">
                                    Oldest: <strong>${data.oldest_date}</strong>
                                </small>
                            </p>
                            <p class="mb-0">
                                <small class="text-muted">
                                    Total: <strong>₱${Number.parseFloat(data.total_amount).toLocaleString("en-PH", { minimumFractionDigits: 2 })}</strong>
                                </small>
                            </p>
                        </div>
                    `
          confirmBtn.style.display = "block"

          confirmBtn.addEventListener("click", async () => {
            await this.performCleanup(modal, confirmBtn, contentDiv)
          })
        }
      } else {
        contentDiv.innerHTML = `
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-circle me-2"></i>
                        Error: ${data.message}
                    </div>
                `
      }

      this.cleanupBtn.disabled = false
      this.cleanupBtn.innerHTML = originalText
    } catch (error) {
      console.error("[v0] Error:", error)
      this.cleanupBtn.disabled = false
      this.cleanupBtn.innerHTML = originalText
    }
  }

  async performCleanup(modal, confirmBtn, contentDiv) {
    console.log("[v0] Executing cleanup")

    confirmBtn.disabled = true
    contentDiv.innerHTML = `
            <div class="text-center">
                <div class="spinner-border" role="status">
                    <span class="visually-hidden">Deleting...</span>
                </div>
                <p class="mt-3">Deleting old orders...</p>
            </div>
        `

    try {
      const response = await fetch("delete_old_orders.php", {
        method: "POST",
        headers: {
          "Content-Type": "application/x-www-form-urlencoded",
        },
        body: "action=cleanup",
      })

      const data = await response.json()

      if (data.success) {
        contentDiv.innerHTML = `
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle me-2"></i>
                        Successfully deleted ${data.deleted} old order(s)!
                    </div>
                `

        setTimeout(() => {
          modal.hide()
          location.reload()
        }, 2000)
      } else {
        contentDiv.innerHTML = `
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-circle me-2"></i>
                        Failed: ${data.message}
                    </div>
                `
        confirmBtn.disabled = false
      }
    } catch (error) {
      console.error("[v0] Error:", error)
      contentDiv.innerHTML = `
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    Error: ${error.message}
                </div>
            `
      confirmBtn.disabled = false
    }
  }
}

document.addEventListener("DOMContentLoaded", () => {
  console.log("[v0] Initializing CustomerCleanupManager")
  new CustomerCleanupManager()
})
