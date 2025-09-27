class SessionManager {
  constructor() {
    this.lastActivity = Date.now()
    this.sessionTimeout = 15 * 60 * 1000 // 15 minutes
    this.warningTime = 2 * 60 * 1000 // 2 minutes before expiry
    this.checkInterval = 30 * 1000 // Check every 30 seconds
    this.warningShown = false
    
    this.init()
  }

  init() {
    // Track user activity
    this.trackActivity()
    
    // Start session monitoring
    this.startMonitoring()
    
    // Handle page visibility changes
    this.handleVisibilityChange()
  }

  trackActivity() {
    const events = ['mousedown', 'mousemove', 'keypress', 'scroll', 'touchstart', 'click']
    
    events.forEach(event => {
      document.addEventListener(event, () => {
        this.updateActivity()
      }, { passive: true })
    })
  }

  updateActivity() {
    this.lastActivity = Date.now()
    this.warningShown = false
    
    // Store in localStorage for cross-tab sync
    localStorage.setItem('lastActivity', this.lastActivity.toString())
  }

  startMonitoring() {
    setInterval(() => {
      this.checkSession()
    }, this.checkInterval)
  }

  checkSession() {
    // Check cross-tab activity
    const storedActivity = localStorage.getItem('lastActivity')
    if (storedActivity) {
      this.lastActivity = Math.max(this.lastActivity, parseInt(storedActivity))
    }

    const now = Date.now()
    const timeSinceActivity = now - this.lastActivity
    
    // Show warning 2 minutes before expiry
    if (timeSinceActivity > (this.sessionTimeout - this.warningTime) && !this.warningShown) {
      this.showSessionWarning()
      this.warningShown = true
    }
    
    // Auto logout after 15 minutes of inactivity
    if (timeSinceActivity > this.sessionTimeout) {
      this.handleSessionExpiry()
    }
  }

  showSessionWarning() {
    const remainingTime = Math.ceil((this.sessionTimeout - (Date.now() - this.lastActivity)) / 1000 / 60)
    
    // Use a proper notification system instead of alert/confirm
    const notification = document.createElement('div')
    notification.className = 'session-warning-notification'
    notification.innerHTML = `
      <div class="notification-content">
        <p>Your session will expire in ${remainingTime} minutes due to inactivity.</p>
        <button onclick="this.parentElement.parentElement.remove(); sessionManager.updateActivity()">Continue Session</button>
        <button onclick="this.parentElement.parentElement.remove()">Dismiss</button>
      </div>
    `
    document.body.appendChild(notification)
  }

  handleSessionExpiry() {
    localStorage.removeItem('lastActivity')
    localStorage.removeItem('auth_token')
    
    // Use proper notification instead of alert
    const notification = document.createElement('div')
    notification.className = 'session-expired-notification'
    notification.innerHTML = `
      <div class="notification-content">
        <p>Your session has expired due to inactivity. Please log in again.</p>
        <button onclick="window.location.href='/login'">Go to Login</button>
      </div>
    `
    document.body.appendChild(notification)
    
    // Redirect after 3 seconds
    setTimeout(() => {
      window.location.href = '/login'
    }, 3000)
  }

  handleVisibilityChange() {
    document.addEventListener('visibilitychange', () => {
      if (!document.hidden) {
        // Page became visible, update activity
        this.updateActivity()
      }
    })
  }

  // Method to extend session manually
  extendSession() {
    this.updateActivity()
    return fetch('/api/extend-session', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${localStorage.getItem('auth_token')}`
      }
    })
  }
}

export default new SessionManager()