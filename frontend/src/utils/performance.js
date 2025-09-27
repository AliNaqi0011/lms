// Debounce utility for search inputs
export function debounce(func, wait) {
  let timeout
  return function executedFunction(...args) {
    const later = () => {
      clearTimeout(timeout)
      func(...args)
    }
    clearTimeout(timeout)
    timeout = setTimeout(later, wait)
  }
}

// Throttle utility for scroll events
export function throttle(func, limit) {
  let inThrottle
  return function() {
    const args = arguments
    const context = this
    if (!inThrottle) {
      func.apply(context, args)
      inThrottle = true
      setTimeout(() => inThrottle = false, limit)
    }
  }
}

// Cache utility for API responses
class Cache {
  constructor(ttl = 300000) { // 5 minutes default
    this.cache = new Map()
    this.ttl = ttl
  }

  set(key, value) {
    const expiry = Date.now() + this.ttl
    this.cache.set(key, { value, expiry })
  }

  get(key) {
    const item = this.cache.get(key)
    if (!item) return null
    
    if (Date.now() > item.expiry) {
      this.cache.delete(key)
      return null
    }
    
    return item.value
  }

  clear() {
    this.cache.clear()
  }
}

export const apiCache = new Cache()

// Image lazy loading utility
export function lazyLoadImages() {
  const images = document.querySelectorAll('img[data-src]')
  
  const imageObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const img = entry.target
        img.src = img.dataset.src
        img.classList.remove('lazy')
        observer.unobserve(img)
      }
    })
  })
  
  images.forEach(img => imageObserver.observe(img))
}

// Virtual scrolling for large lists
export class VirtualScroller {
  constructor(container, itemHeight, buffer = 5) {
    this.container = container
    this.itemHeight = itemHeight
    this.buffer = buffer
    this.scrollTop = 0
    this.containerHeight = container.clientHeight
  }

  getVisibleRange(totalItems) {
    const start = Math.floor(this.scrollTop / this.itemHeight)
    const end = Math.min(
      totalItems - 1,
      Math.ceil((this.scrollTop + this.containerHeight) / this.itemHeight)
    )
    
    return {
      start: Math.max(0, start - this.buffer),
      end: Math.min(totalItems - 1, end + this.buffer)
    }
  }

  updateScroll(scrollTop) {
    this.scrollTop = scrollTop
  }
}

export default {
  debounce,
  throttle,
  apiCache,
  lazyLoadImages,
  VirtualScroller
}