/**
 * Admin AJAX Functions
 * Handles asynchronous operations without page reload
 */

// Import bootstrap
const bootstrap = window.bootstrap

// Function to update orders table
function updateOrdersTable(orders) {
  const tableBody = document.querySelector("#orders-table tbody")
  tableBody.innerHTML = ""
  orders.forEach((order) => {
    const row = document.createElement("tr")
    row.innerHTML = `
            <td>${order.id}</td>
            <td>${order.customer}</td>
            <td>${order.status}</td>
            <td>${order.total}</td>
        `
    tableBody.appendChild(row)
  })
}

// Order History Cleanup AJAX
class OrderCleanupManager {
  constructor() {
    this.setupCleanupButton()
  }

  setupCleanupButton() {
    const cleanupBtn = document.getElementById("cleanup-old-orders-btn")
    if (cleanupBtn) {
      cleanupBtn.addEventListener("click", () => this.showCleanupModal())
    }
  }

  // Get cleanup statistics before deletion
  async getCleanupStats() {
    try {
      const response = await fetch("cleanup_orders.php", {
        method: "POST",
        headers: {
          "Content-Type": "application/x-www-form-urlencoded",
        },
        body: "action=get_cleanup_stats",
      })

      if (!response.ok) throw new Error("Failed to fetch cleanup stats")
      return await response.json()
    } catch (error) {
      console.error("[v0] Cleanup stats error:", error)
      return { success: false, error: error.message }
    }
  }

  // Execute cleanup
  async executeCleanup() {
    try {
      const btn = document.getElementById("cleanup-old-orders-btn")
      if (btn) {
        btn.disabled = true
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Cleaning up...'
      }

      const response = await fetch("cleanup_orders.php", {
        method: "POST",
        headers: {
          "Content-Type": "application/x-www-form-urlencoded",
        },
        body: "action=cleanup_old_orders",
      })

      if (!response.ok) throw new Error("Cleanup failed with status " + response.status)
      const result = await response.json()

      if (result.success) {
        this.showSuccessNotification(result)
      } else {
        this.showErrorNotification(result.error)
      }

      return result
    } catch (error) {
      console.error("[v0] Cleanup execution error:", error)
      this.showErrorNotification("Error: " + error.message)
      return { success: false, error: error.message }
    } finally {
      const btn = document.getElementById("cleanup-old-orders-btn")
      if (btn) {
        btn.disabled = false
        btn.innerHTML = '<i class="bi bi-trash me-2"></i>Cleanup Old Orders'
      }
    }
  }

  // Show cleanup confirmation modal
  async showCleanupModal() {
    const stats = await this.getCleanupStats()

    if (!stats.success) {
      this.showErrorNotification("Failed to load cleanup statistics")
      return
    }

    const html = `
            <div class="modal fade" id="cleanupModal" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-warning">
                            <h5 class="modal-title"><i class="bi bi-exclamation-triangle me-2"></i>Cleanup Order History</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p class="mb-3">This will delete all completed/cancelled orders older than 30 days.</p>
                            <div class="alert alert-info">
                                <strong>Statistics:</strong><br>
                                Orders to delete: <strong>${stats.orders_to_delete}</strong><br>
                                Total amount: <strong>₱${Number.parseFloat(stats.total_amount).toFixed(2)}</strong><br>
                                Date range: <strong>${new Date(stats.oldest_order).toLocaleDateString()} to ${new Date(stats.newest_order).toLocaleDateString()}</strong>
                            </div>
                            <p class="text-danger"><strong>⚠️ This action cannot be undone!</strong></p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-danger" onclick="orderCleanup.executeCleanup()">
                                <i class="bi bi-trash me-2"></i>Confirm Cleanup
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `

    // Remove existing modal if present
    const existing = document.getElementById("cleanupModal")
    if (existing) existing.remove()

    // Add modal to DOM
    document.body.insertAdjacentHTML("beforeend", html)

    // Show modal
    const modal = new bootstrap.Modal(document.getElementById("cleanupModal"))
    modal.show()
  }

  // Show success notification
  showSuccessNotification(result) {
    const html = `
            <div class="alert alert-success alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                <strong>Cleanup Complete!</strong><br>
                Deleted: ${result.orders_deleted} orders, ${result.items_deleted} items
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `
    document.body.insertAdjacentHTML("afterbegin", html)

    // Auto-dismiss after 5 seconds
    setTimeout(() => {
      const alert = document.querySelector(".alert")
      if (alert) alert.remove()
    }, 5000)
  }

  // Show error notification
  showErrorNotification(message) {
    const html = `
            <div class="alert alert-danger alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <strong>Error:</strong> ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `
    document.body.insertAdjacentHTML("afterbegin", html)
  }
}

// Refresh orders via AJAX (no page reload)
async function refreshOrdersAjax() {
  try {
    const response = await fetch("get_orders_ajax.php")
    if (!response.ok) throw new Error("Failed to fetch orders")

    const data = await response.json()
    updateOrdersTable(data.orders)

    console.log("[v0] Orders refreshed successfully")
  } catch (error) {
    console.error("[v0] Error refreshing orders:", error)
  }
}

// Update order status via AJAX (no page reload)
async function updateOrderStatusAjax(orderId, newStatus) {
  try {
    const response = await fetch("update_order_status_ajax.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/x-www-form-urlencoded",
      },
      body: `order_id=${orderId}&status=${newStatus}`,
    })

    if (!response.ok) throw new Error("Failed to update order status")

    const result = await response.json()
    if (result.success) {
      console.log("[v0] Order status updated successfully")
      // Refresh orders table
      await refreshOrdersAjax()
    }
  } catch (error) {
    console.error("[v0] Error updating order status:", error)
  }
}

// Initialize on page load
document.addEventListener("DOMContentLoaded", () => {
  // Initialize cleanup manager
  window.orderCleanup = new OrderCleanupManager()

  console.log("[v0] Admin AJAX functions loaded")
})
