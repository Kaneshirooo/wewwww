import bootstrap from "bootstrap"

class AdminCleanupManager {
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
    console.log("[v0] Admin cleanup initiated")

    // Disable button during operation
    this.cleanupBtn.disabled = true
    const originalText = this.cleanupBtn.innerHTML
    this.cleanupBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Loading...'

    try {
      // Create modal
      const modalHTML = `
                <div class="modal fade" id="adminCleanupModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header bg-warning">
                                <h5 class="modal-title">
                                    <i class="bi bi-trash me-2"></i>Cleanup Old Orders
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body" id="adminCleanupContent">
                                <div class="text-center">
                                    <div class="spinner-border" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                    <p class="mt-3">Calculating orders to delete...</p>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="button" class="btn btn-danger" id="adminConfirmCleanup" style="display: none;">
                                    <i class="bi bi-trash me-2"></i>Confirm & Delete
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `

      document.body.insertAdjacentHTML("beforeend", modalHTML)

      const modal = new bootstrap.Modal(document.getElementById("adminCleanupModal"))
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
      console.log("[v0] Cleanup check result:", data)

      const contentDiv = document.getElementById("adminCleanupContent")
      const confirmBtn = document.getElementById("adminConfirmCleanup")

      if (data.success) {
        if (data.deleted === 0) {
          contentDiv.innerHTML = `
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>No Old Orders Found</strong>
                            <p class="mb-0 mt-2">All orders are within the 30-day retention period.</p>
                        </div>
                    `
          confirmBtn.style.display = "none"
        } else {
          contentDiv.innerHTML = `
                        <div class="alert alert-warning">
                            <h6 class="mb-3"><i class="bi bi-exclamation-triangle me-2"></i>Orders Ready for Deletion</h6>
                            <p class="mb-2"><strong>${data.deleted}</strong> old orders found</p>
                            <p class="mb-2">
                                <small class="text-muted">
                                    Oldest order date: <strong>${data.oldest_date}</strong>
                                </small>
                            </p>
                            <p class="mb-0">
                                <small class="text-muted">
                                    Total amount: <strong>₱${Number.parseFloat(data.total_amount).toLocaleString("en-PH", { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</strong>
                                </small>
                            </p>
                        </div>
                        <div class="alert alert-danger mt-3">
                            <i class="bi bi-exclamation-circle me-2"></i>
                            <strong>Warning:</strong> This action will permanently delete these orders and cannot be undone.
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

      // Re-enable button
      this.cleanupBtn.disabled = false
      this.cleanupBtn.innerHTML = originalText
    } catch (error) {
      console.error("[v0] Cleanup error:", error)
      this.cleanupBtn.disabled = false
      this.cleanupBtn.innerHTML = originalText
      alert("Error: " + error.message)
    }
  }

  async performCleanup(modal, confirmBtn, contentDiv) {
    console.log("[v0] Performing cleanup")

    confirmBtn.disabled = true
    contentDiv.innerHTML = `
            <div class="text-center">
                <div class="spinner-border text-danger" role="status">
                    <span class="visually-hidden">Deleting...</span>
                </div>
                <p class="mt-3">Deleting old orders... Please wait.</p>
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
      console.log("[v0] Cleanup result:", data)

      if (data.success) {
        contentDiv.innerHTML = `
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle me-2"></i>
                        <h6 class="mb-2">Cleanup Completed Successfully!</h6>
                        <p class="mb-0">
                            Deleted <strong>${data.deleted}</strong> old order(s) from the system.
                        </p>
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
                        <h6 class="mb-2">Cleanup Failed</h6>
                        <p class="mb-0">${data.message}</p>
                    </div>
                `
        confirmBtn.disabled = false
      }
    } catch (error) {
      console.error("[v0] Cleanup execution error:", error)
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

// Initialize when DOM is ready
document.addEventListener("DOMContentLoaded", () => {
  console.log("[v0] Initializing AdminCleanupManager")
  new AdminCleanupManager()
})